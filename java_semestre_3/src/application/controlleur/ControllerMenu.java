package application.controlleur;

import application.Manager;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.stage.Stage;

import java.io.IOException;

public class ControllerMenu extends AbstractController {
    //extends AbstractController
    @FXML
    private void handleJouer(ActionEvent event) throws IOException {
        isPrepared();
        openPageInMainWindow("ModeDeJeu.fxml","Mode de jeu");
    }

    @FXML
    private void handleParametre(ActionEvent event) throws IOException {
        isPrepared();
        openPageInNewWindow("Parametres.fxml","Paramètre");
    }

    @FXML
    private void handleQuitter(ActionEvent event) throws IOException {
        isPrepared();
        Stage stage = Manager.getInstance().getMainStage();
        stage.close();
    }

    @FXML
    private void handleScores(ActionEvent event) throws IOException {
        isPrepared();
        openPageInNewWindow("MenuScore.fxml","Meilleurs scores");
    }

    @Override
    public void initialize(){
        /*empty*/
    }


}
