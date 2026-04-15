package application.controlleur;

import javafx.event.ActionEvent;
import javafx.fxml.FXML;

public class ControllerModeDeJeu extends AbstractController {
    
    // Bouton Retour
    @FXML
    private void handleRetour(ActionEvent event) {
        isPrepared();
        openPageInMainWindow("Menu.fxml","Menu Principale");
    }

    // Bouton QCM
    @FXML
    private void handleQCM() {
        isPrepared();
        openPageInMainWindow("QCMChoix.fxml","Choix du QCM");
    }

    // Bouton Revision grille
    @FXML
    private void handleRevisionGrille() {
        isPrepared();
        openPageInMainWindow("RevisionGrille.fxml","Révision de la grille");
    }

    // Bouton Revision grille
    @FXML
    private void handleScenarioFixe() {
        isPrepared();
        openPageInMainWindow("ScenarioFixeChoix.fxml","Scénario fixe");
    }

    @FXML
    private void handleScenarioAleatoire() {
        isPrepared();
        openPageInMainWindow("ScenarioAleatoire.fxml","Scénario aléatoire");
    }

    @Override
    public void initialize() {

    }

    @FXML
    void handleOpenSettings(ActionEvent event) {
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }


}