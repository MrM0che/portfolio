<?php
session_start();

// Vérification de la session
if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"] || !isset($_POST["idUser"])){
    header("location: ../index.php");
    exit();
}

// --- INCLUSIONS DES DÉPENDANCES ---
require("../methodes/vue/BurgerItem.php");
require("../methodes/vue/pageBuild.php");
require("../methodes/methodes_BD/connexionPDO.php");
require("../methodes/methodes_formulaire/FormulaireRepository.php");
require("../methodes/methodes_formulaire/ChampFactory.php");
require("../methodes/model/ModelGestionAdherents.php");
require dirname(__DIR__)."/methodes/utiles/CSStools.php";

$pdo = connexionPDO::connectBD();

$idUser = "";
$nomUser = "";
$prenomUser = "";
$mailUser = "";
$roleUser = 1;
$envoie = false;
$fichier = array();
$donneesPlus = array();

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
    $fichier[] = $id;
}

if ($envoie) {
    updateAdherent($pdo, $idUser, $nomUser, $prenomUser, $mailUser, $roleUser);
    foreach ($donneesPlus as $id => $value) {
        updateDonneesPlus($pdo, $idUser, $id, $value);
    }
    foreach ($fichier as $value) {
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
    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js" defer></script>
    <script src="../JS/PDFGenerator.js" defer></script>

    <script src="../JS/burgerScript.js" defer></script>
    <script src="../JS/colorThemeScript.js" defer></script>
</head>
<body>

<?php
// Affichage du menu
printHeader(true,false);
printBurger(BurgerItem::GESTION);
?>

<main class="py-4">
    <div class="container">
        <div class="mb-3">
            <a href="GestionAdherents.php" class="btn colorReversed">
                <i class="fa-solid fa-arrow-left me-2"></i>Retour
            </a>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4 p-3 shadow-sm colorStandard">
            <h2 class="h4 m-0 ">Formulaire</h2>

            <div class="d-flex gap-2">
                <button type="button" id="btn-pdf" class="btn colorOutline">
                    <i class="fa-solid fa-file-pdf me-2"></i>Télécharger en PDF
                </button>
            </div>
        </div>

        <div class="card p-5 shadow-lg colorBackground colorOutline" id="form-to-print">
            <form action="User.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="idUser" value="<?php echo $_POST['idUser'];?>">
                <div class="position-relative border p-3 rounded mb-2 shadow-sm champ-card colorReversed">
                    <label for="role">Selectionner le role du membre</label>
                    <select class="form-select colorStandard" id="role" name="rolePersonne">
                        <option value="0" disabled>Sélectionner un rôle</option>
                        <option value="1"<?php if ($_POST["rolePersonne"] == 1) {echo " selected";} ?>>Adhérent</option>
                        <option value="2"<?php if ($_POST["rolePersonne"] == 2) {echo " selected";} ?>>Membre du bureau</option>
                    </select>
                </div>
                <div id="toPDF">
                    <?php
                    foreach ($Champs AS $field) {
                    if ($field["container"]) {
                        $repo->affichageGroupe($field);
                    } else {
                    ?>
                        <div class="position-relative p-3 mb-2 rounded shadow-sm champ-card colorStandard colorOutline">
                    <?php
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
