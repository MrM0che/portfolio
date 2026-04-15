<?php
    session_start();

    if (!isset($_SESSION['isConnect']) || !$_SESSION['isConnect']) {
        header('Location: ../index.php');
        exit();
    }

    if (isset($_SESSION['erreurs']) && !empty($_SESSION['erreurs'])) {
        $message = $_SESSION['erreurs'];
        unset($_SESSION['erreurs']);
    } else {
        $message = "Une erreur inconnue est survenue lors du traitement de votre demande.";
    }
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Attention</title>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <link href="../css/config.css" rel="stylesheet">
        <link href="../css/charteGraphique.css" rel="stylesheet">
        <link href="../css/erreurs.css" rel="stylesheet">
        <link href="../css/styleDynamique.php" rel="stylesheet">
    </head>
    <body>

        <div class="clean-card">

            <div class="shape-circle"></div>
            <div class="shape-square"></div>

            <i class="fas fa-exclamation-circle watermark-icon"></i>

            <div class="card-content">

                <span class="small-label">Erreur</span>

                <h1>Oups !</h1>

                <div class="error-text">
                    <?php echo $message; ?>
                </div>

                <div class="actions">
                    <a href="../index.php">
                        <button class="btn-main">
                            <i class="fas fa-arrow-left"></i> Accueil
                        </button>
                    </a>
                </div>

            </div>
        </div
    </body>
</html>