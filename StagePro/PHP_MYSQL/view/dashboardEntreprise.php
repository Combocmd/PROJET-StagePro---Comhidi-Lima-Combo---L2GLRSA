<?php 
session_start(); 
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ENTREPRISE') { header('Location: connexion.php'); exit(); }
require_once '../service/OffreService.php';
require_once '../service/CandidatureService.php';

$entId = $_SESSION['user']['id'];
$offreService = new OffreService();
$candService = new CandidatureService();

$mesOffres = $offreService->listerParEntreprise($entId);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Entreprise - StagePro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <h2>StagePro</h2>
        <p style="color:#64748b; font-size:0.85rem; margin-top:-1.5rem; margin-bottom:2rem;">Espace Entreprise</p>
        <a href="dashboardEntreprise.php" class="active">Mes Annonces</a>
        <a href="publier.php">Publier une offre</a>
        <a href="connexion.php" style="margin-top: 10rem; color: #ef4444;">Se déconnecter</a>
    </div>

    <div class="main-content">
        <h2>Espace de gestion — <?php echo htmlspecialchars($_SESSION['user']['nom']); ?></h2>
        <p style="color: var(--text-secondary);">Gérez vos publications et évaluez les candidatures étudiantes reçues.</p>

        <h3 style="margin-top: 2rem;">Vos offres d'emploi & de stage</h3>
        <?php if(empty($mesOffres)) echo "<p class='card'>Vous n'avez pas encore créé d'offre. Cliquez sur 'Publier une offre' dans le menu de gauche.</p>"; ?>
        
        <?php foreach($mesOffres as $o): ?>
            <div class="card" style="margin-bottom: 1.5rem;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <h4>🎯 <?php echo htmlspecialchars($o['titre']); ?></h4>
                    <span class="badge badge-success">Active</span>
                </div>
                <p style="font-size:0.9rem; color: var(--text-secondary);"><?php echo nl2br(htmlspecialchars($o['description'])); ?></p>
                
                <h5 style="margin-bottom:0.5rem; color: #1e293b;">Candidatures reçues pour cette offre :</h5>
                <?php 
                $cands = $candService->listerParOffre($o['id']);
                if(empty($cands)) echo "<p style='font-size:0.85rem; color:var(--text-secondary); italic'>Aucun profil n'a postulé pour l'instant.</p>";
                foreach($cands as $c): ?>
                    <div style="background:#f8fafc; border:1px solid var(--border); padding:1rem; border-radius:6px; margin-bottom:0.5rem; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <strong><?php echo htmlspecialchars($c['prenom'] . " " . $c['nom']); ?></strong> — <?php echo htmlspecialchars($c['formation']); ?><br>
                            <span style="font-size:0.8rem; color:var(--primary);">Compétences : <?php echo htmlspecialchars($c['competences']); ?></span>
                        </div>
                        <div>
                            <?php if($c['statut'] === 'EN_ATTENTE'): ?>
                                <a href="../controller/EntrepriseController.php?action=accepter&id=<?php echo $c['id']; ?>" class="btn btn-success" style="padding:0.4rem 0.8rem; font-size:0.85rem;">Accepter</a>
                                <a href="../controller/EntrepriseController.php?action=refuser&id=<?php echo $c['id']; ?>" class="btn btn-danger" style="padding:0.4rem 0.8rem; font-size:0.85rem;">Refuser</a>
                            <?php else: ?>
                                <span class="badge <?php echo $c['statut'] === 'ACCEPTEE' ? 'badge-success' : 'badge-danger'; ?>"><?php echo $c['statut']; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>