package view;

import entity.Admin;
import entity.Candidature;
import entity.Entreprise;
import entity.Etudiant;
import entity.OffreStage;
import service.AdminService;
import service.CandidatureService;
import service.EntrepriseService;
import service.EtudiantService;
import service.OffreService;

import java.util.List;
import java.util.Scanner;

public class MenuAdmin {

    private Scanner sc;
    private AdminService adminService;
    private EtudiantService etudiantService;
    private EntrepriseService entrepriseService;
    private OffreService offreService;
    private CandidatureService candidatureService;

    public MenuAdmin(Scanner sc, AdminService adminService, EtudiantService etudiantService,
                      EntrepriseService entrepriseService, OffreService offreService,
                      CandidatureService candidatureService) {
        this.sc = sc;
        this.adminService = adminService;
        this.etudiantService = etudiantService;
        this.entrepriseService = entrepriseService;
        this.offreService = offreService;
        this.candidatureService = candidatureService;
    }

    public void afficher() {
        System.out.println("\n--- Connexion Admin ---");
        System.out.print("Email : ");
        String email = sc.nextLine();
        System.out.print("Mot de passe : ");
        String motDePasse = sc.nextLine();

        Admin admin = adminService.connecter(email, motDePasse);
        if (admin == null) {
            System.out.println("Email ou mot de passe incorrect.");
            return;
        }
        System.out.println("Bienvenue " + admin.getNom() + " !");
        menuGestion();
    }

    private void menuGestion() {
        int choix;
        do {
            System.out.println("\n===== ESPACE ADMIN =====");
            System.out.println("1. Lister les etudiants");
            System.out.println("2. Lister les entreprises");
            System.out.println("3. Lister les offres");
            System.out.println("4. Lister toutes les candidatures");
            System.out.println("0. Se deconnecter");
            System.out.print("Votre choix : ");
            choix = lireEntier();

            switch (choix) {
                case 1:
                    listerEtudiants();
                    break;
                case 2:
                    listerEntreprises();
                    break;
                case 3:
                    listerOffres();
                    break;
                case 4:
                    listerCandidatures();
                    break;
                case 0:
                    System.out.println("Deconnexion...");
                    break;
                default:
                    System.out.println("Choix invalide.");
            }
        } while (choix != 0);
    }

    private void listerEtudiants() {
        List<Etudiant> etudiants = etudiantService.listerTous();
        if (etudiants.isEmpty()) {
            System.out.println("Aucun etudiant inscrit.");
            return;
        }
        System.out.println("\n--- Liste des etudiants ---");
        for (Etudiant e : etudiants) {
            System.out.println(e);
        }
    }

    private void listerEntreprises() {
        List<Entreprise> entreprises = entrepriseService.listerToutes();
        if (entreprises.isEmpty()) {
            System.out.println("Aucune entreprise inscrite.");
            return;
        }
        System.out.println("\n--- Liste des entreprises ---");
        for (Entreprise e : entreprises) {
            System.out.println(e);
        }
    }

    private void listerOffres() {
        List<OffreStage> offres = offreService.listerToutes();
        if (offres.isEmpty()) {
            System.out.println("Aucune offre publiee.");
            return;
        }
        System.out.println("\n--- Liste des offres ---");
        for (OffreStage o : offres) {
            System.out.println(o);
        }
    }

    private void listerCandidatures() {
        List<Candidature> candidatures = candidatureService.listerToutes();
        if (candidatures.isEmpty()) {
            System.out.println("Aucune candidature enregistree.");
            return;
        }
        System.out.println("\n--- Liste des candidatures ---");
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