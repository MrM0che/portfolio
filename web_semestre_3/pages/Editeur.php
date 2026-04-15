<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"] || $_SESSION["user"]["role"] != "administrateur"){
    header("location: ../index.php");
    exit();
}

if (!isset($_POST["action"])) {
    unset($_SESSION["groupe"]);
}

require("../methodes/methodes_BD/connexionPDO.php");
require_once("../methodes/model/ModelGestionAdherents.php");

require("../methodes/vue/BurgerItem.php");
require("../methodes/vue/pageBuild.php");

require dirname(__DIR__)."/methodes/utiles/CSStools.php";

require(__DIR__. "/../methodes/methodes_formulaire/FormulaireRepository.php");
require(__DIR__. "/../methodes/methodes_formulaire/ChampFactory.php");

require_once "../methodes/importExport/importExport.php";
require_once "../methodes/importExport/importExportCSV.php";
use importExport\importExport;
use importExport\importExportCSV;

require_once "../methodes/model/ModelEditeur.php";

$repo = FormulaireRepository::getInstance();

$erreurs = array(); /*liste des erreurs*/

/*chargement des variables deja existantes*/
if(isset($_POST["obligatoire"]) && $_POST["obligatoire"]){
    $obligatoire = false;
} else {
    $obligatoire = true;
}

if(isset($_POST["active"]) && $_POST["active"]){
    $active = false;
} else {
    $active = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_field':
                try {
                    $type = $_POST['field_type'];
                    $label = trim($_POST['field_label']);
                    $placeholder = isset($_POST['field_placeholder']) ? trim($_POST['field_placeholder']) : '';
                    $repo->ajouterChamp($type, $label, $placeholder);
                } catch (Exception $e) {
                    $erreurs[] = $e->getMessage();
                }
                break;

            case 'delete_field':
                try {
                    $repo->supprimerChamp($_POST['field_id']);
                } catch (Exception $e) {
                    $erreurs[] = $e->getMessage();
                }
                break;
            case 'delete_groupe':
                try {
                    $repo->deleteGroupe($_POST['field_id']);
                } catch (Exception $e) {
                    $erreurs[] = $e->getMessage();
                }
                break;
            case 'delete_fin_groupe':
                $repo->openGroupe($_POST['field_id']);
                break;
            case 'update_field':
                $repo->updateChamp($obligatoire, $_POST['field_id']);
                break;
            case 'update_standard':
                $repo->updateChampS($active, $_POST['field_id']);
                break;
            case 'addImage':
                $repo->addImageG($_POST['field_id'],$_FILES['fichier']);
                break;
            case 'importForm':
                try {
                    if(isset($_FILES['formCsv']) && !empty($_FILES['formCsv']['full_path'])){
                        move_uploaded_file($_FILES["formCsv"]["tmp_name"] , "../input/".$_FILES["formCsv"]["name"]);
                        importFormulaire(new importExportCSV(), "../input/".$_FILES["formCsv"]["name"]);
                    } else {
                        $erreurs[] = "Vous n'avez pas sélectionné de fichier";
                    }
                } catch (Exception $e) {
                    $erreurs[] = $e->getMessage();
                }
                break;
        }
    }
//    header("Location: " . $_SERVER['PHP_SELF']);
//    exit();
}

$Champs = $repo->getChamps();
?>

<!DOCTYPE html>
<html lang="fr" class="clair">
<head>
    <title>Édition Collaborative POO</title>
    <meta charset="UTF-8">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../CSS/styles.css">
    <link rel="stylesheet" href="../CSS/colorSelector.css">
    <link rel="stylesheet" href="../CSS/styleediteur.css">

    <script src="../JS/colorThemeScript.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="../JS/burgerScript.js" defer></script>
</head>
<body>
<?php
    printHeader(true,false);
    printBurger(BurgerItem::PROFILE);
?>
<main class="py-4">
    <div class="container">

        <?php
            if (!empty($erreurs)) {
                foreach ($erreurs as $erreur) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'.$erreur.'</div>';
                }
            }

        ?>


        <div class="">
            <a href="Profil.php" class="btn colorReversed">
                <i class="fa-solid fa-arrow-left me-2"></i>Retour au profil
            </a>
        </div><br>

        <div class="dashboard-card colorStandard">
            <div class="text-center fs-2 colorStandard fw-bold"> Éditeur de Formulaire </div>
            <div class="row">
                <div class="col-md-4 border-end">
                    <div class="fs-4 colorStandard fw-bold">Ajouter un champ</div>

                    <form method="POST" action="Editeur.php" class="d-flex flex-column gap-3 card p-3 colorStandard colorOutline">
                        <input type="hidden" name="action" value="add_field">

                        <div>
                            <label class="form-label fw-bold">Type de champ</label>
                            <select name="field_type" class="form-select">
                                <option disabled>-- Champs standard --</option>
                                <option value="text">Texte</option>
                                <option value="number">Nombre</option>
                                <option value="email">Email</option>
                                <option value="date">Date</option>
                                <option value="checkbox">Case à cocher</option>
                                <option value="radio">Radio</option>
                                <option value="select">Menu déroulant</option>
                                <option value="file">Dépot de fichier</option>
                                <option disabled>-- Groupe --</option>
                                <option value="groupeD">Début de Groupe</option>
                                <option disabled>-- Texte --</option>
                                <option value="texte_">Titre</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Titre</label>
                            <input type="text" name="field_label" class="form-control" required>
                        </div>

                        <div>
                            <label class="form-label fw-bold">Texte indicatif</label>
                            <input type="text" name="field_placeholder" class="form-control">
                        </div>

                        <button type="submit" class="btn colorReversed w-100 mt-2">
                            <i class="fa-solid fa-plus me-2"></i>Ajouter le champ
                        </button>
                    </form>
                    <form method="POST" action="Editeur.php" class="d-flex flex-column gap-3 card p-3 colorStandard colorOutline">
                        <input type="hidden" name="action" value="add_field">
                        <input type="hidden" name="field_label" value="fin">
                        <button type="submit" name="field_type" value="groupeF" class="btn colorReversed w-100 mt-2">
                            Fermer le groupe
                        </button>
                    </form>
                    <br><br>

                    <div class="fs-4 colorStandard fw-bold">Importer un Formulaire</div>

                    <form method="POST" action="Editeur.php" class="d-flex flex-column gap-3 card p-3 colorStandard colorOutline" enctype="multipart/form-data">

                        <div class="fs-5 fw-bold">Attention, importer un formulaire supprimera l'ancien et efface toute les données associé</div>

                        <input type="hidden" name="action" value="importForm">

                        <input type="file" name="formCsv" class="form-control colorBackground colorOutline" accept="text/csv">

                        <button type="submit" class="btn btn-danger w-100 mt-2">
                            <i class="fa-solid fa-plus me-2"></i>Importer le formulaire
                        </button>
                    </form>
                </div>

                <div class="col-md-8">
                    <div class="fs-4 colorStandard fw-bold">Aperçu du Formulaire</div>
                    <div id="preview">
                        <?php

                        foreach ($Champs AS $field) {
                            if ($field["container"]) {
                                $repo->affichageGroupe($field, true);
                            } else {
                                $objetChamp = ChampFactory::creer($field['type']);

                                $id = $field['id'];
                                $placeholder = $field['placeholder'] ?? '';
                                $label = $field['label'];
                                $obligatoire = $field['obligatoire'];
                        ?>
                                <div class="position-relative p-3 rounded  mb-2 champ-card colorStandard colorOutline">

                                    <div class="champ-btn-pos">
                                        <?php if ($field["type"] != "checkbox") { ?>
                                        <form method="POST" action="Editeur.php" class="d-inline">
                                            <input type="hidden" name="action" value="update_field">
                                            <input type="hidden" name="field_id" value="<?= $id ?>">
                                            <button class="btn colorReversed" name="obligatoire" type="submit" value="<?php echo $obligatoire ?>">
                                                obligatoire
                                            </button>
                                        </form>
                                        <?php } ?>
                                        <form method="POST" action="Editeur.php" class="d-inline">
                                            <input type="hidden" name="action" value="delete_field">
                                            <input type="hidden" name="field_id" value="<?= $id ?>">
                                            <button type="submit" class="btn btn-sm text-danger p-0 border-0 bg-transparent">
                                                <i class="fa-solid fa-xmark colorBackground"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <?php
                                    try {
                                        echo $objetChamp->renderHtml($id ,$placeholder, $label, $obligatoire,'');
                                    } catch (PDOException $e) {
                                        echo "impossible de charger le champ";
                                    }
                                    ?>
                                </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>