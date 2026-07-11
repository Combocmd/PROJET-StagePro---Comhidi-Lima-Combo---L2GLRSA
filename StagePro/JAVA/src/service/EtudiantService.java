package service;

import entity.Etudiant;

import java.util.ArrayList;
import java.util.List;

public class EtudiantService {

    private List<Etudiant> etudiants;
    private int prochainId;

    public EtudiantService() {
        this.etudiants = new ArrayList<>();
        this.prochainId = 1;
    }

    public Etudiant inscrire(String nom, String prenom, String email, String motDePasse, String formation) {
        if (rechercherParEmail(email) != null) {
            return null;
        }
        Etudiant etudiant = new Etudiant(prochainId, nom, prenom, email, motDePasse, formation);
        prochainId++;
        etudiants.add(etudiant);
        return etudiant;
    }

    public Etudiant connecter(String email, String motDePasse) {
        Etudiant etudiant = rechercherParEmail(email);
        if (etudiant != null && etudiant.verifierMotDePasse(motDePasse)) {
            return etudiant;
        }
        return null;
    }

    public Etudiant rechercherParEmail(String email) {
        for (Etudiant e : etudiants) {
            if (e.getEmail().equalsIgnoreCase(email)) {
                return e;
            }
        }
        return null;
    }

    public List<Etudiant> listerTous() {
        return etudiants;
    }
}