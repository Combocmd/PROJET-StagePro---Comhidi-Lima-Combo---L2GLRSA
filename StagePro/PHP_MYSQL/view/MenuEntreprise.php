<?php
session_start();
require_once '../service/EntrepriseService.php';
require_once '../service/OffreService.php';
require_once '../service/CandidatureService.php';
require_once '../service/EtudiantService.php';

$entService = new EntrepriseService();
$offreService = new OffreService();
$candService = new CandidatureService();
$etService = new EtudiantService();

$msg = "";
$entreprise = isset($_SESSION['entreprise_id']) ? $entService->rechercherParId($_SESSION['entreprise_id']) : null;

if (isset($_POST['register'])) {
    $res = $entService->inscrire($_POST['nom'], $_POST['email'], $_POST['mdp'], $_POST['secteur'], $_POST['desc']);
    $msg = $res ? "Compte Entreprise configuré !" : "E-mail déjà utilisé.";
}
if (isset($_POST['login'])) {
    $res = $entService->connecter($_POST['email'], $_POST['mdp']);
    if ($res) { $_SESSION['entreprise_id'] = $res->getId(); header("Location: MenuEntreprise.php"); exit(); }
    else $msg = "Identifiants invalides.";
}
if (isset($_POST['publier']) && $entreprise) {
    $comps = array_map('trim', explode(',', $_POST['skills']));
    $offreService->publier($_POST['titre'], $_POST['description'], $entreprise->getId(), $comps);
    $msg = "Annonce mise en ligne !";
}
if (isset($_GET['status']) && isset($_GET['cand_id'])) {
    $candService->changerStatut($_GET['cand_id'], $_GET['status']);
    header("Location: MenuEntreprise.php"); exit();
}
if (isset($_GET['logout'])) { unset($_SESSION['entreprise_id']); header("Location: MenuEntreprise.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><link rel="stylesheet" href="../style.css"><title>Espace Entreprise</title></head><body>
<?php if (!$entreprise): ?>
    <div class="auth-wrapper"><div class="auth-card">
        <h2>Espace Recruteur</h2><?php if($msg): ?><div class="alert"><?php echo $msg; ?></div><?php endif; ?>
        <form method="POST"><h3>Connexion</h3><div class="form-group"><input type="email" name="email" class="form-control" placeholder="Email" required></div><div class="form-group"><input type="password" name="mdp" class="form-control" placeholder="Mot de passe" required></div><button type="submit" name="login" class="btn" style="width:100%;">Se connecter</button></form><hr style="margin:1.5rem 0; border-color:var(--border);">
        <form method="POST"><h3>Créer un compte</h3><div class="form-group"><input type="text" name="nom" class="form-control" placeholder="Raison Sociale" required></div><div class="form-group"><input type="email" name="email" class="form-control" placeholder="E-mail Pro" required></div><div class="form-group"><input type="password" name="mdp" class="form-control" placeholder="Mot de passe" required></div><div class="form-group"><input type="text" name="secteur" class="form-control" placeholder="Secteur (ex: Informatique)" required></div><div class="form-group"><textarea name="desc" class="form-control" placeholder="Description de l'entreprise"></textarea></div><button type="submit" name="register" class="btn" style="width:100%; background:#0f172a;">Ouvrir l'accès</button></form>
        <p style="text-align:center; margin-top:1rem;"><a href="../index.php">Retour</a></p>
    </div></div>
<?php else: ?>
    <div class="dashboard">
        <div class="sidebar"><h2>StagePro 💼</h2><p>Établissement :<br><strong><?php echo htmlspecialchars($entreprise->getNom()); ?></strong></p><a href="MenuEntreprise.php" class="active">Gestion des postes</a><a href="MenuEntreprise.php?logout=1" style="color:var(--danger); margin-top:5rem;">Déconnexion</a></div>
        <div class="main-content">
            <?php if($msg): ?><div class="alert" style="background:#d1fae5; color:#065f46;"><?php echo $msg; ?></div><?php endif; ?>
            <h2>Déposer une nouvelle offre</h2>
            <div class="card">
                <form method="POST"><div class="form-group"><input type="text" name="titre" class="form-control" placeholder="Titre du stage" required></div><div class="form-group"><textarea name="description" class="form-control" placeholder="Détail des missions" required></textarea></div><div class="form-group"><input type="text" name="skills" class="form-control" placeholder="Mots-clés / Compétences attendues (séparés par des virgules)"></div><button type="submit" name="publier" class="btn">Publier le poste</button></form>
            </div>
            <h2>Tableau de suivi des offres & Décisions</h2>
            <?php $myOffres = $offreService->listerParEntreprise($entreprise->getId()); foreach($myOffres as $o): ?>
                <div class="card">
                    <h3>📢 <?php echo htmlspecialchars($o->getTitre()); ?></h3>
                    <p><?php echo htmlspecialchars($o->getDescription()); ?></p>
                    <hr style="border-color:var(--border); margin:1rem 0;">
                    <h4>Candidatures reçues :</h4>
                    <?php $cands = $candService->listerParOffre($o->getId()); if(empty($cands)) echo "<p style='color:var(--text-secondary);'><small>Aucun dossier reçu pour le moment.</small></p>"; ?>
                    <?php foreach ($cands as $c): $et = $etService->rechercherParId($c->getEtudiantId()); if($et): ?>
                        <div style="background:#f8fafc; padding:1rem; border-radius:6px; display:flex; justify-content:space-between; margin-bottom:0.5rem; align-items:center; border:1px solid var(--border);">
                            <div><strong><?php echo htmlspecialchars($et->getPrenom() . ' ' . $et->getNom()); ?></strong> (<?php echo htmlspecialchars($et->getFormation()); ?>)<br><small>Compétences : <?php echo implode(', ', $et->getCompetences()); ?></small></div>
                            <div>
                                <?php if($c->getStatut() == 'EN_ATTENTE'): ?>
                                    <a href="MenuEntreprise.php?cand_id=<?php echo $c->getId(); ?>&status=ACCEPTEE" class="btn btn-success" style="padding:0.4rem 0.8rem; font-size:0.9rem;">Retenir</a>
                                    <a href="MenuEntreprise.php?cand_id=<?php echo $c->getId(); ?>&status=REFUSEE" class="btn btn-danger" style="padding:0.4rem 0.8rem; font-size:0.9rem;">Décliner</a>
                                <?php else: ?><span class="badge <?php echo $c->getStatut() == 'ACCEPTEE' ? 'badge-success' : 'badge-danger'; ?>"><?php echo $c->getStatut(); ?></span><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
</body></html>