<?php
class OffreStage {
    private $id;
    private $titre;
    private $description;
    private $competencesRequises = [];
    private $entrepriseId;
    private $active;

    public function __construct($id, $titre, $description, $entrepriseId, $competencesRequises = "", $active = true) {
        $this->id = $id;
        $this->titre = $titre;
        $this->description = $description;
        $this->entrepriseId = $entrepriseId;
        $this->competencesRequises = $competencesRequises ? array_map('trim', explode(',', $competencesRequises)) : [];
        $this->active = (bool)$active;
    }

    public function getId() { return $this->id; }
    public function getTitre() { return $this->titre; }
    public function getDescription() { return $this->description; }
    public function getEntrepriseId() { return $this->entrepriseId; }
    public function getCompetencesRequises() { return $this->competencesRequises; }
    public function isActive() { return $this->active; }
}