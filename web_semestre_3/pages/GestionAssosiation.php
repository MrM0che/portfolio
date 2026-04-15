<?php

use importExport\importExportCSV;

ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    session_start();
    require dirname(__DIR__)."/methodes/methodes_BD/connexionPDO.php";
require dirname(__DIR__)."/methodes/methodes_BD/RequeteSQL.php";
    require dirname(__DIR__)."/methodes/model/ModelModificationAssociation.php";
    require("../methodes/model/ModelVerification.php");

    require dirname(__DIR__)."/methodes/vue/BurgerItem.php";
    require dirname(__DIR__)."/methodes/vue/pageBuild.php";
    require dirname(__DIR__) ."/methodes/importExport/importExportCSV.php";
    require dirname(__DIR__)."/methodes/utiles/AttributsAssos.php";


    require dirname(__DIR__)."/methodes/utiles/CSStools.php";
    //require dirname(__DIR__)."/methodes/utiles/ColorType.php";

    $erreurs = array(); /*varaible contenant les messages d'exceptions*/

    /* si la personne n'est pas connecter (access par lien) */
    if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]){
        header("location: ../index.php");
        exit();
    }
    $pdo = connexionPDO::connectBD();

    if (isset($_POST["action_export"])) {
        try {
            echo'export called';
            $export = new importExportCSV();
            exportParametreAsso($export);
        } catch (Exception $e) {
            $erreurs[] = "Erreur d'exportation : " . $e->getMessage();
        }
    }
    if (isset($_FILES['usersCSV'])) {
        try {
            $importeur = new importExportCSV();
            move_uploaded_file($_FILES["usersCSV"]["tmp_name"], dirname(__DIR__) . '/input/'.$_FILES['usersCSV']['name']);
            $importeur->importParametreAsso(dirname(__DIR__) . '/input/'.$_FILES['usersCSV']['name']);
        } catch (\Exception $e) {
            $erreurs[] = "Erreur d'importation : " . $e->getMessage();
        }
    }


    $toutValide = true;

    $isValideNom = true;
    $isValideNum = true;
    $isValideAdresse = true;
    $isValideVille = true;
    $isValideCP = true;
    $isValideMail = true;
    $isValideLogo = true;

    if (!isset($_POST["nom"]) || !verifLongeur($_POST["nom"], 50)){
        $toutValide = false;
        $isValideNom = false;
    } else {
        $isValideNom = true;
    }

    if (isset($_FILES["logo"]["name"]) && !empty($_FILES["logo"]["name"])){
        move_uploaded_file($_FILES["logo"]["tmp_name"], "../images/logo.png");
    }

    if (!isset($_POST["numTel"]) || !verifTel($_POST["numTel"])){
        $toutValide = false;
        $isValideNum = false;
    } else {
        $isValideNum = true;
    }

    if (!isset($_POST["adresse"]) || !verifLongeur($_POST["adresse"], 30)){
        $toutValide = false;
        $isValideAdresse = false;
    } else {
        $isValideAdresse = true;
    }

    if (!isset($_POST["ville"]) || !verifLongeur($_POST["ville"], 30)){
        $toutValide = false;
        $isValideVille = false;
    } else {
        $isValideVille = true;
    }

    if (!isset($_POST["codePostal"]) || !verifCodePostal($_POST["codePostal"])){
        $toutValide = false;
        $isValideCP = false;
    } else {
        $isValideCP = true;
    }

    if (!isset($_POST["mail"]) || !verifMail($_POST["mail"])){
        $toutValide = false;
        $isValideMail = false;
    } else {
        $isValideMail = true;
    }
    if($toutValide){
        foreach ($_SESSION["asso"] as $table => $donnees) {
            if ($table != "adresseComplete" && $_POST[$table] != $donnees) {
                modifierAsso($pdo, $table, $_POST[$table]);
            }

        }
        $_SESSION["asso"]["adresseComplete"] = $_POST["adresse"].", ".$_POST["codePostal"]." ".$_POST["ville"];

        $couleurs = array(
                ColorType::MAIN_1->value => $_POST[ColorType::MAIN_1->value],
                ColorType::MAIN_2->value => $_POST[ColorType::MAIN_2->value],
                ColorType::MAIN_3->value => $_POST[ColorType::MAIN_3->value],
                ColorType::BASE_1->value => $_POST[ColorType::BASE_1->value],
                ColorType::BASE_2->value => $_POST[ColorType::BASE_2->value],
                ColorType::BASE_3->value => $_POST[ColorType::BASE_3->value]
        );


        try {
            regenCSS($couleurs);
        } catch (Exception $e) {
            $erreurs[] = $e->getMessage();
        }
    }

?>
<!DOCTYPE html>
<html lang="fr" class="clair">
    <head>
        <meta charset="utf-8">
        <title>DataAssoc - Espace Admin</title>

        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
              integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
              crossorigin="anonymous">

        <link rel="stylesheet" href="../CSS/styles.css">
        <link rel="stylesheet" href="../CSS/colorSelector.css">

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

        <script src="../JS/burgerScript.js" defer></script>
        <script src="../JS/colorThemeScript.js" defer></script>
    </head>
    <body>
        <?php
        printHeader(true,false);
        printBurger(BurgerItem::PARAMETRE);
        ?>

        <main class="py-4">
            <div class="container">
                <div class="row g-4">
                    <?php
                        foreach ($erreurs as $erreur) {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'.$erreur.'</div>';
                        }

                    ?>

                    <?php if($_SESSION['user']['role']!= "adhérent"):?>

                        <div class="row g-4 align-self-center justify-content-center">
                            <div class="col-6 text-center">
                                <div class="btnBackground">
                                    <form method="post" action="GestionAssosiation.php">
                                        <button type="submit" class="btn colorReversed btnCol" name="action_export" id="exportButton">
                                            <i class="fa-solid fa-download"></i> Export
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-6 text-center">
                                <div class="btnBackground">
                                    <button class="btn colorReversed btnCol" name="action_import" id="importButton" data-bs-toggle="modal" data-bs-target="#modalImportVue">
                                        <i class="fa-solid fa-upload"></i> Import
                                    </button>
                                </div>
                            </div>
                            <br>
                        </div>
                    <?php endif; ?>

                    <div class="col-12">
                        <div class="dashboard-card ">
                            <div class="card-header colorReversed blockHeader">
                                Votre Association
                            </div>
                            <div class="card-body">
                                <form action="GestionAssosiation.php" method="post" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <?php

                                                if (!$isValideNom && isset($_POST['btnValider'])){
                                                    echo '<label for="inputTitre" class="form-label rouge">Titre de l\'association : la longueur doit être entre 1 et 50</label>';

                                                } else {
                                                    echo '<label for="inputTitre" class="form-label">Titre de l\'association</label>';

                                                }
                                                echo '<input type="text" class="form-control" id="inputTitre" name="nom" '.'value="'.htmlspecialchars($_SESSION["asso"]["nom"]).'">';
                                            ?>

                                        </div>
                                        <div class="col-md-6">
                                            <label for="inputLogo" class="form-label">Logo</label>
                                            <input type="file" class="form-control" id="inputLogo" name="logo" accept="image/png, image/jpeg, image/img">
                                        </div>

                                        <div class="col-md-3">
                                            <?php
                                                if (!$isValideNum && isset($_POST['btnValider'])){
                                                    echo '<label for="inputTel" class="form-label rouge">Numéro de téléphone : la longueur doit être égale à 10</label>';
                                                } else {
                                                    echo '<label for="inputTel" class="form-label">Numéro de téléphone</label>';
                                                }
                                                echo '<input type="tel" class="form-control" id="inputTel" name="numTel" value="'.htmlspecialchars($_SESSION["asso"]["numTel"]).'">';
                                            ?>


                                        </div>
                                        <div class="col-md-9">
                                            <?php
                                                if (!$isValideAdresse && isset($_POST['btnValider'])){
                                                    echo '<label for="inputAdresse" class="form-label rouge">Adresse : ne pas inclure la ville ou le code postal et la longueur ne doit pas dépasser 30</label>';
                                                } else {
                                                    echo '<label for="inputAdresse" class="form-label">Adresse</label>';
                                                }
                                                echo '<input type="text" class="form-control" id="inputAdresse" name="adresse" value="'.htmlspecialchars($_SESSION["asso"]["adresse"]).'">';
                                            ?>


                                        </div>

                                        <div class="col-md-6">
                                            <?php
                                                if (!$isValideCP && isset($_POST["codePostal"])){
                                                    echo '<label for="inputCP" class="form-label rouge">Code postal : la longueur doit être égale à 5</label>';
                                                } else {
                                                    echo '<label for="inputCP" class="form-label">Code postal</label>';
                                                }
                                                echo '<input type="text" class="form-control" id="inputCP" name="codePostal" value="'.htmlspecialchars($_SESSION["asso"]["codePostal"]).'">';
                                            ?>
                                        </div>

                                        <div class="col-md-6">
                                            <?php
                                                if (!$isValideVille && isset($_POST["ville"])){
                                                    echo '<label for="inputVille" class="form-label rouge">Ville : la longueur doit être entre 1 et 30</label>';
                                                } else {
                                                    echo '<label for="inputVille" class="form-label">Ville</label>';
                                                }
                                                echo '<input type="text" class="form-control" id="inputVille" name="ville" value="'.htmlspecialchars($_SESSION["asso"]["ville"]).'">';
                                            ?>
                                        </div>

                                        <div class="col-md-12">
                                            <?php
                                                if (!$isValideMail && isset($_POST["mail"])){
                                                    echo '<label for="inputEmail" class="form-label rouge">Adresse Email : la longueur doit être entre 1 et 30 et de format mail@mail.fr</label>';
                                                } else {
                                                    echo '<label for="inputEmail" class="form-label">Adresse Email</label>';
                                                }
                                                echo '<input type="email" class="form-control" id="inputEmail" name="mail" value="'.htmlspecialchars($_SESSION["asso"]["mail"]).'">';
                                            ?>
                                        </div>

                                        <div class="row mb-3 align-items-center">
                                            <label class="col-sm-3 col-form-label">
                                                Couleur principale des pages de l'association
                                            </label>
                                            <div class="col-sm-3">
                                                <div class="color-picker-container">
                                                    <?php
                                                        printMainColorSetter();
                                                    ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3 align-items-center">

                                            <label class="col-sm-3 col-form-label">
                                                Couleur secondaire des pages de l'association
                                            </label>
                                            <div class="col-sm-3">
                                                <div class="color-picker-container">
                                                    <?php
                                                    printBaseColorSetter();
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12 text-end mt-4">
                                            <button type="submit" class="btn colorReversed" name="btnValider">
                                                <i class="fa-solid fa-floppy-disk me-2"></i> Enregistrer
                                            </button>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalImportVue" aria-hidden="true">
                <form id="formImport" method="post" action="GestionAssosiation.php" enctype="multipart/form-data">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header colorReversed">
                                <div class="fs-5 fw-bold modal-title" id="modalExportLabel">
                                    Import de l'association
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body">
                                <div class="dashboard-card text-center  colorStandard">
                                    <div class="fs-3 fw-bold">
                                        Attention, il faut que le CSV contienne toutes les informations basiques (Attributs standards)
                                        liées aux paramètres de l'association importées afin de garantir un bon import
                                    </div>
                                </div>

                                <div>
                                    <div class="fs-5 fw-bold">Choix du fichier CSV</div><br>
                                    <input class="form-control" type="file" id="csvInput" name="usersCSV" accept="text/csv">
                                    <br>
                                </div>
                                <div>
                                    <input class="btn colorReversed" type="submit" value="Importer les parametres">
                                </div>

                            </div>
                            <div class="modal-footer">
                                <!--div vide qui stylise la fenetre-->
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>