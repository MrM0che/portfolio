package application.model.jeuUtils;

import application.model.pictogramme.GrilleComplete;
import application.model.pictogramme.Pictogramme;

import java.util.ArrayList;
import java.util.Random;

/**
 * Scenario pas à pas etant généré aléatoirement à l'instanciation
 */
public class ScenarioPasAPas {
    private Random random = new Random();
    private GrilleComplete grid =  new GrilleComplete();
    private ArrayList<EtapeScenarioAleatoire> etapes;
    private String introduction;
    private GenerateurDialogue dialogue;

    public ScenarioPasAPas(){
        etapes = new ArrayList<>();
        dialogue = new GenerateurDialogue();

        /*Introduction : quelle danger à frappé la victime*/
        GenerateurDialogueKey dangerKey = GenerateurDialogueKey.DANGER_AUCUN;//init pour compilateur
        switch (random.nextInt(5)){
            case 0 ->{/*(assignation deja faite) dangerKey = GenerateurDialogueKey.DANGER_AUCUN*/}
            case 1->dangerKey = GenerateurDialogueKey.DANGER_CHIMIQUE;
            case 2->dangerKey = GenerateurDialogueKey.DANGER_MECANIQUE;
            case 3->dangerKey = GenerateurDialogueKey.DANGER_ELECTRIQUE;
            case 4->dangerKey = GenerateurDialogueKey.DANGER_ATMOSPHERE;
            default -> {/*nothing*/}
        }
        dialogue.ajouterAuContexte(dangerKey);

        /*Si un danger existe alors determiner son niveau de prevention*/
        Pictogramme pictoPrevention = null;
        if(dangerKey != GenerateurDialogueKey.DANGER_AUCUN){
            switch (random.nextInt(3)){
                case 0 -> {
                    dialogue.ajouterAuContexte(GenerateurDialogueKey.DANGER_STOPABLE);
                    pictoPrevention = grid.getPreventionDanger().get(0);
                }
                case 1 -> {
                    dialogue.ajouterAuContexte(GenerateurDialogueKey.DANGER_BALISABLE);
                    pictoPrevention = grid.getPreventionDanger().get(1);
                }
                case 2 -> {
                    dialogue.ajouterAuContexte(GenerateurDialogueKey.DANGER_EVACUABLE);
                    pictoPrevention = grid.getPreventionDanger().get(2);
                }
            }
        }

        //ETAPE 0 : INTRODUCTION
        introduction = dialogue.getIntro();

        /*ETAPE 1 : question d'ouverture -> reponse = proteger */
        etapes.add(new EtapeScenarioAleatoire(grid.getStart(),4,dialogue));
        if (dangerKey != GenerateurDialogueKey.DANGER_AUCUN) { /*si danger present demander la prevention du danger (contexte deja préparé)*/
            /*question sur la prevention du danger*/
            etapes.add(new EtapeScenarioAleatoire(pictoPrevention,4, dialogue, "Que faite vous en suite?"));
        }
        /*etape de transition vers l'etape 2*/
        etapes.add(new EtapeScenarioAleatoire(grid.getExaminerVictime(),4,dialogue));


        /*ETAPE 2 : inspecter une affliction urgente*/
        Pictogramme afflictionUrgenteAcheck;
        if(dangerKey == GenerateurDialogueKey.DANGER_ATMOSPHERE){
            dialogue.ajouterAuContexte(GenerateurDialogueKey.FIRST_CHECK_CHOCKING);
            afflictionUrgenteAcheck = grid.getAfflictionsUrgentes().get(1);
        } else {
            dialogue.ajouterAuContexte(GenerateurDialogueKey.FIRST_CHECK_BLEEDING);
            afflictionUrgenteAcheck = grid.getAfflictionsUrgentes().get(0);
        }
        etapes.add(new EtapeScenarioAleatoire(afflictionUrgenteAcheck,4,dialogue));
        dialogue.removeLast();//supprime l'affliction à check afin de ne pas la confondre avec l'affliction réel
        dialogue.ajouterAuContexte(GenerateurDialogueKey.FIRST_CHECK_DONE);

        /*definir la veritable affliction*/
        Pictogramme afflictionReel;
        int etatVictimeCode = random.nextInt(3);//de 0 à 2
        if(etatVictimeCode == 0){
            /*affliction urgente*/
            afflictionReel = grid.getAfflictionsUrgentes().get(random.nextInt(
                                                    grid.getAfflictionsUrgentes().size()));
        } else if(etatVictimeCode == 1) {
            /*la victime est inconsciente*/
            dialogue.ajouterAuContexte(GenerateurDialogueKey.VICTIME_INCONSCIENTE);
            afflictionReel = grid.getAfflictionsInconscientes().get(random.nextInt(
                                                        grid.getAfflictionsInconscientes().size()));
        } else {
            /*la victime est consciente*/
            dialogue.ajouterAuContexte(GenerateurDialogueKey.VICTIME_CONSCIENTE);
            afflictionReel = grid.getAfflictionsConscientes().get(random.nextInt(
                                grid.getAfflictionsConscientes().size()));
        }
        dialogue.ajouterAuContexte(afflictionReel);

        /*ajouter l'appel au secours avant le traitement de la victime*/

        /*ETAPE 3 : appel secours*/
        etapes.add(new EtapeScenarioAleatoire(grid.getAppelSecours(),4,dialogue));

        /*ETAPE 4 : traitement de l'affliction de la victime*/
        etapes.add(new EtapeScenarioAleatoire(grid.getTraitementOfAfflictions(afflictionReel),4,dialogue));
        /*ETAPE final : guidage par les secouristes*/
        etapes.add(new EtapeScenarioAleatoire(grid.getGuidageSecouristes(),4,dialogue));

    }

    public ArrayList<Pictogramme> getOrdreAttendu(){
        ArrayList<Pictogramme> returnList = new ArrayList<>();
        for(EtapeScenarioAleatoire step : etapes){
            returnList.add(step.getPictogramme());
        }
        return returnList;
    }

    public String getIntroduction(){
        return introduction;
    }

    public EtapeScenarioAleatoire getEtape(int index){
        return etapes.get(index);
    }

    public int getNbEtape(){
        return etapes.size();
    }

    public GenerateurDialogue getDialogue() {
        return dialogue;
    }
}
