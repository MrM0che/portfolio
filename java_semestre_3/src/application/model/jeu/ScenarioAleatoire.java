package application.model.jeu;

import application.model.jeuUtils.Question;
import application.model.jeuUtils.ScenarioPasAPas;
import application.model.pictogramme.Pictogramme;
import javafx.scene.image.Image;

import java.util.LinkedList;
import java.util.List;

/**
 * Classe modele permetant d'intéragir avec un {@link ScenarioPasAPas}
 */
public class ScenarioAleatoire extends Jeu {


    private ScenarioPasAPas scenario; //scenario de la partie
    private int lengthOfScenario; //nombre d'etape du scenario
    private int indexOfCurrentStep;

    /*Question ecrites de la premiere etape à l'étape courante*/
    private List<String> questionsEcrites;

    private Question currentQuestion;

    private Question formerQuestion;

    private Pictogramme userAnswer;



    public static final String GAME_KEY = "GAMEScenarioAleatoire";

    public ScenarioAleatoire() {
        super();
        this.nbErreurs = 0;
        this.setNom("Scenario Aleatoire");
        this.setDescription("Scenario Aleatoire");
        this.setObjectif("Faire les bons choix afin de sauver votre collegue, " +
                "vous n'avez le droit qu'a une seule erreur");
        initScenario();
    }

    private void initScenario(){
        scenario = new ScenarioPasAPas();

        indexOfCurrentStep = 0;
        lengthOfScenario = scenario.getNbEtape();

        questionsEcrites = new LinkedList<>();

        updateCurrentQuestion();
        updateListOfQuestionEcrites();



    }

    private void updateListOfQuestionEcrites() {
        questionsEcrites.add(scenario.getEtape(indexOfCurrentStep).getQuestionString());
    }

    private void updateCurrentQuestion() {
        currentQuestion = scenario.getEtape(indexOfCurrentStep).getQuestion();
    }

    private void updateQuestion() {
        formerQuestion = currentQuestion;
        updateCurrentQuestion();
    }

    /**
     *
     * @return l'image de la question précedente
     */
    public Image getFormerImage() {
        return formerQuestion.getReponse().getImage();
    }

    /**
     * @return l'introduction du scenario
     */
    public String getIntroduction(){
        return scenario.getIntroduction();
    }

    /**
     * @return l'objet {@link Question} de l'etape courante
     */
    public Question getQuestion(){
        return currentQuestion;
    }

    /**
     * @return la description ecrite correspondant à la question
     */
    public String getQuestionEcrite(){
        return questionsEcrites.get(indexOfCurrentStep);
    }

    /**
     * @return le numéro de l'étape courante (commence à 0)
     */
    public int getIndexOfCurrentStep() {
        return indexOfCurrentStep;
    }

    /**
     * la taille du scenario (commence à 1)
     * @return
     */
    public int getLengthOfScenario() {return lengthOfScenario;}

    /**
     * indique si la partie sera fini à l'etape courante
     * @return true si la partie est fini
     *          false sinon
     */
    public boolean isFinished() {
        return nbErreurs >=2 || indexOfCurrentStep >= lengthOfScenario;
    }

    /**
     * indique si la partie est actuellement en etat d'echec
     * @return true si la partie est échoué
     *          false sinon
     */
    public boolean isFailed() {
        return nbErreurs >= 2;
    }

    /**
     * indique si la partie sera fini à l'etape indiquée
     * @param indexATester etape à la quel il faut tester l'etat de la partie
     * @return true si la partie est fini
     *          false sinon
     */
    public boolean isFinished(int indexATester) {
        return nbErreurs >=2 || indexATester >= lengthOfScenario;
    }

    public boolean hasSecondChance() {
        return nbErreurs == 0;
    }

    private void nextStep(){
        if(!isFinished(indexOfCurrentStep+1)){
            indexOfCurrentStep++;
            updateQuestion();
            updateListOfQuestionEcrites();
        } else {
            indexOfCurrentStep ++;
            /*partie terminé, ne pas update sous peine d'exception*/
        }
    }

    /**
     * compare la réponse proposé à la réponse juste de la question
     * et passe à l'etape suivante sauf si la réponse est null
     * @param answer pictogramme réponse de l'user
     * @return true si la réponse est juste
     *          false sinon
     */
    public boolean anwserQuestion(Pictogramme answer){
        this.userAnswer = answer;
        int erreur = nbErreurs;
        if (answer != null) {
            comparer();
            return nbErreurs == erreur;
        }
        return false;

    }

    @Override
    public void comparer() {
        Pictogramme rightAnwser = scenario.getEtape(indexOfCurrentStep).getQuestion().getReponse();
        if(!this.userAnswer.equals(rightAnwser)){
            nbErreurs++;
        }
        nextStep();
    }

    /**
     * implémentation de la sauvegarde des scores
     */
    @Override
    public void saveScore() {
        if(!isFailed()){
            getScoreManager().newScore(GAME_KEY,nbErreurs,chrono.getDureeEcoulee(),playerName);
        }
    }
}
