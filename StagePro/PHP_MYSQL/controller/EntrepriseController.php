<?php
session_start();
require_once __DIR__ . '/../service/EntrepriseService.php';
require_once __DIR__ . '/../service/OffreService.php';
require_once __DIR__ . '/../service/CandidatureService.php';

$entService = new EntrepriseService();
$offreService = new OffreService();
$candService = new CandidatureService();

if (isset($_POST['inscription'])) {
    $success = $entService->inscrire($_POST['nom'], $_POST['email'], $_POST['mdp'], $_POST['secteur'], $_POST['description']);
    header('Location: ../view/connexion.php?registered=' . ($success ? 1 : 0));
    exit();
}

if (isset($_POST['publier_offre'])) {
    $offreService->publier($_POST['titre'], $_POST['description'], $_POST['skills'], $_SESSION['user']['id']);
    header('Location: ../view/dashboardEntreprise.php?published=1');
    exit();
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $statut = ($_GET['action'] === 'accepter') ? 'ACCEPTEE' : 'REFUSEE';
    $candService->changerStatut($_GET['id'], $statut);
    header('Location: ../view/dashboardEntreprise.php');
    exit();
}