<?php
session_start();

require_once("../modele/php/configBd.php");
require_once("../modele/php/modeleProfil.php");
require_once("../modele/php/gestionMembre.php");
require_once("../modele/php/recuperationDonnees.php");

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
$idUtilisateur = $_SESSION['idUtilisateur'];

$messageErreur = null;
$messageValidation = null;

$nom = $prenom = $identifiant = $telephone = $email = "";

// Traitement Formulaire Infos
if (isset($_POST['nom'], $_POST['prenom'], $_POST['identifiant'], $_POST['email'])) {
    $nom = htmlspecialchars($_POST['nom'] ?? '');
    $prenom = htmlspecialchars($_POST['prenom'] ?? '');
    $identifiant = htmlspecialchars($_POST['identifiant'] ?? '');
    $telephone = htmlspecialchars($_POST['tel'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $mdp = !empty($_POST['mdp']) ? $_POST['mdp'] : null;
    $mdpConfirm = !empty($_POST['mdpConfirm']) ? $_POST['mdpConfirm'] : null;

    $infoActuelle = recupererInfoProfil($pdo, $idUtilisateur)->fetch();

    $listeErreurs = verifierInformationProfil($pdo, $idUtilisateur, $nom, $prenom, $identifiant, $mdp, $mdpConfirm, $telephone, $email);

    if (empty($listeErreurs)) {
        if (modifierInfoMembre($pdo, $idUtilisateur, $nom, $prenom, $identifiant, $email, $telephone, $mdp)) {
            $messageValidation = "Informations enregistr&eacute;es.";
        } else {
            $messageErreur = "Erreur technique lors de la sauvegarde.";
        }
    } else {
        $messageErreur = implode('<br>', $listeErreurs);
    }
}

$info = recupererInfoProfil($pdo, $idUtilisateur)->fetch();
if ($info) {
    $nom = $info['nom'];
    $prenom = $info['prenom'];
    $identifiant = $info['identifiant'];
    $telephone = $info['num_tel'];
    $email = $info['mail'];
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Profil - <?php echo htmlspecialchars($infoAssociation['nom']); ?></title>

        <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="../css/config.css" rel="stylesheet">
        <link href="../css/charteGraphique.css" rel="stylesheet">
        <link href="../css/profil.css" rel="stylesheet">
        <link href="../css/styleDynamique.php" rel="stylesheet">

        <script src="../bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>
        <script src="../modele/js/editionProfil.js" defer></script>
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
                            echo '<li class="nav-item"><a class="nav-link active" href="profil.php">Profil</a></li>';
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
            <div class="text-center mb-4">
                <h1>Votre profil</h1>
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

                    <form class="cadre mt-2" method="post" action="profil.php">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" id="nom" name="nom" class="form-control" value="<?php echo htmlspecialchars($nom); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="prenom" class="form-label">Pr&eacute;nom</label>
                                <input type="text" id="prenom" name="prenom" class="form-control" value="<?php echo htmlspecialchars($prenom); ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="tel" class="form-label">T&eacute;l&eacute;phone</label>
                                <input type="tel" id="tel" name="tel" maxlength="10" class="form-control" value="<?php echo htmlspecialchars($telephone ?? '0000000000'); ?>">
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="identifiant" class="form-label">Identifiant</label>
                                <input type="text" id="identifiant" name="identifiant" class="form-control" value="<?php echo htmlspecialchars($identifiant); ?>">
                            </div>
                            <div class="col-md-6"></div>

                            <div class="col-md-6 pt-3">
                                <label for="mdp" class="form-label">Nouveau mot de passe</label>
                                <input type="password" id="mdp" autocomplete="off" name="mdp" class="form-control" placeholder="Laisser vide si inchang&eacute;">
                            </div>
                            <div class="col-md-6 pt-3">
                                <label for="mdpConfirm" class="form-label">Confirmer le mot de passe</label>
                                <input type="password" autocomplete="off" id="mdpConfirm" name="mdpConfirm" class="form-control">
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mt-4">
                            <button type="submit" class="btn-main px-5 py-2">Enregistrer</button>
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