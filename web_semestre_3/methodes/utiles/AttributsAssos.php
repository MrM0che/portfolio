<?php

    /**
     * Enumeration définisant les attributs standards d'un adhérant de l'association
     */
    enum AttributsAssos : string
    {
        case ID = 'idAsso';
        case NOM = 'nom';
        case TEL = 'numTel';
        case ADRESSE = 'adresse';
        case VILLE = 'ville';
        case CODEPOSTAL = 'codePostal';

        case MAIL = 'mail';
    }

?>