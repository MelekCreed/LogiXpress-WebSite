<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    // Empêche l'accès sans connexion
    http_response_code(403);
    echo '
    <style>
        body {
            background-color: #1e1e2f;
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            flex-direction: column;
        }
        h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        p {
            font-size: 1.1rem;
            color: #ccc;
        }
        .error-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
        }
    </style>
    <div>
        <div class="error-icon">🚫</div>
        <h1>Access Denied</h1>
        <p>You have been logged out. Please log in again to continue.</p>
    </div>';
    exit();
}

require_once '../../config/config.php';
$id = $_SESSION['id_utilisateur'];
$isDark = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'];

try {
    $pdo = config::getConnexion();
    $stmt = $pdo->prepare("SELECT Nom, Prénom, Email, phone_number, profile_picture FROM utilisateurs WHERE id_utilisateur = :id");
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../../Public/vendor/bootstrap/css/bootstrap.min.css">
    <style>
        body.dark-mode {
            background-color: #121212;
            color: white;
        }

        .dark-mode .card {
            background-color: #1e1e1e;
            border-color: #333;
            color: white;
        }

        .dark-mode a,
        .dark-mode .btn-link {
            color: #bbb;
        }
    </style>
    <link href="../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="../../Public/assets/css/fontawesome.css">
    <link rel="stylesheet" href="../../Public/assets/css/style.css">
    <link rel="stylesheet" href="../../Public/assets/css/owl.css">
</head>
<style>
.page-heading {
  background-image: url("profile.jpg");
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 300px;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
}
</style>

<body>


    <?php require_once 'sidebar.php'; ?>
   
  <div class="page-heading header-text">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-md-12">
                <h2 class="mb-4">My Profile</h2>
                <?php if ($user): ?>
                    <div class="card mx-auto" style="max-width: 600px;">
                        <div class="card-body">
                            <?php if ($user['profile_picture']): ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($user['profile_picture']) ?>" width="100" height="100" class="rounded-circle mb-3" alt="Profile Picture">
                            <?php else: ?>
                                <img src="default.jpg" width="100" height="100" class="rounded-circle mb-3" alt="Profile Picture">
                            <?php endif; ?>
                            <p><strong>Name:</strong> <?= htmlspecialchars($user['Nom']) ?> <?= htmlspecialchars($user['Prénom']) ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($user['Email']) ?></p>
                            <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone_number']) ?></p>
                            <a href="edit_profile.php" class="btn btn-primary">  <i class="fas fa-user-edit"></i>Edit Profile</a>
  

                        </div>
                    </div>
                <?php else: ?>
                    <p>User not found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

       <?php include 'footer.php'; ?>


    <!-- Bootstrap core JavaScript -->
    <script src="../../Public/vendor/jquery/jquery.min.js"></script>
    <script src="../../Public/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Additional Scripts -->
    <script src="../../Public/assets/js/custom.js"></script>
    <script src="../../Public/assets/js/owl.js"></script>
    <script src="../../Public/assets/js/slick.js"></script>
    <script src="../../Public/assets/js/accordions.js"></script>

    <script language="text/Javascript">
        cleared[0] = cleared[1] = cleared[2] = 0; //set a cleared flag for each field
        function clearField(t) { //declaring the array outside of the
            if (!cleared[t.id]) { // function makes it static and global
                cleared[t.id] = 1; // you could use true and false, but that's more typing
                t.value = ''; // with more chance of typos
                t.style.color = '#fff';
            }
        }
    </script>
</body>

</html>