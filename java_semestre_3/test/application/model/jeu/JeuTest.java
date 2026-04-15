package application.model.jeu;

import application.Manager;
import application.model.chronometre.Chronometre;
import application.model.score.GestionScoreGlobal;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.*;

class JeuTest {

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

    // Classe concrète pour tester la classe abstraite Jeu
    private static class JeuConcret extends Jeu {
        @Override
        public void comparer() {
            // Implémentation simple pour les tests
        }

        @Override
        public void saveScore() {
            // Implémentation simple pour les tests
        }
    }

    @Test
    void testGetNom() {
        JeuConcret jeu = new JeuConcret();
        jeu.setNom("Test Mode");
        assertEquals("Test Mode", jeu.getNom());
    }

    @Test
    void testGetDescription() {
        JeuConcret jeu = new JeuConcret();
        jeu.setDescription("Description test");
        assertEquals("Description test", jeu.getDescription());
    }

    @Test
    void testGetObjectif() {
        JeuConcret jeu = new JeuConcret();
        jeu.setObjectif("Objectif test");
        assertEquals("Objectif test", jeu.getObjectif());
    }

    @Test
    void testGetNbErreurs() {
        JeuConcret jeu = new JeuConcret();
        assertEquals(0, jeu.getNbErreurs());
    }

    @Test
    void testGetScoreManager() {
        JeuConcret jeu = new JeuConcret();
        assertNotNull(jeu.getScoreManager());
    }

    @Test
    void testGetChronometre() {
        JeuConcret jeu = new JeuConcret();
        Chronometre chrono = jeu.getChronometre();
        assertNotNull(chrono);
    }

    @Test
    void testGetPlayerName() {
        JeuConcret jeu = new JeuConcret();
        jeu.setPlayerName("Alice");
        assertEquals("Alice", jeu.getPlayerName());
    }

    @Test
    void testFinDePartie() {
        JeuConcret jeu = new JeuConcret();
        Chronometre chrono = jeu.getChronometre();

        chrono.demarrer();
        assertTrue(chrono.isEnMarche());

        jeu.finDePartie();
        assertFalse(chrono.isEnMarche());
    }

    @Test
    void testFinDePartieAvecChronoDejaEnPause() {
        JeuConcret jeu = new JeuConcret();
        Chronometre chrono = jeu.getChronometre();

        // Chrono déjà en pause
        assertFalse(chrono.isEnMarche());

        jeu.finDePartie();
        assertFalse(chrono.isEnMarche());
    }
}
