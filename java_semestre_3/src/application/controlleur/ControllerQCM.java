package application.controlleur;

import application.model.jeu.QCM;
import application.model.jeuUtils.Question;
import application.model.pictogramme.Pictogramme;
import javafx.animation.KeyFrame;
import javafx.animation.Timeline;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.image.ImageView;
import javafx.scene.layout.TilePane;
import javafx.scene.text.TextAlignment;
import javafx.util.Duration;
import javafx.util.Pair;

import java.io.IOException;
import java.util.ArrayList;

import static application.model.jeu.QCM.NOMBRE_QUESTION;

public class ControllerQCM extends AbstractControllerJeu {


    private String pictogrammeSelected;

    @FXML
    private Label chronometre;

    @FXML
    private Label nbQuestion;

    @FXML
    private Button question;

    @FXML
    private ScrollPane reponses;

    @FXML
    private TilePane tilepane;

    // Bouton Retour
    @FXML
    private void handleRetour(ActionEvent event) {
        if (askConfirmation("Voulez vous quittez ?", "êtes vous sûres de vouloir quitter le mode de jeu :\nAucune sauvegarde n'aura lieu.")) {
            openPageInMainWindow("QCMChoix.fxml", "Choix du QCM");
        }
    }

    // Bouton Regle
    @FXML
    private void handleRegle(ActionEvent event) throws IOException {
        isPrepared();
        gameModel.getChronometre().pause();
        openPageInNewWindow("Regle.fxml","Règles");
    }

    // Bouton Valider
    @FXML
    private void handleValider() {
        if (((QCM) gameModel).getNbQuestion() < 10 && pictogrammeSelected != null) {
            ((QCM) gameModel).answerQuestion(pictogrammeSelected);
            pictogrammeSelected = null;
            if  (((QCM) gameModel).getNbQuestion() >= 10) {
                finirPartie();
            } else {
                newQuestion();
            }
        } else if (((QCM) gameModel).getNbQuestion() >= 10) {
            finirPartie();
        }
    }
    @Override
    public void afficherVueFinPartie() {
        int err = gameModel.getNbErreurs();

        ControllerBigNotif winScreen = openBigNotif("Fin de partie");

        winScreen.setLabelOnPage("Resultats");

        ArrayList<Pair<Integer,Pair<String,String>>> listErr = ((QCM) gameModel).getErreurUtilisateur();
        winScreen.addToTextZone("Temps : " + chronometre.getText() + "\n"
                        + (NOMBRE_QUESTION - err) + " bonne(s) réponse(s) sur " + NOMBRE_QUESTION + " !\n"
                ,"center");

        for (int i  = 0; i < listErr.size(); i++) {
            winScreen.addToTextZone(String.format("%s: La réponse attendu : %s , Vous avez répondu : %s"
                            ,"Question " + (listErr.get(i).getKey() + 1),
                    gestionnaire.getPictogrammeParNom(listErr.get(i).getValue().getKey()).getNomNoCamelCase(),
                    gestionnaire.getPictogrammeParNom(listErr.get(i).getValue().getValue()).getNomNoCamelCase()),
                    "center");
        }
        winScreen.setButtonProperties("QCMChoix.fxml","Choix du QCM","Retour vers le choix du QCM");
    }

    @FXML
    private void pictoSelect(ActionEvent event) {
        Button boutonPicto = (Button) event.getSource();
        pictogrammeSelected = boutonPicto.getId();
        updateButtonSelection(tilepane, boutonPicto);
    }

    private void newQuestion() {
        nbQuestion.setText("Question n°" + (((QCM) gameModel).getNbQuestion() + 1));
        // remertre la couleur des boutons à leur style CSS
        updateButtonSelection(tilepane, null);
        switch (QCM.getType()) {
            case "Pictogrammes" :
                newQuestionPictogrammes();
                break;
            case "Descriptions" :
                newQuestionDescriptions();
                break;
            case "Mixtes" :
                newQuestionMixte();
                break;
            default :
                newQuestionMixte();
        }
    }

    private void newQuestionPictogrammes() {
        TilePane tilePane = (TilePane) reponses.getContent();

        Question test1 = ((QCM) gameModel).askQuestion();

        Pictogramme test2 = test1.getReponse();
        ArrayList<Pictogramme> test3 = test1.getPropositions();
        tilePane.getChildren().clear();
        Button propo;

        // choix mode pictogramme
        question.setGraphic(null);
        question.setText(test2.getDescription());

        for (int i = 0; i < test3.size(); i++) {
            propo = test3.get(i).getBouton();
            propo.setOnAction(this::pictoSelect);
            tilePane.getChildren().add(propo);
            propo.setPrefWidth(400);
            propo.setPrefHeight(200);

            if (propo.getGraphic() instanceof ImageView imageView) {
                imageView.setFitWidth(120);   // largeur
                imageView.setFitHeight(120);  // hauteur
                imageView.setPreserveRatio(true);
            }
        }
    }

    private void newQuestionDescriptions() {
        TilePane tilePane = (TilePane) reponses.getContent();

        Question test1 = ((QCM) gameModel).askQuestion();

        Pictogramme test2 = test1.getReponse();
        ArrayList<Pictogramme> test3 = test1.getPropositions();
        tilePane.getChildren().clear();
        Button propo;

        // choix mode texte
        question.setText(null);
        question.setGraphic(new ImageView(test2.getImage()));

        for (int i = 0; i < test3.size(); i++) {
            propo = new Button(test3.get(i).getDescription());
            propo.setPrefWidth(400);
            //propo.setPrefHeight(200);
            propo.setOnAction(this::pictoSelect);
            propo.setId(test3.get(i).getNom());
            tilePane.getChildren().add(propo);
            propo.setWrapText(true);
        }
    }

    private void newQuestionMixte() {
        TilePane tilePane = (TilePane) reponses.getContent();

        Question test1 = ((QCM) gameModel).askQuestion();

        Pictogramme test2 = test1.getReponse();
        ArrayList<Pictogramme> test3 = test1.getPropositions();
        tilePane.getChildren().clear();
        Button propo;

        if (Math.random() < 0.5) {
            // choix mode pictogramme
            question.setGraphic(null);
            question.setText(test2.getDescription());

            for (int i = 0; i < test3.size(); i++) {
                propo = test3.get(i).getBouton();
                propo.setOnAction(this::pictoSelect);
                tilePane.getChildren().add(propo);
                //propo.setStyle("-fx-background-color: red");
                propo.setPrefWidth(400);
                propo.setPrefHeight(200);

                if (propo.getGraphic() instanceof ImageView imageView) {
                    imageView.setFitWidth(120);   // largeur
                    imageView.setFitHeight(120);  // hauteur
                    imageView.setPreserveRatio(true);
                }
            }
        } else {
            // choix mode texte
            question.setText(null);
            question.setGraphic(new ImageView(test2.getImage()));

            for (int i = 0; i < test3.size(); i++) {
                propo = new Button(test3.get(i).getDescription());
                propo.setPrefWidth(400);
                //propo.setPrefHeight(200);
                propo.setOnAction(this::pictoSelect);
                propo.setId(test3.get(i).getNom());
                tilePane.getChildren().add(propo);
                propo.setWrapText(true);
            }
        }
    }

    @FXML
    public void initialize() {
        gameModel = new QCM();

        gameModel.setNom("QCM");
        gameModel.setDescription("Mode de jeu QCM Vous permet d'associer les définitions à leurs pictogrammes.");
        gameModel.setObjectif("Associer les pictogrammes à leur définition et inversement.");

        gameModel.getChronometre().demarrer();

        Timeline timeline = new Timeline(
                new KeyFrame(Duration.millis(100), e -> chronometre.setText(gameModel.getChronometre().getDureeFormat()))
        );
        timeline.setCycleCount(Timeline.INDEFINITE);
        timeline.play();

        gestionnaire.desactiverTooltip();
        newQuestion();
    }

    @FXML
    void handleOpenSettings(ActionEvent event) {
        gameModel.getChronometre().pause();
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }
}
