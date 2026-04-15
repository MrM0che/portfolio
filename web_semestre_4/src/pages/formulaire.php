<?php
session_start();

require("../modele/php/configBd.php");
require("../modele/php/recuperationDonnees.php");
require("../modele/php/gestionMembre.php");
require("../modele/php/modeleFormulaireInscription.php");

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

$infoAssociation = recupererInfosAsso($pdo)->fetch();
$donneesFormulaire = recupererDonneesFormulaireMembre($pdo, $_SESSION['idUtilisateur']);

$messageErreur = null;
$messageValidation = null;
$champsAInserer = array();
$erreurs = [];

if (!empty($_POST) || !empty($_FILES)) {

    foreach ($donneesFormulaire as $nomRubrique => $listeChamps) {
        foreach ($listeChamps as $champ) {

            $idChamp = $champ['id_champ'];
            $valeurTraitee = null;

            if ($champ['type'] === 'file') {
                if (isset($_FILES[$idChamp]) && $_FILES[$idChamp]['error'] !== UPLOAD_ERR_NO_FILE) {
                    $infoFichier = uploadFichierPhysique($_FILES[$idChamp], $_SESSION['idUtilisateur'], $idChamp);

                    if ($infoFichier) {
                        $champsAInserer[$idChamp] = $infoFichier;
                        $valeurTraitee = $infoFichier['nom_origine'];
                    }
                } else if (!empty($champ['nom_fichier'])) {
                    $valeurTraitee = "Fichier existant";
                }

            } else {
                $valeurPost = $_POST[$idChamp] ?? null;

                if ($valeurPost !== null && $valeurPost !== '') {
                    $champsAInserer[$idChamp] = $valeurPost;
                    $valeurTraitee = $valeurPost;
                }
            }

            if ($champ['obligatoire'] && (is_null($valeurTraitee) || $valeurTraitee === '')) {
                $erreurs[] = 'Le champ "' . $champ['libelle'] . '" est obligatoire.';
            }
        }
    }

    if (empty($erreurs)) {
        insertionValeur($pdo, $_SESSION['idUtilisateur'], $champsAInserer);
        $messageValidation = "Votre formulaire a bien &eacute;t&eacute; enregistr&eacute; !";
        $donneesFormulaire = recupererDonneesFormulaireMembre($pdo, $_SESSION['idUtilisateur']);
    } else {
        $messageErreur = implode('<br>', $erreurs);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Adh&eacute;sion - <?php echo htmlspecialchars($infoAssociation['nom']); ?></title>

        <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="../css/config.css" rel="stylesheet">
        <link href="../css/charteGraphique.css" rel="stylesheet">
        <link href="../css/persoFormulaire.css" rel="stylesheet">
        <link href="../css/profil.css" rel="stylesheet">
        <link href="../css/formulaire.css" rel="stylesheet">
        <link href="../css/styleDynamique.php" rel="stylesheet">

        <script src="../bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>
        <script src="../modele/js/editionProfil.js" defer></script>
    </head>
    <body>

        <div class="bg-decorations">
            <div class="blob-top"></div>
            <div class="blob-bottom"></div>
        </div>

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
                            echo '<li class="nav-item"><a class="nav-link active" href="formulaire.php">Inscription</a></li>';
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

        <section id="infos-perso" class="full-screen-section">
            <div class="container">
                <div class="text-center mb-4">
                    <h1>Formulaire d'adh&eacute;sion &agrave; <?php echo $infoAssociation['nom'] ?></h1>
                </div>

                <div class="row justify-content-center">
                    <div class="col-12 col-xl-10">

                        <?php if ($messageValidation != null): ?>
                            <div class="alert alert-success d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle fs-4"></i>
                                <div><?php echo $messageValidation; ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ($messageErreur != null): ?>
                            <div class="alert alert-danger d-flex align-items-center gap-2">
                                <div><?php echo $messageErreur; ?></div>
                            </div>
                        <?php endif; ?>

                        <form class="cadre" action="formulaire.php" method="post" enctype="multipart/form-data">

                            <?php
                            $require = '';

                            foreach ($donneesFormulaire as $nomRubrique => $listeChamps) {
                                echo '<div class="rubrique-display mb-5">';
                                echo    '<h4 class="border-bottom pb-2 mb-3">' . htmlspecialchars($nomRubrique) . '</h4>';
                                echo    '<div class="row">';

                                foreach ($listeChamps as $champ) {

                                    $require = ($champ['obligatoire']) ? "<span class='text-danger'> *</span>" : "";
                                    if ($champ['type'] === 'file') {
                                        $nomFichier = $champ['nom_fichier'] ?? '';
                                        $cheminFichier = $champ['chemin_fichier'] ?? '#';
                                        $motifRefus = $champ['motif_refus'] ?? '';
                                        $statut = $champ['statut_validation'] ?? 'NON FOURNI';
                                        if(empty($statut)) $statut = 'NON FOURNI';

                                        $inputVisible = true;
                                        $badgeClass = 'bg-secondary';
                                        $badgeText = 'NON FOURNI';

                                        if ($statut === 'VALIDE') {
                                            $badgeClass = 'bg-success';
                                            $badgeText = 'VALID&Eacute;';
                                            $inputVisible = true;
                                        } elseif ($statut === 'EN ATTENTE') {
                                            $badgeClass = 'bg-warning text-dark';
                                            $badgeText = 'EN ATTENTE';
                                            $inputVisible = false;
                                        } elseif ($statut === 'REFUSE') {
                                            $badgeClass = 'bg-danger';
                                            $badgeText = 'REFUS&Eacute;';
                                            $inputVisible = true;
                                        }

                                        echo '<div class="row mb-4 align-items-center py-2 border rounded-3 bg-light mx-1">';
                                        echo '  <div class="col-md-5">';
                                        echo '      <label class="form-label fw-bold mb-0">' . $champ['libelle'] . $require . '</label>';

                                        if (!empty($champ['texte_aide'])) {
                                            echo '  <div class="text-muted small fst-italic">' . htmlspecialchars($champ['texte_aide']) . '</div>';
                                        }
                                        if ($statut === 'REFUSE' && !empty($motifRefus)) {
                                            echo '  <div class="mt-2 text-danger fw-bold small border-start border-danger border-4 ps-2">';
                                            echo '    Refus : ' . htmlspecialchars($motifRefus);
                                            echo '  </div>';

                                        }
                                        echo '    </div>';
                                        echo '    <div class="col-md-4 text-center">';
                                        if ($inputVisible) {
                                            if ($statut === 'REFUSE') echo '<div class="mb-1 text-muted small">Remplacer le fichier</div>';

                                            echo '<input type="file" class="form-control form-control-sm" id="'.$champ['id_champ'].'" name="'.$champ['id_champ'].'" accept=".pdf,.jpg,.jpeg,.png">';
                                        } else {
                                            echo '<div class="alert alert-primary py-2 mb-0 small"><i class="bi bi-check-circle-fill"></i>Transmis</div>';
                                        }
                                        echo '    </div>';
                                        echo '  <div class="col-md-3 text-end">';
                                        echo '    <div class="d-flex flex-column align-items-end gap-2">';
                                        echo '      <span class="badge ' . $badgeClass . ' p-2 rounded-pill">' . $badgeText . '</span>';
                                        if (!empty($nomFichier) && $cheminFichier != '#') {
                                            echo '  <a href="' . htmlspecialchars($cheminFichier) . '" target="_blank" class="btn btn-sm btn-outline-secondary">';
                                            echo '      <i class="fas fa-eye"></i> Voir';
                                            echo '  </a>';
                                        }
                                        echo '    </div>';

                                        echo '  </div>';
                                        echo '</div>';

                                    } else {
                                        $colClass = ($champ['type'] === 'textarea') ? 'col-md-12' : 'col-md-6';

                                        $valeurAffichage = '';
                                        if (isset($_POST[$champ['id_champ']])) {
                                            $valeurAffichage = htmlspecialchars($_POST[$champ['id_champ']]);
                                        } elseif (!empty($champ['valeur'])) {
                                            $valeurAffichage = htmlspecialchars($champ['valeur']);
                                        }

                                        echo '<div class="' . $colClass . ' mb-3">';
                                        echo    '<label class="form-label" for="' . $champ['id_champ'] . '">' . $champ['libelle'] . '</label>' . $require;

                                        if ($champ['type'] === 'textarea') {
                                            echo '<textarea class="form-control" id="' . $champ['id_champ'] . '" name="' . $champ['id_champ'] . '">' . $valeurAffichage . '</textarea>';
                                        } else if ($champ['type'] === 'select') {
                                            echo '<select class="form-control" id="' . $champ['id_champ'] . '" name="' . $champ['id_champ'] . '">';
                                            echo '<option value="">S&eacute;lectionnez une option...</option>';

                                            if (!empty($champ['options'])) {
                                                $tabOptions = explode(',', $champ['options']);

                                                foreach ($tabOptions as $opt) {
                                                    $opt = trim($opt);

                                                    $selected = ($valeurAffichage === htmlspecialchars($opt)) ? ' selected' : '';

                                                    echo '<option value="' . htmlspecialchars($opt) . '"' . $selected . '>' . htmlspecialchars($opt) . '</option>';
                                                }
                                            }
                                            echo '</select>';
                                        } else {
                                            echo '<input type="' . $champ['type'] . '" class="form-control" id="' . $champ['id_champ'] . '" name="' . $champ['id_champ'] . '" value="' . $valeurAffichage . '">';
                                        }

                                        if (!empty($champ['texte_aide'])) {
                                            echo '<div class="form-text text-muted">' . htmlspecialchars($champ['texte_aide']) . '</div>';
                                        }
                                        echo '</div>';
                                    }
                                }

                                echo    '</div>';
                                echo '</div>';
                            }
                            ?>

                            <div class="text-end mt-4">
                                <input type="submit" class="btn-main ms-auto" value="Enregistrer">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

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