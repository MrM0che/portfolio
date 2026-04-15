<?php
    function insertAsso($pdo, $nom, $numTel, $adresse, $ville, $codePostal, $mail){
        $stmt = $pdo->prepare("INSERT INTO association(idAsso, nom, numTel, adresse, ville, codePostal, mail) 
                               VALUES(1, :leNom, :numeroTel, :adresse, :ville, :codePostal, :mail);");
        /*Utilisation de binParam pour éviter l'injection de code*/
        $stmt->bindParam(":leNom", $nom);
        $stmt->bindParam(":numeroTel", $numTel);
        $stmt->bindParam(":adresse", $adresse);
        $stmt->bindParam(":ville", $ville);
        $stmt->bindParam(":codePostal", $codePostal);
        $stmt->bindParam(":mail", $mail);
        $stmt->execute();
    }


    function insertAdmin($pdo, $nom, $prenom, $mail, $login, $motDePasse){
        $cryptedPassword = password_hash($motDePasse, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, login, mdp, role, mail) VALUES (:nom, :prenom, :login, :mdp, 3, :mail);");
        $stmt->bindParam("nom", $nom);
        $stmt->bindParam("prenom", $prenom);
        $stmt->bindParam("login", $login);
        $stmt->bindParam("mdp", $cryptedPassword);
        $stmt->bindParam("mail", $mail);
        $stmt->execute();
    }

    function thereIsTwoAdmin($pdo) {
        $stmt = $pdo->prepare("SELECT COUNT(idUser) AS nbAdmin FROM utilisateur WHERE role = 3");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['nbAdmin'] >= 2;
    }

    function insertFormulaire($pdo) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("CALL creerFormulaire();");
            $stmt->execute();
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
?>