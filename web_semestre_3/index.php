<?php
    session_start();
    require("methodes/methodes_BD/connexionPDO.php");
    require("methodes/model/ModelAuthentification.php");
    require("methodes/vue/BurgerItem.php");
    require("methodes/vue/pageBuild.php");
    require("methodes/model/ModelVerification.php");
    require "methodes/utiles/CSStools.php";
    $pdo = connexionPDO::connectBD();


    if(!doesAssocExist($pdo)){
        header("location:pages/FirstLogin.php");
        exit();
    }

    if (isset($_SESSION["connecter"]) && $_SESSION["connecter"]) {
        header("location:pages/Dashboard.php");
        exit();
    } else if (!isset($_SESSION["connecter"])) {
        getAsso($pdo);
    }

    $estOk = true;

    if (!isset($_POST['login']) || empty($_POST['login'])) {
        $estOk = false;
    }

    if (!isset($_POST['mdp']) || empty($_POST['mdp'])) {
        $estOk = false;
    }

    if ($estOk) {
        if (login($pdo, $_POST['login'], $_POST['mdp'])) {
            header("location:pages/Dashboard.php");
            exit();
        }
    }
    $_SESSION["connecter"] = false;

?>
<!DOCTYPE html>
<html lang="fr" class="clair">
<head>
    <meta charset="utf-8">
    <title>DataAssoc</title>


    <!--importation bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!--importation font-awesome-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">


    <link rel="stylesheet" href="./CSS/styles.css">
    <link rel="stylesheet" href="./CSS/styleIndex.css">
    <link rel="stylesheet" href="./CSS/colorSelector.css">

    <script src="JS/colorThemeScript.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body >

<?php
printHeader(false, true);
?>
<br>
<div class="box">
    <div class="container">
        <form action="index.php" method="post">
            <div class="row">
                <div class="col-mb-3 d-flex justify-content-center iconEspace">
                    <i class="fa-solid fa-user fa-5x"></i><br>
                </div>
                <div class="col-mb-3 d-flex justify-content-center">
                    <?php
                        if (isset($_POST['btnValider']) && isset($_POST["login"]) && isset($_POST["mdp"]) ) {
                            echo 'Login incorect ou mot de passe incorrect';
                        }

                    ?>
                </div>


                <div class="col-mb-3 d-flex justify-content-center textEspacement">
                    <?php
                        if (isset($_POST['btnValider']) && isset($_POST["login"]) ){
                            echo '<input name="login" type="text" class="form-control w-50" placeholder="Entrez votre identifiant" id="login"'." value='" . htmlspecialchars($_POST["login"]) . "'>";
                        } else {
                            echo '<input name="login" type="text" class="form-control w-50" placeholder="Entrez votre identifiant" id="login">';
                        }
                    ?>

                </div>
                <div class="col-mb-3 d-flex justify-content-center textEspacement">
                    <?php
                        if (isset($_POST['btnValider']) && isset($_POST["mdp"])) {
                            echo '<input name="mdp" type="password" class="form-control w-50" placeholder="Entrez votre mot de passe" id="pwd" value="' . htmlspecialchars($_POST["mdp"]) . '">';
                        } else {
                            echo '<input name="mdp" type="password" class="form-control w-50" placeholder="Entrez votre mot de passe" id="pwd">';
                        }
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center btnValider">
                    <button type="submit" class="btn colorOutline" name="btnValider">
                        Valider
                    </button>
                </div>
            </div>
        </form>
        <br>
    </div>
</div>
</body>
</html>