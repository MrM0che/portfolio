<?php
    use importExport\importExport;
    use importExport\importExportCSV;

    function modifierAsso($pdo, $nomTable, $nom){
        try {
            $stmt = $pdo->prepare("UPDATE association set $nomTable = :leNom WHERE idAsso = 1");
            $stmt->bindParam(":leNom", $nom);
            $stmt->execute();
            $_SESSION["asso"][$nomTable] = $nom;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    function exportParametreAsso(\importExport\importExport $importExport){

        $nomFichierGenere = $importExport->exportParametreAsso();
        $importExport::send_file($nomFichierGenere);
    }
?>