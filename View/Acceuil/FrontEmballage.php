<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../config/config.php';
require_once '../../Model/Emballage.php';
require_once '../../Controller/EmballageC.php';
require_once '../../Model/Commande.php';

// Initialisation du contrôleur
$emballageC = new EmballageC();

// Configuration de la pagination
$items_per_page = 6; // Nombre d'emballages par page
$current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($current_page - 1) * $items_per_page;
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
// Traitement de la commande
if (isset($_POST['commander'])) {
    try {
        $pdo = config::getConnexion();

        // Récupération et validation des données
        $id_emballage = isset($_POST['id_emballage']) ? intval($_POST['id_emballage']) : 0;
        $quantite = isset($_POST['quantite']) ? intval($_POST['quantite']) : 0;
        $prix_unitaire = isset($_POST['prix_unitaire']) ? floatval($_POST['prix_unitaire']) : 0;

        if ($id_emballage <= 0 || $quantite <= 0 || $prix_unitaire <= 0) {
            throw new Exception("Données de commande invalides");
        }

        $total = $quantite * $prix_unitaire;

        // Vérifier si l'emballage existe et son stock
        $stmt = $pdo->prepare("SELECT Stock_disponible, Nom_produit FROM emballages WHERE id_emballage = ?");
        $stmt->execute([$id_emballage]);
        $emballage = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$emballage) {
            throw new Exception("Emballage non trouvé");
        }

        if ($emballage['Stock_disponible'] < $quantite) {
            throw new Exception("Stock insuffisant. Stock disponible : " . $emballage['Stock_disponible']);
        }

        // Démarrer la transaction
        $pdo->beginTransaction();

        try {
            $id_client = $_SESSION['id_utilisateur'];
            $sql = "INSERT INTO commandes_emballages (id_emballage, id_client, Statut_commande, Total, Date_creation, quantite) 
        VALUES (?, ?, ?, ?, NOW(), ?)";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                $id_emballage,
                $id_client,
                'En attente',
                $total,
                $quantite
            ]);


            if (!$result) {
                throw new Exception("Erreur lors de l'insertion de la commande");
            }

            // Mettre à jour le stock
            $sql = "UPDATE emballages SET Stock_disponible = Stock_disponible - ? WHERE id_emballage = ?";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([$quantite, $id_emballage]);

            if (!$result) {
                throw new Exception("Erreur lors de la mise à jour du stock");
            }

            // Valider la transaction
            $pdo->commit();

            // Envoyer une réponse de succès
            echo "success";
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    } catch (Exception $e) {
        // En cas d'erreur, renvoyer un message d'erreur
        echo "error: " . $e->getMessage();
        exit();
    }
}

// Récupération des emballages avec pagination
try {
    $pdo = config::getConnexion();

    // Compter le total d'emballages
    $stmt = $pdo->query("SELECT COUNT(*) FROM emballages");
    $total_items = $stmt->fetchColumn();

    // Calculer la pagination
    $total_pages = ceil($total_items / $items_per_page);
    $current_page = min($current_page, max(1, $total_pages));
    $offset = ($current_page - 1) * $items_per_page;

    // Récupérer les emballages pour la page courante
    $stmt = $pdo->prepare("
        SELECT * FROM emballages 
        ORDER BY id_emballage 
        LIMIT :limit OFFSET :offset
    ");

    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
    $stmt->execute();

    $emballages = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $emballage = new Emballage(
            $row['Nom_produit'],
            $row['Categorie'],
            $row['Materiau'],
            $row['Prix_unitaire'],
            $row['Stock_disponible'],
            $row['image']
        );
        $emballage->setIdEmballage($row['id_emballage']);
        $emballages[] = $emballage;
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur lors de la récupération des emballages : " . $e->getMessage();
    $emballages = [];
    $total_items = 0;
    $total_pages = 1;
}

// Check if user is logged in
if (isset($_SESSION['id_utilisateur'])) {
    $id = $_SESSION['id_utilisateur'];
    try {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("SELECT Nom, Prénom, Email, phone_number, profile_picture FROM utilisateurs WHERE id_utilisateur = :id AND Type = 'Client'");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
}
$user_orders = [];
if (isset($_SESSION['id_utilisateur'])) {
    $id_client = $_SESSION['id_utilisateur'];

    try {
        $stmt = $pdo->prepare("
            SELECT ce.*, e.Nom_produit 
            FROM commandes_emballages ce
            JOIN emballages e ON ce.id_emballage = e.id_emballage
            WHERE ce.id_client = :id_client
            ORDER BY ce.Date_creation DESC
        ");
        $stmt->bindParam(':id_client', $id_client, PDO::PARAM_INT);
        $stmt->execute();
        $user_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur lors de la récupération des commandes : " . $e->getMessage();
    }
}
?>
  <?php
    if (session_status() === PHP_SESSION_NONE) {
        // session_start();
    }

    // Make sure $nombreReponses and $user are available or provide defaults
    if (!isset($nombreReponses)) $nombreReponses = 0;
    if (!isset($user) && isset($_SESSION['Nom'])) {
        $user = [
            'Nom' => $_SESSION['Nom'],
            'Prénom' => $_SESSION['Prénom'],
            'profile_picture' => $_SESSION['profile_picture'] ?? null
        ];
    }
    function isActive($page)
    {
        return strpos($_SERVER['REQUEST_URI'], $page) !== false ? 'active' : '';
    }
    ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Nos Emballages - LogiXpress</title>
    <link href="../../Public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../Public/assets/css/fontawesome.css">
    <link rel="stylesheet" href="../../Public/assets/css/style.css">
    <link rel="stylesheet" href="../../Public/assets/css/owl.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        .emballage-card {
            margin-bottom: 20px;
            transition: transform 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .emballage-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .emballage-image {
            height: 200px;
            object-fit: cover;
        }

        .alert {
            margin-top: 20px;
        }

        .quantity-input {
            width: 80px !important;
            text-align: center;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            margin-right: 10px;
        }

        .quantity-input:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
            outline: none;
        }

        .price-tag {
            font-size: 1.25rem;
            margin: 10px 0;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .prix-normal {
            font-weight: bold;
            color: #28a745;
        }

        .prix-barre {
            text-decoration: line-through !important;
            color: #6c757d !important;
            font-size: 0.9rem !important;
            font-weight: normal !important;
        }

        .prix-promo {
            color: #dc3545;
            font-weight: bold;
            font-size: 1.3rem;
        }

        .stock-info {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .order-form {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .btn-commander {
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }

        .quantity-container {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .quantity-label {
            margin-right: 10px;
            font-weight: 500;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto 30px;
        }

        .search-container .input-group-text {
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
        }

        .search-container .input-group-text:hover {
            background-color: #d63031 !important;
        }

        .search-container .form-control {
            border: 2px solid #f33f3f;
            padding: 10px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .search-container .form-control:focus {
            box-shadow: none;
            border-color: #d63031;
        }

        .emballage-item {
            transition: all 0.3s ease;
        }

        .emballage-item.hidden {
            display: none;
        }

        #noResults {
            transition: all 0.3s ease;
        }

        .filters-container {
            margin-top: 20px;
        }

        .filters-container .btn-group {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .filters-container .btn {
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filters-container .btn-outline-primary {
            color: #f33f3f;
            border-color: #f33f3f;
        }

        .filters-container .btn-outline-primary:hover,
        .filters-container .btn-outline-primary.active {
            background-color: #f33f3f;
            border-color: #f33f3f;
            color: white;
        }

        .filters-container .btn-outline-secondary {
            color: #6c757d;
            border-color: #6c757d;
        }

        .filters-container .btn-outline-secondary:hover,
        .filters-container .btn-outline-secondary.active {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }

        .filters-container .btn i {
            margin-left: 5px;
        }

        @media (max-width: 768px) {
            .filters-container .btn-group {
                width: 100%;
                margin-bottom: 10px;
            }

            .filters-container .btn {
                flex: 1;
            }
        }

        .sort-icon {
            margin-left: 5px;
            transition: all 0.3s ease;
        }

        .btn-outline-secondary .sort-icon {
            opacity: 0.5;
        }

        .btn-outline-secondary.active .sort-icon {
            opacity: 1;
        }

        .btn-outline-secondary:not(.active):hover .sort-icon {
            opacity: 0.8;
        }

        .sort-button {
            min-width: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sort-button i {
            margin-left: 8px;
        }

        /* Nouveaux styles pour les prix */
        .price-container {
            padding: 10px;
            margin: 10px 0;
        }

        .old-price {
            display: block;
            text-decoration: line-through;
            color: #999;
            font-size: 0.9em;
            margin-bottom: 5px;
        }

        .current-price {
            display: block;
            font-size: 1.2em;
            font-weight: bold;
            color: #28a745;
        }

        .promotional-price {
            display: block;
            font-size: 1.3em;
            font-weight: bold;
            color: #dc3545;
        }

        /* Styles améliorés pour les images */
        .emballage-image-container {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .emballage-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .emballage-card:hover .emballage-image {
            transform: scale(1.05);
        }

        .no-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            color: #6c757d;
            font-size: 1.2rem;
        }

        .chatbot-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .chatbot-button {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #f33f3f;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .chatbot-button i {
            color: white;
            font-size: 24px;
        }

        .chatbot-button:hover {
            transform: scale(1.1);
            background: #e63535;
        }

        .chatbot-box {
            position: absolute;
            bottom: 80px;
            right: 0;
            width: 400px;
            height: 400px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            display: none;
            flex-direction: column;
        }

        .chatbot-header {
            padding: 15px;
            background: #f33f3f;
            color: white;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chatbot-header h5 {
            margin: 0;
            font-size: 16px;
        }

        .close-chat {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }

        .chatbot-messages {
            flex-grow: 1;
            padding: 15px;
            overflow-y: auto;
        }

        .message {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 10px;
            max-width: 80%;
        }

        .user-message {
            background: #f0f0f0;
            margin-left: auto;
        }

        .bot-message {
            background: #f8e3e3;
        }

        .chatbot-input {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }

        .chatbot-input input {
            flex-grow: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
        }

        .chatbot-input button {
            background: #f33f3f;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .chatbot-input button:hover {
            background: #e63535;
            transform: scale(1.1);
        }
    </style>
    <style>
        .card-header {
            display: flex;
            align-items: center;
            background-color: #2ecc71;
            /* Unigreen color */
            color: white;
            padding: 15px;
            border-radius: 10px;
            /* Rounded edges for the header */
            position: absolute;
            top: -35px;
            left: 2px;
            width: calc(100% - 10px);
            /* To fit with the card width */
        }

        .icon {
            background: #2ecc71;
            /* Unigreen color */
            color: white;
            border-radius: 5px;
            /* Now it's rectangular */
            padding: 20px;
            margin-right: 10px;
            margin-bottom: 15px;
        }

        .card {
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
        }

        .btn-primary {
            background-color: #2ecc71;
            border-color: #2ecc71;
        }

        .btn-primary:hover {
            background-color: #27ae60;
            border-color: #27ae60;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        table.dataTable {
            font-size: 15px;
            font-weight: 400;
        }

        table.dataTable thead {
            background-color: #2ecc71;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        table.dataTable tbody td {
            vertical-align: middle;
            padding: 12px 10px;
        }

        table.dataTable tbody tr:hover {
            background-color: #f9f9f9;
            cursor: pointer;
        }

        .btn-sm i {
            margin-right: 5px;
        }

        table.dataTable tbody tr {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            text-align: left;
        }

        table.dataTable tbody tr:hover {
            transform: scale(1.02);
            background-color: #f9f9f9;
            /* Optional: For a light hover effect */
            cursor: pointer;
            /* Adds a pointer cursor on hover */
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
.page-heading {
  background-image: url("b.jpg");
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 100%;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
}
</style>

</head>
<?php include 'header.php'; ?>


<body>
    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
      .profile-icon {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          object-fit: cover;
          margin-right: 10px;
      }

      .dropdown-menu {
          animation: fadeInDown 0.3s ease-in-out;
      }

      @keyframes fadeInDown {
          from {
              opacity: 0;
              transform: translateY(-10px);
          }

          to {
              opacity: 1;
              transform: translateY(0);
          }
      }

      .nav-link:hover,
      .dropdown-item:hover {
          color: #2ecc71 !important;
          transition: background-color 0.3s, color 0.3s;
      }

      .navbar {
          height: 80px;
          display: flex;
          align-items: center;
      }

      .nav-item.active .nav-link {
          font-weight: bold;
          color: #2ecc71 !important;
      }
  </style>
  <style>  .social-icons a {
            color: #2ecc71;
            font-size: 24px;
            margin: 0 10px;
            transition: 0.3s;
        }

        .social-icons a:hover {
            color: #27ae60;
        }
        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2ecc71;
        }
</style>
      <div class="sub-header">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-xs-12">
                    <ul class="left-info">
                        <li><a href="#"><i class="fa fa-envelope"></i> logixpress@gmail.com</a></li>
                        <li><a href="#"><i class="fa fa-phone"></i> +216 56 207 742</a></li>
                    </ul>
                </div>
                <div class="col-md-4 text-right">
                    <i class="bx bxl-facebook"></i>
                    <i class="bx bxl-twitter"></i>
                    <i class="bx bxl-linkedin"></i>
                </div>
            </div>
        </div>
    </div>

    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="clientpage.php">
                    <div class="text-start">
                        <img src="http://localhost/Project/Public/assets/images/logo.png" alt="LogiXpress Logo" height="50">
                    </div>
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ml-auto">

                        <li class="nav-item <?php echo isActive('clientpage.php'); ?>">
                            <a class="nav-link" href="clientpage.php">
                                <i class="fas fa-home me-2"></i> Home
                            </a>
                        </li>

                        <li class="nav-item <?php echo isActive('meet.php'); ?>">
                            <a class="nav-link" href="meet.php">
                                <i class="fas fa-users"></i> Meet
                            </a>
                        </li>

                        <li class="nav-item <?php echo isActive('FrontEmballage.php'); ?>">
                            <a class="nav-link" href="FrontEmballage.php">
                                <i class="fas fa-box-open"></i> Packages
                            </a>
                        </li>

                        <li class="nav-item <?php echo isActive('claim.php'); ?>">
                            <a class="nav-link <?php echo ($nombreReponses > 0 ? 'text-danger' : ''); ?>" href="pages/claim.php">
                                <i class="material-icons">report</i> Claims
                                <?php if ($nombreReponses > 0): ?>
                                    <span class="badge bg-danger text-white"><?php echo $nombreReponses; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>

                        <li class="nav-item dropdown <?php echo isActive('about'); ?>">
                            <a class="dropdown-toggle nav-link" data-toggle="dropdown" href="#" role="button">
                                <i class="fas fa-info-circle"></i> About
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="pages/about.php"><i class="fas fa-building"></i> About Us</a>
                                <a class="dropdown-item" href="pages/blog.php"><i class="fas fa-blog"></i> Blog</a>
                                <a class="dropdown-item" href="pages/testimonials.php"><i class="fas fa-comment-dots"></i> Testimonials</a>
                                <a class="dropdown-item" href="pages/terms.php"><i class="fas fa-file-contract"></i> Terms</a>
                            </div>
                        </li>

                        <li class="nav-item dropdown <?php echo isActive('delivery'); ?>">
                            <a class="dropdown-toggle nav-link" data-toggle="dropdown" href="#" role="button">
                                <i class="fas fa-truck"></i> Deliveries
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="pages/ajouterlivraison.php"><i class="fas fa-plus-circle"></i> Add Delivery</a>
                                <a class="dropdown-item" href="pages/ListeLiv.php"><i class="fas fa-list"></i> List of Deliveries</a>
                                <a class="dropdown-item" href="pages/map.php"><i class="fas fa-map-marked-alt"></i> Map of Deliveries</a>
                            </div>
                        </li>
                        <li class="nav-item <?php echo isActive('forumCandidat.php'); ?>">
                          <a class="nav-link" href="../Acceuil/entretienRh/forumCandidat.php">
                              <i class="fa fa-user-plus me-2"></i> Join Us
                          </a>
                      </li>

                        <?php if (isset($_SESSION['user_id'])) { ?>
                            <li class="nav-item <?php echo isActive('clientpage.php'); ?>">
                                <a class="nav-link" href="clientpage.php">My Profile</a>
                            </li>
                        <?php } else { ?>
                            <li class="nav-item dropdown <?php echo isActive('signin/basic.php') || isActive('signup/signup.php') ? 'active' : ''; ?>">
                                <a class="dropdown-toggle nav-link" data-toggle="dropdown" href="#" role="button">
                                    <i class="fas fa-user"></i> Account
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item <?php echo isActive('signin/basic.php'); ?>" href="signin/basic.php">
                                        <i class="fas fa-sign-in-alt me-2"></i> Sign in
                                    </a>
                                    <a class="dropdown-item <?php echo isActive('signup/signup.php'); ?>" href="signup/signup.php">
                                        <i class="fas fa-user-plus me-2"></i> Register / Sign Up
                                    </a>
                                      <a class="dropdown-item" href="../../View/Back_Office/Réclamations/logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i> Log Out
                                </a>
                                </div>
                            </li>

                        <?php } ?>

                        <?php if (isset($_SESSION['id_utilisateur'])) { ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" data-toggle="dropdown">
                                    <?php
                                    if (!empty($user['profile_picture'])) {
                                        echo '<img src="data:image/jpeg;base64,' . base64_encode($user['profile_picture']) . '" alt="Profile Icon" class="profile-icon" />';
                                    } else {
                                        echo '<i class="fa fa-user-circle" style="font-size: 40px; margin-right: 10px;"></i>';
                                    }
                                    ?>
                                    <span><?php echo htmlspecialchars($user['Nom'] . ' ' . $user['Prénom']); ?></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="view_profile.php"><i class="fas fa-user-circle me-2"></i> My Profile</a>
                                    <a class="dropdown-item" href="virw_pro.php"><i class="fas fa-user-edit me-2"></i> Edit Profile</a>
                                
                                </div>
                            </li>
                        <?php } ?>
                        <?php if (isset($_SESSION['id_utilisateur'])): ?>
                            <li class="nav-item d-flex align-items-center">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary position-relative ms-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#mesCommandesModal"
                                    title="My Orders">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                                        <?= count($user_orders) ?>
                                    </span>

                                </button>

                            </li>
                        <?php endif; ?>

                    </ul>
                </div>
            </div>
        </nav>
    </header>
     <div class="page-heading header-text">
           <div class="services">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-heading">
                        <h2>Our <em>Packages</em></h2>
                        <span>Select the packaging that suits your needs</span>
                    </div>

                    <div class="search-container mb-4">
                        <div class="input-group">
                            <input type="text"
                                id="searchEmballage"
                                class="form-control"
                                placeholder="Search..."
                                style="border-radius: 25px 0 0 25px;">
                            <div class="input-group-append">
                                <span class="input-group-text" style="border-radius: 0 25px 25px 0; background-color: #f33f3f; color: white;">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Ajout des boutons de filtrage et tri -->
                    <div class="filters-container mb-4">
                        <div class="row justify-content-center">
                            <div class="col-md-auto mb-2">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary active" data-filter="all">
                                        All Products </button>
                                    <button type="button" class="btn btn-outline-primary" data-filter="in-stock">
                                        In Stock </button>
                                    <button type="button" class="btn btn-outline-primary" data-filter="out-of-stock">
                                        Out Of Stock </button>
                                </div>
                            </div>
                            <div class="col-md-auto mb-2">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-secondary sort-button" data-sort="price-asc">
                                        Price <i class="fas fa-sort-amount-up-alt sort-icon"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary sort-button" data-sort="price-desc">
                                        Price <i class="fas fa-sort-amount-down-alt sort-icon"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Conteneur pour les emballages -->
                <div id="emballagesContainer" class="row w-100">
                    <?php foreach ($emballages as $emballage): ?>
                        <div class="col-md-4 emballage-item"
                            data-nom="<?= htmlspecialchars(strtolower($emballage->getNomProduit())) ?>"
                            data-prix="<?= $emballage->getPrixUnitaire() ?>"
                            data-stock="<?= $emballage->getStockDisponible() ?>">
                            <div class="card emballage-card">
                                <div class="emballage-image-container">
                                    <?php
                                    $imagePath = $emballage->getImage();

                                    // Vérifier si l'image existe
                                    if (!empty($imagePath)) {
                                        // Nettoyer le chemin de l'image
                                        $imagePath = str_replace('\\', '/', $imagePath);

                                        // Construire le chemin complet pour la vérification
                                        $fullPath = dirname(dirname(dirname(__FILE__))) . '/' . $imagePath;
                                        $fullPath = str_replace(['\\', '//'], '/', $fullPath);

                                        // Vérifier si le fichier existe
                                        $imageExists = file_exists($fullPath);

                                        if ($imageExists) {
                                            // Construire l'URL relative depuis View/Acceuil/
                                            $displayPath = '../../' . $imagePath;
                                    ?>
                                            <img src="<?= htmlspecialchars($displayPath) ?>"
                                                class="emballage-image"
                                                alt="<?= htmlspecialchars($emballage->getNomProduit()) ?>"
                                                loading="lazy"
                                                onerror="this.onerror=null; this.src='../../Public/assets/images/no-image.png';">
                                        <?php
                                        } else {
                                        ?>
                                            <img src="../../Public/assets/images/no-image.png"
                                                class="emballage-image"
                                                alt="Image non trouvée">
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <img src="../../Public/assets/images/no-image.png"
                                            class="emballage-image"
                                            alt="Aucune image">
                                    <?php } ?>
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($emballage->getNomProduit()) ?></h5>

                                    <div class="price-container">
                                        <?php
                                        try {
                                            $prixOriginal = $emballage->getPrixUnitaire();
                                            $prixActuel = $prixOriginal; // Par défaut, même prix

                                            // Récupérer le prix actuel de la base de données
                                            $pdo = config::getConnexion();
                                            $stmt = $pdo->prepare("SELECT Prix_unitaire FROM emballages WHERE id_emballage = ?");
                                            $stmt->execute([$emballage->getIdEmballage()]);
                                            $prixBDD = $stmt->fetchColumn();

                                            if ($prixBDD !== false) {
                                                $prixActuel = $prixBDD;
                                            }

                                            if ($prixActuel < $prixOriginal) {
                                                // Affichage du prix en promotion
                                                echo '<div class="old-price">Prix initial : ' . number_format($prixOriginal, 2, ',', ' ') . ' TDN</div>';
                                                echo '<div class="promotional-price">Prix promotionnel : ' . number_format($prixActuel, 2, ',', ' ') . ' TDN</div>';
                                            } else {
                                                // Affichage du prix normal
                                                echo '<div class="current-price">' . number_format($prixActuel, 2, ',', ' ') . ' TDN</div>';
                                            }
                                        } catch (Exception $e) {
                                            // En cas d'erreur, afficher le prix original
                                            echo '<div class="current-price">' . number_format($prixOriginal, 2, ',', ' ') . ' TDN</div>';
                                            error_log("Erreur lors de la récupération du prix: " . $e->getMessage());
                                        }
                                        ?>
                                    </div>

                                    <div class="stock-info">
                                        Available Stock: <?= $emballage->getStockDisponible() ?>
                                    </div>

                                    <form method="POST" action="" class="order-form">
                                        <input type="hidden" name="id_emballage" value="<?= $emballage->getIdEmballage() ?>">
                                        <input type="hidden" name="prix_unitaire" value="<?= $emballage->getPrixUnitaire() ?>">

                                        <?php if ($emballage->getStockDisponible() > 0): ?>
                                            <div class="quantity-container">
                                                <label for="quantite_<?= $emballage->getIdEmballage() ?>" class="quantity-label">
                                                    Quantity :
                                                </label>
                                                <input type="number"
                                                    id="quantite_<?= $emballage->getIdEmballage() ?>"
                                                    name="quantite"
                                                    class="form-control quantity-input"
                                                    value="1"
                                                    min="1"
                                                    max="<?= $emballage->getStockDisponible() ?>"
                                                    required>
                                            </div>
                                            <button type="submit"
                                                name="commander"
                                                class="btn btn-primary btn-commander w-100">
                                                Add to Cart
                                            </button>
                                        <?php else: ?>
                                            <button type="button"
                                                class="btn btn-secondary btn-commander w-100"
                                                disabled>
                                                Out Of Stock
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Message "Aucun résultat" -->
                <div id="noResults" class="col-12 text-center mt-4" style="display: none;">
                    <div class="alert alert-info">
                        No packaging matches your search. </div>
                </div>

                <!-- Pagination -->
                <div class="row mt-4">
                    <div class="col-12">
                        <nav aria-label="Navigation des pages">
                            <ul class="pagination justify-content-center">
                                <?php if ($current_page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $current_page - 1 ?>" aria-label="Précédent">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?= $i === $current_page ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($current_page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $current_page + 1 ?>" aria-label="Suivant">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                        <div class="text-center mt-2">
                            <small class="text-muted">
                                Page <?= $current_page ?> of <?= $total_pages ?>
                                (<?= $total_items ?> products in total)
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <div class="modal fade" id="mesCommandesModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">My Purchases</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($user_orders)): ?>
                        <h3>My Orders</h3>
                        <table id="ordersTable" class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Total Price</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user_orders as $order): ?>
                                    <tr>
                                        <td style="color: black;"><?= htmlspecialchars($order['Nom_produit']) ?></td>
                                        <td><?= $order['quantite'] ?></td>
                                        <td><?= $order['Total'] ?></td>
                                        <td><?= $order['Statut_commande'] ?></td>
                                        <td><?= $order['Date_creation'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No Orders Found.</p>
                    <?php endif; ?>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" title="Fermer">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="container">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="container">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Emballages Section -->
    

    <!-- Chatbot -->
    <div class="chatbot-container">
        <div class="chatbot-button" onclick="toggleChat()">
            <i class="fas fa-comments"></i>
        </div>
        <div class="chatbot-box" id="chatBox">
            <div class="chatbot-header">
                <h5>LogiXpress Assistant</h5>

                <button class="close-chat" onclick="toggleChat()">×</button>
            </div>
            <div class="chatbot-messages" id="chatMessages">
                <div class="message bot-message">
                    Hello! I'm the LogiXpress assistant. How can I help you? </div>
            </div>
            <div class="chatbot-input">
                <input type="text" id="userInput" placeholder="Write Your Message..." onkeypress="handleKeyPress(event)">
                <button onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
                <button onclick="demarrerReconnaissance()">🎤</button>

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

    <!-- Ajouter juste avant la fermeture du body -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script>
        function clearField(t) {
            t.value = '';
            t.style.color = '#fff';
        }

        // Gestion du preloader
        $(window).on('load', function() {
            if ($('#preloader').length) {
                $('#preloader').delay(100).fadeOut('slow', function() {
                    $(this).remove();
                });
            }
        });

        // Script pour la recherche d'emballages
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchEmballage');
            const emballages = document.querySelectorAll('.emballage-item');
            const noResults = document.getElementById('noResults');
            let currentFilter = 'all';
            let currentSort = null;

            // Fonction de filtrage combiné (recherche + stock)
            function filterEmballages() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                let hasResults = false;

                emballages.forEach(emballage => {
                    const nom = emballage.getAttribute('data-nom');
                    const stock = parseInt(emballage.getAttribute('data-stock'));
                    let shouldShow = nom.includes(searchTerm);

                    // Appliquer le filtre de stock
                    if (currentFilter === 'in-stock') {
                        shouldShow = shouldShow && stock > 0;
                    } else if (currentFilter === 'out-of-stock') {
                        shouldShow = shouldShow && stock === 0;
                    }

                    emballage.style.display = shouldShow ? '' : 'none';
                    if (shouldShow) hasResults = true;
                });

                noResults.style.display = hasResults ? 'none' : 'block';

                // Réappliquer le tri si nécessaire
                if (currentSort) {
                    sortEmballages(currentSort);
                }
            }

            // Fonction pour trier les emballages
            function sortEmballages(sortType) {
                const container = document.getElementById('emballagesContainer');
                const emballagesArray = Array.from(document.querySelectorAll('.emballage-item:not([style*="display: none"])'));

                emballagesArray.sort((a, b) => {
                    const priceA = parseFloat(a.getAttribute('data-prix'));
                    const priceB = parseFloat(b.getAttribute('data-prix'));

                    if (sortType === 'price-asc') {
                        return priceA - priceB;
                    } else if (sortType === 'price-desc') {
                        return priceB - priceA;
                    }
                    return 0;
                });

                // Réorganiser les éléments dans le DOM
                emballagesArray.forEach(emballage => {
                    container.appendChild(emballage);
                });
            }

            // Écouteurs d'événements pour la recherche
            searchInput.addEventListener('input', filterEmballages);
            searchInput.addEventListener('search', filterEmballages);

            // Écouteurs d'événements pour les filtres de stock
            document.querySelectorAll('.filters-container [data-filter]').forEach(button => {
                button.addEventListener('click', function() {
                    document.querySelectorAll('[data-filter]').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    this.classList.add('active');
                    currentFilter = this.getAttribute('data-filter');
                    filterEmballages();
                });
            });

            // Écouteurs d'événements pour le tri
            document.querySelectorAll('[data-sort]').forEach(button => {
                button.addEventListener('click', function() {
                    const wasActive = this.classList.contains('active');
                    document.querySelectorAll('[data-sort]').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    if (!wasActive) {
                        this.classList.add('active');
                        currentSort = this.getAttribute('data-sort');
                        sortEmballages(currentSort);
                    } else {
                        currentSort = null;
                        // Revenir à l'ordre initial
                        filterEmballages();
                    }
                });
            });
        });

        function toggleChat() {
            const chatBox = document.getElementById('chatBox');
            if (chatBox.style.display === 'none' || !chatBox.style.display) {
                chatBox.style.display = 'flex';
            } else {
                chatBox.style.display = 'none';
            }
        }

        function handleKeyPress(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }

        // Fonction pour rechercher un emballage
        function findEmballage(searchTerm) {
            const emballages = document.querySelectorAll('.emballage-item');
            let foundEmballages = [];

            emballages.forEach(emballage => {
                const nomProduit = emballage.querySelector('.card-title').textContent.toLowerCase();
                if (nomProduit.includes(searchTerm.toLowerCase())) {
                    const prix = emballage.querySelector('.current-price, .promotional-price').textContent;
                    const stock = emballage.querySelector('.stock-info').textContent;
                    const categorie = emballage.querySelector('.card-body').textContent.match(/Catégorie\s*:\s*([^\n]+)/)?.[1] || '';
                    const materiau = emballage.querySelector('.card-body').textContent.match(/Matériau\s*:\s*([^\n]+)/)?.[1] || '';

                    foundEmballages.push({
                        nom: nomProduit,
                        prix: prix,
                        stock: stock,
                        categorie: categorie,
                        materiau: materiau
                    });
                }
            });

            return foundEmballages;
        }

        function formatEmballageInfo(emballage) {
            return `📦 Packaging informations "${emballage.nom}" :\n` +
                `💰 ${emballage.prix}\n` +
                `📊 ${emballage.stock}\n` +
                (emballage.categorie ? `🏷️ Category : ${emballage.categorie}\n` : '') +
                (emballage.materiau ? `🔧 Materiel : ${emballage.materiau}\n` : '') +
                `\nYou can order this packaging directly from the page !`;
        }

        function sendMessage() {
    const input = document.getElementById('userInput');
    const message = input.value.trim();

    if (message) {
        addMessage(message, 'user-message');

        setTimeout(() => {
            let response = '';
            const messageLower = message.toLowerCase();

            // Si l'utilisateur parle de packaging
            if (messageLower.includes('packaging')) {
                response = "We offer several packaging options:\n1. Kraft Paper Bag\n2. Corrugated Cardboard Box\n3. Gift Box with Ribbon\n4. Clothing box\n\nWhich one would you like to choose?";
            }

            else if (messageLower.includes('kraft paper bag')) {
    const response = `Great choice! Here's how the Kraft Paper Bag looks like:<br>
    <img src="http://localhost/Project/kraft_paper_bag.jfif" alt="Kraft Paper Bag" style="max-width: 200px; margin-top: 10px;" />`;
    addMessage(response, 'bot-message');
    return;
}


// Corrugated Cardboard Box
else if (messageLower.includes('corrugated cardboard box')) {
    const response = `The Corrugated Cardboard Box is a strong and eco-friendly option, perfect for shipping.<br>
    <img src="http://localhost/Project/corrugated_cardboard_box.jfif" alt="Corrugated Cardboard Box" style="max-width: 200px; margin-top: 10px;" />`;
    addMessage(response, 'bot-message');
    return;
}

// Gift Box with Ribbon
else if (messageLower.includes('gift box with ribbon')) {
    const response = `The Gift Box with Ribbon is elegant and ideal for presenting special gifts.<br>
    <img src="http://localhost/Project/gift_box_with_ribbon.jfif" alt="Gift Box with Ribbon" style="max-width: 200px; margin-top: 10px;" />`;
    addMessage(response, 'bot-message');
    return;
}

// Clothing Packaging
else if (messageLower.includes('clothing box')) {
    const response = `The Clothing Packaging is designed to protect garments while offering a sleek presentation.<br>
    <img src="http://localhost/Project/clothing_packaging.jfif" alt="Clothing Packaging" style="max-width: 200px; margin-top: 10px;" />`;
    addMessage(response, 'bot-message');
    return;
}

            // Autres questions classiques
            else if (messageLower.includes('hello') || messageLower.includes('hi')) {
                response = "Hello! Welcome to LogiXpress. How can I assist you today?";
            } else if (messageLower.includes('price') || messageLower.includes('cost') || messageLower.includes('rate')) {
                response = "Our packaging prices vary depending on the type and size. You can see all prices directly on the page. We occasionally offer great promotions. Would you like details about a specific package?";
            } else if (messageLower.includes('stock') || messageLower.includes('available') || messageLower.includes('availability')) {
                response = "The available stock is displayed for each package. If a product is out of stock, it will be clearly indicated. You can place an order as long as stock is available.";
            } else if (messageLower.includes('order') || messageLower.includes('buy') || messageLower.includes('purchase')) {
                response = "To place an order:\n1. Choose your package\n2. Select the desired quantity\n3. Click the 'Order' button\nPlease make sure you are logged in to complete your purchase.";
            } else if (messageLower.includes('category') || messageLower.includes('type') || messageLower.includes('material')) {
                response = "We offer different packaging categories with various materials. You can filter the products by category using the filter buttons at the top of the page.";
            } else if (messageLower.includes('image') || messageLower.includes('photo') || messageLower.includes('view')) {
                response = "Each package is shown with an image. Click on a package to see more details. If no image is available, a default one will be displayed.";
            } else if (messageLower.includes('search') || messageLower.includes('find') || messageLower.includes('look for')) {
                response = "You can use the search bar at the top of the page to quickly find a specific package. The search works in real-time!";
            } else if (messageLower.includes('page') || messageLower.includes('next') || messageLower.includes('previous')) {
                response = "Packages are displayed in pages for better navigation. Use the pagination buttons at the bottom of the page to see more products.";
            } else if (messageLower.includes('contact') || messageLower.includes('help') || messageLower.includes('support')) {
                response = "For any additional questions, our team is available to help you. You can contact us through the contact form or by phone.";
            } else if (messageLower.includes('delivery') || messageLower.includes('shipping') || messageLower.includes('delay')) {
                response = "Delivery times depend on your location. Once your order is confirmed, you can track its status in your customer area.";
            } else if (messageLower.includes('payment') || messageLower.includes('pay') || messageLower.includes('checkout')) {
                response = "We accept several secure payment methods. Payment is made when confirming your order.";
            } else if (messageLower.includes('thank you') || messageLower.includes('thanks') || messageLower.includes('goodbye')) {
                response = "You're welcome! Feel free to ask if you have any other questions. Enjoy browsing LogiXpress!";
            }

            // Message par défaut
            else {
                response = "I can assist you with:\n- Product information\n- Prices and availability\n- The ordering process\n- Searching for packages\n- Delivery questions\nYou can also type the name of a package to see its details!";
            }

            addMessage(response, 'bot-message');
        }, 500);

        input.value = '';
    }
}

        // Synthèse vocale

        function parler(texte) {
            const utterance = new SpeechSynthesisUtterance(texte);
            utterance.lang = 'en-US';
            speechSynthesis.speak(utterance);
            ajouterMessage("🤖", texte);
        }

        // Reconnaissance vocale
        function demarrerReconnaissance() {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SpeechRecognition) {
                alert("Your browser does not support voice recognition.");
                return;
            }

            const recognition = new SpeechRecognition();
            recognition.lang = 'en-US';
            recognition.start();

            recognition.onresult = function(event) {
                const resultat = event.results[0][0].transcript;
                ajouterMessage("👤", resultat);
                traiterMessage(resultat);
            };

            recognition.onerror = function(event) {
                alert("Erreur : " + event.error);
            };
        }

        // Réponses simples du chatbot
        function traiterMessage(message) {
            message = message.toLowerCase();

            if (/hello|hi/.test(message)) {
                speak("Hello!");
            } else if (/how are you|how's it going/.test(message)) {
                speak("I'm doing great, thank you!");
            } else if (/order|how.*to.*order/.test(message)) {
                speak("There is an order button above each product.");
            } else if (/price|how.*much.*does.*it.*cost/.test(message)) {
                speak("Prices are displayed on our page.");
            } else if (/goodbye|see you/.test(message)) {
                speak("Goodbye!");
            } else if (/thank you|ok.*thank you/.test(message)) {
                speak("You're welcome!");
            } else {
                speak("Sorry, I didn't understand.");
            }


        }

        // Ajouter message à l’interface
        function ajouterMessage(auteur, texte) {
            const p = document.createElement("p");
            p.textContent = `${auteur} : ${texte}`;
            chatDiv.appendChild(p);
        }

        function addMessage(text, className) {
    const messagesContainer = document.getElementById('chatMessages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${className}`;
    messageDiv.innerHTML = text; // ✅ permet d'afficher une image ou d'autres balises HTML
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}


        // Fonction pour demander la permission des notifications
        function requestNotificationPermission() {
            if (!("Notification" in window)) {
                console.log("Ce navigateur ne supporte pas les notifications desktop");
                return;
            }

            if (Notification.permission !== "granted" && Notification.permission !== "denied") {
                Notification.requestPermission().then(function(permission) {
                    if (permission === "granted") {
                        console.log("Permission des notifications accordée");
                    }
                });
            }
        }

        // Fonction pour envoyer une notification
        function sendNotification(title, message) {
            Toastify({
                text: message,
                duration: 5000,
                gravity: "bottom",
                position: "right",
                backgroundColor: "#f33f3f",
                stopOnFocus: true,
                onClick: function() {},
                close: true,
                style: {
                    background: "linear-gradient(to right, #f33f3f, #e63535)",
                    borderRadius: "10px",
                    padding: "15px",
                    fontSize: "14px",
                    boxShadow: "0 4px 12px rgba(0,0,0,0.15)"
                }
            }).showToast();

            // Jouer un son de notification (optionnel)
            const audio = new Audio('../../Public/assets/sounds/notification.mp3');
            audio.play().catch(e => console.log('Audio autoplay was prevented'));
        }

        // Demander la permission dès le chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            requestNotificationPermission();
        });

        // Modifier le traitement du formulaire de commande
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form.order-form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const quantite = formData.get('quantite');
                    const prix = formData.get('prix_unitaire');
                    const total = quantite * prix;
                    const nomProduit = this.closest('.card').querySelector('.card-title').textContent;

                    // Ajouter la quantité au FormData
                    formData.append('commander', '1'); // Pour déclencher le traitement PHP

                    // Envoyer le formulaire via AJAX avec les en-têtes appropriés
                    fetch(window.location.href, {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Erreur réseau');
                            }
                            return response.text();
                        })
                        .then(data => {
                            if (data.includes('error')) {
                                throw new Error(data);
                            }

                            // Créer le message de notification
                            const message = `✅ Order successful !\n\n🛍️ ${nomProduit}\n📦 Quantity : ${quantite}\n💰 Total : ${total.toFixed(2)}TDN`;

                            // Envoyer la notification
                            sendNotification("LogiXpress Order", message);

                            // Rediriger après un court délai
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        })
                        .catch(error => {
                            console.error('Erreur:', error);
                            // Notification d'erreur
                            Toastify({
                                text: "❌ An error occurred while ordering : " + error.message,
                                duration: 3000,
                                gravity: "bottom",
                                position: "right",
                                backgroundColor: "#dc3545",
                                stopOnFocus: true,
                                close: true
                            }).showToast();
                        });
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#ordersTable').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json" // en français
                },
                responsive: true,
                paging: true,
                searching: true,
                ordering: true
            });
        });
    </script>
    <!-- DataTables CSS -->

    <!-- jQuery (nécessaire pour DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>

</html>