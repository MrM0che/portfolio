package application.model.jeu;

import application.model.jeuUtils.InstanciateurScenario;
import application.model.jeuUtils.Scenario;
import application.model.pictogramme.Pictogramme;

import java.util.*;

public class ScenarioFixe extends Jeu {

    private Scenario scenario;
    private ArrayList<Pictogramme> listeValide;
    private HashMap<String,String> listeUtilisateur;
    ArrayList<String> listeErreur;

    @Override
    public void comparer() {
        String key = "";
        listeErreur =  new ArrayList<>();
        for (int i = 0; i < listeValide.size(); i++) {
            switch (i) {
                case 0:
                    key = "un";
                    break;
                case 1:
                    key = "deux";
                    break;
                case 2:
                    key = "trois";
                    break;
                case 3:
                    key = "quatre";
                    break;
                case 4:
                    key = "cinq";
                    break;
                default:
                    key = "";
            }
            if (!listeValide.get(i).getNom().equals(listeUtilisateur.get(key))) {
                nbErreurs++;
                listeErreur.add(key);
            }
        }
    }


    public ScenarioFixe() {
        nbErreurs = 0;
        scenario = InstanciateurScenario.getInstance().getScenarioSelected();
        listeValide = scenario.getOrdreAttendue();
        listeUtilisateur = new HashMap<>();
        listeErreur = new ArrayList<>();
    }

    public void ajouterPicto(String p, String key) {
        Set<String> oldKeys = listeUtilisateur.keySet();
        Set<String> newKeys = new HashSet<>(oldKeys);
        for (String oldKey : newKeys) {
            if (listeUtilisateur.containsValue(p)) {
                if (listeUtilisateur.get(oldKey).equals(p)) {
                    listeUtilisateur.remove(oldKey);
                }
            }
        }
        listeUtilisateur.put(key,p);
    }

    public String getScenario() {
        return scenario.getScenario();
    }

    public HashMap<String,String> getListeUtilisateur() {
        return listeUtilisateur;
    }

    /**retourne les pictogrames du scenario dans un ordre aléatoire*/
    public ArrayList<Pictogramme> getListe() {
        ArrayList<Pictogramme> listeMelange = (ArrayList<Pictogramme>) listeValide.clone();
        Collections.shuffle(listeMelange);
        return listeMelange;
    }

    /**retourne les pictogrames du scenario dans l'ordre de bonne réponse*/
    public ArrayList<Pictogramme> getListeValide() {
        return (ArrayList<Pictogramme>) listeValide.clone();
    }

    public ArrayList<String> getListeErreur() {
        return listeErreur;
    }

    @Override
    public void saveScore() {
        getScoreManager().newScore(scenario.getCle(),nbErreurs,chrono.getDureeEcoulee(),playerName);
    }
}
