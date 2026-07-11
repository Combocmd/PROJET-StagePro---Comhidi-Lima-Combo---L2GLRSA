<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../entity/Candidature.php';

class CandidatureService {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function postuler($etudiantId, $offreId) {
        $stmt = $this->db->prepare("SELECT id FROM candidatures WHERE etudiant_id = ? AND offre_id = ?");
        $stmt->execute([$etudiantId, $offreId]);
        if ($stmt->fetch()) return false;

        $ins = $this->db->prepare("INSERT INTO candidatures (etudiant_id, offre_id, date_candidature) VALUES (?, ?, ?)");
        return $ins->execute([$etudiantId, $offreId, date('Y-m-d')]);
    }

    public function listerParEtudiant($etId) {
        $stmt = $this->db->prepare("SELECT * FROM candidatures WHERE etudiant_id = ?");
        $stmt->execute([$etId]);
        $cands = [];
        while ($row = $stmt->fetch()) {
            $cands[] = new Candidature($row['id'], $row['etudiant_id'], $row['offre_id'], $row['statut'], $row['date_candidature']);
        }
        return $cands;
    }

    public function listerParOffre($offreId) {
        $stmt = $this->db->prepare("SELECT * FROM candidatures WHERE offre_id = ?");
        $stmt->execute([$offreId]);
        $cands = [];
        while ($row = $stmt->fetch()) {
            $cands[] = new Candidature($row['id'], $row['etudiant_id'], $row['offre_id'], $row['statut'], $row['date_candidature']);
        }
        return $cands;
    }

    public function changerStatut($candId, $statut) {
        $stmt = $this->db->prepare("UPDATE candidatures SET statut = ? WHERE id = ?");
        return $stmt->execute([$statut, $candId]);
    }
}