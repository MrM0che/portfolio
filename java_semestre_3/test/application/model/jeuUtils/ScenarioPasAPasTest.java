package application.model.jeuUtils;

import application.Manager;
import application.model.pictogramme.Pictogramme;
import javafx.application.Platform;
import org.junit.jupiter.api.*;

import java.util.ArrayList;

import static org.junit.jupiter.api.Assertions.*;

class ScenarioPasAPasTest {

    private ScenarioPasAPas scenario;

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
        scenario = new ScenarioPasAPas();
    }

    @Test
    @DisplayName("Devrait créer un scénario avec une introduction")
    void testCreationScenarioAvecIntroduction() {
        String introduction = scenario.getIntroduction();

        assertNotNull(introduction);
        assertFalse(introduction.isEmpty());
    }

    @Test
    @DisplayName("Devrait avoir au moins une étape")
    void testScenarioADesEtapes() {
        int nbEtapes = scenario.getNbEtape();

        assertTrue(nbEtapes > 0, "Le scénario devrait avoir au moins une étape");
    }

    @Test
    @DisplayName("Devrait retourner un générateur de dialogue non null")
    void testGetDialogue() {
        GenerateurDialogue dialogue = scenario.getDialogue();

        assertNotNull(dialogue);
    }

    @Test
    @DisplayName("Devrait permettre d'accéder à chaque étape")
    void testAccesAuxEtapes() {
        int nbEtapes = scenario.getNbEtape();

        for (int i = 0; i < nbEtapes; i++) {
            EtapeScenarioAleatoire etape = scenario.getEtape(i);
            assertNotNull(etape, "L'étape " + i + " ne devrait pas être null");
        }
    }

    @Test
    @DisplayName("Devrait retourner l'ordre attendu des pictogrammes")
    void testGetOrdreAttendu() {
        ArrayList<Pictogramme> ordre = scenario.getOrdreAttendu();

        assertNotNull(ordre);
        assertEquals(scenario.getNbEtape(), ordre.size());
    }

    @Test
    @DisplayName("Chaque étape devrait avoir un pictogramme")
    void testChaquEtapeAPictogramme() {
        ArrayList<Pictogramme> ordre = scenario.getOrdreAttendu();

        for (Pictogramme picto : ordre) {
            assertNotNull(picto, "Chaque étape devrait avoir un pictogramme");
        }
    }

    @Test
    @DisplayName("La première étape devrait être 'proteger'")
    void testPremiereEtapeEstProteger() {
        EtapeScenarioAleatoire premiere = scenario.getEtape(0);

        assertNotNull(premiere);
        assertEquals("proteger", premiere.getPictogramme().getNom());
    }

    @Test
    @DisplayName("Devrait contenir l'étape examiner victime")
    void testContientExaminerVictime() {
        ArrayList<Pictogramme> ordre = scenario.getOrdreAttendu();

        boolean contientExaminer = ordre.stream()
                .anyMatch(p -> "examinerEtatVictime".equals(p.getNom()));

        assertTrue(contientExaminer, "Le scénario devrait contenir l'étape examiner victime");
    }

    @Test
    @DisplayName("Devrait contenir l'étape appel secours")
    void testContientAppelSecours() {
        ArrayList<Pictogramme> ordre = scenario.getOrdreAttendu();

        boolean contientAppel = ordre.stream()
                .anyMatch(p -> "appelerNumeroUrgence".equals(p.getNom()));

        assertTrue(contientAppel, "Le scénario devrait contenir l'étape appel secours");
    }

    @Test
    @DisplayName("Devrait contenir l'étape guidage secouristes en dernière position")
    void testDerniereEtapeGuidageSecouristes() {
        int dernierIndex = scenario.getNbEtape() - 1;
        EtapeScenarioAleatoire derniere = scenario.getEtape(dernierIndex);

        assertEquals("aideADistance", derniere.getPictogramme().getNom());
    }

    @RepeatedTest(5)
    @DisplayName("Devrait générer des scénarios valides de manière aléatoire")
    void testGenerationAleatoire() {
        ScenarioPasAPas nouveauScenario = new ScenarioPasAPas();

        assertNotNull(nouveauScenario.getIntroduction());
        assertTrue(nouveauScenario.getNbEtape() > 0);
        assertNotNull(nouveauScenario.getDialogue());
        assertNotNull(nouveauScenario.getOrdreAttendu());
    }

    @Test
    @DisplayName("L'ordre attendu devrait correspondre aux étapes")
    void testOrdreAttenduCorrespondAuxEtapes() {
        ArrayList<Pictogramme> ordre = scenario.getOrdreAttendu();

        for (int i = 0; i < ordre.size(); i++) {
            Pictogramme pictoOrdre = ordre.get(i);
            Pictogramme pictoEtape = scenario.getEtape(i).getPictogramme();

            assertEquals(pictoOrdre, pictoEtape,
                    "Le pictogramme à l'index " + i + " devrait correspondre");
        }
    }

    @Test
    @DisplayName("Le nombre d'étapes devrait être cohérent")
    void testNombreEtapesCoherent() {
        int nbEtapes = scenario.getNbEtape();
        ArrayList<Pictogramme> ordre = scenario.getOrdreAttendu();

        // Minimum: proteger + examiner + appel + traitement + guidage = 5 étapes
        assertTrue(nbEtapes >= 5, "Devrait avoir au minimum 5 étapes");
        assertEquals(nbEtapes, ordre.size(), "Le nombre d'étapes devrait correspondre");
    }

    @Test
    @DisplayName("Devrait avoir un historique dans le générateur de dialogue")
    void testHistoriqueDialogue() {
        GenerateurDialogue dialogue = scenario.getDialogue();
        ArrayList<String> historique = dialogue.getHistorique();

        assertNotNull(historique);
        assertFalse(historique.isEmpty(), "L'historique devrait contenir des éléments");
    }
}