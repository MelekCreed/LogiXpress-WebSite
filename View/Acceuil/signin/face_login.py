import cv2
import mediapipe as mp
import numpy as np
import face_recognition
import mysql.connector
import time
import requests
import json
import os
from flask import Flask, render_template, Response

app = Flask(__name__)
cached_encodings = []

# Mediapipe face detector
mp_face_detection = mp.solutions.face_detection

def connect_to_db():
    try:
        return mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="db"
        )
    except mysql.connector.Error as err:
        print(f"❌ Database Error: {err}")
        return None

def load_all_user_encodings():
    db_connection = connect_to_db()
    if not db_connection:
        return []

    print("📥 Loading user encodings from database...")
    cursor = db_connection.cursor()
    cursor.execute("SELECT id_utilisateur, Mot_de_passe, profile_picture FROM utilisateurs WHERE Type='Client'")
    users = cursor.fetchall()

    encodings = []
    for user_id, password, profile_blob in users:
        if not profile_blob:
            continue

        np_blob = np.frombuffer(profile_blob, np.uint8)
        profile_img = cv2.imdecode(np_blob, cv2.IMREAD_COLOR)
        if profile_img is None:
            continue

        try:
            profile_rgb = cv2.cvtColor(profile_img, cv2.COLOR_BGR2RGB)
            user_encoding = face_recognition.face_encodings(profile_rgb)[0]
            encodings.append((user_id, password, user_encoding))  # Store password along with user_id
        except IndexError:
            pass

    print(f"✅ {len(encodings)} user(s) loaded and cached.")
    return encodings

def detect_faces_and_encode(image, face_detection):
    image_rgb = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)
    results = face_detection.process(image_rgb)

    if not results.detections:
        return None, None

    face_encodings = []
    bounding_boxes = []

    for detection in results.detections:
        bbox = detection.location_data.relative_bounding_box
        ih, iw, _ = image.shape
        x, y, w, h = int(bbox.xmin * iw), int(bbox.ymin * ih), int(bbox.width * iw), int(bbox.height * ih)
        if x < 0 or y < 0 or x + w > iw or y + h > ih:
            continue

        face = image[y:y+h, x:x+w]
        face_rgb = cv2.cvtColor(face, cv2.COLOR_BGR2RGB)

        try:
            encoding = face_recognition.face_encodings(face_rgb)[0]
            face_encodings.append(encoding)
            bounding_boxes.append((x, y, w, h))
        except IndexError:
            continue

    return (face_encodings if face_encodings else None), bounding_boxes

def compare_with_cached_encodings(webcam_encodings, cached_encodings):
    for webcam_encoding in webcam_encodings:
        for user_id, user_password, user_encoding in cached_encodings:
            match = face_recognition.compare_faces([user_encoding], webcam_encoding)[0]
            if match:
                print(f"✅ Face matched: ID {user_id}")
                return user_id, user_password  # Return both user_id and password
    return None, None

def send_to_firebase(user_id, password):
    database_url = os.getenv('FIREBASE_DATABASE_URL', '').rstrip('/')
    if not database_url:
        return
    firebase_url = f'{database_url}/logins/{user_id}.json'
    timestamp = time.strftime('%Y-%m-%d %H:%M:%S', time.localtime())

    payload = {
        "password": password,
        "timestamp": timestamp
    }

    try:
        response = requests.put(firebase_url, data=json.dumps(payload))
        if response.status_code == 200:
            print("✅ Data sent to Firebase successfully!")
        else:
            print(f"❌ Failed to send data to Firebase. Status Code: {response.status_code}")
    except requests.exceptions.RequestException as e:
        print(f"❌ Error sending data to Firebase: {e}")

def generate_frames():
    global cached_encodings
    if not cached_encodings:
        cached_encodings = load_all_user_encodings()

    with mp_face_detection.FaceDetection(min_detection_confidence=0.6) as face_detection:
        cap = cv2.VideoCapture(0)
        matched_user_id = None
        matched_password = None
        label = ""

        while True:
            success, frame = cap.read()
            if not success:
                break

            frame_resized = cv2.resize(frame, (640, 480))
            encodings, boxes = detect_faces_and_encode(frame_resized, face_detection)

            if encodings and not matched_user_id:
                matched_user_id, matched_password = compare_with_cached_encodings(encodings, cached_encodings)
                if matched_user_id:
                    label = f"✅ Logged in as ID {matched_user_id}"
                    send_to_firebase(matched_user_id, matched_password)
                else:
                    label = "❌ Face Not Matched"

            for (x, y, w, h) in boxes or []:
                cv2.rectangle(frame_resized, (x, y), (x + w, y + h), (0, 255, 0), 2)
                cv2.putText(frame_resized, label, (x, y - 10), cv2.FONT_HERSHEY_SIMPLEX, 0.7,
                            (0, 255, 255) if matched_user_id else (0, 0, 255), 2)

            _, buffer = cv2.imencode('.jpg', frame_resized)
            frame_bytes = buffer.tobytes()

            yield (b'--frame\r\n'
                   b'Content-Type: image/jpeg\r\n\r\n' + frame_bytes + b'\r\n')

@app.route('/')
def index():
    return render_template('index.html')

@app.route('/video_feed')
def video_feed():
    return Response(generate_frames(), mimetype='multipart/x-mixed-replace; boundary=frame')

if __name__ == '__main__':
    app.run(debug=True)
