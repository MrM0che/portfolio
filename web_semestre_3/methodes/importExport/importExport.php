<?php

namespace importExport;

/**
 * Interface d'importExport
 *
 */
interface importExport{

    public const string PATH = "../output/";

    /**
     * exporte la séléction des utilisateurs sous un format dans le serveur
     * @param array|null $attributsVue attributs du filtre de la liste
     * @param array|null $attributsStandardExport attributs standards que l'utilisateur souhaite garder
     * @param array|null $attributsPersonalises attributs associées aux champs personalisées que l'utilisateur souhaite garder
     */
    public function exportUser(array|null $attributsVue, array|null $attributsStandardExport, array|null $attributsPersonalises);
    public function importUser(string $pathVersCSV);

    /**
     * exporte le formulaire sous un format et propose à l'utilisateur de la télécharger
     */
    public function exportFormulaire();
    public function importFormulaire(string $pathVersCSV);

    /**
     * exporte les parametres sous un format et propose à l'utilisateur de la télécharger
     */
    public function exportParametreAsso();
    public function importParametreAsso(string $pathVersCSV);

    public static function send_file($nomFichier);
}