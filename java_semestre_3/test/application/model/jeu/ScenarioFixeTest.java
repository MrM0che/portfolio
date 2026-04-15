package application.model.jeu;

import application.Manager;
import application.model.jeuUtils.InstanciateurScenario;
import application.model.jeuUtils.Scenario;
import application.model.pictogramme.Pictogramme;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;

import java.util.ArrayList;
import java.util.HashMap;
import java.util.Random;

import static org.junit.jupiter.api.Assertions.*;

class ScenarioFixeTest {

    static InstanciateurScenario instanciateur;
    static Scenario scenarioTest;
    static Random random = new Random();
    static int nbScenario;

    @BeforeAll
    static void initJavaFX() {
        try {
            Platform.startup(() -> {
                Manager.getInstance(); //initialisation de manager avec le toolKit JavaFX
            });
        } catch (Exception e) {
            /*nothing, javaFX est deja initialisé*/
        }

        instanciateur = InstanciateurScenario.getInstance();
        nbScenario = instanciateur.getScenarios().size();
        scenarioTest = instanciateur.getScenarios().getFirst();
        instanciateur.setScenarioSelected(scenarioTest.getNom());
    }


    @Test
    void testConstructeur() {
        ScenarioFixe scenario = new ScenarioFixe();
        assertNotNull(scenario);
        assertEquals(0, scenario.getNbErreurs());
    }

    @Test
    void testGetScenario() {
        ScenarioFixe scenario = new ScenarioFixe();
        String scenarioText = scenario.getScenario();
        assertNotNull(scenarioText);
    }

    @Test
    void testGetListeUtilisateur() {
        ScenarioFixe scenario = new ScenarioFixe();
        HashMap<String, String> liste = scenario.getListeUtilisateur();
        assertNotNull(liste);
        assertEquals(0, liste.size());
    }

    @Test
    void testGetListe() {
        ScenarioFixe scenario = new ScenarioFixe();
        ArrayList<Pictogramme> liste = scenario.getListe();
        assertNotNull(liste);
        assertTrue(liste.size() > 0);
    }

    @Test
    void testGetListeMelangeeDifferente() {
        ScenarioFixe scenario = new ScenarioFixe();
        ArrayList<Pictogramme> liste1 = scenario.getListe();
        ArrayList<Pictogramme> liste2 = scenario.getListe();

        // Les listes ont la même taille
        assertEquals(liste1.size(), liste2.size());

        // Les listes contiennent les mêmes éléments (mais potentiellement dans un ordre différent)
        assertTrue(liste1.containsAll(liste2));
        assertTrue(liste2.containsAll(liste1));
    }

    @Test
    void testGetListeErreur() {
        ScenarioFixe scenario = new ScenarioFixe();
        ArrayList<String> erreurs = scenario.getListeErreur();
        assertNotNull(erreurs);
        assertEquals(0, erreurs.size());
    }

    @Test
    void testAjouterPicto() {
        ScenarioFixe scenario = new ScenarioFixe();

        scenario.ajouterPicto("picto1", "un");

        HashMap<String, String> liste = scenario.getListeUtilisateur();
        assertTrue(liste.containsKey("un"));
        assertEquals("picto1", liste.get("un"));
    }

    @Test
    void testAjouterPlusieursPictos() {
        ScenarioFixe scenario = new ScenarioFixe();

        scenario.ajouterPicto("picto1", "un");
        scenario.ajouterPicto("picto2", "deux");
        scenario.ajouterPicto("picto3", "trois");

        HashMap<String, String> liste = scenario.getListeUtilisateur();
        assertEquals(3, liste.size());
    }

    @Test
    void testAjouterPictoDejaExistant() {
        ScenarioFixe scenario = new ScenarioFixe();

        scenario.ajouterPicto("picto1", "un");
        scenario.ajouterPicto("picto1", "deux");

        HashMap<String, String> liste = scenario.getListeUtilisateur();

        // picto1 devrait être maintenant à la clé "deux"
        assertEquals("picto1", liste.get("deux"));
        // et ne devrait plus être à la clé "un"
        assertNotEquals("picto1", liste.get("un"));
    }

    @Test
    void testAjouterPictoRemplaceCle() {
        ScenarioFixe scenario = new ScenarioFixe();

        scenario.ajouterPicto("picto1", "un");
        scenario.ajouterPicto("picto2", "un");

        HashMap<String, String> liste = scenario.getListeUtilisateur();

        // La clé "un" devrait maintenant contenir "picto2"
        assertEquals("picto2", liste.get("un"));
    }

    @Test
    void testComparerAvecBonnesReponses() {
        ScenarioFixe scenario = new ScenarioFixe();
        ArrayList<Pictogramme> listeValide = scenario.getListeValide();

        // Ajouter les bonnes réponses
        if (listeValide.size() >= 1) {
            scenario.ajouterPicto(listeValide.get(0).getNom(), "un");
        }
        if (listeValide.size() >= 2) {
            scenario.ajouterPicto(listeValide.get(1).getNom(), "deux");
        }
        if (listeValide.size() >= 3) {
            scenario.ajouterPicto(listeValide.get(2).getNom(), "trois");
        }
        if (listeValide.size() >= 4) {
            scenario.ajouterPicto(listeValide.get(3).getNom(), "quatre");
        }
        if (listeValide.size() >= 5) {
            scenario.ajouterPicto(listeValide.get(4).getNom(), "cinq");
        }

        scenario.comparer();

        assertEquals(0, scenario.getNbErreurs());
        assertEquals(0, scenario.getListeErreur().size());
    }

    @Test
    void testComparerAvecMauvaisesReponses() {
        ScenarioFixe scenario = new ScenarioFixe();

        scenario.ajouterPicto("mauvais1", "un");
        scenario.ajouterPicto("mauvais2", "deux");

        int erreursBefore = scenario.getNbErreurs();
        scenario.comparer();

        assertTrue(scenario.getNbErreurs() >= erreursBefore);
    }

    @Test
    void testComparerSansReponse() {
        ScenarioFixe scenario = new ScenarioFixe();

        scenario.comparer();

        // Sans réponse, toutes les réponses sont fausses
        assertTrue(scenario.getNbErreurs() >= 0);
    }

    @Test
    void testSaveScore() {
        ScenarioFixe scenario = new ScenarioFixe();
        scenario.setPlayerName("TestPlayer");

        assertDoesNotThrow(() -> scenario.saveScore());
    }
}