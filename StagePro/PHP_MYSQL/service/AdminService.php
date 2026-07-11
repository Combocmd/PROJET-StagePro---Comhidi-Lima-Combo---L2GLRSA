<?php
require_once __DIR__ . '/../config/Database.php';

class AdminService {
    private $db;

    public function __construct() { $this->db = Database::getConnection(); }

    public function connecter($email, $motDePasse) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = ? AND role = 'ADMIN'");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        if ($row && $row['mot_de_passe'] === $motDePasse) return $row;
        return null;
    }
}