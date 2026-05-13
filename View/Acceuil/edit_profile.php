<?php
session_start();
require_once '../../config/config.php';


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

$id = $_SESSION['id_utilisateur'];
$pdo = config::getConnexion();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $phone = $_POST['phone'];

    // Basic validation
    if (!empty($nom) && !empty($prenom) && !empty($phone)) {
        $stmt = $pdo->prepare("UPDATE utilisateurs SET Nom = :nom, Prénom = :prenom, phone_number = :phone WHERE id_utilisateur = :id");
        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'phone' => $phone,
            'id' => $id
        ]);
        header("Location: view_profile.php");
        exit();
    }
}

// Fetch current user data
$stmt = $pdo->prepare("SELECT Nom, Prénom, phone_number FROM utilisateurs WHERE id_utilisateur = :id");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../../Public/vendor/bootstrap/css/bootstrap.min.css">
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

    label {
        color: #000 !important;
    }
</style>

<body>

    <?php require_once 'sidebar.php'; ?>

    <div class="page-heading header-text">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-md-12">
                    <div class="card mx-auto" style="max-width: 600px;">

                        <h2>Edit My Profile</h2>
                        <form method="POST">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['Nom']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($user['Prénom']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone_number']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Save Changes
                            </button>
                            <a href="view_profile.php" class="btn btn-secondary">
                                <i class="fa fa-times"></i> Cancel
                            </a>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Footer Starts Here -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-3 footer-item">
                    <h4>LogiXpress</h4>
                    <p>Forget waste. Embrace the future of delivery</p>
                    <ul class="social-icons">
                        <li><a rel="nofollow" href="#" target="_blank"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                    </ul>
                </div>
                <div class="col-md-3 footer-item">
                    <h4>Useful Links</h4>
                    <ul class="menu-list">
                        <li><a href="../clientpage.php">HomePage</a></li>
                        <li><a href="ajouterlivraison.php">Deliveries</a></li>
                        <li><a href="claim.php">Claims</a></li>
                        <li><a href="../FrontEmballage.php">Packages</a></li>
                        <li><a href="../meet.php">Meet</a></li>
                    </ul>
                </div>
                <div class="col-md-3 footer-item">
                    <h4>Additional Pages</h4>
                    <ul class="menu-list">

                        <li><a href="pages/about.php">About Us</a></li>
                        <li><a href="pages/blog.php">Blog</a></li>
                        <li><a href="pages/testimonials.php">Testimonials</a></li>
                        <li><a href="pages/terms.php">Terms</a></li>
                    </ul>
                </div>
                <div class="col-md-3 footer-item last-item">
                    <h4>Contact Us</h4>
                    <div class="contact-form">
                        <form id="contact footer-contact" action="" method="post">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <fieldset>
                                        <input name="name" type="text" class="form-control" id="name" placeholder="Full Name" required="">
                                    </fieldset>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <fieldset>
                                        <input name="email" type="text" class="form-control" id="email" pattern="[^ @]*@[^ @]*" placeholder="E-Mail Address" required="">
                                    </fieldset>
                                </div>
                                <div class="col-lg-12">
                                    <fieldset>
                                        <textarea name="message" rows="6" class="form-control" id="message" placeholder="Your Message" required=""></textarea>
                                    </fieldset>
                                </div>
                                <div class="col-lg-12">
                                    <fieldset>
                                        <button type="submit" id="form-submit" class="filled-button">Send Message</button>
                                    </fieldset>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="sub-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p>
                        Copyright © 2020 Company Name
                        - Template by: <a href="https://www.phpjabbers.com/">PHPJabbers.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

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