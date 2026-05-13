<?php
require_once '../../../config/config.php';

header('Content-Type: application/json');

$id_client = $_GET['id_client'] ?? null;

if (!$id_client) {
  echo json_encode([]);
  exit;
}

$sql = "SELECT * FROM livraisons WHERE id_client = :id_client";

$stmt = $conn->prepare($sql);
$stmt->execute(['id_client' => $id_client]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
