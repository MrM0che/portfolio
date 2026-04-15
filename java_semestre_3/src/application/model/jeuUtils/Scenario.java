package application.model.jeuUtils;

import application.model.pictogramme.GestionnairePictogrammes;
import application.model.pictogramme.Pictogramme;

import java.util.ArrayList;
import java.util.List;

public class Scenario {
    private String nom;
    private String scenario;
    private String cle;
    private ArrayList<Pictogramme> ordreAttendue;
    private GestionnairePictogrammes gestionnaire = GestionnairePictogrammes.getInstance();

    public Scenario(String nom, String scenario, Pictogramme[] ordreAttendue) {
        this.nom = nom;
        this.scenario = scenario;
        this.ordreAttendue = new ArrayList<>();
        this.ordreAttendue.addAll(List.of(ordreAttendue));
        this.cle = "" + scenario.hashCode();
    }

    public Scenario(String nom, String scenario, String cle, Pictogramme[] ordreAttendue) {
        this.nom = nom;
        this.scenario = scenario;
        this.ordreAttendue = new ArrayList<>();
        this.ordreAttendue.addAll(List.of(ordreAttendue));
        this.cle = cle;
    }

    public Scenario(String nom, String scenario, String cle, String[] ordreAttendue) {
        this.nom = nom;
        this.scenario = scenario;
        this.ordreAttendue = new ArrayList<>();
        for (String p : ordreAttendue) {
            this.ordreAttendue.add(gestionnaire.getPictogrammeParNom(p));
        }
        this.cle = cle;
    }

    /**
     *
     * @param scenario texte du scenario
     * @param ordreAttendue liste de pictogrames dans l'ordre correct
     */
    public Scenario(String nom, String scenario, String cle, ArrayList<String> ordreAttendue) {
        this.nom = nom;
        this.scenario = scenario;
        this.ordreAttendue = new ArrayList<>();
        for (String p : ordreAttendue) {
            this.ordreAttendue.add(gestionnaire.getPictogrammeParNom(p));
        }
        this.cle = cle;
    }

    public String getScenario() {
        return scenario;
    }

    public ArrayList<Pictogramme> getOrdreAttendue() {
        return (ArrayList<Pictogramme>) ordreAttendue.clone();
    }

    public String getNom() {
        return nom;
    }

    public String getCle() {
        return cle;
    }
}
