package service;

import entity.Entreprise;

import java.util.ArrayList;
import java.util.List;

public class EntrepriseService {

    private List<Entreprise> entreprises;
    private int prochainId;

    public EntrepriseService() {
        this.entreprises = new ArrayList<>();
        this.prochainId = 1;
    }

    public Entreprise inscrire(String nom, String email, String motDePasse, String secteur, String description) {
        if (rechercherParEmail(email) != null) {
            return null;
        }
        Entreprise entreprise = new Entreprise(prochainId, nom, email, motDePasse, secteur, description);
        prochainId++;
        entreprises.add(entreprise);
        return entreprise;
    }

    public Entreprise connecter(String email, String motDePasse) {
        Entreprise entreprise = rechercherParEmail(email);
        if (entreprise != null && entreprise.verifierMotDePasse(motDePasse)) {
            return entreprise;
        }
        return null;
    }

    public Entreprise rechercherParEmail(String email) {
        for (Entreprise e : entreprises) {
            if (e.getEmail().equalsIgnoreCase(email)) {
                return e;
            }
        }
        return null;
    }

    public List<Entreprise> listerToutes() {
        return entreprises;
    }
}