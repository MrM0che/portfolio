package application.controlleur;

import application.model.jeu.ScenarioAleatoire;
import application.model.pictogramme.Pictogramme;
import javafx.animation.KeyFrame;
import javafx.animation.Timeline;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.image.ImageView;
import javafx.scene.layout.TilePane;
import javafx.scene.text.Text;
import javafx.scene.text.TextFlow;
import javafx.util.Duration;

import java.util.*;

public class ControllerScenarioAleatoire extends AbstractControllerJeu {

    @FXML
    private TextFlow TextFlowCurrent;

    @FXML
    private TextFlow TextFlowHistory;

    @FXML
    private TilePane buttonPane;

    @FXML
    private Text progressTracker;

    @FXML
    private Text secondChanceIndicator;

    @FXML
    private Label chronometre;

    ScenarioAleatoire scenarioAleatoire;

    List<Pictogramme> pictogrammesProposes;
    Pictogramme userAwnser;

    List<Button> buttonList;

    boolean isInEchec = false;

    private static final String SECOND_CHANCE_REMAINING="1 erreur restante";
    private static final String SECOND_CHANCE_LOST="Aucune erreur restante";

    private static final String FAILURE_TITLE = "Echec";
    private static final String FAILURE_TEXT= "Améliorez vos conaissences avant de revenir";

    private static final String SUCCES_TITLE = "Féliciation";
    private static final String SUCCES_TEXT= "Vous avez réussi à sauver la victime";

    private boolean goodAwnser;

    @Override
    public void initialize() {

        gameModel =  new ScenarioAleatoire();
        scenarioAleatoire = (ScenarioAleatoire) gameModel;
        TextFlowHistory.getChildren().clear();
        TextFlowCurrent.getChildren().clear();


        secondChanceIndicator.setText(SECOND_CHANCE_REMAINING);

        initText();

        refrechView();

        userAwnser=null;

        initChrono();
    }

    private void initText() {
        Text historyText = new Text("\n" + scenarioAleatoire.getIntroduction());
        historyText.setStyle(settings.getFontCSSSettings()
                            + settings.getFontCSSColor() + "-fx-text-alignment: left;");
        TextFlowCurrent.getChildren().add(historyText);

        moveDescriptionToHistory();
    }


    @FXML
    void handleRegle(ActionEvent event) {
        isPrepared();
        gameModel.getChronometre().pause();
        openPageInNewWindow("Regle.fxml","Règles");
    }

    @FXML
    void handleRetour(ActionEvent event) {
        isPrepared();
        if (askConfirmation("Voulez vous quittez ?", "êtes vous sûres de vouloir quitter le mode de jeu :\nAucune sauvegarde n'aura lieu.")) {
            openPageInMainWindow("ModeDeJeu.fxml", "Mode de jeu");
        }
    }

    @FXML
    void handleOpenSettings(ActionEvent event) {
        gameModel.getChronometre().pause();
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }

    @FXML
    void validerChoix(ActionEvent event) {

        /* reponse à la question*/
        goodAwnser = scenarioAleatoire.anwserQuestion(userAwnser);

        /* SI seconde erreur */
        isInEchec =scenarioAleatoire.isFailed();
        if (userAwnser != null && isInEchec) {
            afficherVueFinPartie();
            //System.out.println("Echec partie : "+scenarioAleatoire.getNbErreurs());
        } else if(userAwnser != null){
            if(scenarioAleatoire.isFinished()){
                /*isInEchec = false;*/
                afficherVueFinPartie();
                //System.out.println("Succes partie");
            } else {
                if(!scenarioAleatoire.hasSecondChance()){
                    secondChanceIndicator.setText(SECOND_CHANCE_LOST);
                }
                refrechForNextStep();
            }
        } /*else nothing*/
    }

    private void refrechForNextStep(){
        refrechView();
        moveDescriptionToHistory();
    }

    private void moveDescriptionToHistory(){
        Text oldText = (Text) TextFlowCurrent.getChildren().getFirst();
        if(oldText != null){
            String oldQuestion = oldText.getText();
            oldQuestion = "\n" + oldQuestion + "\n";
            Text newTextHistory = new Text(oldQuestion);
            newTextHistory.setStyle(settings.getFontCSSSettings() + settings.getFontCSSColor() + "-fx-text-alignment: left;");
            TextFlowHistory.getChildren().add(newTextHistory);

            if (userAwnser != null) {
                ImageView img = new ImageView(scenarioAleatoire.getFormerImage());
                img.setFitWidth(48);
                img.setFitHeight(48);

                TextFlowHistory.getChildren().add(img);
                Text newText;
                if (goodAwnser) {
                    newText = new Text(" - OK\n");
                } else {
                    newText = new Text(" - ERREUR\n");
                }
                newText.setStyle(settings.getFontCSSSettings() + settings.getFontCSSColor()
                                            + "-fx-text-alignment: left;");
                TextFlowHistory.getChildren().add(newText);
            }

            TextFlowCurrent.getChildren().clear();
            Text newTextCurrent = new Text(scenarioAleatoire.getQuestionEcrite());
            newTextCurrent.setStyle(settings.getFontCSSSettings()+settings.getFontCSSColor());
            TextFlowCurrent.getChildren().add(newTextCurrent);
        }


    }

    private void refrechView(){
        refrechPictogrammes();
        refrechButtons();
        refrechProgressTracker();
    }

    private void refrechProgressTracker(){
        int currentStep = scenarioAleatoire.getIndexOfCurrentStep()+1;//décalage liée à l'index 0
        int numberOfStep = scenarioAleatoire.getLengthOfScenario();
        progressTracker.setText("Question "+currentStep+"/"+numberOfStep);
    }

    private void refrechPictogrammes(){
        this.pictogrammesProposes = scenarioAleatoire.getQuestion().getPropositions();
    }

    private void refrechButtons() {
        buttonPane.getChildren().clear();

        List<Button> buttons = new ArrayList<>(5);
        /*creation du bouton avec ces attributs et ajout dans la liste*/
        for (Pictogramme picto : pictogrammesProposes) {
            Button newButton =  new Button();
            giveButtonProperties(newButton, picto);

            buttons.add(newButton);
        }
        Collections.shuffle(buttons);
        buttonList = buttons;
        buttonPane.getChildren().addAll(buttonList);


    }

    private void giveButtonProperties(Button newButton,Pictogramme picto) {
        ImageView imageView = new ImageView(picto.getImage());
        imageView.setFitWidth(64);
        imageView.setFitHeight(64);

        newButton.setGraphic(imageView);
        newButton.setText("");

        newButton.setContentDisplay(ContentDisplay.CENTER); // centrer l'image

        newButton.setId(picto.getNom()); //donne le nom du picto en ID pour la sélection du picto réponse de l'user
        newButton.setOnAction(this::selectButton);
    }

    private void selectButton(ActionEvent event) {
        Button buttonSelected = (Button) event.getSource();

        for(Pictogramme p : pictogrammesProposes){
            if(p.getNom().equals(buttonSelected.getId())){
                userAwnser = p;
            }
        }
        // grisage des boutons
        updateButtonSelection(buttonPane, buttonSelected);

    }

    private void initChrono(){
        Timeline timeline = new Timeline(
                new KeyFrame(Duration.millis(100), e -> chronometre.setText(gameModel.getChronometre().getDureeFormat()))
        );
        timeline.setCycleCount(Timeline.INDEFINITE);
        timeline.play();
        gameModel.getChronometre().demarrer();
    }


    @Override
    public void afficherVueFinPartie() {
        gameModel.getChronometre().pause();
        ControllerBigNotif control = openBigNotif("Fin de la Partie");

        control.setLabelOnPage(isInEchec ? FAILURE_TITLE : SUCCES_TITLE);

        control.addToTextZone(isInEchec ? FAILURE_TEXT : SUCCES_TEXT ,"center");
        control.addToTextZone("\n\n","center");

        control.addToTextZone("Temps : "+chronometre.getText()+"\n","center");
        control.addToTextZone("Nombre d'erreur : "+scenarioAleatoire.getNbErreurs()+"\n","center");
        if(!isInEchec){
            control.setButtonProperties("ModeDeJeu.fxml","Choix du mode de jeu"
                    ,"Retour au choix du mode de jeu");
        }
    }
}