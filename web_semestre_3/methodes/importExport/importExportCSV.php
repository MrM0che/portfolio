<?php

namespace importExport;

use connexionPDO;
use PDO;
use PDOException;
use RequeteSQL;
require_once "importExport.php";

class importExportCSV implements importExport
{
    /** Separe 2 valeurs differente */
    public const SEPARATEUR_CSV = ";"; /*const equivaut à final ET static en Java*/
    /** Separe une designation de sa valeur */
    public const SEPARATEUR_CLE_VALEUR = "=>";

    /** indique qu'une ligne designe un GROUPE*/
    public const PREFIXE_GROUPE = "G";

    /** indique qu'une ligne designe un CHAMP*/
    public const PREFIXE_CHAMP = "C";
    /** indique qu'une ligne designe une OPTION (de champ)*/
    public const PREFIXE_OPTION = "O";



    /**
     * Partie statique du nom (sans extentions) du fichier géneré correspondant au formulaire
     */
    public string $formName = "formulaire";
    /**
     * Partie statique du nom (sans extentions) du fichier géneré correspondant a la liste des utilisateurs
     */
    public string $userListName = "exportUtilisateurs";
    /**
     * Partie statique du nom (sans extentions) du fichier géneré correspondant a la liste des parametres
     */
    public string $paramName = "exportParametre";

    /**
     * exporte les utilisateurs affichées sur la vue dans un fichier CSV incluant les attributs séléctionnées
     * @param array|null $attributsVue : attributs de la requete faite pour l'affichage sur la page
     * @param array|null $attributsStandardExport : attributs standard (cf enum AttributsUtilisateurs) à exporter
     * @param array|null $attributsPersonalises : attributs liée à un champ personalisé
     * @return string le nom du fichier généré
     */
    public function exportUser(?array $attributsVue, ?array $attributsStandardExport, ?array $attributsPersonalises) : string
    {
        $pdo = connexionPDO::connectBD();

        $fullFileName = $this->userListName."_".uniqid().".csv";

        $subQuerry = RequeteSQL::buildSousRequeteAttributsStandard($attributsVue,null);
        $querry = RequeteSQL::buildRequeteInformationComplementaire($attributsStandardExport,$attributsPersonalises,$subQuerry);

        $info = $pdo -> prepare($querry);
        $info -> execute();

        $output="";
        while($row = $info->fetch()) {
            foreach ($row as $key => $value) {
                $output .= $key . self::SEPARATEUR_CLE_VALEUR . $value . self::SEPARATEUR_CSV;
            }
            $output .= "\n"; /*passage à l'utilisateur suivant*/
        }

        if (file_put_contents(self::PATH . $fullFileName, $output) === false) {
            throw new Exception("Une erreur à eu lieu lors de l'écriture");
        }

        return $fullFileName;
    }

    public function importUser(string $pathVersCSV)
    {
        if(!file_exists($pathVersCSV)) {
            throw new \Exception("Impossible de trouver le fichier CSV");
        }
        if (pathinfo($pathVersCSV, PATHINFO_EXTENSION) != "csv") {
            throw new \Exception("Ce fichier n'est pas un CSV");
        }

        /*recuperation des données*/
        $data = array();
        $file = file($pathVersCSV, FILE_IGNORE_NEW_LINES);
        foreach ($file as $line) {

            $ensembleAttributValeur = explode(self::SEPARATEUR_CSV, $line);

            if(!str_contains($line,\AttributsUtilisateurs::ID->value.self::SEPARATEUR_CLE_VALEUR)){
                throw new \Exception("pas d'identifiant pour l'utilisateur : CSV Invalide");
            }

            $dataOfUser = array();

            foreach ($ensembleAttributValeur as $element) {
                $attributValeur = explode(self::SEPARATEUR_CLE_VALEUR, $element);
                if(!array_key_exists(1,$attributValeur)){ /*si la valeur est null, l'element n'existe pas alors on le crée*/
                    $attributValeur[1] = "";
                }
                $dataOfUser[$attributValeur[0]] = $attributValeur[1];
            }

            /*Verifier que toutes les attributs sont dans le CSV afin d'eviter un import incomplet*/
            foreach(getCriteresStandard() as $nomBDduCritere => $nomCompletDuCritere){
                if (!array_key_exists($nomBDduCritere,$dataOfUser)) {
                    throw new \Exception("Le critere ".$nomCompletDuCritere . " n'est pas inclus dans le CSV");
                }
            }

            $data[] = $dataOfUser;
        }

        /*Insertion des données via une transaction*/
        $pdo = connexionPDO::connectBD();
        $pdo->beginTransaction();
        try {
            $requetesSQL = RequeteSQL::buildTransactionImportUser($pdo,$data);
            foreach ($requetesSQL AS $requete) {
                $pdo->exec($requete);
            }
            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw new PDOException('Erreur lors l\'import des adhérants, les opérations ont été annulées');
        }

    }

    /**
     * Exporte le formulaire dans un fichier CSV permettant de l'importer dans une autre instance
     * du site
     * @return string le nom du fichier généré
     */
    public function exportFormulaire() : string
    {
        $fullFileName = $this->formName."_".uniqid().".csv";

        $output = "";

        /*export des groupes*/
        $requetesSQL = "SELECT idGroupe,groupe,texte,titre,image,ordre FROM groupe WHERE idGroupe != 1 ORDER BY groupe ASC";
        $pdo = connexionPDO::connectBD();
        $querry = $pdo-> prepare($requetesSQL);
        $querry->execute();
        if($querry->rowCount() >= 1){ /*il peut n'y avoie aucun groupe, donc la boucle doit etre ignorable*/
            while ($row = $querry->fetch()) {
                $output .= self::PREFIXE_GROUPE.self::SEPARATEUR_CSV
                    .$row['idGroupe'].self::SEPARATEUR_CSV
                    .$row['groupe'].self::SEPARATEUR_CSV
                    .$row['texte'].self::SEPARATEUR_CSV
                    .$row['titre'].self::SEPARATEUR_CSV
                    .$row['image'].self::SEPARATEUR_CSV
                    .$row['ordre']."\n";
            }
        }


        /*export des champs*/
        $requetesSQL = "SELECT id,type_champ ,label ,ordre ,groupe ,placeholder_text, obligatoire FROM formulaire_champs
                                                    WHERE id NOT IN (SELECT champ FROM champStandard) ORDER BY ordre ASC";
        $querry = $pdo-> prepare($requetesSQL);
        $querry -> execute();
        if($querry->rowCount() <= 0){
            throw new \Exception("Le formulaire est vide, l'import est impossible");
        }

        while ($row = $querry->fetch()) {
            $output .= self::PREFIXE_CHAMP.self::SEPARATEUR_CSV
                        .$row['id'].self::SEPARATEUR_CSV
                        .$row['type_champ'].self::SEPARATEUR_CSV
                        .$row['label'].self::SEPARATEUR_CSV
                        .$row['ordre'].self::SEPARATEUR_CSV
                        .$row['groupe'].self::SEPARATEUR_CSV
                        .$row['placeholder_text'].self::SEPARATEUR_CSV
                        .$row['obligatoire']."\n";
        }

        /*export des options*/
        $requetesSQL = "SELECT idOptions,label,valeur,champ FROM options";
        $querry = $pdo-> prepare($requetesSQL);
        $querry -> execute();
        if($querry->rowCount() >= 1){
            while ($row = $querry->fetch()) {
                $output .= self::PREFIXE_OPTION.self::SEPARATEUR_CSV
                    .$row['idOptions'].self::SEPARATEUR_CSV
                    .$row['label'].self::SEPARATEUR_CSV
                    .$row['valeur'].self::SEPARATEUR_CSV
                    .$row['champ']."\n";
            }
        }

        if (file_put_contents(self::PATH . $fullFileName, $output) === false) {
            throw new Exception("Une erreur à eu lieu lors de l'écriture");
        }

        return $fullFileName;

    }

    public function importFormulaire(string $pathVersCSV)
    {
        $data = file($pathVersCSV);

        $csvData = array();
        $csvData["groupes"] = array();
        $csvData["champs"] = array();
        $csvData["options"] = array();

        foreach ($data as $line) {
            $attributs = explode(self::SEPARATEUR_CSV, $line);
            if($attributs[0] == self::PREFIXE_GROUPE){

                $array = array(
                    'idGroupe'  => empty($attributs[1])?null:$attributs[1],
                    'groupe'    => empty($attributs[2])?null:$attributs[2],
                    'texte'     => empty($attributs[3])?"":$attributs[3],
                    'titre'     => empty($attributs[4])?"":$attributs[4],
                    'image'     => empty($attributs[5])?"":$attributs[5],
                    'ordre'     => empty($attributs[6])?null:$attributs[6]
                );
                $csvData["groupes"][] = $array;
            } else if($attributs[0] == self::PREFIXE_CHAMP){
                $array = array(
                    'id'             => empty($attributs[1])?null:$attributs[1],
                    'type_champ'     => empty($attributs[2])?"":$attributs[2],
                    'label'          => empty($attributs[3])?"":$attributs[3],
                    'ordre'          => empty($attributs[4])?null:$attributs[4],
                    'groupe'         => empty($attributs[5])?null:$attributs[5],
                    'placeholder'    => empty($attributs[6])?"":$attributs[6],
                    'obligatoire'    => empty($attributs[7])?null:trim($attributs[7]) //enleve l'espace inutile
                );
                $csvData["champs"][] = $array;
            } else {
                $array = array(
                    'idOption'  => empty($attributs[1])?null:$attributs[1],
                    'label'     => empty($attributs[2])?"":$attributs[2],
                    'valeur'   => $attributs[3],
                    'champ'     => empty($attributs[4])?null:$attributs[4],
                );

                $csvData["options"][] = $array;
            }
        }




        $pdo = connexionPDO::connectBD();
        try {
            $pdo->beginTransaction();
            $pdo->exec(RequeteSQL::buildEmptyTableRequest("fichier"));
            $pdo->exec(RequeteSQL::buildEmptyTableRequest("infoComplementaire"));
            $pdo->exec(RequeteSQL::buildEmptyTableRequest("options"));
            $pdo->exec(RequeteSQL::buildEmptyChampPersonalisees());
            $pdo->exec(RequeteSQL::buildEmptyGroupe());
            foreach ($csvData['groupes'] as $groupeData) {
                $querry = $pdo->prepare("INSERT INTO groupe (idGroupe,groupe,texte,titre,image,ordre) 
                                                        VALUES (:idGroupe,:groupe,:texte,:titre,:image,:ordre);");
                $querry->bindParam(':idGroupe', $groupeData['idGroupe']);
                $querry->bindParam(':groupe', $groupeData['groupe']);
                $querry->bindParam(':texte', $groupeData['texte']);
                $querry->bindParam(':titre', $groupeData['titre']);
                $querry->bindParam(':image', $groupeData['image']);
                $querry->bindParam(':ordre', $groupeData['ordre']);

                $querry->execute();
            }
            foreach ($csvData['champs'] as $champData) {

                $querry = $pdo->prepare("INSERT INTO formulaire_champs (id,type_champ,label,ordre,placeholder_text,obligatoire,groupe) 
                                                        VALUES (:id,:type,:label,:ordre,:placeholder_text,:obligatoire,:groupe);");
                $querry->bindParam(':id', $champData['id']);
                $querry->bindParam(':type', $champData['type_champ']);
                $querry->bindParam(':label', $champData['label']);
                $querry->bindParam(':ordre', $champData['ordre']);
                $querry->bindParam(':placeholder_text', $champData['placeholder_text']);
                $querry->bindParam(':obligatoire', $champData['obligatoire']);
                $querry->bindParam(':groupe', $champData['groupe']);

                $querry->execute();
            }
            foreach ($csvData['options'] as $optionData) {

                $querry = $pdo->prepare("INSERT INTO options (idOptions, label, valeur, champ) 
                                                        VALUES (:idOption,:label,:valeur,:champ);");
                $querry->bindParam(':idOption', $optionData['idOption']);
                $querry->bindParam(':label', $optionData['label']);
                $querry->bindParam(':valeur', $optionData['valeur']);
                $querry->bindParam(':champ', $optionData['champ']);

                $querry->execute();
            }
            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw new \Exception("Erreur lors de l'import du formulaire, opération annulé<br>".$e->getMessage());
        }


    }

    public function importParametreAsso(string $pathVersCSV){

        if(!file_exists($pathVersCSV)) {
            throw new \Exception("Impossible de trouver le fichier CSV");
        }
        if (pathinfo($pathVersCSV, PATHINFO_EXTENSION) != "csv") {
            throw new \Exception("Ce fichier n'est pas un CSV");
        }

        /*recuperation des données*/
        $data = array();
        $file = file($pathVersCSV, FILE_IGNORE_NEW_LINES);

        $ensembleAttributValeur = explode(self::SEPARATEUR_CSV, $file[0]);

        if (!str_contains($file[0], \AttributsAssos::ID->value . self::SEPARATEUR_CLE_VALEUR)) {
            throw new \Exception("pas d'identifiant pour l'asso : CSV Invalide");
        }


        $couleurs = explode(self::SEPARATEUR_CSV, $file[1]);
        $dataCouleur = array(
            \ColorType::MAIN_1->value => $couleurs[0],
            \ColorType::MAIN_2->value => $couleurs[1],
            \ColorType::MAIN_3->value => $couleurs[2],
            \ColorType::BASE_1->value => $couleurs[3],
            \ColorType::BASE_2->value => $couleurs[4],
            \ColorType::BASE_3->value => $couleurs[5]
        );

        regenCSS($dataCouleur);

        $dataOfAsso = array();
        foreach ($ensembleAttributValeur AS $line) {
            $paireCleValeur = explode(self::SEPARATEUR_CLE_VALEUR, $line);
            $dataOfAsso[$paireCleValeur[0]] = $paireCleValeur[1];
        }

        $requeteSqlImport = RequeteSQL::buildImportAsso($dataOfAsso);

        $pdo = connexionPDO::connectBD();
        $pdo->beginTransaction();
        try {
            $pdo->exec($requeteSqlImport);
            $pdo->commit();

            /*reactualiser les informations de l'asso apres l'update*/
            foreach ($dataOfAsso as $attribut => $valeur) {
                if ($attribut != "idAsso") {
                    $_SESSION["asso"][$attribut] = $valeur;
                }
            }
            $_SESSION["asso"]["adresseComplete"] = $_SESSION["asso"]["adresse"].", ".$_SESSION["asso"]["codePostal"]." ".$_SESSION["asso"]["ville"];
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw new PDOException('Erreur lors l\'import des parametres, les opérations ont été annulées<br>'.$e->getMessage());
        }
    }

    public function exportParametreAsso(){
        $pdo = connexionPDO::connectBD();

        $fullFileName =  $this->paramName . "_" . uniqid() . ".csv";

        $requetesSQL = "SELECT idAsso, nom,numTel,adresse,ville,codePostal,mail FROM association";

        $querry = $pdo-> prepare($requetesSQL);
        $querry -> execute();

        $output="";
        while($row = $querry->fetch()) {
            foreach ($row as $key => $value) {
                if ($key == "idAsso") {
                    $output .= $key . self::SEPARATEUR_CLE_VALEUR . $value;
                } else {
                    $output .= self::SEPARATEUR_CSV . $key . self::SEPARATEUR_CLE_VALEUR . $value;
                }
            }
            $output .= "\n";
        }

        $couleurs = getColorsHexCodes();
        $i = 0;
        foreach($couleurs as $couleurUtilise){
            if ($i == 0){
                $output .= $couleurUtilise;
                $i = 1;
            } else {
                $output .= self::SEPARATEUR_CSV . $couleurUtilise;
            }
        }

        if (file_put_contents(self::PATH . $fullFileName, $output) === false) {
            throw new \Exception("Une erreur à eu lieu lors de l'écriture");
        }

        return $fullFileName;
    }

    /**
     * Déclanche le téléchargement du fichier par l'utilisateur et le supprime
     */
    public static function send_file($nomFichier){

        $cheminComplet = self::PATH . $nomFichier;

        if(!file_exists($cheminComplet)){
            throw new \Exception("Le fichier est introuvable");
        }


        // 2. Nettoyer le tampon de sortie (Output Buffer)
        // Cela supprime tout HTML/Espace qui aurait pu être généré avant cet appel
        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/csv');
        header("Content-Disposition: attachment; filename=\"$nomFichier\"");
        header('Content-Length: ' . filesize($cheminComplet));

        readfile($cheminComplet);


        ignore_user_abort(true); // Le script continue même si l'user coupe la connexion
        if (file_exists($cheminComplet)) {
            unlink($cheminComplet);
        }

        exit;
    }


}