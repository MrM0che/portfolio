<?php
    session_start();

    require "modele/php/configBd.php";
    require "modele/php/modeleLogin.php";
    require "modele/php/recuperationDonnees.php";

    try {
        $pdo = connexion();
    } catch (Exception $e) {
        $_SESSION['erreurs'] = $e->getMessage();
        header('Location: pages/pageErreurs.php');
        exit();
    }

    // Reset de la connexion à l'arrivée
    $_SESSION['isConnect'] = false;

    $login = isset($_POST['login']) ? htmlspecialchars($_POST['login']) : '';
    $password = isset($_POST['password']) ? htmlspecialchars($_POST['password']) : '';

    if (!empty($login) && !empty($password)) {
        if (verifAuthentification($pdo, $login, $password)) {
            $_SESSION['isConnect'] = true;
            if (!associationPersonnalisee($pdo) && recupererRole($pdo, $_SESSION['idUtilisateur']) < 2) {
                 header('Location: pages/personalisationSite.php');
                 exit();
            } else {
                header('Location: pages/accueil.php');
                exit();
            }

        } else {
            $errorMessageLogin = "Identifiant ou mot de passe incorrect.";
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Connexion - WeMember</title>

        <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,600,800&display=swap" rel="stylesheet">
        <link href="css/config.css" rel="stylesheet">
        <link href="css/charteGraphique.css" rel="stylesheet">
        <link href="css/login.css" rel="stylesheet">
        <link href="css/styleDynamique.php" rel="stylesheet">
    </head>

    <body>

        <h1 class="titre-page">Bienvenue sur <span class="nom-entreprise">WeMember</span></h1>

        <div class="conteneur-principal">

            <div class="cote-formulaire">
                <form action="index.php" method="post">
                    <h2>Se connecter</h2>
                    <span class="sous-titre">Utilisez vos identifiants</span>

                    <?php if (isset($errorMessageLogin)): ?>
                        <div class="message-erreur">
                            <?php echo $errorMessageLogin; ?>
                        </div>
                    <?php endif; ?>

                    <div class="groupe-champs">
                        <input type="text" name="login" placeholder="Identifiant"
                               value="<?php echo htmlspecialchars($login)?>" required />
                    </div>

                    <div class="groupe-champs">
                        <input type="password" name="password" placeholder="Mot de passe" required />
                    </div>

                    <button type="submit" class="bouton-action bouton-connexion">Se connecter</button>
                </form>
            </div>

            <div class="cote-info">
                <h2>Bonjour !</h2>
                <p>Vous n'êtes pas encore adh&eacute;rent de l'association ? Acc&eacute;dez au site en tant qu'invit&eacute;.</p>

                <a href="pages/accueil.php">
                    <button type="button" class="bouton-action bouton-acces">Acc&eacute;der au site</button>
                </a>
            </div>

        </div>
        <div class="liens-bas-page">
            <a href="pages/contact.php">
                Contactez nous
            </a>
            <div class="espace"></div>
            <a href="pages/mentionsLegales.php">
                Mentions l&eacute;gales
            </a>
        </div>
    </body>
</html>