<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../entity/OffreStage.php';

class OffreService {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function publier($titre, $description, $entrepriseId, $competencesRequisesArray) {
        $compString = implode(',', $competencesRequisesArray);
        $stmt = $this->db->prepare("INSERT INTO offres_stage (titre, description, competences_requises, entreprise_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$titre, $description, $compString, $entrepriseId]);
    }

    public function listerActives() {
        $stmt = $this->db->query("SELECT * FROM offres_stage WHERE active = 1");
        $offres = [];
        while ($row = $stmt->fetch()) {
            $offres[] = new OffreStage($row['id'], $row['titre'], $row['description'], $row['entreprise_id'], $row['competences_requises'], $row['active']);
        }
        return $offres;
    }

    public function listerParEntreprise($entId) {
        $stmt = $this->db->prepare("SELECT * FROM offres_stage WHERE entreprise_id = ?");
        $stmt->execute([$entId]);
        $offres = [];
        while ($row = $stmt->fetch()) {
            $offres[] = new OffreStage($row['id'], $row['titre'], $row['description'], $row['entreprise_id'], $row['competences_requises'], $row['active']);
        }
        return $offres;
    }

    public function filtrerParTitre($motCle) {
        $stmt = $this->db->prepare("SELECT * FROM offres_stage WHERE active = 1 AND titre LIKE ?");
        $stmt->execute(["%$motCle%"]);
        $offres = [];
        while ($row = $stmt->fetch()) {
            $offres[] = new OffreStage($row['id'], $row['titre'], $row['description'], $row['entreprise_id'], $row['competences_requises'], $row['active']);
        }
        return $offres;
    }

    public function filtrerParCompetence($comp) {
        $stmt = $this->db->prepare("SELECT * FROM offres_stage WHERE active = 1 AND competences_requises LIKE ?");
        $stmt->execute(["%$comp%"]);
        $offres = [];
        while ($row = $stmt->fetch()) {
            $offres[] = new OffreStage($row['id'], $row['titre'], $row['description'], $row['entreprise_id'], $row['competences_requises'], $row['active']);
        }
        return $offres;
    }

    public function rechercherParId($id) {
        $stmt = $this->db->prepare("SELECT * FROM offres_stage WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? new OffreStage($row['id'], $row['titre'], $row['description'], $row['entreprise_id'], $row['competences_requises'], $row['active']) : null;
    }
}