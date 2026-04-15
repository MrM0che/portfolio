<?php
    session_start();
    require("../methodes/methodes_BD/connexionPDO.php");
    require("../methodes/model/ModelGestionAdherents.php");
    require dirname(__DIR__)."/methodes/utiles/CSStools.php";
    require("../methodes/vue/BurgerItem.php");
    require("../methodes/vue/pageBuild.php");
    require("../methodes/model/ModelVerification.php");
    /* si la personne n'est pas connecter (access par lien) */
    if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]){
        header("location: ../index.php");
        exit();
    }

    $erreurs = array(); /*varaible contenant les messages d'exceptions*/

    /* si la personne n'est pas connecter (access par lien) */
    if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]){
        header("location: ../index.php");
        exit();
    }
    $pdo = connexionPDO::connectBD();

    /*valeurs des champs */
    $valeurNom="";
    $valeurPrenom="";
    $valeurMail="";
    $valeurRole=0;
    $valeurLogin = "";
    $valeurMotDePasse = "";
    $valeurConfirmerMotDePasse = "";

    /* vérification formulaire pour l'ajout des membres*/
    $toutOk = true;

    $isPresentNomPersonne = false;
    $isPresentPrenomPersonne = false;
    $isPresentEmailPersonne = false;
    $isPresentLoginPersonne = false;
    $isPresentRolePersonne = false;
    $isPresentMotDePasse = false;
    $isPresentConfirmerMotDePasse = false;

    /* Nom */
    if(isset($_POST["nomPersonne"]) && verifLongeur($_POST["nomPersonne"], 30)) {
        $ispresentNomPersonne = true;
        $valeurNom = $_POST["nomPersonne"];
    } else {
        $toutOk = false;
        $ispresentNomPersonne = false;
    }

    /* Prenom */
    if(isset($_POST["prenomPersonne"]) && verifLongeur($_POST["prenomPersonne"], 30)) {
        $ispresentPrenomPersonne = true;
        $valeurPrenom = $_POST["prenomPersonne"];
    } else {
        $toutOk = false;
        $ispresentPrenomPersonne = false;
    }

    /* Email */
    if(isset($_POST["emailPersonne"]) && verifMail($_POST["emailPersonne"])) {
        $ispresentEmailPersonne = true;
        $valeurMail = $_POST["emailPersonne"];
    } else {
        $toutOk = false;
        $ispresentEmailPersonne = false;
    }

    /* Login */
    if(isset($_POST["loginPersonne"]) && verifLogin($_POST["loginPersonne"], 50)) {
        $ispresentLoginPersonne = true;
        $valeurLogin = $_POST["loginPersonne"];
    } else {
        $ispresentLoginPersonne = false;
    }

    /* Role */
    if(isset($_POST["rolePersonne"]) && $_POST["rolePersonne"] != 0) {
        $ispresentRolePersonne = true;
        $valeurRole = $_POST["rolePersonne"];
    } else {
        $toutOk = false;
        $ispresentRolePersonne = false;
    }

    /* mot de passe */
    if(isset($_POST["motDePasse"]) && verifMotDePasse($_POST["motDePasse"],8, 20)) {
        $isPresentMotDePasse = true;
        $valeurMotDePasse = $_POST["motDePasse"];
    } else {
        $toutOk = false;
        $isPresentMotDePasse = false;
    }

    /* confirmation mot de passe */
    if(isset($_POST["confirmerMotDePasse"]) && verifMotDePasse($_POST["motDePasse"],8, 20)
        && $_POST["confirmerMotDePasse"] == $_POST["motDePasse"]) {
        $isPresentConfirmerMotDePasse = true;
        $valeurConfirmerMotDePasse = $_POST["confirmerMotDePasse"];
    } else {
        $toutOk = false;
        $isPresentConfirmerMotDePasse = false;
    }

    if($toutOk && $ispresentLoginPersonne){
        addAdherent($pdo, $valeurNom, $valeurPrenom, $valeurLogin, $valeurMotDePasse, $valeurRole, $valeurMail);
        header("location: GestionAdherents.php");
        exit();
    } else if($toutOk){
        addAdherent($pdo, $valeurNom, $valeurPrenom, $valeurMail, $valeurMotDePasse, $valeurRole, $valeurMail);
        exit();
    }
?>
<!DOCTYPE html>
<html lang="fr" class="clair">
<head>
    <meta charset="utf-8">
    <title>DataAssoc - Ajout Utilisateur</title>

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

        <?php
        foreach ($erreurs as $erreur) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'.$erreur.'</div>';
        }

        ?>
        <div class="card">
            <div class="card-header colorReversed">
                    <i class="fa-solid fa-user-plus me-2"></i> Ajout d'une nouvelle personne
            </div>
            <div class="card-body colorStandard">
                <form id="formAjout" method="post" action="AjoutPersonne.php">
                    <div class="row">

                        <div class="col-md-6">
                            <?php
                            if (!$ispresentNomPersonne && isset($_POST['btnValider'])) {
                                echo '<label for="nom" class="form-label fw-bold rouge">Nom : la longueur doit être entre 1 et 30</label>';
                                echo '<input type="text" class="form-control" id="nom" name="nomPersonne" placeholder="Ex: Dupont">';
                            } else {
                                echo '<label for="nom" class="form-label fw-bold">Nom</label>';
                                echo '<input type="text" class="form-control" id="nom" name="nomPersonne" value="'.htmlspecialchars($valeurNom).'" placeholder="Ex: Dupont">';
                            }
                            ?>
                        </div>

                        <div class="col-md-6">
                            <?php
                            if (!$ispresentPrenomPersonne && isset($_POST['btnValider'])) {
                                echo '<label for="prenom" class="form-label fw-bold rouge">Prénom : la longueur doit être entre 1 et 30</label>';
                                echo '<input type="text" class="form-control" id="prenom" name="prenomPersonne" placeholder="Ex: Jean">';
                            } else {
                                echo '<label for="prenom" class="form-label fw-bold">Prénom</label>';
                                echo '<input type="text" class="form-control" id="prenom" name="prenomPersonne" value="'.htmlspecialchars($valeurPrenom).'" placeholder="Ex: Jean">';
                            }
                            ?>
                        </div>

                        <div class="col-12">
                            <?php
                            if (!$ispresentEmailPersonne && isset($_POST['btnValider'])) {
                                echo '<label for="email" class="form-label fw-bold rouge">Adresse E-mail : la longueur doit être entre 1 et 30 de format mail@mail.fr</label>';
                                echo '<input type="email" class="form-control" id="email" name="emailPersonne" placeholder="Ex: jean.dupont@asso.fr">';
                            } else {
                                echo '<label for="email" class="form-label fw-bold">Adresse E-mail</label>';
                                echo '<input type="email" class="form-control" id="email" name="emailPersonne" value="'.htmlspecialchars($valeurMail).'" placeholder="Ex: jean.dupont@asso.fr">';
                            }
                            ?>
                        </div>

                        <div class="col-12">
                            <hr class="mt-4">
                        </div>

                        <div class="col-md-6">
                            <?php
                            if (!$ispresentLoginPersonne && isset($_POST['btnValider'])) {
                                echo '<label for="login" class="form-label fw-bold rouge">Login : la longueur doit être entre 1 et 50</label>';
                                echo '<input type="text" class="form-control" id="login" name="loginPersonne" placeholder="Laisser vide pour utiliser l\'email">';
                            } else {
                                echo '<label for="login" class="form-label fw-bold">Login</label>';
                                echo '<input type="text" class="form-control" id="login" name="loginPersonne" value="'.htmlspecialchars($valeurLogin).'" placeholder="Laisser vide pour utiliser l\'email">';
                            }
                            ?>
                        </div>

                        <div class="col-md-6">
                            <?php
                            if (!$ispresentRolePersonne && isset($_POST['btnValider'])){
                                echo '<label for="role" class="form-label fw-bold rouge">Rôle</label>';
                            } else {
                                echo '<label for="role" class="form-label fw-bold">Rôle</label>';
                            }
                            ?>

                            <select class="form-select" id="role" name="rolePersonne">
                                <option value="0" disabled <?php if ($valeurRole == 0) {echo 'selected'; } ?> >Sélectionner un rôle</option>
                                <option value="1" <?php if ($valeurRole == 1) {echo 'selected'; } ?> >Adhérent</option>
                                <option value="2" <?php if ($valeurRole == 2) {echo 'selected'; } ?> >Membre du bureau</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <?php
                            if (!$isPresentMotDePasse && isset($_POST['btnValider'])) {
                                echo '<label for="motDePasse" class="form-label fw-bold rouge">Mot de passe : la longueur doit être entre 8 et 20 et doit contenir 1 majuscule, 1 minuscule, 1 nombre, 1 caractère spécial</label>';
                                echo '<input type="password" class="form-control" id="motDePasse" name="motDePasse">';
                            } else {
                                echo '<label for="motDePasse" class="form-label fw-bold">Mot de passe</label>';
                                echo '<input type="password" class="form-control" id="motDePasse" name="motDePasse" value="'.htmlspecialchars($valeurMotDePasse).'" 
                                                placeholder="la longueur doit être entre 8 et 20 et doit contenir 1 majuscule, 1 minuscule, 1 nombre, 1 caractère spécial"  >';
                            }
                            ?>
                        </div>

                        <div class="col-12">
                            <?php
                            if (!$isPresentConfirmerMotDePasse && isset($_POST['btnValider'])) {
                                echo '<label for="confirmerMotDePasse" class="form-label fw-bold rouge">Confirmer le mot de passe : le mot de passe doit être le même que celui entré précédemment</label>';
                                echo '<input type="password" class="form-control" id="confirmerMotDePasse" name="confirmerMotDePasse">';
                            } else {
                                echo '<label for="confirmerMotDePasse" class="form-label fw-bold">Confirmer le mot de passe</label>';
                                echo '<input type="password" class="form-control" id="confirmerMotDePasse" name="confirmerMotDePasse" value="'.htmlspecialchars($valeurConfirmerMotDePasse).'">';
                            }
                            ?>

                        </div>

                    </div>
                    <br>
                    <div>
                        <a href="GestionAdherents.php" class="btn colorOutline" >
                            <i class="fa-solid fa-xmark me-2"></i> Retour
                        </a>
                        <button type="submit" class="btn colorReversed" name="btnValider">
                            <i class="fa-solid fa-check me-2"></i> Valider l'ajout
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer colorReversed">
                <!--div de decoration-->
            </div>
        </div>
    </div>
</main>
</body>
</html>