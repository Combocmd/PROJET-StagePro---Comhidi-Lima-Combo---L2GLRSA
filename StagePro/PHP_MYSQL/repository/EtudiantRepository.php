<?php
require_once 'UtilisateurRepository.php';

class EtudiantRepository extends UtilisateurRepository {
    
    public function save($nom, $prenom, $email, $mdp, $formation, $competences) {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'ETUDIANT')");
            $stmt->execute([$nom, $email, $mdp]);
            $userId = $this->db->lastInsertId();

            $stmtDet = $this->db->prepare("INSERT INTO etudiants_details (utilisateur_id, prenom, formation, competences) VALUES (?, ?, ?, ?)");
            $stmtDet->execute([$userId, $prenom, $formation, $competences]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function findProfile($id) {
        $stmt = $this->db->prepare("SELECT u.*, ed.prenom, ed.formation, ed.competences FROM utilisateurs u JOIN etudiants_details ed ON u.id = ed.utilisateur_id WHERE u.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateSkills($id, $skills) {
        $stmt = $this->db->prepare("UPDATE etudiants_details SET competences = ? WHERE utilisateur_id = ?");
        return $stmt->execute([$skills, $id]);
    }
}