/*
 * InstanciateurPictogramme.java                           25/10/2025
 *
 * IUT de Rodez, 2025-2026, aucun copyright
 */
package application.model.pictogramme;

import javafx.util.Pair;

import java.io.*;
import java.net.URISyntaxException;
import java.net.URL;
import java.util.*;

/**
 * Permet d'instancier dynamiquement des pictogrammes de l'application
 * avec une description chargée depuis un fichier csv.
 *
 * @author Alexandre LAOUAT
 *         Lola      DELPERIE
 *         Lukas     CHADOURNE
 *         Nathan    CAPELLE
 *         Toan      HERY
 *
 * @since 25/10/2025
 */
public class InstanciateurPictogramme {

    private static final List<String> PICTO_NAMES = Arrays.asList(
            "aideADistance.png",
            "appelerNumeroUrgence.png",
            "atmosphereSuffocante.png",
            "baliserDanger.png",
            "cesserDanger.png",
            "cesserSaignement.png",
            "dangerChimique.png",
            "dangerElectrique.png",
            "dangerMecanique.png",
            "eloignerVictimeDanger.png",
            "examinerEtatVictime.png",
            "laverVictimeConscienteBruler.png",
            "plusDuToutRespirer.png",
            "proteger.png",
            "saignementAbondant.png",
            "victimeBrulure.png",
            "victimeConfuse.png",
            "victimeConsciente.png",
            "victimeConscienteConfuse.png",
            "victimeConscienteTraumatisme.png",
            "victimeInconscienteNeRespirePas.png",
            "victimeInconscienteRespire.png",
            "victimeObstructionVoieRespiratoire.png",
            "victimePasSigneConscience.png",
            "victimeRecuTraumatisme.png",
            "victimeRespire.png",
            "victimeRespirePas.png"
    );

    public static final String PICTO_PATH = "/assets/pictogrammes/";

    
    private static final Map<String, Pair<String, String>> INFO_MAP = PictogrammeData.getDescriptionsMapByImage();

    /**
     * Instancie des pictogrammes à partir d’un dossier d’images
     * et d’un fichier de descriptions.
     *

     *
     * @return liste de pictogrammes ou {@code null} si le dossier est vide/invalide
     */
    public static ArrayList<Pictogramme> instanciateurPictogramme() {

        ArrayList<Pictogramme> liste = new ArrayList<>();

        // Charger les descriptions depuis le fichier CSV
        //Map<String, Pair<String,String>> descriptions = chargerDescriptions(DESCRIPTION_PATH);

        // Pour chaque image, créer un pictogramme
        for (String pictoName : PICTO_NAMES) {
            String fullPath = PICTO_PATH + pictoName;
            System.out.println("Path pictogramme: " + fullPath);
            // Obtenir l'URL de la ressource dans le JAR
            URL resourceUrl = InstanciateurPictogramme.class.getResource(fullPath);

            if (resourceUrl != null) {

                // Retire l'extension (.png, .jpg)
                String nomSansExtension = pictoName.substring(0, pictoName.lastIndexOf('.'));
                
                String description = INFO_MAP.get(pictoName).getValue();
                String nom =  INFO_MAP.get(pictoName).getKey();

                // Crée le pictogramme
                liste.add(new Pictogramme(nomSansExtension, description, nom, resourceUrl));
            } else {
                System.out.println("Instanciation picto : ressource URL null");
            }
        }
        System.out.println("Liste des pictogrammes: " + liste.toString());
        return liste;
    }

    /**
     * Lit un fichier CSV (séparé par des points-virgules) contenant les descriptions.
     * <p>
     *      Format attendu : nom;nomImage;description
     * </p>
     *
     * @param pathDescription chemin du fichier CSV
     * @return une Map associant nomImage à une description
     */
    @Deprecated
    private static Map<String, Pair<String, String>> chargerDescriptions(String pathDescription) {
        Map<String, Pair<String,String>> map = new HashMap<>();

        File fichier = null;
        fichier = new File(pathDescription);
        if (!fichier.exists()) {
            System.out.println(" Le fichier de description n'existe pas : " + pathDescription);
            return map;
        }

        try (BufferedReader br = new BufferedReader(new FileReader(fichier))) {
            String ligne;

            while ((ligne = br.readLine()) != null) {
                if (ligne.trim().isEmpty() || !ligne.contains(";")) {
                    continue;
                }

                String[] parties = ligne.split(";", 3);
                String nom = parties[0].trim();
                String nomImage = parties[1].trim();
                String description = parties[2].trim();

                if (!nom.isEmpty()) {
                    map.put(nom, new Pair<>(nomImage, description));
                }
            }
        } catch (IOException e) {
            System.err.println("Erreur lors de la lecture du fichier de description : " + e.getMessage());
        }

        return map;
    }
}
