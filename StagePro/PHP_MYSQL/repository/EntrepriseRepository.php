<?php
require_once 'UtilisateurRepository.php';

class EntrepriseRepository extends UtilisateurRepository {

    public function save($nom, $email, $mdp, $secteur, $description) {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'ENTREPRISE')");
            $stmt->execute([$nom, $email, $mdp]);
            $userId = $this->db->lastInsertId();

            $stmtDet = $this->db->prepare("INSERT INTO entreprises_details (utilisateur_id, secteur, description) VALUES (?, ?, ?)");
            $stmtDet->execute([$userId, $secteur, $description]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}