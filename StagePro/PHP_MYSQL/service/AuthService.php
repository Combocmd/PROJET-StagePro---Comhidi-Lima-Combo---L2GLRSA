<?php
require_once __DIR__ . '/../repository/UtilisateurRepository.php';

class AuthService {
    public function login($email, $mdp) {
        $repo = new UtilisateurRepository();
        $user = $repo->findByEmail($email);
        if ($user && $user['mot_de_passe'] === $mdp) {
            return $user;
        }
        return null;
    }
}