package application.model.pictogramme;

import application.Manager;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.DisplayName;

import java.util.ArrayList;

import static org.junit.jupiter.api.Assertions.*;

class GestionnairePictogrammesTest {

    private GestionnairePictogrammes gestionnaire;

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

    @BeforeEach
    void setUp() {
        gestionnaire = GestionnairePictogrammes.getInstance();
    }

    @Test
    @DisplayName("getInstance devrait toujours retourner la même instance")
    void testGetInstanceSingleton() {
        GestionnairePictogrammes instance1 = GestionnairePictogrammes.getInstance();
        GestionnairePictogrammes instance2 = GestionnairePictogrammes.getInstance();

        assertSame(instance1, instance2);
    }

    @Test
    @DisplayName("getListePictogrammes devrait retourner une copie")
    void testGetListePictogrammesRetourneCopie() {
        ArrayList<Pictogramme> liste1 = gestionnaire.getListePictogrammes();
        ArrayList<Pictogramme> liste2 = gestionnaire.getListePictogrammes();

        assertNotSame(liste1, liste2);
        assertEquals(liste1.size(), liste2.size());
    }

    @Test
    @DisplayName("getPictogrammeParNom devrait trouver un pictogramme existant")
    void testGetPictogrammeParNomExistant() {
        Pictogramme proteger = gestionnaire.getPictogrammeParNom("proteger");

        assertNotNull(proteger);
        assertEquals("proteger", proteger.getNom());
    }

    @Test
    @DisplayName("getPictogrammeParNom devrait être insensible à la casse")
    void testGetPictogrammeParNomInsensibleCasse() {
        Pictogramme picto1 = gestionnaire.getPictogrammeParNom("proteger");
        Pictogramme picto2 = gestionnaire.getPictogrammeParNom("PROTEGER");
        Pictogramme picto3 = gestionnaire.getPictogrammeParNom("Proteger");

        assertNotNull(picto1);
        assertSame(picto1, picto2);
        assertSame(picto1, picto3);
    }

    @Test
    @DisplayName("getPictogrammeParNom devrait retourner null pour un nom inexistant")
    void testGetPictogrammeParNomInexistant() {
        Pictogramme picto = gestionnaire.getPictogrammeParNom("pictogrammeInexistant123");

        assertNull(picto);
    }

    @Test
    @DisplayName("getPictogrammeParNom devrait retourner null pour un nom null")
    void testGetPictogrammeParNomNull() {
        Pictogramme picto = gestionnaire.getPictogrammeParNom(null);

        assertNull(picto);
    }

    @Test
    @DisplayName("getPictogrammeParNom devrait retourner null pour un nom vide")
    void testGetPictogrammeParNomVide() {
        Pictogramme picto = gestionnaire.getPictogrammeParNom("");

        assertNull(picto);
    }

    @Test
    @DisplayName("addPictogramme ne devrait pas ajouter un pictogramme null")
    void testAddPictogrammeNull() {
        int tailleAvant = gestionnaire.getListePictogrammes().size();

        gestionnaire.addPictogramme(null);

        int tailleApres = gestionnaire.getListePictogrammes().size();
        assertEquals(tailleAvant, tailleApres);
    }

    @Test
    @DisplayName("addPictogramme ne devrait pas ajouter un doublon")
    void testAddPictogrammeDoublon() {
        Pictogramme picto = gestionnaire.getPictogrammeParNom("proteger");
        int tailleAvant = gestionnaire.getListePictogrammes().size();

        gestionnaire.addPictogramme(picto);

        int tailleApres = gestionnaire.getListePictogrammes().size();
        assertEquals(tailleAvant, tailleApres);
    }

    @Test
    @DisplayName("removePictogramme devrait supprimer un pictogramme existant")
    void testRemovePictogrammeExistant() {
        Pictogramme nouveauPicto = new Pictogramme(
                "testRemove",
                "Test suppression",
                "Test",
                getClass().getResource("/assets/pictogrammes/proteger.png")
        );

        gestionnaire.addPictogramme(nouveauPicto);
        assertTrue(gestionnaire.getListePictogrammes().contains(nouveauPicto));

        gestionnaire.removePictogramme(nouveauPicto);
        assertFalse(gestionnaire.getListePictogrammes().contains(nouveauPicto));
    }

    @Test
    @DisplayName("removePictogramme ne devrait pas lever d'exception pour un pictogramme inexistant")
    void testRemovePictogrammeInexistant() {
        Pictogramme pictoInexistant = new Pictogramme(
                "inexistant",
                "Description",
                "Inexistant",
                getClass().getResource("/assets/pictogrammes/proteger.png")
        );

        assertDoesNotThrow(() -> {
            gestionnaire.removePictogramme(pictoInexistant);
        });
    }

    @Test
    @DisplayName("parDefaut devrait s'exécuter sans erreur")
    void testParDefaut() {
        assertDoesNotThrow(() -> {
            gestionnaire.parDefaut();
        });
    }

    @Test
    @DisplayName("activerTooltip devrait ajouter un tooltip aux boutons")
    void testActiverTooltipAjouteTooltip() {
        gestionnaire.activerTooltip();

        ArrayList<Pictogramme> liste = gestionnaire.getListePictogrammes();
        if (!liste.isEmpty()) {
            Pictogramme picto = liste.get(0);
            assertNotNull(picto.getBouton().getTooltip());
        }
    }

    @Test
    @DisplayName("desactiverTooltip devrait retirer le tooltip des boutons")
    void testDesactiverTooltipRetireTooltip() {
        gestionnaire.activerTooltip();
        gestionnaire.desactiverTooltip();

        ArrayList<Pictogramme> liste = gestionnaire.getListePictogrammes();
        if (!liste.isEmpty()) {
            Pictogramme picto = liste.get(0);
            assertNull(picto.getBouton().getTooltip());
        }
    }
}
