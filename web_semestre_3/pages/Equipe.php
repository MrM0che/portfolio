<?php
session_start();
require("../methodes/methodes_BD/connexionPDO.php");

require("../methodes/model/ModelEquipe.php");
require("../methodes/vue/BurgerItem.php");
require("../methodes/vue/pageBuild.php");
require dirname(__DIR__)."/methodes/utiles/CSStools.php";
/* si la personne n'est pas connecter (access par lien) */
if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]){
    header("location: ../index.php");
    exit();
}

$pdo = connexionPDO::connectBD();

$equipe = listEquipe($pdo);

?>
<!DOCTYPE html>
<html lang="fr" class="clair">
<head>
    <meta charset="utf-8">
    <title>DataAssoc - Espace Equipe</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../CSS/styles.css">
    <link rel="stylesheet" href="../CSS/colorSelector.css">

    <script src="../JS/colorThemeScript.js" defer></script>
</head>
<body>
<?php
printHeader(true, false);
printBurger(BurgerItem::EQUIPE);

?>

<main class="py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 ">



                <div class="card shadow-lg colorOutline">
                    <div class="card-header tabHeader colorReversed">
                        <h2 class="h5 mb-0"><i class="fa-solid fa-users me-2"></i> Liste des membres des équipes</h2>
                    </div>
                    <div class="card-body p-0 ">

                        <div class="table-responsive ">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom Complet</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                foreach ($equipe as $id => $membre) {
                                    ?>
                                    <tr>
                                        <td><?php echo $id;?></td>
                                        <td><?php echo htmlspecialchars($membre["nom"]);?> <?php echo htmlspecialchars($membre["prenom"]);?></td>
                                        <td><?php echo htmlspecialchars($membre["mail"]);?></td>
                                        <td><?php echo htmlspecialchars($membre["role"]);?></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-muted small text-end">
                        <!--div vide mais permettant la mise en forme propre de la card-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../JS/burgerScript.js"></script>
</body>
</html>