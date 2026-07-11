<?php
require_once 'Utilisateur.php';

class Etudiant extends Utilisateur {
    private $prenom;
    private $formation;
    private $competences = [];

    public function __construct($id, $nom, $prenom, $email, $motDePasse, $formation, $competences = "") {
        parent::__construct($id, $nom, $email, $motDePasse, 'ETUDIANT');
        $this->prenom = $prenom;
        $this->formation = $formation;
        $this->competences = $competences ? array_map('trim', explode(',', $competences)) : [];
    }

    public function getPrenom() { return $this->prenom; }
    public function getFormation() { return $this->formation; }
    public function getCompetences() { return $this->competences; }
}