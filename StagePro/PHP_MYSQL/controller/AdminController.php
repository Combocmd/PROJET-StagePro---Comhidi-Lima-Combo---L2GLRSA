<?php
session_start();
require_once __DIR__ . '/../service/AuthService.php';
require_once __DIR__ . '/../service/EtudiantService.php';

if (isset($_POST['connexion'])) {
    $auth = new AuthService();
    $user = $auth->login($_POST['email'], $_POST['mdp']);
    
    if ($user) {
        $_SESSION['user'] = $user;
        
        if ($user['role'] === 'ETUDIANT') {
            // Comme en Java, on charge le profil complet de l'étudiant
            $etudiantService = new EtudiantService();
            $_SESSION['student_profile'] = $etudiantService->recupererProfil($user['id']);
            header('Location: ../view/dashboardEtudiant.php');
        } 
        elseif ($user['role'] === 'ENTREPRISE') {
            header('Location: ../view/dashboardEntreprise.php');
        } 
        elseif ($user['role'] === 'ADMIN') {
            header('Location: ../view/dashboardAdmin.php');
        }
    } else {
        header('Location: ../view/connexion.php?error=1');
    }
    exit();
}