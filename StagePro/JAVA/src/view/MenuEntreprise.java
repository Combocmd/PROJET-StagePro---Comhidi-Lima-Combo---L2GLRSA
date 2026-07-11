package view;

import entity.Candidature;
import entity.Entreprise;
import entity.OffreStage;
import entity.StatutCandidature;
import service.CandidatureService;
import service.EntrepriseService;
import service.OffreService;

import java.util.ArrayList;
import java.util.List;
import java.util.Scanner;

public class MenuEntreprise {

    private Scanner sc;
    private EntrepriseService entrepriseService;
    private OffreService offreService;
    private CandidatureService candidatureService;

    public MenuEntreprise(Scanner sc, EntrepriseService entrepriseService, OffreService offreService,
                           CandidatureService candidatureService) {
        this.sc = sc;
        this.entrepriseService = entrepriseService;
        this.offreService = offreService;
        this.candidatureService = candidatureService;
    }

    public void afficher() {
        int choix;
        do {
            System.out.println("\n===== ESPACE ENTREPRISE =====");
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
        System.out.println("\n--- Inscription Entreprise ---");
        System.out.print("Nom de l'entreprise : ");
        String nom = sc.nextLine();
        System.out.print("Email : ");
        String email = sc.nextLine();
        System.out.print("Mot de passe : ");
        String motDePasse = sc.nextLine();
        System.out.print("Secteur d'activite : ");
        String secteur = sc.nextLine();
        System.out.print("Description : ");
        String description = sc.nextLine();

        Entreprise entreprise = entrepriseService.inscrire(nom, email, motDePasse, secteur, description);
        if (entreprise == null) {
            System.out.println("Un compte existe deja avec cet email.");
        } else {
            System.out.println("Inscription reussie ! Vous pouvez maintenant vous connecter.");
        }
    }

    private void connecter() {
        System.out.println("\n--- Connexion Entreprise ---");
        System.out.print("Email : ");
        String email = sc.nextLine();
        System.out.print("Mot de passe : ");
        String motDePasse = sc.nextLine();

        Entreprise entreprise = entrepriseService.connecter(email, motDePasse);
        if (entreprise == null) {
            System.out.println("Email ou mot de passe incorrect.");
            return;
        }
        System.out.println("Bienvenue " + entreprise.getNom() + " !");
        menuEspacePersonnel(entreprise);
    }

    private void menuEspacePersonnel(Entreprise entreprise) {
        int choix;
        do {
            System.out.println("\n===== ESPACE ENTREPRISE - " + entreprise.getNom() + " =====");
            System.out.println("1. Publier une offre de stage");
            System.out.println("2. Voir mes offres");
            System.out.println("3. Voir les candidatures recues pour une offre");
            System.out.println("4. Changer le statut d'une candidature");
            System.out.println("0. Se deconnecter");
            System.out.print("Votre choix : ");
            choix = lireEntier();

            switch (choix) {
                case 1:
                    publierOffre(entreprise);
                    break;
                case 2:
                    afficherOffres(entreprise);
                    break;
                case 3:
                    voirCandidatures(entreprise);
                    break;
                case 4:
                    changerStatutCandidature(entreprise);
                    break;
                case 0:
                    System.out.println("Deconnexion...");
                    break;
                default:
                    System.out.println("Choix invalide.");
            }
        } while (choix != 0);
    }

    private void publierOffre(Entreprise entreprise) {
        System.out.println("\n--- Publier une offre ---");
        System.out.print("Titre : ");
        String titre = sc.nextLine();
        System.out.print("Description : ");
        String description = sc.nextLine();

        List<String> competencesRequises = new ArrayList<>();
        String reponse;
        do {
            System.out.print("Ajouter une competence requise (laisser vide pour terminer) : ");
            reponse = sc.nextLine();
            if (!reponse.trim().isEmpty()) {
                competencesRequises.add(reponse.trim());
            }
        } while (!reponse.trim().isEmpty());

        OffreStage offre = offreService.publier(titre, description, entreprise, competencesRequises);
        System.out.println("Offre publiee avec succes : " + offre);
    }

    private void afficherOffres(Entreprise entreprise) {
        List<OffreStage> offres = entreprise.getOffres();
        if (offres.isEmpty()) {
            System.out.println("Vous n'avez publie aucune offre pour le moment.");
            return;
        }
        System.out.println("\n--- Mes offres ---");
        for (OffreStage o : offres) {
            System.out.println(o);
        }
    }

    private void voirCandidatures(Entreprise entreprise) {
        afficherOffres(entreprise);
        if (entreprise.getOffres().isEmpty()) {
            return;
        }
        System.out.print("ID de l'offre : ");
        int idOffre = lireEntier();
        OffreStage offre = offreService.rechercherParId(idOffre);
        if (offre == null || offre.getEntreprise().getId() != entreprise.getId()) {
            System.out.println("Offre introuvable.");
            return;
        }
        List<Candidature> candidatures = candidatureService.listerParOffre(offre);
        if (candidatures.isEmpty()) {
            System.out.println("Aucune candidature recue pour cette offre.");
            return;
        }
        System.out.println("\n--- Candidatures recues ---");
        for (Candidature c : candidatures) {
            System.out.println(c);
        }
    }

    private void changerStatutCandidature(Entreprise entreprise) {
        voirCandidatures(entreprise);
        System.out.print("ID de la candidature a modifier : ");
        int idCandidature = lireEntier();
        System.out.println("1. Accepter");
        System.out.println("2. Refuser");
        System.out.print("Votre choix : ");
        int choix = lireEntier();

        StatutCandidature nouveauStatut;
        switch (choix) {
            case 1:
                nouveauStatut = StatutCandidature.ACCEPTEE;
                break;
            case 2:
                nouveauStatut = StatutCandidature.REFUSEE;
                break;
            default:
                System.out.println("Choix invalide.");
                return;
        }

        boolean succes = candidatureService.changerStatut(idCandidature, nouveauStatut);
        if (succes) {
            System.out.println("Statut mis a jour avec succes.");
        } else {
            System.out.println("Candidature introuvable.");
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