package application.model.jeu;


import application.Manager;
import application.model.jeuUtils.Question;
import application.model.pictogramme.GestionnairePictogrammes;
import application.model.pictogramme.Pictogramme;
import javafx.util.Pair;

import java.util.ArrayList;

public class QCM extends Jeu {

    public static final String GAME_KEY = "QCMgameMode";

    public static final int NOMBRE_PROPOSITION = 4;
    public static final int NOMBRE_QUESTION = 10;

    private static final ArrayList<Pictogramme> LIST_PICTOGRAMME = GestionnairePictogrammes.getInstance().getListePictogrammes();
    private static String type;
    private int questionsRepondus;
    private Question[] questions;
    private String reponseUtilisateur;
    private ArrayList<Pictogramme> listDesCandidats;
    private ArrayList<Pair<Integer,Pair<String, String>>> erreurUtilisateur;

    public QCM(){
        /*tests validitées*/;
        nbErreurs = 0;;
        questions = new Question[NOMBRE_QUESTION];
        reponseUtilisateur = "";
        erreurUtilisateur = new ArrayList<>();
        listDesCandidats = (ArrayList<Pictogramme>) LIST_PICTOGRAMME.clone();
        for (int index = 0; index < NOMBRE_QUESTION; index++){
            questions[index] = createQuestion();
        }
        questionsRepondus=0;
    }

    @Override
    public void comparer() {
        if (!reponseUtilisateur.equals(questions[questionsRepondus].getReponse().getBouton().getId())) {
            //LOG ERREUR
            nbErreurs++;
            erreurUtilisateur.add(new Pair(questionsRepondus,new Pair(questions[questionsRepondus].getReponse().getBouton().getId(),reponseUtilisateur)));
        }
        questionsRepondus++;
    }



    public Question askQuestion() {
        if(questionsRepondus<10) {
            return questions[questionsRepondus];
        } else {
            return null;
        }
    }

    public void answerQuestion(String answer){
        this.reponseUtilisateur = answer;
        comparer();
    }

    /*Question ajoute la bonne reponse dans la liste des propositions*/

    private Question createQuestion(){
        Pictogramme bonneReponse = listDesCandidats.get((int) (Math.random() * listDesCandidats.size()));
        ArrayList<Pictogramme> propositions = new ArrayList<>();

        listDesCandidats.remove(bonneReponse);
        Pictogramme newProposition;
        for (int index = 0; index < NOMBRE_PROPOSITION-1 ;index++){
            do {
                newProposition = LIST_PICTOGRAMME.get((int) (Math.random() * LIST_PICTOGRAMME.size()));
            } while(propositions.contains(newProposition) || newProposition == bonneReponse);
            propositions.add(newProposition);
        }
        return new Question(bonneReponse,propositions);
    }

    public ArrayList<Pair<Integer,Pair<String,String>>> getErreurUtilisateur() {
        return erreurUtilisateur;
    }

    public int getNbQuestion() {
        return questionsRepondus;
    }


    public static void setType(String newType) {
        type = newType;
    }

    public static String getType() {
        return type;
    }

    @Override
    public void saveScore() {
        System.out.println("QCM->savingScore : playerName->"+playerName);
        getScoreManager().newScore(GAME_KEY,nbErreurs,chrono.getDureeEcoulee(),playerName);
    }
}
