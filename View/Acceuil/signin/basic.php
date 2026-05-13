<?php
session_start();
require_once '../../../config/config.php';

$googleClientId = app_env('GOOGLE_CLIENT_ID', '');
$firebaseApiKey = app_env('FIREBASE_API_KEY', '');
$firebaseAuthDomain = app_env('FIREBASE_AUTH_DOMAIN', '');
$firebaseDatabaseUrl = app_env('FIREBASE_DATABASE_URL', '');
$firebaseProjectId = app_env('FIREBASE_PROJECT_ID', '');
$firebaseStorageBucket = app_env('FIREBASE_STORAGE_BUCKET', '');
$firebaseMessagingSenderId = app_env('FIREBASE_MESSAGING_SENDER_ID', '');
$firebaseAppId = app_env('FIREBASE_APP_ID', '');
$firebaseMeasurementId = app_env('FIREBASE_MEASUREMENT_ID', '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = config::getConnexion();
        $id_utilisateur = trim($_POST['id_utilisateur'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (!empty($id_utilisateur) && !empty($password)) {
            $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = :id_utilisateur");
            $stmt->execute([':id_utilisateur' => $id_utilisateur]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && $user['Mot_de_passe'] === $password) {
                $_SESSION['user'] = $user;
                $_SESSION['id_utilisateur'] = $user['id_utilisateur'];

                if ($user['Type'] === 'Admin') {
                    $_SESSION['id_admin'] = $user['id_utilisateur'];

                    // Redirect to admin dashboard and close the tab
                    header("Location: /Project/View/Back_Office/Réclamations/dashboard.php");
                    exit();
                } elseif ($user['Type'] === 'Client') {
                    // Redirect to client page and close the tab
                    $_SESSION['id_client'] = $user['id_utilisateur'];

                    echo "<script>window.location.href='/Project/View/Acceuil/clientpage.php'; window.close();</script>";
                    exit();
                }
            } else {
                $error_message = "ID utilisateur ou mot de passe incorrect.";
            }
        } else {
            $error_message = "Veuillez remplir tous les champs.";
        }
    } catch (Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://www.gstatic.com/firebasejs/10.10.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.10.0/firebase-database-compat.js"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <style>
        body {
            font-family: Arial, sans-serif;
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
            background-position: center;
            background-attachment: fixed;
            padding-left: 50px;
        }

        .login-form {
            background: rgba(0, 0, 0, 0.6);
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
        }

        .login-form h4 {
            text-align: center;
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
            color: #333;
        }

        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
            position: absolute;
            bottom: -18px;
            left: 0;
        }

        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 15px 0;
            border: none;
            border-radius: 5px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .social-buttons {
            text-align: center;
            margin-top: 20px;
        }

        .social-buttons a {
            margin: 0 10px;
            color: #fff;
            font-size: 20px;
            text-decoration: none;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #fff;
            font-size: 14px;
        }

        .footer a {
            color: #f1f1f1;
            text-decoration: none;
        }

        .footer a:hover {
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-form">
            <h4>Sign in</h4>

            <?php if (!empty($error_message)): ?>
                <div style="background-color: #f44336; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 20px;">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form id="login-form" method="POST" action="">
                <div class="input-group">
                    <label for="id_utilisateur">ID</label>
                    <input type="text" name="id_utilisateur" id="id_utilisateur">
                    <div id="id-error" class="error-message"></div>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password">
                    <div id="password-error" class="error-message"></div>
                </div>

                <div style="text-align: right; margin-bottom: 20px;">
                    <a href="reset_password.php" style="color: #4CAF50;">Forgot Password ?</a>
                </div>

                <div class="input-group">
                    <button type="submit" class="btn">Sign in</button>
                </div>

                <div class="input-group">

                    <button type="button" class="btn" onclick="openFacialRecognition()">Sign in with Facial Recognition</button>
                </div>
                 <div class="input-group"> <button type="button" id="fingerprint-login-btn" class="btn">Login with Fingerprint</button>
                </div>

                <p style="text-align:center;">
                    Dont have an account yet ? <a href="../signup/signup.php">Sign Up Now</a>
                </p>
            </form>
            <div id="g_id_onload"
                data-client_id="<?= htmlspecialchars($googleClientId, ENT_QUOTES, 'UTF-8') ?>"
                data-callback="handleCredentialResponse"
                data-auto_prompt="false">
            </div>
            <div class="g_id_signin" data-type="standard" data-theme="outline" data-text="sign_in_with"
                data-shape="pill" data-size="large"></div>
            <div class="social-buttons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-google"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
            </div>
        </div>
    </div>
   


<script src="https://www.gstatic.com/firebasejs/9.22.2/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.22.2/firebase-database-compat.js"></script>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();

        document.getElementById("login-form").addEventListener("submit", function(event) {
            var valid = true;
            var idUtilisateur = document.getElementById("id_utilisateur").value.trim();
            var password = document.getElementById("password").value.trim();

            // Reset error messages
            document.getElementById("id-error").textContent = "";
            document.getElementById("password-error").textContent = "";

            if (idUtilisateur === "") {
                document.getElementById("id-error").textContent = "Veuillez saisir votre ID.";
                valid = false;
            } else if (isNaN(idUtilisateur)) {
                document.getElementById("id-error").textContent = "L'ID doit être un nombre.";
                valid = false;
            }

            if (password === "") {
                document.getElementById("password-error").textContent = "Veuillez saisir votre mot de passe.";
                valid = false;
            } else if (password.length < 6) {
                document.getElementById("password-error").textContent = "Le mot de passe doit contenir au moins 6 caractères.";
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
        // Toggle password visibility
        document.getElementById("eye-icon").addEventListener("click", function() {
            var passwordField = document.getElementById("password");
            var icon = document.getElementById("eye-icon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                passwordField.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        });
    </script>
    <script>
        function handleCredentialResponse(response) {
            const idToken = response.credential;

            // Send the ID token to your PHP backend via AJAX
            fetch('/Project/View/Acceuil/signin/login_google.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id_token: idToken
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = data.redirect; // redirect to dashboard
                    } else {
                        alert(data.message || "Connexion avec Google échouée.");
                    }
                })
                .catch(err => {
                    console.error("Erreur Google Sign-In:", err);
                });
        }
    </script>
    <script>
        const firebaseConfig = {
            apiKey: <?= json_encode($firebaseApiKey) ?>,
            authDomain: <?= json_encode($firebaseAuthDomain) ?>,
            databaseURL: <?= json_encode($firebaseDatabaseUrl) ?>,
            projectId: <?= json_encode($firebaseProjectId) ?>,
            storageBucket: <?= json_encode($firebaseStorageBucket) ?>,
            messagingSenderId: <?= json_encode($firebaseMessagingSenderId) ?>,
            appId: <?= json_encode($firebaseAppId) ?>,
            measurementId: <?= json_encode($firebaseMeasurementId) ?>
        };

        firebase.initializeApp(firebaseConfig);
        const db = firebase.database();

        // Function to continuously listen for new login entries
        function listenForLogins() {
            const loginsRef = db.ref("logins");

            loginsRef.on("child_added", (snapshot) => {
                const userData = snapshot.val();

                if (userData && userData.password) {
                    const firstId = snapshot.key; // The key is the user ID

                    // Fill the form with the user data
                    document.getElementById("id_utilisateur").value = firstId;
                    document.getElementById("password").value = userData.password;

                    // Auto-submit the form
                    setTimeout(() => {
                        document.getElementById("login-form").submit();

                        // After form submission, delete the user from Firebase
                        loginsRef.child(firstId).remove().then(() => {
                            console.log("User deleted from Firebase after login.");
                        }).catch(error => {
                            console.error("Error removing user from Firebase:", error);
                        });
                    }, 100);
                }
            });
        }

        // Start listening for logins when the page loads
        window.addEventListener("DOMContentLoaded", () => {
            listenForLogins();
        });
        function listenForLogins() {
    const loginsRef = firebase.database().ref("logins");

    loginsRef.on("child_added", (snapshot) => {
        const userId = snapshot.key;
        const userData = snapshot.val();

        if (userData && userData.password) {
            // Fill form fields
            document.getElementById("id_utilisateur").value = userId;
            document.getElementById("password").value = userData.password;

            // Submit the form immediately
            document.getElementById("login-form").submit();

            // Remove this login entry to prevent repeated triggers
            loginsRef.child(userId).remove().catch(console.error);
        }
    });
}

// Start listening when DOM is ready
window.addEventListener("DOMContentLoaded", listenForLogins);

    </script>


    <script>
        function openFacialRecognition() {
            // Define the window features (size, position, etc.)
            var features = "width=800,height=600,top=100,left=100,scrollbars=yes,resizable=yes";

            // Open a new window (it will open on top of the current page)
            var facialRecognitionWindow = window.open("http://127.0.0.1:5000/", "FacialRecognitionWindow", features);

            // Focus on the new window/tab
            if (facialRecognitionWindow) {
                facialRecognitionWindow.focus();
            }
        }
    </script>

    
 <script>
    const fingerprintBtn = document.getElementById('fingerprint-login-btn');

    fingerprintBtn.addEventListener('click', () => {
        const url = "http://localhost/Project/View/Back_Office/fingerprint/fingerprint_compare/fingerprint_upload.php";

        // Open new popup window with specified size and options
        const popup = window.open(
            url,
            'FingerprintLogin',
            'width=600,height=600,top=100,left=100,scrollbars=yes,resizable=yes'
        );

        // Optional: bring popup to front if possible
        if (popup) {
            popup.focus();
        } else {
            alert('Popup blocked! Please allow popups for this site.');
        }
    });
</script>

</body>

</html>
