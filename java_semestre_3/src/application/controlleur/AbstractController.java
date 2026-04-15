/*
 * AbstractController.java                     23/10/2025
 *
 * IUT de Rodez, 2025-2026, aucun copyright
 */
package application.controlleur;

import application.Manager;
import application.model.InterfaceModel;
import application.settings.Settings;
import application.model.pictogramme.GestionnairePictogrammes;

import javafx.scene.Parent;
import javafx.scene.control.Alert;
import javafx.scene.control.Button;
import javafx.scene.control.ButtonType;
import javafx.stage.Stage;

import java.util.concurrent.atomic.AtomicBoolean;

/**
 * Classe abstraite des controlleurs des différentes vues.
 *
 * @author alexandre.laouat
 *         lola.delperie
 *         lukas.chadourne
 *         nathan.capelle
 *         toan.hery
 */
public abstract class AbstractController implements InterfaceController {

    InterfaceModel model;

    Stage stage;

    Manager manager = Manager.getInstance();
    Settings settings = manager.getSettings();

    /**
     * indique si prepare à été exécuté
     * si une méthode autre que prepare est appelé
     * alors que cette variable est false une exception doit etre levée
     */
    boolean prepared = false;

    public GestionnairePictogrammes gestionnaire = GestionnairePictogrammes.getInstance();

    /**
     * verifie que prepared est vrai -> {@link #prepare} à été appelé
     * elle doit etre appelé dans toute les méthodes du controleur à l'exception de {@link #initialize}
     * et {@link #prepare}
     * @throws IllegalStateException si prepare est false
     */
    public void isPrepared(){
        if(!prepared){
            throw new IllegalStateException("Le controleur n'est pas préparé");
        }
    }

    /**
     * Affichage d'une nouvelle scene FXML dans la fenetre/scene principale
     * via un appel à {@link application.Manager } openInMainStage
     * @param namePage nom de la vue FXML (PAS SON CHEMIN)
     * @param titre de la fenêtre
     */
    public void openPageInMainWindow(String namePage, String titre) {
        manager.openInMainStage(namePage, titre);
    }

    /**
     * Affichage d'une nouvelle scene FXML dans un nouveau Stage
     * via un appel à {@link application.Manager } openInNewStage
     * @param namePage nom de la vue FXML (PAS SON CHEMIN)
     * @param titre de la fenêtre
     */
    public void openPageInNewWindow(String namePage, String titre) {
        manager.openInNewStage(namePage, titre);
    }

    /**
     * Affichage d'une nouvelle scene FXML dans un nouveau Stage
     * via un appel à {@link application.Manager } openInNewStage
     * @param namePage nom de la vue FXML (PAS SON CHEMIN)
     * @param titre de la fenêtre
     * @param maximized boolean indiquant si la fenetre doit etre maximisée
     */
    @Deprecated(forRemoval = true)
    public void openPageInNewWindow(String namePage, String titre, boolean maximized) {
        manager.openInNewStage(namePage, titre, maximized);
    }

    public ControllerBigNotif openBigNotif(String titre){

        ControllerBigNotif controleur = manager.openControledWinow("BigNotif.fxml",titre);

        controleur.getStage().setResizable(false);//prepared par le manager

        return controleur;
    }

    /**
     *
     * @param title de la notification
     * @param message à montrer à l'user
     * @return true si l'user a cliqué sur ok
     *          false s'il a cliqué sur non ou fermer la notification
     */
    public boolean askConfirmation(String title, String message) {

        /* AtomicBoolean peut être redéfinie dans alert.showAndWait().ifPresent(response -> {})
         * en effet "response -> {}" est une lambda et est exécuté sur le thread JavaFX
         * Or result est une variable déclarée sur le thread principale
         * ce qui peut provoquer une erreur
         */
        AtomicBoolean result = new AtomicBoolean(false);

        Alert alert = new Alert(Alert.AlertType.CONFIRMATION);
        alert.setTitle(title);
        alert.setContentText(message);
        alert.initOwner(stage);

        alert.showAndWait().ifPresent(response -> {
            if (response == ButtonType.OK) {
                result.set(true);
            } else {
                result.set(false);
            }
        });
        return result.get();
    }

    @Override
    public Stage getStage() {
        return stage;
    }

    @Override
    public void setStage(Stage stage){
        this.stage = stage;
    }

    /**
     * permet de préparé le controleur en lui fournissant le stage sur lequel il travaille
     * et en passant {@link #prepared} en true
     * cette méthode doit etre la premiere appelé apres l'initialisation
     * Si elle est redéfini alors
     */
    @Override
    public void prepare(Stage stage){
        setStage(stage);
        prepared = true;
    }

    /**
     * Permet de griser le bouton d'un container
     * @param container le container contenant selectedButton
     * @param selectedButton le bouton a griser
     */
    public void updateButtonSelection(Parent container, Button selectedButton) {
        for (var node : container.getChildrenUnmodifiable()) {
            if (node instanceof Button bouton) {
                if (bouton == selectedButton) {
                    bouton.setStyle("-fx-background-color: grey;");
                } else {
                    bouton.setStyle("");
                }
            }
        }
    }
}
