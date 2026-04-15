package application.model.jeu;

import application.Manager;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;


import java.util.ArrayList;
import java.util.HashMap;

import static org.junit.jupiter.api.Assertions.*;

class RevisionGrilleTest {
    RevisionGrille revisionGrille;
    HashMap<String, String> grilleUtilisateurTest;
    ArrayList<String> listeErreurTest;


    @BeforeAll
    static void setUpClass() {
        try {
            Platform.startup(() -> {
                Manager.getInstance(); //initialisation de manager avec le toolKit JavaFX
            });
        } catch (Exception e) {
            /*nothing, javaFX est deja initialisé*/
        }


        RevisionGrille revisionGrille = new RevisionGrille();
        revisionGrille.ajouterReponseUtilisateur("aideADistance", "baliserDanger");
        revisionGrille.ajouterReponseUtilisateur("appelerNumeroUrgence", "appelerNumeroUrgence");
        revisionGrille.ajouterReponseUtilisateur("atmosphereSuffocante", "eloignerVictimeDanger");

        HashMap<String, String> grilleUtilisateurTest = new HashMap<>();
        grilleUtilisateurTest.put("aideADistance", "baliserDanger");
        grilleUtilisateurTest.put("appelerNumeroUrgence", "appelerNumeroUrgence");
        grilleUtilisateurTest.put("atmosphereSuffocante", "eloignerVictimeDanger");

        ArrayList<String> listeErrTest = new ArrayList<>();
        listeErrTest.add("baliserDanger");
        listeErrTest.add("eloignerVictimeDanger");
    }

    @BeforeEach
    void setUp() {
        revisionGrille = new RevisionGrille();
        grilleUtilisateurTest = new HashMap<>();
        listeErreurTest = new ArrayList<>();
    }

    @Test
    void testGetListeErr() {
        assertArrayEquals(revisionGrille.getListeErr().toArray(), listeErreurTest.toArray());
    }
    @Test
    void testGetGrilleUtilisateur() {
        assertEquals(revisionGrille.getGrilleUtilisateur(), grilleUtilisateurTest);
    }

    @Test
    void testComparerAvecReponseJuste() {
        revisionGrille.ajouterReponseUtilisateur("picto1", "picto1");
        revisionGrille.ajouterReponseUtilisateur("picto2", "picto2");

        int erreursBefore = revisionGrille.getNbErreurs();
        revisionGrille.comparer();

        assertEquals(erreursBefore, revisionGrille.getNbErreurs());
        assertEquals(0, revisionGrille.getListeErr().size());
    }

    @Test
    void testComparerAvecReponsesIncorrectes() {

        revisionGrille.ajouterReponseUtilisateur("picto1", "picto2");
        revisionGrille.ajouterReponseUtilisateur("picto2", "picto1");

        revisionGrille.comparer();

        assertEquals(2, revisionGrille.getNbErreurs());
        assertEquals(2, revisionGrille.getListeErr().size());
    }

    @Test
    void testComparerAvecReponsesMixtes() {

        revisionGrille.ajouterReponseUtilisateur("picto1", "picto1");
        revisionGrille.ajouterReponseUtilisateur("picto2", "picto3");

        revisionGrille.comparer();

        assertEquals(1, revisionGrille.getNbErreurs());
        assertEquals(1, revisionGrille.getListeErr().size());
        assertTrue(revisionGrille.getListeErr().contains("picto2"));
    }

    @Test
    void testComparerGrilleVide() {

        revisionGrille.comparer();

        assertEquals(0, revisionGrille.getNbErreurs());
        assertEquals(0, revisionGrille.getListeErr().size());
    }

    @Test
    void testAjouterReponseUtilisateur() {
        revisionGrille.ajouterReponseUtilisateur("victimeBrulure", "proteger");
        assertTrue(revisionGrille.getGrilleUtilisateur().containsKey("victimeBrulure"));
    }

    @Test
    void testSupprimerReponseUtilisateur() {
        revisionGrille.supprimerReponseUtilisateur("victimeBrulure");
        assertFalse(revisionGrille.getGrilleUtilisateur().containsKey("victimeBrulure"));
    }


    @Test
    void testSaveScore() {
        RevisionGrille revision = new RevisionGrille();
        revisionGrille.setPlayerName("TestPlayer");

        assertDoesNotThrow(() -> revision.saveScore());
    }

    @Test
    void testGameKey() {
        assertEquals("GAMERevisionGrille", RevisionGrille.GAME_KEY);
    }
}