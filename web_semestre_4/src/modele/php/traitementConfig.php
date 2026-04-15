<?php

require("configBd.php");

function rediriger($type, $message) {
    $params = ($type === 'success') ? '?success=1' : '?erreur=' . urlencode($message);
    header("Location: ../../pages/persoFormulaire.php" . $params);
    exit();
}

$pdo = null;

if (empty($_POST['json_config'])) {
    rediriger('error', "Erreur : Aucune configuration reçue.");
}

$listeChamps = json_decode($_POST['json_config'], true);
$nom_formulaire = !empty($_POST['nom_formulaire']) ? htmlspecialchars($_POST['nom_formulaire']) : 'Formulaire sans nom';

if (json_last_error() !== JSON_ERROR_NONE) {
    rediriger('error', "Erreur lors de la lecture des données JSON.");
}

try {
    $pdo = connexion();
    $id_asso = $_SESSION['id_association'] ?? $_POST['id_association'] ?? 1;

    $pdo->beginTransaction();

    $sqlForm = "SELECT id_formulaire FROM formulaire WHERE id_association = :id_asso LIMIT 1";
    $stmtForm = $pdo->prepare($sqlForm);
    $stmtForm->execute(['id_asso' => $id_asso]);
    $formulaire = $stmtForm->fetch(PDO::FETCH_ASSOC);

    if ($formulaire) {
        $id_formulaire = $formulaire['id_formulaire'];
        $pdo->prepare("UPDATE formulaire SET nom = ? WHERE id_formulaire = ?")->execute([$nom_formulaire, $id_formulaire]);
    } else {
        $pdo->prepare("INSERT INTO formulaire (id_association, nom) VALUES (?, ?)")->execute([$id_asso, $nom_formulaire]);
        $id_formulaire = $pdo->lastInsertId();
    }

    $groupes = [];
    foreach ($listeChamps as $champ) {
        $code = $champ['code_rubrique'] ?? 'autrerubrique';
        $groupes[$code][] = $champ;
    }

    $ordreRubrique = 1;

    foreach ($groupes as $code => $champsDuGroupe) {

        $description = $champsDuGroupe[0]['description'] ?? null;
        $id_rubrique = $champsDuGroupe[0]['code_rubrique'];
        $rubrique_existe = false;

        if ($id_rubrique < 1000) {
            $sqlPresent = "SELECT count(*) FROM rubrique WHERE id_rubrique = ?";
            $stmtCheck = $pdo->prepare($sqlPresent);
            $stmtCheck->execute([$id_rubrique]);
            if ($stmtCheck->fetchColumn() > 0) {
                $rubrique_existe = true;
            }
        }

        if ($rubrique_existe) {
            $pdo->prepare("UPDATE rubrique SET position = ?, description = ? WHERE id_rubrique = ?")->execute([$ordreRubrique, $description, $champsDuGroupe[0]['code_rubrique']]);
            $nouveau_id_rubrique = $id_rubrique;
        } else {
            $sqlRub = "INSERT INTO rubrique (nom_rubrique, description, position, id_formulaire) 
                       VALUES (:nom_rubrique, :description, :position, :id_form)";
            $stmtRub = $pdo->prepare($sqlRub);
            $stmtRub->execute([
                'nom_rubrique' => $champsDuGroupe[0]['titre_rubrique'],
                'description'  => $description,
                'position'     => $ordreRubrique,
                'id_form'      => $id_formulaire
            ]);
            $nouveau_id_rubrique = $pdo->lastInsertId();
        }

        foreach ($champsDuGroupe as $champ) {
            $id_champ = $champ['code_champ'];

            if (empty($nouveau_id_rubrique) || $nouveau_id_rubrique == 0) {
                $nouveau_id_rubrique = $id_rubrique;
            }

            $champ_existe = false;
            if ($id_champ < 1000 && is_numeric($id_champ)) {
                $sqlPresentChamp = "SELECT count(*) FROM champ WHERE id_champ = ?";
                $stmtCheckC = $pdo->prepare($sqlPresentChamp);
                $stmtCheckC->execute([$id_champ]);
                if ($stmtCheckC->fetchColumn() > 0) {
                    $champ_existe = true;
                }
            }

            if ($champ_existe) {
                $sqlUpdChamp = "UPDATE champ SET libelle = ?, obligatoire = ?, position = ?, id_rubrique = ? WHERE id_champ = ?";
                $pdo->prepare($sqlUpdChamp)->execute([
                    htmlspecialchars($champ['label']),
                    $champ['obligatoire'] ? 1 : 0,
                    $champ['position'],
                    $nouveau_id_rubrique,
                    $id_champ
                ]);
            } else {
                $sqlInsChamp = "INSERT INTO champ (libelle, type, obligatoire, position, id_rubrique, options) VALUES (?, ?, ?, ?, ?, ?)";
                $pdo->prepare($sqlInsChamp)->execute([
                    htmlspecialchars($champ['label']),
                    $champ['type'],
                    $champ['obligatoire'] ? 1 : 0,
                    $champ['position'],
                    $nouveau_id_rubrique,
                    $champ['options']
                ]);
            }
        }
        $ordreRubrique++;
    }

    $pdo->commit();

    rediriger('success', '');

} catch (Exception $e) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    rediriger('error', "Erreur SQL : " . $e->getMessage());
}
?>