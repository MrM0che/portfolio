package application.model.jeu;

import application.Manager;
import application.model.jeuUtils.Question;
import javafx.application.Platform;
import javafx.util.Pair;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.Test;

import java.util.ArrayList;

import static org.junit.jupiter.api.Assertions.*;

class QCMTest {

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
    void testConstructeur() {
        QCM qcm = new QCM();
        assertNotNull(qcm);
        assertEquals(0, qcm.getNbErreurs());
        assertEquals(0, qcm.getNbQuestion());
    }

    @Test
    void testAskQuestionPremiere() {
        QCM qcm = new QCM();
        Question question = qcm.askQuestion();
        assertNotNull(question);
    }

    @Test
    void testAskQuestionApresDixQuestions() {
        QCM qcm = new QCM();

        // Répondre aux 10 questions
        for (int i = 0; i < QCM.NOMBRE_QUESTION; i++) {
            Question q = qcm.askQuestion();
            qcm.answerQuestion("reponse");
        }

        // La 11ème question doit retourner null
        Question question = qcm.askQuestion();
        assertNull(question);
    }

    @Test
    void testAnswerQuestion() {
        QCM qcm = new QCM();
        Question question = qcm.askQuestion();

        int nbQuestionsBefore = qcm.getNbQuestion();
        qcm.answerQuestion("test");
        int nbQuestionsAfter = qcm.getNbQuestion();

        assertEquals(nbQuestionsBefore + 1, nbQuestionsAfter);
    }

    @Test
    void testComparerAvecBonneReponse() {
        QCM qcm = new QCM();
        Question question = qcm.askQuestion();

        String bonneReponse = question.getReponse().getBouton().getId();
        int erreursBefore = qcm.getNbErreurs();

        qcm.answerQuestion(bonneReponse);

        assertEquals(erreursBefore, qcm.getNbErreurs());
    }

    @Test
    void testComparerAvecMauvaiseReponse() {
        QCM qcm = new QCM();
        Question question = qcm.askQuestion();

        String bonneReponse = question.getReponse().getBouton().getId();
        int erreursBefore = qcm.getNbErreurs();

        // Répondre avec une mauvaise réponse
        qcm.answerQuestion(bonneReponse + "_mauvais");

        assertEquals(erreursBefore + 1, qcm.getNbErreurs());
    }

    @Test
    void testGetErreurUtilisateur() {
        QCM qcm = new QCM();
        ArrayList<Pair<Integer, Pair<String, String>>> erreurs = qcm.getErreurUtilisateur();

        assertNotNull(erreurs);
        assertEquals(0, erreurs.size());
    }

    @Test
    void testGetErreurUtilisateurApresErreur() {
        QCM qcm = new QCM();
        Question question = qcm.askQuestion();

        qcm.answerQuestion("mauvaise_reponse");

        ArrayList<Pair<Integer, Pair<String, String>>> erreurs = qcm.getErreurUtilisateur();
        assertTrue(erreurs.size() > 0);
    }

    @Test
    void testGetNbQuestion() {
        QCM qcm = new QCM();
        assertEquals(0, qcm.getNbQuestion());

        qcm.answerQuestion("test");
        assertEquals(1, qcm.getNbQuestion());
    }

    @Test
    void testSetType() {
        QCM.setType("Type1");
        assertEquals("Type1", QCM.getType());
    }

    @Test
    void testGetType() {
        QCM.setType("Type2");
        String type = QCM.getType();
        assertEquals("Type2", type);
    }

    @Test
    void testSaveScore() {
        QCM qcm = new QCM();
        qcm.setPlayerName("TestPlayer");

        // Test que la méthode ne lance pas d'exception
        assertDoesNotThrow(() -> qcm.saveScore());
    }

    @Test
    void testNombreProposition() {
        assertEquals(4, QCM.NOMBRE_PROPOSITION);
    }

    @Test
    void testNombreQuestion() {
        assertEquals(10, QCM.NOMBRE_QUESTION);
    }
}