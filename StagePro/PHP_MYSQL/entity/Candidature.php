<?php
class Candidature {
    private $id;
    private $etudiantId;
    private $offreId;
    private $statut;
    private $dateCandidature;

    public function __construct($id, $etudiantId, $offreId, $statut = "EN_ATTENTE", $dateCandidature = null) {
        $this->id = $id;
        $this->etudiantId = $etudiantId;
        $this->offreId = $offreId;
        $this->statut = $statut;
        $this->dateCandidature = $dateCandidature ?? date('Y-m-d');
    }

    public function getId() { return $this->id; }
    public function getEtudiantId() { return $this->etudiantId; }
    public function getOffreId() { return $this->offreId; }
    public function getStatut() { return $this->statut; }
    public function getDateCandidature() { return $this->dateCandidature; }
}