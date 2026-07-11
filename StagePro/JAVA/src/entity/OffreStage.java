package entity;

import java.util.ArrayList;
import java.util.List;

public class OffreStage {

    private int id;
    private String titre;
    private String description;
    private List<String> competencesRequises;
    private Entreprise entreprise;
    private boolean active;
    private List<Candidature> candidatures;

    public OffreStage(int id, String titre, String description, Entreprise entreprise) {
        this.id = id;
        this.titre = titre;
        this.description = description;
        this.entreprise = entreprise;
        this.competencesRequises = new ArrayList<>();
        this.candidatures = new ArrayList<>();
        this.active = true;
    }

    public int getId() {
        return id;
    }

    public String getTitre() {
        return titre;
    }

    public void setTitre(String titre) {
        this.titre = titre;
    }

    public String getDescription() {
        return description;
    }

    public void setDescription(String description) {
        this.description = description;
    }

    public List<String> getCompetencesRequises() {
        return competencesRequises;
    }

    public void ajouterCompetenceRequise(String competence) {
        this.competencesRequises.add(competence);
    }

    public Entreprise getEntreprise() {
        return entreprise;
    }

    public boolean isActive() {
        return active;
    }

    public void setActive(boolean active) {
        this.active = active;
    }

    public List<Candidature> getCandidatures() {
        return candidatures;
    }

    public void ajouterCandidature(Candidature candidature) {
        this.candidatures.add(candidature);
    }

    public boolean correspondCompetence(String competence) {
        for (String c : competencesRequises) {
            if (c.equalsIgnoreCase(competence)) {
                return true;
            }
        }
        return false;
    }

    @Override
    public String toString() {
        return "Offre #" + id + " - " + titre
                + " | Entreprise: " + entreprise.getNom()
                + " | Competences requises: " + competencesRequises
                + " | Statut: " + (active ? "Active" : "Fermee");
    }
}