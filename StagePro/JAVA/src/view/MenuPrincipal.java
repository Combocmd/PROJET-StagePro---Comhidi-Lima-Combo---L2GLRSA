package view;

import service.AdminService;
import service.CandidatureService;
import service.EntrepriseService;
import service.EtudiantService;
import service.OffreService;

import java.util.Scanner;

public class MenuPrincipal {

    private Scanner sc;
    private MenuEtudiant menuEtudiant;
    private MenuEntreprise menuEntreprise;
    private MenuAdmin menuAdmin;

    public MenuPrincipal() {
        this.sc = new Scanner(System.in);

        EtudiantService etudiantService = new EtudiantService();
        EntrepriseService entrepriseService = new EntrepriseService();
        OffreService offreService = new OffreService();
        CandidatureService candidatureService = new CandidatureService();
        AdminService adminService = new AdminService();

        this.menuEtudiant = new MenuEtudiant(sc, etudiantService, offreService, candidatureService);
        this.menuEntreprise = new MenuEntreprise(sc, entrepriseService, offreService, candidatureService);
        this.menuAdmin = new MenuAdmin(sc, adminService, etudiantService, entrepriseService, offreService,
                candidatureService);
    }

    public void afficher() {
        int choix;
        do {
            System.out.println("\n=====================================");
            System.out.println("        BIENVENUE SUR STAGEPRO");
            System.out.println("=====================================");
            System.out.println("1. Espace Etudiant");
            System.out.println("2. Espace Entreprise");
            System.out.println("3. Espace Admin");
            System.out.println("0. Quitter");
            System.out.print("Votre choix : ");
            choix = lireEntier();

            switch (choix) {
                case 1:
                    menuEtudiant.afficher();
                    break;
                case 2:
                    menuEntreprise.afficher();
                    break;
                case 3:
                    menuAdmin.afficher();
                    break;
                case 0:
                    System.out.println("Merci d'avoir utilise StagePro. A bientot !");
                    break;
                default:
                    System.out.println("Choix invalide, veuillez reessayer.");
            }
        } while (choix != 0);

        sc.close();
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