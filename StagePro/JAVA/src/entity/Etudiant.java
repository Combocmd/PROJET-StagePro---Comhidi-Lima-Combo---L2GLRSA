package entity;

import java.util.ArrayList;
import java.util.List;

public class Etudiant extends Utilisateur {

    private String prenom;
    private String formation;
    private List<String> competences;
    private List<Candidature> candidatures;

    public Etudiant(int id, String nom, String prenom, String email, String motDePasse, String formation) {
        super(id, nom, email, motDePasse);
        this.prenom = prenom;
        this.formation = formation;
        this.competences = new ArrayList<>();
        this.candidatures = new ArrayList<>();
    }

    public String getPrenom() {
        return prenom;
    }

    public void setPrenom(String prenom) {
        this.prenom = prenom;
    }

    public String getFormation() {
        return formation;
    }

    public void setFormation(String formation) {
        this.formation = formation;
    }

    public List<String> getCompetences() {
        return competences;
    }

    public void ajouterCompetence(String competence) {
        this.competences.add(competence);
    }

    public List<Candidature> getCandidatures() {
        return candidatures;
    }

    public void ajouterCandidature(Candidature candidature) {
        this.candidatures.add(candidature);
    }

    public boolean possedeCompetence(String competence) {
        for (String c : competences) {
            if (c.equalsIgnoreCase(competence)) {
                return true;
            }
        }
        return false;
    }

    @Override
    public String toString() {
        return "Etudiant #" + getId() + " - " + prenom + " " + getNom()
                + " | Formation: " + formation
                + " | Competences: " + competences
                + " | Email: " + getEmail();
    }
}