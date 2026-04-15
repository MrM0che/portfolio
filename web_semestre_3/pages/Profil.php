<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Vérification de la session
if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]){
    header("location: ../index.php");
    exit();
}

// dépendances
require("../methodes/vue/BurgerItem.php");
require("../methodes/vue/pageBuild.php");
require("../methodes/methodes_formulaire/FormulaireRepository.php");
require("../methodes/methodes_formulaire/ChampFactory.php");
require "../methodes/utiles/CSStools.php";
require_once("../methodes/methodes_BD/connexionPDO.php");
require("../methodes/model/ModelGestionAdherents.php");
require_once "../methodes/utiles/StatutUser.php";
require_once "../methodes/model/ModelProfil.php";
require_once "../methodes/importExport/importExport.php";
require_once "../methodes/importExport/importExportCSV.php";

use importExport\importExportCSV;

/* Vérification de la connexion */
if (!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]) {
    header("location: ../index.php");
    exit();
}

$pdo = connexionPDO::connectBD();

/*varables profil*/
$idUser = $_SESSION["user"]['idUser'];
$nomUser = $_SESSION["user"]['nom'];
$prenomUser = $_SESSION["user"]['prenom'];
$mailUser = $_SESSION["user"]['mail'];
$roleUser = statutUser::stringToValue($_SESSION["user"]['role']);
$envoie = false;
$fichierUtilisateur = array();
$donneesPlus = array();

$errorList = array();

$nomFichier="";

/*variables import/export formulaire*/

$demandeForm="";

if(isset($_POST['exportForm'])){
    $demandeForm=$_POST['exportForm'];
}
/*traitement exports*/
if ($demandeForm=="true") {
    try {
        $importeur = new importExportCSV();
        exportDuFormulaire($importeur);
    } catch (Exception $e) {
        $errorList [] = $e->getMessage();
    }
} else {
    $demandeForm = "false";
}

/*recuperation des information de l'utilisateur*/
foreach ($_POST as $id => $value) {
    if ($id == "idUser") {
        $idUser = $value;
    } else if ($id == "1") {
        $nomUser = $value;
    } else if ($id == "2") {
        $prenomUser = $value;
    } else if ($id == "3") {
        $mailUser = $value;
    } else if ($id == "rolePersonne") {
        $roleUser = $value;
    } else if ($id == "envoie") {
        $envoie = $value;
    } else if (preg_match("/^checkbox.*$/", $id)) {
        $trueId = substr($id, strpos($id, "_")+1);
        if (isset($donneesPlus[$trueId])) {
            $donneesPlus[$trueId] .= ",";
        } else {
            $donneesPlus[$trueId] = "";
        }
        $donneesPlus[$trueId] .= $value;
    } else {
        $donneesPlus[$id] = $value;
    }
}

foreach ($_FILES as $id => $value) {
    if(!empty($value['name'])){
        $fichierUtilisateur[] = $id;
    }
}

if ($envoie) {
    updateAdherent($pdo, $idUser, $nomUser, $prenomUser, $mailUser, $roleUser);
    $_SESSION["user"]['nom'] = $nomUser;
    $_SESSION["user"]['prenom'] = $prenomUser;
    $_SESSION["user"]['mail'] = $mailUser;
    foreach ($donneesPlus as $id => $value) {
        updateDonneesPlus($pdo, $idUser, $id, $value);
    }

    foreach ($fichierUtilisateur as $value) {
        $idFichier = $value;
        $type = substr($_FILES[$value]["name"],strpos($_FILES[$value]["name"],"."));
        $nomFichier = "../fichier/".$idUser."_".$idFichier.$type;
        move_uploaded_file($_FILES[$value]["tmp_name"], $nomFichier);
        updateFichier($pdo, $idUser, $idFichier, $nomFichier);
    }
}

// Récupération des champs
$repo = FormulaireRepository::getInstance();
$Champs = $repo->getChamps($idUser);
$_SESSION["modifUser"] = array();
$_SESSION["modifUser"]["nom"] = $nomUser;
$_SESSION["modifUser"]["prenom"] = $prenomUser;
$_SESSION["modifUser"]["mail"] = $mailUser;
?>

<!DOCTYPE html>
<html lang="fr" class="clair">
<head>
    <title>Aperçu du Formulaire</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/styles.css">
    <link rel="stylesheet" href="../CSS/colorSelector.css">
    <link rel="stylesheet" href="../CSS/styleFormulaire.css">
    <link rel="stylesheet" href="../CSS/formulaire.css">
    <script src="../JS/colorThemeScript.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="../JS/burgerScript.js" defer></script>
    <script src="../JS/PDFGenerator.js" defer></script>
</head>
<body>
<?php
// Affichage du menu
printHeader(true,false);
printBurger(BurgerItem::PROFILE);
?>

<main class="py-4">
    <div class="container">


        <?php
        /*impression des erreurs*/
        if(!empty($errorList)){
            foreach($errorList as $error){
                echo '<div class="alert alert-danger" role="alert">'.$error.'</div>';
            }
        }
        ?>
        <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded shadow-sm colorReversedBackground">
            <div>
                <h2 class="h4 m-0 ">Formulaire</h2>
            </div>

            <div class="d-flex gap-2">
                <button type="button" id="btn-pdf" class="btn colorOutlineReversed">
                    <i class="fa-solid fa-file-pdf me-2"></i>Télécharger en PDF
                </button>

                <?php if( $_SESSION["user"]["role"] === "administrateur"): ?>
                <form method="post" action="Profil.php">
                    <input type="hidden" name="exportForm" value="true">
                    <input type="hidden" name="nomFichier" value="<?php echo $nomFichier ?>">
                    <button type="submit" class="btn colorStandard">
                        <i class="fa-solid fa-file-export me-2"></i>Exporter
                    </button>
                </form>
                <div>
                    <a href="Editeur.php" class="btn colorStandard">
                        <i class="fa-solid fa-pen-to-square me-2"></i>Éditer
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card p-5 shadow-lg colorBackground colorOutline">
            <form id="form-content" action="Profil.php" method="post" enctype="multipart/form-data">
                <div id="toPDF">
                    <?php
                        foreach ($Champs AS $field) {
                            if ($field["container"]) {
                                $repo->affichageGroupe($field);
                            } else {
                                echo '<div class="position-relative p-3 rounded mb-2 shadow-sm champ-card colorStandard colorOutline">';
                                $objetChamp = ChampFactory::creer($field['type']);

                                $id = $field['id'];
                                $placeholder = $field['placeholder_text'] ?? '';
                                $label = $field['label'];
                                $obligatoire = $field['obligatoire'];
                                $info = $field['info'];

                                try {
                                    echo $objetChamp->renderHtml($id ,$placeholder, $label, $obligatoire, $info);
                                } catch (PDOException $e) {
                                    echo "impossible de charger le champ";
                                }
                                echo '</div>';
                            }
                        }
                    ?>
                </div>
                <div class="text-end">
                    <div class="colorReversed"><hr></div>
                    <div class="card colorBackground colorOutline text-center p-3">
                        En validant ce formulaire, vous acceptez que l'association <?php echo $_SESSION["asso"]["nom"];?>
                        collecte et traite les données renseignées pour la gestion de votre adhésion,
                        le suivi de votre dossier de membre et l’organisation des activités associatives.
                        L’association veille à l’exactitude des informations traitées et peut procéder à leur mise à jour pour assurer la bonne gestion de votre dossier.
                        <br><br>
                        Conformément au RGPD, vous disposez d’un droit d’accès, de rectification, de portabilité et de suppression de vos données.
                        Vous pouvez exercer ces droits à tout moment en nous contactant via l'onglet contact.
                    </div><br>
                    <button type="submit" class="btn colorReversed px-4" name='envoie' value='true'>
                        Mettre à jour le formulaire
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>

</body>
</html>
