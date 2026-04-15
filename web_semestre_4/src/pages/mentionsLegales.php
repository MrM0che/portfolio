<?php
    session_start();

    require("../modele/php/configBd.php");
    require("../modele/php/recuperationDonnees.php");

    try {
        $pdo = connexion();
    } catch (Exception $e) {
        $_SESSION['erreurs'] = $e->getMessage();
        header('Location: pageErreurs.php');
        exit();
    }

    $infoAssociation = recupererInfosAsso($pdo)->fetch();

?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mentions L&eacute;gales - <?php echo $infoAssociation['nom'] ?></title>

        <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
        <link href="../css/config.css" rel="stylesheet">
        <link href="../css/charteGraphique.css" rel="stylesheet">
        <link href="../css/persoFormulaire.css" rel="stylesheet">
        <link href="../css/styleDynamique.php" rel="stylesheet">

        <script src="../bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>
    </head>
    <body>

        <nav class="navbar fixed-top navbar-expand-md navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <img src="<?php echo $infoAssociation['logo'] ?>" alt="logo">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarText">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                        <li class="nav-item"><a class="nav-link" href="accueil.php">Accueil</a></li>
                        <?php
                        if (isset($_SESSION['isConnect']) && $_SESSION['isConnect']) {
                            echo '<li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>';
                            echo '<li class="nav-item"><a class="nav-link" href="formulaire.php">Inscription</a></li>';
                            $role = recupererRole($pdo, $_SESSION['idUtilisateur']);
                            if ($role <= 2) {
                                echo '<li class="nav-item"><a class="nav-link" href="administration.php">Administration</a></li>';
                            }
                            if ($role == 1) {
                                echo '<li class="nav-item"><a class="nav-link" href="personalisationSite.php">Association</a></li>';
                                echo '<li class="nav-item"><a class="nav-link" href="persoFormulaire.php">Formulaire</a></li>';
                            }
                        }
                        ?>
                        <li class="nav-item ps-md-4 mt-3 mt-md-0">
                            <?php
                            if (isset($_SESSION['isConnect']) && $_SESSION['isConnect']) {
                                echo '<a class="nav-link btnDeco" href="../index.php"><i class="fas fa-sign-out-alt"></i> D&eacute;connexion</a>';
                            } else {
                                echo '<a class="btn-main" href="../index.php">Connexion</a>';
                            }
                            ?>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1><?php echo $infoAssociation['nom'] ?></h1>
                </div>

                <div class="col-12">
                    <p><?php echo $infoAssociation['mentions_legales'] ?></p>
                </div>
            </div>
        </div>

        <footer class="footer-section mt-auto">
            <div class="container">

                <div class="footer-content pt-5 pb-4 text-center text-lg-start">
                    <div class="row">

                        <div class="col-lg-4 col-md-12 mb-4">
                            <div class="footer-widget">
                                <div class="footer-logo mb-3">
                                    <a href="../index.php" class="logo-text">WeMember</a>
                                </div>
                                <div class="footer-text">
                                    <span>La solution de gestion pour le <strong><?php echo $infoAssociation['nom'] ?></strong>. Simplifiez l'administration et vivez votre passion.</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-12 mb-4">
                            <div class="footer-widget">
                                <div class="footer-widget-heading mb-3">
                                    <h3>Navigation</h3>
                                </div>
                                <ul class="list-unstyled footer-links">
                                    <li><a href="accueil.php">Accueil</a></li>
                                    <li><a href="profil.php">Mon Profil</a></li>
                                    <li><a href="administration.php">Espace Membre</a></li>
                                    <li><a href="./mentionsLegales.php">Mentions L&eacute;gales</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-12 mb-4">
                            <div class="footer-widget">
                                <div class="footer-widget-heading mb-3">
                                    <h3>Nous contacter</h3>
                                </div>
                                <ul class="list-unstyled footer-contact">
                                    <li class="mb-3 d-flex align-items-center justify-content-center justify-content-lg-start">
                                        <span><?php echo $infoAssociation['ville'] ?>, <?php echo $infoAssociation['code_postal'] ?></span>
                                    </li>
                                    <li class="mb-3 d-flex align-items-center justify-content-center justify-content-lg-start">
                                        <span><?php echo $infoAssociation['num_tel'] ?></span>
                                    </li>
                                    <li class="mb-3 d-flex align-items-center justify-content-center justify-content-lg-start">
                                        <span><?php echo $infoAssociation['email'] ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="copyright-area py-3">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                            <div class="copyright-text">
                                <span class="mb-0">&copy; 2025 <strong><?php echo $infoAssociation['nom'] ?></strong>. Tous droits r&eacute;serv&eacute;s.</span>
                            </div>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-menu">
                                <span class="text-muted small">Site cr&eacute;&eacute; avec WeMember</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>