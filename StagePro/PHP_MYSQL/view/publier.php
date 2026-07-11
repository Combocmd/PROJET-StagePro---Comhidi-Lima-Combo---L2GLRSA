<?php 
session_start(); 
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ENTREPRISE') { header('Location: connexion.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer une offre - StagePro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <h2>StagePro</h2>
        <a href="dashboardEntreprise.php">Mes Annonces</a>
        <a href="publier.php" class="active">Publier une offre</a>
        <a href="connexion.php" style="margin-top: 10rem; color: #ef4444;">Se déconnecter</a>
    </div>

    <div class="main-content">
        <h2>Émettre une nouvelle demande de stage</h2>
        <div class="card" style="max-width: 600px;">
            <form action="../controller/EntrepriseController.php" method="POST">
                <div class="form-group">
                    <label>Intitulé de la mission (Titre)</label>
                    <input type="text" name="titre" class="form-control" required placeholder="ex: Développeur PHP / MySQL en Stage">
                </div>
                <div class="form-group">
                    <label>Description détaillée des objectifs</label>
                    <textarea name="description" class="form-control" rows="6" required placeholder="Décrivez les tâches confiées au stagiaire..."></textarea>
                </div>
                <div class="form-group">
                    <label>Compétences requises (séparées par des virgules)</label>
                    <input type="text" name="skills" class="form-control" placeholder="ex: HTML, CSS, PHP, BootStrap">
                </div>
                <button type="submit" name="publier_offre" class="btn" style="width:100%;">Valider et publier l'annonce</button>
            </form>
        </div>
    </div>
</body>
</html>