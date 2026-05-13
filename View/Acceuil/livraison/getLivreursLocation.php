<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_utilisateur'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$id_client = $_SESSION['id_utilisateur'];

require_once '../../../config/config.php';

try {
    $pdo = config::getConnexion();

    $stmt = $pdo->prepare("SELECT id_livreur, latitude, longitude FROM livraisons WHERE id_client = :id_client AND latitude IS NOT NULL AND longitude IS NOT NULL");
    $stmt->bindParam(':id_client', $id_client, PDO::PARAM_INT);
    $stmt->execute();
    
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($result);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
