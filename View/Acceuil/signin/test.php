<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_POST['id_utilisateur'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $pdo = new PDO('mysql:host=localhost;dbname=db', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = ? AND Mot_de_passe = ?");
        $stmt->execute([$userId, $password]);

        if ($stmt->rowCount() === 1) {
            // Login success
            $_SESSION['id_utilisateur'] = $userId;
            $_SESSION['Mot_de_passe'] = $password;

            // Redirect to dashboard or home page
            header("Location: dashboard.php"); // Update to your desired page
            exit; // Ensure no further code is executed
        } else {
            // Invalid credentials
            $error_message = "❌ Invalid credentials";
            echo $error_message;
        }

    } catch (PDOException $e) {
        echo "❌ Database error: " . $e->getMessage();
    }
} else {
    echo "❌ Invalid request method";
}
?>
