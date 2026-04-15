<?php
    session_start();

    require("./configBd.php");

    $pdo = connexion();

    $supprimerAsso = "DELETE FROM association";
    $insererAsso = "INSERT INTO association VALUES (1, 'Nom Association', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum mollis ex id enim fringilla semper nec non orci. Proin diam ligula, aliquet in dolor eget, tempus accumsan lectus. Nullam tempus lorem nisl, id accumsan mauris bibendum eget. Nulla tristique dapibus rhoncus. In ut lorem sed est aliquam varius in vitae orci. Ut quis finibus ante. Cras velit ex, mollis nec eros vitae, commodo ultrices mi. Donec egestas nisi eu leo tempus, vitae venenatis neque cursus. Curabitur semper auctor ipsum lobortis congue. Morbi venenatis, quam nec aliquam sollicitudin, nulla sem tempus purus, nec hendrerit velit leo et quam. Vestibulum purus lorem, aliquam nec nibh non, mattis auctor ante. Donec laoreet nulla sed dolor lacinia cursus.', 'RGPD...', '0000000000', 'email@asso.fr', 'Ville', '00000', '#0055FF', '#0044CC', '#e6ecfb', '#0F172A', '#475569', '#FFFFFF', 'logo.png', FALSE)";
    $insererAdmin = "INSERT INTO membre_asso (id_membre, nom, prenom, identifiant, mdp, num_tel, mail, id_role, id_association) VALUES (1, 'Administrateur', 'Administrateur', 'admin', ?, '0000000000', 'administrateur@email.fr', 1, 1)";

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare($supprimerAsso);
        $stmt->execute();

        $stmt = $pdo->prepare($insererAsso);
        $stmt->execute();

        $stmt = $pdo->prepare($insererAdmin);
        $stmt->execute([password_hash("admin",  PASSWORD_DEFAULT)]);
        $pdo->commit();
        header('Location: ./logout.php');
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['erreurs'] =  "Une erreur s'est produite. Veuillez re-essayer.";
        header('Location: ../../pages/pageErreurs.php');
    }


?>

