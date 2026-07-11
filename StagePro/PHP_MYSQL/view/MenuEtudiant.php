<?php
session_start();
require_once '../service/EtudiantService.php';
require_once '../service/OffreService.php';
require_once '../service/CandidatureService.php';
require_once '../service/EntrepriseService.php';

$etService = new EtudiantService();
$offreService = new OffreService();
$candService = new CandidatureService();
$entService = new EntrepriseService();

$msg = "";
$etudiant = isset($_SESSION['etudiant_id']) ? $etService->rechercherParId($_SESSION['etudiant_id']) : null;

if (isset($_POST['register'])) {
    $res = $etService->inscrire($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['formation']);
    $msg = $res ? "Inscription validée !" : "Erreur : cet e-mail est déjà pris.";
}
if (isset($_POST['login'])) {
    $res = $etService->connecter($_POST['email'], $_POST['mdp']);
    if ($res) { $_SESSION['etudiant_id'] = $res->getId(); header("Location: MenuEtudiant.php"); exit(); }
    else $msg = "E-mail ou mot de passe incorrect.";
}
if (isset($_POST['add_skill']) && $etudiant) {
    $etService->ajouterCompetence($etudiant->getId(), $_POST['skill']);
    header("Location: MenuEtudiant.php"); exit();
}
if (isset($_GET['postuler']) && $etudiant) {
    $res = $candService->postuler($etudiant->getId(), $_GET['postuler']);
    $msg = $res ? "Candidature envoyée avec succès !" : "Vous avez déjà postulé à cette offre.";
}
if (isset($_GET['logout'])) { unset($_SESSION['etudiant_id']); header("Location: MenuEtudiant.php"); exit(); }

$offres = $offreService->listerActives();
if (!empty($_GET['keyword'])) $offres = $offreService->filtrerParTitre($_GET['keyword']);
if (!empty($_GET['skill'])) $offres = $offreService->filtrerParCompetence($_GET['skill']);
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><link rel="stylesheet" href="../style.css"><title>Espace Étudiant</title></head><body>
<?php if (!$etudiant): ?>
    <div class="auth-wrapper"><div class="auth-card">
        <h2>Espace Étudiant</h2><?php if($msg): ?><div class="alert"><?php echo $msg; ?></div><?php endif; ?>
        <form method="POST"><h3>Connexion</h3><div class="form-group"><input type="email" name="email" class="form-control" placeholder="Email" required></div><div class="form-group"><input type="password" name="mdp" class="form-control" placeholder="Mot de passe" required></div><button type="submit" name="login" class="btn" style="width:100%;">Entrer</button></form><hr style="margin:1.5rem 0; border-color:var(--border);">
        <form method="POST"><h3>Inscription</h3><div class="form-group"><input type="text" name="nom" class="form-control" placeholder="Nom" required></div><div class="form-group"><input type="text" name="prenom" class="form-control" placeholder="Prénom" required></div><div class="form-group"><input type="email" name="email" class="form-control" placeholder="Email" required></div><div class="form-group"><input type="password" name="mdp" class="form-control" placeholder="Mot de passe" required></div><div class="form-group"><input type="text" name="formation" class="form-control" placeholder="Formation (ex: Licence 2)" required></div><button type="submit" name="register" class="btn" style="width:100%; background:#10b981;">S'inscrire</button></form>
        <p style="text-align:center; margin-top:1rem;"><a href="../index.php">Retour</a></p>
    </div></div>
<?php else: ?>
    <div class="dashboard">
        <div class="sidebar"><h2>StagePro 🎓</h2><p>Bienvenue, <?php echo htmlspecialchars($etudiant->getPrenom()); ?></p><a href="MenuEtudiant.php" class="active">Tableau de bord</a><a href="MenuEtudiant.php?logout=1" style="color:var(--danger); margin-top:5rem;">Quitter</a></div>
        <div class="main-content">
            <h2>Mon Profil</h2>
            <div class="card">
                <p><strong>Nom complet :</strong> <?php echo htmlspecialchars($etudiant->getPrenom() . ' ' . $etudiant->getNom()); ?></p>
                <p><strong>Cursus :</strong> <?php echo htmlspecialchars($etudiant->getFormation()); ?></p>
                <p><strong>Mes Compétences :</strong> <?php echo implode(', ', $etudiant->getCompetences()) ?: 'Aucune compétence listée.'; ?></p>
                <form method="POST" style="display:flex; gap:1rem; max-width:350px;"><input type="text" name="skill" class="form-control" placeholder="Ajouter un skill (ex: PHP)" required><button type="submit" name="add_skill" class="btn">+</button></form>
            </div>
            <?php if($msg): ?><div class="alert" style="background:#d1fae5; color:#065f46;"><?php echo $msg; ?></div><?php endif; ?>
            <h2>Recherche d'Opportunités</h2>
            <div style="display:flex; gap:1rem; margin-bottom:1.5rem;"><form method="GET" style="display:flex; gap:1rem; flex:1;"><input type="text" name="keyword" class="form-control" placeholder="Par mot-clé"><button type="submit" class="btn">Chercher</button></form><form method="GET" style="display:flex; gap:1rem; flex:1;"><input type="text" name="skill" class="form-control" placeholder="Par compétence"><button type="submit" class="btn" style="background:#0f172a;">Filtrer</button></form></div>
            <div class="grid">
                <?php foreach ($offres as $o): $ent = $entService->rechercherParId($o->getEntrepriseId()); ?>
                    <div class="card">
                        <h3>🏢 <?php echo htmlspecialchars($o->getTitre()); ?></h3>
                        <p style="color:var(--primary); font-weight:500;">Société : <?php echo htmlspecialchars($ent ? $ent->getNom() : 'Anonyme'); ?></p>
                        <p><?php echo htmlspecialchars($o->getDescription()); ?></p>
                        <p><small><strong>Prérequis :</strong> <?php echo implode(', ', $o->getCompetencesRequises()); ?></small></p>
                        <a href="MenuEtudiant.php?postuler=<?php echo $o->getId(); ?>" class="btn" style="width:100%; margin-top:1rem;">Soumettre ma candidature</a>
                    </div>
                <?php endforeach; ?>
            </div>
            <h2>Suivi de mes demandes</h2>
            <div class="card">
                <?php $myCands = $candService->listerParEtudiant($etudiant->getId()); if(empty($myCands)) echo "<p>Aucun dossier envoyé.</p>"; ?>
                <?php foreach ($myCands as $c): $o = $offreService->rechercherParId($c->getOffreId()); ?>
                    <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border); padding:0.75rem 0;">
                        <span>Poste : <strong><?php echo htmlspecialchars($o ? $o->getTitre() : 'Indisponible'); ?></strong></span>
                        <span class="badge <?php echo $c->getStatut() == 'EN_ATTENTE' ? 'badge-waiting' : ($c->getStatut() == 'ACCEPTEE' ? 'badge-success' : 'badge-danger'); ?>"><?php echo $c->getStatut(); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
</body></html>