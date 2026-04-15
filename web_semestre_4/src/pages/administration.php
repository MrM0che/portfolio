<?php
    session_start();

    require("../modele/php/configBd.php");
    require("../modele/php/gestionMembre.php");
    require("../modele/php/recuperationDonnees.php");
    require("../modele/php/modeleConsulter.php");
    require("../modele/php/exportDonnees.php");
    require("../modele/php/importDonnees.php");

    //vérification connection
    if (!isset($_SESSION['isConnect']) || !$_SESSION['isConnect']) {
        header('Location: ../index.php');
        exit();
    }

    //connection bas de données
    try {
        $pdo = connexion();
    } catch (Exception $e) {
        $_SESSION['erreurs'] = $e->getMessage();
        header('Location: pageErreurs.php');
        exit();
    }

    //vérification droit du role de l'utilisateur
    $roleUser = recupererRole($pdo, $_SESSION['idUtilisateur']);
    if ($roleUser > 2) {
        header('Location: accueil.php');
        exit();
    }

    //récuperation des info de l'association
    $infoAssociation = recupererInfosAsso($pdo)->fetch();
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $numTel = $_POST['numTel'] ?? '';
    $login = $_POST['login'] ?? '';
    $role = $_POST['role'] ?? '';
    $asso = $_POST['asso'] ?? '';

    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'exportTableMembre') {
            try {
                exporterTableUtilisateurs($pdo);
            } catch (Exception $e) {
                $_SESSION['flash_message'] = [
                        'type' => 'danger',
                        'text' => "Erreur lors de l'exportation des utilisateurs"
                ];
            }
        }

        if ($_POST['action'] == "exportUtilisateursPersonnalise") {
            try {
                exporterDonneesUtilisateurPersonnalise($pdo, $nom, $prenom, $email, $numTel, $login, $role, $asso);
            } catch (Exception $e) {
                $_SESSION['flash_message'] = [
                        'type' => 'danger',
                        'text' => "Erreur lors de l'exportation des utilisateurs"
                ];
            }
        }

        if ($_POST['action'] == "importMembres") {
            $message = uploadCSVmembres($pdo);
            if ($message === true) {
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => "Import réussi."];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => $message];
            }
        }

        if ($_POST['action'] === 'ajouter') {
            if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['role'])) {
                try {
                    ajouterMembre($pdo, $_POST['nom'], $_POST['prenom'], $_POST['email'], intval($_POST['role']));
                    $_SESSION['flash_message'] = ['type' => 'success', 'text' => "Nouveau membre ajouté avec succ&egrave;s."];
                } catch (Exception $e) {
                    $_SESSION['flash_message'] = ['type' => 'danger', 'text' => "Erreur : " . $e->getMessage()];
                }
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => "Tous les champs sont obligatoires."];
            }
        }

        if ($_POST['action'] === 'supprimer' && !empty($_POST['id_membre'])) {
            if (supprimerMembre($pdo, intval($_POST['id_membre']))) {
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => "Membre supprimé définitivement."];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => "Impossible de supprimer ce membre."];
            }
        }

        if ($_POST['action'] === 'valider' && !empty($_POST['id_membre'])) {
            if (validerDossierMembre($pdo, intval($_POST['id_membre']))) {
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => "Dossier validé avec succ&egrave;s."];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => "Erreur lors de la validation."];
            }
        }
        header("Location: administration.php");
        exit();
    }

    $msgValide = "";
    $msgErreur = "";
    if (isset($_SESSION['flash_message'])) {
        if ($_SESSION['flash_message']['type'] === 'success') {
            $msgValide = $_SESSION['flash_message']['text'];
        } else {
            $msgErreur = $_SESSION['flash_message']['text'];
        }
        unset($_SESSION['flash_message']);
    }

    $triActuel = $_POST['tri'] ?? 'nom_croissant';
    $filtreRoleActuel = $_POST['filtre_role'] ?? '';
    $rechercheActuelle = isset($_POST['recherche']) ? trim($_POST['recherche']) : '';
    $filtreStatut = $_POST['filtre_statut'] ?? '';

    try {
        $listeMembres = recupererMembreTrie($pdo, $triActuel, $filtreRoleActuel, $rechercheActuelle, $filtreStatut);
    } catch (Exception $e) {
        $erreur = "Erreur lors de la récupération : " . $e->getMessage();
        $listeMembres = [];
    }

    $listeRoles = recupererTousLesRoles($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Administration - <?php echo $infoAssociation['nom'] ?></title>

        <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        <link href="../css/config.css" rel="stylesheet">
        <link href="../css/charteGraphique.css" rel="stylesheet">
        <link href="../css/administration.css" rel="stylesheet">
        <link href="../css/styleDynamique.php" rel="stylesheet">

        <script src="../bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>
        <script src="../modele/js/administration.js" defer></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
<body class="d-flex flex-column min-vh-100">

<!--        Grille en haut de l'écran-->
<div class="grid-background"></div>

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

    <div class="admin-hero-wrapper">
        <div class="container">
            <div class="page-header d-flex justify-content-between align-items-end">
                <div>
                    <h1 class="page-title">Membres</h1>
                    <p class="page-subtitle">G&eacute;rez les acc&egrave;s et suivez les dossiers d'inscription.</p>
                </div>
                <button type="button" class="btn-main" data-bs-toggle="modal" data-bs-target="#modalAjout">
                    <i class="bi bi-plus-lg me-2"></i> Nouveau membre
                </button>
            </div>
        </div>
    </div>

    <div class="container container-gestion">

        <?php if ($msgValide): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $msgValide; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($msgErreur): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $msgErreur; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="search-container download-container">
            <form action="administration.php" method="post">
                <div class="d-flex gap-2 flex-wrap">
                    <input type="checkbox" name="nom">Nom
                    <input type="checkbox" name="prenom">Pr&eacute;nom
                    <input type="checkbox" name="email">Email
                    <input type="checkbox" name="numTel">Num&eacute;ro de t&eacute;l&eacute;phone
                    <input type="checkbox" name="login">Identifiant
                    <input type="checkbox" name="role">R&ocirc;le
                    <input type="checkbox" name="asso">Nom de l'association
                </div>


                <input type="hidden" name="action" value="exportUtilisateursPersonnalise">
                <button type="submit" class="btn-main text-center">
                    <i class="fa-solid fa-download"></i> T&eacute;l&eacute;charger au format CSV
                </button>
            </form>
        </div>

        <div class="search-container download-container data-tools">

            <div class="export-section">
                <h6 class="section-title"><i class="fa-solid fa-file-export"></i> Exportation</h6>
                <p class="text-muted small mb-3">T&eacute;l&eacute;charger la liste compl&egrave;te.</p>
                <form action="administration.php" method="post">
                    <input type="hidden" name="action" value="exportTableMembre">
                    <button type="submit" class="btn-outline-custom">
                        <i class="fa-solid fa-download"></i> Exporter les membres
                    </button>
                </form>
            </div>

            <div class="vertical-divider d-none d-md-block"></div>

            <div class="import-section">
                <h6 class="section-title"><i class="fa-solid fa-file-import"></i> Importation</h6>
                <form action="administration.php" method="post" enctype="multipart/form-data">
                    <div class="import-box">
                        <div class="input-group" id="search-placement">
                            <input type="file" id="csvMembreAsso" name="csvMembreAsso" class="form-control" aria-label="Upload">
                            <input type="hidden" name="action" value="importMembres">
                            <button type="submit" class="btn-main m-0">
                                Valider
                            </button>
                        </div>
                        <div class="mt-2 text-end">
                            <span class="badge bg-light text-secondary border">CSV uniquement (Max 1Mo)</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <form method="POST" action="administration.php#search-placement" id="search-container">
            <div class="search-container">

                <div class="search-input-group">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           name="recherche"
                           id="searchInput"
                           placeholder="Rechercher un membre..."
                           value="<?php echo htmlspecialchars($rechercheActuelle); ?>">
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <select id="filterRole" name="filtre_role" class="filter-select" onchange="this.form.submit()">
                        <option value="">Tous les R&ocirc;les</option>
                        <?php foreach ($listeRoles as $role):
                            $selected = ($filtreRoleActuel === $role['role']) ? 'selected' : '';
                            ?>
                            <option value="<?php echo htmlspecialchars($role['role']); ?>" <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($role['role']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" id="sortName" name="tri" value="nom_croissant" class="sort-button">
                        <i class="bi bi-sort-alpha-down"></i> Nom
                    </button>
                    <button type="submit" id="sortDateCreation" name="tri" value="date_creation" class="sort-button">
                        <i class="bi bi-calendar-plus"></i> Date
                    </button>

                    <input type="checkbox" class="btn-check" id="btn-check-statut" name="filtre_statut" value="true" onchange="this.form.submit()" <?php echo !empty($filtreStatut) ? 'checked' : ''; ?>>
                    <label class="sort-button" for="btn-check-statut">
                        <i class="bi bi-exclamation-circle text-warning"></i> &Agrave; valider
                    </label>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table-floating" id="membresTable">
                <thead>
                <tr>
                    <th data-sort-key="nom_prenom">Membre</th>
                    <th>Contact</th>
                    <th data-sort-key="role">R&ocirc;le</th>
                    <th data-sort-key="etat_dossier">Statut Dossier</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($listeMembres as $membre):
                    $nom_complet = htmlspecialchars($membre['nom'] ?? 'Non renseigné' . ' ' . $membre['prenom'] ?? 'Non renseigné');
                    $role_libelle = htmlspecialchars($membre['role'] ?? '');
                    ?>
                    <tr data-nom-prenom="<?php echo $nom_complet; ?>" data-email="<?php echo htmlspecialchars($membre['email'] ?? 'Non renseigné'); ?>">
                        <td data-label="Membre">
                            <a href="detailsMembre.php?id=<?php echo $membre['id_membre']; ?>" class="text-decoration-none">
                                <span class="info-main"><?php echo $nom_complet; ?></span>
                                <span class="info-sub text-muted small">Inscrit le <?php echo htmlspecialchars($membre['date_creation'] ?? '-'); ?></span>
                            </a>
                        </td>

                        <td data-label="Email">
                            <span class="info-sub text-dark mb-1"><?php echo htmlspecialchars($membre['email'] ?? 'Non renseigné'); ?></span>
                            <span class="badge bg-light text-dark border font-monospace">
                                        ID: <?php echo htmlspecialchars($membre['identifiant'] ?? 'Non renseigné'); ?>
                                    </span>
                        </td>

                        <td data-label="Rôle">
                                    <span class="role-badge">
                                        <?php echo $role_libelle; ?>
                                    </span>
                        </td>

                        <td data-label="Dossier">
                            <?php if ($membre['formulaire_ok'] == 1): ?>
                                <div class="status-indicator status-ok">
                                    <div class="dot"></div>
                                    <span>Complet</span>
                                </div>
                            <?php else: ?>
                                <div class="status-indicator status-ko">
                                    <div class="dot"></div>
                                    <span>En attente</span>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td data-label="Actions" class="text-end pe-4">
                            <div class="actions-group d-flex justify-content-end gap-2">
                                <?php if ($membre['id_membre'] !== 1 && $membre['id_membre'] != $_SESSION['idUtilisateur']) {?>
                                    <button type="button" class="btn-icon delete" data-bs-toggle="modal" data-bs-target="#modalSuppression"
                                            onclick="preparerSuppression(<?php echo $membre['id_membre']; ?>, '<?php echo addslashes($membre['nom'] ?? 'Non renseigné' . ' ' . $membre['prenom'] ?? 'Non renseigné'); ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php } ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (empty($listeMembres)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-search display-1 opacity-25 mb-3"></i><br>
                    Aucun membre ne correspond &agrave; votre recherche.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="modalAjout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light border-bottom-0">
                    <h5 class="modal-title fw-bold">Nouveau Membre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="administration.php" method="post">
                    <div class="modal-body p-4">
                        <input type="hidden" name="action" value="ajouter">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nom</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Pr&eacute;nom</label>
                                <input type="text" class="form-control" name="prenom" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">R&ocirc;le</label>
                                <select name="role" class="form-select" required>
                                    <option value="" disabled selected>Choisir un r&ocirc;le</option>
                                    <?php $isFullAdmin = recupererNombreAdmin($pdo) >= 2;
                                    foreach ($listeRoles as $role) {
                                        if ($isFullAdmin || $role['id_role'] != 1) {
                                            echo '<option value="' . htmlspecialchars($role['id_role']) . '">' . htmlspecialchars($role['role']) . '</option>';
                                        }
                                    } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn-main px-4">Cr&eacute;er</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalValidation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="mb-3 text-success bg-success bg-opacity-10 d-inline-block p-3 rounded-circle">
                        <i class="bi bi-check-lg fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Valider le dossier ?</h5>
                    <p class="text-muted small mb-4">
                        Confirmer que le dossier de <strong id="nomMembreAValider" class="text-dark"></strong> est complet.
                    </p>
                    <form method="POST" action="administration.php">
                        <input type="hidden" name="action" value="valider">
                        <input type="hidden" name="id_membre" id="idMembreValInput" value="">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Oui, valider</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        </div>
                    </form>
                </div>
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
                        La suppression d'<strong id="nomMembreASupprimer" class="text-dark"></strong>est irr&eacute;versible.
                    </p>
                    <form method="POST" action="administration.php">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id_membre" id="idMembreInput" value="">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">Oui, supprimer</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        </div>
                    </form>
                </div>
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
                                <li><a href="./administration.php">Espace Membre</a></li>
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