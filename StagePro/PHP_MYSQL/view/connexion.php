<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - StagePro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="auth-wrapper">
    <div class="auth-card">
        <h2>Connexion à votre espace</h2>
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger">Identifiants incorrects, veuillez réessayer.</div>
        <?php endif; ?>
        <?php if(isset($_GET['registered']) && $_GET['registered'] == 1): ?>
            <div class="alert alert-success">Inscription validée ! Connectez-vous.</div>
        <?php endif; ?>

        <form action="../controller/AuthController.php" method="POST">
            <div class="form-group">
                <label>Adresse Email</label>
                <input type="email" name="email" class="form-control" required placeholder="exemple@domain.com">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mdp" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" name="connexion" class="btn" style="width: 100%;">Valider</button>
        </form>
        <p style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;"><a href="accueil.php">Retour à la page d'accueil</a></p>
    </div>
</body>
</html>