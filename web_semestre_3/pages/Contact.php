<?php
    session_start();
    // Importation des mêmes fichiers que index.php pour éviter les erreurs de dépendances
    require("../methodes/methodes_BD/connexionPDO.php");
    require("../methodes/model/ModelAuthentification.php");
    require("../methodes/vue/BurgerItem.php");
    require("../methodes/vue/pageBuild.php");
    require("../methodes/model/ModelVerification.php");
    require("../methodes/utiles/CSStools.php");

    $pdo = connexionPDO::connectBD();
    $msgResultat = "";
    $isSuccess = false;

    // Traitement du formulaire de contact
    if (isset($_POST['btnContact'])) {
        $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
        $sujet = isset($_POST['sujet']) ? htmlspecialchars($_POST['sujet']) : '';
        $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';

        // Validation basique
        if (!empty($email) && !empty($sujet) && !empty($message)) {

            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                // ---------------------------------------------------------
                // TODO : Insérer ici la logique d'envoi de mail (mail() ou PHPMailer)
                // Exemple : mail("tonasso@exemple.com", $sujet, $message, "From: $email");
                // ---------------------------------------------------------

                $msgResultat = "Votre message a bien été envoyé !";
                $isSuccess = true;

                // On vide les champs après succès pour éviter le renvoi
                $_POST = array();
            } else {
                $msgResultat = "Format d'email invalide.";
            }
        } else {
            $msgResultat = "Veuillez remplir tous les champs.";
        }
    }
?>
<!DOCTYPE html>
<html lang="fr" class="clair">
<head>
    <meta charset="utf-8">
    <title>Contact - DataAssoc</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../CSS/styles.css">
    <link rel="stylesheet" href="../CSS/styleIndex.css">
    <link rel="stylesheet" href="../CSS/colorSelector.css">

    <script src="../JS/colorThemeScript.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
<br>
<div class="container mb-3">
    <div class="row justify-content-center">
        <div class="col-12 text-start"> <a href="Dashboard.php" class="btn colorReversed">
                <i class="fa-solid fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>
</div>
<div class="box">
    <div class="container">
        <form action="contact.php" method="post">
            <div class="row">
                <div class="col-mb-3 d-flex justify-content-center iconEspace">
                    <i class="fa-solid fa-envelope fa-5x"></i><br>
                </div>

                <div class="col-mb-3 d-flex justify-content-center text-center">
                    <?php
                        if (!empty($msgResultat)) {
                            $classeCouleur = $isSuccess ? "text-success" : "text-danger";
                            echo "<span class='$classeCouleur fw-bold'>$msgResultat</span>";
                        }
                    ?>
                </div>

                <div class="col-mb-3 d-flex justify-content-center textEspacement">
                    <input name="email" type="email" class="form-control w-50" placeholder="Votre adresse email" id="email"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="col-mb-3 d-flex justify-content-center textEspacement">
                    <input name="sujet" type="text" class="form-control w-50" placeholder="Sujet du message" id="sujet"
                    value="<?php echo isset($_POST['sujet']) ? htmlspecialchars($_POST['sujet']) : ''; ?>">
                </div>

                <div class="col-mb-3 d-flex justify-content-center textEspacement">
                    <textarea name="message" class="form-control w-50" rows="5" placeholder="Votre message..." id="message"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>

            </div>

            <div class="row">
                <div class="col-12 text-center btnValider">
                    <button type="submit" class="btn colorOutline" name="btnContact">
                        Envoyer
                    </button>
                </div>
            </div>
        </form>
        <br>
    </div>
</div>
</body>
</html>