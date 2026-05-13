<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../Model/Commande.php';
require_once __DIR__ . '/../Model/Emballage.php';

class CommandeC {
    private $pdo;

    public function __construct() {
        $this->pdo = config::getConnexion();
    }

    public function ajouterCommande(Commande $commande) {
        try {
            // Vérifier si l'emballage existe et a assez de stock
            $emballage = $this->getEmballageDetails($commande->getIdEmballage());
            if (!$emballage) {
                throw new Exception("L'emballage n'existe pas");
            }
            if ($emballage->getStockDisponible() <= 0) {
                throw new Exception("L'emballage n'est plus en stock");
            }

            // Démarrer la transaction
            $this->pdo->beginTransaction();

            // Insérer la commande
            $query = "INSERT INTO commandes_emballages (id_emballage, Statut_commande, Total, Date_creation) 
                     VALUES (:id_emballage, :statut_commande, :total, :date_creation)";
            
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([
                ':id_emballage' => $commande->getIdEmballage(),
                ':statut_commande' => $commande->getStatutCommande(),
                ':total' => $commande->getTotal(),
                ':date_creation' => $commande->getDateCreation()
            ]);

            // Mettre à jour le stock de l'emballage
            $updateStock = "UPDATE emballages 
                          SET Stock_disponible = Stock_disponible - 1 
                          WHERE id_emballage = :id_emballage";
            
            $stmt = $this->pdo->prepare($updateStock);
            $stmt->execute([':id_emballage' => $commande->getIdEmballage()]);

            // Valider la transaction
            $this->pdo->commit();
            return true;

        } catch (Exception $e) {
            // Annuler la transaction en cas d'erreur
            $this->pdo->rollBack();
            throw new Exception("Erreur lors de l'ajout de la commande : " . $e->getMessage());
        }
    }

    public function getCommandeById($id) {
        try {
            $sql = "SELECT c.*, e.Nom_produit, e.Categorie, e.Prix_unitaire, e.Image, e.Materiau
                    FROM commandes_emballages c
                    LEFT JOIN emballages e ON c.id_emballage = e.id_emballage
                    WHERE c.id_commande_emballage = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                return [
                    'commande' => [
                        'id_commande_emballage' => $result['id_commande_emballage'],
                        'id_emballage' => $result['id_emballage'],
                        'Statut_commande' => $result['Statut_commande'],
                        'Total' => $result['Total'],
                        'Date_creation' => $result['Date_creation']
                    ],
                    'emballage' => [
                        'id_emballage' => $result['id_emballage'],
                        'Nom_produit' => $result['Nom_produit'],
                        'Categorie' => $result['Categorie'],
                        'Prix_unitaire' => $result['Prix_unitaire'],
                        'Materiau' => $result['Materiau'],
                        'Image' => $result['Image']
                    ]
                ];
            }
            return null;
        } catch (Exception $e) {
            error_log("Exception dans getCommandeById: " . $e->getMessage());
            throw new Exception("Erreur lors de la récupération de la commande : " . $e->getMessage());
        }
    }

    public function getAllCommandes() {
        try {
            $sql = "SELECT c.*, e.Nom_produit, e.Categorie, e.Prix_unitaire, e.Image, e.Materiau
                    FROM commandes_emballages c
                    LEFT JOIN emballages e ON c.id_emballage = e.id_emballage
                    ORDER BY c.Date_creation DESC";
            
            $stmt = $this->pdo->query($sql);
            $results = $stmt->fetchAll();
            
            $commandes = [];
            foreach ($results as $row) {
                $commande = Commande::fromArray($row);
                $emballage = Emballage::fromArray([
                    'id_emballage' => $row['id_emballage'],
                    'Nom_produit' => $row['Nom_produit'],
                    'Categorie' => $row['Categorie'],
                    'Prix_unitaire' => $row['Prix_unitaire'],
                    'Materiau' => $row['Materiau'],
                    'Image' => $row['Image']
                ]);
                $commandes[] = [
                    'commande' => $commande,
                    'emballage' => $emballage
                ];
            }
            return $commandes;
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la récupération des commandes : " . $e->getMessage());
        }
    }

    public function modifierCommande($id_commande_emballage, $statut_commande) {
        try {
            error_log("Tentative de modification du statut - ID: $id_commande_emballage, Nouveau statut: $statut_commande");
            
            // Valider le statut avec les accents exacts
            $statuts_valides = ['En attente', 'Expédiée', 'Livrée'];
            if (!in_array($statut_commande, $statuts_valides, true)) {
                error_log("Statut invalide reçu: '$statut_commande'. Statuts valides: " . implode(", ", $statuts_valides));
                throw new Exception("Statut invalide: $statut_commande");
            }

            // Vérifier si la commande existe
            $sql = "SELECT id_commande_emballage, Statut_commande FROM commandes_emballages WHERE id_commande_emballage = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id_commande_emballage]);
            $commande = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$commande) {
                error_log("Commande non trouvée: $id_commande_emballage");
                throw new Exception("Commande non trouvée");
            }

            error_log("Commande trouvée. Ancien statut: " . $commande['Statut_commande'] . ", Nouveau statut: $statut_commande");

            // Mettre à jour le statut
            $sql = "UPDATE commandes_emballages SET Statut_commande = :statut WHERE id_commande_emballage = :id";
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                'statut' => $statut_commande,
                'id' => $id_commande_emballage
            ]);

            if ($stmt->rowCount() === 0) {
                error_log("Aucune mise à jour effectuée pour la commande $id_commande_emballage");
                throw new Exception("Aucune modification n'a été effectuée");
            }

            error_log("Statut mis à jour avec succès");
            return true;

        } catch (Exception $e) {
            error_log("Erreur dans modifierCommande: " . $e->getMessage());
            throw $e;
        }
    }

    private function convertirStatutPourBD($statut) {
        // Convertir le statut du format interne vers le format ENUM de la BD
        $statut = strtolower(trim($statut));
        $map = [
            'en-attente' => 'En attente',
            'confirmee' => 'Expédiée',
            'livree' => 'Livrée',
            'annulee' => 'En attente' // Les commandes annulées retournent en attente
        ];
        return $map[$statut] ?? 'En attente';
    }

    private function convertirStatutDeBD($statut) {
        // Convertir le statut du format ENUM de la BD vers le format interne
        $statut = trim($statut);
        $map = [
            'En attente' => 'en-attente',
            'Expédiée' => 'confirmee',
            'Livrée' => 'livree'
        ];
        return $map[$statut] ?? 'en-attente';
    }

    public function supprimerCommande($id) {
        try {
            // Récupérer la commande pour avoir l'id_emballage
            $commande = $this->getCommandeById($id);
            if (!$commande) {
                throw new Exception("Commande non trouvée");
            }

            $this->pdo->beginTransaction();

            // Restaurer le stock de l'emballage
            $updateStock = "UPDATE emballages 
                          SET Stock_disponible = Stock_disponible + 1 
                          WHERE id_emballage = :id_emballage";
            
            $stmt = $this->pdo->prepare($updateStock);
            $stmt->execute([':id_emballage' => $commande['commande']['id_emballage']]);

            // Supprimer la commande
            $sql = "DELETE FROM commandes_emballages WHERE id_commande_emballage = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw new Exception("Erreur lors de la suppression de la commande : " . $e->getMessage());
        }
    }

    private function getEmballageDetails($id_emballage) {
        try {
            $sql = "SELECT * FROM emballages WHERE id_emballage = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id_emballage]);
            $result = $stmt->fetch();
            return $result ? Emballage::fromArray($result) : null;
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la récupération des détails de l'emballage : " . $e->getMessage());
        }
    }

    public function getCommandesByEmballage($id_emballage) {
        $sql = "SELECT c.*, e.Stock_disponible, e.Nom_produit, e.Materiau 
                FROM commandes_emballages c 
                JOIN emballages e ON c.id_emballage = e.id_emballage 
                WHERE c.id_emballage = :id_emballage 
                ORDER BY c.Date_creation DESC";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id_emballage' => $id_emballage]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception('Erreur lors de la récupération des commandes: ' . $e->getMessage());
        }
    }
}
?>
