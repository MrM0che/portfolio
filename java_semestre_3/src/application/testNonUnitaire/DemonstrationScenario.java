package application.testNonUnitaire;
//package application.demo;

import application.model.jeuUtils.*;
import application.model.pictogramme.Pictogramme;
import javafx.application.Platform;

/**
 * Démonstration détaillée du fonctionnement de ScenarioPasAPas
 */
public class DemonstrationScenario {

    public static void main(String[] args) {
        Platform.startup(() -> {});
        System.out.println("=== DÉMONSTRATION DE ScenarioPasAPas ===\n");

        // 1. CRÉATION DU SCÉNARIO
        System.out.println("1. Création d'un nouveau scénario aléatoire...\n");
        ScenarioPasAPas scenario = new ScenarioPasAPas();

        // 2. AFFICHAGE DE L'INTRODUCTION
        System.out.println("2. Introduction du scénario :");
        System.out.println("   " + scenario.getIntroduction());
        System.out.println();

        // 3. INFORMATIONS SUR LE SCÉNARIO
        System.out.println("3. Informations générales :");
        System.out.println("   - Nombre d'étapes : " + scenario.getNbEtape());
        System.out.println("   - Ordre attendu des pictogrammes :");
        for (int i = 0; i < scenario.getOrdreAttendu().size(); i++) {
            Pictogramme p = scenario.getOrdreAttendu().get(i);
            System.out.println("     " + (i+1) + ". " + p.getNom());
        }
        System.out.println();

        // 4. DÉROULEMENT DÉTAILLÉ DES ÉTAPES
        System.out.println("4. Déroulement détaillé de chaque étape :\n");

        for (int i = 0; i < scenario.getNbEtape(); i++) {
            EtapeScenarioAleatoire etape = scenario.getEtape(i);

            System.out.println("   ╔═══════════════════════════════════════════════════════════════");
            System.out.println("   ║ ÉTAPE " + (i+1) + " / " + scenario.getNbEtape());
            System.out.println("   ╠═══════════════════════════════════════════════════════════════");
            System.out.println("   ║");
            System.out.println("   ║  DESCRIPTION CONTEXTUELLE :");
            System.out.println("   ║    " + etape.getQuestionString());
            System.out.println("   ║");
            System.out.println("   ║  QUESTION :");
            System.out.println("   ║    Quel pictogramme choisir ?");
            System.out.println("   ║");
            System.out.println("   ║  PROPOSITIONS DE RÉPONSE :");


            char lettre = 'A';
            if (!etape.isEtapeVide()) {
                Question question = etape.getQuestion();
                for (Pictogramme prop : question.getPropositions()) {
                    boolean estBonneReponse = prop.equals(question.getReponse());
                    String marqueur = estBonneReponse ? " ✓ (Bonne réponse)" : "";
                    System.out.println("   ║    " + lettre + ") " + prop.getNom() + marqueur);
                    lettre++;
                }
            } else {
                System.out.println("   ║    Etape vide");
            }

            System.out.println("   ║");
            System.out.println("   ╚═══════════════════════════════════════════════════════════════");
            System.out.println();
        }
        System.out.println("---Historique de contexte---");
        for (String key :scenario.getDialogue().getHistorique()){
            System.out.println(key);
        }

        // 5. EXEMPLE DE GÉNÉRATION DE PLUSIEURS SCÉNARIOS
        System.out.println("\n5. Génération de 3 scénarios différents pour montrer la variabilité :\n");

        for (int s = 1; s <= 3; s++) {
            ScenarioPasAPas autreScenario = new ScenarioPasAPas();
            System.out.println("   Scénario #" + s + " :");
            System.out.println("   - " + autreScenario.getNbEtape() + " étapes");
            System.out.println("   - Séquence : ");
            for (Pictogramme p : autreScenario.getOrdreAttendu()) {
                System.out.println("     → " + p.getNom());
            }
            System.out.println();
        }

        // 6. EXPLICATION DU CONTEXTE
        System.out.println("\n6. Explication du système de contexte :");
        System.out.println("   Le GenerateurDialogue garde en mémoire les pictogrammes précédents.");
        System.out.println("   Exemple d'évolution du contexte pour notre scénario :\n");

        demonstrerEvolutionContexte(scenario);
    }

    /**
     * Démontre comment le contexte évolue au fil des étapes
     */
    private static void demonstrerEvolutionContexte(ScenarioPasAPas scenario) {
        System.out.println("   Historique du contexte :");
        System.out.println("   ┌─────────────────────────────────────────────────────────────");

        StringBuilder contexteActuel = new StringBuilder();
        for (int i = 0; i < scenario.getOrdreAttendu().size(); i++) {
            Pictogramme p = scenario.getOrdreAttendu().get(i);
            EtapeScenarioAleatoire etape = scenario.getEtape(i);

            if (i > 0) {
                contexteActuel.append(" → ");
            }
            contexteActuel.append(p.getNom());

            System.out.println("   │ Après étape " + (i+1) + " :");
            System.out.println("   │   Contexte : [" + contexteActuel + "]");
            System.out.println("   │   Description générée : \"" +
                    etape.getQuestionString().substring(0, Math.min(50, etape.getQuestionString().length())) + "...\"");
            System.out.println("   │");
        }

        System.out.println("   └─────────────────────────────────────────────────────────────");
    }

    /**
     * Simule une partie complète avec validation des réponses
     */
    public static void simulerPartieComplete() {
        System.out.println("\n\n=== SIMULATION D'UNE PARTIE COMPLÈTE ===\n");

        ScenarioPasAPas scenario = new ScenarioPasAPas();
        int score = 0;

        System.out.println(scenario.getIntroduction());
        System.out.println();

        for (int i = 0; i < scenario.getNbEtape(); i++) {
            EtapeScenarioAleatoire etape = scenario.getEtape(i);

            System.out.println("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
            System.out.println("Question " + (i+1) + " / " + scenario.getNbEtape());
            System.out.println("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
            System.out.println();
            System.out.println(etape.getQuestionString());
            System.out.println();
            System.out.println("Que faites-vous ?");

            Question question = etape.getQuestion();
            char lettre = 'A';
            for (Pictogramme prop : question.getPropositions()) {
                System.out.println("  " + lettre + ") " + prop.getNom());
                lettre++;
            }

            // Simulation : on choisit toujours la bonne réponse
            System.out.println();
            System.out.println(">>> Vous choisissez : " + question.getReponse().getNom());
            System.out.println("✓ Correct !");
            score++;
            System.out.println();
        }

        System.out.println("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        System.out.println("FIN DU SCÉNARIO");
        System.out.println("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        System.out.println("Score : " + score + " / " + scenario.getNbEtape());
        System.out.println("Bravo ! Vous avez géré la situation correctement.");
    }

    /**
     * Montre la différence avec et sans contexte
     */
    public static void demonstrerImpactContexte() {
        System.out.println("\n\n=== IMPACT DU CONTEXTE SUR LES DESCRIPTIONS ===\n");

        System.out.println("Exemple : Le pictogramme 'cesserDanger' change selon le danger :\n");

        // Cas 1 : Après danger mécanique
        System.out.println("1. Si le danger était MÉCANIQUE :");
        System.out.println("   → \"Vous arrêtez immédiatement la machine\"\n");

        // Cas 2 : Après danger électrique
        System.out.println("2. Si le danger était ÉLECTRIQUE :");
        System.out.println("   → \"Vous coupez le courant au disjoncteur\"\n");

        // Cas 3 : Après danger chimique
        System.out.println("3. Si le danger était CHIMIQUE :");
        System.out.println("   → \"Vous arrêtez la fuite du produit chimique\"\n");

        System.out.println("Le même pictogramme = 3 descriptions différentes selon le contexte !");
        System.out.println("Cela rend l'expérience beaucoup plus immersive et cohérente.");
    }
}