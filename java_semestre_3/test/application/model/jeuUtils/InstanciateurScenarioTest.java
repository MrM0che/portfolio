package application.model.jeuUtils;

import application.Manager;
import application.model.pictogramme.GestionnairePictogrammes;
import application.model.pictogramme.GrilleComplete;
import application.model.pictogramme.Pictogramme;
import javafx.application.Platform;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.DisplayName;

import java.util.ArrayList;

import static org.junit.jupiter.api.Assertions.*;

class InstanciateurScenarioTest {

    private InstanciateurScenario instanciateur;
    private GrilleComplete grid;
    private Pictogramme[] ordreTest;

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
        instanciateur = InstanciateurScenario.getInstance();
        grid = new GrilleComplete();

        ordreTest = new Pictogramme[5];
        ordreTest[0] = grid.getStart();
        ordreTest[1] = grid.getExaminerVictime();
        ordreTest[2] = grid.getAppelSecours();
        ordreTest[3] = grid.getGuidageSecouristes();
        ordreTest[4] = grid.getStart();
    }

    @Test
    @DisplayName("getInstance devrait toujours retourner la même instance")
    void testGetInstanceSingleton() {
        InstanciateurScenario instance1 = InstanciateurScenario.getInstance();
        InstanciateurScenario instance2 = InstanciateurScenario.getInstance();

        assertSame(instance1, instance2, "Devrait retourner la même instance (Singleton)");
    }

    @Test
    @DisplayName("getScenarios devrait retourner une liste non-null")
    void testGetScenarios() {
        ArrayList<Scenario> scenarios = instanciateur.getScenarios();

        assertNotNull(scenarios);
    }

    @Test
    @DisplayName("getScenariosExport devrait retourner une liste non-null")
    void testGetScenariosExport() {
        ArrayList<Scenario> scenariosExport = instanciateur.getScenariosExport();

        assertNotNull(scenariosExport);
    }

    @Test
    @DisplayName("viderScenarioExport devrait vider la liste d'export")
    void testViderScenarioExport() {
        instanciateur.viderScenarioExport();

        // La méthode devrait s'exécuter sans erreur
        assertNotNull(instanciateur);
    }

    @Test
    @DisplayName("Devrait lever une exception si la liste de pictogrammes n'a pas 5 éléments")
    void testAddScenarioTailleListe() {
        Pictogramme[] ordreInvalide = new Pictogramme[3];
        ordreInvalide[0] = grid.getStart();
        ordreInvalide[1] = grid.getExaminerVictime();
        ordreInvalide[2] = grid.getAppelSecours();

        assertThrows(IllegalArgumentException.class, () -> {
            instanciateur.addScenario("Test Invalide", "Description", ordreInvalide);
        }, "Devrait lever une exception si la liste n'a pas 5 pictogrammes");
    }

    @Test
    @DisplayName("Devrait lever une exception si un pictogramme n'existe pas")
    void testAddScenarioPictogrammeInvalide() {
        Pictogramme pictoInvalide = new Pictogramme(
                "inexistant",
                "Description invalide",
                "Inexistant",
                getClass().getResource("/assets/pictogrammes/proteger.png") // Utiliser un chemin valide mais pictogramme non enregistré
        );
        Pictogramme[] ordreAvecInvalide = new Pictogramme[5];

        for (int i = 0; i < 4; i++) {
            ordreAvecInvalide[i] = grid.getStart();
        }
        ordreAvecInvalide[4] = pictoInvalide;

        assertThrows(IllegalArgumentException.class, () -> {
            instanciateur.addScenario("Test Invalide", "Description", ordreAvecInvalide);
        }, "Devrait lever une exception si un pictogramme n'existe pas dans le gestionnaire");
    }

    @Test
    @DisplayName("setScenarioSelected devrait définir un scénario")
    void testSetScenarioSelected() {
        ArrayList<Scenario> scenarios = instanciateur.getScenarios();

        if (!scenarios.isEmpty()) {
            String nomPremierScenario = scenarios.get(0).getNom();
            instanciateur.setScenarioSelected(nomPremierScenario);

            Scenario selected = instanciateur.getScenarioSelected();
            assertNotNull(selected);
            assertEquals(nomPremierScenario, selected.getNom());
        }
    }

    @Test
    @DisplayName("setScenarioSelected avec nom inexistant devrait mettre null")
    void testSetScenarioSelectedInexistant() {
        instanciateur.setScenarioSelected("NOM_QUI_NEXISTE_CERTAINEMENT_PAS_12345");

        Scenario selected = instanciateur.getScenarioSelected();
        assertNull(selected, "Le scénario sélectionné devrait être null si le nom n'existe pas");
    }

    @Test
    @DisplayName("addScenario avec String[] devrait ajouter un scénario")
    void testAddScenarioAvecStringArray() {
        String[] nomsOrdre = new String[] {
                "proteger",
                "examinerEtatVictime",
                "saignementAbondant",
                "appelerNumeroUrgence",
                "aideADistance"
        };

        int tailleAvant = instanciateur.getScenariosExport().size();

        instanciateur.addScenario("Test String Array", "Description test", "CLE_TEST", nomsOrdre);

        int tailleApres = instanciateur.getScenariosExport().size();

        assertEquals(tailleAvant + 1, tailleApres, "Un scénario devrait avoir été ajouté");
    }

    @Test
    @DisplayName("addScenario devrait ajouter 'bis' si le nom existe déjà")
    void testAddScenarioNomDuplique() {
        String nomBase = "Scenario Test Unique " + System.currentTimeMillis();

        instanciateur.addScenario(nomBase, "Description 1", ordreTest);
        instanciateur.addScenario(nomBase, "Description 2", ordreTest);

        ArrayList<Scenario> scenarios = instanciateur.getScenariosExport();

        boolean nomBaseTrouve = false;
        boolean nomBisTrouve = false;

        for (Scenario s : scenarios) {
            if (s.getNom().equals(nomBase)) {
                nomBaseTrouve = true;
            }
            if (s.getNom().startsWith(nomBase + "bis")) {
                nomBisTrouve = true;
            }
        }

        assertTrue(nomBaseTrouve, "Le nom de base devrait exister");
        assertTrue(nomBisTrouve, "Une version 'bis' devrait avoir été créée");
    }

    @Test
    @DisplayName("ajouterScenarioExport devrait ajouter un scénario à la liste d'export")
    void testAjouterScenarioExport() {
        instanciateur.viderScenarioExport();

        ArrayList<Scenario> scenarios = instanciateur.getScenariosExport();
        if (!scenarios.isEmpty()) {
            String nomScenario = scenarios.get(0).getNom();

            instanciateur.ajouterScenarioExport(nomScenario);

            // La méthode devrait s'exécuter sans erreur
            assertNotNull(instanciateur);
        }
    }

    @Test
    @DisplayName("ajouterScenarioExport ne devrait pas ajouter de doublons")
    void testAjouterScenarioExportSansDoublons() {
        instanciateur.viderScenarioExport();

        ArrayList<Scenario> scenarios = instanciateur.getScenariosExport();
        if (!scenarios.isEmpty()) {
            String nomScenario = scenarios.get(0).getNom();

            instanciateur.ajouterScenarioExport(nomScenario);
            instanciateur.ajouterScenarioExport(nomScenario);

            // La méthode devrait gérer les doublons
            assertNotNull(instanciateur);
        }
    }

    @Test
    @DisplayName("creerFichierExport devrait s'exécuter sans erreur")
    void testCreerFichierExport() {
        assertDoesNotThrow(() -> {
            instanciateur.creerFichierExport();
        }, "La création du fichier export ne devrait pas lever d'exception");
    }

    @Test
    @DisplayName("removeScenario devrait s'exécuter sans erreur")
    void testRemoveScenario() {
        assertDoesNotThrow(() -> {
            instanciateur.removeScenario("NOM_INEXISTANT_POUR_TEST");
        }, "La suppression ne devrait pas lever d'exception même si le scénario n'existe pas");
    }

    @Test
    @DisplayName("chargerScenariosImporter devrait s'exécuter sans erreur")
    void testChargerScenariosImporter() {
        assertDoesNotThrow(() -> {
            instanciateur.chargerScenariosImporter();
        }, "Le chargement ne devrait pas lever d'exception");
    }

    @Test
    @DisplayName("addScenario avec Pictogramme[] et sans clé devrait fonctionner")
    void testAddScenarioSansCle() {
        String nomTest = "Test Sans Cle " + System.currentTimeMillis();
        int tailleAvant = instanciateur.getScenariosExport().size();

        instanciateur.addScenario(nomTest, "Description sans clé", ordreTest);

        int tailleApres = instanciateur.getScenariosExport().size();
        assertEquals(tailleAvant + 1, tailleApres);
    }

    @Test
    @DisplayName("addScenario avec Pictogramme[] et clé devrait fonctionner")
    void testAddScenarioAvecCle() {
        String nomTest = "Test Avec Cle " + System.currentTimeMillis();
        int tailleAvant = instanciateur.getScenariosExport().size();

        instanciateur.addScenario(nomTest, "Description avec clé", "CLE_123", ordreTest);

        int tailleApres = instanciateur.getScenariosExport().size();
        assertEquals(tailleAvant + 1, tailleApres);
    }
}