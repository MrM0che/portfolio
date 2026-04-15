<?php
session_start();

require("../methodes/methodes_BD/connexionPDO.php");
require("../methodes/model/ModelAuthentification.php");
require("../methodes/vue/BurgerItem.php");
require("../methodes/vue/pageBuild.php");
require("../methodes/model/ModelVerification.php");
require("../methodes/utiles/CSStools.php");
?>
<!DOCTYPE html>
<html lang="fr" class="clair">
<head>
    <meta charset="utf-8">
    <title>FAQ - DataAssoc</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../CSS/styles.css">
    <link rel="stylesheet" href="../CSS/styleIndex.css">
    <link rel="stylesheet" href="../CSS/colorSelector.css">

    <script src="../JS/colorThemeScript.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <div class="margin-4 col-12 text-start"> <a href="Dashboard.php" class="btn colorReversed">
                    <i class="fa-solid fa-arrow-left me-2"></i>Retour
                </a>
            </div>
            <div class="text-center fs-2 mb-4 fw-bold titre">Foire Aux Questions</div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold text-center">
                        Questions communes
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold">
                        <i class="fa-solid fa-circle-question me-2 iconStyle"></i>
                        Je ne me souviens plus de mon identifiant / mot de passe, que faire ?
                    </div>
                    <br>
                    <p class="card-text">
                        Si vous ne vous souvenez plus de votre identifiant ou de votre mot de passe, contactez l'<strong>Administrateur</strong> via le bouton <strong>Contact</strong> se trouvant en haut à droite de la page de connexion.
                        <br><br>
                        <strong>RAPPEL</strong> : vos identifiants et mots de passe vous sont donnés à titre personnel, ils ne doivent en aucun cas être divulgués.
                    </p>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold">
                        <i class="fa-solid fa-circle-question me-2 iconStyle"></i>
                        Puis-je changer de thème de couleur ?
                    </div>
                    <br>
                    <p class="card-text">
                        Oui, cela est possible en cliquant sur le bouton <strong>Thème</strong> en haut à droite, puis en sélectionnant une couleur primaire et une couleur secondaire.
                        <br><br>
                        Vous êtes libre de personnaliser selon vos goûts et vos couleurs.
                    </p>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold text-center">
                        Adhérent
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold">
                        <i class="fa-solid fa-circle-question me-2 iconStyle"></i>
                        Comment mettre à jour mon profil ?
                    </div>
                    <br>
                    <p class="card-text">
                        Vous pouvez mettre à jour votre profil en vous connectant à votre espace, puis en cliquant sur le bouton de navigation (en haut à gauche), puis dans <strong>Profil</strong>.
                        <br><br>Libre à vous de renseigner les informations demandées.
                    </p>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold text-center">
                        Membre du bureau
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold">
                        <i class="fa-solid fa-circle-question me-2 iconStyle"></i>
                        Est-ce que je peux ajouter des personnes à l'association ?
                    </div>
                    <br>
                    <p class="card-text">
                        Oui, cela est possible en vous rendant dans votre espace, puis en cliquant sur le bouton de navigation (en haut à gauche), puis dans <strong>Gestion des Adhérents</strong>, ensuite cliquez sur le bouton <strong>Ajouter une personne</strong>, enfin renseignez ses informations puis cliquez sur <strong>Valider l'ajout</strong>.
                    </p>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold text-center">
                        Administrateur
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold">
                        <i class="fa-solid fa-circle-question me-2 iconStyle"></i>
                        Combien peut-il y avoir d'administrateurs dans une association ?
                    </div>
                    <br>
                    <p class="card-text">
                        <strong>2</strong> au maximum. S'il n'y a qu'un seul <strong>administrateur</strong> dans l'association, il peut s'il le souhaite créer un nouveau profil administrateur.
                    </p>
                </div>
            </div>

            <div class="col-12">
                <div class="dashboard-card mb-3">
                    <div class="card-title fs-5 fw-bold">
                        <i class="fa-solid fa-circle-question me-2 iconStyle"></i>
                        Comment créer un nouveau profil administrateur ?
                    </div>
                    <br>
                    <p class="card-text">
                        Pour cela, rendez-vous dans votre espace, puis en cliquant sur le bouton de navigation (en haut à gauche), puis dans <strong>Association</strong>, puis dans <strong>Créer un Administrateur</strong>, ensuite remplissez les champs demandés, enfin cliquez sur <strong>Valider l'ajout</strong>.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>