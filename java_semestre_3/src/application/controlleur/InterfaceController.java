package application.controlleur;

import javafx.fxml.FXML;
import javafx.stage.Stage;

import java.net.UnknownHostException;

public interface InterfaceController {
    Stage getStage();
    void setStage(Stage stage);

    /**
     * initialisation du controleur LORS de l'instanciation
     */
    @FXML
    void initialize() throws UnknownHostException;

    /**
     * Methode initialisant le controleur APRES son instanciation
     * Doit etre appeler avant tout autre methode
     *      (une exception doit etre levé dans le cas contraire)
     * Appel setStage en premier AVANT TOUT AUTRE CHOSE afin de définir le stage de la page
     * puis appel éventuellement d'autres fonctions
     * @param stage le stage dans lequel la page FXML associé au controleur est ouvert
     */
    void prepare(Stage stage);

}
