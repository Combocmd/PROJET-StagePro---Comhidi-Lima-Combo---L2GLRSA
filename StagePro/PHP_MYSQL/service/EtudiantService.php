<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../entity/Etudiant.php';

class EtudiantService {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function inscrire($nom, $prenom, $email, $motDePasse, $formation) {
        $stmt = $this->db->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) return null;

        $this->db->beginTransaction();
        try {
            $stmtUser = $this->db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'ETUDIANT')");
            $stmtUser->execute([$nom, $email, $motDePasse]);
            $userId = $this->db->lastInsertId();

            $stmtDet = $this->db->prepare("INSERT INTO etudiants_details (utilisateur_id, prenom, formation, competences) VALUES (?, ?, ?, '')");
            $stmtDet->execute([$userId, $prenom, $formation]);

            $this->db->commit();
            return new Etudiant($userId, $nom, $prenom, $email, $motDePasse, $formation);
        } catch (Exception $e) {
            $this->db->rollBack();
            return null;
        }
    }

    public function connecter($email, $motDePasse) {
        $stmt = $this->db->prepare("SELECT u.*, ed.prenom, ed.formation, ed.competences FROM utilisateurs u JOIN etudiants_details ed ON u.id = ed.utilisateur_id WHERE u.email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if ($row && $row['mot_de_passe'] === $motDePasse) {
            return new Etudiant($row['id'], $row['nom'], $row['prenom'], $row['email'], $row['mot_de_passe'], $row['formation'], $row['competences']);
        }
        return null;
    }

    public function ajouterCompetence($etudiantId, $nouvelleComp) {
        $stmt = $this->db->prepare("SELECT competences FROM etudiants_details WHERE utilisateur_id = ?");
        $stmt->execute([$etudiantId]);
        $current = $stmt->fetchColumn();

        $comps = $current ? array_map('trim', explode(',', $current)) : [];
        if (!in_array($nouvelleComp, $comps)) {
            $comps[] = $nouvelleComp;
            $newString = implode(',', $comps);
            $update = $this->db->prepare("UPDATE etudiants_details SET competences = ? WHERE utilisateur_id = ?");
            $update->execute([$newString, $etudiantId]);
        }
    }

    public function rechercherParId($id) {
        $stmt = $this->db->prepare("SELECT u.*, ed.prenom, ed.formation, ed.competences FROM utilisateurs u JOIN etudiants_details ed ON u.id = ed.utilisateur_id WHERE u.id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? new Etudiant($row['id'], $row['nom'], $row['prenom'], $row['email'], $row['mot_de_passe'], $row['formation'], $row['competences']) : null;
    }
}