<?php
require_once __DIR__ . '/../config/Database.php';

class CandidatureRepository {
    private $db;

    public function __construct() { $this->db = Database::getConnection(); }

    public function checkExists($etudiantId, $offreId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM candidatures WHERE etudiant_id = ? AND offre_id = ?");
        $stmt->execute([$etudiantId, $offreId]);
        return $stmt->fetchColumn() > 0;
    }

    public function save($etudiantId, $offreId) {
        $stmt = $this->db->prepare("INSERT INTO candidatures (etudiant_id, offre_id) VALUES (?, ?)");
        return $stmt->execute([$etudiantId, $offreId]);
    }

    public function findByEtudiant($etudiantId) {
        $stmt = $this->db->prepare("SELECT c.*, o.titre, u.nom as entreprise_nom FROM candidatures c JOIN offres o ON c.offre_id = o.id JOIN utilisateurs u ON o.entreprise_id = u.id WHERE c.etudiant_id = ?");
        $stmt->execute([$etudiantId]);
        return $stmt->fetchAll();
    }

    public function findByOffre($offreId) {
        $stmt = $this->db->prepare("SELECT c.*, u.nom, ed.prenom, ed.formation, ed.competences FROM candidatures c JOIN utilisateurs u ON c.etudiant_id = u.id JOIN etudiants_details ed ON u.id = ed.utilisateur_id WHERE c.offre_id = ?");
        $stmt->execute([$offreId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE candidatures SET statut = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
}