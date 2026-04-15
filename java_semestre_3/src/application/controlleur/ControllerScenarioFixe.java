package application.controlleur;

import application.model.jeu.ScenarioFixe;
import application.model.pictogramme.Pictogramme;
import javafx.animation.KeyFrame;
import javafx.animation.Timeline;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.Button;
import javafx.scene.control.Label;
import javafx.scene.image.ImageView;
import javafx.scene.layout.HBox;
import javafx.scene.layout.TilePane;
import javafx.util.Duration;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;

public class ControllerScenarioFixe extends AbstractControllerJeu {

    @FXML
    private TilePane tilePane;

    @FXML
    private Label texteScenario;

    @FXML
    private HBox hBox;

    @FXML
    private Label chronometre;

    private String pictoSelected;

    @FXML
    private void handleRegle(ActionEvent event) throws IOException {
        isPrepared();
        gameModel.getChronometre().pause();
        openPageInNewWindow("Regle.fxml","Règles");
    }

    @FXML
    private void handleValider(ActionEvent event) {
        ScenarioFixe mod = (ScenarioFixe) gameModel;
        if (mod.getListeUtilisateur().size() == 5) {
            gameModel.comparer();
            ArrayList<String> listeErreur = mod.getListeErreur();
            for (var node : hBox.getChildren()) {
                if (node instanceof Button bouton) {
                    if (listeErreur.contains(bouton.getId())) {
                        bouton.setStyle("-fx-background-color: red;");
                    } else {
                        bouton.setStyle("-fx-background-color: green;");
                    }
                }
            }
            if (listeErreur.isEmpty()) {
                afficherVueFinPartie();
            }
        }
    }

    @FXML
    private void handleRetour(ActionEvent event) {
        if (askConfirmation("Voulez vous quittez ?", "êtes vous sûres de vouloir quitter le mode de jeu :\nAucune sauvegarde n'aura lieu.")) {
            openPageInMainWindow("ScenarioFixeChoix.fxml", "Scénario fixe");
        }
    }

    private void newScenario() {
        texteScenario.setText(((ScenarioFixe) gameModel).getScenario());
        ArrayList<Pictogramme> listPicto = ((ScenarioFixe) gameModel).getListe();
        tilePane.getChildren().clear();
        for (Pictogramme p : listPicto) {
            Button bouton = p.getBouton();
            bouton.setOnAction(this::pictoSelect);
            tilePane.getChildren().add(bouton);
        }
        updatePictogrammes();
    }

    @FXML
    private void pictoSelect(ActionEvent event) {
        pictoSelected = ((Button) event.getSource()).getId();
        updatePictogrammes();
    }

    @FXML
    private void placerPicto(ActionEvent event) {
        if (pictoSelected != null) {
            Button boutonSelect = (Button) event.getSource();
            ((ScenarioFixe) gameModel).ajouterPicto(pictoSelected, boutonSelect.getId());
            pictoSelected = null;

            updatePictogrammes();
            updateScenarioButtons();
        }
    }

    private void updatePictogrammes() {
        ScenarioFixe mod = (ScenarioFixe) gameModel;
        for (var node : tilePane.getChildren()) {
            if (node instanceof Button bouton) {
                String pictoId = bouton.getId();
                if (pictoId.equals(pictoSelected)) {
                    bouton.setStyle("-fx-background-color: grey;");
                } else if (mod.getListeUtilisateur().containsValue(pictoId)) {
                    bouton.setStyle("-fx-background-color: white;");
                } else {
                    bouton.setStyle(""); // style par défaut
                }
            }
        }
    }

    private void updateScenarioButtons() {
        ScenarioFixe mod = (ScenarioFixe) gameModel;
        HashMap<String,String> listeUtilisateur = mod.getListeUtilisateur();
        for (var node : hBox.getChildren()) {
            if (node instanceof Button bouton) {
                if (listeUtilisateur.containsKey(bouton.getId())) {
                    ImageView image = new ImageView(gestionnaire.getPictogrammeParNom(listeUtilisateur.get(bouton.getId())).getImage());
                    image.setFitWidth(64);
                    image.setFitHeight(64);
                    image.setPreserveRatio(true);
                    bouton.setGraphic(image);
                    bouton.setStyle("");
                } else {
                    bouton.setGraphic(null);
                    bouton.setStyle("");
                }
            }
        }
    }

    @FXML
    public void initialize() {
        gameModel = new ScenarioFixe();
        pictoSelected = null;
        gameModel.setNom("Scenario Fixe");
        gameModel.setDescription("Scénario fixe est un mode de jeu dans lequel vous avez tout un scénario donné.");
        gameModel.setObjectif("Réalisez le scénario en plaçant les pictogrammes dans le bon ordre.");

        gameModel.getChronometre().demarrer();

        Timeline timeline = new Timeline(
                new KeyFrame(Duration.millis(100), e -> chronometre.setText(gameModel.getChronometre().getDureeFormat()))
        );
        timeline.setCycleCount(Timeline.INDEFINITE);
        timeline.play();

        gestionnaire.activerTooltip();
        newScenario();
    }

    @FXML
    void handleOpenSettings(ActionEvent event) {
        gameModel.getChronometre().pause();
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }

    @Override
    public void afficherVueFinPartie() {
        int nbErr = gameModel.getNbErreurs();
        gameModel.getChronometre().pause();
        ControllerBigNotif winScreen = openBigNotif("Fin de partie");

        winScreen.setLabelOnPage("Resultats");
        winScreen.setButtonProperties("ScenarioFixeChoix.fxml","Choix du Scénario","Retour vers le choix du scénario");
        winScreen.addToTextZone("temps : " + chronometre.getText() + "\n","center");
        winScreen.addToTextZone("Vous avez fait " + nbErr + " erreurs !","center");
    }
}
