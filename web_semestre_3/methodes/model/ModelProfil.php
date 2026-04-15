<?php
use importExport\importExport;
function exportDuFormulaire(importExport $exporteur){
    try {
        $name = $exporteur->exportFormulaire();
        $exporteur::send_file($name);
    } catch (Exception $e) {
        throw $e;
    }
}


