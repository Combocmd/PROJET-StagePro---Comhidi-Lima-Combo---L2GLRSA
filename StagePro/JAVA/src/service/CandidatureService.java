package service;

import entity.Candidature;
import entity.Etudiant;
import entity.OffreStage;
import entity.StatutCandidature;

import java.util.ArrayList;
import java.util.List;

public class CandidatureService {

    private List<Candidature> candidatures;
    private int prochainId;

    public CandidatureService() {
        this.candidatures = new ArrayList<>();
        this.prochainId = 1;
    }

    public Candidature postuler(Etudiant etudiant, OffreStage offre) {
        if (aDejaPostule(etudiant, offre)) {
            return null;
        }
        Candidature candidature = new Candidature(prochainId, etudiant, offre);
        prochainId++;
        candidatures.add(candidature);
        etudiant.ajouterCandidature(candidature);
        offre.ajouterCandidature(candidature);
        return candidature;
    }

    public boolean aDejaPostule(Etudiant etudiant, OffreStage offre) {
        for (Candidature c : candidatures) {
            if (c.getEtudiant().getId() == etudiant.getId() && c.getOffre().getId() == offre.getId()) {
                return true;
            }
        }
        return false;
    }

    public List<Candidature> listerParEtudiant(Etudiant etudiant) {
        return etudiant.getCandidatures();
    }

    public List<Candidature> listerParOffre(OffreStage offre) {
        return offre.getCandidatures();
    }

    public boolean changerStatut(int idCandidature, StatutCandidature nouveauStatut) {
        for (Candidature c : candidatures) {
            if (c.getId() == idCandidature) {
                c.setStatut(nouveauStatut);
                return true;
            }
        }
        return false;
    }

    public List<Candidature> listerToutes() {
        return candidatures;
    }
}