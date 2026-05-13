from flask import Flask, request, jsonify, send_from_directory
import base64
import cv2
import numpy as np
import face_recognition
import mysql.connector

app = Flask(__name__)

# --- DB Loading ---
def connect_to_db():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="db"
    )

def load_user_encodings():
    conn = connect_to_db()
    cursor = conn.cursor()
    cursor.execute("SELECT id_utilisateur, profile_picture FROM utilisateurs WHERE Type='Client'")
    users = cursor.fetchall()
    conn.close()

    encodings = []
    for user_id, blob in users:
        if not blob:
            continue
        img = cv2.imdecode(np.frombuffer(blob, np.uint8), cv2.IMREAD_COLOR)
        if img is not None:
            rgb = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
            try:
                encoding = face_recognition.face_encodings(rgb)[0]
                encodings.append((user_id, encoding))
            except IndexError:
                pass
    return encodings

cached_encodings = load_user_encodings()

# --- Routes ---
@app.route('/')
def index():
    return send_from_directory('.', 'index.html')

@app.route('/face_login', methods=['POST'])
def face_login():
    data = request.json
    if 'image' not in data:
        return jsonify({'message': 'No image received'}), 400

    # Decode base64 image
    image_data = data['image'].split(',')[1]
    img_bytes = base64.b64decode(image_data)
    np_img = np.frombuffer(img_bytes, np.uint8)
    img = cv2.imdecode(np_img, cv2.IMREAD_COLOR)

    # Face encoding
    try:
        rgb = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
        face_encodings = face_recognition.face_encodings(rgb)
        if not face_encodings:
            return jsonify({'message': 'No face detected'}), 400

        for encoding in face_encodings:
            for user_id, user_encoding in cached_encodings:
                match = face_recognition.compare_faces([user_encoding], encoding)[0]
                if match:
                    return jsonify({'message': f'✅ Logged in as user ID {user_id}'})
    except Exception as e:
        return jsonify({'message': f'Error processing image: {e}'}), 500

    return jsonify({'message': '❌ No match found'}), 200

if __name__ == '__main__':
    app.run(debug=True)
