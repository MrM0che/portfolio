package application.model.jeuUtils;

import application.Manager;
import application.model.fichier.GestionFichier;
import application.model.pictogramme.GestionnairePictogrammes;
import application.model.pictogramme.Pictogramme;

import javax.json.Json;
import javax.json.JsonArray;
import javax.json.JsonObject;
import javax.json.JsonReader;
import java.io.FileInputStream;
import java.io.FileNotFoundException;
import java.io.IOException;
import java.io.InputStream;
import java.util.ArrayList;
import java.util.List;

public class InstanciateurScenario {

    public static final String[] NOM_SCENARIO_BASE = {"Scénario de base n°1","Scénario de base n°2"
            ,"Scénario de base n°3","Scénario de base n°4","Scénario de base n°5","Scénario de base n°6"
            ,"Scénario de base n°7","Scénario de base n°8","Scénario de base n°9","Scénario de base n°10"};
    public static final String[] SCENARIO_BASE = {"Vous passez une belle journée à l'IUT de Rodez avec un ami quand vous apercevez un pneu se précipitant vers une personne étendue sur le sol.\nUne fois la victime écartée du danger, vous essayez de lui parler, elle est consciente, cependant, ses propos ne font pas sens. Vous lui demandez comment elle s'appelle, mais sa réponse n'est pas compréhensible.\nAprès ceci, vous demandez à votre ami d'appeler les secours, et de votre côté, vous faites asseoir la victime contre un mur pour essayer de comprendre la situation.\nPendant ce temps, votre ami continue de communiquer l'évolution de l'état de la victime aux secours.",
            "Vous passez une journée reposante avec un ami quand vous apercevez une personne par terre, il n’y a aucun danger autour.\nVous vous rapprochez de la victime et vous vous rendez compte qu’elle saigne.\nVous ne perdez pas de temps, votre ami contacte les secours tandis que vous essayez d’arrêter le saignement de la victime tout en vous assurant qu’elle reste consciente.\nVotre ami continue de tenir les secours au courant de l’état de la victime.",
            "Vous vous promenez un après-midi avec un ami quand vous voyez une personne s'écrouler par terre après s’être blessée avec un outil. Vous vous approchez de la victime afin de vérifier son état. Sans perdre de temps, votre ami contacte les secours tandis que vous vérifiez l'état de la victime. Vous remarquez qu'elle est consciente mais qu’elle a des bosses sur la tête, donc vous la couvrez et lui mettez de la glace sur la tête. Votre ami continue de tenir au courant les secours de l'état de la victime.",
            "Vous passez une matinée tranquille avec un ami lorsque vous apercevez de la fumée sortir d'une maison. Dans cette maison, vous voyez une personne à terre entourée de fumée. Vous la sortez du danger et vérifiez son état.\nVous remarquez qu'elle ne respire pas. Votre ami contacte les secours, pendant ce temps vous pratiquez un massage cardiaque avec insufflation.\nVotre ami continue de tenir les secours au courant.",
            "Vous vous promenez avec un ami lorsque vous apercevez une personne par terre.\nVous remarquez qu'il y a un câble électrique endommagé avec de l'eau autour de la victime, vous coupez donc le courant pour faire cesser le danger. Vous examinez l'état de la victime et vous remarquez qu'elle est inconsciente mais qu'elle respire, puis votre ami appelle les secours.\nPendant ce temps, vous la mettez en position latérale de sécurité (PLS) et vous la surveillez. Votre ami continue de communiquer l'évolution de l'état de la victime aux secours.",
            "Lors de votre journée de travail, votre collègue renverse par accident un nettoyant industriel sur lui. Immédiatement, il est pris de brûlures intenses. Il n’y a personne d’autre aux alentours, alors vous appelez les secours et rincez abondamment la victime à l’eau. Les secours arrivent et prennent le relais.",
            "Alors que vous changiez une ampoule avec des collègues, l'un d'eux se fait électriser et tombe au sol. Aucun danger ne semblant persister, vous examinez votre collègue, il est toujours conscient cependant il s'est ouvert le coude. Vous demandez à un collègue d'appeler les secours pendant que vous pansez sa plaie. Vous surveillez ensuite son état en attendant l'arrivée des secours.",
            "Vous conduisez votre voiture sur une route de campagne quand, soudain, vous voyez une voiture retournée dans un fossé.\nVous vous arrêtez et vous apercevez une personne allongée dans le fossé. Vous vous approchez de la victime et vous appelez les secours.\nLes secours vous transmettent les procédures à suivre et vous remarquez que la personne est inconsciente et respire : vous la mettez donc en PLS (Position Latérale de Sécurité).\nPar la suite, les secours arrivent et prennent en charge l'individu.",
            "Vous êtes en train de passer une belle journée dans votre appart avec un ami quand vous entendez votre voisin d'à côté s’effondrer, tandis que le détecteur de fumée de votre maison retentit.\nVous et votre ami entrez chez le voisin et vous constatez qu'il s'étouffe et qu'un début de feu a eu lieu, probablement durant sa chute, vous exigez à votre ami d'appeler les secours.\nDe votre côté, vous pratiquez les gestes de désobstruction, pendant ce temps-là votre ami est encore en contact avec les secours et attend leur arrivée.",
            "Alors que vous marchiez en ville avec une connaissance, une voiture s’arrête en plein milieu de la route. Vous vous en approchez et découvrez le conducteur inconscient. Vous signalez la voiture à l’arrêt à l’aide de triangles de sécurité, puis vérifiez que la victime est bien inconsciente. Vous contrôlez sa respiration et constatez qu’elle respire. Vous demandez alors à votre collègue d’appeler les secours pendant que vous placez la victime en PLS. Après cela, vous restez en contact avec les secours tout en gardant un œil sur l’état de la victime."};
    public static final String[] CLE_SCENARIO_BASE = {"1","2","3","4","5","6","7","8","9","10"};
    public static final String[][] PICTO_SCENARIO_BASE = {{"eloignerVictimeDanger", "victimeConfuse", "appelerNumeroUrgence", "victimeConscienteConfuse", "aideADistance"},
            {"proteger", "saignementAbondant", "appelerNumeroUrgence", "cesserSaignement", "aideADistance"},
            {"dangerMecanique", "examinerEtatVictime", "appelerNumeroUrgence", "victimeConscienteTraumatisme", "aideADistance"},
            {"atmosphereSuffocante", "victimeRespirePas", "appelerNumeroUrgence", "victimeInconscienteNeRespirePas", "aideADistance"},
            {"dangerMecanique", "examinerEtatVictime", "appelerNumeroUrgence", "victimeInconscienteRespire", "aideADistance"},
            {"atmosphereSuffocante", "plusDuToutRespirer", "appelerNumeroUrgence", "victimeObstructionVoieRespiratoire", "aideADistance"},
            {"dangerElectrique", "victimeRecuTraumatisme", "appelerNumeroUrgence", "victimeConscienteTraumatisme", "aideADistance"},
            {"dangerMecanique", "examinerEtatVictime", "appelerNumeroUrgence", "victimeInconscienteRespire", "aideADistance"},
            {"atmosphereSuffocante", "plusDuToutRespirer", "appelerNumeroUrgence", "victimeObstructionVoieRespiratoire", "aideADistance"},
            {"baliserDanger", "victimeRespire", "appelerNumeroUrgence", "victimeInconscienteRespire", "aideADistance"}};

    public static final String FICHIER = Manager.getInstance().getSerializor().getCustomPath() + "scenarios.json";

    private GestionFichier createurFichier;
    private ArrayList<ArrayList<Scenario>> scenarios;
    private Scenario scenarioSelected;
    private ArrayList<Scenario> scenariosExporter;

    private static InstanciateurScenario instance = new InstanciateurScenario();

    private InstanciateurScenario() {
        try {
            scenariosExporter = new ArrayList<>();
            scenarios = new ArrayList<>();
            scenarios.add(new ArrayList<>());
            scenarios.add(new ArrayList<>());

            for (int i = 0; i < NOM_SCENARIO_BASE.length; i++) {
                scenarios.get(0).add(new Scenario(NOM_SCENARIO_BASE[i]
                        , SCENARIO_BASE[i], CLE_SCENARIO_BASE[i]
                        , PICTO_SCENARIO_BASE[i]));
            }

            createurFichier = new GestionFichier(FICHIER);
            if (createurFichier.read().isEmpty() || createurFichier.read().isBlank()) {
                createurFichier.write("[]");
            }
            // Ouvrir le fichier JSON
            InputStream fis = new FileInputStream(FICHIER);

            // le contenu JSON
            JsonReader reader = Json.createReader(fis);
            JsonArray fichier = reader.readArray();
            reader.close();


            String nom;
            String scenario;
            String cle;
            JsonArray pictogrammes;
            String[] listePictogrammes;

            for (int i = 0; i < fichier.size(); i++) {
                listePictogrammes = new String[5];
                JsonObject object = fichier.getJsonObject(i);
                nom = object.getString("nom");
                scenario = object.getString("scenario");
                cle = object.getString("cle");
                pictogrammes = object.getJsonArray("pictogramme");
                JsonObject object2 = pictogrammes.getJsonObject(0);
                for (int j = 0; j < 5; j++) {
                    listePictogrammes[j] = object2.getString("pictogramme" + (j + 1));
                }
                scenarios.get(1).add(new Scenario(nom, scenario, cle, new ArrayList<>(List.of(listePictogrammes))));
            }

        } catch (IOException e) {
            System.out.print(e.getMessage());
        }
    }

    public void chargerScenariosImporter() {
        try {
            // Ouvrir le fichier JSON
            InputStream fis = new FileInputStream(Manager.getInstance().getSerializor().getCustomPath() + "scenariosImporter.json");

            // le contenu JSON
            JsonReader reader = Json.createReader(fis);
            JsonArray fichier = reader.readArray();
            reader.close();


            String nom;
            String scenario;
            String cle;
            JsonArray pictogrammes;
            String[] listePictogrammes;

            for (int i = 0; i < fichier.size(); i++) {
                listePictogrammes = new String[5];
                JsonObject object = fichier.getJsonObject(i);
                nom = object.getString("nom");
                scenario = object.getString("scenario");
                cle = object.getString("cle");
                pictogrammes = object.getJsonArray("pictogramme");
                JsonObject object2 = pictogrammes.getJsonObject(0);
                for (int j = 0; j < 5; j++) {
                    listePictogrammes[j] = object2.getString("pictogramme" + (j + 1));
                }
                addScenario(nom, scenario, cle, listePictogrammes);
            }

        } catch (IOException e) {
            System.out.print(e.getMessage());
        }
    }

    public void addScenario(String nom, String scenario, String cle, String[] listePictogrammes) {
        Pictogramme[] liste = new Pictogramme[listePictogrammes.length];
        for (int i  = 0; i < listePictogrammes.length; i++) {
            liste[i] = GestionnairePictogrammes.getInstance().getPictogrammeParNom(listePictogrammes[i]);
        }
        addScenario(nom, scenario, cle, liste);
    }

    public void addScenario(String scenarioName, String scenarioText, Pictogramme[] listePicto) {
        addScenario(scenarioName, scenarioText, null, listePicto);
    }

    public void addScenario(String scenarioName, String scenarioText, String cle, Pictogramme[] listePicto) {
        if (listePicto.length != 5) {
            throw new IllegalArgumentException("la liste de pictogramme doit avoir une longueur de 5");
        }
        for (Pictogramme pictogramme : listePicto) {
            if (!GestionnairePictogrammes.getInstance().getListePictogrammes().contains(pictogramme)) {
                throw new IllegalArgumentException("le pictogramme : " + pictogramme.getNom() + " n'est pas présent dans la liste des pictogrammes");
            }
        }
        while (!isNotPresent(scenarioName)) {
            scenarioName += "bis";
        }
        if (cle == null) {
            scenarios.get(1).add(new Scenario(scenarioName, scenarioText, listePicto));
        } else {
            scenarios.get(1).add(new Scenario(scenarioName, scenarioText, cle, listePicto));
        }
        try {

            String[] contenu = new String[5];
            for (int i = 0; i < contenu.length; i++) {
                contenu[i] = scenarios.get(1).getLast().getOrdreAttendue().get(i).getNom();
            }

            JsonObject fichier = Json.createObjectBuilder()
                    .add("nom", scenarios.get(1).getLast().getNom())
                    .add("scenario", scenarios.get(1).getLast().getScenario())
                    .add("cle", scenarios.get(1).getLast().getCle())
                    .add("pictogramme", Json.createArrayBuilder()
                            .add(Json.createObjectBuilder()
                                    .add("pictogramme1", contenu[0])
                                    .add("pictogramme2", contenu[1])
                                    .add("pictogramme3", contenu[2])
                                    .add("pictogramme4", contenu[3])
                                    .add("pictogramme5", contenu[4])))
                    .build();

            createurFichier.rewrite(String.valueOf(fichier));

        } catch (IOException e) {
            System.out.print(e.getMessage());
        }
    }

    private boolean isNotPresent(String scenarioName) {
        boolean result = true;
        for (Scenario scenario : scenarios.get(0)) {
            if (scenario.getNom().equals(scenarioName)) {
                result = false;
            }
        }
        if (result) {
            for (Scenario scenario : scenarios.get(1)) {
                if (scenario.getNom().equals(scenarioName)) {
                    result = false;
                }
            }
        }
        return result;
    }

    public static InstanciateurScenario getInstance() {
        return instance;
    }

    public ArrayList<Scenario> getScenarios() {
        ArrayList<Scenario> scenarios = new ArrayList<>();
        for (ArrayList<Scenario> scenario : this.scenarios) {
            scenarios.addAll(scenario);
        }
        return scenarios;
    }

    public ArrayList<Scenario> getScenariosExport() {
        return (ArrayList<Scenario>) scenarios.get(1).clone();
    }

    public void viderScenarioExport() {
        scenariosExporter.clear();
    }

    public void ajouterScenarioExport(String nom) {
        for (Scenario scenario : scenarios.get(1)) {
            if (scenario.getNom().equals(nom)) {
                if (!scenariosExporter.contains(scenario)) {
                    scenariosExporter.add(scenario);
                }
            }
        }
    }

    public void creerFichierExport() {
        try {
            GestionFichier fichierExporter = new GestionFichier(Manager.getInstance().getSerializor().getCustomPath() + "scenariosExporter.json");
            fichierExporter.write("[]");

            for (Scenario scenario : scenariosExporter) {
                String[] contenu = new String[5];
                for (int i = 0; i < contenu.length; i++) {
                    contenu[i] = scenario.getOrdreAttendue().get(i).getNom();
                }

                JsonObject fichier = Json.createObjectBuilder()
                        .add("nom", scenario.getNom())
                        .add("scenario", scenario.getScenario())
                        .add("cle", scenario.getCle())
                        .add("pictogramme", Json.createArrayBuilder()
                                .add(Json.createObjectBuilder()
                                        .add("pictogramme1", contenu[0])
                                        .add("pictogramme2", contenu[1])
                                        .add("pictogramme3", contenu[2])
                                        .add("pictogramme4", contenu[3])
                                        .add("pictogramme5", contenu[4])))
                        .build();

                fichierExporter.rewrite(String.valueOf(fichier));
            }

        } catch (IOException e) {
            System.out.print(e.getMessage());
        }
    }

    public void setScenarioSelected(String scenarioName) {
        scenarioSelected = null;
        for (Scenario scenario : scenarios.get(0)) {
            if (scenario.getNom().equals(scenarioName)) {
                scenarioSelected = scenario;
            }
        }
        if (scenarioSelected == null) {
            for (Scenario scenario : scenarios.get(1)) {
                if (scenario.getNom().equals(scenarioName)) {
                    scenarioSelected = scenario;
                }
            }
        }
    }

    public Scenario getScenarioSelected() {
        return scenarioSelected;
    }

    public void removeScenario(String nomScenario) {
        scenarios.get(1).removeIf(scenario -> scenario.getNom().equals(nomScenario));
        createurFichier.viderFichier();
        for (Scenario scenario : scenarios.get(1)) {
            try {
                String[] contenu = new String[5];
                for (int i = 0; i < contenu.length; i++) {
                    contenu[i] = scenario.getOrdreAttendue().get(i).getNom();
                }

                JsonObject fichier = Json.createObjectBuilder()
                        .add("nom", scenario.getNom())
                        .add("scenario", scenario.getScenario())
                        .add("cle", scenario.getCle())
                        .add("pictogramme", Json.createArrayBuilder()
                                .add(Json.createObjectBuilder()
                                        .add("pictogramme1", contenu[0])
                                        .add("pictogramme2", contenu[1])
                                        .add("pictogramme3", contenu[2])
                                        .add("pictogramme4", contenu[3])
                                        .add("pictogramme5", contenu[4])))
                        .build();

                createurFichier.rewrite(String.valueOf(fichier));

            } catch (IOException e) {
                System.out.print(e.getMessage());
            }
        }
    }

    public void newGestionFichier() {
        try {
            createurFichier = new GestionFichier(Manager.getInstance().getSerializor().getCustomPath() + "scenarios.json");
        } catch (FileNotFoundException e) {
            System.out.print(e.getMessage());
        }
    }
}
