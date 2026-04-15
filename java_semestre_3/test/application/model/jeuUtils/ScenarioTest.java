package application.model.jeuUtils;

import application.Manager;
import application.model.pictogramme.GrilleComplete;
import application.model.pictogramme.Pictogramme;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.DisplayName;

import java.util.ArrayList;
import java.util.List;

import static org.junit.jupiter.api.Assertions.*;

class ScenarioTest {

    private GrilleComplete grid;
    private Pictogramme[] ordreAttendu;
    private String nomScenario;
    private String texteScenario;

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
        grid = new GrilleComplete();
        nomScenario = "Scénario de test";
        texteScenario = "Un collègue s'effondre devant vous.";

        ordreAttendu = new Pictogramme[5];
        ordreAttendu[0] = grid.getStart();
        ordreAttendu[1] = grid.getExaminerVictime();
        ordreAttendu[2] = grid.getAppelSecours();
        ordreAttendu[3] = grid.getGuidageSecouristes();
        ordreAttendu[4] = grid.getStart(); // Réutilisation pour avoir 5 éléments
    }

    @Test
    @DisplayName("Devrait créer un scénario avec tableau de pictogrammes (sans clé)")
    void testCreationScenarioSansCle() {
        Scenario scenario = new Scenario(nomScenario, texteScenario, ordreAttendu);

        assertNotNull(scenario);
        assertEquals(nomScenario, scenario.getNom());
        assertEquals(texteScenario, scenario.getScenario());
        assertNotNull(scenario.getCle());
        assertNotNull(scenario.getOrdreAttendue());
    }

    @Test
    @DisplayName("Devrait créer un scénario avec tableau de pictogrammes et clé")
    void testCreationScenarioAvecCle() {
        String cle = "CLE_TEST_123";
        Scenario scenario = new Scenario(nomScenario, texteScenario, cle, ordreAttendu);

        assertNotNull(scenario);
        assertEquals(nomScenario, scenario.getNom());
        assertEquals(texteScenario, scenario.getScenario());
        assertEquals(cle, scenario.getCle());
    }

    @Test
    @DisplayName("Devrait créer un scénario avec liste de noms de pictogrammes")
    void testCreationScenarioAvecNoms() {
        ArrayList<String> nomsOrdre = new ArrayList<>(List.of(
                "proteger",
                "examinerEtatVictime",
                "appelerNumeroUrgence",
                "aideADistance",
                "proteger"
        ));
        String cle = "CLE_TEST";

        Scenario scenario = new Scenario(nomScenario, texteScenario, cle, nomsOrdre);

        assertNotNull(scenario);
        assertEquals(5, scenario.getOrdreAttendue().size());
        assertEquals(cle, scenario.getCle());
    }

    @Test
    @DisplayName("L'ordre attendu devrait contenir 5 pictogrammes")
    void testOrdreAttenduTaille() {
        Scenario scenario = new Scenario(nomScenario, texteScenario, ordreAttendu);

        assertEquals(5, scenario.getOrdreAttendue().size());
    }

    @Test
    @DisplayName("L'ordre attendu devrait correspondre à l'ordre fourni")
    void testOrdreAttenduCorrect() {
        Scenario scenario = new Scenario(nomScenario, texteScenario, ordreAttendu);
        ArrayList<Pictogramme> ordre = scenario.getOrdreAttendue();

        for (int i = 0; i < ordreAttendu.length; i++) {
            assertEquals(ordreAttendu[i], ordre.get(i),
                    "Le pictogramme à l'index " + i + " devrait correspondre");
        }
    }

    @Test
    @DisplayName("getOrdreAttendue devrait retourner un clone")
    void testGetOrdreAttendueRetourneClone() {
        Scenario scenario = new Scenario(nomScenario, texteScenario, ordreAttendu);

        ArrayList<Pictogramme> ordre1 = scenario.getOrdreAttendue();
        ArrayList<Pictogramme> ordre2 = scenario.getOrdreAttendue();

        assertNotSame(ordre1, ordre2, "Devrait retourner un clone");
        assertEquals(ordre1, ordre2, "Les clones devraient être égaux");

        // Modification d'un clone ne devrait pas affecter l'autre
        ordre1.add(grid.getStart());
        assertNotEquals(ordre1.size(), ordre2.size());
    }

    @Test
    @DisplayName("La clé devrait être générée automatiquement si non fournie")
    void testCleAutoGeneree() {
        Scenario scenario1 = new Scenario(nomScenario, texteScenario, ordreAttendu);
        Scenario scenario2 = new Scenario(nomScenario, texteScenario, ordreAttendu);

        assertNotNull(scenario1.getCle());
        assertNotNull(scenario2.getCle());
        assertEquals(scenario1.getCle(), scenario2.getCle(),
                "La clé devrait être basée sur le hashCode du texte");
    }

    @Test
    @DisplayName("Des scénarios avec textes différents devraient avoir des clés différentes")
    void testClesDifferentes() {
        Scenario scenario1 = new Scenario(nomScenario, "Texte 1", ordreAttendu);
        Scenario scenario2 = new Scenario(nomScenario, "Texte 2", ordreAttendu);

        assertNotEquals(scenario1.getCle(), scenario2.getCle());
    }

    @Test
    @DisplayName("Devrait accepter la même clé fournie explicitement")
    void testCleExplicite() {
        String cleFournie = "MA_CLE_PERSO";
        Scenario scenario = new Scenario(nomScenario, texteScenario, cleFournie, ordreAttendu);

        assertEquals(cleFournie, scenario.getCle());
    }

    @Test
    @DisplayName("Devrait créer correctement avec tous les pictogrammes différents")
    void testTousPictogrammesDifferents() {
        ArrayList<Pictogramme> tousLesAfflictions = grid.getAfflictionsConscientes();

        if (tousLesAfflictions.size() >= 5) {
            Pictogramme[] ordre = new Pictogramme[5];
            for (int i = 0; i < 5; i++) {
                ordre[i] = tousLesAfflictions.get(i);
            }

            Scenario scenario = new Scenario("Test", "Description", ordre);

            assertEquals(5, scenario.getOrdreAttendue().size());

            // Vérifier que tous les pictogrammes sont présents
            for (Pictogramme p : ordre) {
                assertTrue(scenario.getOrdreAttendue().contains(p));
            }
        }
    }

    @Test
    @DisplayName("Devrait gérer les noms de pictogrammes valides")
    void testNomsPictogrammesValides() {
        ArrayList<String> nomsValides = new ArrayList<>(List.of(
                "proteger",
                "examinerEtatVictime",
                "saignementAbondant",
                "appelerNumeroUrgence",
                "aideADistance"
        ));

        Scenario scenario = new Scenario("Test", "Description", "CLE", nomsValides);

        assertEquals(5, scenario.getOrdreAttendue().size());

        // Chaque pictogramme devrait être non-null
        for (Pictogramme p : scenario.getOrdreAttendue()) {
            assertNotNull(p);
        }
    }
}