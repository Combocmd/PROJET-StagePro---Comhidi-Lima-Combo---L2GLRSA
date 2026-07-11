<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Étudiant - StagePro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="auth-wrapper">
    <div class="auth-card">
        <h2>Créer un compte Étudiant</h2>
        <form action="../controller/EtudiantController.php" method="POST">
            <div class="form-group"><label>Nom</label><input type="text" name="nom" class="form-control" required></div>
            <div class="form-group"><label>Prénom</label><input type="text" name="prenom" class="form-control" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="form-group"><label>Mot de passe</label><input type="password" name="mdp" class="form-control" required></div>
            <div class="form-group"><label>Formation / Niveau</label><input type="text" name="formation" class="form-control" placeholder="ex: L2 Informatique" required></div>
            <div class="form-group"><label>Compétences initiales (séparées par des virgules)</label><input type="text" name="competences" class="form-control" placeholder="ex: Java, PHP, SQL"></div>
            <button type="submit" name="inscription" class="btn" style="width: 100%;">S'inscrire</button>
        </form>
        <p style="margin-top: 1rem; text-align: center; font-size: 0.9rem;"><a href="accueil.php">Retour</a></p>
    </div>
</body>
</html>