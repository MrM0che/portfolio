package application.utils;

import javafx.scene.control.Alert;
import javafx.stage.Stage;

public class PopUp {


    /**
     * methode facade montrant une Alert de type {@link javafx.scene.control.Alert.AlertType} ERROR
     * @param message le message à afficher sur la notification
     * @param titre de la notification
     * @return l'alerte
     */
    public static Alert showAlertError(String message, String titre, Stage stage) {
        Alert alert = new Alert(Alert.AlertType.ERROR);
        alert.setTitle(titre);
        alert.setContentText(message);
        alert.initOwner(stage);
        alert.show();
        return alert;
    }

    /**
     * methode facade montrant une Alert de type {@link javafx.scene.control.Alert.AlertType} ERROR
     * @param message le message à afficher sur la notification
     * @param titre de la notification
     * @return l'alerte
     */
    public static Alert showAlertInfo(String message, String titre, Stage stage) {
        Alert alert = new Alert(Alert.AlertType.INFORMATION);
        alert.setTitle(titre);
        alert.setContentText(message);
        alert.initOwner(stage);
        alert.show();
        return alert;
    }

    /**
     * methode facade montrant une Alert de type {@link javafx.scene.control.Alert.AlertType} ERROR
     * @param message le message à afficher sur la notification
     * @param titre de la notification
     * @return l'alerte
     */
    public static Alert showAlertWarning(String message, String titre, Stage stage) {
        Alert alert = new Alert(Alert.AlertType.WARNING);
        alert.setTitle(titre);
        alert.setContentText(message);
        alert.initOwner(stage);
        alert.show();
        return alert;
    }
}
