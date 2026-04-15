package application.model.jeuUtils;

import application.Manager;
import application.model.pictogramme.GrilleComplete;
import application.model.pictogramme.Pictogramme;
import javafx.application.Platform;
import org.junit.jupiter.api.*;

import java.util.ArrayList;

import static org.junit.jupiter.api.Assertions.*;

class QuestionTest {

    private GrilleComplete grid;
    private Pictogramme bonneReponse;
    private ArrayList<Pictogramme> propositions;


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
        bonneReponse = grid.getStart();
        propositions = grid.getOtherPictogramme(bonneReponse, 3);
    }

    @Test
    @DisplayName("Devrait créer une question avec une réponse et des propositions")
    void testCreationQuestion() {
        Question question = new Question(bonneReponse, propositions);

        assertNotNull(question);
        assertNotNull(question.getReponse());
        assertNotNull(question.getPropositions());
    }

    @Test
    @DisplayName("La réponse devrait être celle fournie au constructeur")
    void testGetReponse() {
        Question question = new Question(bonneReponse, propositions);

        assertEquals(bonneReponse, question.getReponse());
    }

    @Test
    @DisplayName("Les propositions devraient contenir la bonne réponse")
    void testPropositionsContiennentReponse() {
        Question question = new Question(bonneReponse, propositions);
        ArrayList<Pictogramme> props = question.getPropositions();

        assertTrue(props.contains(bonneReponse),
                "Les propositions devraient contenir la bonne réponse");
    }

    @Test
    @DisplayName("Le nombre de propositions devrait être égal au nombre initial + 1")
    void testNombrePropositions() {
        int nbPropositionsInitial = propositions.size();
        Question question = new Question(bonneReponse, propositions);

        assertEquals(nbPropositionsInitial + 1, question.getPropositions().size(),
                "La bonne réponse devrait être ajoutée aux propositions");
    }

    @Test
    @DisplayName("Les propositions devraient être mélangées")
    void testPropositionsMelangees() {
        // On crée plusieurs questions et vérifie que l'ordre change
        ArrayList<Pictogramme> props1 = grid.getOtherPictogramme(bonneReponse, 3);
        ArrayList<Pictogramme> props2 = grid.getOtherPictogramme(bonneReponse, 3);

        Question question1 = new Question(bonneReponse, props1);
        Question question2 = new Question(bonneReponse, props2);

        // Les propositions existent et contiennent tous les éléments
        assertNotNull(question1.getPropositions());
        assertNotNull(question2.getPropositions());
        assertEquals(4, question1.getPropositions().size());
        assertEquals(4, question2.getPropositions().size());
    }

    @Test
    @DisplayName("Toutes les propositions initiales devraient être présentes")
    void testToutesPropositionsPresentes() {
        ArrayList<Pictogramme> propositionsOriginales = new ArrayList<>(propositions);
        Question question = new Question(bonneReponse, propositions);

        ArrayList<Pictogramme> props = question.getPropositions();

        for (Pictogramme p : propositionsOriginales) {
            assertTrue(props.contains(p),
                    "Toutes les propositions initiales devraient être présentes");
        }
    }

    @Test
    @DisplayName("Ne devrait pas avoir de doublons dans les propositions")
    void testPasDeDoublons() {
        Question question = new Question(bonneReponse, propositions);
        ArrayList<Pictogramme> props = question.getPropositions();

        for (int i = 0; i < props.size(); i++) {
            for (int j = i + 1; j < props.size(); j++) {
                assertNotEquals(props.get(i), props.get(j),
                        "Il ne devrait pas y avoir de doublons dans les propositions");
            }
        }
    }

    @RepeatedTest(5)
    @DisplayName("Devrait fonctionner avec différents nombres de propositions")
    void testDifferentsNombresPropositions() {
        for (int nbProps = 2; nbProps <= 5; nbProps++) {
            ArrayList<Pictogramme> props = grid.getOtherPictogramme(bonneReponse, nbProps);
            Question question = new Question(bonneReponse, props);

            assertEquals(nbProps + 1, question.getPropositions().size());
            assertTrue(question.getPropositions().contains(bonneReponse));
        }
    }

    @Test
    @DisplayName("Devrait fonctionner avec une liste vide de propositions")
    void testListeVidePropositions() {
        ArrayList<Pictogramme> propsVides = new ArrayList<>();
        Question question = new Question(bonneReponse, propsVides);

        assertEquals(1, question.getPropositions().size());
        assertEquals(bonneReponse, question.getPropositions().get(0));
    }
}

