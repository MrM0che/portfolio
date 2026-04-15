package application.model.score;

import application.Manager;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;

import java.lang.reflect.Constructor;
import java.lang.reflect.Field;
import java.time.Duration;

import static org.junit.jupiter.api.Assertions.*;

class GestionScoreGlobalTest {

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
    void resetSingleton() throws Exception {
        // Réinitialiser le singleton pour chaque test en utilisant la reflection
        Field instanceField = GestionScoreGlobal.class.getDeclaredField("instance");
        instanceField.setAccessible(true);

        // Créer une nouvelle instance via le constructeur privé
        Constructor<GestionScoreGlobal> constructor = GestionScoreGlobal.class.getDeclaredConstructor();
        constructor.setAccessible(true);
        GestionScoreGlobal newInstance = constructor.newInstance();

        instanceField.set(null, newInstance);
    }

    @Test
    void testGetInstance() {
        GestionScoreGlobal instance1 = GestionScoreGlobal.getInstance();
        GestionScoreGlobal instance2 = GestionScoreGlobal.getInstance();

        assertNotNull(instance1);
        assertSame(instance1, instance2);
    }

    @Test
    void testNewScoreNouvelleEntree() {
        GestionScoreGlobal gestion = GestionScoreGlobal.getInstance();
        Duration temps = Duration.ofMinutes(5);

        gestion.newScore("mode1", 3, temps, "Alice");

        assertTrue(gestion.hasScore("mode1"));
    }

    @Test
    void testNewScoreEntreeExistante() {
        GestionScoreGlobal gestion = GestionScoreGlobal.getInstance();
        Duration temps1 = Duration.ofMinutes(10);
        Duration temps2 = Duration.ofMinutes(5);

        gestion.newScore("mode1", 5, temps1, "Alice");
        gestion.newScore("mode1", 3, temps2, "Bob");

        assertTrue(gestion.hasScore("mode1"));
    }

    @Test
    void testHasScoreAvecCleExistante() {
        GestionScoreGlobal gestion = GestionScoreGlobal.getInstance();
        Duration temps = Duration.ofMinutes(5);

        gestion.newScore("mode1", 3, temps, "Alice");

        assertTrue(gestion.hasScore("mode1"));
    }

    @Test
    void testHasScoreAvecCleInexistante() {
        GestionScoreGlobal gestion = GestionScoreGlobal.getInstance();

        assertFalse(gestion.hasScore("modeInexistant"));
    }

    @Test
    void testGetScoreAvecCleExistante() {
        GestionScoreGlobal gestion = GestionScoreGlobal.getInstance();
        Duration temps = Duration.ofMinutes(5);

        gestion.newScore("mode1", 3, temps, "Alice");
        GestionScore score = gestion.getScore("mode1");

        assertNotNull(score);
    }

    @Test
    void testGetScoreAvecCleInexistante() {
        GestionScoreGlobal gestion = GestionScoreGlobal.getInstance();

        GestionScore score = gestion.getScore("modeInexistant");

        assertNull(score);
    }

    @Test
    void testFuseGestionScoreAvecNouvellesCles() throws Exception {
        GestionScoreGlobal gestion1 = GestionScoreGlobal.getInstance();

        // Créer une seconde instance pour simuler une fusion
        Constructor<GestionScoreGlobal> constructor = GestionScoreGlobal.class.getDeclaredConstructor();
        constructor.setAccessible(true);
        GestionScoreGlobal gestion2 = constructor.newInstance();

        Duration temps = Duration.ofMinutes(5);
        gestion1.newScore("mode1", 3, temps, "Alice");
        gestion2.newScore("mode2", 4, temps, "Bob");

        gestion1.fuseGestionScore(gestion2);

        assertTrue(gestion1.hasScore("mode1"));
        assertTrue(gestion1.hasScore("mode2"));
    }

    @Test
    void testFuseGestionScoreAvecClesIdentiques() throws Exception {
        GestionScoreGlobal gestion1 = GestionScoreGlobal.getInstance();

        Constructor<GestionScoreGlobal> constructor = GestionScoreGlobal.class.getDeclaredConstructor();
        constructor.setAccessible(true);
        GestionScoreGlobal gestion2 = constructor.newInstance();

        Duration temps1 = Duration.ofMinutes(10);
        Duration temps2 = Duration.ofMinutes(5);

        gestion1.newScore("mode1", 5, temps1, "Alice");
        gestion2.newScore("mode1", 3, temps2, "Bob");

        gestion1.fuseGestionScore(gestion2);

        assertTrue(gestion1.hasScore("mode1"));
        assertNotNull(gestion1.getScore("mode1"));
    }

    @Test
    void testFuseGestionScoreAvecScoresIdentiques() throws Exception {
        GestionScoreGlobal gestion1 = GestionScoreGlobal.getInstance();

        Constructor<GestionScoreGlobal> constructor = GestionScoreGlobal.class.getDeclaredConstructor();
        constructor.setAccessible(true);
        GestionScoreGlobal gestion2 = constructor.newInstance();

        Duration temps = Duration.ofMinutes(5);

        gestion1.newScore("mode1", 3, temps, "Alice");
        gestion2.newScore("mode1", 3, temps, "Alice");

        gestion1.fuseGestionScore(gestion2);

        assertTrue(gestion1.hasScore("mode1"));
    }

    @Test
    void testFuseGestionScoreVide() throws Exception {
        GestionScoreGlobal gestion1 = GestionScoreGlobal.getInstance();

        Constructor<GestionScoreGlobal> constructor = GestionScoreGlobal.class.getDeclaredConstructor();
        constructor.setAccessible(true);
        GestionScoreGlobal gestion2 = constructor.newInstance();

        Duration temps = Duration.ofMinutes(5);
        gestion1.newScore("mode1", 3, temps, "Alice");

        gestion1.fuseGestionScore(gestion2);

        assertTrue(gestion1.hasScore("mode1"));
    }
}