<?php
    session_start();

    require('../modele/php/modelePersonalisationSite.php');
    require("../modele/php/recuperationDonnees.php");
    require('../modele/php/configBd.php');

    if (!isset($_SESSION['isConnect']) || !$_SESSION['isConnect']) {
        header('Location: ../index.php');
        exit();
    }

    try {
        $pdo = connexion();
    } catch (Exception $e) {
        $_SESSION['erreurs'] = $e->getMessage();
        header('Location: pageErreurs.php');
        exit();
    }

    $roleUser = recupererRole($pdo, $_SESSION['idUtilisateur']);
    if ($roleUser > 2) {
        header('Location: accueil.php');
        exit();
    }

    $infoAssociation = recupererInfosAsso($pdo)->fetch();
    $messageErreur = null;
    $messageValidation = null;

    $messageValidation = null;
    if (isset($_SESSION['messageValidation'])) {
        $messageValidation = $_SESSION['messageValidation'];
        unset($_SESSION['messageValidation']); // On supprime le message pour qu'il ne s'affiche qu'une fois
    }

    $info = recupererDonneSite($pdo)->fetch();

    $nom = $info['nom'];
    $aPropos = $info['a_propos'];
    $ville = $info['ville'];
    $codePostal = $info['code_postal'];
    $tel = $info['num_tel'];
    $email = $info['email'];
    $mentions = $info['mentions_legales'];
    $couleur_principale1 = $info['couleur_principale1'];
    $couleur_principale2 = $info['couleur_principale2'];
    $couleur_principale3 = $info['couleur_principale3'];
    $couleur_secondaire1 = $info['couleur_secondaire1'];
    $couleur_secondaire2 = $info['couleur_secondaire2'];
    $couleur_secondaire3 = $info['couleur_secondaire3'];
    $imageUpload = $info['logo'];

    if (    isset($_POST['nomSite']) && isset($_POST['aPropos'])
        &&  isset($_POST['ville']) && isset($_POST['codePostal'])
        &&  isset($_POST['numTel']) && isset($_POST['email'])
        &&  isset($_POST['mentionLegal'])
        &&  isset($_POST['couleurPrincipale1']) && isset($_POST['couleurPrincipale2']) && isset($_POST['couleurPrincipale3'])
        &&  isset($_POST['couleurSecondaire1']) && isset($_POST['couleurSecondaire2']) && isset($_POST['couleurSecondaire3'])
    ) {
        $nom = htmlspecialchars($_POST['nomSite']);
        $aPropos = htmlspecialchars($_POST['aPropos']);
        $ville = htmlspecialchars($_POST['ville']);
        $codePostal = htmlspecialchars($_POST['codePostal']);
        $tel = htmlspecialchars($_POST['numTel']);
        $email = htmlspecialchars($_POST['email']);
        $mentions = $_POST['mentionLegal'];
        $couleur_principale1 = htmlspecialchars($_POST['couleurPrincipale1']);
        $couleur_principale2 = htmlspecialchars($_POST['couleurPrincipale2']);
        $couleur_principale3 = htmlspecialchars($_POST['couleurPrincipale3']);
        $couleur_secondaire1 = htmlspecialchars($_POST['couleurSecondaire1']);
        $couleur_secondaire2 = htmlspecialchars($_POST['couleurSecondaire2']);
        $couleur_secondaire3 = htmlspecialchars($_POST['couleurSecondaire3']);

        $balisesAutorisees = '<b><strong><i><em><u><ul><ol><li><br><div><p><h3>';
        $mentionsPropres = strip_tags($mentions, $balisesAutorisees);

        $listeErreurs = verifierInformationAsso($nom, $aPropos, $ville, $codePostal, $tel, $email, $mentionsPropres,
                $couleur_principale1, $couleur_principale2,
                $couleur_principale3, $couleur_secondaire1,
                $couleur_secondaire2, $couleur_secondaire3, $imageUpload);

        if(empty($listeErreurs))
        {
            $cheminLogo = uploadImage($imageUpload);

            if ($cheminLogo === false) {
                $messageErreur = "Erreur lors de l'upload de l'image. V&eacute;rifiez le format (JPG, PNG, GIF) et la taille (max 1Mo).";
            } else {
                if(insertionDonneSite($pdo, $nom, $aPropos, $mentions,
                        $tel, $email, $ville, $codePostal,
                        $couleur_principale1, $couleur_principale2,
                        $couleur_principale3, $couleur_secondaire1,
                        $couleur_secondaire2, $couleur_secondaire3, $cheminLogo))
                {
                    $_SESSION['messageValidation'] = "Informations de l'association modifiées avec succès !";
                    $imageUpload = $cheminLogo;
                    header('Location: personalisationSite.php');
                    exit();
                } else {
                    $messageErreur = "Erreur lors de la modification des information de l'association.";
                }
            }
        } else {
            $messageErreur = implode('<br>', $listeErreurs);
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Personalisation du site - <?php echo $infoAssociation['nom'] ?></title>

        <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
        <link href="../fontawesome-free-7.1.0-web/css/all.css" rel="stylesheet">
        <link href="../css/config.css" rel="stylesheet">
        <link href="../css/charteGraphique.css" rel="stylesheet">
        <link href="../css/personalisationSite.css" rel="stylesheet">
        <link href="../css/styleDynamique.php" rel="stylesheet">

        <script src="../bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>
        <script src="../modele/js/personnalisationSite.js" defer></script>
        <script src="../modele/js/editionText.js" defer></script>
        <script src="../modele/js/tutoriel.js" defer></script>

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
                                echo '<li class="nav-item"><a class="nav-link active" href="personalisationSite.php">Association</a></li>';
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
                    <h1 class="titre-page">Personnaliser le site</h1>
                </div>
            </div>

            <div class="row">
                <?php
                if ($messageValidation != null) {
                    echo '<div class="alert alert-success" role="alert">' . $messageValidation . '</div>';
                } else if ($messageErreur != null) {
                    echo '<div class="alert alert-danger" role="alert">' . $messageErreur . '</div>';
                }
                ?>
            </div>

            <div class="row cadre align-items-center">
                <div class="col-12 col-md-6 mb-2 mb-md-0 d-flex justify-content-center">
                    <button class="btn-main" data-bs-toggle="modal" data-bs-target="#modalImport">
                        Importer une association <i class="fa-solid fa-file-import"></i>
                    </button>
                </div>

                <div class="col-12 col-md-6 mb-2 mb-md-0 d-flex justify-content-center">
                    <a href="../modele/php/export.php">
                        <button class="btn-main">
                            Exporter l'association <i class="fa-solid fa-file-export"></i>
                        </button>
                    </a>
                </div>
            </div>

            <div class="row">
                <form action="personalisationSite.php" method="post" id="formAsso" enctype="multipart/form-data" class="p-4 mt-3 cadre">
                    <div class="row mb-3">
                        <h5 class="mb-3">Informations</h5>

                        <!-- Nom de l'association -->
                        <div class="col-md-12">
                            <label for="nomSite" class="form-label">Nom</label>
                            <input type="text" id="nomSite" name="nomSite" class="form-control" value="<?php echo $nom; ?>">
                        </div>

                        <!-- A propos -->
                        <div class="col-md-12">
                            <label for="aPropos" class="form-label '.$css.'">A propos de nous</label>
                            <textarea id="aPropos" name="aPropos" class="form-control"><?php echo $aPropos; ?></textarea>
                        </div>

                        <!-- Mention légales -->
                        <div class="col-md-12">
                            <label class="form-label">Mentions L&eacute;gales</label>
                            <div class="btn-group mb-2 d-block" role="group">
                                <button type="button" class="btn btn-outline-secondary" onclick="commande('bold')" title="Gras"><b>G</b></button>
                                <button type="button" class="btn btn-outline-secondary" onclick="commande('italic')" title="Italique"><em>I</em></button>
                                <button type="button" class="btn btn-outline-secondary" onclick="commande('underline')" title="Soulign&eacute;"><u>S</u></button>
                                <button type="button" class="btn btn-outline-secondary" onclick="commande('formatBlock', '<h3>')" title="Titre 3">Titre</button>
                                <button type="button" class="btn btn-outline-secondary" onclick="commande('insertUnorderedList')" title="Liste &agrave; puces">• Liste</button>
                                <button type="button" class="btn btn-outline-secondary" onclick="commande('removeFormat')" title="Effacer le style">✕</button>
                            </div>

                            <div id="mentionLegal" contenteditable="true" class="form-control">
                                <?php echo $mentions; ?>
                            </div>
                            <input type="hidden" name="mentionLegal" id="inputCacheMentions">
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <h5 class="mb-3">Adresse</h5>
                        <div class="col-md-6">
                            <label for="ville" class="form-label">Ville</label>
                            <input type="text" id="ville" name="ville" class="form-control" value="<?php echo $ville; ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="codePostal" class="form-label">Code Postal</label>
                            <input type="text" id="codePostal" name="codePostal" class="form-control" maxlength="5" value="<?php echo $codePostal; ?>">
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <h5 class="mb-3">Contact</h5>
                        <div class="col-md-6">
                            <label for="numTel" class="form-label">Num&eacute;ro de t&eacute;l&eacute;phone</label>
                            <input type="text" id="numTel" name="numTel" class="form-control" maxlength="10" value="<?php echo $tel; ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Adresse Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo $email; ?>">
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <h5 class="mb-3">Couleurs du site</h5>

                        <!-- Couleurs principales -->
                        <div class="col-md-4 mb-3">
                            <label for="couleurPrincipale1" class="form-label">Couleur principale 1</label>
                            <div class="color-input-wrapper">
                                <input type="color" id="couleurPrincipale1" name="couleurPrincipale1" value="<?php echo $couleur_principale1; ?>">
                                <input type="text" class="form-control no-pointer" id="couleurPrincipale1Text" value="<?php echo $couleur_principale1; ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="couleurPrincipale2" class="form-label">Couleur principale 2</label>
                            <div class="color-input-wrapper">
                                <input type="color" id="couleurPrincipale2" name="couleurPrincipale2" value="<?php echo $couleur_principale2; ?>">
                                <input type="text" class="form-control no-pointer" id="couleurPrincipale2Text" value="<?php echo $couleur_principale2; ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="couleurPrincipale3" class="form-label">Couleur fond de page</label>
                            <div class="color-input-wrapper">
                                <input type="color" id="couleurPrincipale3" name="couleurPrincipale3" value="<?php echo $couleur_principale3; ?>">
                                <input type="text" class="form-control no-pointer" id="couleurPrincipale3Text" value="<?php echo $couleur_principale3; ?>">
                            </div>
                        </div>

                        <!-- Couleurs secondaires -->
                        <div class="col-md-4 mb-3">
                            <label for="couleurSecondaire1" class="form-label">Couleur secondaire 1</label>
                            <div class="color-input-wrapper">
                                <input type="color" id="couleurSecondaire1" name="couleurSecondaire1" value="<?php echo $couleur_secondaire1; ?>">
                                <input type="text" class="form-control no-pointer" id="couleurSecondaire1Text" value="<?php echo $couleur_secondaire1; ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="couleurSecondaire2" class="form-label">Couleur secondaire 2</label>
                            <div class="color-input-wrapper">
                                <input type="color" id="couleurSecondaire2" name="couleurSecondaire2" value="<?php echo $couleur_secondaire2; ?>">
                                <input type="text" class="form-control no-pointer" id="couleurSecondaire2Text" value="<?php echo $couleur_secondaire2; ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="couleurSecondaire3" class="form-label">Couleur secondaire 3</label>
                            <div class="color-input-wrapper">
                                <input type="color" id="couleurSecondaire3" name="couleurSecondaire3" value="<?php echo $couleur_secondaire3; ?>">
                                <input type="text" class="form-control no-pointer" id="couleurSecondaire3Text" value="<?php echo $couleur_secondaire3; ?>">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="imageUpload" class="form-label">Logo de l'association</label>
                            <?php if (!empty($imageUpload)): ?>
                                <div class="mb-2">
                                    <img src="<?php echo $imageUpload; ?>" alt="Logo actuel" class="img-thumbnail">
                                </div>
                            <?php endif; ?>
                            <div class="drag-drop-zone">
                                <p class="mb-2"><strong>S&eacute;lectionnez une image</strong></p>
                                <p class="text-muted mb-2">Formats accept&eacute;s : JPG, PNG, GIF (Max 1Mo)</p>
                                <input type="file" id="imageUpload" name="imageUpload" accept="image/*" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        <button type="submit" class="btn-main">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>

            <div class="row cadre align-items-center">
                <div class="col-12 mb-2 mb-md-0 d-flex justify-content-center justify-content-md-end">
                    <button class="btn-main-supprimer" data-bs-toggle="modal" data-bs-target="#modalSuppression" title="Supprimer">
                        Supprimer association <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalSuppression" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow">
                    <div class="modal-body text-center p-4">
                        <div class="mb-3 text-danger bg-danger bg-opacity-10 d-inline-block p-3 rounded-circle">
                            <i class="bi bi-trash-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Êtes-vous sûr ?</h5>
                        <p class="text-muted small mb-4">
                            La suppression de l'association est irr&eacute;versible.
                        </p>
                        <form method="POST" action="../modele/php/deleteAssociation.php">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id_membre" id="idMembreInput" value="">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger text-center">Oui, supprimer</button>
                                <button type="button" class="btn btn-light text-center" data-bs-dismiss="modal">Annuler</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalImport" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Importer une base de donn&eacute;es</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="../modele/php/import.php" enctype="multipart/form-data">
                        <div class="modal-body p-4">
                            <div class="mb-3 text-center">
                                <i class="fa-solid fa-database fs-1 text-primary mb-3"></i>
                                <p class="text-muted small">
                                    S&eacute;lectionnez un fichier <strong>.sql</strong> pour restaurer ou initialiser les donn&eacute;es de l'association.
                                    <br><span class="text-danger">Attention : Cela &eacute;crasera les donn&eacute;es existantes.</span>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label for="sqlFile" class="form-label">Fichier SQL</label>
                                <input type="file" class="form-control" id="sqlFile" name="sql_file" accept=".sql" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Lancer l'importation</button>
                        </div>
                    </form>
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
                                    <li><a href="mentionsLegales.php">Mentions L&eacute;gales</a></li>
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