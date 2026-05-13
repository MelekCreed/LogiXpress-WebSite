import os
import sys
import cv2
import mysql.connector
from skimage.metrics import structural_similarity as compare_ssim

import firebase_admin
from firebase_admin import credentials
from firebase_admin import db

# === Firebase Admin SDK Setup ===
service_account_path = os.getenv(
    'FIREBASE_SERVICE_ACCOUNT_PATH',
    os.path.join(os.path.dirname(__file__), 'firebase.json'),
)
firebase_database_url = os.getenv(
    'FIREBASE_DATABASE_URL',
    'https://your-project-id.firebaseio.com',
)
cred = credentials.Certificate(service_account_path)
firebase_admin.initialize_app(cred, {
    'databaseURL': firebase_database_url
})

# Config - change these to your DB config
DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',
    'password': '',
    'database': 'db'
}

# Folder where fingerprints from DB are saved temporarily
DB_FINGERPRINTS_DIR = 'db_fingerprints'
os.makedirs(DB_FINGERPRINTS_DIR, exist_ok=True)

# SSIM threshold for similarity (lower = more tolerant)
SSIM_THRESHOLD = 0.65
# Minimum good matches for ORB feature matching
MIN_FEATURE_MATCHES = 10


def preprocess_image(img_path):
    img = cv2.imread(img_path, cv2.IMREAD_GRAYSCALE)
    if img is None:
        return None
    # Gaussian blur to reduce noise
    img = cv2.GaussianBlur(img, (5, 5), 0)
    # Histogram equalization to improve contrast
    img = cv2.equalizeHist(img)
    return img


def compare_images(img_path1, img_path2, threshold=SSIM_THRESHOLD):
    img1 = preprocess_image(img_path1)
    img2 = preprocess_image(img_path2)
    if img1 is None or img2 is None:
        return False

    # Resize second image to match first if needed
    if img1.shape != img2.shape:
        img2 = cv2.resize(img2, (img1.shape[1], img1.shape[0]))

    score, _ = compare_ssim(img1, img2, full=True)
    # print(f"SSIM score: {score:.4f}")
    return score >= threshold


def feature_match(img_path1, img_path2, min_matches=MIN_FEATURE_MATCHES):
    img1 = cv2.imread(img_path1, cv2.IMREAD_GRAYSCALE)
    img2 = cv2.imread(img_path2, cv2.IMREAD_GRAYSCALE)
    if img1 is None or img2 is None:
        return False

    # Resize if different size
    if img1.shape != img2.shape:
        img2 = cv2.resize(img2, (img1.shape[1], img1.shape[0]))

    orb = cv2.ORB_create()
    kp1, des1 = orb.detectAndCompute(img1, None)
    kp2, des2 = orb.detectAndCompute(img2, None)

    if des1 is None or des2 is None:
        return False

    bf = cv2.BFMatcher(cv2.NORM_HAMMING, crossCheck=True)
    matches = bf.match(des1, des2)
    matches = sorted(matches, key=lambda x: x.distance)
    good_matches = [m for m in matches if m.distance < 60]

    # print(f"Good matches: {len(good_matches)}")
    return len(good_matches) >= min_matches


def robust_compare(img_path1, img_path2):
    # Try feature matching first (robust to small distortions)
    if feature_match(img_path1, img_path2):
        return True
    # Then fallback to SSIM with preprocessing
    return compare_images(img_path1, img_path2)


def save_blob_to_file(blob_data, file_path):
    with open(file_path, 'wb') as f:
        f.write(blob_data)


def send_login_to_firebase(user_id, password):
    ref = db.reference('logins')
    # Write with user_id as key, password as child field
    ref.child(str(user_id)).set({
        'password': password
    })
    print(f"Sent to Firebase: User ID {user_id}")


def main(uploaded_image_path):
    # Check uploaded file exists
    if not os.path.isfile(uploaded_image_path):
        print(f"Uploaded file not found: {uploaded_image_path}")
        return

    # Connect to DB
    try:
        cnx = mysql.connector.connect(**DB_CONFIG)
    except mysql.connector.Error as err:
        print(f"Database connection error: {err}")
        return

    cursor = cnx.cursor(dictionary=True)

    # Query all users with fingerprint blobs and passwords
    cursor.execute("SELECT id_utilisateur, fingerprint, Mot_de_passe FROM utilisateurs WHERE fingerprint IS NOT NULL")

    matched_user_ids = []

    # Save uploaded image absolute path for reuse
    uploaded_fp = os.path.abspath(uploaded_image_path)

    # Iterate over DB fingerprints, save each temporarily, compare with uploaded
    for row in cursor:
        user_id = row['id_utilisateur']
        fingerprint_blob = row['fingerprint']
        password = row['Mot_de_passe'] if 'Mot_de_passe' in row else 'unknown'

        if fingerprint_blob is None:
            continue

        temp_fp_path = os.path.join(DB_FINGERPRINTS_DIR, f"{user_id}.png")

        # Save blob as image file
        save_blob_to_file(fingerprint_blob, temp_fp_path)

        # Compare with uploaded image
        if robust_compare(uploaded_fp, temp_fp_path):
            matched_user_ids.append((str(user_id), password))

        # Remove temp file
        os.remove(temp_fp_path)

    cursor.close()
    cnx.close()

    if matched_user_ids:
        print("Match found for User ID(s): " + ", ".join(uid for uid, _ in matched_user_ids))
        # For demo, send first match to Firebase
        first_user_id, first_password = matched_user_ids[0]
        send_login_to_firebase(first_user_id, first_password)
    else:
        print("No match found.")


if __name__ == "__main__":
    if len(sys.argv) != 2:
        print("Usage: python compare_fingerprint.py <uploaded_fingerprint_image_path>")
        sys.exit(1)
    uploaded_image_path = sys.argv[1]
    main(uploaded_image_path)
