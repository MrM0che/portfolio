package application.model.jeuUtils;

import application.Manager;
import application.model.pictogramme.GrilleComplete;
import application.model.pictogramme.Pictogramme;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.DisplayName;

import static org.junit.jupiter.api.Assertions.*;

class EtapeScenarioAleatoireTest {

    private GenerateurDialogue generateur;
    private GrilleComplete grid;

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
        grid = new GrilleComplete();
    }

    @Test
    @DisplayName("Devrait créer une étape avec 3 propositions")
    void testCreationEtapeAvec3Propositions() {
        Pictogramme bonneReponse = grid.getStart();

        EtapeScenarioAleatoire etape = new EtapeScenarioAleatoire(bonneReponse, 3, generateur);

        assertNotNull(etape);
        assertNotNull(etape.getQuestion());
        assertNotNull(etape.getQuestionString());
        assertFalse(etape.isEtapeVide());
    }

    @Test
    @DisplayName("Devrait créer une étape avec 4 propositions")
    void testCreationEtapeAvec4Propositions() {
        Pictogramme bonneReponse = grid.getStart();

        EtapeScenarioAleatoire etape = new EtapeScenarioAleatoire(bonneReponse, 4, generateur);

        assertNotNull(etape.getQuestion());
        assertEquals(bonneReponse, etape.getPictogramme());
    }

    @Test
    @DisplayName("Devrait créer une étape avec 5 propositions")
    void testCreationEtapeAvec5Propositions() {
        Pictogramme bonneReponse = grid.getStart();

        EtapeScenarioAleatoire etape = new EtapeScenarioAleatoire(bonneReponse, 5, generateur);

        assertNotNull(etape.getQuestion());
        assertFalse(etape.isEtapeVide());
    }

    @Test
    @DisplayName("Devrait normaliser nbProposition si hors limites (trop petit)")
    void testNormalisationNbPropositionTropPetit() {
        Pictogramme bonneReponse = grid.getStart();

        EtapeScenarioAleatoire etape = new EtapeScenarioAleatoire(bonneReponse, 1, generateur);

        assertNotNull(etape.getQuestion());
        assertNotNull(etape.getQuestionString());
    }

    @Test
    @DisplayName("Devrait normaliser nbProposition si hors limites (trop grand)")
    void testNormalisationNbPropositionTropGrand() {
        Pictogramme bonneReponse = grid.getStart();

        EtapeScenarioAleatoire etape = new EtapeScenarioAleatoire(bonneReponse, 10, generateur);

        assertNotNull(etape.getQuestion());
        assertNotNull(etape.getQuestionString());
    }

    @Test
    @DisplayName("Devrait créer une étape avec question personnalisée")
    void testCreationEtapeAvecQuestionPersonnalisee() {
        Pictogramme bonneReponse = grid.getStart();
        String questionCustom = "Que faites-vous en premier ?";

        EtapeScenarioAleatoire etape = new EtapeScenarioAleatoire(
                bonneReponse, 4, generateur, questionCustom
        );

        assertEquals(questionCustom, etape.getQuestionString());
        assertNotNull(etape.getQuestion());
        assertFalse(etape.isEtapeVide());
    }

    @Test
    @DisplayName("Devrait ajouter le pictogramme au contexte lors de la création")
    void testAjoutAuContexte() {
        Pictogramme bonneReponse = grid.getStart();
        int historiqueAvant = generateur.getHistorique().size();

        new EtapeScenarioAleatoire(bonneReponse, 4, generateur);

        int historiqueApres = generateur.getHistorique().size();
        assertEquals(historiqueAvant + 1, historiqueApres);
    }

    @Test
    @DisplayName("Devrait retourner le bon pictogramme associé")
    void testGetPictogramme() {
        Pictogramme bonneReponse = grid.getAppelSecours();

        EtapeScenarioAleatoire etape = new EtapeScenarioAleatoire(bonneReponse, 4, generateur);

        assertEquals(bonneReponse, etape.getPictogramme());
    }

    @Test
    @DisplayName("Devrait créer plusieurs étapes indépendantes")
    void testCreationEtapesMultiples() {
        Pictogramme picto1 = grid.getStart();
        Pictogramme picto2 = grid.getAppelSecours();

        EtapeScenarioAleatoire etape1 = new EtapeScenarioAleatoire(picto1, 4, generateur);
        EtapeScenarioAleatoire etape2 = new EtapeScenarioAleatoire(picto2, 4, generateur);

        assertNotEquals(etape1.getPictogramme(), etape2.getPictogramme());
        assertNotEquals(etape1.getQuestionString(), etape2.getQuestionString());
    }

    @Test
    @DisplayName("Ne devrait pas être une étape vide avec question normale")
    void testIsEtapeVideAvecQuestion() {
        Pictogramme bonneReponse = grid.getStart();

        EtapeScenarioAleatoire etape = new EtapeScenarioAleatoire(bonneReponse, 4, generateur);

        assertFalse(etape.isEtapeVide());
    }
}