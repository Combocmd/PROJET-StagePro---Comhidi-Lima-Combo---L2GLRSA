package service;

import entity.Entreprise;
import entity.OffreStage;

import java.util.ArrayList;
import java.util.List;

public class OffreService {

    private List<OffreStage> offres;
    private int prochainId;

    public OffreService() {
        this.offres = new ArrayList<>();
        this.prochainId = 1;
    }

    public OffreStage publier(String titre, String description, Entreprise entreprise, List<String> competencesRequises) {
        OffreStage offre = new OffreStage(prochainId, titre, description, entreprise);
        prochainId++;
        for (String competence : competencesRequises) {
            offre.ajouterCompetenceRequise(competence);
        }
        offres.add(offre);
        entreprise.ajouterOffre(offre);
        return offre;
    }

    public List<OffreStage> listerToutes() {
        return offres;
    }

    public List<OffreStage> listerActives() {
        List<OffreStage> resultat = new ArrayList<>();
        for (OffreStage o : offres) {
            if (o.isActive()) {
                resultat.add(o);
            }
        }
        return resultat;
    }

    public List<OffreStage> filtrerParCompetence(String competence) {
        List<OffreStage> resultat = new ArrayList<>();
        for (OffreStage o : offres) {
            if (o.isActive() && o.correspondCompetence(competence)) {
                resultat.add(o);
            }
        }
        return resultat;
    }

    public List<OffreStage> filtrerParTitre(String motCle) {
        List<OffreStage> resultat = new ArrayList<>();
        for (OffreStage o : offres) {
            if (o.isActive() && o.getTitre().toLowerCase().contains(motCle.toLowerCase())) {
                resultat.add(o);
            }
        }
        return resultat;
    }

    public OffreStage rechercherParId(int id) {
        for (OffreStage o : offres) {
            if (o.getId() == id) {
                return o;
            }
        }
        return null;
    }
}