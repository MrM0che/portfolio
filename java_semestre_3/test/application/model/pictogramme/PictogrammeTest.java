package application.model.pictogramme;

import application.Manager;
import javafx.application.Platform;
import javafx.scene.control.Button;
import javafx.scene.control.Tooltip;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.DisplayName;

import static org.junit.jupiter.api.Assertions.*;


class PictogrammeTest {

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

    @Test
    @DisplayName("Le bouton devrait avoir l'ID correspondant au nom")
    void testBoutonId() {
        String nom = "proteger";
        Pictogramme picto = new Pictogramme(
                nom,
                "Description",
                "Protéger",
                getClass().getResource("/assets/pictogrammes/proteger.png")
        );

        assertEquals(nom, picto.getBouton().getId());
    }

    @Test
    @DisplayName("Le tooltip devrait contenir le nom et la description")
    void testTooltipContenu() {
        String nomDef = "Protéger";
        String description = "Protéger la victime";

        Pictogramme picto = new Pictogramme(
                "proteger",
                description,
                nomDef,
                getClass().getResource("/assets/pictogrammes/proteger.png")
        );

        Tooltip tooltip = picto.getTooltip();
        String texte = tooltip.getText();

        assertTrue(texte.contains(nomDef));
        assertTrue(texte.contains(description));
    }

    @Test
    @DisplayName("Devrait lever une exception si le nom est vide")
    void testNomVide() {
        assertThrows(IllegalArgumentException.class, () -> {
            new Pictogramme(
                    "",
                    "Description valide",
                    "Nom valide",
                    getClass().getResource("/assets/pictogrammes/proteger.png")
            );
        });
    }

    @Test
    @DisplayName("Devrait lever une exception si la description est vide")
    void testDescriptionVide() {
        assertThrows(IllegalArgumentException.class, () -> {
            new Pictogramme(
                    "nomValide",
                    "",
                    "Nom valide",
                    getClass().getResource("/assets/pictogrammes/proteger.png")
            );
        });
    }


}