from flask import Flask, request, jsonify
from resemblyzer import VoiceEncoder
import numpy as np
import librosa
import io

app = Flask(__name__)

# Load pre-trained voice encoder model (This is your voice recognition model)
encoder = VoiceEncoder()

# Simulating a stored voiceprint (In practice, store the user's voice embedding in a database)
# For simplicity, we are assuming you already have a saved voiceprint.
# You would save the embedding after the first authentication, and match it with the new sample.
stored_voice_embedding = None

# Endpoint to receive and process the voice
@app.route('/authenticate', methods=['POST'])
def authenticate():
    global stored_voice_embedding
    if 'audio' not in request.files:
        return jsonify({'authenticated': False}), 400

    # Retrieve the audio file sent from the frontend
    audio_file = request.files['audio']
    audio_bytes = audio_file.read()
    
    # Convert the audio file into a waveform (mono, 16kHz)
    y, sr = librosa.load(io.BytesIO(audio_bytes), sr=16000, mono=True)

    # Get the voice embedding of the uploaded audio
    voice_embedding = encoder.encode_audio(y)

    if stored_voice_embedding is None:
        # If no stored voiceprint exists, we save this one for future comparisons
        stored_voice_embedding = voice_embedding
        return jsonify({'authenticated': True, 'message': "Voiceprint saved for future use."}), 200

    # Compare embeddings (using cosine similarity)
    similarity = np.dot(stored_voice_embedding, voice_embedding) / (np.linalg.norm(stored_voice_embedding) * np.linalg.norm(voice_embedding))
    
    # Set a threshold for similarity (this can be adjusted based on testing)
    if similarity > 0.8:
        return jsonify({'authenticated': True}), 200
    else:
        return jsonify({'authenticated': False}), 200

if __name__ == '__main__':
    app.run(debug=True)
