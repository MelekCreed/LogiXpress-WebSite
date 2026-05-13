<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once '../../../vendor/autoload.php';

require_once '../../../config/config.php';

$step = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = config::getConnexion();

    $id_utilisateur = $_POST['reset_id_utilisateur'] ?? null;
    $Email = $_POST['reset_contact'] ?? null;
    $enteredCode = $_POST['reset_code'] ?? null;
    $newPassword = $_POST['new_password'] ?? null;

    if ($id_utilisateur && $Email && !$enteredCode) {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = :id_utilisateur");
        $stmt->execute([ ':id_utilisateur' => $id_utilisateur ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $resetCode = rand(100000, 999999);
            $_SESSION['reset_code'] = $resetCode;
            $_SESSION['reset_user_id'] = $id_utilisateur;

            if (filter_var($Email, FILTER_VALIDATE_EMAIL)) {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = app_env('MAIL_HOST', 'smtp.sendgrid.net');
                    $mail->SMTPAuth = true;
                    $mail->Username = app_env_required('MAIL_USERNAME');
                    $mail->Password = app_env_required('MAIL_PASSWORD');
                    $mail->SMTPSecure = app_env('MAIL_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS);
                    $mail->Port = (int) app_env('MAIL_PORT', '587');
                    $mail->setFrom(
                        app_env('MAIL_FROM_ADDRESS', $mail->Username),
                        app_env('MAIL_FROM_NAME', 'Logixpress Password Reset')
                    );
                    $mail->addAddress($Email);
                    $mail->isHTML(true);
                    $mail->Subject = "Code de réinitialisation de votre mot de passe";
                    $mail->Body    = "Votre code de réinitialisation est : $resetCode";

                    $mail->send();
                    echo "<script>alert('Un code de réinitialisation a été envoyé à votre email.');</script>";
                    $step = 2;
                } catch (Exception $e) {
                    echo "<script>alert('Erreur lors de l\\'envoi de l\\'email.');</script>";
                }
            } else {
                echo "<script>alert('Email invalide.');</script>";
            }
        } else {
            echo "<script>alert('ID utilisateur non trouvé.');</script>";
        }
    } elseif ($enteredCode && $newPassword) {
        if ((int)$enteredCode === $_SESSION['reset_code']) {
            $id_utilisateur = $_SESSION['reset_user_id'];
            $update = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = :pwd WHERE id_utilisateur = :id");
            $update->execute([
                ':pwd' => $newPassword,
                ':id' => $id_utilisateur
            ]);

            echo "<script>alert('Mot de passe réinitialisé avec succès.'); window.location.href='basic.php';</script>";
            session_destroy();
        } else {
            echo "<script>alert('Code invalide.');</script>";
            $step = 2;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialisation du mot de passe</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        .login-container {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            height: 100vh;
            background-image: url('/Project/logixpress.sign.in.png');
            background-size: cover;
            padding-left: 50px;
        }
        .login-form {
            background: rgba(0,0,0,0.6);
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            color: #fff;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 15px 0;
            border: none;
            border-radius: 5px;
            width: 100%;
            font-size: 16px;
        }
        .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-form">
        <h4>Réinitialisation du mot de passe</h4>
        <form method="POST" id="resetForm" novalidate>
            <?php if ($step === 1): ?>
                <div class="input-group">
                    <label for="reset_id_utilisateur">ID Utilisateur</label>
                    <input type="text" name="reset_id_utilisateur" id="reset_id_utilisateur">
                </div>
                <div class="input-group">
                    <label for="reset_contact">Email</label>
                    <input type="text" name="reset_contact" id="reset_contact">
                </div>
                <div class="input-group">
                    <button type="submit" class="btn">Envoyer le code</button>
                </div>
            <?php elseif ($step === 2): ?>
                <div class="input-group">
                    <label for="reset_code">Code reçu par email</label>
                    <input type="text" name="reset_code" id="reset_code">
                </div>
                <div class="input-group">
                    <label for="new_password">Nouveau mot de passe</label>
                    <input type="password" name="new_password" id="new_password">
                </div>
                <div class="input-group">
                    <button type="submit" class="btn">Réinitialiser le mot de passe</button>
                </div>
            <?php endif; ?>
            <p style="text-align:center;"><a href="basic.php" style="color: #4CAF50;">Retour à la connexion</a></p>
        </form>
    </div>
</div>

<script>
    document.getElementById("resetForm").addEventListener("submit", function(e) {
        let isValid = true;
        document.querySelectorAll(".error").forEach(el => el.remove());

        function showError(input, message) {
            const error = document.createElement("div");
            error.className = "error";
            error.textContent = message;
            input.parentNode.appendChild(error);
        }

        const idInput = document.getElementById("reset_id_utilisateur");
        const emailInput = document.getElementById("reset_contact");
        const codeInput = document.getElementById("reset_code");
        const passInput = document.getElementById("new_password");

        if (idInput && emailInput) {
            if (idInput.value.trim() === "" || !/^[a-zA-Z0-9]+$/.test(idInput.value)) {
                showError(idInput, "entrer votre ID");
                isValid = false;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
                showError(emailInput, "entrer votre adresse Email");
                isValid = false;
            }
        }

        if (codeInput && passInput) {
            if (codeInput.value.trim().length < 4) {
                showError(codeInput, "Le code doit contenir au moins 4 caractères.");
                isValid = false;
            }
            if (passInput.value.trim().length < 6) {
                showError(passInput, "Le mot de passe doit contenir au moins 6 caractères.");
                isValid = false;
            }
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
</script>
</body>
</html>
