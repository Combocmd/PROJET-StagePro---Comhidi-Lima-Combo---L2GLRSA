<?php
session_start();
require_once '../service/AdminService.php';
require_once '../config/Database.php';

$admService = new AdminService();
$msg = ""; $admin = isset($_SESSION['admin']) ? $_SESSION['admin'] : null;

if (isset($_POST['login'])) {
    $res = $admService->connecter($_POST['email'], $_POST['mdp']);
    if($res) { $_SESSION['admin'] = $res; header("Location: MenuAdmin.php"); exit(); }
    else $msg = "Accès refusé. Identifiants invalides.";
}
if (isset($_GET['logout'])) { unset($_SESSION['admin']); header("Location: MenuAdmin.php"); exit(); }

// Statistiques globales de l'application
$db = Database::getConnection();
$nbEtudiants = $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role='ETUDIANT'")->fetchColumn();
$nbEntreprises = $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role='ENTREPRISE'")->fetchColumn();
$nbOffres = $db->query("SELECT COUNT(*) FROM offres_stage")->fetchColumn();
$nbCands = $db->query("SELECT COUNT(*) FROM candidatures")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><link rel="stylesheet" href="../style.css"><title>Espace Modérateur</title></head><body>
<?php if(!$admin): ?>
    <div class="auth-wrapper"><div class="auth-card"><h2>Supervision Système</h2><?php if($msg): ?><div class="alert"><?php echo $msg; ?></div><?php endif; ?><form method="POST"><div class="form-group"><input type="email" name="email" class="form-control" placeholder="E-mail Administrateur" required></div><div class="form-group"><input type="password" name="mdp" class="form-control" placeholder="Mot de passe master" required></div><button type="submit" name="login" class="btn" style="width:100%; background:#64748b;">Ouvrir la console</button></form><p style="text-align:center; margin-top:1rem;"><a href="../index.php">Retour</a></p></div></div>
<?php else: ?>
    <div class="dashboard"><div class="sidebar"><h2>StagePro ⚙️</h2><p>Mode Superviseur</p><a href="MenuAdmin.php" class="active">Vue d'ensemble</a><a href="MenuAdmin.php?logout=1" style="color:var(--danger); margin-top:5rem;">Fermer la console</a></div>
    <div class="main-content"><h2>Données de Production du Serveur</h2><div class="grid"><div class="card" style="border-left: 4px solid var(--primary);"><h3><?php echo $nbEtudiants; ?></h3><p>Étudiants inscrits</p></div><div class="card" style="border-left: 4px solid #0f172a;"><h3><?php echo $nbEntreprises; ?></h3><p>Entreprises partenaires</p></div><div class="card" style="border-left: 4px solid var(--success);"><h3><?php echo $nbOffres; ?></h3><p>Offres de stages publiées</p></div><div class="card" style="border-left: 4px solid #d97706;"><h3><?php echo $nbCands; ?></h3><p>Candidatures enregistrées</p></div></div></div></div>
<?php endif; ?>
</body></html>