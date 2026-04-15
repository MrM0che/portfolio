<?php
    session_start();

    require("configBd.php");

    $pdo = connexion();

    try {

        $pdo->beginTransaction();

        $stmt = $pdo->query("SELECT id_membre, mdp FROM membre_asso");
        $membres = $stmt->fetchAll();

        $compteur = 0;

        foreach ($membres as $m) {
            $mdpActuel = $m['mdp'];

            if (!empty($mdpActuel) && strpos($mdpActuel, '$2y$') !== 0) {

                $nouveauHash = password_hash($mdpActuel, PASSWORD_DEFAULT);

                $update = $pdo->prepare("UPDATE membre_asso SET mdp = ? WHERE id_membre = ?");
                $update->execute([$nouveauHash, $m['id_membre']]);
                $compteur++;
            }
        }

        echo 'Tous les mots de passes de la base de données ont bien été hachés.';

        $pdo->commit();
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['erreurs'] = "Erreur lors de la mise à jour des mots de passe.";
        header('Location: ../pages/pageErreurs.php');
        exit();
    }
?>