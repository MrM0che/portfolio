<?php
    session_start();

    require("../modele/php/configBd.php");
    require("../modele/php/gestionMembre.php");
    require("../modele/php/recuperationDonnees.php");

    //vérification de connection
    if (!isset($_SESSION['isConnect']) || !$_SESSION['isConnect']) {
        header('Location: ../index.php');
        exit();
    }

    //connexion pdo avec catch et redirection
    try {
        $pdo = connexion();
    } catch (Exception $e) {
        $_SESSION['erreurs'] = $e->getMessage();
        header('Location: pageErreurs.php');
        exit();
    }

    //vérification d'autorisation du role
    $roleUser = recupererRole($pdo, $_SESSION['idUtilisateur']);
    if ($roleUser > 2) {
        header('Location: accueil.php');
        exit();
    }

    //récupération des données asso (pas dans variables de session)
    $infoAssociation = recupererInfosAsso($pdo)->fetch();

    //vérification du getter (peut etre faire avant)
    //(modifier la redirection vers page inexistante)
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header('Location: consulter.php');
        exit();
    }

    //récupération de l'id en int et utilisation pour récupération du membre
    $idMembre = intval($_GET['id']);
    $membre = recupererMembreParId($pdo, $idMembre);

    //redirection si non membre (modifier la redirection vers page inexistante)
    if (!$membre) {
        header('Location: consulter.php');
        exit();
    }

    //récuperer les données du formulaire du membre
    $donneesFormulaire = recupererDonneesFormulaireMembre($pdo, $idMembre);

    $tousDocumentsValides = true;
    $ilYADesDocuments = false;

    //vérification des documents
    if (!empty($donneesFormulaire)) {
        foreach ($donneesFormulaire as $rubrique) {
            foreach ($rubrique as $champ) {
                if ($champ['type'] === 'file') {
                    $ilYADesDocuments = true;
                    if (($champ['statut_validation'] ?? '') !== 'VALIDE') {
                        $tousDocumentsValides = false;
                        break;
                    }
                }
            }
        }
    }

    //si il n'y a pas de document alors ils sont tous bon
    if (!$ilYADesDocuments) {
        $tousDocumentsValides = true;
    }

    //récupération des roles
    $listeRoles = recupererTousLesRoles($pdo);

    //récupération de si l'utilisateur et le membre examiné sont les meme
    $estLeMemeMembre = ($_SESSION['idUtilisateur'] == $idMembre);
    $dossierEstComplet = true;

    //vérification si les champs obligatoire sont complet ou pas
    if (!empty($donneesFormulaire)) {
        foreach ($donneesFormulaire as $rubrique) {
            if (is_array($rubrique)) {
                foreach ($rubrique as $champ) {
                    if (isset($champ['obligatoire']) && $champ['obligatoire'] == 1) {
                        if ($champ['type'] === 'file') {
                            if (empty($champ['chemin_fichier'])) {
                                $dossierEstComplet = false;
                                break 2; // Sortir des deux boucles
                            }
                        } else {
                            if (empty($champ['valeur'])) {
                                $dossierEstComplet = false;
                                break 2;
                            }
                        }
                    }
                }
            }
        }
    } else {
        $dossierEstComplet = false;
    }

    //booleen pour savoir si le membre est validable
    $afficherBoutonValidation = ($dossierEstComplet && !$estLeMemeMembre && $tousDocumentsValides);

    $msgValide = "";
    $msgErreur = "";
    $nouveauMdpGenere = "";


    if (isset($_POST['action'])) {
        //si mot de passe pas de redirection sur cette page
        if ($_POST['action'] === 'nouveau_mdp') {
            $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%";
            $nouveauMdpGenere = substr(str_shuffle($chars), 0, 10);

            if (modifierMdpMembre($pdo, $idMembre, $nouveauMdpGenere)) {
                $msgValide = "Le mot de passe a &eacute;t&eacute; r&eacute;initialis&eacute;.";
            } else {
                $msgErreur = "Erreur lors de la r&eacute;initialisation du mot de passe.";
            }
            //sinon redirection
        } else {
            //modifier les données inutile de l'utilisateur
            if ($_POST['action'] === 'modifier') {
                if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['role'])) {
                    try {
                        modifierInfosMembre($pdo, $idMembre, $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['tel'], intval($_POST['role']));
                        $membre = recupererMembreParId($pdo, $idMembre);
                        $msgValide = "Informations mises &agrave; jour avec succ&egrave;s.";
                    } catch (Exception $e) {
                        $msgErreur = "Erreur lors de la modification.";
                    }
                } else {
                    $msgErreur = "Tous les champs obligatoires doivent &ecirc;tre remplis.";
                }
            }

            //validation du membre
            if ($_POST['action'] === 'validerDossier') {
                if ($_SESSION['idUtilisateur'] == $idMembre) {
                    $msgErreur = "Action interdite : Vous ne pouvez pas valider votre propre dossier.";
                } else {
                    if (validerDossierMembre($pdo, $idMembre)) {
                        $msgValide = "Le dossier a &eacute;t&eacute; valid&eacute; avec succ&egrave;s.";
                        $membre = recupererMembreParId($pdo, $idMembre);
                    } else {
                        $msgErreur = "Erreur lors de la validation du dossier.";
                    }
                }
            }

            //validation d'un document du membre (indevalidable)
            if ($_POST['action'] === 'validerDocument') {
                if (!empty($_POST['idFichier'])) {
                    if (validerDocument($pdo, intval($_POST['idFichier']))) {
                        $msgValide = "Document valid&eacute; avec succ&egrave;s.";
                        $donneesFormulaire = recupererDonneesFormulaireMembre($pdo, $idMembre);
                    } else {
                        $msgErreur = "Erreur technique lors de la validation.";
                    }
                }
            }

            //suppression du membre
            if ($_POST['action'] === 'supprimerDossier') {
                if (supprimerMembre($pdo, $idMembre)) {
                    $_SESSION['flash_message'] = ['type' => 'success', 'text' => "Membre supprim&eacute;."];
                    header('Location: consulter.php');
                    exit();
                } else {
                    $msgErreur = "Impossible de supprimer ce membre.";
                }
            }

            //invalidation du document (impossible a valider aprés)
            if ($_POST['action'] === 'refuserDocument') {
                if (!empty($_POST['idFichier'])) {
                    if (refuserDocument($pdo, $_POST['idFichier'], $_POST['motif_refus'])) {
                        $msgValide = "Document refus&eacute;.";
                        $donneesFormulaire = recupererDonneesFormulaireMembre($pdo, $idMembre);
                    } else {
                        $msgErreur = "Erreur lors du refus.";
                    }
                }
            }

            header('Location: detailsMembre.php?id=' . $idMembre);
            exit();
        }


    }

    //récupération des dates
    $dateCrea = !empty($membre['date_creation']) ? date("d/m/Y &agrave; H:i", strtotime($membre['date_creation'])) : '<span class="text-muted fst-italic">Non renseign&eacute;</span>';
    $dateMaj = !empty($membre['date_maj']) ? date("d/m/Y &agrave; H:i", strtotime($membre['date_maj'])) : '<span class="text-muted fst-italic">Non renseign&eacute;</span>';
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!--affichage du nom du membre dans le title-->
        <title>Fiche Membre - <?php echo htmlspecialchars($membre['nom'] ?? 'Non renseigné'); ?></title>

        <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        <link href="../css/config.css" rel="stylesheet">
        <link href="../css/charteGraphique.css" rel="stylesheet">
        <link href="../css/detailsMembre.css" rel="stylesheet">
        <link href="../css/styleDynamique.php" rel="stylesheet">

        <script src="../bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>
        <script src="../modele/js/tuto_details.js" defer></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar fixed-top navbar-expand-md navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <!--affichage du logo-->
                <img src="<?php echo $infoAssociation['logo'] ?>" alt="logo">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="accueil.php">Accueil</a></li>
                    <?php
                    //vérification pour barre en haut (récupération répétitive)
                    if (isset($_SESSION['isConnect']) && $_SESSION['isConnect']) {
                        echo '<li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="formulaire.php">Inscription</a></li>';
                        $role = recupererRole($pdo, $_SESSION['idUtilisateur']);
                        if ($role <= 2) {
                            echo '<li class="nav-item"><a class="nav-link active" href="administration.php">Administration</a></li>';
                        }
                        if ($role == 1) {
                            echo '<li class="nav-item"><a class="nav-link" href="personalisationSite.php">Association</a></li>';
                            echo '<li class="nav-item"><a class="nav-link" href="persoFormulaire.php">Formulaire</a></li>';
                        }
                    }
                    ?>
                    <li class="nav-item ps-md-4 mt-3 mt-md-0">
                        <?php
                        //inutile, redirection tout en haut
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

    <div class="container container-gestion mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="administration.php" class="text-decoration-none text-muted small mb-2 d-inline-block hover-primary">
                    <i class="bi bi-arrow-left"></i> Retour &agrave; la liste
                </a>
                <h1 class="page-title text-start">Fiche Membre</h1>
            </div>
            <div class="text-end">
                <!--petite bulle en haut-->
                <?php if (isset($membre['est_complet']) && $membre['est_complet'] == 1): ?>
                    <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm">
                                        <i class="bi bi-check-circle-fill me-1"></i> Dossier Valid&eacute;
                                    </span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm">
                                        <i class="bi bi-clock-history me-1"></i> En attente
                                    </span>
                <?php endif; ?>
            </div>
        </div>
        <!--affichage des messages informatif des actions-->
        <?php if ($msgValide): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $msgValide; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($msgErreur): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $msgErreur; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!--affichage du nouveau mot de passe-->
        <?php if ($nouveauMdpGenere): ?>
            <div class="alert alert-info border-0 shadow-sm p-4 text-center">
                <h4 class="alert-heading fw-bold"><i class="bi bi-key-fill me-2"></i>Nouveau mot de passe g&eacute;n&eacute;r&eacute;</h4>
                <p class="mb-2">Veuillez communiquer ce mot de passe au membre. Il ne sera plus visible apr&egrave;s avoir quitt&eacute; cette page.</p>
                <div class="bg-white p-3 rounded d-inline-block border shadow-sm mt-2">
                    <span class="h2 font-monospace text-primary mb-0 user-select-all"><?php echo $nouveauMdpGenere; ?></span>
                </div>
            </div>
        <?php endif; ?>


        <div class="row g-4">
            <div class="col-lg-4">
                <!--grande bulle avec nom, role, identifiant, email et telephone-->
                <div class="cadre p-4 text-center">
                    <h4 class="fw-bold mb-1"><?php echo afficherValeur($membre['prenom'] ?? 'Non renseigné' . ' ' . $membre['nom'] ?? 'Non renseigné'); ?></h4>
                    <p class="text-muted mb-3 badge bg-light text-dark border"><?php echo afficherValeur($membre['role']); ?></p>
                    <hr class="my-3 opacity-25">
                    <div class="text-start small">
                        <div class="mb-3">
                            <span class="text-muted d-block text-uppercase">Identifiant</span>
                            <span class="font-monospace fw-bold bg-light px-2 py-1 rounded"><?php echo afficherValeur($membre['identifiant']); ?></span>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted d-block text-uppercase">Email</span>
                            <a href="mailto:<?php echo afficherValeur($membre['mail'] ?? 'Non renseigné'); ?>" class="text-decoration-none fw-bold text-dark">
                                <?php echo afficherValeur($membre['mail'] ?? 'Non renseigné'); ?>
                            </a>
                        </div>
                        <div class="mb-2">
                            <span class="text-muted d-block text-uppercase">T&eacute;l&eacute;phone</span>
                            <span class="fw-bold"><?php echo !empty($membre['num_tel']) ? afficherValeur($membre['num_tel']) : '00000000'; ?></span>
                        </div>
                    </div>
                </div>
                <!--actions possibles-->
                <div class="cadre p-4">
                    <h5 class="fw-bold mb-3 fs-6 text-uppercase text-muted">Actions</h5>
                    <div class="d-grid gap-2">
                        <!--modifier les infos inutile-->
                        <button class="btn btn-outline-primary btn-sm text-start btn-sidebar" data-bs-toggle="modal" data-bs-target="#modalModifier">
                            <i class="bi bi-pencil-square me-2"></i> Modifier informations
                        </button>
                        <!--réinitialiser le mot de passe-->
                        <button class="btn btn-outline-secondary btn-sm text-start btn-sidebar" data-bs-toggle="modal" data-bs-target="#modalMdp">
                            <i class="bi bi-key me-2"></i> R&eacute;initialiser mot de passe
                        </button>
                        <!--validation dossier-->
                        <?php if ($afficherBoutonValidation && $membre['est_complet'] == 0): ?>
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="validerDossier">
                                <button type="button" class="btn btn-success btn-sm text-start btn-sidebar" data-bs-toggle="modal" data-bs-target="#modalValiderDossier">
                                    <i class="fas fa-check-circle me-2"></i>Valider le dossier
                                </button>
                            </form>
                            <!--message d'auto validation-->
                        <?php elseif ($estLeMemeMembre): ?>
                            <div class="alert alert-warning py-2 mb-0" id="auto-validation">
                                <small><i class="bi bi-info-circle"></i> Auto-validation impossible.</small>
                            </div>
                            <!--si le dossier est incomplet-->
                        <?php elseif (!$dossierEstComplet): ?>
                            <div class="alert alert-secondary py-2 mb-0" id="dossier-incomplet">
                                <small><i class="bi bi-hourglass-split"></i> Dossier incomplet.</small>
                            </div>
                        <?php endif; ?>

                        <hr class="my-1 text-muted">
                        <!--supprimer le membre-->
                        <button class="btn btn-outline-danger btn-sm text-start" data-bs-toggle="modal" data-bs-target="#modalSupprimerDossier">
                            <i class="bi bi-trash me-2"></i> Supprimer le membre
                        </button>
                    </div>
                </div>

                <!--date de création et de derniere mise à jour-->
                <div class="cadre p-4">
                    <h5 class="fw-bold mb-3 fs-6 text-uppercase text-muted">Historique</h5>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-3 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-calendar-plus me-2 text-primary"></i> Cr&eacute;ation :</span>
                            <span><?php echo $dateCrea; ?></span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-calendar-check me-2 text-primary"></i> Mise &agrave; jour :</span>
                            <span><?php echo $dateMaj; ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="cadre p-4 h-100">
                    <h3 class="fw-bold mb-4 text-primary-custom fs-4 border-bottom pb-3">
                        <i class="bi bi-file-earmark-text me-2"></i> Informations du dossier
                    </h3>

                    <!--si l'admin n'as pas crée de formulaire-->
                    <?php if (empty($donneesFormulaire)): ?>
                        <div class="text-center py-5">
                            <div class="mb-3 text-muted opacity-50"><i class="bi bi-inbox fs-1"></i></div>
                            <h5 class="text-muted">Aucune donn&eacute;e disponible</h5>
                            <p class="text-muted small">Ce membre n'a pas encore commenc&eacute; &agrave; remplir le formulaire.</p>
                        </div>
                    <?php else: ?>
                        <!--affichage des rubriques-->
                        <div class="accordion" id="accordionDossier">
                            <?php $index = 0; ?>
                            <?php foreach ($donneesFormulaire as $nomRubrique => $champs): ?>
                                <?php
                                $index++;
                                $rubriqueIncomplete = false;
                                foreach ($champs as $champ) {
                                    // Si type 'file', on vérifie chemin_fichier, sinon valeur (commentaire des dévellopeurs)
                                    $estVide = ($champ['type'] === 'file') ? empty($champ['chemin_fichier']) : empty($champ['valeur']);
                                    if ($estVide) {
                                        $rubriqueIncomplete = true;
                                        break;
                                    }
                                }
                                ?>
                                <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden">
                                    <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                        <button class="accordion-button <?php echo $index === 1 ? '' : 'collapsed'; ?> fw-bold bg-light <?php echo $rubriqueIncomplete ? 'text-danger' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>" aria-expanded="<?php echo $index === 1 ? 'true' : 'false'; ?>">
                                            <?php echo htmlspecialchars($nomRubrique); ?>
                                            <?php if ($rubriqueIncomplete): ?>
                                                <span class="badge bg-danger ms-auto me-3"><i class="bi bi-exclamation-circle me-1"></i> Incomplet</span>
                                            <?php endif; ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index === 1 ? 'show' : ''; ?>" data-bs-parent="#accordionDossier">
                                        <div class="accordion-body bg-white">
                                            <div class="row g-3">
                                                <?php foreach ($champs as $champ): ?>
                                                    <?php
                                                    //vérification des états des champs
                                                    $estFichier = ($champ['type'] === 'file');
                                                    $aUnFichier = $estFichier && !empty($champ['chemin_fichier']);

                                                    $idFichierUnique = $aUnFichier ? $champ['id_fichier'] : 0;

                                                    $idModalVal = "modalVal_" . $idFichierUnique;
                                                    $idModalRef = "modalRef_" . $idFichierUnique;

                                                    $statutDoc = recupererStatutFichier($pdo, $idMembre, $idFichierUnique);
                                                    $statut = $statutDoc ? $statutDoc['statut'] : 'NON FOURNI';

                                                    $champVide = $estFichier ? !$aUnFichier : empty($champ['valeur']);
                                                    $borderClass = $champVide ? 'border-danger bg-danger bg-opacity-10' : 'border rounded-3 bg-light bg-opacity-10';
                                                    ?>

                                                    <div class="col-md-6 col-12">
                                                        <div class="p-3 h-100 <?php echo $borderClass; ?>">
                                                            <label class="small fw-bold d-block mb-1 text-uppercase text-muted">
                                                                <?php
                                                                echo afficherValeur($champ["libelle"]);
                                                                //affichage du statut du champ si c'est un type file
                                                                if ($estFichier) {
                                                                    if ($statut === 'VALIDE') {
                                                                        $classeTexte = 'text-success';
                                                                    } elseif ($statut === 'EN ATTENTE') {
                                                                        $classeTexte = 'text-warning';
                                                                    } elseif ($statut === 'REFUSE') {
                                                                        $classeTexte = 'text-danger';
                                                                    } else {
                                                                        $classeTexte = 'text-muted';
                                                                    }
                                                                    echo '<div class="' . $classeTexte . '">' . $statut . '</div>';
                                                                }
                                                                ?>

                                                            </label>

                                                            <div class="mt-1 d-flex justify-content-between align-items-center w-100">
                                                                <?php if ($estFichier): ?>
                                                                    <?php if ($aUnFichier): ?>
                                                                        <!--affichage des bouton d'action sur les document-->
                                                                        <?php if ($statut !== 'NON FOURNI') { ?>
                                                                            <a href="<?php echo afficherValeur($champ['chemin_fichier']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                                <i class="bi bi-paperclip me-1"></i> Voir le document
                                                                            </a>
                                                                        <?php }
                                                                        if ($statut === 'EN ATTENTE') { ?>
                                                                            <a href="<?php echo afficherValeur($champ['chemin_fichier']); ?>" target="_blank" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#<?php echo $idModalVal; ?>">
                                                                                <i class="bi bi-check-lg"></i> Valider
                                                                            </a>
                                                                            <a href="<?php echo afficherValeur($champ['chemin_fichier']); ?>" target="_blank" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#<?php echo $idModalRef; ?>">
                                                                                <i class="bi bi-x-circle"></i> Refuser
                                                                            </a>
                                                                        <?php } ?>
                                                                        <!--modal si cliquer sur valider-->
                                                                        <div class="modal fade" id="<?php echo $idModalVal; ?>" tabindex="-1" aria-hidden="true">
                                                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                                                <div class="modal-content text-center p-3">
                                                                                    <div class="modal-body">
                                                                                        <div class="mb-3 text-success bg-success bg-opacity-10 d-inline-block p-3 rounded-circle">
                                                                                            <i class="bi bi-check-lg fs-3"></i>
                                                                                        </div>
                                                                                        <h5 class="fw-bold">Valider le document ?</h5>
                                                                                        <p class="text-muted small">
                                                                                            Confirmez-vous que le document de ce membre est valide ?
                                                                                        </p>
                                                                                        <form method="POST">
                                                                                            <input type="hidden" name="action" value="validerDocument">
                                                                                            <input type="hidden" name="idFichier" value="<?php echo $idFichierUnique; ?>">
                                                                                            <div class="d-grid gap-2">
                                                                                                <button type="submit" class="btn btn-success">Oui, valider</button>
                                                                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                                                                            </div>
                                                                                        </form>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!--modal si cliquer sur supprimer-->
                                                                        <div class="modal fade" id="<?php echo $idModalRef; ?>" tabindex="-1" aria-hidden="true">
                                                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                                                <div class="modal-content text-center p-3">
                                                                                    <div class="modal-body">
                                                                                        <div class="mb-3 text-danger bg-danger bg-opacity-10 d-inline-block p-3 rounded-circle">
                                                                                            <i class="bi bi-x-circle"></i>
                                                                                        </div>
                                                                                        <h5 class="fw-bold">Refuser le document ?</h5>
                                                                                        <p class="text-muted small">
                                                                                            Votre message de refus sera transmis au membre.
                                                                                        </p>
                                                                                        <form method="POST">
                                                                                            <input type="hidden" name="action" value="refuserDocument">
                                                                                            <input type="hidden" name="idFichier" value="<?php echo $idFichierUnique; ?>">
                                                                                            <label>
                                                                                                <textarea name="motif_refus" placeholder="Entrez les raisons du refus ici"></textarea>
                                                                                            </label>
                                                                                            <div class="d-grid gap-2">
                                                                                                <button type="submit" class="btn btn-danger">Oui, refuser</button>
                                                                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                                                                            </div>
                                                                                        </form>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                <?php else: ?>
                                                                    <span class="fw-medium text-dark">
                                                                                        <?php echo afficherValeur($champ['valeur'] ?? ''); ?>
                                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!--modal pour,j modification des informations inutile-->
    <div class="modal fade" id="modalModifier" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Modifier les informations</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="modifier">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nom</label>
                                <input type="text" class="form-control" name="nom" value="<?php echo afficherValeur($membre['nom'] ?? 'Non renseigné'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Pr&eacute;nom</label>
                                <input type="text" class="form-control" name="prenom" value="<?php echo afficherValeur($membre['prenom'] ?? 'Non renseigné'); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo afficherValeur($membre['mail'] ?? 'Non renseigné'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">T&eacute;l&eacute;phone</label>
                                <input type="text" class="form-control" name="tel" value="<?php echo afficherValeur($membre['num_tel'] ?? '0000000000'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">R&ocirc;le</label>
                                <select name="role" class="form-select" required>
                                    <!--affichage select role-->
                                    <?php $isFullAdmin = recupererNombreAdmin($pdo) == 2;
                                    foreach ($listeRoles as $role) {
                                        $isSelected = ($role['id_role'] == $membre['id_role']) ? 'selected' : '';
                                        //vérification si deux admins
                                        if ($isFullAdmin) {
                                            if ($role['id_role'] != 1) {
                                                echo '<option value="' . htmlspecialchars($role['id_role']) . '" ' . $isSelected . '>';
                                                echo htmlspecialchars($role['role']);
                                                echo '</option>';
                                            }
                                        } else {
                                            echo '<option value="' . htmlspecialchars($role['id_role']) . '" ' . $isSelected . '>';
                                            echo htmlspecialchars($role['role']);
                                            echo '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--modal pour validation de modification du mot de passe-->
    <div class="modal fade" id="modalMdp" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-3">
                <div class="modal-body">
                    <div class="mb-3 text-warning bg-warning bg-opacity-10 d-inline-block p-3 rounded-circle">
                        <i class="bi bi-key-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Nouveau mot de passe ?</h5>
                    <p class="text-muted small">
                        Cela va g&eacute;n&eacute;rer un nouveau mot de passe al&eacute;atoire pour <strong><?php echo htmlspecialchars($membre['prenom'] ?? 'Non renseigné'); ?></strong>.
                    </p>
                    <form method="POST">
                        <input type="hidden" name="action" value="nouveau_mdp">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning text-dark">G&eacute;n&eacute;rer maintenant</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!--modal pour la validation de la validation du membre-->
    <div class="modal fade" id="modalValiderDossier" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-3">
                <div class="modal-body">
                    <div class="mb-3 text-success bg-success bg-opacity-10 d-inline-block p-3 rounded-circle">
                        <i class="bi bi-check-lg fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Valider le dossier ?</h5>
                    <p class="text-muted small">
                        Confirmez-vous que le dossier de ce membre est complet ?
                    </p>
                    <form method="POST">
                        <input type="hidden" name="action" value="validerDossier">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Oui, valider</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!--modal pour la validation de la suppression du membre-->
    <div class="modal fade" id="modalSupprimerDossier" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-3">
                <div class="modal-body">
                    <div class="mb-3 text-danger bg-danger bg-opacity-10 d-inline-block p-3 rounded-circle">
                        <i class="bi bi-trash-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Supprimer d&eacute;finitivement ?</h5>
                    <p class="text-muted small">
                        Cette action est irr&eacute;versible. Le membre et son dossier seront effac&eacute;s.
                    </p>
                    <form method="POST">
                        <input type="hidden" name="action" value="supprimer">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">Oui, supprimer</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!--footer basique-->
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