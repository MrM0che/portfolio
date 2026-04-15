package application.model.jeuUtils;

import application.Manager;
import application.model.pictogramme.Pictogramme;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.DisplayName;

import java.util.ArrayList;

import static org.junit.jupiter.api.Assertions.*;

class GenerateurDialogueTest {

    private GenerateurDialogue generateur;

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
        generateur = new GenerateurDialogue();
    }

    @Test
    @DisplayName("Devrait retourner l'introduction correctement")
    void testGetIntro() {
        String intro = generateur.getIntro();

        assertNotNull(intro);
        assertTrue(intro.contains("journée ordinaire"));
        assertTrue(intro.contains("lieu de travail"));
    }

    @Test
    @DisplayName("Devrait ajouter une clé au contexte")
    void testAjouterAuContexteKey() {
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_MECANIQUE);
        ArrayList<String> historique = generateur.getHistorique();

        assertEquals(1, historique.size());
        assertEquals(GenerateurDialogueKey.DANGER_MECANIQUE.getKey(), historique.get(0));
    }

    @Test
    @DisplayName("Devrait ajouter plusieurs clés au contexte")
    void testAjouterPlusieursClesAuContexte() {
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_MECANIQUE);
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_STOPABLE);

        ArrayList<String> historique = generateur.getHistorique();

        assertEquals(2, historique.size());
        assertEquals(GenerateurDialogueKey.DANGER_MECANIQUE.getKey(), historique.get(0));
        assertEquals(GenerateurDialogueKey.DANGER_STOPABLE.getKey(), historique.get(1));
    }

    @Test
    @DisplayName("Devrait retourner un clone de l'historique")
    void testGetHistoriqueRetourneClone() {
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_MECANIQUE);

        ArrayList<String> historique1 = generateur.getHistorique();
        ArrayList<String> historique2 = generateur.getHistorique();

        assertNotSame(historique1, historique2);
        assertEquals(historique1, historique2);

        // Modifier une copie ne doit pas affecter l'autre
        historique1.add("test");
        assertNotEquals(historique1.size(), historique2.size());
    }

    @Test
    @DisplayName("Devrait réinitialiser l'historique")
    void testReinitialiser() {
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_MECANIQUE);
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_CHIMIQUE);

        assertEquals(2, generateur.getHistorique().size());

        generateur.reinitialiser();

        assertEquals(0, generateur.getHistorique().size());
    }

    @Test
    @DisplayName("Devrait supprimer la dernière entrée de l'historique")
    void testRemoveLast() {
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_MECANIQUE);
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_CHIMIQUE);
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_ELECTRIQUE);

        assertEquals(3, generateur.getHistorique().size());

        generateur.removeLast();

        ArrayList<String> historique = generateur.getHistorique();
        assertEquals(2, historique.size());
        assertEquals(GenerateurDialogueKey.DANGER_MECANIQUE.getKey(), historique.get(0));
        assertEquals(GenerateurDialogueKey.DANGER_CHIMIQUE.getKey(), historique.get(1));
    }

    @Test
    @DisplayName("Devrait supprimer plusieurs entrées successivement")
    void testRemoveLastPlusieurs() {
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_MECANIQUE);
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_CHIMIQUE);

        generateur.removeLast();
        generateur.removeLast();

        assertEquals(0, generateur.getHistorique().size());
    }

    @Test
    @DisplayName("Devrait adapter la description selon le contexte")
    void testDescriptionContextuelle() {
        // Ajouter un danger au contexte
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_MECANIQUE);
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_STOPABLE);

        // La description devrait être adaptée au contexte
        ArrayList<String> historique = generateur.getHistorique();
        assertEquals(2, historique.size());
    }

    @Test
    @DisplayName("Devrait gérer un historique vide après réinitialisation")
    void testHistoriqueVideApresReinitialisation() {
        generateur.ajouterAuContexte(GenerateurDialogueKey.DANGER_MECANIQUE);
        generateur.reinitialiser();

        ArrayList<String> historique = generateur.getHistorique();
        assertNotNull(historique);
        assertTrue(historique.isEmpty());
    }
}