<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../entity/Entreprise.php';

class EntrepriseService {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function inscrire($nom, $email, $motDePasse, $secteur, $description) {
        $stmt = $this->db->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) return null;

        $this->db->beginTransaction();
        try {
            $stmtUser = $this->db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'ENTREPRISE')");
            $stmtUser->execute([$nom, $email, $motDePasse]);
            $userId = $this->db->lastInsertId();

            $stmtDet = $this->db->prepare("INSERT INTO entreprises_details (utilisateur_id, secteur, description) VALUES (?, ?, ?)");
            $stmtDet->execute([$userId, $secteur, $description]);

            $this->db->commit();
            return new Entreprise($userId, $nom, $email, $motDePasse, $secteur, $description);
        } catch (Exception $e) {
            $this->db->rollBack();
            return null;
        }
    }

    public function connecter($email, $motDePasse) {
        $stmt = $this->db->prepare("SELECT u.*, ed.secteur, ed.description FROM utilisateurs u JOIN entreprises_details ed ON u.id = ed.utilisateur_id WHERE u.email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if ($row && $row['mot_de_passe'] === $motDePasse) {
            return new Entreprise($row['id'], $row['nom'], $row['email'], $row['mot_de_passe'], $row['secteur'], $row['description']);
        }
        return null;
    }

    public function rechercherParId($id) {
        $stmt = $this->db->prepare("SELECT u.*, ed.secteur, ed.description FROM utilisateurs u JOIN entreprises_details ed ON u.id = ed.utilisateur_id WHERE u.id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? new Entreprise($row['id'], $row['nom'], $row['email'], $row['mot_de_passe'], $row['secteur'], $row['description']) : null;
    }
}