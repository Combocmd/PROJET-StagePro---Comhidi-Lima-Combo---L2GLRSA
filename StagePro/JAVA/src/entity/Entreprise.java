package entity;

import java.util.ArrayList;
import java.util.List;

public class Entreprise extends Utilisateur {

    private String secteur;
    private String description;
    private List<OffreStage> offres;

    public Entreprise(int id, String nom, String email, String motDePasse, String secteur, String description) {
        super(id, nom, email, motDePasse);
        this.secteur = secteur;
        this.description = description;
        this.offres = new ArrayList<>();
    }

    public String getSecteur() {
        return secteur;
    }

    public void setSecteur(String secteur) {
        this.secteur = secteur;
    }

    public String getDescription() {
        return description;
    }

    public void setDescription(String description) {
        this.description = description;
    }

    public List<OffreStage> getOffres() {
        return offres;
    }

    public void ajouterOffre(OffreStage offre) {
        this.offres.add(offre);
    }

    @Override
    public String toString() {
        return "Entreprise #" + getId() + " - " + getNom()
                + " | Secteur: " + secteur
                + " | Email: " + getEmail();
    }
}