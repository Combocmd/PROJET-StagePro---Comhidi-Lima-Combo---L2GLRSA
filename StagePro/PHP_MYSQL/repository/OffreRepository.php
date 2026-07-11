<?php
require_once __DIR__ . '/../config/Database.php';

class OffreRepository {
    private $db;

    public function __construct() { $this->db = Database::getConnection(); }

    public function save($titre, $desc, $skills, $entrepriseId) {
        $stmt = $this->db->prepare("INSERT INTO offres (titre, description, competences_requises, entreprise_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$titre, $desc, $skills, $entrepriseId]);
    }

    public function findActives() {
        return $this->db->query("SELECT o.*, u.nom as entreprise_nom FROM offres o JOIN utilisateurs u ON o.entreprise_id = u.id WHERE o.active = 1 ORDER BY o.id DESC")->fetchAll();
    }

    public function findByEntreprise($entrepriseId) {
        $stmt = $this->db->prepare("SELECT * FROM offres WHERE entreprise_id = ? ORDER BY id DESC");
        $stmt->execute([$entrepriseId]);
        return $stmt->fetchAll();
    }

    public function searchByKeyword($word) {
        $stmt = $this->db->prepare("SELECT o.*, u.nom as entreprise_nom FROM offres o JOIN utilisateurs u ON o.entreprise_id = u.id WHERE o.active = 1 AND (o.titre LIKE ? OR o.description LIKE ?)");
        $stmt->execute(["%$word%", "%$word%"]);
        return $stmt->fetchAll();
    }

    public function searchBySkill($skill) {
        $stmt = $this->db->prepare("SELECT o.*, u.nom as entreprise_nom FROM offres o JOIN utilisateurs u ON o.entreprise_id = u.id WHERE o.active = 1 AND o.competences_requises LIKE ?");
        $stmt->execute(["%$skill%"]);
        return $stmt->fetchAll();
    }
}