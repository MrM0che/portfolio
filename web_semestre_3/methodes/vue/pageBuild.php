<?php

/**
 * fonction ecrivant le header
 * @param bool $printLogType afin d'indiquer si l'user est connecté
 */
function printHeader(bool $printLogType, bool $index) {
    if ($index) {
        $contactPath = "pages/Contact.php";
        $faq = "pages/FoireAuxQuestions.php";
        $imgPath = "images/logo.png";
    } else {
        $contactPath = "Contact.php";
        $faq = "FoireAuxQuestions.php";
        $imgPath = "../images/logo.png";
    }

    $connectCard="";
    if ($printLogType) {
        $connectCard = '
                <div class="d-inline-flex align-items-center gap-2 p-2 rounded connectionCard">
                    <i class="fa-solid fa-user-shield iconStyle"></i>
                    <div class="text-start">
                        <small class="d-block" style="line-height:1;">Connecté en tant que</small>
                        <span class="fw-bold">'.htmlspecialchars($_SESSION["user"]["role"]).'</span>
                    </div>
                </div>
        
        ';
    }

    echo <<<HTML
        <header class="py-3 sticky-top" id="mainHeader">
            <div class="container-fluid">
                <div class="row align-items-center gy-3">

                    <div class="col-12 col-md-2 d-flex justify-content-center justify-content-md-start ps-md-5">
                        <div class="logoContainer">
                            <img src="$imgPath" alt="LOGO" class="logoImg">
                        </div>
                    </div>
    HTML;
    if (isset($_SESSION["asso"])) {
        echo <<<HTML
                        <div class="col-12 col-md-3 text-center text-md-start">
                            <span class="titre">
        HTML;
        echo htmlspecialchars($_SESSION["asso"]["nom"]);
        echo <<<HTML
                        </span>
                            <span class="mb-0 ">
                                <br><i class="fa-solid fa-location-dot me-1 iconStyle"></i>
        HTML;
        echo htmlspecialchars($_SESSION["asso"]["adresseComplete"]);
        echo <<<HTML
                            </span>
                        </div>
        HTML;
    } else {
        echo <<<HTML
                    <div class="col-12 col-md-3 text-center text-md-start">
                        <span class="titre">DataAssoc</span>
                    </div>
        HTML;
    }
    echo <<<HTML

                    <div class="col-12 col-md-3 text-center text-md-start">
                        $connectCard
                    </div>


                    <div class="col-12 col-md-3 text-center text-md-end">
                        <button class="btn btn-custom-action" id="themeButton" data-bs-toggle="modal" data-bs-target="#modalColor">Theme</button>
                        <a href="$contactPath" class="btn btn-custom-action">
                            <i class="fa-solid fa-envelope me-2"></i>Contact
                        </a>
                        <a href="$faq" class="btn btn-custom-action">
                            <i class="fa-solid fa-circle-question me-2"></i>FAQ
                        </a>
                    </div>

                </div>
            </div>
        </header>
        <div class="modal fade" id="modalColor" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered ">
                <div class="modal-content colorReversed">

                    <div class="modal-header colorBackground">
                        <h5 class="modal-title" id="modalAjoutLabel">
                            Choix des couleurs
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body colorBackground">
                        
                        <div class="color-picker-container"><h5>Choix de votre couleur principale : </h5>
    HTML;
                            printMainColorSelector();
    echo <<<HTML
                        </div>
                        <div class="color-picker-container"><h5>Choix de votre couleur secondaire : </h5>
    HTML;
                            printBaseColorSelector();
    echo <<<HTML
                        </div>
                    </div>
                    <div class="modal-footer"></div>
                </div>
            </div>
        </div>
    HTML;
}
/**
 * fonction ecrivant le header
 * @param BurgerItem $item le champ du menu burger correspondant à la page
 */
function printBurger(BurgerItem $item) {
    require_once "BurgerItem.php";
    require_once dirname(__DIR__)."/model/ModelCreationAssociation.php";
    require_once dirname(__DIR__)."/methodes_BD/connexionPDO.php";


    $arrayItem = array(
        'DASHBOARD' => "",
        'PROFILE' => "",
        'GESTION' => "",
        'PARAMETRE' => "",
        "EQUIPE" => "",
        "ADMIN" => "",
    );

    $arrayItem[$item->value]="active";


    echo <<<HTML
        <div class="burger-placement">
                <button class="burger-button" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral">
                    <i class="fa-solid fa-bars fa-lg"></i>
                </button>
            </div>
            
            <div class="offcanvas offcanvas-start custom-sidenav" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="menuLateral" aria-labelledby="menuLateralLabel" role="dialog">
        
                <div class="offcanvas-header border-bottom colorReversed">
                    <h5 class="offcanvas-title fw-bold colorReversed" id="menuLateralLabel">
                        <i class="fa-solid fa-compass me-2 colorReversed"></i><span class="colorReversed">Navigation</span>
                    </h5>
                    <button type="button" class="btn-close iconStyle" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                
                <div class="offcanvas-body p-0 pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {$arrayItem['DASHBOARD']}" href="Dashboard.php">
                                <i class="fa-solid fa-gauge-high"></i> 
                                Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {$arrayItem['PROFILE']}" href="Profil.php">
                                <i class="fa-solid fa-address-card"></i> 
                                Profil
                            </a>
                        </li>
    HTML;

    if ($_SESSION["user"]['role'] != "adhérent") {
        echo <<<HTML
        <li class="nav-item">
            <a class="nav-link {$arrayItem['GESTION']}" href="GestionAdherents.php">
                <i class="fa-solid fa-users"></i>
                Gestion Adhérents
            </a>
        </li>
        HTML;
    }

    echo <<<HTML
            <li class="nav-item accordion accordion-flush" id="accordionMenu">
                <div class="accordion-item bg-transparent border-0">
                    <h2 class="accordion-header" id="accordionHeader">
                        <button class="accordion-button collapsed ps-3" id="accordionButton" type="button" data-bs-toggle="collapse" data-bs-target="#submenu1">
                            <i class="fa-solid fa-building me-2 ms-1"></i>
                            Association
                        </button>
                    </h2>
                    <div id="submenu1" class="accordion-collapse collapse " data-bs-parent="#accordionMenu">
                        <ul class="list-unstyled ms-4 sideBar ps-2 my-2">
                            <li><a href="Equipe.php" class="nav-link py-1 small {$arrayItem['EQUIPE']}"><i class="fa-solid fa-people-group"></i> L'équipe</a></li>
        HTML;

    if ($_SESSION["user"]['role'] == "administrateur") {
        echo <<<HTML
                            <li><a href="GestionAssosiation.php" class="nav-link py-1 small {$arrayItem['PARAMETRE']}"><i class="fa-solid fa-gear"></i> Paramètres</a></li>
        HTML;

        $pdo = connexionPDO::connectBD();
        if (!thereIsTwoAdmin($pdo)) {
            echo <<<HTML
                                <li><a href="GestionAdmin.php" class="nav-link py-1 small {$arrayItem['ADMIN']}"><i class="fa-solid fa-people-group"></i> créer un Administrateur</a></li>
            HTML;
        }
    }

    echo <<<HTML
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item mt-4 border-top pt-2">
                        <a class="nav-link text-danger" href="deconnexion.php">
                            <i class="fa-solid fa-power-off text-danger"></i> 
                            Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    HTML;
}


/**
 * fonction de test
 */
function printHelloWorld(){

    echo "<div>Hello World</div>";

}
?>