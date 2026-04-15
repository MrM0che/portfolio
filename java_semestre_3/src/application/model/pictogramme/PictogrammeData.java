package application.model.pictogramme;

import javafx.util.Pair;
import java.util.Collections;
import java.util.HashMap;
import java.util.Map;

public class PictogrammeData {

    // Clé: Nom du fichier Image (String)
    // Valeur: Pair<Nom propre du Pictogramme, Description Complète>
    private static final Map<String, Pair<String, String>> DESCRIPTIONS_MAP_BY_IMAGE;

    // Bloc d'initialisation statique pour charger la Map une seule fois au démarrage.
    static {
        Map<String, Pair<String, String>> tempMap = new HashMap<>();

        // --------------------------------------------------------------------------------
        // INITIATION DE LA COLLECTION AVEC TOUTES LES DONNÉES
        // --------------------------------------------------------------------------------

        // Col. 1 (A-V)
        tempMap.put("aideADistance.png", new Pair<>("Aide à distance", "Guider et conseiller la victime ou le témoin par téléphone en attendant l'arrivée des secours."));
        tempMap.put("appelerNumeroUrgence.png", new Pair<>("Appeler les urgences", "Composer le numéro des secours (15, 18 ou 112) et suivre leurs instructions."));
        tempMap.put("atmosphereSuffocante.png", new Pair<>("Atmosphère suffocante", "Se protéger avant toute intervention. Ne pas pénétrer dans une zone enfumée ou contenant des gaz toxiques sans équipement adapté."));
        tempMap.put("baliserDanger.png", new Pair<>("Baliser le danger", "Signaler clairement le danger à l'aide d'objets ou de dispositifs de signalisation pour prévenir les tiers."));
        tempMap.put("cesserDanger.png", new Pair<>("Cesser le danger", "Supprimer ou isoler le danger immédiat (couper le courant, éteindre une flamme, etc.) pour sécuriser la zone."));
        tempMap.put("cesserSaignement.png", new Pair<>("Cesser un saignement", "Appuyer fortement sur la plaie qui saigne à l'aide d'un linge propre ou d'une compression improvisée."));
        tempMap.put("dangerChimique.png", new Pair<>("Danger chimique", "Protéger la victime et soi-même des produits chimiques. Identifier le produit et prévenir les secours en mentionnant la nature du danger."));
        tempMap.put("dangerElectrique.png", new Pair<>("Danger électrique", "Couper l'alimentation électrique avant tout contact. Si impossible, s'isoler et éloigner la victime sans la toucher."));
        tempMap.put("dangerMecanique.png", new Pair<>("Danger mécanique", "Éloigner la victime d'une machine ou d'un équipement mobile, ou stopper immédiatement le mécanisme."));
        tempMap.put("eloignerVictimeDanger.png", new Pair<>("Éloigner la victime du danger", "Déplacer la victime uniquement si elle est en danger vital immédiat et qu'on ne peut pas supprimer le danger."));
        tempMap.put("examinerEtatVictime.png", new Pair<>("Examiner l'état de la victime", "Vérifier les fonctions vitales : conscience, respiration et pouls."));
        tempMap.put("laverVictimeConscienteBruler.png", new Pair<>("Laver brûlure victime consciente", "Arroser immédiatement la zone brûlée avec de l'eau fraîche (15°C) pendant au moins 10 minutes."));
        tempMap.put("plusDuToutRespirer.png", new Pair<>("Ne respire plus du tout", "Commencer immédiatement la Réanimation Cardio-Pulmonaire (RCP) et l'utilisation du Défibrillateur Externe Automatisé (DEA) si disponible."));
        tempMap.put("proteger.png", new Pair<>("Protéger", "Sécuriser la zone pour éviter le sur-accident avant d'intervenir auprès de la victime (baliser, couper le courant, etc.)."));
        tempMap.put("saignementAbondant.png", new Pair<>("Saignement abondant", "Appliquer une pression directe et ferme sur la plaie pour arrêter l'hémorragie."));
        tempMap.put("victimeBrulure.png", new Pair<>("Victime brûlure", "Refroidir la zone brûlée immédiatement avec de l'eau tiède/fraîche (jamais glacée)."));

        // Col. 2 (Victime)
        tempMap.put("victimeConfuse.png", new Pair<>("Victime confuse", "Rassurer la victime, lui parler calmement et rester à ses côtés en attendant les secours."));
        tempMap.put("victimeConsciente.png", new Pair<>("Victime consciente", "Interroger la victime, la rassurer et lui demander si elle souffre ou si elle a des allergies."));
        tempMap.put("victimeConscienteConfuse.png", new Pair<>("Victime consciente et confuse", "Ne pas laisser la victime seule. Couvrir la victime et vérifier régulièrement son état."));
        tempMap.put("victimeConscienteTraumatisme.png", new Pair<>("Victime consciente avec traumatisme", "Ne jamais mobiliser la victime. Stabiliser sa tête et son cou si possible."));
        tempMap.put("victimeInconscienteNeRespirePas.png", new Pair<>("Victime inconsciente ne respire pas", "Alerter les secours immédiatement et commencer la RCP sans attendre."));
        tempMap.put("victimeInconscienteRespire.png", new Pair<>("Victime inconsciente et respire", "Placer la victime en Position Latérale de Sécurité (PLS) pour libérer les voies aériennes et surveiller la respiration."));
        tempMap.put("victimeObstructionVoieRespiratoire.png", new Pair<>("Victime obstruction voie respiratoire", "Pratiquer les claques dans le dos suivies des compressions abdominales (manœuvre de Heimlich)."));
        tempMap.put("victimePasSigneConscience.png", new Pair<>("Victime sans signe de conscience", "Vérifier la conscience en lui parlant et en lui pinçant légèrement la main."));
        tempMap.put("victimeRecuTraumatisme.png", new Pair<>("Victime ayant reçu un traumatisme", "Ne pas la déplacer. Vérifier s'il y a déformation, douleur ou incapacité à bouger."));
        tempMap.put("victimeRespire.png", new Pair<>("Victime respire", "Vérifier que la victime respire en regardant les mouvements de la poitrine et en écoutant la respiration."));
        tempMap.put("victimeRespirePas.png", new Pair<>("Victime ne respire pas", "Si elle est inconsciente et ne respire pas, passer immédiatement à la RCP."));

        // Rendre la Map immuable après le chargement
        DESCRIPTIONS_MAP_BY_IMAGE = Collections.unmodifiableMap(tempMap);
    }

    // Accesseur public
    public static Map<String, Pair<String, String>> getDescriptionsMapByImage() {
        return DESCRIPTIONS_MAP_BY_IMAGE;
    }
}