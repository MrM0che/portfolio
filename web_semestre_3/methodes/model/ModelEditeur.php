<?php
use importExport\importExport;
function importFormulaire(importExport $importeur,string $cheminComplet){

    if (!file_exists($cheminComplet)) {
        throw new Exception("Le fichier ".$cheminComplet." n'existe pas");
    }
    try {
        $importeur->importFormulaire($cheminComplet);
    } catch (Exception $e) {
        throw new Exception('Impossible d\'importer le formulaire avec le fichier '.$cheminComplet.'<br>'.$e->getMessage());
    } finally {
        /*suppression du fichier importé*/
        ignore_user_abort(true);
        if (file_exists($cheminComplet)) {
            unlink($cheminComplet);
        }
    }

}