<?php
// Démarrer la session et la gestion des erreurs avant tout output
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../../config/config.php';
require_once '../../../Model/Emballage.php';
require_once '../../../Controller/EmballageC.php';
require_once '../../../Model/Commande.php';
require_once '../../../Controller/CommandeC.php';
require_once '../../../vendor/autoload.php';

$pdf = new \TCPDF();

// Vérifier si TCPDF est disponible
if (file_exists('../../../vendor/autoload.php')) {
    require_once '../../../vendor/autoload.php';
} else {
    $_SESSION['error'] = "La bibliothèque TCPDF n'est pas installée. Veuillez exécuter 'composer install'.";
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Initialisation des contrôleurs
$emballageC = new EmballageC();
$commandeC = new CommandeC();

// Traitement de la restauration
if (isset($_POST['restore'])) {
    if (!isset($_POST['id_emballage'])) {
        $_SESSION['error'] = "ID d'emballage manquant pour la restauration";
    } else {
        $id = $_POST['id_emballage'];
        $pdo = config::getConnexion();
        try {
            $stmt = $pdo->prepare("UPDATE emballages SET deleted = 0, deleted_at = NULL WHERE id_emballage = ?");
            if ($stmt->execute([$id])) {
                $_SESSION['success'] = "Emballage restauré avec succès !";
            }
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
    }
}

// Configuration de la pagination
$items_per_page = 5; // Réduire le nombre d'éléments par page
$current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($current_page - 1) * $items_per_page;

// Récupération de tous les emballages avec pagination optimisée
try {
    $pdo = config::getConnexion();
    // Compter le total d'emballages
    $stmt = $pdo->query("SELECT COUNT(*) FROM emballages");
    $total_items = $stmt->fetchColumn();

    // Calculer la pagination
    $total_pages = ceil($total_items / $items_per_page);
    $current_page = min($current_page, max(1, $total_pages)); // Assure que la page est valide
    $offset = ($current_page - 1) * $items_per_page;

    // Récupérer les emballages pour la page courante avec une requête optimisée
    $stmt = $pdo->prepare("
        SELECT e.*, 
               CASE 
                   WHEN e.image IS NOT NULL AND e.image != '' 
                   THEN 1
                   ELSE 0 
               END as has_image
        FROM emballages e 
        ORDER BY e.id_emballage 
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

// Fonction pour gérer l'upload d'image
function handleImageUpload($file)
{
    // Vérifier si un fichier a été uploadé
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return null;
    }

    // Vérifier le type de fichier
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed_types)) {
        throw new Exception("Type de fichier non autorisé. Seuls JPG, PNG et GIF sont acceptés.");
    }

    // Vérifier la taille (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception("L'image est trop grande. Taille maximum : 5MB");
    }

    // Créer le dossier @img s'il n'existe pas
    $upload_dir = dirname(dirname(dirname(dirname(__FILE__)))) . '/@img';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Générer un nom unique pour l'image
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = uniqid() . '_' . time() . '.' . $extension;
    $upload_path = $upload_dir . '/' . $new_filename;

    // Déplacer le fichier
    if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
        throw new Exception("Erreur lors de l'upload de l'image");
    }

    return '@img/' . $new_filename;
}

// Fonction pour générer le PDF
function generatePDF($emballages)
{
    try {
        // Créer un nouveau document PDF
        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8');

        // Définir les informations du document
        $pdf->SetCreator('LogiXpress');
        $pdf->SetAuthor('LogiXpress Admin');
        $pdf->SetTitle('Liste des Emballages');

        // Supprimer les en-têtes et pieds de page par défaut
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        $pdf->AddPage();
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 15, 'Liste des Emballages - LogiXpress', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 10, 'Date: ' . date('d/m/Y'), 0, 1, 'R');

        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetFillColor(46, 204, 113); // Vert
        $pdf->SetTextColor(255);
        $pdf->Cell(20, 10, 'ID', 1, 0, 'C', true);
        $pdf->Cell(60, 10, 'Nom du produit', 1, 0, 'C', true);
        $pdf->Cell(40, 10, 'Catégorie', 1, 0, 'C', true);
        $pdf->Cell(40, 10, 'Matériau', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Prix (€)', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Stock', 1, 1, 'C', true);

        // Remettre la couleur de texte à noir pour les lignes suivantes
        $pdf->SetTextColor(0);


        // Contenu du tableau
        $pdf->SetFont('helvetica', '', 10);
        $pdf->SetTextColor(0);
        $fill = false;

        foreach ($emballages as $emballage) {
            $pdf->Cell(20, 10, $emballage->getIdEmballage(), 1, 0, 'C', $fill);
            $pdf->Cell(60, 10, $emballage->getNomProduit(), 1, 0, 'L', $fill);
            $pdf->Cell(40, 10, $emballage->getCategorie(), 1, 0, 'C', $fill);
            $pdf->Cell(40, 10, $emballage->getMateriau(), 1, 0, 'C', $fill);
            $pdf->Cell(30, 10, number_format($emballage->getPrixUnitaire(), 2) . ' TDN', 1, 0, 'R', $fill);
            $pdf->Cell(30, 10, $emballage->getStockDisponible(), 1, 1, 'C', $fill);
            $fill = !$fill;
        }

        // Statistiques
        $pdf->Ln(10);
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 10, 'Statistiques', 0, 1, 'L');
        $pdf->SetFont('helvetica', '', 11);

        $total_stock = 0;
        $total_valeur = 0;
        foreach ($emballages as $emballage) {
            $total_stock += $emballage->getStockDisponible();
            $total_valeur += $emballage->getStockDisponible() * $emballage->getPrixUnitaire();
        }

        $pdf->Cell(0, 8, 'Nombre total d\'emballages: ' . count($emballages), 0, 1, 'L');
        $pdf->Cell(0, 8, 'Stock total: ' . $total_stock . ' unités', 0, 1, 'L');
        $pdf->Cell(0, 8, 'Valeur totale du stock: ' . number_format($total_valeur, 2) . ' TDN', 0, 1, 'L');

        // Générer le PDF
        return $pdf->Output('Liste_Emballages.pdf', 'S');
    } catch (Exception $e) {
        throw new Exception("Erreur lors de la génération du PDF : " . $e->getMessage());
    }
}

// Traitement des actions CRUD
try {
    // Traitement de l'ajout
    if (isset($_POST['add'])) {
        $errors = array();
        try {
            $nom_produit = trim($_POST['nom_produit']);
            $categorie = trim($_POST['categorie']);
            $materiau = trim($_POST['materiau']);
            $prix_unitaire = $_POST['prix_unitaire'];
            $stock_disponible = $_POST['stock_disponible'];

            // Validation du nom et de la catégorie (lettres uniquement)
            if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $nom_produit)) {
                $errors[] = "Le nom du produit ne doit contenir que des lettres";
            }

            if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $categorie)) {
                $errors[] = "La catégorie ne doit contenir que des lettres";
            }

            // Validation du prix et du stock
            if (!is_numeric($prix_unitaire) || $prix_unitaire < 0) {
                $errors[] = "Le prix doit être un nombre positif";
            }

            if (!ctype_digit(strval($stock_disponible)) || $stock_disponible < 0) {
                $errors[] = "Le stock doit être un nombre entier positif";
            }

            // Vérifier s'il y a des erreurs
            if (!empty($errors)) {
                throw new Exception(implode("<br>", $errors));
            }

            // Traitement de l'image
            $image_path = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image_path = handleImageUpload($_FILES['image']);
            }

            $emballage = new Emballage(
                $nom_produit,
                $categorie,
                $materiau,
                $prix_unitaire,
                $stock_disponible,
                $image_path
            );

            if ($emballageC->ajouterEmballage($emballage)) {
                $_SESSION['success'] = 'Product added successfully!';
                header('Location: BackEmballage.php');
                exit();
            }
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
    }

    // Traitement de la modification
    if (isset($_POST['edit'])) {
        $errors = array();
        try {
            $id_emballage = $_POST['id_emballage'];
            $nom_produit = trim($_POST['nom_produit']);
            $categorie = trim($_POST['categorie']);
            $materiau = trim($_POST['materiau']);
            $prix_unitaire = $_POST['prix_unitaire'];
            $stock_disponible = $_POST['stock_disponible'];

            // Validation du nom et de la catégorie (lettres uniquement)
            if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $nom_produit)) {
                $errors[] = "Le nom du produit ne doit contenir que des lettres";
            }

            if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $categorie)) {
                $errors[] = "La catégorie ne doit contenir que des lettres";
            }

            // Validation du prix et du stock
            if (!is_numeric($prix_unitaire) || $prix_unitaire < 0) {
                $errors[] = "Le prix doit être un nombre positif";
            }

            if (!ctype_digit(strval($stock_disponible)) || $stock_disponible < 0) {
                $errors[] = "Le stock doit être un nombre entier positif";
            }

            // Vérifier s'il y a des erreurs
            if (!empty($errors)) {
                throw new Exception(implode("<br>", $errors));
            }

            // Récupérer l'ancien emballage
            $ancien_emballage = $emballageC->getEmballageById($id_emballage);
            $image_path = $ancien_emballage->getImage();

            // Traitement de la nouvelle image si fournie
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                // Supprimer l'ancienne image si elle existe
                if ($image_path && file_exists(dirname(dirname(dirname(dirname(__FILE__)))) . '/' . $image_path)) {
                    unlink(dirname(dirname(dirname(dirname(__FILE__)))) . '/' . $image_path);
                }
                $image_path = handleImageUpload($_FILES['image']);
            }

            $emballage = new Emballage(
                $nom_produit,
                $categorie,
                $materiau,
                $prix_unitaire,
                $stock_disponible,
                $image_path,
                $id_emballage
            );

            if ($emballageC->modifierEmballage($emballage)) {
                $_SESSION['success'] = 'Emballage modifié avec succès !';
                header('Location: BackEmballage.php');
                exit();
            }
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
    }

    // Traitement de la suppression d'emballage
    if (isset($_POST['delete_emballage'])) {
        try {
            if (!isset($_POST['id_emballage'])) {
                throw new Exception("ID d'emballage manquant");
            }

            $id_emballage = filter_var($_POST['id_emballage'], FILTER_VALIDATE_INT);

            if ($id_emballage === false) {
                throw new Exception("ID d'emballage invalide");
            }

            $pdo = config::getConnexion();
            $pdo->beginTransaction();

            try {
                // Vérifier si l'emballage existe
                $stmt = $pdo->prepare("SELECT image FROM emballages WHERE id_emballage = ?");
                $stmt->execute([$id_emballage]);
                $emballage = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$emballage) {
                    throw new Exception("Emballage introuvable");
                }

                // Vérifier s'il y a des commandes associées
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM commandes_emballages WHERE id_emballage = ?");
                $stmt->execute([$id_emballage]);
                $commandes_count = $stmt->fetchColumn();

                if ($commandes_count > 0) {
                    // Supprimer d'abord les commandes associées
                    $stmt = $pdo->prepare("DELETE FROM commandes_emballages WHERE id_emballage = ?");
                    if (!$stmt->execute([$id_emballage])) {
                        throw new Exception("Erreur lors de la suppression des commandes associées");
                    }
                }

                // Supprimer l'image si elle existe
                if (!empty($emballage['image'])) {
                    $image_path = dirname(dirname(dirname(__FILE__))) . '/' . $emballage['image'];
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }

                // Supprimer l'emballage
                $stmt = $pdo->prepare("DELETE FROM emballages WHERE id_emballage = ?");
                if (!$stmt->execute([$id_emballage])) {
                    throw new Exception("Erreur lors de la suppression de l'emballage");
                }

                $pdo->commit();
                $_SESSION['success'] = "Emballage supprimé avec succès !";
            } catch (Exception $e) {
                $pdo->rollBack();
                throw new Exception("Erreur lors de la suppression : " . $e->getMessage());
            }
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }

    // Traitement de la mise à jour du statut de commande
    if (isset($_POST['update_status'])) {
        try {
            if (!isset($_POST['id_commande_emballage']) || !isset($_POST['nouveau_statut'])) {
                throw new Exception("Données manquantes pour la mise à jour");
            }

            $id_commande = filter_var($_POST['id_commande_emballage'], FILTER_VALIDATE_INT);
            if ($id_commande === false || $id_commande <= 0) {
                throw new Exception("ID de commande invalide");
            }

            $nouveau_statut = trim($_POST['nouveau_statut']);
            $statuts_valides = ['en-attente', 'confirmee', 'annulee', 'livree'];
            if (!in_array($nouveau_statut, $statuts_valides)) {
                throw new Exception("Statut invalide: " . $nouveau_statut);
            }

            // Vérifier si la commande existe
            $commandeC = new CommandeC();
            $commande_existante = $commandeC->getCommandeById($id_commande);
            if (!$commande_existante) {
                throw new Exception("Commande introuvable");
            }

            // Créer l'objet commande avec les données existantes et le nouveau statut
            $commande = new Commande(
                $commande_existante['commande']['id_emballage'],
                null, // id_client n'est plus utilisé
                $nouveau_statut,
                $commande_existante['commande']['Total'],
                $commande_existante['commande']['Date_creation'],
                $id_commande
            );

            if ($commandeC->modifierCommande($id_commande, $nouveau_statut)) {
                $_SESSION['success'] = "Statut de la commande mis à jour avec succès !";
            } else {
                throw new Exception("Erreur lors de la mise à jour du statut");
            }
        } catch (Exception $e) {
            error_log("Exception dans le traitement du formulaire: " . $e->getMessage());
            $_SESSION['error'] = $e->getMessage();
        }
        header('Location: BackEmballage.php');
        exit();
    }

    // Traitement de la suppression de commande
    if (isset($_POST['delete_commande'])) {
        try {
            $id_commande = filter_var($_POST['id_commande_emballage'], FILTER_VALIDATE_INT);
            $id_emballage = filter_var($_POST['id_emballage'], FILTER_VALIDATE_INT);
            $quantite = filter_var(isset($_POST['quantite']) ? $_POST['quantite'] : 1, FILTER_VALIDATE_INT);

            if ($id_commande === false || $id_emballage === false || $quantite === false) {
                throw new Exception("Paramètres invalides pour la suppression de la commande");
            }

            $pdo = config::getConnexion();
            $pdo->beginTransaction();

            try {
                // Vérifier si la commande existe
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM commandes_emballages WHERE id_commande_emballage = ?");
                $stmt->execute([$id_commande]);
                $exists = $stmt->fetchColumn();

                if ($exists == 0) {
                    throw new Exception("Commande introuvable");
                }

                // Supprimer la commande
                $stmt = $pdo->prepare("DELETE FROM commandes_emballages WHERE id_commande_emballage = ?");
                if (!$stmt->execute([$id_commande])) {
                    throw new Exception("Erreur lors de la suppression de la commande");
                }

                // Restaurer le stock
                $stmt = $pdo->prepare("UPDATE emballages SET Stock_disponible = Stock_disponible + ? WHERE id_emballage = ?");
                if (!$stmt->execute([$quantite, $id_emballage])) {
                    throw new Exception("Erreur lors de la restauration du stock");
                }

                $pdo->commit();
                $_SESSION['success'] = "Commande supprimée et stock restauré avec succès !";
            } catch (Exception $e) {
                $pdo->rollBack();
                throw new Exception("Erreur lors de la suppression : " . $e->getMessage());
            }
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }

    // Traitement de l'export PDF
    if (isset($_POST['export_pdf'])) {
        try {
            $pdfContent = generatePDF($emballages);

            // Nettoyer toute sortie précédente
            if (ob_get_length()) ob_clean();

            // Envoyer le PDF au navigateur
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="Liste_Emballages.pdf"');
            header('Cache-Control: private, max-age=0, must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . strlen($pdfContent));

            echo $pdfContent;
            exit();
        } catch (Exception $e) {
            $_SESSION['error'] = "Erreur lors de la génération du PDF : " . $e->getMessage();
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        }
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: BackEmballage.php');
    exit();
}

// Déplacer toutes les redirections à la fin du script, juste avant le DOCTYPE
$should_redirect = false;
$redirect_url = '';

if (isset($_POST['restore']) || isset($_POST['delete_emballage'])) {
    $should_redirect = true;
    $redirect_url = $_SERVER['PHP_SELF'];
}

?>
<!DOCTYPE html>
<html lang="fr">
<?php require_once '../includes/header.php'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Emballages</title>


    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <!-- Arrive.js for Material Design -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/arrive/2.4.1/arrive.min.js"></script>

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Arial', sans-serif;
        }

        .main-content {
            margin-left: 270px;
            padding: 20px;
        }

        .card {
            border-radius: 15px;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 4px 12px rgba(231, 11, 11, 0.1);
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            background-color: white;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background-color: #2ecc71;
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1rem;
        }

        .table {
            margin-bottom: 0;
        }

        /* En-tête du tableau en vert */
        .table th {
            color: white;
            background-color: rgb(46, 204, 113);
            /* Vert LogiXpress */
            color: white;
            font-weight: 600;
            border-bottom: 2px solid rgb(39, 208, 109);
            text-align: center;
        }

        /* Cellules du tableau */
        .table td,
        .table th {
            padding: 1rem;
            vertical-align: middle;
            text-align: center;
        }

        /* Badge Statut */
        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            color: #fff;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .badge-planifie {
            background-color: rgb(63, 218, 88);
        }

        .badge-annule {
            background-color: #e74c3c;
        }

        /* Boutons */
        .btn {
            border-radius: 10px;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.875rem;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background-color: #f39c12;
        }

        .btn-delete {
            background-color: #e74c3c;
        }

        .btn:hover {
            opacity: 0.9;
        }


        .modal-content {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border-radius: 5px;
            border: 1px solid #ced4da;
            padding: 0.5rem 1rem;
        }

        .form-control:focus {
            border-color: #2ecc71;
            box-shadow: 0 0 0 0.2rem rgba(46, 204, 113, 0.25);
        }

        .status-updated {
            animation: highlight 1s ease-out;
        }

        @keyframes highlight {
            0% {
                background-color: rgb(31, 180, 86);
            }

            100% {
                background-color: transparent;
            }
        }

        .status-form {
            margin: 0;
            padding: 0;
        }

        .form-select-sm {
            padding: 0.25rem 1rem 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .pagination {
            margin: 0;
        }

        .pagination .page-link {
            color: #2ecc71;
            border-color: #2ecc71;
            background-color: white;
            transition: all 0.3s ease;
        }

        .pagination .page-item.active .page-link {
            background-color: #2ecc71;
            border-color: #2ecc71;
            color: white;
        }

        .pagination .page-link:hover {
            background-color: #27ae60;
            border-color: #27ae60;
            color: white;
        }

        .pagination .page-item:not(.active) .page-link:hover {
            transform: translateY(-2px);
        }

        .btn-info {
            background-color: #3498db;
            border-color: #3498db;
            color: white;
        }

        .btn-info:hover {
            background-color: #2980b9;
            border-color: #2980b9;
            color: white;
        }

        .btn-success {
            background-color: #2ecc71;
            border-color: #2ecc71;
        }

        .btn-success:hover {
            background-color: #27ae60;
            border-color: #27ae60;
        }

        .modal-lg {
            max-width: 800px;
        }

        .emballage-image {
            max-width: 50px;
            height: auto;
            object-fit: cover;
        }

        .no-image {
            width: 50px;
            height: 50px;
            background-color: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }

        .no-image i {
            color: #999;
            font-size: 24px;
        }

        /* Ajout des styles Material Design */
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .btn {
            text-transform: uppercase;
            border-radius: 3px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.16);
        }

        .table th {
            font-weight: 500;
            color: rgb(255, 255, 255);
        }

        .pagination .page-link {
            border-radius: 30px;
            margin: 0 3px;
            min-width: 30px;
            text-align: center;
        }

        .error-message {
            color: red;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }

        .btn-group {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .btn-action {

            width: 30px;
            height: 30px;
            border-radius: 0px;
            /* un peu arrondi, ou mets 0 pour vraiment carré */
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #FFA000;
            /* ou #E53935, etc. */
            color: white;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background-color 0.3s ease;


        }




        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }



        .btn-edit {
            background-color: #FFA000;
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 4px;
            padding: 6px 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background-color: #FB8C00;
        }

        .btn-delete {
            background-color: rgb(232, 31, 27);
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 4px;
            padding: 6px 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background-color: #D32F2F;
        }

        .btn-edit i,
        .btn-delete i {
            font-size: 18px;
        }


        .btn-action.btn-view {
            background-color: #FFA000;
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 4px;
            padding: 6px 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;


        }

        .btn-action i {
            font-size: 18px;
        }

        .action-tooltip {
            position: relative;
        }

        .action-tooltip:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 1000;
        }
    </style>
</head>

<style>
    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_desc:after {
        content: "" !important;
    }

    table.dataTable thead .sorting:before {
        content: "⇅";
        color: #6c757d;
        margin-right: 5px;
    }

    table.dataTable thead .sorting_asc:before {
        content: "↑";
        color: #198754;
        margin-right: 5px;
    }

    table.dataTable thead .sorting_desc:before {
        content: "↓";
        color: #198754;
        margin-right: 5px;

    }

</style>


<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<script>
    $(document).ready(function() {
        $('#interviews-table').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
            },
            columnDefs: [{
                    orderable: false,
                    targets: -1
                } // Désactive le tri sur la colonne Actions
            ]
        });
    });
</script>

<body>
    <div class="wrapper">
        <?php require_once '../includes/configurator.php'; ?>
        <?php require_once '../includes/sidenav.php'; ?>
        <div class="main-panel">
            <?php require_once '../includes/navbar.php'; ?>

            <!-- Messages d'erreur et de succès -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    <?= $_SESSION['error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <?= $_SESSION['success'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <div class="content">
                <div class="container-fluid">

                    <!-- Boutons d'action -->
                    <style>
                        .btn-bleumarine {
                            background-color: #001f3f;
                            color: white;
                            border: none;
                        }

                        .btn-bleumarine:hover {
                            background-color: #001737;
                            color: white;
                        }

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

                        .product-name {
                            color: black;
                        }
                    </style>





                    <!-- Main Table Card -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card-header card-header-unigreen card-header-icon" style="width: 60px; height: 60px;">
                                <div class="card-icon" style="display: flex; justify-content: center; align-items: center; height: 100%;">
                                    <i class="material-icons" style="font-size: 28px;">inventory_2</i>
                                </div>
                            </div>

                            <div class="card">

                                <div class="card-body">

                                    <h1 class="mb-0 text-center">List Of Packages and Orders</h1>

                                    <div class="table-responsive">
                                        <button type="button" class="btn btn-warning btn-md" data-bs-toggle="modal" data-bs-target="#statsModal">
                                            <i class="material-icons">pie_chart</i>
                                        </button>
                                        <button type="submit" name="export_pdf" class="btn btn-success btn-md" style="transition: all 0.3s ease;">
                                            <i class="material-icons" style="vertical-align: middle; margin-right: 8px;">picture_as_pdf</i>
                                            <span style="vertical-align: middle;"></span>
                                        </button>
                                        <table id="interviews-table" class="table" style="color: black;">

                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Product Name</th>
                                                    <th>Category</th>
                                                    <th>Material</th>
                                                    <th>Unitairy Price</th>
                                                    <th>
                                                        <button id="btn-success" type="button" class="btn btn-warning btn-sm">Discount -20%</button>
                                                    </th>
                                                    <th>Available Stock</th>
                                                    <th>Image</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($emballages as $emballage): ?>
                                                    <tr data-id="<?= $emballage->getIdEmballage() ?>">
                                                        <td><?= $emballage->getIdEmballage() ?></td>
                                                        <td><?= $emballage->getNomProduit() ?></td>
                                                        <td><?= $emballage->getCategorie() ?></td>
                                                        <td><?= $emballage->getMateriau() ?></td>
                                                        <td class="prix-unitaire"><?= $emballage->getPrixUnitaire() ?> TDN</td>
                                                        <td class="prix-promo"></td>
                                                        <td>
                                                            <span class="badge <?= $emballage->getStockDisponible() < 10 ? 'bg-danger' : 'bg-success' ?>">
                                                                <?= $emballage->getStockDisponible() ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php if ($emballage->getImage()):
                                                                $imagePath = $emballage->getImage();
                                                                $fullImagePath = dirname(dirname(dirname(dirname(__FILE__)))) . '/' . $imagePath;
                                                            ?>
                                                                <img src="/Project/<?= htmlspecialchars($imagePath) ?>"
                                                                    alt="<?= htmlspecialchars($emballage->getNomProduit()) ?>"
                                                                    class="emballage-image"
                                                                    loading="lazy"
                                                                    onerror="this.onerror=null; this.src='/Project/assets/img/no-image.png';">
                                                            <?php else: ?>
                                                                <div class="no-image">
                                                                    <i class="material-icons">image_not_found</i>
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <button type="button" class="btn btn-action btn-edit action-tooltip"
                                                                    data-tooltip="Edit"
                                                                    onclick="openEditModal(<?= htmlspecialchars(json_encode([
                                                                                                'id' => $emballage->getIdEmballage(),
                                                                                                'nom' => $emballage->getNomProduit(),
                                                                                                'categorie' => $emballage->getCategorie(),
                                                                                                'materiau' => $emballage->getMateriau(),
                                                                                                'prix' => $emballage->getPrixUnitaire(),
                                                                                                'stock' => $emballage->getStockDisponible(),
                                                                                                'image' => $emballage->getImage()
                                                                                            ])) ?>)">
                                                                    <i class="material-icons">edit</i>
                                                                </button>
                                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet emballage ?');">
                                                                    <input type="hidden" name="id_emballage" value="<?= $emballage->getIdEmballage() ?>">
                                                                    <button type="submit" name="delete_emballage" class="btn btn-action btn-delete action-tooltip" data-tooltip="Delete">
                                                                        <i class="material-icons">delete</i>
                                                                    </button>
                                                                </form>
                                                                <button type="button" class="btn btn-action btn-view action-tooltip"
                                                                    data-tooltip="See Orders"
                                                                    onclick="openCommandesModal(<?= $emballage->getIdEmballage() ?>, '<?= htmlspecialchars($emballage->getNomProduit()) ?>')">
                                                                    <i class="material-icons">list</i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <button type="button" class="btn btn-md action-tooltip" style="background-color: rgb(46, 204, 113); color: white; border: none;"
                                        data-bs-toggle="modal" data-bs-target="#addModal" data-tooltip="Add a Package">
                                        <i class="material-icons">add</i>
                                    </button>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            </div>

            <!-- Modal d'ajout -->
            <div class="modal fade" id="addModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add a Package</h5>
                            <button type="button" class="btn-success" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" enctype="multipart/form-data" id="addForm">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" class="form-control" name="nom_produit" id="add_nom_produit">
                                    <div class="error-message" id="add_nom_produit_error"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <input type="text" class="form-control" name="categorie" id="add_categorie">
                                    <div class="error-message" id="add_categorie_error"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Material</label>
                                    <input type="text" class="form-control" name="materiau" id="add_materiau">
                                    <div class="error-message" id="add_materiau_error"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Unitairy Price</label>
                                    <input type="number" step="0.01" class="form-control" name="prix_unitaire" id="add_prix_unitaire">
                                    <div class="error-message" id="add_prix_unitaire_error"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Available Stock</label>
                                    <input type="number" class="form-control" name="stock_disponible" id="add_stock_disponible">
                                    <div class="error-message" id="add_stock_disponible_error"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Image</label>
                                    <input type="file" class="form-control" name="image" accept="image/*" required>
                                    <small class="text-muted">Acceptable Foramts : JPG, PNG, GIF. Max : 5 MB</small>
                                </div>

                                <div id="imagePreview" class="mt-2" style="display: none;">
                                    <img src="" alt="Aperçu" style="max-width: 200px; max-height: 200px;">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
                                <button type="submit" name="add" class="btn btn-unigreen btn-sm">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal de modification -->
            <div class="modal fade" id="editModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Modify the Package</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" enctype="multipart/form-data" id="editForm" action="BackEmballage.php">
                            <div class="modal-body">
                                <input type="hidden" name="id_emballage" id="edit_id_emballage">

                                <div class="mb-3">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" class="form-control" name="nom_produit" id="edit_nom_produit">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <input type="text" class="form-control" name="categorie" id="edit_categorie">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Material</label>
                                    <input type="text" class="form-control" name="materiau" id="edit_materiau">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Unitairy Price</label>
                                    <input type="number" step="0.01" class="form-control" name="prix_unitaire" id="edit_prix_unitaire">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Available Stock</label>
                                    <input type="number" class="form-control" name="stock_disponible" id="edit_stock_disponible">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Image</label>
                                    <div id="current_image_container" class="mb-2"></div>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" name="edit" class="btn btn-primary">Save Changes</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <!-- Modal des commandes -->
            <div class="modal fade" id="commandesModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Orders for <span id="emballage_name"></span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="commandes_list">
                                        <!-- Les commandes seront chargées ici dynamiquement -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal des statistiques -->
            <div class="modal fade" id="statsModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Stock Statistics</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <canvas id="stockChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Script pour gérer le modal de modification -->
            <script>
                function openEditModal(data) {
                    document.getElementById('edit_id_emballage').value = data.id;
                    document.getElementById('edit_nom_produit').value = data.nom;
                    document.getElementById('edit_categorie').value = data.categorie;
                    document.getElementById('edit_materiau').value = data.materiau;
                    document.getElementById('edit_prix_unitaire').value = data.prix;
                    document.getElementById('edit_stock_disponible').value = data.stock;

                    const imageContainer = document.getElementById('current_image_container');
                    if (data.image) {
                        const imagePath = data.image.replace(/\\/g, '/');
                        imageContainer.innerHTML = `
                    <img src="${imagePath}" 
                         alt="Current Image" 
                         style="max-width: 100px; height: auto;" 
                         onerror="this.src='assets/img/no-image.png';">
                `;
                    } else {
                        imageContainer.innerHTML = '<img src="assets/img/no-image.png" alt="No image" style="max-width: 100px; height: auto;">';
                    }

                    const modal = new bootstrap.Modal(document.getElementById('editModal'));
                    modal.show();
                }
            </script>

            <!-- Script pour gérer le modal des commandes -->
            <script>
                function openCommandesModal(id_emballage, nom_produit) {
                    document.getElementById('emballage_name').textContent = nom_produit;

                    // Charger les commandes via AJAX
                    fetch(`get_commandes.php?id_emballage=${id_emballage}`)
                        .then(response => response.json())
                        .then(commandes => {
                            const tbody = document.getElementById('commandes_list');
                            tbody.innerHTML = '';

                            if (commandes.error) {
                                throw new Error(commandes.message);
                            }

                            commandes.forEach(commande => {
                                const date = new Date(commande.Date_creation).toLocaleDateString('fr-FR');
                                const tr = document.createElement('tr');
                                const currentStatus = commande.Statut_commande || 'En attente';

                                // Fonction pour obtenir la classe de badge selon le statut
                                const getStatusBadgeClass = (status) => {
                                    const map = {
                                        'En attente': 'bg-warning',
                                        'Expédiée': 'bg-info',
                                        'Livrée': 'bg-success'
                                    };
                                    return map[status] || 'bg-secondary';
                                };

                                // Liste des statuts disponibles avec les accents exacts
                                const statuts = ['En attente', 'Expédiée', 'Livrée'];

                                tr.innerHTML = `
                                <td>${date}</td>
                                <td>${commande.quantite || 1}</td>
                                <td>${commande.Total} TDN</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <form method="POST" class="status-form">
                                            <input type="hidden" name="id_commande_emballage" value="${commande.id_commande_emballage}">
                                            <select name="nouveau_statut" class="form-select form-select-sm" onchange="updateStatus(${commande.id_commande_emballage}, this.value); return false;">
                                                ${statuts.map(status => `
                                                    <option value="${status}" ${currentStatus === status ? 'selected' : ''}>
                                                        ${status}
                                                    </option>
                                                `).join('')}
                                            </select>
                                        </form>
                                        <span class="badge ${getStatusBadgeClass(currentStatus)}">
                                            ${currentStatus}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?');">
                                        <input type="hidden" name="id_commande_emballage" value="${commande.id_commande_emballage}">
                                        <input type="hidden" name="id_emballage" value="${id_emballage}">
                                        <input type="hidden" name="quantite" value="${commande.quantite || 1}">
                                        <input type="hidden" name="delete_commande" value="1">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="material-icons">delete</i>
                                        </button>
                                    </form>
                                </td>
                            `;
                                tbody.appendChild(tr);
                            });

                            if (commandes.length === 0) {
                                const tr = document.createElement('tr');
                                tr.innerHTML = '<td colspan="5" class="text-center">Aucune commande trouvée</td>';
                                tbody.appendChild(tr);
                            }
                        })
                        .catch(error => {
                            console.error('Erreur:', error);
                            const tbody = document.getElementById('commandes_list');
                            tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger">Erreur lors du chargement des commandes: ${error.message}</td></tr>`;
                        });

                    const modal = new bootstrap.Modal(document.getElementById('commandesModal'));
                    modal.show();
                }
            </script>

            <!-- Script pour gérer la mise à jour du statut -->
            <script>
                function updateStatus(id_commande, nouveau_statut) {
                    console.log('Mise à jour du statut:', {
                        id_commande,
                        nouveau_statut
                    }); // Debug log

                    const formData = new FormData();
                    formData.append('id_commande_emballage', id_commande);
                    formData.append('nouveau_statut', nouveau_statut);

                    fetch('update_commande.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(data => Promise.reject(data));
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                // Mettre à jour l'affichage du statut
                                const form = document.querySelector(`form.status-form input[value="${id_commande}"]`).closest('form');
                                const statusBadge = form.nextElementSibling;

                                // Mettre à jour le badge
                                statusBadge.textContent = data.nouveau_statut;
                                statusBadge.className = `badge ${getStatusBadgeClass(data.nouveau_statut)}`;

                                // Mettre à jour le select
                                const select = form.querySelector('select');
                                select.value = data.nouveau_statut;

                                // Effet visuel
                                statusBadge.classList.add('status-updated');
                                setTimeout(() => statusBadge.classList.remove('status-updated'), 1000);

                                // Message de succès
                                alert('Statut mis à jour avec succès');
                            } else {
                                throw new Error(data.message || 'Erreur lors de la mise à jour du statut');
                            }
                        })
                        .catch(error => {
                            console.error('Erreur:', error);
                            alert(error.message || 'Une erreur est survenue lors de la mise à jour du statut');
                        });
                }

                function getStatusBadgeClass(status) {
                    const map = {
                        'En attente': 'bg-warning',
                        'Expédiée': 'bg-info',
                        'Livrée': 'bg-success'
                    };
                    return map[status] || 'bg-secondary';
                }
            </script>

            <!-- Script pour le graphique -->
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Préparer les données pour le graphique
                    let stockData = {
                        enStock: 0,
                        rupture: 0
                    };

                    <?php
                    foreach ($emballages as $emballage) {
                        echo "stockData." . ($emballage->getStockDisponible() > 0 ? "enStock" : "rupture") . "++;";
                    }
                    ?>

                    // Créer le graphique
                    const ctx = document.getElementById('stockChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: ['En stock', 'Rupture de stock'],
                            datasets: [{
                                data: [stockData.enStock, stockData.rupture],
                                backgroundColor: [
                                    '#2ecc71', // Vert pour en stock
                                    '#e74c3c' // Rouge pour rupture
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: true,
                                    text: 'Répartition des emballages selon le stock',
                                    font: {
                                        size: 16
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.raw;
                                            const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                                            const percentage = ((value / total) * 100).toFixed(1);
                                            return `${label}: ${value} (${percentage}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                });
            </script>

            <?php require_once '../includes/footer.php'; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        document.querySelectorAll('form').forEach(form => {
            form.setAttribute('novalidate', true);
        });

        $(document).ready(function() {
            // Expression régulière pour les lettres uniquement
            const lettresRegex = /^[a-zA-ZÀ-ÿ\s'-]*$/;

            // Fonction de validation en temps réel pour le nom du produit
            function validateNomProduit(input) {
                const value = input.value.trim();
                if (value === '') {
                    showError(input, 'Le nom du produit est requis');
                    return false;
                } else if (!lettresRegex.test(value)) {
                    showError(input, 'Le nom ne doit contenir que des lettres');
                    return false;
                } else {
                    hideError(input);
                    return true;
                }
            }

            // Fonction de validation en temps réel pour la catégorie
            function validateCategorie(input) {
                const value = input.value.trim();
                if (value === '') {
                    showError(input, 'La catégorie est requise');
                    return false;
                } else if (!lettresRegex.test(value)) {
                    showError(input, 'La catégorie ne doit contenir que des lettres');
                    return false;
                } else {
                    hideError(input);
                    return true;
                }
            }

            // Fonction de validation en temps réel pour le prix
            function validatePrix(input) {
                const value = input.value.trim();
                if (value === '') {
                    showError(input, 'Le prix est requis');
                    return false;
                } else if (isNaN(value) || parseFloat(value) < 0) {
                    showError(input, 'Le prix doit être un nombre positif');
                    return false;
                } else {
                    hideError(input);
                    return true;
                }
            }

            // Fonction de validation en temps réel pour le stock
            function validateStock(input) {
                const value = input.value.trim();
                if (value === '') {
                    showError(input, 'Le stock est requis');
                    return false;
                } else if (!Number.isInteger(Number(value)) || Number(value) < 0) {
                    showError(input, 'Le stock doit être un nombre entier positif');
                    return false;
                } else {
                    hideError(input);
                    return true;
                }
            }

            // Fonction pour afficher les messages d'erreur
            function showError(input, message) {
                const errorDiv = input.nextElementSibling;
                if (errorDiv && errorDiv.classList.contains('error-message')) {
                    errorDiv.textContent = message;
                    errorDiv.style.display = 'block';
                } else {
                    const newErrorDiv = document.createElement('div');
                    newErrorDiv.className = 'error-message';
                    newErrorDiv.textContent = message;
                    newErrorDiv.style.color = '#dc3545';
                    newErrorDiv.style.fontSize = '80%';
                    newErrorDiv.style.marginTop = '0.25rem';
                    input.parentNode.insertBefore(newErrorDiv, input.nextSibling);
                }
                input.classList.add('is-invalid');
            }

            // Fonction pour cacher les messages d'erreur
            function hideError(input) {
                const errorDiv = input.nextElementSibling;
                if (errorDiv && errorDiv.classList.contains('error-message')) {
                    errorDiv.style.display = 'none';
                }
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            }

            // Ajout des événements de validation en temps réel pour le formulaire d'ajout
            $('#addModal').on('shown.bs.modal', function() {
                const form = document.getElementById('addForm');

                // Validation du nom du produit
                const nomInput = form.querySelector('input[name="nom_produit"]');
                nomInput.addEventListener('input', function() {
                    validateNomProduit(this);
                });

                // Validation de la catégorie
                const categorieInput = form.querySelector('input[name="categorie"]');
                categorieInput.addEventListener('input', function() {
                    validateCategorie(this);
                });

                // Validation du prix
                const prixInput = form.querySelector('input[name="prix_unitaire"]');
                prixInput.addEventListener('input', function() {
                    validatePrix(this);
                });

                // Validation du stock
                const stockInput = form.querySelector('input[name="stock_disponible"]');
                stockInput.addEventListener('input', function() {
                    validateStock(this);
                });
            });

            // Ajout des événements de validation en temps réel pour le formulaire de modification
            $('#editModal').on('shown.bs.modal', function() {
                const form = document.getElementById('editForm');

                // Validation du nom du produit
                const nomInput = form.querySelector('input[name="nom_produit"]');
                nomInput.addEventListener('input', function() {
                    validateNomProduit(this);
                });

                // Validation de la catégorie
                const categorieInput = form.querySelector('input[name="categorie"]');
                categorieInput.addEventListener('input', function() {
                    validateCategorie(this);
                });

                // Validation du prix
                const prixInput = form.querySelector('input[name="prix_unitaire"]');
                prixInput.addEventListener('input', function() {
                    validatePrix(this);
                });

                // Validation du stock
                const stockInput = form.querySelector('input[name="stock_disponible"]');
                stockInput.addEventListener('input', function() {
                    validateStock(this);
                });
            });

            // Validation lors de la soumission des formulaires
            $('#addForm').on('submit', function(e) {
                const form = this;
                const isNomValid = validateNomProduit(form.querySelector('input[name="nom_produit"]'));
                const isCategorieValid = validateCategorie(form.querySelector('input[name="categorie"]'));
                const isPrixValid = validatePrix(form.querySelector('input[name="prix_unitaire"]'));
                const isStockValid = validateStock(form.querySelector('input[name="stock_disponible"]'));
                if (!(isNomValid && isCategorieValid && isPrixValid && isStockValid)) {
                    e.preventDefault(); // empêche l'envoi du formulaire
                    // Affiche les messages d'erreur même si aucun champ n'a été touché
                    validateNomProduit(form.querySelector('input[name="nom_produit"]'));
                    validateCategorie(form.querySelector('input[name="categorie"]'));
                    validatePrix(form.querySelector('input[name="prix_unitaire"]'));
                    validateStock(form.querySelector('input[name="stock_disponible"]'));
                }

            });

            $('#editForm').on('submit', function(e) {
                const form = this;
                const isNomValid = validateNomProduit(form.querySelector('input[name="nom_produit"]'));
                const isCategorieValid = validateCategorie(form.querySelector('input[name="categorie"]'));
                const isPrixValid = validatePrix(form.querySelector('input[name="prix_unitaire"]'));
                const isStockValid = validateStock(form.querySelector('input[name="stock_disponible"]'));

                if (!(isNomValid && isCategorieValid && isPrixValid && isStockValid)) {
                    e.preventDefault();
                }
            });

            // Réinitialisation des erreurs lors de la fermeture des modales
            $('.modal').on('hidden.bs.modal', function() {
                const form = this.querySelector('form');
                if (form) {
                    const inputs = form.querySelectorAll('input');
                    inputs.forEach(input => {
                        input.classList.remove('is-invalid', 'is-valid');
                        const errorDiv = input.nextElementSibling;
                        if (errorDiv && errorDiv.classList.contains('error-message')) {
                            errorDiv.style.display = 'none';
                        }
                    });
                }
            });

            // Gestion du bouton de promotion
            $('#btn-success').on('click', function() {
                if (confirm('Voulez-vous vraiment appliquer une promotion de 20% sur ce produit ?')) {
                    const row = $(this).closest('tr');
                    const id = row.data('id');

                    $.ajax({
                        url: 'apply_promotion.php',
                        type: 'POST',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                // Mise à jour du prix affiché dans le tableau
                                const currentPrice = parseFloat(row.find('.prix-unitaire').text());
                                const newPrice = currentPrice * 0.8; // Réduction de 20%
                                row.find('.prix-unitaire').text(newPrice.toFixed(2));

                                // Afficher un message de succès
                                alert('Promotion appliquée avec succès !');

                                // Recharger la page pour voir les changements
                                location.reload();
                            } else {
                                alert('Erreur : ' + response.message);
                            }
                        },
                        error: function() {
                            alert('Une erreur est survenue lors de l\'application de la promotion.');
                        }
                    });
                }
            });
        });
    </script>



</body>

</html>