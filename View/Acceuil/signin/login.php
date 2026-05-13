<?php
session_start();
require_once '../../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = config::getConnexion();
        $id_utilisateur = trim($_POST['id_utilisateur'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
        $secret_key = app_env('GOOGLE_RECAPTCHA_SECRET', '');

        if (!empty($id_utilisateur) && !empty($password) && !empty($recaptcha_response) && $secret_key !== '') {
            $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret_key&response=$recaptcha_response");
            $response_keys = json_decode($response, true);

            if (intval($response_keys["success"]) === 1) {
                $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = :id_utilisateur");
                $stmt->execute([':id_utilisateur' => $id_utilisateur]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && password_verify($password, $user['Mot_de_passe'])) {  // Check hashed password
                    $_SESSION['user'] = $user;
                    $_SESSION['id_utilisateur'] = $user['id_utilisateur'];

                    if ($user['Type'] === 'Admin') {
                        header("Location: /Project/View/Back_Office/livraison/dashboard.php");
                        exit();
                    } elseif ($user['Type'] === 'Client') {
                        header("Location: /Project/View/Acceuil/clientpage.php");
                        exit();
                    }
                } else {
                    $error_message = "ID utilisateur ou mot de passe incorrect.";
                }
            } else {
                $error_message = "La vérification reCAPTCHA a échoué. Veuillez réessayer.";
            }
        } else {
            $error_message = "Veuillez remplir tous les champs, valider le reCAPTCHA et configurer GOOGLE_RECAPTCHA_SECRET.";
        }
    } catch (Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
}
?>
