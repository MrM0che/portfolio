package application;

import application.controlleur.InterfaceController;
import application.serialization.Serializor;
import javafx.application.Application;
import javafx.fxml.FXMLLoader;
import javafx.scene.Scene;
import javafx.scene.image.Image;
import javafx.stage.Stage;

import java.net.URL;

/**
 * Controle l'instanciation des Stages et Scenes du menu principale de l'application
 */
public class AppLauncher extends Application {

    Manager manager = Manager.getInstance();

    /**
     * Méthode Start de {@code javafx.application.Application}
     * N'est utilisée que pour le premier lancement de la page du menu.
     */
    @Override
    public void start(Stage primaryStage) {
        try {

            FXMLLoader loader = new FXMLLoader(getClass().getResource("/vue/Menu.fxml"));
            Scene scene = new Scene(loader.load());

            URL url = getClass().getResource("/assets/logoSauveteur.png");

            assert url != null;
            primaryStage.getIcons().add(new Image(url.toExternalForm()));

            /* prepartion du stage */
            primaryStage.setTitle("Menu principale"); // nom de la fenetre
            primaryStage.setScene(scene);
            //Settings.getInstance().applyCurrentSettings(primaryStage);
            /*preparation du controleur*/
            InterfaceController ctrl = loader.getController();
            ctrl.prepare(primaryStage);
            primaryStage.setOnHidden(event->{
                manager.getSerializor().serializeData();
            });

            /*On definie primaryStage en tant que mainStage de manager*/
            manager.setMainStage(primaryStage);

            primaryStage.show();
            if(manager.getAlertOnInit()){
                primaryStage.toBack();
            }

        } catch (Exception e) {
            e.printStackTrace();
        }
    }

}
