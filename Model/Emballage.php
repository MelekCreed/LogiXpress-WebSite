<?php
class Emballage {
    private $id_emballage;
    private $nom_produit;
    private $categorie;
    private $materiau;
    private $prix_unitaire;
    private $stock_disponible;
    private $image;

    // Constructeur
    public function __construct($nom_produit, $categorie, $materiau, $prix_unitaire, $stock_disponible, $image = null, $id_emballage = null) {
        $this->id_emballage = $id_emballage;
        $this->nom_produit = $nom_produit;
        $this->categorie = $categorie;
        $this->materiau = $materiau;
        $this->prix_unitaire = $prix_unitaire;
        $this->stock_disponible = $stock_disponible;
        $this->image = $image;
    }

    // Getters
    public function getIdEmballage() {
        return $this->id_emballage;
    }

    public function getNomProduit() {
        return $this->nom_produit;
    }

    public function getCategorie() {
        return $this->categorie;
    }

    public function getMateriau() {
        return $this->materiau;
    }

    public function getPrixUnitaire() {
        return $this->prix_unitaire;
    }

    public function getStockDisponible() {
        return $this->stock_disponible;
    }

    public function getImage() {
        return $this->image;
    }

    // Setters
    public function setIdEmballage($id_emballage) {
        $this->id_emballage = $id_emballage;
    }

    public function setNomProduit($nom_produit) {
        $this->nom_produit = $nom_produit;
    }

    public function setCategorie($categorie) {
        $this->categorie = $categorie;
    }

    public function setMateriau($materiau) {
        $this->materiau = $materiau;
    }

    public function setPrixUnitaire($prix_unitaire) {
        $this->prix_unitaire = $prix_unitaire;
    }

    public function setStockDisponible($stock_disponible) {
        $this->stock_disponible = $stock_disponible;
    }

    public function setImage($image) {
        $this->image = $image;
    }

    // Méthode pour convertir un tableau associatif en objet Emballage
    public static function fromArray($data) {
        return new self(
            $data['Nom_produit'] ?? null,
            $data['Categorie'] ?? null,
            $data['Materiau'] ?? null,
            $data['Prix_unitaire'] ?? null,
            $data['Stock_disponible'] ?? null,
            $data['Image'] ?? null,
            $data['id_emballage'] ?? null
        );
    }

    // Méthode pour convertir l'objet en tableau associatif
    public function toArray() {
        return [
            'id_emballage' => $this->id_emballage,
            'Nom_produit' => $this->nom_produit,
            'Categorie' => $this->categorie,
            'Materiau' => $this->materiau,
            'Prix_unitaire' => $this->prix_unitaire,
            'Stock_disponible' => $this->stock_disponible,
            'Image' => $this->image
        ];
    }
}
?>