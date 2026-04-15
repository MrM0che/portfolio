<?php

    /**
     * Ajoute un nouveau membre dans la base de données
     */
    function ajouterMembre($pdo, $nom, $prenom, $mail, $role) {
        try {

            $idMembre = $pdo->lastInsertId();
            $stmt = $pdo->prepare("INSERT INTO membre_asso (id_membre, nom, prenom, mail, id_role, id_association) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$idMembre, $nom, $prenom, $mail, $role, 1]);

        } catch (PDOException $e) {
            throw new PDOException("Erreur lors de la création du membre : " . $e->getMessage());
        }
    }

    /**
     * Supprime un membre et ses données associées de la base de données
     */
    function supprimerMembre($pdo, $idMembre) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT id_formulaire_remplis FROM formulaire_remplis WHERE id_membre = ?");
            $stmt->execute([$idMembre]);
            $formulaire = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($formulaire) {
                $idForm = $formulaire['id_formulaire_remplis'];

                $delVal = $pdo->prepare("DELETE FROM valeur_champ WHERE id_formulaire_remplis = ?");
                $delVal->execute([$idForm]);

                $delFile = $pdo->prepare("DELETE FROM fichier_importer WHERE id_formulaire_remplis = ?");
                $delFile->execute([$idForm]);

                $delForm = $pdo->prepare("DELETE FROM formulaire_remplis WHERE id_formulaire_remplis = ?");
                $delForm->execute([$idForm]);
            }

            $stmt = $pdo->prepare("DELETE FROM membre_asso WHERE id_membre = ?");
            $stmt->execute([$idMembre]);

            $pdo->commit();
            return true;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['erreurs'] = "Erreur lors de la suppression du membre.";
            header('Location: pageErreurs.php');
            exit();
        }
    }

    /**
     * Valide le dossier d'un membre
     */
    function validerDossierMembre(PDO $pdo, int $idMembre): bool {
        try {
            $pdo->beginTransaction();
            $check = $pdo->prepare("SELECT id_formulaire_remplis FROM formulaire_remplis WHERE id_membre = ?");
            $check->execute([$idMembre]);
            $row = $check->fetch();

            if ($row) {
                $stmt = $pdo->prepare("UPDATE formulaire_remplis SET est_complet = 1, date_maj = NOW() WHERE id_membre = ?");

            } else {
                $stmt = $pdo->prepare("INSERT INTO formulaire_remplis (id_membre, est_complet, date_creation, date_maj) VALUES (?, 1, NOW(), NOW())");
            }
            $pdo->commit();
            return $stmt->execute([$idMembre]);
        } catch (PDOException $e) {
            $pdo->rollBack();
            return false;
        }
    }

    /**
     * Récupère les infos générales d'un membre
     */
    function recupererMembreParId($pdo, $idMembre) {
        $sql = "SELECT m.*, r.role, 
                fr.id_formulaire_remplis, fr.est_complet, fr.date_creation, fr.date_maj
                FROM membre_asso m
                INNER JOIN role r ON m.id_role = r.id_role
                LEFT JOIN formulaire_remplis fr ON m.id_membre = fr.id_membre
                WHERE m.id_membre = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idMembre]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Met à jour les informations d'un membre
     */
    function modifierInfosMembre($pdo, $idMembre, $nom, $prenom, $email, $tel, $idRole) {
        $sql = "UPDATE membre_asso 
                SET nom = ?, prenom = ?, mail = ?, num_tel = ?, id_role = ? 
                WHERE id_membre = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([$nom, $prenom, $email, $tel, $idRole, $idMembre]);
    }

    /**
     * Récupère la structure du formulaire et les réponses (fichiers) du membre
     */
    function recupererDonneesFormulaireMembre($pdo, $idMembre) {
        $sql = "
            SELECT 
                r.nom_rubrique,
                c.id_champ,
                c.libelle,
                c.type,
                c.texte_aide,
                c.obligatoire,
                c.options,
                -- Données sur les fichiers
                fi.id_fichier,
                fi.nom_fichier,
                fi.chemin_fichier,
                fi.statut_validation,
                fi.motif_refus,
                fr.id_formulaire_remplis,
                v.valeur
            FROM rubrique r
            JOIN champ c ON r.id_rubrique = c.id_rubrique
            LEFT JOIN formulaire_remplis fr ON fr.id_membre = ?
            LEFT JOIN valeur_champ v ON c.id_champ = v.id_champ 
                                     AND v.id_formulaire_remplis = fr.id_formulaire_remplis
            LEFT JOIN fichier_importer fi ON c.id_champ = fi.id_champ 
                                          AND fi.id_formulaire_remplis = fr.id_formulaire_remplis
            ORDER BY r.position ASC, c.position ASC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idMembre]);
        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Organisation des données
        $donneesStructurees = [];
        foreach ($resultats as $ligne) {
            $donneesStructurees[$ligne['nom_rubrique']][] = $ligne;
        }

        return $donneesStructurees;
    }

    /**
     * Récupère le statut de validation d'un fichier importé par un membre.
     *
     * @param PDO   $pdo       Connexion PDO à la base de données
     * @param int   $idMembre  Identifiant du membre
     * @param int   $idFichier Identifiant du fichier importé
     * @return array|null Tableau associatif contenant les clés 'statut' et 'motif' ou null si introuvable
     */
    function recupererStatutFichier($pdo, $idMembre, $idFichier) {
        $sql = "SELECT fi.statut_validation AS statut, fi.motif_refus AS motif
                FROM formulaire_remplis fr
                JOIN fichier_importer fi ON fi.id_formulaire_remplis = fr.id_formulaire_remplis
                WHERE fr.id_membre = ? AND fi.id_fichier = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idMembre, $idFichier]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Met à jour le mot de passe d'un membre
     */
    function modifierMdpMembre($pdo, $idMembre, $nouveauMdp) {
        $mdpHash = password_hash($nouveauMdp, PASSWORD_DEFAULT);

        $sql = "UPDATE membre_asso SET mdp = ? WHERE id_membre = ?";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([$mdpHash, $idMembre]);
    }

    /**
     * Affiche la valeur 'Non renseigné' lorsqu'elle est vide dans la base de donnée
     */
    function afficherValeur($valeur) {
        if (empty($valeur)) { return '<span class="text-muted fst-italic small">Non renseigné</span>'; }
        return htmlspecialchars($valeur);
    }

    /**
     * Valide un document
     */
    function validerDocument($pdo, $idFichier): bool {
        try {
            $stmt = $pdo->prepare("UPDATE fichier_importer SET statut_validation = 'VALIDE', motif_refus = NULL WHERE id_fichier = ?");
            return $stmt->execute([$idFichier]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Refuse un document avec un motif
     */
    function refuserDocument($pdo, $idFichier, $motifRefus): bool {
        try {
            $motifRefusBd = empty($motifRefus) ? null : $motifRefus;
            $stmt = $pdo->prepare("UPDATE fichier_importer SET statut_validation = 'REFUSE', motif_refus = ? WHERE id_fichier = ?");
            return $stmt->execute([$motifRefusBd, $idFichier]);
        } catch (PDOException $e) {
            return false;
        }
    }