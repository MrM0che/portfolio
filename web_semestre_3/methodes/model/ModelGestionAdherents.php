<?php

    use importExport\importExport;

    require dirname(__DIR__) . "/utiles/AttributsUtilisateurs.php";
    require dirname(__DIR__) . "/methodes_BD/RequeteSQL.php";


    function nbAdherents($pdo, $nom, $prenom, $mail, $role) {
        $nom = "%".$nom."%";
        $prenom = "%".$prenom."%";
        $mail = "%".$mail."%";
        if($role == 0){
            $role = "%";
        }

        $stmt = $pdo->prepare("SELECT COUNT(idUser) AS nbUser FROM utilisateur".
            " WHERE nom LIKE :nom AND prenom LIKE :prenom AND mail LIKE :mail AND role LIKE :role");

        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':mail', $mail);
        $stmt->bindValue(':role', $role);
        $stmt->execute();

        $nbAdherents = $stmt->fetch();
        return $nbAdherents["nbUser"];
    }

    /*
     *
     */
    function addAdherent($pdo, $nom, $prenom, $login, $mdp, $role, $mail) {
        try {
            $cryptedPassword = password_hash($mdp, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, login, mdp, role, mail) VALUES (:nom, :prenom, :login, :mdp, :role, :mail);");
            $stmt->bindParam("nom", $nom);
            $stmt->bindParam("prenom", $prenom);
            $stmt->bindParam("login", $login);
            $stmt->bindParam("mdp", $cryptedPassword);
            $stmt->bindParam("role", $role);
            $stmt->bindParam("mail", $mail);
            $stmt->execute();
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }


    function deleteAdherent($pdo, $idAdherent) {
        try {
            $stmt = $pdo->prepare("DELETE FROM infoComplementaire WHERE utilisateur = :utilisateur;");
            $stmt->bindParam("utilisateur", $idAdherent);
            $stmt->execute();

            $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE idUser = :idUser;");
            $stmt->bindParam("idUser", $idAdherent);
            $stmt->execute();
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    function updateAdherent($pdo, $idAdherent, $nom, $prenom, $mail, $role) {
        $stmt = $pdo->prepare("UPDATE utilisateur SET nom = :nom, prenom = :prenom, mail = :mail, role = :role WHERE idUser = :idUser;");
        $stmt->bindParam("nom", $nom);
        $stmt->bindParam("prenom", $prenom);
        $stmt->bindParam("mail", $mail);
        $stmt->bindParam("role", $role);
        $stmt->bindParam("idUser", $idAdherent);
        $stmt->execute();
    }

    function updateDonneesPlus($pdo, $idAdherent, $idChamp, $newValue) {
        $stmt = $pdo->prepare("SELECT info FROM infoComplementaire WHERE utilisateur = :utilisateur AND champ = :champ;");
        $stmt->bindParam("utilisateur", $idAdherent);
        $stmt->bindParam("champ", $idChamp);
        $stmt->execute();
        if ($stmt->rowCount() == 0) {
            $stmt = $pdo->prepare("INSERT INTO infoComplementaire (info, utilisateur, champ) VALUES (:info, :utilisateur, :champ);");
        } else {
            $stmt = $pdo->prepare("UPDATE infoComplementaire SET info = :info WHERE utilisateur = :utilisateur AND champ = :champ;");
        }
        $stmt->bindParam("info", $newValue);
        $stmt->bindParam("utilisateur", $idAdherent);
        $stmt->bindParam("champ", $idChamp);
        $stmt->execute();
    }

    function updateFichier($pdo, $idAdherent, $idFichier, $newValue) {
        $stmt = $pdo->prepare("SELECT validation FROM fichier WHERE utilisateur = :utilisateur AND champ = :champ;");
        $stmt->bindParam("utilisateur", $idAdherent);
        $stmt->bindParam("champ", $idFichier);
        $stmt->execute();
        if ($stmt->rowCount() == 0) {
            $stmt = $pdo->prepare("INSERT INTO fichier (fichier, utilisateur, champ, validation) VALUES (:fichier, :utilisateur, :champ, 0);");
        } else {
            $stmt = $pdo->prepare("UPDATE fichier SET fichier = :fichier, validation = 0 WHERE utilisateur = :utilisateur AND champ = :champ;");
        }
        $stmt->bindParam("fichier", $newValue);
        $stmt->bindParam("utilisateur", $idAdherent);
        $stmt->bindParam("champ", $idFichier);
        $stmt->execute();
    }

    function listRoles($pdo) {
        $stmt = $pdo -> prepare("SELECT idRole, nomRole FROM roles;");
        $stmt -> execute();
        $roles = Array();
        while ($row = $stmt -> fetch()) {
            $roles[$row["idRole"]] = $row["nomRole"];
        }
        return $roles;
    }

    function getOption(int $id, $pdo) {
        $stmt = $pdo -> prepare("SELECT label, valeur FROM options WHERE champ = :id;");
        $stmt->bindParam("id", $id);
        $stmt -> execute();
        $options = Array();

        while ($row = $stmt -> fetch()) {
            $options[$row["valeur"]] = $row["label"];
        }

        return $options;
    }

    function haveFichierInvalide($pdo, $idAdherent) {
        $stmt = $pdo -> prepare("SELECT SUM(validation) AS nbValider, COUNT(champ) AS nbFichier, COUNT(id) AS nbFile FROM fichier JOIN formulaire_champs ON type_champ = 'file' WHERE utilisateur = :utilisateur;");
        $stmt->bindParam("utilisateur", $idAdherent);
        $stmt->execute();
        $row = $stmt->fetch();
        if ($row["nbFile"] == 0 || $row["nbValider"] == $row["nbFichier"]) {
            return "valide";
        } else if ($row["nbFichier"] == 0) {
            return "vide";
        } else {
            return "à valider";
        }
    }

    function infoFichier($pdo, $idAdherent) {
        $stmt = $pdo -> prepare("SELECT champ, fichier, validation, label FROM fichier JOIN formulaire_champs ON champ = id WHERE utilisateur = :utilisateur;");
        $stmt->bindParam("utilisateur", $idAdherent);
        $stmt->execute();
        $infoFichier = array();
        while ($row = $stmt->fetch()) {
            $infoFichier[$row["champ"]] = array();
            $infoFichier[$row["champ"]]["label"] = $row["label"];
            $infoFichier[$row["champ"]]["fichier"] = $row["fichier"];
            if ($row["validation"] == 0) {
                $infoFichier[$row["champ"]]["validation"] = "à valider";
            } else {
                $infoFichier[$row["champ"]]["validation"] = "valide";
            }
        }
        return $infoFichier;
    }

    function validerFichier($pdo, $idAdherent, $idChamp) {
        $stmt = $pdo->prepare("UPDATE fichier SET validation = 1 WHERE utilisateur = :utilisateur AND champ = :champ;");
        $stmt->bindParam("utilisateur", $idAdherent);
        $stmt->bindParam("champ", $idChamp);
        $stmt->execute();
    }

    function refuserFichier($pdo, $idAdherent, $idChamp) {
        $stmt = $pdo->prepare("DELETE FROM fichier WHERE utilisateur = :utilisateur AND champ = :champ;");
        $stmt->bindParam("utilisateur", $idAdherent);
        $stmt->bindParam("champ", $idChamp);
        $stmt->execute();
    }

/**
 * Fonction permettant de récupéré une liste d'adhérant en fonction des critères voulus
 * @param $pdo : connection à la BD
 * @param $attributs : est un tableau cle-valeur associant un type d'attribut avec la valeur filtrée tel que
 *                      $tab[AttributsUtilisateur filtre] = "string à filtre"
 * @param $orderBy : tableau contenant l'atribut et l'ordre du order by
 *                  $orderBy[0] = "prenom" $orderBy[1] = "DESC"
 * @return array
 */
function selectAdherant(PDO $pdo, $attributs, $orderBy) {
    try {
        $requete = RequeteSQL::buildRequeteAttributsStandard($attributs,$orderBy);

        $stmt = $pdo->prepare($requete);
        $stmt->execute();
        $adherents = array();
        while ($retourQuerry = $stmt->fetch()) {
            foreach ($attributs as $attribut => $filtre) {
                $adherents[$retourQuerry[AttributsUtilisateurs::ID->value]][$attribut] = $retourQuerry[$attribut];
            }
            $adherents[$retourQuerry[AttributsUtilisateurs::ID->value]]["fichier"] = haveFichierInvalide($pdo, $retourQuerry[AttributsUtilisateurs::ID->value]);
        }
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
    return $adherents;
}


/**
 * @param $pdo
 * @return array un tableau tel que $tab["idChamp"] = array(
 *                                  "label"=>label du critere
 *                                  "type"=> type du critere
 *                                  )
 */
function getChampPersonalises($pdo){
    try{
        $query = $pdo->prepare("SELECT  id, label,type_champ FROM formulaire_champs WHERE id NOT IN (SELECT champ FROM champStandard) ORDER BY label"); /*filtrage des champs obligatoires*/
        $query -> execute();
    } catch(PDOException $e){
        echo $e->getMessage();
    }
    $return = [];


    while(($row = $query->fetch())){
        $return[$row["id"]]["label"] = $row["label"];
        $return[$row["id"]]["type"] = $row["type_champ"];
    }
    return $return;

}


/**
 * Renvoie un tableau contenant le nom de toutes les attributs standard d'un adhérant de l'association
 * (nom, email, etc..)
 * <br>renvoie un tableau tel que : $tab['nom du critere dans BD'] = "nom à afficher à l'utilisateur"
 * @param $pdo
 * @return array : ['nomBD']="Nom du champ"
 */
function getCriteresStandard(){
    $return = [];
    foreach(AttributsUtilisateurs::cases() as $attribut){
        $return[$attribut->value] = getAttributFullName($attribut);
    }
    return $return;
}


function exportDesUtilisateurs(importExport $exporteur, array|null $attributsVue, array|null $attributsStandardExport, array|null $attributsPersonalises){
    try {
        $name = $exporteur->exportUser($attributsVue, $attributsStandardExport, $attributsPersonalises);
        $exporteur::send_file($name);
    } catch (Exception $e) {
        throw $e;
    }

}

function importDesUtilisateurs(importExport $importeur, $pathVersCsv){
    if(!file_exists($pathVersCsv)){
        throw new Exception("Le fichier $pathVersCsv n'existe pas");
    }
    try {
        $importeur->importUser($pathVersCsv);


    } catch (PDOException $e) {
        throw new Exception("Impossible d'importer les utilisateurs avec le fichier $pathVersCsv <br>".$e->getMessage());
    } finally {
        /*suppression du fichier importé*/
        ignore_user_abort(true);
        if (file_exists($pathVersCsv)) {
            unlink($pathVersCsv);
        }
    }
}




?>
