<?php
    // Importation de toutes les possibilités
    require_once("ChampTexte.php");
    require_once("ChampEmail.php");
    require_once("ChampNombre.php");
    require_once("ChampCheckbox.php");
    require_once("ChampRadio.php");
    require_once("ChampSelect.php");
    require_once("ChampFile.php");
    require_once("ChampDate.php");
    require_once("ChampGroupeDebut.php");
    require_once("ChampGroupeFin.php");
    require_once("ChampTexte_.php");
    class ChampFactory {

        // Mapping : String réel => Nom de la Classe PHP
        private static array $mapping = [
            'text'      => 'ChampTexte',
            'email'     => 'ChampEmail',
            'number'    => 'ChampNombre',
            'checkbox'  => 'ChampCheckbox',
            'radio'     => 'ChampRadio',
            'select'    => 'ChampSelect',
            'file'      => 'ChampFile',
            'date'      => 'ChampDate',
            'groupeD'   => 'ChampGroupeDebut',
            'groupeF'   => 'ChampGroupeFin',
            'texte_'    => 'ChampTexte_'
        ];

        public static function creer(string $typeBDD): ChampInterface {

            if (array_key_exists($typeBDD, self::$mapping)) {
                return new self::$mapping[$typeBDD];
            }

            // par défaut
            return new ChampTexte();
        }
    }
?>