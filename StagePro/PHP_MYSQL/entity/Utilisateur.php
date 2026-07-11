<?php
abstract class Utilisateur {
    protected $id;
    protected $nom;
    protected $email;
    protected $motDePasse;
    protected $role;

    public function __construct($id, $nom, $email, $motDePasse, $role) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
    }

    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getEmail() { return $this->email; }
    public function getRole() { return $this->role; }
    public function verifierMotDePasse($mdpSaisi) { return $this->motDePasse === $mdpSaisi; }
}