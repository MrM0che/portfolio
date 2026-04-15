<?php
function login($pdo, $login, $password) {

    try {

        $stmt = $pdo->prepare("SELECT u.idUser, u.nom, u.prenom, r.nomRole, u.mail, u.mdp FROM utilisateur u JOIN roles r ON r.idRole = u.role WHERE u.login = :login");

        $stmt->bindParam(':login', $login);
        $stmt->execute();

        if ($stmt->rowCount() == 1 ) {
            $row = $stmt->fetch();
            if (password_verify($password, $row['mdp'])) {
                $_SESSION['connecter'] = true;
                $_SESSION["user"]['idUser'] = $row['idUser'];
                $_SESSION["user"]['nom'] = $row['nom'];
                $_SESSION["user"]['prenom'] = $row['prenom'];
                $_SESSION["user"]['role'] = $row['nomRole'];
                $_SESSION["user"]['mail'] = $row['mail'];
                return true;
            }
        }
        return false;
    }catch (PDOException $e){
        echo $e->getMessage();
    }
}

    function doesAssocExist($pdo){
        try{
            $stmt = $pdo->prepare("SELECT idAsso FROM association");
            $stmt->execute();
            /*Si il n'y a pas d'assos dans la bd alors la fonction renvoie false*/
            if($stmt->rowCount() != 1){
                return false;
            }
            return true;
        } catch(PDOException $e){
            echo $e->getMessage();
            return false;
        }
    }

    function getAsso($pdo){
        try{
            $stmt = $pdo->prepare("SELECT nom, numTel, adresse, ville, codePostal, mail FROM association");
            $stmt->execute();
            $row = $stmt->fetch();
            $_SESSION["asso"]["nom"] = $row['nom'];
            $_SESSION["asso"]["numTel"] = $row['numTel'];
            $_SESSION["asso"]["adresseComplete"] = $row['adresse'].", ".$row['codePostal']." ".$row['ville'];
            $_SESSION["asso"]["adresse"] = $row['adresse'];
            $_SESSION["asso"]["codePostal"] = $row['codePostal'];
            $_SESSION["asso"]["ville"] = $row['ville'];
            $_SESSION["asso"]["mail"] = $row['mail'];
        } catch(PDOException $e){
            echo $e->getMessage();
        }
    }
?>