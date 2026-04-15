package application.model.score;

import java.io.Serializable;
import java.time.Duration;
import java.util.HashMap;

/**
 * Singleton gérant les sauvegardes des scores des modes de jeu et scenario fixes
 */
public class GestionScoreGlobal implements Serializable {

    private static GestionScoreGlobal instance = new GestionScoreGlobal();

    private HashMap<String, GestionScore> listeDesScores;

    private GestionScoreGlobal() {
        listeDesScores = new HashMap<>();
    }

    public static GestionScoreGlobal getInstance() {
        return instance;
    }

    /**
     *
     * @param gameModeKey clé liée au mode de jeu/scenario fixe
     * @param nbErreurs
     * @param temps
     * @param userName
     */
    public void newScore(String gameModeKey, int nbErreurs, Duration temps,String userName) {
        if (listeDesScores.containsKey(gameModeKey)) {
            System.out.println("GestionScoreGlobal newScore : get");
            listeDesScores.get(gameModeKey).newScore(nbErreurs, temps, userName);
        } else {
            System.out.println("GestionScoreGlobal newScore : new");
            GestionScore newGestion = new GestionScore(nbErreurs, temps, userName);
            listeDesScores.put(gameModeKey,newGestion);
        }
    }



    public boolean hasScore(String gameModeKey){
        return listeDesScores.containsKey(gameModeKey);
    }

    public GestionScore getScore(String gameModeKey){
        return listeDesScores.get(gameModeKey);
    }

    /**
     * récupère une autre instance de lui meme afin de la fusionné avec l'instance actuel
     * @param instanceImporte instance d'un autre GestionScoreGlobal importer depuis une autre application
     */
    public void fuseGestionScore(GestionScoreGlobal instanceImporte) {
        for (String localKey : this.listeDesScores.keySet()) {
            /*score sur un mode de jeu en conflit*/
            if(instanceImporte.listeDesScores.containsKey(localKey)){
                /*si différence de scores*/
                if(!this.listeDesScores.get(localKey).equals(instanceImporte.listeDesScores.get(localKey))) {
                    /*création des scores fusionées*/
                    GestionScore newScore = GestionScore.fuseScores(this.listeDesScores.get(localKey)
                                                                ,instanceImporte.listeDesScores.get(localKey));
                    this.listeDesScores.put(localKey,newScore);
                }
            }
        }
        for (String importeKey : instanceImporte.listeDesScores.keySet()) {
            if(!this.listeDesScores.containsKey(importeKey)){
                /*ajout des scores non présent dans l'instance local*/
                this.listeDesScores.put(importeKey,instanceImporte.listeDesScores.get(importeKey));
            }
        }
    }
}