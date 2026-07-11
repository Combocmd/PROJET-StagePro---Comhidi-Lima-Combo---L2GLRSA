<?php
require_once 'Utilisateur.php';

class Entreprise extends Utilisateur {
    private $secteur;
    private $description;

    public function __construct($id, $nom, $email, $motDePasse, $secteur, $description) {
        parent::__construct($id, $nom, $email, $motDePasse, 'ENTREPRISE');
        $this->secteur = $secteur;
        $this->description = $description;
    }

    public function getSecteur() { return $this->secteur; }
    public function getDescription() { return $this->description; }
}