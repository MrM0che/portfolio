package application.controlleur;

import application.model.jeu.RevisionGrille;
import application.model.pictogramme.Pictogramme;

import javafx.animation.KeyFrame;
import javafx.animation.Timeline;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.image.ImageView;
import javafx.scene.layout.AnchorPane;
import javafx.scene.layout.TilePane;
import javafx.util.Duration;
import java.io.IOException;
import java.util.ArrayList;
import java.util.List;

public class ControllerRevisionGrille extends AbstractControllerJeu {

    /* nom du pictogramme sélectionné */
    private String pictogrammeSelected;

    /* Liste des boutons de la grille sur lesquels l'utilisateur a placé un pictogramme */
    private final List<Button> boutonDeLaGrille = new ArrayList<>();

//    private ControllerScore score = ControllerScore.getInstance();

    @FXML
    private ScrollPane scrollPaneActions;

    @FXML
    private ScrollPane grille;

    @FXML
    private Label chronometre;

    /**
     * Bouton de retour
     * <br>
     * Renvoie sur les Modes de jeux
     */
    @FXML
    private void handleRetour(ActionEvent event) {
        isPrepared();
        if (askConfirmation("Voulez vous quittez ?", "êtes vous sûres de vouloir quitter le mode de jeu :\nAucune sauvegarde n'aura lieu.")) {
            openPageInMainWindow("ModeDeJeu.fxml", "Mode de jeu");
        }
    }

    /**
     * Bouton des règles
     * <br>
     * Ouvre une nouvelle fenetre par
     * {@link AbstractController#openPageInNewWindow(String, String)}
     */
    @FXML
    private void handleRegle(ActionEvent event) throws IOException {
        isPrepared();
        this.gameModel.getChronometre().pause();
        openPageInNewWindow("Regle.fxml","Règles");
    }

    /**
     * Bouton de validation des placements des différents pictogrammes.
     * <br>
     *
     */
    @FXML
    private void handleValider() {
        isPrepared();
        RevisionGrille mod = (RevisionGrille) gameModel;
        mod.comparer();
        ArrayList<String> listeErr = mod.getListeErr();
        AnchorPane anchorPane = (AnchorPane) grille.getContent();
        List<Button> boutons = anchorPane.getChildren().stream().filter(node -> node instanceof Button).map(node -> (Button) node).toList();
        boolean toutVert = true;
        for (Button b : boutons) {
            String boutonId = b.getId();

            if (!mod.getGrilleUtilisateur().containsKey(boutonId)) {
                b.setStyle("-fx-background-color: white;");
                toutVert = false;
            } else if (listeErr.contains(boutonId)) {
                b.setStyle("-fx-background-color: red;");
                toutVert = false;
            } else {
                b.setStyle("-fx-background-color: green;");
            }
        }

        // Si tous les boutons sont verts, on affiche une popup
        if (toutVert) {
            finirPartie();
        }
    }

    @FXML
    private void pictoSelect(ActionEvent event) {
        isPrepared();
        Button boutonPicto = (Button) event.getSource();
        pictogrammeSelected = boutonPicto.getId();
        updatePictogrammes();

        AnchorPane anchorPane = (AnchorPane) grille.getContent();
        List<Button> boutons = anchorPane.getChildren().stream().filter(node -> node instanceof Button).map(node -> (Button) node).toList();
        for (Button b : boutons) {
            b.setStyle("-fx-background-color: white;");
        }
    }

    @FXML
    private void ajouterReponse(ActionEvent event) {
        isPrepared();
        gameModel.getChronometre().demarrer();
        if (pictogrammeSelected != null) {

            RevisionGrille mod = (RevisionGrille) gameModel;
            Button boutonGrille = (Button) event.getSource();
            String nomCase = boutonGrille.getId();
            List<Button> boutonsARetirer = new ArrayList<>();
            for (Button b : boutonDeLaGrille) {
                String caseId = b.getId();
                if (pictogrammeSelected.equals(mod.getGrilleUtilisateur().get(caseId))) {
                    boutonsARetirer.add(b);
                }
            }

            // Supprimer tous les boutons trouvés
            for (Button b : boutonsARetirer) {
                boutonDeLaGrille.remove(b);
                b.setGraphic(null); // enlève l'image
                b.setStyle("-fx-background-color: white;"); // remet le fond blanc
                mod.supprimerReponseUtilisateur(b.getId());
            }

            // Ajouter le nouveau bouton s’il n’est pas déjà dans la liste
            if (!boutonDeLaGrille.contains(boutonGrille)) {
                boutonDeLaGrille.add(boutonGrille);
            }
            // Mettre à jour le modèle
            mod.ajouterReponseUtilisateur(nomCase, pictogrammeSelected);

            Pictogramme picto = gestionnaire.getPictogrammeParNom(pictogrammeSelected);
            if (picto != null) {
                ImageView imageView = new ImageView(picto.getImage());
                imageView.setFitWidth(60);
                imageView.setFitHeight(60);

                imageView.setOpacity(0.7); // 70% opaque

                boutonGrille.setGraphic(imageView);
                boutonGrille.setText("");

                // Fixer la taille du bouton pour qu'il ne change pas
                boutonGrille.setPrefWidth(60);   // largeur du bouton
                boutonGrille.setPrefHeight(60);  // hauteur du bouton
                boutonGrille.setMinWidth(60);
                boutonGrille.setMinHeight(60);
                boutonGrille.setMaxWidth(60);
                boutonGrille.setMaxHeight(60);

                boutonGrille.setContentDisplay(ContentDisplay.CENTER); // centrer l'image
            }

            // Mettre à jour le panneau de pictogrammes si tu utilises des numéros ou badges
//            mettreAJourNumerotationPicto();

            pictogrammeSelected = null;
            updatePictogrammes();
        }
    }

    private void updatePictogrammes() {
        TilePane tilePane = (TilePane) scrollPaneActions.getContent();
        RevisionGrille mod = (RevisionGrille) gameModel;

        // Parcourt tous les pictogrammes et met à jour leur couleur
        for (var node : tilePane.getChildren()) {
            if (node instanceof Button bouton) {
                String pictoId = bouton.getId();
                if (pictoId.equals(pictogrammeSelected)) {
                    // Si le pictogramme est utilisé dans la grille utilisateur vert
                    bouton.setStyle("-fx-background-color: grey;");
                } else if (mod.getGrilleUtilisateur().containsValue(pictoId)) {
                    bouton.setStyle("-fx-background-color: white;");
                } else {
                    bouton.setStyle("");
                }
            }
        }
    }

    @Override
    public void initialize() {
        /*parametres de fenetre*/
//        settings.setCurrentMinWindowSize(1000,1000);
//        settings.setCurrentWindowSize(1200,1000);


        /*instanciation d'une instance */
        gameModel = new RevisionGrille();

        gameModel.setNom("Révision de la grille");
        gameModel.setDescription(
                "Révision de la grille est un mode de jeu qui permet de mémoriser le plan d’intervention SST qui est un " +
                "ensemble d’actions à mener pour secourir une personne" +
                " accidentée, suivant une procédure ordonnée. \n\n" +
                "Cette procédure suit l’ordre générique PREFAS : \n\n" +
                "     PRotéger, Examiner, Faire Alerter, Secourir\n\n"
                );
        gameModel.setObjectif("Completer toute la grille avec le minimum d'erreur possible tout en essayant de battre votre record.");

        TilePane tilePane = (TilePane) scrollPaneActions.getContent();
        ArrayList<Pictogramme> listePicto = gestionnaire.getListePictogrammes();

        Timeline timeline = new Timeline(
                new KeyFrame(Duration.millis(100), e -> chronometre.setText(gameModel.getChronometre().getDureeFormat()))
        );
        timeline.setCycleCount(Timeline.INDEFINITE);
        timeline.play();

        gestionnaire.activerTooltip();

        for (Pictogramme picto : listePicto) {
            picto.getBouton().setOnAction(this::pictoSelect);
            tilePane.getChildren().add(picto.getBouton());
        }

        updatePictogrammes();
    }

    @Override
    public void afficherVueFinPartie() {
        //score.score(gestionnaire.getListePictogrammes().size(),gameModel.getNbErreurs(), gameModel.getChronometre().getDureeEcoulee());

        ControllerBigNotif winScreen = openBigNotif("Fin de partie");

        winScreen.setLabelOnPage("Resultats");
        winScreen.addToTextZone("Vous avez fini en : " + chronometre.getText(),"center");
        winScreen.addToTextZone("Vous avez fait " + gameModel.getNbErreurs() +  " erreur(s)","center");
    }

    @FXML
    void handleOpenSettings(ActionEvent event) {
        gameModel.getChronometre().pause();
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }
}
