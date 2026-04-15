package application.model.pictogramme;

import java.util.ArrayList;
import java.util.Collections;
import java.util.HashMap;

/**
 * Cette classe permet de récupérer des groupements de {@link Pictogramme}
 * selon la logique de la grille SST
 *
 * La grille SST est divisé en 5 étapes selon PREFAS
 * 1 <b>PR</b>oteger
 * 2 <b>E</b>xaminer
 * 3 <b>F</b>aire <b>A</b>lerter
 * 4 <b>S</b>ecourir
 *
 * Chaque étape possède ces sous groupes
 */
public class GrilleComplete {

    //private ArrayList<Pictogramme> allPictogrammes = GestionnairePictogrammes.getInstance().getListePictogrammes();
    GestionnairePictogrammes gestionPicto = GestionnairePictogrammes.getInstance();
    /*Etape 1*/
    private Pictogramme start;
    private ArrayList<Pictogramme> danger;
    private ArrayList<Pictogramme> preventionDanger;

    /*Etape 2*/
    private Pictogramme examinerVictime;

    private Pictogramme victimeInconsciente;
    private Pictogramme victimeConsciente;

    private ArrayList<Pictogramme> afflictionsUrgentes;
    private ArrayList<Pictogramme> afflictionsConscientes;
    private ArrayList<Pictogramme> afflictionsInconscientes;

    /*Etape 3*/
    private Pictogramme appelSecours;
    private Pictogramme guidageSecouristes;
    /*Etape 4*/
    private HashMap<Pictogramme,Pictogramme> traitementAfflictions; //associe une affliction (clé) à son traitement

    /*descriptions*/
    private HashMap<Pictogramme,String> descriptions;

    public GrilleComplete() {
        initEtape1();
        initEtape2();
        initEtape3();
        initEtape4();

    }

    public Pictogramme getExaminerVictime(){
        return examinerVictime;
    }


    public Pictogramme getTraitementOfAfflictions(Pictogramme affliction) {
        return traitementAfflictions.get(affliction);
    }

    public boolean haveTraitementAfflictions(Pictogramme affliction) {
        return traitementAfflictions.containsKey(affliction);
    }

    public Pictogramme getGuidageSecouristes() {
        return guidageSecouristes;
    }

    public Pictogramme getAppelSecours() {
        return appelSecours;
    }

    public ArrayList<Pictogramme> getAfflictionsInconscientes() {
        return afflictionsInconscientes;
    }

    public ArrayList<Pictogramme> getAfflictionsConscientes() {
        return afflictionsConscientes;
    }

    public ArrayList<Pictogramme> getAfflictionsUrgentes() {
        return afflictionsUrgentes;
    }

    public Pictogramme getVictimeConsciente() {
        return victimeConsciente;
    }

    public Pictogramme getVictimeInconsciente() {
        return victimeInconsciente;
    }


    public ArrayList<Pictogramme> getPreventionDanger() {
        return preventionDanger;
    }

    /**
     * la liste des dangers (électrique,mécanique,chimique, athmosphere)
     * @return liste des pictogrammes de danger
     */
    public ArrayList<Pictogramme> getDanger() {
        return danger;
    }

    /**
     *
     * @return le pictogramme de départ (proteger)
     */
    public Pictogramme getStart() {
        return start;
    }

    /**
     * retourne la liste des pictogrames de l'etape 1
     * @return liste des pictogrammes de l'etape 1
     */
    public ArrayList<Pictogramme> getEtape1() {
        ArrayList<Pictogramme> step1 = new ArrayList<>();
        step1.add(start);
        step1.addAll(danger);
        step1.addAll(preventionDanger);
        return step1;
    }

    /**
     * retourne la liste des pictogrames de l'etape 2
     * @return liste des pictogrammes de l'etape 2
     */
    public ArrayList<Pictogramme> getEtape2() {
        ArrayList<Pictogramme> step2 = new ArrayList<>();
        step2.add(examinerVictime);
        step2.add(victimeConsciente);
        step2.add(victimeInconsciente);
        step2.addAll(afflictionsUrgentes);
        step2.addAll(afflictionsConscientes);
        step2.addAll(afflictionsInconscientes);
        return step2;
    }

    /**
     * retourne la liste des pictogrames de l'etape 3
     * @return liste des pictogrammes de l'etape 3
     */
    public ArrayList<Pictogramme> getEtape3() {
        ArrayList<Pictogramme> step3 = new ArrayList<>();
        step3.add(appelSecours);
        step3.add(guidageSecouristes);
        return step3;
    }

    /**
     * retourne la liste des pictogrames de l'etape 4
     * @return liste des pictogrammes de l'etape 4
     */
    public ArrayList<Pictogramme> getEtape4() {
        ArrayList<Pictogramme> step2 = new ArrayList<>();
        for (Pictogramme p : getEtape2()) {
            if (!p.equals(victimeConsciente) && !p.equals(victimeInconsciente) && !p.equals(examinerVictime)) {
                step2.add(getTraitementOfAfflictions(p));
            }
        }
        return step2;
    }

    public ArrayList<Pictogramme> getOtherPictogramme(Pictogramme toAvoid,int nbProposition){
        ArrayList<Pictogramme> wrongPropositions = new ArrayList<>();
        ArrayList<Pictogramme> allPictogrammes = new ArrayList<>(GestionnairePictogrammes.getInstance().getListePictogrammes());
        do{
            wrongPropositions.removeAll(wrongPropositions); //vider la liste
            Collections.shuffle(allPictogrammes); //randomiser les pictogrammes
            for(int i=0;i<nbProposition;i++){
                wrongPropositions.add(allPictogrammes.get(i));
            }
        }while(wrongPropositions.contains(toAvoid));

        return wrongPropositions;
    }

    private void initEtape1() {
        /*etape 1*/
        start = gestionPicto.getPictogrammeParNom("proteger");
        danger = new ArrayList<>();
        danger.add(gestionPicto.getPictogrammeParNom("dangerMecanique"));
        danger.add(gestionPicto.getPictogrammeParNom("dangerElectrique"));
        danger.add(gestionPicto.getPictogrammeParNom("dangerChimique"));
        danger.add(gestionPicto.getPictogrammeParNom("atmosphereSuffocante"));

        preventionDanger = new ArrayList<>();
        preventionDanger.add(gestionPicto.getPictogrammeParNom("cesserDanger"));
        preventionDanger.add(gestionPicto.getPictogrammeParNom("baliserDanger"));
        preventionDanger.add(gestionPicto.getPictogrammeParNom("eloignerVictimeDanger"));
    }

    private void initEtape2() {
        /*etape 2*/
        examinerVictime = gestionPicto.getPictogrammeParNom("examinerEtatVictime");

        victimeInconsciente = gestionPicto.getPictogrammeParNom("victimePasSigneConscience");
        victimeConsciente =  gestionPicto.getPictogrammeParNom("victimeConsciente");

        afflictionsUrgentes = new ArrayList<>();
        afflictionsUrgentes.add(gestionPicto.getPictogrammeParNom("saignementAbondant"));
        afflictionsUrgentes.add(gestionPicto.getPictogrammeParNom("plusDuToutRespirer"));

        afflictionsConscientes = new ArrayList<>();
        afflictionsConscientes.add(gestionPicto.getPictogrammeParNom("victimeConfuse"));
        afflictionsConscientes.add(gestionPicto.getPictogrammeParNom("victimeBrulure"));
        afflictionsConscientes.add(gestionPicto.getPictogrammeParNom("victimeRecuTraumatisme"));

        afflictionsInconscientes = new ArrayList<>();
        afflictionsInconscientes.add(gestionPicto.getPictogrammeParNom("victimeRespirePas"));
        afflictionsInconscientes.add(gestionPicto.getPictogrammeParNom("victimeRespire"));
    }

    private void initEtape3() {
        /*etape 3*/
        appelSecours = gestionPicto.getPictogrammeParNom("appelerNumeroUrgence");
        guidageSecouristes = gestionPicto.getPictogrammeParNom("aideADistance");
    }

    private void initEtape4() {
        /*etape 4*/
        traitementAfflictions = new HashMap<>();
        traitementAfflictions.put(gestionPicto.getPictogrammeParNom("saignementAbondant")
                ,gestionPicto.getPictogrammeParNom("cesserSaignement"));

        traitementAfflictions.put(gestionPicto.getPictogrammeParNom("plusDuToutRespirer")
                ,gestionPicto.getPictogrammeParNom("victimeObstructionVoieRespiratoire"));

        traitementAfflictions.put(gestionPicto.getPictogrammeParNom("victimeRespire")
                ,gestionPicto.getPictogrammeParNom("victimeInconscienteRespire"));

        traitementAfflictions.put(gestionPicto.getPictogrammeParNom("victimeRespirePas")
                ,gestionPicto.getPictogrammeParNom("victimeInconscienteNeRespirePas"));

        traitementAfflictions.put(gestionPicto.getPictogrammeParNom("victimeConfuse")
                ,gestionPicto.getPictogrammeParNom("victimeConscienteConfuse"));

        traitementAfflictions.put(gestionPicto.getPictogrammeParNom("victimeBrulure")
                ,gestionPicto.getPictogrammeParNom("laverVictimeConscienteBruler"));

        traitementAfflictions.put(gestionPicto.getPictogrammeParNom("victimeRecuTraumatisme")
                ,gestionPicto.getPictogrammeParNom("victimeConscienteTraumatisme"));
    }
}
