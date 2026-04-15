<?php

    function isFormExisting($pdo, $identifiantUser) {
        $sql = "SELECT id_formulaire_remplis FROM formulaire_remplis WHERE id_membre = :idUser";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':idUser' => $identifiantUser]);

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch()[0];
        } else {
            return -1;
        }
    }

    function insertionValeur($pdo, $identifiantUser, $listeChamps) {

        $id_formulaire_remplis = isFormExisting($pdo, $identifiantUser);
        $modeUpdate = ($id_formulaire_remplis > 0);

        if (!$modeUpdate) {
            $sqlCreationForm = "INSERT INTO formulaire_remplis (id_membre, est_complet, date_creation) VALUES (:id_membre, '0', NOW())";
            $stmt = $pdo->prepare($sqlCreationForm);
            $stmt->execute([':id_membre' => $identifiantUser]);
            $id_formulaire_remplis = $pdo->lastInsertId();
        } else {
            $pdo->prepare("UPDATE formulaire_remplis SET date_maj = NOW() WHERE id_formulaire_remplis = ?")->execute([$id_formulaire_remplis]);
        }

        $sqlTexte = "INSERT INTO valeur_champ (id_formulaire_remplis, id_champ, valeur) 
                     VALUES (:id_form, :id_champ, :value) 
                     ON DUPLICATE KEY UPDATE valeur = :value_update";
        $stmtTexte = $pdo->prepare($sqlTexte);

        $sqlDelFile = "DELETE FROM fichier_importer WHERE id_formulaire_remplis = ? AND id_champ = ?";
        $stmtDelFile = $pdo->prepare($sqlDelFile);

        $sqlInsFile = "INSERT INTO fichier_importer (id_formulaire_remplis, id_champ, chemin_fichier, nom_fichier, statut_validation) 
                       VALUES (?, ?, ?, ?, 'EN ATTENTE')";
        $stmtInsFile = $pdo->prepare($sqlInsFile);

        foreach ($listeChamps as $idChamp => $valeur) {

            if (is_null($valeur)) continue;

            // cas 1 : fichier
            if (is_array($valeur) && isset($valeur['type_donnee']) && $valeur['type_donnee'] === 'fichier') {
                $stmtDelFile->execute([$id_formulaire_remplis, $idChamp]);
                $stmtInsFile->execute([
                    $id_formulaire_remplis,
                    $idChamp,
                    $valeur['chemin'],
                    $valeur['nom_origine']
                ]);
            }

            // cas 2 : texte standard
            else if (!is_array($valeur)) {
                $stmtTexte->execute([
                    ':id_form'      => $id_formulaire_remplis,
                    ':id_champ'     => $idChamp,
                    ':value'        => $valeur,
                    ':value_update' => $valeur
                ]);
            }
        }
    }

    function uploadFichierPhysique($fileInfo, $idUser, $idChamp)
    {
        if ($fileInfo['error'] !== UPLOAD_ERR_OK) return null;

        $ext = pathinfo($fileInfo['name'], PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['pdf', 'jpg', 'jpeg', 'png'])) return null;

        $dir = "../uploads/documents/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $nomFichierServeur = $idUser . '_' . $idChamp . '_' . time() . '.' . $ext;
        $cheminFinal = $dir . $nomFichierServeur;

        if (move_uploaded_file($fileInfo['tmp_name'], $cheminFinal)) {
            return [
                'type_donnee' => 'fichier',
                'chemin' => $cheminFinal,
                'nom_origine' => $fileInfo['name']
            ];
        }
        return null;
    }