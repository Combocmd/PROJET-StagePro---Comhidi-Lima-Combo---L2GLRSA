<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>StagePro</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-wrapper">
    <div class="auth-card" style="text-align: center;">
        <h1 style="color: var(--primary);">StagePro 🚀</h1>
        <p style="color: var(--text-secondary); margin-bottom:2rem;">Solution Web Professionnelle de Gestion des Stages</p>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <a href="view/MenuEtudiant.php" class="btn">Espace Étudiant</a>
            <a href="view/MenuEntreprise.php" class="btn" style="background:#0f172a;">Espace Entreprise</a>
            <a href="view/MenuAdmin.php" class="btn" style="background:#64748b;">Espace Administrateur</a>
        </div>
    </div>
</body></html>