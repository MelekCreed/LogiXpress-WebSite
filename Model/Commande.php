<?php
class Commande {
    private $id_commande_emballage;
    private $id_emballage;
    private $id_client;
    private $statut_commande;
    private $total;
    private $date_creation;

    // Constructeur avec les paramètres requis en premier et les optionnels à la fin
    public function __construct(
        $id_emballage,
        $id_client,
        $total,
        $statut_commande = 'En attente',
        $date_creation = null,
        $id_commande_emballage = null
    ) {
        $this->id_commande_emballage = $id_commande_emballage;
        $this->id_emballage = $id_emballage;
        $this->id_client = $id_client;
        $this->setStatutCommande($statut_commande);
        $this->total = $total;
        $this->date_creation = $date_creation ?? date('Y-m-d H:i:s');
    }

    // Getters
    public function getIdCommandeEmballage() {
        return $this->id_commande_emballage;
    }

    public function getIdEmballage() {
        return $this->id_emballage;
    }

    public function getIdClient() {
        return $this->id_client;
    }

    public function getStatutCommande() {
        return $this->statut_commande ?? 'En attente';
    }

    public function getTotal() {
        return $this->total;
    }

    public function getDateCreation() {
        return $this->date_creation;
    }

    // Setters
    public function setIdCommandeEmballage($id_commande_emballage) {
        $this->id_commande_emballage = $id_commande_emballage;
    }

    public function setIdEmballage($id_emballage) {
        $this->id_emballage = $id_emballage;
    }

    public function setIdClient($id_client) {
        $this->id_client = $id_client;
    }

    public function setStatutCommande($statut_commande) {
        // Valider le statut avec les accents exacts
        $statuts_valides = ['En attente', 'Expédiée', 'Livrée'];
        if (!in_array($statut_commande, $statuts_valides, true)) {
            error_log("Statut invalide reçu: '" . $statut_commande . "', utilisation du statut par défaut 'En attente'");
            $statut_commande = 'En attente';
        }
        
        $this->statut_commande = $statut_commande;
    }

    public function setTotal($total) {
        if ($total < 0) {
            throw new Exception("Le total ne peut pas être négatif");
        }
        $this->total = $total;
    }

    public function setDateCreation($date_creation) {
        $this->date_creation = $date_creation;
    }

    // Méthode pour convertir un tableau associatif en objet Commande
    public static function fromArray($data) {
        // S'assurer que le statut est une des valeurs valides
        $statuts_valides = ['En attente', 'Expédiée', 'Livrée'];
        $statut = isset($data['Statut_commande']) && in_array($data['Statut_commande'], $statuts_valides, true)
            ? $data['Statut_commande']
            : 'En attente';
        
        return new self(
            $data['id_emballage'] ?? null,
            $data['id_client'] ?? null,
            $data['Total'] ?? 0,
            $statut,
            $data['Date_creation'] ?? null,
            $data['id_commande_emballage'] ?? null
        );
    }

    // Méthode pour convertir l'objet en tableau associatif
    public function toArray() {
        return [
            'id_commande_emballage' => $this->id_commande_emballage,
            'id_emballage' => $this->id_emballage,
            'id_client' => $this->id_client,
            'Statut_commande' => $this->statut_commande,
            'Total' => $this->total,
            'Date_creation' => $this->date_creation
        ];
    }

    // Méthode pour normaliser un statut
    public static function normaliserStatut($statut) {
        if (empty($statut)) {
            return 'En attente';
        }
        return $statut;
    }

    // Méthode pour obtenir le statut formaté pour l'affichage
    public function getStatutAffichage() {
        return $this->getStatutCommande();
    }

    // Méthode pour valider le statut de la commande
    public function isValidStatus($status) {
        return in_array($status, ['En attente', 'Expédiée', 'Livrée'], true);
    }

    // Méthode pour formater le total
    public function getFormattedTotal() {
        return number_format($this->total, 2, ',', ' ') . ' €';
    }

    // Méthode pour obtenir la date de création formatée
    public function getFormattedDate($format = 'd/m/Y H:i') {
        return date($format, strtotime($this->date_creation));
    }
}
?>
