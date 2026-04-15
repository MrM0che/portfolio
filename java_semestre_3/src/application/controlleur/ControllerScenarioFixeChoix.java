package application.controlleur;

import application.model.jeuUtils.InstanciateurScenario;
import application.model.jeuUtils.Scenario;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.ChoiceBox;

import java.util.ArrayList;

public class ControllerScenarioFixeChoix extends AbstractController {

    @FXML
    private ChoiceBox<String> listeScenario;

    private String scenarioSelected;

    // Bouton Retour
    @FXML
    private void handleRetour(ActionEvent event) {
        openPageInMainWindow("ModeDeJeu.fxml","Mode de jeu");
    }

    @FXML
    private void handleValider(ActionEvent event) {
        if (scenarioSelected != null) {
            InstanciateurScenario.getInstance().setScenarioSelected(scenarioSelected);
            openPageInMainWindow("ScenarioFixe.fxml", "Scénario fixe");
        }
    }

    @FXML
    void creeScenario(ActionEvent event) {
        openPageInMainWindow("CreeScenario.fxml", "Éditeur de scénario");
    }

    @FXML
    void suprimerScenario(ActionEvent event) {
        if (scenarioSelected != null) {
            if (askConfirmation("Supprimez le scénario : " + scenarioSelected
                    , "Êtes vous sûres de vouloir supprimer le scénario : " + scenarioSelected)) {
                InstanciateurScenario.getInstance().removeScenario(scenarioSelected);
                openPageInMainWindow("ScenarioFixeChoix.fxml", "Scénario fixe");
            }
        }
    }

    @FXML
    private void scenarioSelect(ActionEvent event) {
        ChoiceBox<String> scenarioSelectionee = (ChoiceBox<String>) event.getSource();
        scenarioSelected = scenarioSelectionee.getValue();
    }

    @Override
    public void initialize() {
        listeScenario.getItems().clear();
        ArrayList<Scenario> scenarios = InstanciateurScenario.getInstance().getScenarios();
        for (Scenario scenario : scenarios) {
            listeScenario.getItems().add(scenario.getNom());
        }
        listeScenario.setOnAction(this::scenarioSelect);
    }


    @FXML
    void handleOpenSettings(ActionEvent event) {
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }
}
