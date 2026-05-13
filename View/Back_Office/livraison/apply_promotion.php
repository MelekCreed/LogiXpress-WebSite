<?php
require_once '../../../config/config.php';

header('Content-Type: application/json');

try {
    $pdo = config::getConnexion();
    
    // Activer le mode d'erreur PDO pour afficher les erreurs détaillées
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Log de début
    error_log("Début de l'application de la promotion");
    
    // Vérifier la connexion
    if (!$pdo) {
        throw new Exception("Erreur de connexion à la base de données");
    }
    
    // Vérifier d'abord si la table et la colonne existent
    try {
        $checkTable = $pdo->query("SHOW TABLES LIKE 'emballages'");
        if ($checkTable->rowCount() === 0) {
            throw new Exception("La table 'emballages' n'existe pas");
        }
        
        $checkColumn = $pdo->query("SHOW COLUMNS FROM emballages LIKE 'Prix_unitaire'");
        if ($checkColumn->rowCount() === 0) {
            throw new Exception("La colonne 'Prix_unitaire' n'existe pas");
        }
    } catch (PDOException $e) {
        error_log("Erreur lors de la vérification de la structure: " . $e->getMessage());
        throw new Exception("Erreur de structure de la base de données");
    }
    
    // Mettre à jour tous les prix avec une réduction de 20%
    try {
        $stmt = $pdo->prepare("UPDATE emballages SET Prix_unitaire = ROUND(Prix_unitaire * 0.8, 2)");
        $success = $stmt->execute();
        error_log("Requête de mise à jour exécutée. Résultat: " . ($success ? "succès" : "échec"));
    } catch (PDOException $e) {
        error_log("Erreur lors de la mise à jour des prix: " . $e->getMessage());
        throw new Exception("Erreur lors de la mise à jour des prix: " . $e->getMessage());
    }
    
    if ($success) {
        // Récupérer les nouveaux prix pour les renvoyer
        try {
            $stmt = $pdo->query("SELECT id_emballage, Prix_unitaire FROM emballages");
            $nouveauxPrix = $stmt->fetchAll(PDO::FETCH_ASSOC);
            error_log("Nouveaux prix récupérés: " . count($nouveauxPrix) . " enregistrements");
            
            echo json_encode([
                'success' => true,
                'message' => 'Promotion appliquée avec succès',
                'nouveauxPrix' => $nouveauxPrix
            ]);
        } catch (PDOException $e) {
            error_log("Erreur lors de la récupération des nouveaux prix: " . $e->getMessage());
            throw new Exception("Erreur lors de la récupération des nouveaux prix");
        }
    } else {
        error_log("Échec de la mise à jour sans erreur PDO");
        throw new Exception('Erreur lors de l\'application de la promotion');
    }
} catch (Exception $e) {
    error_log("Erreur finale: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?> 