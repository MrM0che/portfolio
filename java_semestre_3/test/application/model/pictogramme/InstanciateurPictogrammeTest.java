package application.model.pictogramme;

import application.Manager;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.DisplayName;

import java.util.ArrayList;

import static org.junit.jupiter.api.Assertions.*;

class InstanciateurPictogrammeTest {

    @BeforeAll
    static void initJavaFX() {
        try {
            Platform.startup(() -> {
                Manager.getInstance(); //initialisation de manager avec le toolKit JavaFX
            });
        } catch (Exception e) {
            /*nothing, javaFX est deja initialisé*/
        }
    }

//    @Test
//    @DisplayName("Devrait retourner null si le dossier n'existe pas")
//    void testDossierInexistant() {
//        ArrayList<Pictogramme> liste = InstanciateurPictogramme.instanciateurPictogramme(
//                "/chemin/inexistant/",
//                "descriptions.csv"
//        );
//
//        assertNull(liste);
//    }
//
//    @Test
//    @DisplayName("Devrait créer des pictogrammes depuis le dossier par défaut")
//    void testCreationDepuisDossierParDefaut() {
//        ArrayList<Pictogramme> liste = InstanciateurPictogramme.instanciateurPictogramme(
//                "src/assets/pictogrammes/",
//                "src/assets/descriptions.csv"
//        );
//
//        assertNotNull(liste);
//        assertFalse(liste.isEmpty());
//    }
}