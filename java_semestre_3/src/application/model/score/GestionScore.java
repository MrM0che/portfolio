package application.model.score;


import application.utils.Tuple;
import javafx.util.Pair;

import java.io.Serializable;
import java.time.Duration;

public class GestionScore implements Serializable {


    private Duration bestChrono;
    private Integer scoreOfBestChrono;
    private String userOfBestChrono;

    private Integer bestScore = 0;
    private Duration chronoOfBestScore;
    private String userOfBestScore;

    public GestionScore() {

        this.bestScore  = null;
        this.bestChrono = null;

        this.scoreOfBestChrono = bestScore;
        this.chronoOfBestScore = bestChrono;

        this.userOfBestScore    = null;
        this.userOfBestChrono   = null;
    }

    public GestionScore(int nbErreurs, Duration temps,String userName) {
        if(nbErreurs < 0) {
            throw new IllegalArgumentException("Nombre d'erreur négatif");
        }
        this.bestScore = nbErreurs;
        this.bestChrono = temps;

        this.scoreOfBestChrono = bestScore;
        this.chronoOfBestScore = bestChrono;

        this.userOfBestScore = userName;
        this.userOfBestChrono = userName;
    }


    public boolean isScoreUnique(){
        return scoreOfBestChrono.equals(bestScore) && chronoOfBestScore.equals(bestChrono) ;
    }

    public Tuple<Integer,Duration,String> getBestScoreTuple() {

        String user = userOfBestScore.isEmpty()?userOfBestChrono:userOfBestScore;
        return new Tuple<>(bestScore, chronoOfBestScore,user);
    }

    public Tuple<Integer,Duration,String> getBestChronoTuple() {
        String user = userOfBestScore.isEmpty()?userOfBestScore:userOfBestChrono;
        return new Tuple<>(scoreOfBestChrono,bestChrono,user);
    }


    /**
     * Traite le score d'une partie et met à jour le meilleur score si nécessaire
     * @param score nombre d'erreur
     * @param chrono durée de la partie
     * @return
     */
    public boolean newScore(int score, Duration chrono,String userName) {

        if(score <= bestScore && chrono.compareTo(bestChrono) <=0) {
            bestScore = score;
            bestChrono = chrono;

            scoreOfBestChrono = bestScore;
            chronoOfBestScore = bestChrono;

            userOfBestChrono = userName;
            userOfBestScore = userName;
            return true;
        } else if (score < bestScore && chrono.compareTo(bestChrono) >= 0 ) {
            bestScore = score;
            chronoOfBestScore = chrono;
            userOfBestScore = userName;
            return true;
        } else if (chrono.compareTo(bestChrono) < 0 && score >= bestScore  ) {
            bestChrono = chrono;
            chronoOfBestScore = chrono;
            userOfBestChrono = userName;
            return true;
        } else {
            /*meilleur score inchangée*/
            return false;
        }
    }

    /**
     * Retourne une nouvelle instance contenant le meilleur des 2 scores
     * en gardant la logique 1 tuple pour le meilleur score
     * et un tuple pour le meilleur temps
     * En cas d'égalité parfaite sur les stats l'instance A est choisie
     * @param gestionScoreA premier ensemble de scores
     * @param gestionScoreB second ensemble de scores
     * @return
     */
    public static GestionScore fuseScores(GestionScore gestionScoreA, GestionScore gestionScoreB) {
        if (gestionScoreA.equals(gestionScoreB)) {
            return gestionScoreA;
        }

        /*Superiorité sur les 2 scores*/
        if (gestionScoreA.bestScore > gestionScoreB.bestScore
                && gestionScoreA.bestChrono.compareTo(gestionScoreB.bestChrono) >0 ) {
            /*A>B*/
            return gestionScoreB;
        } else if (gestionScoreB.bestScore > gestionScoreA.bestScore
                && gestionScoreB.bestChrono.compareTo(gestionScoreA.bestChrono) > 0) {
            /*A<B*/
            return gestionScoreA;
        } else {
            GestionScore returnObject = new GestionScore();

            /*Création des scores séparées*/
            Tuple<Integer,Duration,String> tupleScore    = getBestStatFromScore(gestionScoreA,gestionScoreB);
            Tuple<Integer,Duration,String> tupleTime     = getBestStatFromTime(gestionScoreA,gestionScoreB);

            /*ajout du meilleur score avec son chrono + user*/
            returnObject.setScoreStats(tupleScore);
            /*ajout du meilleur chrono avec son score + user*/
            returnObject.setTimeStats(tupleTime);

            return returnObject;
        }

    }

    private void setTimeStats(Tuple<Integer,Duration,String> tuple){
        this.bestChrono = tuple.getSecondObject();
        this.scoreOfBestChrono = tuple.getFirstObject();
        this.userOfBestChrono = tuple.getThirdObject();
    }

    private void setScoreStats(Tuple<Integer,Duration,String> tuple){
        this.bestScore = tuple.getFirstObject();
        this.chronoOfBestScore = tuple.getSecondObject();
        this.userOfBestScore = tuple.getThirdObject();
    }


    private static Tuple<Integer,Duration,String> getBestStatFromTime(GestionScore gestionScoreA, GestionScore gestionScoreB){
        Duration bestTempsNew;
        int bestNbErreurOfTimeNew;
        String userBestTimeNew;

        /*Determiner le record de temps*/
        if(gestionScoreA.bestChrono.compareTo(gestionScoreB.bestChrono) == 0) {
            /*meme temps -> discrimination par score*/
            if(gestionScoreA.scoreOfBestChrono >= gestionScoreB.scoreOfBestChrono) {
                bestTempsNew = gestionScoreB.bestChrono;
                bestNbErreurOfTimeNew = gestionScoreB.scoreOfBestChrono;
                userBestTimeNew = gestionScoreB.userOfBestChrono;
            } else {
                bestTempsNew = gestionScoreA.bestChrono;
                bestNbErreurOfTimeNew = gestionScoreA.scoreOfBestChrono;
                userBestTimeNew = gestionScoreA.userOfBestChrono;
            }
        } else if(gestionScoreA.bestChrono.compareTo(gestionScoreB.bestChrono) > 0) {
            /*temps A > temps B*/
            bestTempsNew = gestionScoreB.bestChrono;
            bestNbErreurOfTimeNew = gestionScoreB.scoreOfBestChrono;
            userBestTimeNew = gestionScoreB.userOfBestChrono;
        } else {
            /*temps A < temps B*/
            bestTempsNew = gestionScoreA.bestChrono;
            bestNbErreurOfTimeNew = gestionScoreA.scoreOfBestChrono;
            userBestTimeNew = gestionScoreA.userOfBestChrono;
        }
        return new Tuple<>(bestNbErreurOfTimeNew, bestTempsNew, userBestTimeNew);
    }

    private static Tuple<Integer,Duration,String> getBestStatFromScore(GestionScore gestionScoreA, GestionScore gestionScoreB){
        int bestNbErreurNew;
        Duration bestTempsOfErreurNew;
        String userBestErreurNew;

        /*Determiner le record d'erreur*/
        if(gestionScoreA.bestScore.equals(gestionScoreB.bestScore)) {
            /*meme score -> discrimination par temps*/
            if(gestionScoreA.chronoOfBestScore.compareTo(gestionScoreB.chronoOfBestScore) >= 0){
                bestNbErreurNew = gestionScoreB.bestScore;
                bestTempsOfErreurNew = gestionScoreB.chronoOfBestScore;
                userBestErreurNew = gestionScoreB.userOfBestScore;
            } else {
                bestNbErreurNew = gestionScoreA.bestScore;
                bestTempsOfErreurNew = gestionScoreA.chronoOfBestScore;
                userBestErreurNew = gestionScoreA.userOfBestScore;
            }
        } else if(gestionScoreA.bestScore > gestionScoreB.bestScore) {
            /*score A > score B*/
            bestNbErreurNew = gestionScoreB.bestScore;
            bestTempsOfErreurNew = gestionScoreB.chronoOfBestScore;
            userBestErreurNew = gestionScoreB.userOfBestScore;
        } else {
            /*score A < score B*/
            bestNbErreurNew = gestionScoreA.bestScore;
            bestTempsOfErreurNew = gestionScoreA.chronoOfBestScore;
            userBestErreurNew = gestionScoreA.userOfBestScore;
        }
        return new Tuple<>(bestNbErreurNew, bestTempsOfErreurNew, userBestErreurNew);
    }

    @Override
    public boolean equals(Object obj) {
        if (obj == null) {
            return false;
        }
        if (getClass() == obj.getClass()) {
            GestionScore obj2 = (GestionScore) obj;
            /*SI attributs identiques*/
            if(this.bestChrono.equals(obj2.bestChrono)
                && this.scoreOfBestChrono.equals(obj2.scoreOfBestChrono)
                && this.userOfBestChrono.equals(obj2.userOfBestChrono)

                && this.bestScore.equals(obj2.bestScore)
                && this.chronoOfBestScore.equals(obj2.chronoOfBestScore)
                && this.userOfBestScore.equals(obj2.userOfBestScore)) {

                return true;
            }
        }
        return false;
    }

}
