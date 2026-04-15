package application.model.jeuUtils;

import application.model.pictogramme.Pictogramme;

import java.util.*;

/**
 * Gestionnaire de dialogues contextuels pour les scénarios
 * Génère des descriptions en fonction du contexte et de l'historique
 */
public class GenerateurDialogue {

    private static final String INTRO_OUVERTURE =
            """
            Vous vivez une journée ordinaire sur votre lieu de travail,
            Tout va bien lorsque soudain 
            """;


    private HashMap<String, DescriptionContextuelle> descriptionsBase;
    private ArrayList<String> historique;

    public GenerateurDialogue() {
        this.descriptionsBase = new HashMap<>();
        this.historique = new ArrayList<>();
        initialiserDescriptions();
    }

    /**
     * Obtient une description contextuelle pour un pictogramme donné
     * @param picto Le pictogramme à décrire
     * @return La description adaptée au contexte
     */
    public String getDescription(Pictogramme picto) {
        String key = picto.getNom();
        DescriptionContextuelle desc = descriptionsBase.get(key);

        if (desc == null) {
            return "Description non disponible pour " + key;
        }

        // Récupère la description en fonction du contexte
        return desc.getDescriptionPourContexte(historique);
    }

    /**
     * renvoie un clone l'historique de clé de contexte
     * @return clone de l'historique
     */
    public ArrayList<String> getHistorique() {
        return new ArrayList<>(historique);
    }

    /**
     * Ajoute un pictogramme à l'historique pour le contexte futur
     */
    public void ajouterAuContexte(Pictogramme picto) {
        historique.add(picto.getNom());
    }

    /**
     * Ajoute un pictogramme à l'historique pour le contexte futur
     */
    public void ajouterAuContexte(GenerateurDialogueKey key) {
        historique.add(key.getKey());
    }

    public String getIntro(){
        return INTRO_OUVERTURE;
    }

    /**
     * Réinitialise l'historique pour un nouveau scénario
     */
    public void reinitialiser() {
        historique.clear();
    }

    /**
     * Supprime la derniere entrée de l'historique
     */
    public void removeLast() {
        historique.removeLast();
    }

    /**
     * Initialise toutes les descriptions avec leurs variantes contextuelles
     */
    private void initialiserDescriptions() {

        // === ÉTAPE 0: Introduction ===
        descriptionsBase.put("proteger", new DescriptionContextuelle()
                // ==================== PAS DE DANGER ====================
                .ajouterVariante(GenerateurDialogueKey.DANGER_AUCUN.getKey(),
                        "vous apercevez un collègue effondré au sol. Que faites-vous ?")

                // ==================== DANGER MÉCANIQUE ====================
                // Mécanique + Arrêter (cesserDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_MECANIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_STOPABLE.getKey()),
                        "une machine heurte violemment votre collègue. Vous entendez le bruit du moteur qui tourne encore. Que faites-vous ?")

                // Mécanique + Baliser (baliserDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_MECANIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_BALISABLE.getKey()),
                        "vous découvrez un collègue au sol près d'une machine. Vous remarquez que le passage est libre et que d'autres collègues circulent dans les environs. Que faites-vous ?")

                // Mécanique + Évacuer (eloignerVictimeDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_MECANIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_EVACUABLE.getKey()),
                        "vous découvrez un collègue inconscient, une partie de son corps est sous une machine. Que faites-vous ?")

                // ==================== DANGER ÉLECTRIQUE ====================
                // Électrique + Arrêter (cesserDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_STOPABLE.getKey()),
                        "votre collègue s'effondre brusquement en touchant un équipement. Vous apercevez des câbles endommagés et entendez un grésillement. Que faites-vous ?")

                // Électrique + Baliser (baliserDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_BALISABLE.getKey()),
                        "vous trouvez un collègue au sol. Un câble dénudé pend à proximité, accessible aux passants. Que faites-vous ?")

                // Électrique + Évacuer (eloignerVictimeDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_EVACUABLE.getKey()),
                        "votre collègue gît inconscient, sa main est en contact avec un câble abîmé. Que faites-vous ?")

                // ==================== DANGER CHIMIQUE ====================
                // Chimique + Arrêter (cesserDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_CHIMIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_STOPABLE.getKey()),
                        "un bidon se renverse sur votre collègue qui s'écroule. Le liquide continue de s'écouler du conteneur. Que faites-vous ?")

                // Chimique + Baliser (baliserDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_CHIMIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_BALISABLE.getKey()),
                        "vous découvrez un collègue au sol entouré de flacons renversés. Des vapeurs s'échappent et la zone n'est pas signalée. Que faites-vous ?")

                // Chimique + Évacuer (eloignerVictimeDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_CHIMIQUE.getKey(),
                                GenerateurDialogueKey.DANGER_EVACUABLE.getKey()),
                        "votre collègue est inconscient, sa peau et ses vêtements sont imbibés d'un liquide inconnu. Que faites-vous ?")

                // ==================== DANGER ATMOSPHÉRIQUE ====================
                // Atmosphérique + Arrêter (cesserDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey(),
                                GenerateurDialogueKey.DANGER_STOPABLE.getKey()),
                        "votre collègue s'effondre en se tenant la gorge. Vous percevez une odeur étrange et remarquez une valve ouverte. Que faites-vous ?")

                // Atmosphérique + Baliser (baliserDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey(),
                                GenerateurDialogueKey.DANGER_BALISABLE.getKey()),
                        "vous trouvez un collègue inconscient dans un local confiné. L'air vous semble difficile à respirer et l'accès est libre. Que faites-vous ?")

                // Atmosphérique + Évacuer (eloignerVictimeDanger)
                .ajouterAvecPlusieurs(List.of(
                                GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey(),
                                GenerateurDialogueKey.DANGER_EVACUABLE.getKey()),
                        "votre collègue est allongé inconscient dans une zone où vous commencez à avoir du mal à respirer. Que faites-vous ?")
        );



        // ETAPE 1 : Dangers prevenus ===
        /*Contrairement aux autres descriptions, ils s'agit de réponse à une bonne réponse et pas ine intérogation du joueur*/
        descriptionsBase.put("cesserDanger", new DescriptionContextuelle()
                .ajouterVariante(GenerateurDialogueKey.DANGER_MECANIQUE.getKey(), "Vous arrêtez immédiatement la machine.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey(), "Vous coupez le courant au disjoncteur.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_CHIMIQUE.getKey(), "Vous arrêtez la fuite du produit chimique.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey(), "Vous aérez la zone en ouvrant les issues."));

        descriptionsBase.put("baliserDanger", new DescriptionContextuelle()
                .ajouterVariante(GenerateurDialogueKey.DANGER_MECANIQUE.getKey(), "Vous placez des barrières autour de la machine.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey(), "Vous balisez la zone autour du câble électrique.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_CHIMIQUE.getKey(), "Vous délimitez la zone contaminée.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey(), "Vous signalez la zone irrespirable."));

        descriptionsBase.put("eloignerVictimeDanger", new DescriptionContextuelle()
                .ajouterVariante(GenerateurDialogueKey.DANGER_MECANIQUE.getKey(), "Vous éloignez prudemment la victime de la machine.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey(), "Vous dégagez la victime du câble électrique avec un objet isolant.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_CHIMIQUE.getKey(), "Vous évacuez la victime hors de la zone contaminée.")
                .ajouterVariante(GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey(), "Vous extrayez la victime vers une zone aérée."));

        descriptionsBase.put(GenerateurDialogueKey.DANGER_NO_PREVENTION.getKey(), new DescriptionContextuelle()
                .ajouterVariante(GenerateurDialogueKey.DANGER_AUCUN.getKey(), "Vous êtes en sécurité.")
        );

        descriptionsBase.put("examinerEtatVictime", new DescriptionContextuelle()
                .ajouterVariante(null,"Maintenant qu'aucun danger immédiat n'est présent, que faites-vous ?")
        );


        // === ÉTAPE 2: FIRST_CHECK (Vérifications prioritaires) ===

        // 1. Vérification du saignement abondant (FIRST CHECK), Cette vérification est faite pour tous les dangers SAUF ATMOSPHERE
        descriptionsBase.put("saignementAbondant", new DescriptionContextuelle()
                // FIRST CHECK - Description par défaut (sans danger)
                .ajouterVariante(GenerateurDialogueKey.DANGER_AUCUN.getKey(),
                        "Vous examinez rapidement la victime. Que devez-vous faire en priorité ?")

                // FIRST CHECK - Après danger mécanique
                .ajouterVariante(GenerateurDialogueKey.DANGER_MECANIQUE.getKey(),
                        "Maintenant que le danger mécanique est écarté, vous inspectez la victime. Que devez-vous faire en priorité ?")

                // FIRST CHECK - Après danger électrique
                .ajouterVariante(GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey(),
                        "Le courant est coupé, vous pouvez approcher la victime en toute sécurité. Que devez-vous faire en priorité ?")

                // FIRST CHECK - Après danger chimique
                .ajouterVariante(GenerateurDialogueKey.DANGER_CHIMIQUE.getKey(),
                        "La victime est maintenant hors de la zone contaminée. Que devez-vous faire en priorité ?")

        );

        // 2. Vérification de l'obstruction respiratoire (FIRST CHECK)
        // Cette vérification est faite UNIQUEMENT pour le danger ATMOSPHERE
        descriptionsBase.put("plusDuToutRespirer", new DescriptionContextuelle()
                // FIRST CHECK - Après danger atmosphérique
                .ajouterVariante(GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey(),
                        "Vous avez extrait la victime de la zone toxique vers un endroit aéré. Que devez-vous faire en priorité ?")

                // FIRST CHECK - Si pas de danger atmosphérique (cas général)
                .ajouterVariante(null,
                        "Vous observez attentivement l'état de la victime. Que devez-vous faire en priorité ?")

        );



        // === ÉTAPE 3: ALERTE ===
        descriptionsBase.put("appelerNumeroUrgence", new DescriptionContextuelle()

                // ========== AFFLICTIONS URGENTES ==========

                // Saignement abondant
                .ajouterVariante("saignementAbondant",
                        "La victime présente un saignement abondant qui nécessite une intervention immédiate. Que faites-vous ?")

                // Saignement + danger mécanique
                .ajouterAvecPlusieurs(List.of("saignementAbondant", GenerateurDialogueKey.DANGER_MECANIQUE.getKey()),
                        "Suite au choc avec la machine, la victime saigne abondamment. La situation est critique. Que faites-vous ?")

                // Obstruction des voies respiratoires (étouffement)
                .ajouterVariante("plusDuToutRespirer",
                        "La victime s'étouffe et ne peut plus respirer. Elle porte ses mains à sa gorge. Que faites-vous ?")

                // Étouffement + danger atmosphérique
                .ajouterAvecPlusieurs(List.of("plusDuToutRespirer", GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey()),
                        "Maintenant hors de la zone toxique, vous constatez que la victime s'étouffe, ses voies respiratoires sont bloquées. Que faites-vous ?")

                // ========== AFFLICTIONS CONSCIENTES ==========

                // Victime confuse/désorientée
                .ajouterVariante("victimeConfuse",
                        "La victime est consciente mais complètement désorientée. Elle ne semble pas comprendre ce qui s'est passé. Que faites-vous ?")

                // Confusion + danger électrique
                .ajouterAvecPlusieurs(List.of("victimeConfuse", GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey()),
                        "Suite à l'électrocution, la victime est consciente mais en état de choc et très confuse. Que faites-vous ?")

                // Victime avec brûlures
                .ajouterVariante("victimeBrulure",
                        "La victime est consciente et présente des brûlures importantes. Elle souffre visiblement. Que faites-vous ?")

                // Brûlures + danger chimique
                .ajouterAvecPlusieurs(List.of("victimeBrulure", GenerateurDialogueKey.DANGER_CHIMIQUE.getKey()),
                        "La victime présente des brûlures chimiques étendues sur la peau. La douleur est intense. Que faites-vous ?")

                // Brûlures + danger électrique
                .ajouterAvecPlusieurs(List.of("victimeBrulure", GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey()),
                        "Vous constatez des brûlures électriques caractéristiques sur la victime consciente. Que faites-vous ?")

                // Victime traumatisée (choc violent)
                .ajouterVariante("victimeRecuTraumatisme",
                        "La victime est consciente mais se plaint de douleurs intenses suite à un choc violent. Que faites-vous ?")

                // Traumatisme + danger mécanique
                .ajouterAvecPlusieurs(List.of("victimeRecuTraumatisme", GenerateurDialogueKey.DANGER_MECANIQUE.getKey()),
                        "Suite à l'impact avec la machine, la victime souffre d'un traumatisme important. Elle reste consciente mais immobile. Que faites-vous ?")

                // ========== AFFLICTIONS INCONSCIENTES ==========

                // Victime inconsciente qui respire
                .ajouterVariante("victimeRespire",
                        "La victime est inconsciente mais vous constatez qu'elle respire encore. Que faites-vous ?")

                // Respire + danger électrique
                .ajouterAvecPlusieurs(List.of("victimeRespire", GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey()),
                        "Après l'électrocution, la victime est inconsciente. Vous êtes soulagé de constater qu'elle respire. Que faites-vous ?")

                // Respire + danger atmosphérique
                .ajouterAvecPlusieurs(List.of("victimeRespire", GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey()),
                        "Maintenant à l'air libre, la victime reste inconsciente mais respire faiblement. Que faites-vous ?")

                // Victime inconsciente qui ne respire pas (URGENCE VITALE)
                .ajouterVariante("victimeRespirePas",
                        "La victime est inconsciente et ne respire pas. C'est une urgence vitale ! Que faites-vous ?")

                // Ne respire pas + danger atmosphérique
                .ajouterAvecPlusieurs(List.of("victimeRespirePas", GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey()),
                        "Malgré l'évacuation de la zone toxique, la victime ne respire toujours pas. L'arrêt respiratoire a eu lieu. Que faites-vous ?")

                // Description par défaut (au cas où)
                .ajouterVariante(null,
                        "La victime nécessite une prise en charge urgente. Que faites-vous ?")
        );



        // === ÉTAPE 4: TRAITEMENTS ===

        // 1. Traitement du saignement abondant
        descriptionsBase.put("cesserSaignement", new DescriptionContextuelle()
                // Par défaut
                .ajouterVariante("saignementAbondant",
                        "Le sang continue de s'écouler de la plaie. Les secours vous ont donné leurs instructions. Quelle est la première action à effectuer ?")

                // Avec danger mécanique
                .ajouterAvecPlusieurs(List.of("saignementAbondant", GenerateurDialogueKey.DANGER_MECANIQUE.getKey()),
                        "La blessure provoquée par la machine saigne toujours activement. Vous êtes en ligne avec les urgences. Que devez-vous faire immédiatement ?")
        );

        // 2. Traitement de l'obstruction des voies respiratoires
        descriptionsBase.put("victimeObstructionVoieRespiratoire", new DescriptionContextuelle()
                // Par défaut
                .ajouterVariante("plusDuToutRespirer",
                        "La victime est toujours consciente mais incapable de tousser ou de parler. Ses lèvres commencent à bleuir. Les secours vous guident. Quelle manœuvre devez-vous pratiquer ?")

                // Avec danger atmosphérique
                .ajouterAvecPlusieurs(List.of("plusDuToutRespirer", GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey()),
                        "Loin de la zone toxique, la victime suffoque toujours, un objet semble bloquer sa respiration. Le régulateur vous donne des instructions. Que faites-vous ?")
        );

        // 3. Victime inconsciente qui respire - Position Latérale de Sécurité
        descriptionsBase.put("victimeInconscienteRespire", new DescriptionContextuelle()
                // Par défaut
                .ajouterVariante("victimeRespire",
                        "La victime est allongée sur le dos, inconsciente mais avec une respiration régulière. Pour éviter tout risque, quelle position devez-vous lui donner ?")

                // Avec danger électrique
                .ajouterAvecPlusieurs(List.of("victimeRespire", GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey()),
                        "Suite au choc électrique, votre collègue reste inconscient mais respire normalement. Les secours vous conseillent de sécuriser sa position. Comment la placez-vous ?")

                // Avec danger atmosphérique
                .ajouterAvecPlusieurs(List.of("victimeRespire", GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey()),
                        "À l'air libre, la victime est toujours inconsciente. Sa respiration est faible mais présente. Dans quelle position devez-vous l'installer en attendant les secours ?")
        );

        // 4. Victime inconsciente qui ne respire pas - RCP
        descriptionsBase.put("victimeInconscienteNeRespirePas", new DescriptionContextuelle()
                // Par défaut
                .ajouterVariante("victimeRespirePas",
                        "La victime est sur le dos, inconsciente, sans respiration visible. Les secours arrivent dans quelques minutes. Que devez-vous faire immédiatement pour maintenir la circulation ?")

                // Avec danger atmosphérique
                .ajouterAvecPlusieurs(List.of("victimeRespirePas", GenerateurDialogueKey.DANGER_ATMOSPHERE.getKey()),
                        "Hors de la zone contaminée, la victime ne montre aucun signe de respiration. Le régulateur du SAMU vous demande d'agir tout de suite. Quelle technique devez-vous appliquer ?")
        );

        // 5. Victime confuse - Surveillance et réconfort
        descriptionsBase.put("victimeConscienteConfuse", new DescriptionContextuelle()
                // Par défaut
                .ajouterVariante("victimeConfuse",
                        "La victime vous regarde sans vous reconnaître, elle pose les mêmes questions plusieurs fois. Les secours vous demandent de la garder éveillée. Comment l'accompagnez-vous ?")

                // Avec danger électrique
                .ajouterAvecPlusieurs(List.of("victimeConfuse", GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey()),
                        "Après l'électrocution, votre collègue semble perdu, il ne sait plus où il est. Les urgences vous conseillent de surveiller son état. Que faites-vous en priorité ?")
        );

        // 6. Victime avec brûlures - Refroidissement
        descriptionsBase.put("laverVictimeConscienteBruler", new DescriptionContextuelle()
                // Par défaut
                .ajouterVariante("victimeBrulure",
                        "Les brûlures sont rouges et la victime grimace de douleur. Les secours vous indiquent la première chose à faire. Quel geste devez-vous effectuer ?")

                // Avec danger chimique
                .ajouterAvecPlusieurs(List.of("victimeBrulure", GenerateurDialogueKey.DANGER_CHIMIQUE.getKey()),
                        "La peau exposée au produit chimique montre des lésions. Le régulateur insiste sur l'urgence. Quelle action devez-vous entreprendre sans délai ?")

                // Avec danger électrique
                .ajouterAvecPlusieurs(List.of("victimeBrulure", GenerateurDialogueKey.DANGER_ELECTRIQUE.getKey()),
                        "Des marques de brûlure apparaissent aux points de contact électrique. Les secours vous donnent une consigne claire. Que devez-vous faire ?")
        );

        // 7. Victime traumatisée - Immobilisation
        descriptionsBase.put("victimeConscienteTraumatisme", new DescriptionContextuelle()
                // Par défaut
                .ajouterVariante("victimeRecuTraumatisme",
                        "La victime se plaint de douleurs au dos et au cou après la chute. Les secours insistent sur un point crucial. Que devez-vous absolument respecter ?")

                // Avec danger mécanique
                .ajouterAvecPlusieurs(List.of("victimeRecuTraumatisme", GenerateurDialogueKey.DANGER_MECANIQUE.getKey()),
                        "Suite au choc avec la machine, votre collègue souffre mais reste lucide. Le SAMU vous met en garde contre un risque majeur. Quelle est votre priorité ?")
        );


        // === FIN Guidée par les urgentistes ===
        descriptionsBase.put("aideADistance", new DescriptionContextuelle()
                // 1. Saignement abondant - Guidage secours
                .ajouterVariante("cesserSaignement", "Vous comprimez fermement la plaie pour stopper le saignement. Que faites-vous en dernier?")
                // 2. Obstruction des voies respiratoires - Guidage secours
                .ajouterVariante("victimeObstructionVoieRespiratoire", "Vous effectuez la manœuvre de Heimlich. Que faites-vous en dernier?")
                // 3. Victime inconsciente qui respire - Guidage secours
                .ajouterVariante("victimeInconscienteRespire", "Vous placez la victime en Position Latérale de Sécurité (PLS). Que faites-vous en dernier?")
                // 4. Victime inconsciente qui ne respire pas - Guidage secours
                .ajouterVariante("victimeInconscienteNeRespirePas", "Vous débutez immédiatement le massage cardiaque. Que faites-vous en dernier?")
                // 5. Victime confuse - Guidage secours
                .ajouterVariante("victimeConscienteConfuse", "Vous rassurez la victime et la maintenez au calme. Que faites-vous en dernier?")
                // 6. Victime avec brûlures - Guidage secours
                .ajouterVariante("laverVictimeConscienteBruler", "Vous refroidissez les brûlures à l'eau courante pendant 10 minutes. Que faites-vous en dernier?")
                // 7. Victime traumatisée - Guidage secours
                .ajouterVariante("victimeConscienteTraumatisme", "Vous évitez de mobiliser la victime et la maintenez immobile. Que faites-vous en dernier?")
        );
    }

    /**
     * Classe interne pour gérer les descriptions contextuelles
     */
    private static class DescriptionContextuelle {
        private String descriptionParDefaut; //description si contexte vide, évitez d'en dépendre
        private HashMap<String, String> variantesSimples;
        private HashMap<List<String>, String> variantesMultiples;

        public DescriptionContextuelle() {
            this.variantesSimples = new HashMap<>();
            this.variantesMultiples = new HashMap<>();
        }


        /**
         * ajoute une variante avec une clé de contexte en prerequis
         * @param contexte la clé devant etre contenu dans l'historique afin d'utiliser cette variante
         */
        public DescriptionContextuelle ajouterVariante(String contexte, String description) {
            if (contexte == null) {
                this.descriptionParDefaut = description;
            } else {
                variantesSimples.put(contexte, description);
            }
            return this;
        }

        /**
         * ajoute une variante avec une liste de clé de contexte en prerequis
         * @param contextes liste de clé devants toutes etre contenus dans l'historique
         *                  afin d'utiliser cette variante
         */
        public DescriptionContextuelle ajouterAvecPlusieurs(List<String> contextes, String description) {
            variantesMultiples.put(new ArrayList<>(contextes), description);
            return this;
        }

        public String getDescriptionPourContexte(ArrayList<String> historique) {
            // Vérifie d'abord les variantes multiples (plus spécifiques)
            for (Map.Entry<List<String>,String> entry : variantesMultiples.entrySet()) {
                List<String> contextesRequis = entry.getKey();
                boolean tousPresents = true;
                for (String keyContexte : contextesRequis) {
                    if (!contientPictogramme(historique, keyContexte)) {
                        tousPresents = false;
                        break;
                    }
                }
                if (tousPresents) {
                    return entry.getValue();
                }
            }

            // Vérifie les variantes simples (dans l'ordre inverse pour prendre le plus récent)
            for (int i = historique.size() - 1; i >= 0; i--) {
                String nom = historique.get(i);
                if (variantesSimples.containsKey(nom)) {
                    return variantesSimples.get(nom);
                }
            }

            // Retourne la description par défaut
            return descriptionParDefaut != null ? descriptionParDefaut : "Description non disponible";
        }
        /*verifie que l'historique contiens bien la clé*/
        private boolean contientPictogramme(ArrayList<String> historique, String key) {
            for (String nomDansHistorique : historique) {
                if (nomDansHistorique.equals(key)) {
                    return true;
                }
            }
            return false;
        }
    }
}