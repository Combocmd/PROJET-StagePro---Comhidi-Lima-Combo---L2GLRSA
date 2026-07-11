package view;

import entity.Candidature;
import entity.Etudiant;
import entity.OffreStage;
import service.CandidatureService;
import service.EtudiantService;
import service.OffreService;

import java.util.List;
import java.util.Scanner;

public class MenuEtudiant {

    private Scanner sc;
    private EtudiantService etudiantService;
    private OffreService offreService;
    private CandidatureService candidatureService;

    public MenuEtudiant(Scanner sc, EtudiantService etudiantService, OffreService offreService,
                         CandidatureService candidatureService) {
        this.sc = sc;
        this.etudiantService = etudiantService;
        this.offreService = offreService;
        this.candidatureService = candidatureService;
    }

    public void afficher() {
        int choix;
        do {
            System.out.println("\n===== ESPACE ETUDIANT =====");
            System.out.println("1. S'inscrire");
            System.out.println("2. Se connecter");
            System.out.println("0. Retour");
            System.out.print("Votre choix : ");
            choix = lireEntier();

            switch (choix) {
                case 1:
                    inscrire();
                    break;
                case 2:
                    connecter();
                    break;
                case 0:
                    System.out.println("Retour au menu principal.");
                    break;
                default:
                    System.out.println("Choix invalide.");
            }
        } while (choix != 0);
    }

    private void inscrire() {
        System.out.println("\n--- Inscription Etudiant ---");
        System.out.print("Nom : ");
        String nom = sc.nextLine();
        System.out.print("Prenom : ");
        String prenom = sc.nextLine();
        System.out.print("Email : ");
        String email = sc.nextLine();
        System.out.print("Mot de passe : ");
        String motDePasse = sc.nextLine();
        System.out.print("Formation : ");
        String formation = sc.nextLine();

        Etudiant etudiant = etudiantService.inscrire(nom, prenom, email, motDePasse, formation);
        if (etudiant == null) {
            System.out.println("Un compte existe deja avec cet email.");
        } else {
            System.out.println("Inscription reussie ! Vous pouvez maintenant vous connecter.");
        }
    }

    private void connecter() {
        System.out.println("\n--- Connexion Etudiant ---");
        System.out.print("Email : ");
        String email = sc.nextLine();
        System.out.print("Mot de passe : ");
        String motDePasse = sc.nextLine();

        Etudiant etudiant = etudiantService.connecter(email, motDePasse);
        if (etudiant == null) {
            System.out.println("Email ou mot de passe incorrect.");
            return;
        }
        System.out.println("Bienvenue " + etudiant.getPrenom() + " !");
        menuEspacePersonnel(etudiant);
    }

    private void menuEspacePersonnel(Etudiant etudiant) {
        int choix;
        do {
            System.out.println("\n===== ESPACE PERSONNEL - " + etudiant.getPrenom() + " =====");
            System.out.println("1. Voir toutes les offres actives");
            System.out.println("2. Rechercher une offre par mot-cle");
            System.out.println("3. Filtrer les offres par competence");
            System.out.println("4. Ajouter une competence a mon profil");
            System.out.println("5. Postuler a une offre");
            System.out.println("6. Voir mes candidatures");
            System.out.println("7. Voir mon profil");
            System.out.println("0. Se deconnecter");
            System.out.print("Votre choix : ");
            choix = lireEntier();

            switch (choix) {
                case 1:
                    afficherOffres(offreService.listerActives());
                    break;
                case 2:
                    System.out.print("Mot-cle : ");
                    String motCle = sc.nextLine();
                    afficherOffres(offreService.filtrerParTitre(motCle));
                    break;
                case 3:
                    System.out.print("Competence recherchee : ");
                    String competence = sc.nextLine();
                    afficherOffres(offreService.filtrerParCompetence(competence));
                    break;
                case 4:
                    System.out.print("Nouvelle competence : ");
                    String nouvelleCompetence = sc.nextLine();
                    etudiant.ajouterCompetence(nouvelleCompetence);
                    System.out.println("Competence ajoutee.");
                    break;
                case 5:
                    postulerOffre(etudiant);
                    break;
                case 6:
                    afficherCandidatures(etudiant);
                    break;
                case 7:
                    System.out.println(etudiant);
                    break;
                case 0:
                    System.out.println("Deconnexion...");
                    break;
                default:
                    System.out.println("Choix invalide.");
            }
        } while (choix != 0);
    }

    private void afficherOffres(List<OffreStage> offres) {
        if (offres.isEmpty()) {
            System.out.println("Aucune offre trouvee.");
            return;
        }
        System.out.println("\n--- Offres disponibles ---");
        for (OffreStage o : offres) {
            System.out.println(o);
        }
    }

    private void postulerOffre(Etudiant etudiant) {
        afficherOffres(offreService.listerActives());
        System.out.print("ID de l'offre choisie : ");
        int idOffre = lireEntier();
        OffreStage offre = offreService.rechercherParId(idOffre);
        if (offre == null) {
            System.out.println("Offre introuvable.");
            return;
        }
        Candidature candidature = candidatureService.postuler(etudiant, offre);
        if (candidature == null) {
            System.out.println("Vous avez deja postule a cette offre.");
        } else {
            System.out.println("Candidature envoyee avec succes !");
        }
    }

    private void afficherCandidatures(Etudiant etudiant) {
        List<Candidature> candidatures = candidatureService.listerParEtudiant(etudiant);
        if (candidatures.isEmpty()) {
            System.out.println("Vous n'avez encore postule a aucune offre.");
            return;
        }
        System.out.println("\n--- Mes candidatures ---");
        for (Candidature c : candidatures) {
            System.out.println(c);
        }
    }

    private int lireEntier() {
        while (!sc.hasNextInt()) {
            System.out.print("Veuillez entrer un nombre valide : ");
            sc.next();
        }
        int valeur = sc.nextInt();
        sc.nextLine();
        return valeur;
    }
}