<?php
session_start();
require_once __DIR__ . '/../../../Controller/candidatC.php';
require_once "../../../config/config.php"; 

try {
    if (!isset($_POST['idCandidat']) || !is_numeric($_POST['idCandidat'])) {
        throw new Exception("Invalid candidate ID.");
    }
    $idCandidat = (int)$_POST['idCandidat'];
    

    if ($idCandidat === null) {
        throw new Exception("Invalid candidate ID.");
    }

    $candidatC = new CandidatC();
    $candidate = $candidatC->ChercherCandidatByID($idCandidat);
    if ($candidate === null) {
        throw new Exception("Candidate not found.");
    }

    
    if (!empty($candidate['CV']) && file_exists($candidate['CV'])) {
        unlink($candidate['CV']);
    }


    $candidatC->supprimerCandidat($idCandidat);

    $_SESSION['success'] = "Candidate with ID $idCandidat deleted successfully.";
    header("Location: dataTableCandidat.php");
    exit();

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header("Location: dataTableCandidat.php");
    exit();
}
?>
