<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Entreprise - StagePro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="auth-wrapper">
    <div class="auth-card">
        <h2>Créer un compte Entreprise</h2>
        <form action="../controller/EntrepriseController.php" method="POST">
            <div class="form-group"><label>Nom de l'entreprise</label><input type="text" name="nom" class="form-control" required></div>
            <div class="form-group"><label>Email de contact</label><input type="email" name="email" class="form-control" required></div>
            <div class="form-group"><label>Mot de passe</label><input type="password" name="mdp" class="form-control" required></div>
            <div class="form-group"><label>Secteur d'activité</label><input type="text" name="secteur" class="form-control" placeholder="ex: Technologie, Banque" required></div>
            <div class="form-group"><label>Description de l'activité</label><textarea name="description" class="form-control" rows="3"></textarea></div>
            <button type="submit" name="inscription" class="btn" style="width: 100%;">S'inscrire</button>
        </form>
        <p style="margin-top: 1rem; text-align: center; font-size: 0.9rem;"><a href="accueil.php">Retour</a></p>
    </div>
</body>
</html>