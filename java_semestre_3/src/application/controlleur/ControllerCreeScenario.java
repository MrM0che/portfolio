package application.controlleur;

import application.model.pictogramme.GrilleComplete;
import application.model.jeuUtils.InstanciateurScenario;
import application.model.jeuUtils.Scenario;
import application.model.pictogramme.Pictogramme;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.image.ImageView;
import javafx.scene.layout.TilePane;
import javafx.stage.Modality;

import java.io.IOException;
import java.util.ArrayList;
import java.util.Optional;

public class ControllerCreeScenario extends AbstractController {

    public static final int NB_PICTO = 5;
    @FXML
    private Label placeHolderEtape4;

    @FXML
    private ImageView image1;

    @FXML
    private ImageView image2;

    @FXML
    private ImageView image3;

    @FXML
    private ImageView image4;

    @FXML
    private ImageView image5;

    @FXML
    private TilePane tilePane1;

    @FXML
    private TilePane tilePane2;

    @FXML
    private TilePane tilePane3;

    @FXML
    private TextArea scenario;

    private Pictogramme[] listePicto;

    private GrilleComplete grille;

    // Bouton Regle
    @FXML
    private void handleRegle(ActionEvent event) throws IOException {
        isPrepared();
        openPageInNewWindow("Regle.fxml","Règles");
    }

    @FXML
    void handleValider(ActionEvent event) {
        boolean valide = true;
        for (Pictogramme pictogramme : listePicto) {
            valide = valide && pictogramme != null;
        }
        if (valide && !scenario.getText().isEmpty()) {
            InstanciateurScenario.getInstance().addScenario(demanderNom(), scenario.getText(), listePicto);
            openPageInMainWindow("ScenarioFixeChoix.fxml", "Scenario fixe");
        }
    }

    private String demanderNom() {
        String nom = "";
        boolean vrai = false;
        do {
            TextInputDialog boiteSaisie = new TextInputDialog("?");
            if (vrai) {
                boiteSaisie.setHeaderText("nom de scénario invalide : " + nom + "\nchoisissez un autre nom.");
            } else {
                boiteSaisie.setHeaderText("Choix du nom du scénario");
            }
            boiteSaisie.setTitle("choix nom");
            boiteSaisie.setContentText("Entrez le nom de votre scénario : ");
            boiteSaisie.initModality(Modality.APPLICATION_MODAL);

            Optional<String> resultat = boiteSaisie.showAndWait();
            nom = resultat.orElse("aucun");
            if (nom.equals("aucun")) {
                vrai = true;
            } else {
                vrai = false;
                for (Scenario scenar : InstanciateurScenario.getInstance().getScenarios()) {
                    vrai = vrai || scenar.getNom().equals(nom);
                }
            }
        } while (vrai);

        /*
         * Si l'utilisateur a cliqué sur le bouton OK :
         * renvoie le nom du scénario entré
         */
        return nom;
    }

    @FXML
    void handleRetour(ActionEvent event) {
        if (askConfirmation("Voulez vous quittez ?", "êtes vous sûres de vouloir quitter la page de création de scénario :\nAucune sauvegarde du scénario n'aura lieu.")) {
            openPageInMainWindow("ScenarioFixeChoix.fxml", "Scenario fixe");
        }
    }

    @FXML
    public void pictoEtape1(ActionEvent event) {
        Button button = (Button) event.getSource();
        listePicto[0] = gestionnaire.getPictogrammeParNom(button.getId());
        image1.setImage(listePicto[0].getImage());
        ArrayList<Pictogramme> etape2 = grille.getEtape2();
        tilePane2.getChildren().clear();
        for (Pictogramme p : etape2) {
            Button btn = p.getBouton();
            btn.setOnAction(this::pictoEtape2);
            tilePane2.getChildren().add(btn);
        }
    }

    @FXML
    public void pictoEtape2(ActionEvent event) {
        Button button = (Button) event.getSource();
        listePicto[1] = gestionnaire.getPictogrammeParNom(button.getId());
        image2.setImage(listePicto[1].getImage());
        tilePane3.getChildren().clear();
        if (grille.haveTraitementAfflictions(listePicto[1])) {
            listePicto[3] = grille.getTraitementOfAfflictions(listePicto[1]);
            image4.setImage(listePicto[3].getImage());
            placeHolderEtape4.setText("pictogramme a été sélectionné automatiquement");
        } else {
            listePicto[3] = null;
            image4.setImage(null);
            ArrayList<Pictogramme> etape4 = new ArrayList<>();
            switch (button.getId()) {
                case "victimeConsciente":
                    for (Pictogramme conscient : grille.getAfflictionsConscientes()) {
                        etape4.add(grille.getTraitementOfAfflictions(conscient));
                    }
                    break;
                case "victimePasSigneConscience":
                    for (Pictogramme inconscient : grille.getAfflictionsInconscientes()) {
                        etape4.add(grille.getTraitementOfAfflictions(inconscient));
                    }
                    break;
                default:
                    etape4 = grille.getEtape4();
            }
            for (Pictogramme p : etape4) {
                Button btn = p.getBouton();
                btn.setOnAction(this::pictoEtape4);
                tilePane3.getChildren().add(btn);
            }
        }
    }


    @FXML
    public void pictoEtape4(ActionEvent event) {
        Button button = (Button) event.getSource();
        listePicto[3] = gestionnaire.getPictogrammeParNom(button.getId());
        image4.setImage(listePicto[3].getImage());
    }

    @Override
    public void initialize() {
        grille = new GrilleComplete();
        gestionnaire.activerTooltip();
        listePicto = new Pictogramme[NB_PICTO];
        listePicto[2] = grille.getEtape3().get(0);
        listePicto[4] = grille.getEtape3().get(1);
        image3.setImage(listePicto[2].getImage());
        image5.setImage(listePicto[4].getImage());
        ArrayList<Pictogramme> etape1 = grille.getEtape1();
        for (Pictogramme p : etape1) {
            Button btn = p.getBouton();
            btn.setOnAction(this::pictoEtape1);
            tilePane1.getChildren().add(btn);
        }
    }

    @FXML
    void handleOpenSettings(ActionEvent event) {
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }
}
