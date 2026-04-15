<?php
    session_start();
    require("../methodes/methodes_BD/connexionPDO.php");
    require("../methodes/model/ModelGestionAdherents.php");
    require dirname(__DIR__)."/methodes/utiles/CSStools.php";
    require("../methodes/vue/BurgerItem.php");
    require("../methodes/vue/pageBuild.php");
    /* si la personne n'est pas connecter (access par lien) */
    if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]){
        header("location: ../index.php");
        exit();
    }

    $pdo = connexionPDO::connectBD();

    if (isset($_POST["action"])) {
        if ($_POST["action"] == "accepter") {
            validerFichier($pdo, $_POST["idUser"], $_POST["idChamp"]);
        } else {
            refuserFichier($pdo, $_POST["idUser"], $_POST["idChamp"]);
        }
    }

    $fichier = infoFichier($pdo, $_POST["idUser"]);
    ?>
    <!DOCTYPE html>
    <html lang="fr" class="clair">
    <head>
        <meta charset="utf-8">
        <title>DataAssoc - Espace Admin</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
              integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
              crossorigin="anonymous">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

        <link rel="stylesheet" href="../CSS/styles.css">
        <link rel="stylesheet" href="../CSS/colorSelector.css">

        <script src="../JS/colorThemeScript.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
        <script src="../JS/burgerScript.js" defer></script>
    </head>
    <body>
    <?php
    printHeader(true,false);
    printBurger(BurgerItem::GESTION);

    ?>
    <main class="py-4">
        <div class="container">
            <div class="mb-3">
                <a href="GestionAdherents.php" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>Retour
                </a>
            </div>
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>nom du fichier</th>
                    <th>validation</th>
                    <th>télécharger</th>
                    <th class="d-flex justify-content-center gap-2">valider</th>
                </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($fichier as $id => $fichier) {
                            echo "<tr>";
                            echo "<td>".$fichier["label"]."</td>";
                            echo "<td>".$fichier["validation"]."</td>";
                            $nomFichier = substr($fichier["fichier"],strpos($fichier["fichier"],"/")+1);
                            $nomFichier = substr($nomFichier,strpos($nomFichier,"/")+1);
                            echo "<td><a class='btn btn-sm btn-outline-warning' href='".$fichier["fichier"]."' download='".$nomFichier."'>télécharger</a></td>";
                    ?>
                    <td class="d-flex justify-content-center gap-2">
                        <form action="downloadFile.php" method="post">
                            <input type="hidden" name="idChamp" value="<?php echo $id;?>">
                            <input type="hidden" name="idUser" value="<?php echo $_POST["idUser"];?>">
                            <button type="submit" name="action" value="accepter" class="btn btn-sm btn-outline-success"><i class="fa-solid fa-check"></i></button>
                        </form>
                        <form action="downloadFile.php" method="post">
                            <input type="hidden" name="idChamp" value="<?php echo $id;?>">
                            <input type="hidden" name="idUser" value="<?php echo $_POST["idUser"];?>">
                            <button type="submit" name="action" value="refuser" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-x"></i></button>
                        </form>
                    </td>
                    <?php
                            echo "</tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
    </body>
</html>