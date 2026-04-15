package application.controlleur;

import application.model.jeu.QCM;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.Button;
import javafx.scene.layout.VBox;

public class ControllerQCMChoix extends AbstractController {

    private String type;

    @FXML
    private VBox containerButton;

    @FXML
    private void typeSelect(ActionEvent event) {
        type = ((Button) event.getSource()).getId();

        Button buttonSelected = (Button) event.getSource();

        updateButtonSelection(containerButton, buttonSelected);
    }

    @FXML
    void handleRetour(ActionEvent event) {
        openPageInMainWindow("ModeDeJeu.fxml","Mode de jeu");
    }

    @FXML
    void handleValider(ActionEvent event) {
        if (type != null) {
            QCM.setType(type);
            openPageInMainWindow("QCM.fxml", "QCM");
        }
    }

    @Override
    public void initialize() {
        type = null;
    }

    @FXML
    void handleOpenSettings(ActionEvent event) {
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }
}
