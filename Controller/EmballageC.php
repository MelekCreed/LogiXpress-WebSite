<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../Model/Emballage.php';

class EmballageC {
    private $pdo;
    private $upload_dir = 'uploads/emballages/'; // Dossier pour les images

    public function __construct() {
        $this->pdo = config::getConnexion();
        
        // Créer le dossier d'upload s'il n'existe pas
        $full_upload_path = __DIR__ . '/../' . $this->upload_dir;
        if (!file_exists($full_upload_path)) {
            mkdir($full_upload_path, 0777, true);
        }
    }

    private function compressImage($image_data) {
        // Check if GD is available
        if (!extension_loaded('gd')) {
            return $image_data;
        }

        try {
            // Créer une image à partir des données
            $image = @imagecreatefromstring($image_data);
            
            if ($image === false) {
                return $image_data;
            }

            // Réduire la taille maximale
            $max_width = 600; // Réduit de 800 à 600
            $max_height = 600; // Réduit de 800 à 600
            
            $width = imagesx($image);
            $height = imagesy($image);
            
            // Toujours redimensionner si l'image fait plus de 500KB
            $should_resize = ($width > $max_width || $height > $max_height) || strlen($image_data) > 500 * 1024;
            
            if ($should_resize) {
                $ratio = min($max_width/$width, $max_height/$height);
                $new_width = round($width * $ratio);
                $new_height = round($height * $ratio);
                
                $new_image = imagecreatetruecolor($new_width, $new_height);
                
                // Préserver la transparence pour les PNG
                if (imageistruecolor($image)) {
                    imagealphablending($new_image, false);
                    imagesavealpha($new_image, true);
                }
                
                imagecopyresampled($new_image, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
                imagedestroy($image);
                $image = $new_image;
            }
            
            // Démarrer la capture de sortie
            ob_start();
            
            // Sauvegarder avec une qualité plus basse
            imagejpeg($image, null, 60); // Réduit de 75 à 60
            
            $compressed_image = ob_get_clean();
            
            // Libérer la mémoire
            imagedestroy($image);
            
            // Si l'image est toujours trop grande, la réduire davantage
            if (strlen($compressed_image) > 1024 * 1024) { // Si plus de 1MB
                $image = imagecreatefromstring($compressed_image);
                ob_start();
                imagejpeg($image, null, 40); // Qualité encore plus basse
                $compressed_image = ob_get_clean();
                imagedestroy($image);
            }
            
            return $compressed_image;
        } catch (Exception $e) {
            return $image_data;
        }
    }

    public function handleImageUpload($image_file) {
        if ($image_file['error'] !== 0) {
            return null;
        }

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($image_file['type'], $allowed_types)) {
            throw new Exception('Type de fichier non autorisé. Utilisez JPG, PNG ou GIF.');
        }

        // Générer un nom de fichier unique
        $extension = pathinfo($image_file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        
        // Chemin complet pour le déplacement du fichier
        $full_upload_path = __DIR__ . '/../' . $this->upload_dir . $filename;
        
        // Déplacer le fichier uploadé
        if (move_uploaded_file($image_file['tmp_name'], $full_upload_path)) {
            // Log pour le débogage
            error_log("Image uploadée vers: " . $full_upload_path);
            error_log("Chemin relatif stocké: " . $this->upload_dir . $filename);
            
            return $this->upload_dir . $filename; // Retourne le chemin relatif pour la BD
        }

        throw new Exception('Erreur lors du téléchargement de l\'image.');
    }

    public function ajouterEmballage(Emballage $emballage) {
        try {
            $query = "INSERT INTO emballages (Nom_produit, Categorie, Materiau, Prix_unitaire, Stock_disponible, Image) 
                      VALUES (:nom_produit, :categorie, :materiau, :prix_unitaire, :stock_disponible, :image)";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([
                ':nom_produit' => $emballage->getNomProduit(),
                ':categorie' => $emballage->getCategorie(),
                ':materiau' => $emballage->getMateriau(),
                ':prix_unitaire' => $emballage->getPrixUnitaire(),
                ':stock_disponible' => $emballage->getStockDisponible(),
                ':image' => $emballage->getImage() // Maintenant c'est un chemin de fichier
            ]);

            return true;
        } catch (Exception $e) {
            throw new Exception("Erreur lors de l'ajout : " . $e->getMessage());
        }
    }

    public function getEmballageById($id) {
        try {
            $sql = "SELECT * FROM emballages WHERE id_emballage = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $result = $stmt->fetch();
            return $result ? Emballage::fromArray($result) : null;
        } catch (Exception $e) {
            echo "❌ Erreur: " . $e->getMessage();
            return null;
        }
    }

    public function getAllEmballages() {
        try {
            $sql = "SELECT * FROM emballages";
            $stmt = $this->pdo->query($sql);
            $results = $stmt->fetchAll();
            
            $emballages = [];
            foreach ($results as $row) {
                $emballages[] = Emballage::fromArray($row);
            }
            return $emballages;
        } catch (Exception $e) {
            echo "❌ Erreur: " . $e->getMessage();
            return [];
        }
    }

    public function modifierEmballage(Emballage $emballage) {
        try {
            // Récupérer l'ancien emballage
            $ancien_emballage = $this->getEmballageById($emballage->getIdEmballage());
            if (!$ancien_emballage) {
                throw new Exception("Emballage non trouvé");
            }

            // Si pas de nouvelle image fournie, garder l'ancienne
            if ($emballage->getImage() === null) {
                $emballage->setImage($ancien_emballage->getImage());
            } else {
                // Si une nouvelle image est fournie, supprimer l'ancienne
                $old_image = $ancien_emballage->getImage();
                if ($old_image) {
                    $full_path = __DIR__ . '/../' . $old_image;
                    if (file_exists($full_path)) {
                        unlink($full_path);
                    }
                }
            }

            $sql = "UPDATE emballages 
                    SET Nom_produit = :nom_produit,
                        Categorie = :categorie,
                        Materiau = :materiau,
                        Prix_unitaire = :prix_unitaire,
                        Stock_disponible = :stock_disponible,
                        Image = :image
                    WHERE id_emballage = :id_emballage";
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                ':nom_produit' => $emballage->getNomProduit(),
                ':categorie' => $emballage->getCategorie(),
                ':materiau' => $emballage->getMateriau(),
                ':prix_unitaire' => $emballage->getPrixUnitaire(),
                ':stock_disponible' => $emballage->getStockDisponible(),
                ':image' => $emballage->getImage(),
                ':id_emballage' => $emballage->getIdEmballage()
            ]);

            if ($result) {
                // Log pour le débogage
                error_log("Mise à jour réussie pour l'emballage ID: " . $emballage->getIdEmballage());
                error_log("Nouveau chemin d'image: " . $emballage->getImage());
            }

            return $result;
        } catch (Exception $e) {
            error_log("Erreur lors de la modification de l'emballage: " . $e->getMessage());
            throw new Exception("Erreur lors de la modification : " . $e->getMessage());
        }
    }

    public function supprimerEmballage($id) {
        try {
            // Supprimer l'image associée
            $emballage = $this->getEmballageById($id);
            if ($emballage && $emballage->getImage()) {
                $full_path = __DIR__ . '/../' . $emballage->getImage();
                if (file_exists($full_path)) {
                    unlink($full_path);
                }
            }

            $sql = "DELETE FROM emballages WHERE id_emballage = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);

            return true;
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la suppression : " . $e->getMessage());
        }
    }
}
?>
