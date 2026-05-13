import cv2
import mediapipe as mp
import numpy as np
import face_recognition
import mysql.connector
import time

# Initialize Mediapipe
mp_face_detection = mp.solutions.face_detection

# DB Connection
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

# Load and cache all client encodings from DB
def load_all_user_encodings():
    db_connection = connect_to_db()
    if not db_connection:
        return []

    print("📥 Loading user encodings from database...")
    cursor = db_connection.cursor()
    cursor.execute("SELECT id_utilisateur, profile_picture FROM utilisateurs WHERE Type='Client'")
    users = cursor.fetchall()

    encodings = []
    for user_id, profile_blob in users:
        if not profile_blob:
            print(f"⚠️ User {user_id} skipped: No profile picture.")
            continue

        np_blob = np.frombuffer(profile_blob, np.uint8)
        profile_img = cv2.imdecode(np_blob, cv2.IMREAD_COLOR)
        if profile_img is None:
            print(f"⚠️ User {user_id} skipped: Failed to decode image.")
            continue

        try:
            profile_rgb = cv2.cvtColor(profile_img, cv2.COLOR_BGR2RGB)
            user_encoding = face_recognition.face_encodings(profile_rgb)[0]
            encodings.append((user_id, user_encoding))
            print(f"✅ Loaded encoding for user {user_id}")
        except IndexError:
            print(f"❌ User {user_id} skipped: Encoding failed.")

    print(f"✅ {len(encodings)} user(s) loaded and cached.")
    return encodings

# Face detection and encoding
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

        if x < 0 or y < 0 or x+w > iw or y+h > ih:
            continue

        face = image[y:y+h, x:x+w]
        face_rgb = cv2.cvtColor(face, cv2.COLOR_BGR2RGB)

        try:
            encoding = face_recognition.face_encodings(face_rgb)[0]
            face_encodings.append(encoding)
            bounding_boxes.append((x, y, w, h))
        except IndexError:
            print("❌ Encoding failed for detected face.")

    return (face_encodings if face_encodings else None), bounding_boxes

# Match against preloaded encodings
def compare_with_cached_encodings(webcam_encodings, cached_encodings):
    for webcam_encoding in webcam_encodings:
        for user_id, user_encoding in cached_encodings:
            match = face_recognition.compare_faces([user_encoding], webcam_encoding)[0]
            if match:
                print(f"✅ Face matched: ID {user_id}")
                return user_id
            else:
                print(f"❌ Face not matched with ID {user_id}")
    return None

# Main
def main():
    cached_encodings = load_all_user_encodings()
    if not cached_encodings:
        print("🚫 No users to match with. Exiting.")
        return

    with mp_face_detection.FaceDetection(min_detection_confidence=0.6) as face_detection:
        cap = cv2.VideoCapture(0)
        if not cap.isOpened():
            print("❌ Cannot access webcam.")
            return

        print("📸 Starting webcam...")
        matched_user_id = None
        label = ""
        start_time = time.time()

        while True:
            ret, frame = cap.read()
            if not ret:
                print("❌ Failed to grab frame.")
                break

            frame_resized = cv2.resize(frame, (640, 480))  # ⏩ Smaller frame = faster
            encodings, boxes = detect_faces_and_encode(frame_resized, face_detection)

            if encodings and not matched_user_id:
                user_id = compare_with_cached_encodings(encodings, cached_encodings)
                if user_id:
                    matched_user_id = user_id
                    label = f"✅ Logged in as ID {user_id}"
                else:
                    label = "❌ Face Not Matched"

            for (x, y, w, h) in boxes or []:
                cv2.rectangle(frame_resized, (x, y), (x + w, y + h), (0, 255, 0), 2)
                cv2.putText(frame_resized, label, (x, y - 10), cv2.FONT_HERSHEY_SIMPLEX, 0.7,
                            (0, 255, 255) if matched_user_id else (0, 0, 255), 2)

            cv2.imshow("Face Login", frame_resized)

            if cv2.waitKey(1) & 0xFF == ord('q'):
                print("👋 Exit requested.")
                break

        duration = time.time() - start_time
        print(f"🕒 Session duration: {duration:.2f} seconds")

        cap.release()
        cv2.destroyAllWindows()

if __name__ == "__main__":
    main()
