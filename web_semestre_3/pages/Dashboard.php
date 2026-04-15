<?php
    session_start();
error_reporting(E_ALL);
ini_set("display_errors", 1);
    /* si la personne n'est pas connecter (access par lien) */
    if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]){
        header("location: ../index.php");
        exit();
    }
    require "../methodes/vue/BurgerItem.php";
    require "../methodes/vue/pageBuild.php";
    require dirname(__DIR__)."/methodes/utiles/CSStools.php";
    require (__DIR__."/../methodes/methodes_dashboard/StatistiqueDashboard.php");

    $stat = StatistiqueDashboard::getInstance();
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
        <link rel="stylesheet" href="../CSS/colorSelector.css">

        <script src="../JS/colorThemeScript.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
        <script src="../JS/burgerScript.js" defer></script>
    </head>
    <body>
        <?php
            printHeader(true,false);
            printBurger(BurgerItem::DASHBOARD);
        ?>

        <main class="py-4">
            <div class="container">
                <div class="dashboard-card text-center mb-4">
                    <span class="titre">Bienvenue sur votre espace, <?php echo htmlspecialchars($_SESSION["user"]["nom"])." ".htmlspecialchars($_SESSION["user"]["prenom"]); ?></span>
                    <p class=""><?php echo htmlspecialchars($_SESSION["user"]["role"]);?></p>
                </div>
                <div class="row g-4">
                <?php if( $_SESSION["user"]["role"] === "administrateur"): ?>
                    <div class="col-4">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Membre du bureau</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getNbMembre(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Adhérent</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getNbAdherent(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Admin</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getNbAdministrateur(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Nombre de personne total</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getTotalPersonne(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Personne en attente de validation de fichier</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getNbPersonneFichierNonValide(); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                    <div class="col-4">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Nombre de fichier à déposer</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getFichierRestant(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Nombre de fichier en validation</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getFichierEnValidation(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Nombre de fichier validé</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getFichierValider(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="dashboard-card text-center">
                            <div class="mb-2">Nombre de champ(s) à compléter</div>
                            <div class="display-1 fw-bold">
                                <?php echo $stat->getChampRestant(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>


    </body>
</html>