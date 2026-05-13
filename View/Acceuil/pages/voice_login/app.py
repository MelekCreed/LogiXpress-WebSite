import os
from flask import Flask, render_template, request, jsonify
import speech_recognition as sr
from pydub import AudioSegment

app = Flask(__name__)

UPLOAD_FOLDER = 'uploads'
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER

# Convert audio to WAV if it's not in the correct format
def convert_audio(input_path, output_path):
    try:
        sound = AudioSegment.from_file(input_path)
        sound.export(output_path, format="wav")
        print(f"Audio file converted to WAV and saved at {output_path}")
    except Exception as e:
        print(f"Error converting audio: {e}")
        return None
    return output_path

# Function to transcribe the audio file into text (Password)
def transcribe_audio(file_path):
    recognizer = sr.Recognizer()
    try:
        if not file_path.endswith(".wav"):
            converted_path = file_path.replace(file_path.split('.')[-1], 'wav')
            converted_file = convert_audio(file_path, converted_path)
            if converted_file:
                file_path = converted_file
            else:
                raise ValueError("Audio conversion failed.")
        
        with sr.AudioFile(file_path) as source:
            audio = recognizer.record(source)
            spoken_pw = recognizer.recognize_google(audio)
            print(f"Transcribed password: {spoken_pw}")
            return spoken_pw
    except Exception as e:
        print(f"Error transcribing audio: {e}")
        raise ValueError(f"Error transcribing audio: {str(e)}")

# Function to check the password from the database (MySQL)
def check_password_from_db(spoken_pw):
    import mysql.connector
    try:
        connection = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="db"
        )

        cursor = connection.cursor()
        cursor.execute("SELECT Mot_de_passe FROM utilisateurs WHERE id_utilisateur = 212")  # Adjust query to your needs
        db_password = cursor.fetchone()

        if db_password:
            db_password = db_password[0]
            if db_password == spoken_pw:
                return True
        return False
    except mysql.connector.Error as err:
        print(f"MySQL error: {err}")
        return False
    finally:
        if connection:
            connection.close()

# Home route
@app.route('/')
def index():
    return render_template('index.html')

# Route for handling the voice login
@app.route('/login', methods=['POST'])
def login():
    if 'audio' in request.files:
        audio_file = request.files['audio']
        audio_path = os.path.join(app.config['UPLOAD_FOLDER'], audio_file.filename)
        audio_file.save(audio_path)
        try:
            spoken_pw = transcribe_audio(audio_path)
            print(f"Spoken Password: {spoken_pw}")
            
            if check_password_from_db(spoken_pw):
                return jsonify({"message": "Login successful!"}), 200
            else:
                return jsonify({"message": "Incorrect password."}), 400
        except ValueError as e:
            return jsonify({"message": f"Error: {str(e)}"}), 500
    else:
        return jsonify({"message": "No audio file provided."}), 400

# Run the Flask app
if __name__ == '__main__':
    if not os.path.exists(UPLOAD_FOLDER):
        os.makedirs(UPLOAD_FOLDER)
    app.run(debug=True)
