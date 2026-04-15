<?php
session_start();
    require("../modele/php/configFormulaire.php");
    require("../modele/php/configBd.php");
    require("../modele/php/recuperationDonnees.php");
    require("../modele/php/exportDonnees.php");
    require("../modele/php/importDonnees.php");

    $configRubriques = configChamps();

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

    $id_asso = $_SESSION['id_association'] ?? $_POST['id_association'] ?? 1;


    $configRubriques = recupererConfigDepuisBDD($pdo, $id_asso);


    if (empty($configRubriques)) {
        $configRubriques = configChamps();
    }

    $infoAssociation = recupererInfosAsso($pdo)->fetch();

    if (isset($_POST['exporterFormulaire'])) {
        exporterFormulaire($pdo);
    }

    $msgContenu = '';
    $msgType = '';

    if (isset($_POST['importerFormulaire'])) {
        $reussi = uploadCSVformulaire($pdo);
        if ($reussi === true) {
            $msgType = 'success';
            $msgContenu = "Le formulaire a été importé avec succès.";
        } else {
            $msgType = 'error';
            $msgContenu = $reussi;
        }
    }

    if (isset($_GET['success']) && $_GET['success'] == 1) {
        $msgType = 'success';
        $msgContenu = "La configuration a été enregistrée avec succès.";
    }

    if (isset($_GET['erreur']) && !empty($_GET['erreur'])) {
        $msgType = 'error';
        $msgContenu = htmlspecialchars($_GET['erreur']);
    }

    if ($msgContenu != '') {
        $classeCss = ($msgType === 'success') ? 'message-succes' : 'message-erreur';
        echo '<div class="message-statut ' . $classeCss . '">' . $msgContenu . '</div>';
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Personnalisation du formulaire</title>

        <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
        <link href="../css/config.css" rel="stylesheet">
        <link href="../css/charteGraphique.css" rel="stylesheet">
        <link href="../css/persoFormulaire.css" rel="stylesheet">
        <script src="../modele/js/persoFormulaire.js" defer></script>
        <link href="../css/styleDynamique.php" rel="stylesheet">

        <script src="../bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                                echo '<li class="nav-item"><a class="nav-link active" href="persoFormulaire.php">Formulaire</a></li>';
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

    <!-- Bouton pour ouvrir la sidebar -->
    <button id="openSidebar" type="button" title="Configurer le formulaire">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12.22 2h-.44a2 2 0 0 1-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 0 1-1.73l.43-.25a2 2 0 0 0 2 0l.15.08a2 2 0 0 1 2.73-.73l.22-.39a2 2 0 0 1-.73-2.73l-.15-.1a2 2 0 0 0-1-1.72v-.51a2 2 0 0 0 1-1.74l.15-.09a2 2 0 0 1 .73-2.73l-.22-.38a2 2 0 0 1-2.73-.73l-.15.08a2 2 0 0 0-2 0l-.43-.25a2 2 0 0 0-1-1.73V4a2 2 0 0 0-2-2z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>
    </button>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="flex justify-content-between align-items-center mb-3">
                <h5>Champs et param&egrave;tres</h5>
                <button class="close-btn" id="closeSidebar">✕</button>
            </div>
            <hr>

            <div class="mb-3">
                <h6>Affichage du formulaire</h6>
            </div>

            <div id="liste-checkboxes">
                <div id="zone_sidebar_rubriques">
                    <?php
                    // On calcule le nombre total de champs pour que les listes déroulantes aillent de 1 à Total
                    $totalChamps = 0;
                    foreach($configRubriques as $rub) {
                        $totalChamps += count($rub['champs']);
                    }
                    $globalIndex = 1;
                    $i = 1; // Sert pour mettre lid de la rubrique dans la BDD
                    ?>

                    <?php foreach ($configRubriques as $rubrique): ?>

                        <div class="mt-2 mb-1 px-2 fw-bold text-uppercase small text-muted" id="sidebar_titre_<?php echo $rubrique['id_rubrique']; ?>">
                            <?php echo $rubrique['titre']; ?>
                            <button type="button" class="btn-icon edit"
                                    onclick="ajouterDescriptionRubrique(this)">
                                <i class="fa fa-pencil"></i>
                            </button>
                            <button type="button" class="btn-icon delete"
                                    onclick="tenterSuppressionRubrique('<?php echo $rubrique['id_rubrique']; ?>')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>

                        <div id="sidebar_group_<?php echo $rubrique['id_rubrique']; ?>" class="rubrique-container-sidebar" data-id-rubrique="<?php echo $i; ?>">

                            <?php foreach ($rubrique['champs'] as $champ): ?>
                                <?php
                                $idDivCheckbox = 'div_chk_' . $champ['id'];
                                ?>

                                <?php
                                // On prépare des variables pour la lisibilité
                                $isLocked = isset($champ['locked']) && $champ['locked'] === true;
                                $disabledAttr = $isLocked ? 'disabled' : '';
                                $cursorClass = $isLocked ? 'not-allowed' : 'pointer';
                                $titleAttr = $isLocked ? 'Ce champ contient des donn&eacute;es adh&eacute;rents, il ne peut pas être modifi&eacute;.' : 'Modifier le libell&eacute;';
                                ?>

                                <div class="d-flex align-items-center justify-content-between sidebar-item sidebar-item-global"
                                     id="<?php echo $idDivCheckbox; ?>"
                                     data-field-id="<?php echo $champ['id']; ?>" data-type="<?php echo $champ['type']; ?>">

                                    <div class="form-check text-truncate">
                                        <input class="form-check-input" type="checkbox"
                                               id="<?php echo $champ['id']; ?>"
                                                <?php echo $champ['checked'] ? 'checked' : ''; ?> <?php echo $disabledAttr; ?>>
                                        <label class="form-check-label " for="<?php echo $champ['id']; ?>">
                                            <?php echo $champ['label']; ?>
                                            <?php if ($isLocked): ?>
                                                <span class="badge bg-secondary ms-1" title="Champ verrouill&eacute; car rempli par un adh&eacute;rent"><i class="fas fa-lock"></i></span>
                                            <?php endif; ?>
                                        </label>
                                        <button type="button" class="btn-icon edit"
                                                onclick="renommerChamp(this)" title="<?php echo $titleAttr; ?>" <?php echo $disabledAttr; ?>>
                                            <i class="fa fa-pencil"></i>
                                        </button>
                                    </div>

                                    <div>
                                        <select class="form-select form-select-sm select-position-global">
                                            <?php for($i = 1; $i <= $totalChamps; $i++): ?>
                                                <option value="<?php echo $i; ?>" <?php echo ($i == $globalIndex) ? 'selected' : ''; ?>>
                                                    <?php echo $i; ?>
                                                </option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>
                                <?php $globalIndex++; ?>
                            <?php endforeach; ?>
                        </div>
                        <hr class="m-1">
                    <?php endforeach; ?>
                </div>
            </div>

            <br><br><br>
            <div class="mb-3">
                <h6>Nouveau champ personnalis&eacute;</h6>
                <hr>
                <h6>Libelle du Champ</h6>
                <input type="text" id="nouveauLabel" class="form-control" placeholder="Nom du champ (ex: Age)">
                <br>
                <h6>Type du Champ</h6>
                <select id="nouveauType" class="form-select">
                    <option value="" selected disabled>-- Choisir un type --</option>

                    <optgroup label="Texte & Contact">
                        <option value="text">Texte court (Nom, Pr&eacute;nom...)</option>
                        <option value="textarea">Texte long (Commentaire, Description)</option>
                        <option value="email">Email</option>
                        <option value="tel">T&eacute;l&eacute;phone</option>
                        <option value="url">Lien Web (URL)</option>
                    </optgroup>

                    <optgroup label="Nombres & Dates">
                        <option value="number">Nombre (Entier)</option>
                        <option value="date">Date (Calendrier)</option>
                        <option value="time">Heure</option>
                    </optgroup>

                    <optgroup label="Choix">
                        <option value="select">Liste d&eacute;roulante (Choix unique)</option>
                        <option value="checkbox">Case &agrave; cocher (Oui/Non)</option>
                        <option value="radio">Bouton Radio</option>
                    </optgroup>

                    <optgroup label="Divers">
                        <option value="file">Fichier (Upload)</option>
                        <option value="color">S&eacute;lecteur de couleur</option>
                        <option value="password">Mot de passe</option>
                    </optgroup>
                </select>
                <br>
                <h6>Rubrique du Champ</h6>
                <select id="selectRubrique" class="form-select form-select-sm">
                    <?php foreach ($configRubriques as $rub): ?>
                        <option value="<?php echo $rub['id_rubrique']; ?>">
                            <?php echo $rub['titre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <br>
                <button class="btn-main" id="btnAjouterChamp">Ajouter</button>
            </div>
            <br><br><br>
            <div class="mb-3" id="liste-obligatoires">
                <h6>Obligation des champs</h6>
                <hr>
                <?php foreach ($configRubriques as $rubrique): ?>

                    <div id="obligation_group_<?php echo $rubrique['id_rubrique']; ?>" class="mb-3">
                        <strong class="text-muted small text-uppercase"><?php echo $rubrique['titre']; ?></strong>

                        <?php foreach ($rubrique['champs'] as $champ): ?>
                            <div class="form-check" id="div_oblig_<?php echo $champ['id']; ?>">
                                <input class="form-check-input check-obligation" type="checkbox"
                                       id="oblig_<?php echo $champ['id']; ?>" <?php if ($champ['obligatoire'] == 1) echo ' checked'; ?>>
                                <label class="form-check-label text-truncate" for="oblig_<?php echo $champ['id']; ?>">
                                    <?php echo $champ['label']; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endforeach; ?>
            </div>
            <br><br><br>
            <div class="mb-3">
                <h5>Configuration</h5>
                <button id="btnAjouterRubrique" class="btn btn-primary w-100 mb-3">
                    <i class="bi bi-folder-plus"></i>Ajouter une nouvelle Rubrique
                </button>
            </div>
        </div>

        <!-- Formulaire principal -->
        <div class="flex-grow-1 p-4">

            <div class="form-container importExport p-0 overflow-hidden">
                <div class="row g-0" id="importExport">
                    <div class="col-md-5 bg-light-blue d-flex flex-column justify-content-center align-items-center p-5 border-end-md">
                        <div class="mb-3 text-primary">
                            <i class="fas fa-file-export fa-3x"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Exporter</h5>
                        <p class="text-muted text-center small mb-4">
                            Téléchargez la configuration actuelle de votre formulaire au format CSV.
                        </p>
                        <form method="post">
                            <button class="btn btn-outline-primary rounded-pill px-4 fw-bold" name="exporterFormulaire">
                                <i class="fas fa-download me-2"></i> Exporter le CSV
                            </button>
                        </form>
                    </div>

                    <div class="col-md-7 p-5">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-file-import text-secondary me-2 fs-4"></i>
                            <h5 class="fw-bold text-dark mb-0">Importer un formulaire</h5>
                        </div>
                        <p class="text-muted small mb-4">
                            Sélectionnez un fichier <strong>.csv</strong> précédemment exporté pour importer la structure d'un nouveau formulaire.
                        </p>

                        <form method="post" enctype="multipart/form-data">
                            <div class="upload-zone mb-3">
                                <input type="file" name="csvFormulaire" id="csvInput" class="form-control" accept=".csv">
                                <label for="csvInput" class="upload-label">
                                    <i class="fas fa-cloud-upload-alt fa-2x mb-2 text-muted"></i>
                                    <span class="d-block text-dark fw-bold">Cliquez pour choisir un fichier</span>
                                    <span class="d-block x-small text-muted">Format CSV uniquement (Max 1Mo)</span>
                                </label>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn-main py-2 px-4" name="importerFormulaire">
                                    Valider l'import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="form-container cadre">
                <div class="form-title">Formulaire</div>
                <form id="monFormulaire">
                    <div id="zone_visuel_rubriques">
                        <?php foreach ($configRubriques as $rubrique): ?>

                            <div class="rubrique-display mb-4" id="rubrique_display_<?php echo $rubrique['id_rubrique']; ?>">
                                <h4 class="border-bottom pb-2 mb-3"><?php echo $rubrique['titre']; ?></h4>

                                <?php
                                $desc = $rubrique['description'] ?? '';
                                ?>

                                <p class="text-muted fst-italic mb-4 description-rubrique" id="description_rubrique_<?php echo $rubrique['id_rubrique']; ?>">
                                    <?php echo htmlspecialchars($desc); ?>
                                </p>

                                <div class="row" id="row_rubrique_<?php echo $rubrique['id_rubrique']; ?>">

                                    <?php foreach ($rubrique['champs'] as $champ): ?>
                                        <?php if ($champ['type'] === 'select'):  ?>
                                            <div class="col-md-6 mb-3" id="bloc_<?php echo $champ['id']; ?>">
                                                <label class="form-label"><?php echo $champ['label']; ?></label>
                                                <select class="form-control" name="<?php echo $champ['id']; ?>" <?php echo $champ['obligatoire'] ? 'required' : ''; ?>>
                                                    <option value="">S&eacute;lectionnez une option</option>
                                                    <?php
                                                    if (!empty($champ['options'])) {
                                                        $tabOptions = explode(',', $champ['options']);
                                                        foreach ($tabOptions as $opt) {
                                                            $opt = trim($opt);
                                                            echo '<option value="' . htmlspecialchars($opt) . '">' . htmlspecialchars($opt) . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                        <?php elseif ($champ['type'] === 'radio' || $champ['type'] === 'checkbox'):
                                            // Pour les radios/checkbox, on doit aussi découper les options
                                            if (!empty($champ['options'])) {
                                                $tabOptions = explode(',', $champ['options']);
                                                foreach ($tabOptions as $index => $opt) {
                                                    $opt = trim($opt);
                                                    // ID unique pour le label
                                                    $optionId = $champ['id'] . '_' . $index;
                                                    ?>
                                                    <div class="col-md-6 mb-3" id="bloc_<?php echo $champ['id']; ?>">
                                                        <input class="form-check-input"
                                                               type="<?php echo $champ['type']; ?>"
                                                               name="<?php echo $champ['id']; ?>"
                                                               id="<?php echo $optionId; ?>"
                                                               value="<?php echo htmlspecialchars($opt); ?>">
                                                        <label class="form-label" for="<?php echo $optionId; ?>">
                                                            <?php echo htmlspecialchars($opt); ?>
                                                        </label>
                                                    </div>
                                                    <?php
                                                }
                                            } else {
                                                echo "
                                                        <div class='col-md-6 mb-3'>
                                                           <input type='" . $champ['type'] . "' id='" . $champ['id'] . "' value='" . $champ['label'] . "'>
                                                           <label class='form-label'>" . $champ['label'] ."</label> 
                                                           
                                                        </div>
                                                    ";
                                            }
                                            ?>

                                        <?php elseif ($champ['type'] === 'textarea'): ?>
                                            <div class="col-md-12 mb-3" id="bloc_<?php echo $champ['id']; ?>">
                                                <label class="form-label"><?php echo $champ['label']; ?></label>
                                                <textarea class="form-control"></textarea>
                                            </div>
                                        <?php else : ?>
                                            <div class="col-md-6 mb-3" id="bloc_<?php echo $champ['id']; ?>">
                                                <label class="form-label"><?php echo $champ['label']; ?></label>
                                                <input type="<?php echo $champ['type']; ?>" class="form-control">
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </form>
                <div class="text-end mt-4">
                    <input type="submit" class="btn-main ms-auto" value="Valider">
                </div>

            </div>
            <div class="text-center">
                <form action="../modele/php/traitementConfig.php" method="POST" id="formConfig">

                    <input type="hidden" name="json_config" id="hidden_json_input">

                    <input type="hidden" name="nom_formulaire" id="hidden_nom_formulaire">

                    <button type="button" id="btnSauvegarder" class="btn-main centre">Enregistrer la configuration du formulaire</button>
                </form>
            </div>

            <div class="text-center mt-3">
                <button type="button" id="btnTelechargerPDF" class="btn-main centre">
                    <i class="fas fa-file-pdf"></i> T&eacute;l&eacute;charger le formulaire au format PDF
                </button>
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