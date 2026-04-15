<?php
function listEquipe($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT idUser, nom, prenom, mail, nomRole FROM utilisateur JOIN roles ON idRole = role".
            " WHERE role=2 OR role=3 ");

        $stmt->execute();
        $equipe = array();
        while ($membre = $stmt->fetch()) {
            $equipe[$membre["idUser"]]["nom"] = $membre["nom"];
            $equipe[$membre["idUser"]]["prenom"] = $membre["prenom"];
            $equipe[$membre["idUser"]]["mail"] = $membre["mail"];
            $equipe[$membre["idUser"]]["role"] = $membre["nomRole"];
        }
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
    return $equipe;
}