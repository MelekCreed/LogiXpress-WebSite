<?php
session_start();
require_once '../../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id_token = $input['id_token'] ?? '';

    if ($id_token) {
        // 1. Verify token with Google
        $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . $id_token;
        $response = file_get_contents($url);
        $payload = json_decode($response, true);

        if (isset($payload['email'])) {
            $email = $payload['email'];
            $name = $payload['name'];

            // 2. Check if user exists in your DB
            $pdo = config::getConnexion();
            $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE Email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                // 3. Optionally register the user
                $stmt = $pdo->prepare("INSERT INTO utilisateurs (Nom, Email, Type) VALUES (:name, :email, 'Client')");
                $stmt->execute(['name' => $name, 'email' => $email]);

                // Re-fetch to get ID
                $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE Email = :email");
                $stmt->execute(['email' => $email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            }

            // 4. Start session and redirect
            $_SESSION['user'] = $user;
            $_SESSION['id_utilisateur'] = $user['id_utilisateur'];

            echo json_encode([
                'success' => true,
                'redirect' => ($user['Type'] === 'Admin') ? '/Project/View/Back_Office/livraison/dashboard.php' : '/Project/View/Acceuil/clientpage.php'
            ]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Token invalide']);
            exit;
        }
    }
}

echo json_encode(['success' => false, 'message' => 'Aucun ID token reçu']);
