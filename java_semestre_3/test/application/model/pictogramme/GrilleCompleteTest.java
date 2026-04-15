package application.model.pictogramme;

import application.Manager;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.DisplayName;

import java.util.ArrayList;

import static org.junit.jupiter.api.Assertions.*;

class GrilleCompleteTest {

    private GrilleComplete grille;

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
        grille = new GrilleComplete();
    }

    @Test
    @DisplayName("getDanger devrait contenir 4 types de dangers")
    void testGetDangerTaille() {
        ArrayList<Pictogramme> dangers = grille.getDanger();

        assertEquals(4, dangers.size());
    }

    @Test
    @DisplayName("getPreventionDanger devrait contenir 3 types de prévention")
    void testGetPreventionDangerTaille() {
        ArrayList<Pictogramme> preventions = grille.getPreventionDanger();

        assertEquals(3, preventions.size());
    }

    @Test
    @DisplayName("getAfflictionsUrgentes devrait contenir 2 afflictions")
    void testGetAfflictionsUrgentesTaille() {
        ArrayList<Pictogramme> urgentes = grille.getAfflictionsUrgentes();

        assertEquals(2, urgentes.size());
    }

    @Test
    @DisplayName("getAfflictionsConscientes devrait contenir 3 afflictions")
    void testGetAfflictionsConscientesTaille() {
        ArrayList<Pictogramme> conscientes = grille.getAfflictionsConscientes();

        assertEquals(3, conscientes.size());
    }

    @Test
    @DisplayName("getAfflictionsInconscientes devrait contenir 2 afflictions")
    void testGetAfflictionsInconscientesTaille() {
        ArrayList<Pictogramme> inconscientes = grille.getAfflictionsInconscientes();

        assertEquals(2, inconscientes.size());
    }

    @Test
    @DisplayName("getEtape1 devrait contenir start, dangers et préventions")
    void testGetEtape1() {
        ArrayList<Pictogramme> etape1 = grille.getEtape1();

        assertTrue(etape1.contains(grille.getStart()));
        assertEquals(8, etape1.size());
    }

    @Test
    @DisplayName("getEtape2 devrait contenir toutes les afflictions et états")
    void testGetEtape2() {
        ArrayList<Pictogramme> etape2 = grille.getEtape2();

        assertTrue(etape2.contains(grille.getExaminerVictime()));
        assertTrue(etape2.contains(grille.getVictimeConsciente()));
        assertTrue(etape2.contains(grille.getVictimeInconsciente()));
    }

    @Test
    @DisplayName("getEtape3 devrait contenir exactement 2 éléments")
    void testGetEtape3() {
        ArrayList<Pictogramme> etape3 = grille.getEtape3();

        assertEquals(2, etape3.size());
        assertTrue(etape3.contains(grille.getAppelSecours()));
        assertTrue(etape3.contains(grille.getGuidageSecouristes()));
    }

    @Test
    @DisplayName("haveTraitementAfflictions devrait retourner true pour une affliction avec traitement")
    void testHaveTraitementAfflictionsTrue() {
        Pictogramme saignement = grille.getAfflictionsUrgentes().get(0);

        assertTrue(grille.haveTraitementAfflictions(saignement));
    }

    @Test
    @DisplayName("getTraitementOfAfflictions devrait retourner un traitement pour une affliction")
    void testGetTraitementOfAfflictions() {
        Pictogramme saignement = grille.getAfflictionsUrgentes().get(0);
        Pictogramme traitement = grille.getTraitementOfAfflictions(saignement);

        assertNotNull(traitement);
    }

    @Test
    @DisplayName("Toutes les afflictions urgentes devraient avoir un traitement")
    void testToutesAfflictionsUrgentesOntTraitement() {
        ArrayList<Pictogramme> urgentes = grille.getAfflictionsUrgentes();

        for (Pictogramme affliction : urgentes) {
            assertTrue(grille.haveTraitementAfflictions(affliction));
            assertNotNull(grille.getTraitementOfAfflictions(affliction));
        }
    }

    @Test
    @DisplayName("Toutes les afflictions conscientes devraient avoir un traitement")
    void testToutesAfflictionsConscientesOntTraitement() {
        ArrayList<Pictogramme> conscientes = grille.getAfflictionsConscientes();

        for (Pictogramme affliction : conscientes) {
            assertTrue(grille.haveTraitementAfflictions(affliction));
        }
    }

    @Test
    @DisplayName("Toutes les afflictions inconscientes devraient avoir un traitement")
    void testToutesAfflictionsInconscientesOntTraitement() {
        ArrayList<Pictogramme> inconscientes = grille.getAfflictionsInconscientes();

        for (Pictogramme affliction : inconscientes) {
            assertTrue(grille.haveTraitementAfflictions(affliction));
        }
    }

    @Test
    @DisplayName("getOtherPictogramme devrait retourner le bon nombre de pictogrammes")
    void testGetOtherPictogrammeTaille() {
        Pictogramme pictoAEviter = grille.getStart();
        int nbPropositions = 4;

        ArrayList<Pictogramme> autres = grille.getOtherPictogramme(pictoAEviter, nbPropositions);

        assertEquals(nbPropositions, autres.size());
    }

    @Test
    @DisplayName("getOtherPictogramme ne devrait pas contenir le pictogramme à éviter")
    void testGetOtherPictogrammeEvite() {
        Pictogramme pictoAEviter = grille.getStart();
        int nbPropositions = 4;

        ArrayList<Pictogramme> autres = grille.getOtherPictogramme(pictoAEviter, nbPropositions);

        assertFalse(autres.contains(pictoAEviter));
    }

    @Test
    @DisplayName("getOtherPictogramme devrait fonctionner avec différents nombres")
    void testGetOtherPictogrammeDifferentsNombres() {
        Pictogramme picto = grille.getStart();

        for (int nb = 1; nb <= 5; nb++) {
            ArrayList<Pictogramme> autres = grille.getOtherPictogramme(picto, nb);

            assertEquals(nb, autres.size());
            assertFalse(autres.contains(picto));
        }
    }
}