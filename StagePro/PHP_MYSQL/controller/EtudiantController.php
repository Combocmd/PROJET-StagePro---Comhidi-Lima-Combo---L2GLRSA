<?php
session_start();
require_once __DIR__ . '/../service/EtudiantService.php';
require_once __DIR__ . '/../service/CandidatureService.php';

$etudiantService = new EtudiantService();
$candService = new CandidatureService();

if (isset($_POST['inscription'])) {
    $success = $etudiantService->inscrire($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['formation'], $_POST['competences']);
    header('Location: ../view/connexion.php?registered=' . ($success ? 1 : 0));
    exit();
}

if (isset($_POST['add_skill'])) {
    $profile = $etudiantService->recupererProfil($_SESSION['user']['id']);
    $etudiantService->ajouterCompetence($_SESSION['user']['id'], $profile['competences'], $_POST['skill']);
    header('Location: ../view/dashboardEtudiant.php');
    exit();
}

if (isset($_GET['postuler'])) {
    $res = $candService->postuler($_SESSION['user']['id'], $_GET['postuler']);
    header('Location: ../view/dashboardEtudiant.php?applied=' . ($res ? '1' : 'already'));
    exit();
}