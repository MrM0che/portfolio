package application.model.score;

import application.Manager;
import application.utils.Tuple;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.Test;

import java.time.Duration;

import static org.junit.jupiter.api.Assertions.*;

class GestionScoreTest {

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
    void testConstructeurParDefaut() {
        GestionScore gestion = new GestionScore();
        assertNotNull(gestion);
    }

    @Test
    void testConstructeurAvecParametres() {
        Duration temps = Duration.ofMinutes(5);
        GestionScore gestion = new GestionScore(3, temps, "Alice");
        assertNotNull(gestion);
    }

    @Test
    void testConstructeurAvecNombreErreursNegatif() {
        Duration temps = Duration.ofMinutes(5);
        assertThrows(IllegalArgumentException.class, () -> {
            new GestionScore(-1, temps, "Alice");
        });
    }

    @Test
    void testIsScoreUnique() {
        Duration temps = Duration.ofMinutes(5);
        GestionScore gestion = new GestionScore(3, temps, "Alice");
        assertTrue(gestion.isScoreUnique());
    }

    @Test
    void testGetBestScoreTuple() {
        Duration temps = Duration.ofMinutes(5);
        GestionScore gestion = new GestionScore(3, temps, "Alice");
        Tuple<Integer, Duration, String> tuple = gestion.getBestScoreTuple();
        assertNotNull(tuple);
        assertEquals(3, tuple.getFirstObject());
        assertEquals(temps, tuple.getSecondObject());
    }

    @Test
    void testGetBestChronoTuple() {
        Duration temps = Duration.ofMinutes(5);
        GestionScore gestion = new GestionScore(3, temps, "Bob");
        Tuple<Integer, Duration, String> tuple = gestion.getBestChronoTuple();
        assertNotNull(tuple);
        assertEquals(3, tuple.getFirstObject());
        assertEquals(temps, tuple.getSecondObject());
    }

    @Test
    void testNewScoreMeilleur() {
        Duration temps1 = Duration.ofMinutes(10);
        GestionScore gestion = new GestionScore(5, temps1, "Alice");

        Duration temps2 = Duration.ofMinutes(8);
        boolean result = gestion.newScore(3, temps2, "Bob");

        assertTrue(result);
    }

    @Test
    void testNewScorePasMeilleur() {
        Duration temps1 = Duration.ofMinutes(5);
        GestionScore gestion = new GestionScore(3, temps1, "Alice");

        Duration temps2 = Duration.ofMinutes(10);
        boolean result = gestion.newScore(5, temps2, "Bob");

        assertFalse(result);
    }

    @Test
    void testNewScoreMemeScoreMeilleurTemps() {
        Duration temps1 = Duration.ofMinutes(10);
        GestionScore gestion = new GestionScore(5, temps1, "Alice");

        Duration temps2 = Duration.ofMinutes(8);
        boolean result = gestion.newScore(5, temps2, "Bob");

        assertTrue(result);
    }

    @Test
    void testFuseScoresIdentiques() {
        Duration temps = Duration.ofMinutes(5);
        GestionScore gestionA = new GestionScore(3, temps, "Alice");
        GestionScore gestionB = new GestionScore(3, temps, "Alice");

        GestionScore result = GestionScore.fuseScores(gestionA, gestionB);

        assertNotNull(result);
        assertEquals(gestionA, result);
    }

    @Test
    void testFuseScoresBSuperieur() {
        Duration temps1 = Duration.ofMinutes(10);
        GestionScore gestionA = new GestionScore(5, temps1, "Alice");

        Duration temps2 = Duration.ofMinutes(5);
        GestionScore gestionB = new GestionScore(3, temps2, "Bob");

        GestionScore result = GestionScore.fuseScores(gestionA, gestionB);

        assertNotNull(result);
    }

    @Test
    void testFuseScoresASuperieur() {
        Duration temps1 = Duration.ofMinutes(5);
        GestionScore gestionA = new GestionScore(3, temps1, "Alice");

        Duration temps2 = Duration.ofMinutes(10);
        GestionScore gestionB = new GestionScore(5, temps2, "Bob");

        GestionScore result = GestionScore.fuseScores(gestionA, gestionB);

        assertNotNull(result);
    }

    @Test
    void testFuseScoresScoresDifferents() {
        Duration temps1 = Duration.ofMinutes(10);
        GestionScore gestionA = new GestionScore(3, temps1, "Alice");

        Duration temps2 = Duration.ofMinutes(5);
        GestionScore gestionB = new GestionScore(5, temps2, "Bob");

        GestionScore result = GestionScore.fuseScores(gestionA, gestionB);

        assertNotNull(result);
    }

    @Test
    void testEqualsAvecNull() {
        Duration temps = Duration.ofMinutes(5);
        GestionScore gestion = new GestionScore(3, temps, "Alice");

        assertFalse(gestion.equals(null));
    }

    @Test
    void testEqualsAvecMemeObjet() {
        Duration temps = Duration.ofMinutes(5);
        GestionScore gestion = new GestionScore(3, temps, "Alice");

        assertTrue(gestion.equals(gestion));
    }

    @Test
    void testEqualsAvecObjetsDifferents() {
        Duration temps1 = Duration.ofMinutes(5);
        GestionScore gestion1 = new GestionScore(3, temps1, "Alice");

        Duration temps2 = Duration.ofMinutes(10);
        GestionScore gestion2 = new GestionScore(5, temps2, "Bob");

        assertFalse(gestion1.equals(gestion2));
    }

    @Test
    void testEqualsAvecClasseDifferente() {
        Duration temps = Duration.ofMinutes(5);
        GestionScore gestion = new GestionScore(3, temps, "Alice");

        assertFalse(gestion.equals("pas un GestionScore"));
    }
}