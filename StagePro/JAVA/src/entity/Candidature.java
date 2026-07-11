package entity;

import java.time.LocalDate;

public class Candidature {

    private int id;
    private Etudiant etudiant;
    private OffreStage offre;
    private StatutCandidature statut;
    private LocalDate dateCandidature;

    public Candidature(int id, Etudiant etudiant, OffreStage offre) {
        this.id = id;
        this.etudiant = etudiant;
        this.offre = offre;
        this.statut = StatutCandidature.EN_ATTENTE;
        this.dateCandidature = LocalDate.now();
    }

    public int getId() {
        return id;
    }

    public Etudiant getEtudiant() {
        return etudiant;
    }

    public OffreStage getOffre() {
        return offre;
    }

    public StatutCandidature getStatut() {
        return statut;
    }

    public void setStatut(StatutCandidature statut) {
        this.statut = statut;
    }

    public LocalDate getDateCandidature() {
        return dateCandidature;
    }

    @Override
    public String toString() {
        return "Candidature #" + id
                + " | Etudiant: " + etudiant.getPrenom() + " " + etudiant.getNom()
                + " | Offre: " + offre.getTitre()
                + " | Statut: " + statut
                + " | Date: " + dateCandidature;
    }
}