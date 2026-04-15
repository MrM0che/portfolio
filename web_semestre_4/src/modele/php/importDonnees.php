<?php

/**
 * Gère l'upload d'un fichier CSV de membres et renvoie son chemin temporaire.
 *
 * @param PDO $pdo Connexion PDO (non utilisée ici mais homogène avec les autres signatures)
 * @return string|false Chemin du fichier uploadé ou false en cas d'erreur
 */
function uploadCSVmembres($pdo) {

    try {
        // Vérifier si un fichier a été uploadé
        if (!isset($_FILES['csvMembreAsso']) || $_FILES['csvMembreAsso']['error'] === UPLOAD_ERR_NO_FILE) {
            return "Aucun fichier n'a été sélectionné";
        }
        if ($_FILES['csvMembreAsso']['error'] !== UPLOAD_ERR_OK) {
            return "Erreur lors de l'upload du fichier";
        }

        $dossierUpload = '../donnees/';
        // Création du dossier s'il n'existe pas
        if (!is_dir($dossierUpload)) {
            mkdir($dossierUpload, 0755, true);
        }

        if (!preg_match('/\.(csv)$/i', $_FILES['csvMembreAsso']['name'])) {
            return "Le fichier doit être au format CSV";
        }

        // Vérifier la taille du fichier (max 1Mo)
        if ($_FILES['csvMembreAsso']['size'] > 1048576) {
            return 'La taille du fichier est trop grande.';
        }

        // Génération d'un nom unique
        $extensionFichier = pathinfo($_FILES['csvMembreAsso']['name'], PATHINFO_EXTENSION);
        $nomFichierUpload = uniqid('membres_', false) . 'php' . $extensionFichier;
        $cheminFichierUpload = $dossierUpload . $nomFichierUpload;// Déplacement de l'image
        if (move_uploaded_file($_FILES['csvMembreAsso']['tmp_name'], $cheminFichierUpload)) {
            if (ecrireCSVmembreDansBD($pdo, $cheminFichierUpload)) {
                unlink($cheminFichierUpload);
                return true;
            } else {
                unlink($cheminFichierUpload);
                return "Le contenus du fichier ne peut pas être insérer dans la base de données";
            }
        }
    } catch (Exception $e) {
        unlink($cheminFichierUpload);
        return $e->getMessage();
    }
    unlink($cheminFichierUpload);
    return "Erreur";
}
/**
 * Gère l'upload d'un fichier CSV décrivant un formulaire et renvoie son chemin.
 *
 * @param PDO $pdo
 * @return string|false Chemin du fichier uploadé ou false en cas d'erreur
 */
function uploadCSVformulaire($pdo) {
    try {
        // Vérifier si un fichier a été uploadé
        if (!isset($_FILES['csvFormulaire']) || $_FILES['csvFormulaire']['error'] === UPLOAD_ERR_NO_FILE) {
            return "Aucun fichier n'a été sélectionné";
        }
        if ($_FILES['csvFormulaire']['error'] !== UPLOAD_ERR_OK) {
            return "Erreur lors de l'upload du fichier";
        }

        $dossierUpload = '../donnees/';
        // Création du dossier s'il n'existe pas
        if (!is_dir($dossierUpload)) {
            mkdir($dossierUpload, 0755, true);
        }

        if (!preg_match('/\.(csv)$/i', $_FILES['csvFormulaire']['name'])) {
            return "Le fichier doit être au format CSV";
        }

        // Vérifier la taille du fichier (max 1Mo)
        if ($_FILES['csvFormulaire']['size'] > 1048576) {
            return 'La taille du fichier est trop grande.';
        }

        // Génération d'un nom unique
        $extensionFichier = pathinfo($_FILES['csvFormulaire']['name'], PATHINFO_EXTENSION);
        $nomFichierUpload = uniqid('formulaire_', false) . 'php' . $extensionFichier;
        $cheminFichierUpload = $dossierUpload . $nomFichierUpload;
        if (move_uploaded_file($_FILES['csvFormulaire']['tmp_name'], $cheminFichierUpload)) {
            $reussi = ecrireCSVformulaireDansBD($pdo, $cheminFichierUpload);
            if ($reussi === true) {
                unlink($cheminFichierUpload);
                return true;
            } else {
                unlink($cheminFichierUpload);
                return $reussi;
            }
        }
    } catch (Exception $e) {
        unlink($cheminFichierUpload);
        return $e->getMessage();
    }
    unlink($cheminFichierUpload);
    return "Erreur";
}

/**
 * Lit un CSV de formulaire et insère/écrase sa structure dans la base de données.
 *
 * @param PDO    $pdo                   Connexion PDO
 * @param string $cheminFichierUpload   Chemin du fichier CSV uploadé
 * @return bool true si l'opération réussit, false sinon
 */
function ecrireCSVformulaireDansBD($pdo, $cheminFichierUpload) {
    try {
        if (($pointeurFichier = fopen($cheminFichierUpload, "r")) === FALSE) {
            return "Impossible d'ouvrir le fichier CSV.";
        }

        // ignorer la première ligne qui contiens les noms des colonnes
        fgetcsv($pointeurFichier, 0, ";", '"', '\\');

        $pdo->beginTransaction();

        $requetteSuppressionFormulaire = "DELETE FROM formulaire";
        $stmt = $pdo->prepare($requetteSuppressionFormulaire);
        $stmt->execute();

        $sqlFormulaire = "INSERT INTO formulaire (id_association, id_formulaire, nom) VALUES (?, ?, ?)";
        $requeteFormulaire = $pdo->prepare($sqlFormulaire);

        $sqlRubrique = "INSERT INTO rubrique (id_formulaire, id_rubrique, nom_rubrique, description, position) VALUES (?, ?, ?, ?, ?)";
        $requeteRubrique = $pdo->prepare($sqlRubrique);

        $sqlChamp = "INSERT INTO champ (id_rubrique, id_champ, libelle, type, obligatoire, position, options, texte_aide, nb_max_fichier) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $requeteChamp = $pdo->prepare($sqlChamp);

        $formulairesDejaTraites = [];
        $rubriquesDejaTraitees = [];

        while (($ligne = fgetcsv($pointeurFichier, 0, ";", '"', '\\')) !== FALSE) {

            $idFormulaire = $ligne[1];
            $idRubrique = $ligne[4];

            if (!in_array($idFormulaire, $formulairesDejaTraites)) {
                $requeteFormulaire->execute([
                    $ligne[0], // id_association
                    $ligne[1], // id_formulaire
                    $ligne[2]  // nom
                ]);
                $formulairesDejaTraites[] = $idFormulaire;
            }

            if (!in_array($idRubrique, $rubriquesDejaTraitees)) {
                $requeteRubrique->execute([
                    $ligne[1], // id_formulaire (Clé étrangère)
                    $ligne[4], // id_rubrique
                    $ligne[5], // nom_rubrique
                    $ligne[6], // description
                    $ligne[7]  // position
                ]);
                $rubriquesDejaTraitees[] = $idRubrique;
            }

            $requeteChamp->execute([
                $ligne[4],  // id_rubrique (Clé étrangère)
                $ligne[9],  // id_champ
                $ligne[10], // libelle
                $ligne[11], // type
                $ligne[12], // obligatoire
                $ligne[13], // position
                $ligne[14], // options
                $ligne[15], // texte_aide
                $ligne[16]  // nb_max_fichier
            ]);
        }

        $pdo->commit();

        fclose($pointeurFichier);
        return true;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if (isset($pointeurFichier)) fclose($pointeurFichier);
        $messageErreur = "Erreur lors de l'importation : ";
        if ($e->getCode() == "HY000") {
            $messageErreur .= "le contenus du fichier csv est incorrect";
        }
        return $messageErreur;
    }
}

/**
 * Lit un CSV de membres et insère les enregistrements en base de données.
 *
 * @param PDO    $pdo                 Connexion PDO
 * @param string $cheminFichierUpload Chemin du CSV des membres
 * @return bool true en cas de succès, false sinon
 */
function ecrireCSVmembreDansBD($pdo, $cheminFichierUpload) {
    if (($handle = fopen($cheminFichierUpload, "r")) !== FALSE) {
        $entetes = fgetcsv($handle, 1000, ";", '"', '\\');
        while (($data = fgetcsv($handle, 1000, ";", '"', '\\')) !== FALSE) {
            $membreData = array_combine($entetes, $data);
            $idRole = $membreData['id_role'];
            if ($idRole == null) {
                return false;
            }
            $requette = $pdo->prepare("SELECT id_membre FROM membre_asso WHERE identifiant = ?");
            $id = $membreData['identifiant'];
            $requette->execute([$id]);
            $resultat = $requette->fetch();
            if ($resultat == null) {
                $sql = "INSERT INTO membre_asso (nom, prenom, identifiant, mail, mdp, id_role, id_association) 
                        VALUES (:nom, :prenom, :identifiant, :mail, :mdp, :id_role, :id_association)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nom' => $membreData['nom'],
                    ':prenom' => $membreData['prenom'],
                    ':identifiant' => $membreData['identifiant'],
                    ':mail' => $membreData['mail'],
                    ':mdp' => password_hash($membreData['mdp'], PASSWORD_BCRYPT),
                    ':id_role' => $membreData['id_role'],
                    ':id_association' => $membreData['id_association']
                ]);
            }
        }
        fclose($handle);
        return true;
    }
    return false;
}