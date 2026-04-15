package application.model.jeuUtils;

import application.model.pictogramme.GrilleComplete;
import application.model.pictogramme.Pictogramme;

public class EtapeScenarioAleatoire {

    private String questionString;
    private Question question;
    private GrilleComplete grid;
    private int nbProposition;
    private Pictogramme pictogramme;

    /**
     * Constructeur d'une etape pleine du scenario aléatoire
     * @param bonneReponse pictogramme qui devra etre sélectionner par l'user
     * @param nbProposition nombre de fausse proposition envoyé, entre 3 et 5
     * @param generateur generateur de dialogue de la géneration en cours, pour générer une
     *                   question cohérente
     */
    public EtapeScenarioAleatoire(Pictogramme bonneReponse, int nbProposition
                                                        , GenerateurDialogue generateur) {
        grid = new GrilleComplete();
        this.pictogramme = bonneReponse;

        // Génère la description contextuelle
        this.questionString = generateur.getDescription(bonneReponse);

        // Ajoute au contexte pour les prochaines étapes
        generateur.ajouterAuContexte(bonneReponse);

        if (!(3 <= nbProposition && nbProposition <= 5)) {
            nbProposition = 4;
        }
        this.nbProposition = nbProposition;

        this.question = new Question(bonneReponse, grid.getOtherPictogramme(bonneReponse, this.nbProposition));
    }

    /**
     * Constructeur d'une etape pleine du scenario aléatoire
     * @param bonneReponse pictogramme qui devra etre sélectionner par l'user
     * @param nbProposition nombre de fausse proposition envoyé, entre 3 et 5
     * @param generateur generateur de dialogue de la géneration en cours, pour metre à jour le contexte
     * @param questionEcrite la question posé au joueur
     */
    public EtapeScenarioAleatoire(Pictogramme bonneReponse, int nbProposition
            ,GenerateurDialogue generateur, String questionEcrite) {
        grid = new GrilleComplete();
        this.pictogramme = bonneReponse;

        // Génère la description contextuelle
        this.questionString = questionEcrite;

        // Ajoute au contexte pour les prochaines étapes
        generateur.ajouterAuContexte(bonneReponse);

        if (!(3 <= nbProposition && nbProposition <= 5)) {
            nbProposition = 4;
        }
        this.nbProposition = nbProposition;

        this.question = new Question(bonneReponse, grid.getOtherPictogramme(bonneReponse, this.nbProposition));
    }

    /**
     * Construit une étape sans question (Utile pour l'intro et eventuelles transitions)
     * @param dialogueKey
     * @param generateur
     */
    @Deprecated(forRemoval = true)
    public EtapeScenarioAleatoire(Pictogramme dialogueKey,GenerateurDialogue generateur) {
        this.pictogramme=dialogueKey;
        generateur.ajouterAuContexte(dialogueKey);
        this.questionString = generateur.getDescription(dialogueKey);
        this.question=null;
        this.grid=null;
        this.nbProposition = 0;
    }

    public boolean isEtapeVide(){
        return this.question == null;
    }

    public String getQuestionString() {
        return questionString;
    }

    public Question getQuestion() {
        return question;
    }

    public Pictogramme getPictogramme() {
        return pictogramme;
    }
}