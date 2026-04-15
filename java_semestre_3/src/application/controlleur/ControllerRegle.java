package application.controlleur;

import application.model.pictogramme.Pictogramme;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.Tab;
import javafx.scene.control.TabPane;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.layout.HBox;
import javafx.scene.layout.VBox;
import javafx.scene.layout.Priority;
import javafx.scene.control.Label;
import javafx.stage.Stage;

import java.io.IOException;
import java.io.InputStream;
import java.util.ArrayList;
import java.util.Objects;

public class ControllerRegle extends AbstractController {

    @FXML
    private VBox containerPictogrammes;

    @FXML
    private Label nomDuJeu;

    @FXML
    private Label descriptionDuJeu;

    @FXML
    private Label butDuJeu;

    @FXML
    private Tab pictogrammeTab;

    @FXML
    private Tab regleTab;

    @FXML
    private TabPane tabPane;

    private final ArrayList<Pictogramme> listePicto = gestionnaire.getListePictogrammes();

    AbstractControllerJeu controlleurJeu;

    @FXML
    private void handleRegle(ActionEvent event) throws IOException {
        isPrepared();
        manager.closeStage(this.stage);
    }

    @FXML
    public void initialize() {
        for (Pictogramme picto : listePicto) {

            String imagePath = "/assets/pictogrammes/" + picto.getNom() + ".png";
            InputStream is = getClass().getResourceAsStream(imagePath);

            if (is == null) {
                System.out.println("Image non trouvée : " + imagePath);
                continue;
            }

            // Création de l'image
            ImageView imageView = new ImageView(new Image(is));
            imageView.setFitWidth(120);
            imageView.setFitHeight(120);
            imageView.setPreserveRatio(true);
            imageView.setSmooth(true);

            // Contenu texte
            Label titre = new Label(picto.getNomNoCamelCase());
            titre.setStyle("-fx-font-size: 18px; -fx-font-weight: bold;");
            titre.setWrapText(true);
            titre.setMaxWidth(Double.MAX_VALUE);

            Label description = new Label(picto.getDescription());
            description.setStyle("-fx-font-size: 16px;");
            description.setWrapText(true);
            description.setMaxWidth(Double.MAX_VALUE);

            // Organisation verticale du texte
            VBox vboxTexte = new VBox(5, titre, description);
            vboxTexte.setMaxWidth(Double.MAX_VALUE);
            VBox.setVgrow(vboxTexte, Priority.ALWAYS);

            // IMPORTANT : Permet au VBox de texte de prendre tout l'espace horizontal disponible
            HBox.setHgrow(vboxTexte, Priority.ALWAYS);

            // Organisation horizontale
            HBox hbox = new HBox(20, imageView, vboxTexte);
            hbox.setStyle("-fx-alignment: CENTER_LEFT; -fx-padding: 10;");
            hbox.setMaxWidth(Double.MAX_VALUE);
            hbox.setFillHeight(false);

            // Ligne de séparation
            Label separator = new Label();
            separator.setStyle("-fx-background-color: #555; -fx-min-height: 2px; -fx-max-height: 2px;");
            separator.setMaxWidth(Double.MAX_VALUE);

            // Ajout au conteneur principal
            containerPictogrammes.getChildren().addAll(hbox, separator);
        }

        // Assurer que le VBox s'étend horizontalement
        containerPictogrammes.setFillWidth(true);
    }

    @Override
    public void prepare(Stage stage) {
        super.prepare(stage);

        if(manager.getControlerOfMainStage() instanceof AbstractControllerJeu){
            controlleurJeu = (AbstractControllerJeu) manager.getControlerOfMainStage();
            this.stage.setOnHidden(event -> {controlleurJeu.getChronometre().demarrer();});


            nomDuJeu.setText(controlleurJeu.gameModel.getNom());
            descriptionDuJeu.setText(controlleurJeu.gameModel.getDescription());
            butDuJeu.setText(controlleurJeu.gameModel.getObjectif());

            nomDuJeu.setWrapText(true);
            nomDuJeu.setMaxWidth(Double.MAX_VALUE);

            descriptionDuJeu.setWrapText(true);
            descriptionDuJeu.setMaxWidth(Double.MAX_VALUE);

            butDuJeu.setWrapText(true);
            butDuJeu.setMaxWidth(Double.MAX_VALUE);

            if(Objects.equals(controlleurJeu.gameModel.getNom(), "QCM")) {
                pictogrammeTab.setDisable(true);
                tabPane.getSelectionModel().select(regleTab);
            }
        } else {
            regleTab.setDisable(true);
            tabPane.getSelectionModel().select(pictogrammeTab);
        }

    }
}