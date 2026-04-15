<?php
    $racine = dirname(__DIR__);
    require $racine."/methodes/methodes_BD/connexionPDO.php";
    require $racine."/methodes/model/ModelAuthentification.php";
    require $racine."/methodes/model/ModelCreationAssociation.php";
    require $racine."/methodes/utiles/CSStools.php";
    require_once $racine."/methodes/utiles/ColorType.php";
    require $racine."/methodes/model/ModelVerification.php";
    require $racine."/methodes/vue/pageBuild.php";


    $pdo = connexionPDO::connectBD();
    if (doesAssocExist($pdo)){
        header("location: ../index.php");
        exit();
    }

    /*Test de l'existance des variables du formulaire*/
    $toutValide = true;

    $erreurs = [];

    $isValideNomAsso = true;
    $isValideNumAsso = true;
    $isValideAdresseAsso = true;
    $isValideVilleAsso = true;
    $isValideCPAsso = true;
    $isValideMailAsso = true;
    $isValideLogo = true;

    if (!isset($_POST["nomAsso"]) || !verifLongeur($_POST["nomAsso"], 50) ){
        $toutValide = false;
        $isValideNomAsso = false;
    }

    if (!isset($_FILES["logo"]["name"]) || empty($_FILES["logo"]["name"])){
        $toutValide = false;
        $isValideLogo = false;
    } else {
        move_uploaded_file($_FILES["logo"]["tmp_name"], "../images/logo.png");
    }

    if (!isset($_POST["numTel"]) || !verifTel($_POST["numTel"])){
        $toutValide = false;
        $isValideNumAsso = false;
    }

    if (!isset($_POST["adresse"]) || !verifLongeur($_POST["adresse"], 30)){
        $toutValide = false;
        $isValideAdresseAsso = false;
    }

    if (!isset($_POST["ville"]) || !verifLongeur($_POST["ville"], 30)){
        $toutValide = false;
        $isValideVilleAsso = false;
    }

    if (!isset($_POST["cp"]) || !verifCodePostal($_POST["cp"])){
        $toutValide = false;
        $isValideCPAsso = false;
    }

    if (!isset($_POST["mail"]) || !verifMail($_POST["mail"])){
        $toutValide = false;
        $isValideMailAsso = false;
    }


    /* vérification formulaire pour l'ajout des membres*/

    $isPresentNomPersonne = false;
    $isPresentPrenomPersonne = false;
    $isPresentEmailPersonne = false;
    $isPresentLoginPersonne = false;
    $isPresentMotDePasse = false;
    $isPresentConfirmerMotDePasse = false;


    /*valeurs des champs */
    $valeurNom="";
    $valeurPrenom="";
    $valeurMail="";
    $valeurLogin = "";
    $valeurMotDePasse = "";
    $valeurConfirmerMotDePasse = "";

    /* Nom */
    if(isset($_POST["nomPersonne"]) && verifLongeur($_POST["nomPersonne"], 30)) {
        $ispresentNomPersonne = true;
        $valeurNom = $_POST["nomPersonne"];
    } else {
        $toutValide = false;
        $ispresentNomPersonne = false;
    }

    /* Prenom */
    if(isset($_POST["prenomPersonne"]) && verifLongeur($_POST["prenomPersonne"], 30)) {
        $ispresentPrenomPersonne = true;
        $valeurPrenom = $_POST["prenomPersonne"];
    } else {
        $toutValide = false;
        $ispresentPrenomPersonne = false;
    }

    /* Email */
    if(isset($_POST["emailPersonne"]) && verifMail($_POST["emailPersonne"])) {
        $ispresentEmailPersonne = true;
        $valeurMail = $_POST["emailPersonne"];
    } else {
        $toutValide = false;
        $ispresentEmailPersonne = false;
    }

    /* Login */
    if(isset($_POST["loginPersonne"]) && verifLogin($_POST["loginPersonne"], 50)) {
        $ispresentLoginPersonne = true;
        $valeurLogin = $_POST["loginPersonne"];
    } else {
        $ispresentLoginPersonne = false;
    }


    /* mot de passe */
    if(isset($_POST["motDePasse"]) && verifMotDePasse($_POST["motDePasse"],8, 20)) {
        $isPresentMotDePasse = true;
        $valeurMotDePasse = $_POST["motDePasse"];
    } else {
        $toutValide = false;
        $isPresentMotDePasse = false;
    }

    /* confirmation mot de passe */
    if(isset($_POST["confirmerMotDePasse"]) && $_POST["confirmerMotDePasse"] == $valeurMotDePasse && verifMotDePasse($_POST["motDePasse"],8, 20)) {
        $isPresentConfirmerMotDePasse = true;
        $valeurConfirmerMotDePasse = $_POST["confirmerMotDePasse"];
    } else {
        $toutValide = false;
        $isPresentConfirmerMotDePasse = false;
    }

    if($toutValide){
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

        try {
            $pdo->beginTransaction();
            insertAsso($pdo, $_POST["nomAsso"], $_POST["numTel"], $_POST["adresse"], $_POST["ville"], $_POST["cp"], $_POST["mail"]);
            if(!$valeurLogin == ""){
                insertAdmin($pdo, $valeurNom, $valeurPrenom, $valeurMail,$valeurLogin, $valeurMotDePasse);
            } else {
                insertAdmin($pdo, $valeurNom, $valeurPrenom, $valeurMail,$valeurMail, $valeurMotDePasse);
            }
            insertFormulaire($pdo);
            $pdo->commit();
            header("location: ../index.php");
            exit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = $e->getMessage();
        }
    }
?>
<!DOCTYPE html>
<html lang="fr" class="clair">
    <head>
        <title>Création de association</title>
        <meta charset="UTF-8" lang="fr">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
              integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
              crossorigin="anonymous">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

        <link rel="stylesheet" href="../CSS/styles.css">
        <link rel="stylesheet" href="../CSS/styleFirstLogin.css">
        <link rel="stylesheet" href="../CSS/colorSelector.css">

        <script src="../JS/colorThemeScript.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    </head>

    <body>
        <!--Header-->
        <?php
        printHeader(false, false);
        ?>
        <?php
        foreach ($erreurs as $erreur) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'.$erreur.'</div>';
        }

        ?>
        <form action="FirstLogin.php" method="post" enctype="multipart/form-data">

        <!--Formulaire de création d'association-->

        <div class="container">
                <div class = "formulaire">
                    <div class="row mb-3 align-items-center text-center">
                        <div class="col-12 col-form-label">
                            <h1>Création du compte de l'administrateur</h1>
                        </div>
                        <div class="col-12">
                            <h2>Nous vous remercions d'avoir choisi dataassoc pour vos besoins de gestion</h2>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <?php
                                if (!$ispresentNomPersonne && isset($_POST['btnValider'])){

                                    echo '<label for="nom" class="form-label fw-bold rouge">Nom : la longueur doit être entre 1 et 30</label>';
                                    echo '<input type="text" class="form-control" id="nom" name="nomPersonne"   placeholder="Ex: Dupont">';
                                } else {
                                    echo '<label for="nom" class="form-label fw-bold">Nom</label>';
                                    echo '<input type="text" class="form-control" id="nom" name="nomPersonne" value="'. htmlspecialchars($valeurNom).'" placeholder="Ex: Dupont">';
                                }

                            ?>
                        </div>

                        <div class="col-md-6">
                            <?php
                                if (!$ispresentPrenomPersonne && isset($_POST['btnValider'])){
                                    echo '<label for="prenom" class="form-label fw-bold rouge">Prénom : la longueur doit être entre 1 et 30</label>';
                                    echo '<input type="text" class="form-control" id="prenom" name="prenomPersonne"  placeholder="Ex: Jean">';
                                } else {
                                    echo '<label for="prenom" class="form-label fw-bold">Prénom </label>';
                                    echo '<input type="text" class="form-control" id="prenom" name="prenomPersonne" value="'.htmlspecialchars($valeurPrenom).'"  placeholder="Ex: Jean">';
                                }


                            ?>
                        </div>

                        <div class="col-6">
                            <?php
                                if (!$ispresentEmailPersonne && isset($_POST['btnValider'])) {
                                    echo '<label for="email" class="form-label fw-bold rouge">Adresse E-mail : la longueur doit être entre 1 et 30 de format mail@mail.fr</label>';
                                    echo '<input type="email" class="form-control" id="email" name="emailPersonne"  placeholder="Ex: jean.dupont@asso.fr">';
                                } else {
                                    echo '<label for="email" class="form-label fw-bold">Adresse E-mail</label>';
                                    echo '<input type="email" class="form-control" id="email" name="emailPersonne" value="' . htmlspecialchars($valeurMail) . '" placeholder="Ex: jean.dupont@asso.fr">';
                                }
                            ?>
                            <div class="">L'email servira également de nom d'utilisateur.</div>
                        </div>

                        <div class="col-md-6">
                            <?php
                                if (!$ispresentLoginPersonne && isset($_POST['btnValider'])) {
                                    echo '<label for="login" class="form-label fw-bold rouge">Login : la longueur doit être entre 1 et 50</label>';
                                    echo '<input type="text" class="form-control" id="login" name="loginPersonne" placeholder="Laisser vide pour utiliser l'."'".'email">';
                                } else {
                                    echo '<label for="login" class="form-label fw-bold">Login</label>';
                                    echo '<input type="text" class="form-control" id="login" name="loginPersonne" value="'.htmlspecialchars($valeurLogin).'" placeholder="Laisser vide pour utiliser l'."'".'email">';
                                }
                            ?>
                        </div>
                        <div class="col-md-6">
                            <?php
                                if (!$isPresentMotDePasse && isset($_POST['btnValider'])) {
                                    echo '<label for="motDePasse" class="form-label fw-bold rouge">Mot de passe: la longueur doit être entre 8 et 20 et doit contenir 1 majuscule, 1 minuscule, 1 nombre, 1 caractère spécial</label>';
                                    echo '<input type="password" class="form-control" id="motDePasse" name="motDePasse">';
                                } else {
                                    echo '<label for="motDePasse" class="form-label fw-bold">Mot de passe</label>';
                                    echo '<input type="password" class="form-control" id="motDePasse" name="motDePasse" value="' . htmlspecialchars($valeurMotDePasse) . '" >';
                                }
                            ?>
                        </div>

                        <div class="col-md-6">
                            <?php
                                if (!$isPresentConfirmerMotDePasse && isset($_POST['btnValider'])) {
                                    echo '<label for="confirmerMotDePasse" class="form-label fw-bold rouge">Confirmer le mot de passe : le mot de passe doit être le même que celui entré précédemment </label>';
                                    echo '<input type="password" class="form-control" id="confirmerMotDePasse" name="confirmerMotDePasse">';
                                } else {
                                    echo '<label for="confirmerMotDePasse" class="form-label fw-bold">Confirmer le mot de passe</label>';
                                    echo '<input type="password" class="form-control" id="confirmerMotDePasse" name="confirmerMotDePasse" value="'.htmlspecialchars($valeurConfirmerMotDePasse).'" >';
                                }?>

                        </div>
                    </div>
                </div>
        </div>
        <div class="container">
                <div class="formulaire">

                    <div class="row mb-3 align-items-center text-center">
                        <div class="col-12 col-form-label">
                            <h1>Création de l'association</h1>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <?php
                            if (!$isValideNomAsso && isset($_POST['btnValider'])) {
                                echo '<label for="name" class="col-sm-4 col-form-label rouge"> Nom de l\'association : la longueur doit être entre 1 et 50 </label>';
                            } else {
                                echo '<label for="name" class="col-sm-4 col-form-label"> Nom de l\'association </label>';
                            }?>
                            <div class="col-sm-8">

                            <input class="form-control" type="text" id="name" name="nomAsso" placeholder="nom de l'association"<?php
                            if (isset($_POST["nomAsso"])) {
                                echo " value='" . htmlspecialchars($_POST["nomAsso"]) . "'";
                            }
                            ?>>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <?php
                            if (!$isValideNumAsso && isset($_POST['btnValider'])) {
                                echo '<label for="phone" class="col-sm-4 col-form-label rouge">Numéro du président de l\'association : la longueur doit être égale à 10</label>';
                            } else {
                                echo '<label for="phone" class="col-sm-4 col-form-label">Numéro du président de l\'association </label>';
                            }
                        ?>
                        <div class="col-sm-8">
                            <input class="form-control" type="tel" id="phone" name="numTel" placeholder="0666666666"<?php
                            if (isset($_POST["numTel"])) {
                                echo " value='" . htmlspecialchars($_POST["numTel"]) . "'";
                            }
                            ?>>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <?php
                            if (!$isValideAdresseAsso && isset($_POST['btnValider'])) {
                                echo '<label for="street" class="col-sm-4 col-form-label rouge">Adresse : ne pas inclure la ville ou le code postal et la longueur ne doit pas dépasser 30</label>';
                            } else {
                                echo '<label for="street" class="col-sm-4 col-form-label">Adresse (ne pas inclure la ville ou le code postal)</label>';
                            }

                        ?>
                        <div class="col-sm-8">
                            <input class="form-control" type="text" id="street" name="adresse" placeholder="numero et nom de rue"<?php
                            if (isset($_POST["adresse"])) {
                                echo " value='" . htmlspecialchars($_POST["adresse"]) . "'";
                            }
                            ?>>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <?php
                            if (!$isValideVilleAsso && isset($_POST['btnValider'])) {
                                echo '<label for="city" class="col-sm-4 col-form-label rouge">Ville du siège de l\'association : la longueur doit être entre 1 et 30</label>';
                            } else {
                                echo '<label for="city" class="col-sm-4 col-form-label">Ville du siege de l\'association</label>';
                            }

                        ?>
                        <div class="col-sm-8">
                            <input class="form-control" type="text" id="city" name="ville" placeholder="ville"<?php
                            if (isset($_POST["ville"])) {
                                echo " value='" . htmlspecialchars($_POST["ville"]) . "'";
                            }
                            ?>>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <?php
                            if (!$isValideCPAsso && isset($_POST['btnValider'])) {
                                echo '<label for="postalCode" class="col-sm-4 col-form-label rouge">Code postal du siège de l\'association : la longueur doit être égale à 5</label>';
                            } else {
                                echo '<label for="postalCode" class="col-sm-4 col-form-label">Code postal du siege de l\'association</label>';
                            }

                            ?>

                        <div class="col-sm-8">
                            <input class="form-control" type="text" id="postalCode" name="cp" placeholder="code postal"<?php
                            if (isset($_POST["cp"])) {
                                echo " value='" . htmlspecialchars($_POST["cp"]) . "'";
                            }
                            ?>>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <?php
                            if (!$isValideMailAsso && isset($_POST['btnValider'])) {
                                echo '<label for="email" class="col-sm-4 col-form-label rouge">Adresse e-mail de l\'association : la longueur doit être entre 1 et 30 et de format mail@mail.fr</label>';
                            } else {
                                echo '<label for="email" class="col-sm-4 col-form-label">Adresse Email de l\'association</label>';
                            }
                            ?>

                        <div class="col-sm-8">
                            <input class="form-control" type="text" id="mail" name="mail" placeholder="mail@mail.fr"<?php
                            if (isset($_POST["mail"])) {
                                echo " value='" . htmlspecialchars($_POST["mail"]) . "'";
                            }
                            ?>>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label">
                            Couleur principale des pages de l'association
                        </label>
                        <div class="col-sm-8">
                            <div class="color-picker-container">
                                <?php
                                printMainColorSetter();
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label">
                            Couleur secondaire des pages de l'association
                        </label>
                        <div class="col-sm-8">
                            <div class="color-picker-container">
                                <?php
                                printBaseColorSetter();
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <?php
                            if (!$isValideLogo && isset($_POST['btnValider'])){
                                echo '<label for="fileImage" class="col-sm-4 col-form-label rouge">Logo de l\'association (png, jpeg, img) : l\'association doit avoir un logo</label>';
                            } else {
                                echo '<label for="fileImage" class="col-sm-4 col-form-label">Logo de l\'association (png, jpeg, img) veuillez remettre le logo</label>';
                            }
                        ?>

                        <div class="col-sm-8">
                            <input class="form-control" type="file" id="fileImage" name="logo" accept="image/png, image/jpeg, image/img">
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <input class="btn colorOutline px-5" type="submit" value="Valider" name="btnValider">
                        </div>
                    </div>
                </div>
            <div>
                <!--emplacement footer si footer ajouté-->
            </div>
        </div>
        </form>
    </body>
</html>