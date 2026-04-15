package application.model.chronometre;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;

import java.time.Duration;

import static org.junit.jupiter.api.Assertions.*;

/**
 * Classe de test unitaire JUnit permettant de tester la classe application.model.chronometre.Chronometre
 */
class ChronometreTest {
    static Chronometre chronos;
    Duration duree = Duration.ZERO;

    @BeforeEach()
    void setUp() {
        chronos = new Chronometre();
    }


    @Test
    void testGetDureeEcoulee() {
        assertEquals(duree, chronos.getDureeEcoulee());
    }

    /** Test si isEnMarche detecte la pause*/
    @Test
    void testIsEnMarchePause() {
        assertFalse(chronos.isEnMarche());
    }
    @Test
    void testDemarrer() {
        chronos.demarrer();
        assertTrue(chronos.isEnMarche());
    }

    @Test
    void testIsEnMarche() {
        chronos.demarrer();
        assertTrue(chronos.isEnMarche());
    }

    @Test
    void testPause() {
        chronos.demarrer();
        chronos.pause();
        assertFalse(chronos.isEnMarche());
    }

    @Test
    void testArreter() {
        chronos.demarrer();
        chronos.arreter();
        assertFalse(chronos.isEnMarche());
        assertEquals(duree, chronos.getDureeEcoulee());
    }

    @Test
    void testGetDureeFormat() {
        assertEquals("00:00:00", chronos.getDureeFormat());
    }
}