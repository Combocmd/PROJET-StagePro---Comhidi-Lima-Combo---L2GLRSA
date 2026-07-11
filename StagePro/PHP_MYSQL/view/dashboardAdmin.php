<?php 
session_start(); 
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') { header('Location: connexion.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Modérateur - StagePro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <h2>StagePro</h2>
        <p style="color:#64748b; font-size:0.85rem; margin-top:-1.5rem; margin-bottom:2rem;">Espace Admin</p>
        <a href="dashboardAdmin.php" class="active">Vue Globale</a>
        <a href="connexion.php" style="margin-top: 10rem; color: #ef4444;">Se déconnecter</a>
    </div>

    <div class="main-content">
        <h2>Supervision Globale — Administrateur</h2>
        <div class="card" style="margin-top:1.5rem;">
            <h4>Statut du Système</h4>
            <p>Le serveur fonctionne normalement. Les fonctionnalités de modération (validation des fiches entreprises ou suppression des annonces abusives) seront raccordées dans la phase finale selon vos cas d'utilisation UML.</p>
        </div>
    </div>
</body>
</html>