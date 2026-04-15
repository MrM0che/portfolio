<?php
    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    session_start();

    require "../methodes/importExport/importExportCSV.php"; /*require ET use sont nécessaires*/
    use importExport\importExportCSV;

    require("../methodes/methodes_BD/connexionPDO.php");
    require("../methodes/model/ModelGestionAdherents.php");
    require dirname(__DIR__)."/methodes/utiles/CSStools.php";
    require("../methodes/vue/BurgerItem.php");
    require("../methodes/vue/pageBuild.php");
    require("../methodes/model/ModelVerification.php");
    require "../methodes/utiles/StatutUser.php";
    /* si la personne n'est pas connecter (access par lien) */
    if(!isset($_SESSION["connecter"]) || !$_SESSION["connecter"]){
        header("location: ../index.php");
        exit();
    }

    $pdo = connexionPDO::connectBD();

    $erreurs=array();

    $nom = "";
    $prenom = "";
    $mail = "";
    $nomRole = "";

    if (isset($_POST["role"])) {

        if(isset($_POST["nom"])){
            $nom = $_POST["nom"];
        }
        if(isset($_POST["prenom"])){
            $prenom = $_POST["prenom"];
        }
        if(isset($_POST["mail"])){
            $mail = $_POST["mail"];
        }
        if($_POST["role"] != "tous"){
            $nomRole = $_POST["role"];
        }
    }

    /*---vérification formulaire pour l'ajout des membres---*/
    $toutOkPourAjoutMembre = true;

    $isPresentNomPersonne = false;
    $isPresentPrenomPersonne = false;
    $isPresentEmailPersonne = false;
    $isPresentLoginPersonne = false;
    $isPresentRolePersonne = false;
    $isPresentMotDePasse = false;
    $isPresentConfirmerMotDePasse = false;

    /*---valeurs des champs---*/
    $valeurNom="";
    $valeurPrenom="";
    $valeurMail="";
    $valeurRole = StatutUser::TOUT_UTILISATEUR->value;
    $valeurLogin = "";
    $valeurMotDePasse = "";
    $valeurConfirmerMotDePasse = "";

    /*---valeurs des champs de recherche---*/
    $valeurRechercherNom="";
    $valeurRechercherPrenom="";
    $valeurRechercherEmail="";
    $valeurRechercherRole=StatutUser::TOUT_UTILISATEUR->value;
    $attributOrderBy="";
    $typeOrderBy = "ASC";




    /*---chargement des variables deja existantes---*/
    if(isset($_POST["ordre"]) && $_POST["ordre"]){
        $ordre = false;
    } else {
        $ordre = true;
    }

    if(isset($_POST["nomRecherche"])){
        $valeurRechercherNom=$_POST["nomRecherche"];
    }

    if(isset($_POST["prenomRecherche"])){
        $valeurRechercherPrenom=$_POST["prenomRecherche"];
    }

    if(isset($_POST["emailRecherche"])){
        $valeurRechercherEmail= $_POST["emailRecherche"];
    }

    if(isset($_POST["rolePersonneRecherche"])){
        $valeurRechercherRole= $_POST["rolePersonneRecherche"];
    }

    if(isset($_POST["triChamp"])){
        if($ordre){
            $typeOrderBy = "ASC";
            $attributOrderBy=$_POST["triChamp"];
        } else {
            $typeOrderBy = "DESC";
            $attributOrderBy=$_POST["triChamp"];
        }
    } else {
        $attributOrderBy="idUser";
    }
    /* Nom */
    if(isset($_POST["nomPersonne"]) && $_POST["nomPersonne"] != "") {
        $ispresentNomPersonne = true;
        $valeurNom = $_POST["nomPersonne"];
    } else {
        $toutOkPourAjoutMembre = false;
        $ispresentNomPersonne = false;
    }

    /* Prenom */
    if(isset($_POST["prenomPersonne"]) && $_POST["prenomPersonne"] != "") {
        $ispresentPrenomPersonne = true;
        $valeurPrenom = $_POST["prenomPersonne"];
    } else {
        $toutOkPourAjoutMembre = false;
        $ispresentPrenomPersonne = false;
    }

    /* Email */
    if(isset($_POST["emailPersonne"]) && $_POST["emailPersonne"] != "") {
        $ispresentEmailPersonne = true;
        $valeurMail = $_POST["emailPersonne"];
    } else {
        $toutOkPourAjoutMembre = false;
        $ispresentEmailPersonne = false;
    }

    /* Login */
    if(isset($_POST["loginPersonne"]) && $_POST["loginPersonne"] != "") {
        $ispresentLoginPersonne = true;
        $valeurLogin = $_POST["loginPersonne"];
    } else {
        $ispresentLoginPersonne = false;
    }

    /* Role */
    if(isset($_POST["rolePersonne"]) && $_POST["rolePersonne"] != 0) {
        $ispresentRolePersonne = true;
        $valeurRole = $_POST["rolePersonne"];
    } else {
        $toutOkPourAjoutMembre = false;
        $ispresentRolePersonne = false;
    }

    /* mot de passe */
    if(isset($_POST["motDePasse"]) && $_POST["motDePasse"] != "") {
        $isPresentMotDePasse = true;
        $valeurMotDePasse = $_POST["motDePasse"];
    } else {
        $toutOkPourAjoutMembre = false;
        $isPresentMotDePasse = false;
    }

    /* confirmation mot de passe */
    if(isset($_POST["confirmerMotDePasse"]) && $_POST["confirmerMotDePasse"] != ""
                                            && $_POST["confirmerMotDePasse"] == $_POST["motDePasse"]) {
        $isPresentConfirmerMotDePasse = true;
        $valeurConfirmerMotDePasse = $_POST["confirmerMotDePasse"];
    } else {
        $toutOkPourAjoutMembre = false;
        $isPresentConfirmerMotDePasse = false;
    }

    if($toutOkPourAjoutMembre && $ispresentLoginPersonne){
        addAdherent($pdo, $valeurNom, $valeurPrenom, $valeurLogin, $valeurMotDePasse, $valeurRole, $valeurMail);
    } else if($toutOkPourAjoutMembre){
        addAdherent($pdo, $valeurNom, $valeurPrenom, $valeurMail, $valeurMotDePasse, $valeurRole, $valeurMail);
    }

    if (isset($_POST["supprimer"])) {
        deleteAdherent($pdo, $_POST["supprimer"]);
    }

    /*---preparation et appels des requetes à la BD---*/
    $attributsAffichage = array( /*regroupement des variables de recherches pour appel aux fonction de recherches*/
            AttributsUtilisateurs::ID->value =>"",
            AttributsUtilisateurs::NOM->value => $valeurRechercherNom ?? "",
            AttributsUtilisateurs::PRENOM->value => $valeurRechercherPrenom?? "",
            AttributsUtilisateurs::MAIL->value => $valeurRechercherEmail?? "",
            AttributsUtilisateurs::ROLE->value => $valeurRechercherRole?? "",
    );

    /*---si le formulaire d'export à été remplis, lancer le téléchargement---*/
    if(isset($_POST['criteresPersonaliseExport']) || isset($_POST['criteresStandardExport'])){

        try {
            $exporteur = new importExportCSV();
            exportDesUtilisateurs($exporteur, $attributsAffichage, isset($_POST['criteresStandardExport'])?$_POST['criteresStandardExport']:array(), isset($_POST['criteresPersonaliseExport']) ?$_POST['criteresPersonaliseExport']:array());
        } catch (Exception $e) {
            $erreurs[] = $e->getMessage();
        }

    } elseif (isset($_FILES["usersCSV"]["name"])) { /*sinon si le fichier d'import à été remplis */
        /*verifier la validité du fichier et appeler l'import*/
        try {
            move_uploaded_file($_FILES["usersCSV"]["tmp_name"], dirname(__DIR__) . '/input/'.$_FILES["usersCSV"]["name"]);
            importDesUtilisateurs(new importExportCSV(),"../input/".$_FILES["usersCSV"]["name"]);
        } catch (Exception $e) {
            $erreurs[] = $e->getMessage();
        }
    }


    $orderBy = [];
    $orderBy[0] = $attributOrderBy;
    $orderBy[1] = $typeOrderBy;
    $adherents = selectAdherant($pdo, $attributsAffichage, $orderBy);
    $nbAdherent = nbAdherents($pdo, $valeurRechercherNom, $valeurRechercherPrenom, $valeurRechercherEmail, $valeurRechercherRole);
    $roles = listRoles($pdo);



?>
<!DOCTYPE html>
<html lang="fr" class="clair">
    <head>
        <meta charset="utf-8">
        <title>DataAssoc - Espace Admin</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
              integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
              crossorigin="anonymous">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
        
        <link rel="stylesheet" href="../CSS/styles.css">
        <link rel="stylesheet" href="../CSS/colorSelector.css">
        <link rel="stylesheet" href="../CSS/styleGestionAdherents.css">
        <link rel="stylesheet" href="../CSS/colorSelector.css">

        <script src="../JS/colorThemeScript.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
        <script src="../JS/burgerScript.js" defer></script>
        <script src="../JS/utile.js" defer></script>
    </head>
    <body>
        <?php
        printHeader(true,false);
        printBurger(BurgerItem::GESTION);

        ?>

        <main class="py-4">
            <div class="container">
                <div class="row g-4 ">
                    <?php
                        foreach ($erreurs as $erreur) {
                            echo "<div class='col-12 alert alert-danger' role='alert'>".$erreur."</div>";
                        }
                    ?>


                    <div class="col-12">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 p-3 shadow-sm searchBar">
                            
                            <form class="d-flex me-md-3 mb-3 mb-md-0 w-100" role="search" method="Post" action="GestionAdherents.php">
                                <div class="input-group">
                                    <?php echo '<input class="form-control" type="search" name="nomRecherche" placeholder="Rechercher par Nom" aria-label="Search" value="'.htmlspecialchars($valeurRechercherNom).'">'; ?>
                                    <?php echo '<input class="form-control" type="search" name="prenomRecherche" placeholder="Rechercher par Prénom" aria-label="Search" value="'.htmlspecialchars($valeurRechercherPrenom).'">'; ?>
                                    <?php echo '<input class="form-control" type="search" name="emailRecherche" placeholder="Rechercher par Email" aria-label="Search" value="'.htmlspecialchars($valeurRechercherEmail).'">'; ?>
                                    <select class="form-select" id="roleRecherche" name="rolePersonneRecherche">
                                        <option value="<?php echo StatutUser::TOUT_UTILISATEUR->value?>">Sélectionner un rôle</option>
                                        <?php
                                        foreach($roles as $idRole => $nomRole){
                                            echo '<option value='.$idRole;
                                            if($valeurRechercherRole == $idRole){
                                                echo ' selected';
                                            }
                                        echo ">".$nomRole.'</option>';
                                        }
                                        ?>
                                    </select>
                                    <select class="form-select" id="trierParChamp" name="triChamp">
                                        <option value="idUser" <?php if ($attributOrderBy == "idUser"){ echo "selected";}?>>Tri par champ</option>
                                        <option value="nom" <?php if ($attributOrderBy == "nom"){ echo "selected";}?>>Nom</option>
                                        <option value="prenom" <?php if ($attributOrderBy == "prenom"){ echo "selected";}?>>Prénom</option>
                                        <option value="mail" <?php if ($attributOrderBy == "mail"){ echo "selected";}?>>Adresse Mail</option>
                                        <option value="role" <?php if ($attributOrderBy == "role"){ echo "selected";}?>>Rôle</option>
                                    </select>
                                    <button class="btn colorReversed" name="ordre" type="submit" value="<?php echo $ordre ?>">
                                        <i class="fa-solid fa-sort"></i>
                                    </button>
                                    <button class="btn colorReversed" type="submit">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </button>
                                </div>
                            </form>

                            <a href="AjoutPersonne.php" class="btn flex-shrink-0 colorReversed" >
                                <i class="fa-solid fa-user-plus me-2"></i> Ajouter une personne
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row g-4 align-self-center justify-content-center">
                        <div class="col-6 text-center">
                            <div class="btnBackground">
                                <button class="btn colorReversed btnCol" id="exportButton" data-bs-toggle="modal" data-bs-target="#modalExportVue">
                                    <i class="fa-solid fa-download"></i> Export
                                </button>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="btnBackground">
                                <button class="btn colorReversed btnCol" id="importButton" data-bs-toggle="modal" data-bs-target="#modalImportVue">
                                    <i class="fa-solid fa-upload"></i> Import
                                </button>
                            </div>
                        </div>
                    <br>
                </div>
                <div class="row g-4 ">
                    <div class="col-12 ">
                        <div class="card shadow-lg colorOutline">
                            <div class="card-header tabHeader colorReversed">
                                <div class=" fs-5 fw-bold mb-0"><i class="fa-solid fa-users me-2"></i> Liste des Adhérents</div>
                            </div>
                            <div class="card-body p-0 ">
                                
                                <div class="table-responsive ">
                                    <table class="table table-striped table-hover mb-0">
                                        <thead class="">
                                            <tr>
                                                <th>ID</th>
                                                <th>Nom Complet</th>
                                                <th>Email</th>
                                                <th>Rôle</th>
                                                <th>Fichiers</th>
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($adherents as $idRole => $adherent) {
                                            ?>
                                            <tr>
                                                <td><?php echo $idRole;?></td>
                                                <td><?php echo htmlspecialchars($adherent["nom"]);?> <?php echo htmlspecialchars($adherent["prenom"]);?></td>
                                                <td><?php echo htmlspecialchars($adherent["mail"]);?></td>
                                                <td><?php echo StatutUser::valueToString(htmlspecialchars($adherent["role"]));?></td>
                                                <td><?php echo htmlspecialchars($adherent["fichier"]);?></td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <form action="downloadFile.php" method="post">
                                                            <input type="hidden" name="idUser" value="<?php echo $idRole;?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-warning"><i class="fa-solid fa-file"></i></button>
                                                        </form>
                                                    <?php if ($adherent["role"] != 3 && $idRole != $_SESSION["user"]['idUser']) { ?>
                                                        <form action="User.php" method="post">
                                                            <input type="hidden" name="idUser" value="<?php echo $idRole;?>">
                                                            <input type="hidden" name="1" value="<?php echo $adherent["nom"];?>">
                                                            <input type="hidden" name="2" value="<?php echo $adherent["prenom"];?>">
                                                            <input type="hidden" name="3" value="<?php echo $adherent["mail"];?>">
                                                            <input type="hidden" name="rolePersonne" value="<?php echo $adherent["role"];?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pencil"></i></button>
                                                        </form>
                                                        <form action="GestionAdherents.php" method="post" class="supprimerAdherent">
                                                            <input type="hidden" name="supprimer" value="<?php echo $idRole;?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                                        </form>
                                                    <?php }?>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                            </div>
                            <div class="card-footer small text-end">
                                <p class="mb-0">Affichage des <?php
                                    echo $nbAdherent;
                                    ?> adhérents</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <div class="modal fade" id="modalExportVue" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <form id="formExport" method="post" action="GestionAdherents.php">
                    <div class="modal-content">

                        <div class="modal-header ">
                            <div class="modal-title fs-5 fw-bold" id="modalExportLabel">
                                <i class="fa-solid fa-user-plus me-2"></i> Export des Adherants
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <div class="dashboard-card text-center  colorStandard">
                                <div class="colorStandard fs-3 fw-bold">
                                    Attention, seuls les adhérants courrament sélectionnées seront exportée
                                </div>
                            </div>
                            <div class="row text-center">
                                <div class="col-md-6 col-12">
                                    <button type="button" class="btn colorReversed" onclick="cocherToutesLesCases()">Tout Sélectionner</button>
                                </div>
                                <div class="col-md-6 col-12">
                                    <button type="button" class="btn colorReversed" onclick="decocherToutesLesCases()">Tout Désélectionner</button>
                                </div>

                            </div><br>
                            <div class="dashboard-card">
                                <div class="fs-5 fw-bold">Choix des attributs Standard</div><br>
                                <?php foreach(getCriteresStandard() as $nomCritereBD => $nomPourUtilisateur){
                                        if($nomCritereBD != AttributsUtilisateurs::ID->value){/*l'id n'est pas une option, il est obligatoire*/?>
                                    <input type="checkbox" id="criteresStandardExport[<?php echo $nomCritereBD ?>]" name="criteresStandardExport[<?php echo $nomCritereBD ?>]" >
                                    <label for="criteresStandardExport[<?php echo $nomCritereBD ?>]"><?php echo $nomPourUtilisateur?></label><br>
                                <?php }} ?>
                            </div>
                            <br>
                            <div class="dashboard-card">
                                <div class="fs-5 fw-bold">Choix des attributs personalisés</div><br>
                                <?php foreach(getChampPersonalises($pdo) as $idChamp => $tableau){ ?>
                                    <input type="checkbox" id="criteresPersonaliseExport[<?php echo $idChamp ?>]" name="criteresPersonaliseExport[<?php echo $idChamp ?>]" value="<?php echo $idChamp?>">
                                    <label for="criteresPersonaliseExport[<?php echo $idChamp ?>]"><?php echo $tableau['label']?></label><br>
                                <?php } ?>
                            </div>
                            <div class="hidden">
                                <input type="hidden" name="nomRecherche" value="<?php echo $valeurRechercherNom?>">
                                <input type="hidden" name="prenomRecherche" value="<?php echo $valeurRechercherPrenom?>">
                                <input type="hidden" name="emainRecherche" value="<?php echo $valeurRechercherEmail?>">
                                <input type="hidden" name="rolePersonneRecherche" value="<?php echo $valeurRechercherRole?>">
                                <input type="hidden" name="triChamp" value="<?php echo $attributOrderBy?>">

                            </div>
                            <div>
                                <input class="btn colorReversed" type="submit" value="Exporter les adherents">
                            </div>

                        </div>
                        <div class="modal-footer">
                            <!--div vide qui stylise la fenetre-->
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="modalImportVue" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header ">
                        <div class="modal-title fs-5 fw-bold" id="modalImportLabel">
                            <i class="fa-solid fa-user-plus me-2"></i> Import des Adherants
                        </div>
                        <button type="button" class="btn-close " data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>



                    <div class="modal-body">

                        <div class="dashboard-card center colorStandard">
                            <div class="fs-4 fw-bold">
                                Si un login dans les utilisateurs importés existent déjà, alors aucun des imports se fera
                            </div>
                            <div class="fs-5 fw-bold">
                                Attention, il faut que le CSV contienne toutes les informations basiques (Attributs standards)
                                liées aux utilisateurs importées afin de garantir un bon import
                            </div>
                        </div>

                        <form id="formImport" method="post" action="GestionAdherents.php" enctype="multipart/form-data">
                            <div class="dashboard-card">
                                <div class="fs-5 fw-bold">Choix du fichier CSV</div><br>
                                <input class="form-control" type="file" id="csvInput" name="usersCSV" accept="text/csv">
                                <br>
                            </div>
                            <div>
                                <input type="hidden" name="nomRecherche" value="<?php echo $valeurRechercherNom?>">
                                <input type="hidden" name="prenomRecherche" value="<?php echo $valeurRechercherPrenom?>">
                                <input type="hidden" name="emainRecherche" value="<?php echo $valeurRechercherEmail?>">
                                <input type="hidden" name="roleRecherche" value="<?php echo $valeurRechercherRole?>">
                                <input type="hidden" name="triChamp" value="<?php echo $attributOrderBy?>">

                                <input class="btn colorReversed" type="submit" value="Importer les adherents">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <!--div vide qui stylise la fenetre-->
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>