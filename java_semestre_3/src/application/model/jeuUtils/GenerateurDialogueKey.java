package application.model.jeuUtils;

/**
 * Valeurs pouvant ajouter du contexte à GenerateurDialogue
 */
public enum GenerateurDialogueKey {

    /**Type de danger : mecanique*/
    DANGER_MECANIQUE("dangerMecanique"),
    /**Type de danger : electrique*/
    DANGER_ELECTRIQUE("dangerElectrique"),
    /**Type de danger : chimique*/
    DANGER_CHIMIQUE("dangerChimique"),
    /**Type de danger : athmospherique*/
    DANGER_ATMOSPHERE("atmosphereSuffocante"),
    /**Type de danger : aucun*/
    DANGER_AUCUN("pasDeDanger"),


    /** Niveau de prevention possible du danger (si le type n'est pas DANGER_PARTIE)*/
    DANGER_STOPABLE("dangerStopable"),
    /** Niveau de prevention possible du danger (si le type n'est pas DANGER_PARTIE)*/
    DANGER_BALISABLE("dangerBalisable"),
    /** Niveau de prevention possible du danger (si le type n'est pas DANGER_PARTIE)*/
    DANGER_EVACUABLE("dangerEvacuable"),
    /** complement de DANGER_AUCUN, equivaut à l'abscence de prevention à faire*/
    DANGER_NO_PREVENTION("dangerNoPrevention"),

    FIRST_CHECK_BLEEDING("bleeding"),
    FIRST_CHECK_CHOCKING("chocking"),
    FIRST_CHECK_DONE("firstCheckDone"),

    VICTIME_CONSCIENTE("victimeConsciente"),
    VICTIME_INCONSCIENTE("victimeInconsciente");



    private String key;
    GenerateurDialogueKey(String key) {
        this.key = key;
    }

    public String getKey() {
        return key;
    }

}
