<?php 
session_start(); 
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ETUDIANT') { header('Location: connexion.php'); exit(); }
require_once '../service/OffreService.php';
require_once '../service/CandidatureService.php';

$etId = $_SESSION['user']['id'];
$offreService = new OffreService();
$candService = new CandidatureService();

// On récupère le profil complet mis de côté par le contrôleur et le service
$profile = isset($_SESSION['student_profile']) ? $_SESSION['student_profile'] : $etService->recupererProfil($etId);

// Filtrage des offres
$offres = $offreService->listerActives();
if(!empty($_GET['search_keyword'])) $offres = $offreService->filtrerParMotCle($_GET['search_keyword']);
if(!empty($_GET['search_skill'])) $offres = $offreService->filtrerParCompetence($_GET['search_skill']);

$mesCand = $candService->listerParEtudiant($etId);
?>