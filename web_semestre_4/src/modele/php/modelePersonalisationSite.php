<?php

    /**
     * Met à jour les informations de l'association (texte, coordonnées, couleurs, logo) via une fonction SQL.
     *
     * @param PDO    $pdo                   Connexion PDO
     * @param string $nomSite               Nom du site/association
     * @param string $aPropos               Texte "À propos"
     * @param string $mentionLegales        Mentions légales
     * @param string $telephone             Numéro de téléphone
     * @param string $email                 Adresse email
     * @param string $ville                 Ville
     * @param string $codePostal            Code postal
     * @param string $couleur_principale1   Couleur principale 1 (hexadécimal)
     * @param string $couleur_principale2   Couleur principale 2 (hexadécimal)
     * @param string $couleur_principale3   Couleur principale 3 (hexadécimal)
     * @param string $couleur_secondaire1   Couleur secondaire 1 (hexadécimal)
     * @param string $couleur_secondaire2   Couleur secondaire 2 (hexadécimal)
     * @param string $couleur_secondaire3   Couleur secondaire 3 (hexadécimal)
     * @param string $logo                  Chemin du logo
     * @return bool true si la mise à jour a réussi, false sinon
     */
    function insertionDonneSite($pdo, $nomSite, $aPropos, $mentionLegales,
                                $telephone, $email, $ville, $codePostal,
                                $couleur_principale1, $couleur_principale2,
                                $couleur_principale3, $couleur_secondaire1,
                                $couleur_secondaire2, $couleur_secondaire3, $logo): bool
    {


        $sql = "SELECT modifier_information_asso(:id, :nom, :aPropos, :mentionLegales,
                :telephone, :email, :ville, :codePostal, :couleur_principale1,
                :couleur_principale2, :couleur_principale3, :couleur_secondaire1,
                :couleur_secondaire2, :couleur_secondaire3, :logo)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id' => 1,
                ':nom' => $nomSite,
                ':aPropos' => $aPropos,
                ':mentionLegales' => $mentionLegales,
                ':telephone' => $telephone,
                ':email' => $email,
                ':ville' => $ville,
                ':codePostal' => $codePostal,
                ':couleur_principale1' => $couleur_principale1,
                ':couleur_principale2' => $couleur_principale2,
                ':couleur_principale3' => $couleur_principale3,
                ':couleur_secondaire1' => $couleur_secondaire1,
                ':couleur_secondaire2' => $couleur_secondaire2,
                ':couleur_secondaire3' => $couleur_secondaire3,
                ':logo' => $logo,
            ]);

            $result = $stmt->fetch();

            if ($result !== false) {
                return true;
            } else {
                return false;
            }

        } catch (Exception $e) {
            echo $e->getMessage();
            return false;
        }
    }

    /**
     * Valide les informations de l'association côté serveur et retourne la liste d'erreurs éventuelles.
     *
     * @param string $nom
     * @param string $aPropos
     * @param string $ville
     * @param string $codePostal
     * @param string $tel
     * @param string $email
     * @param string $mentions
     * @param string $couleur_principale1
     * @param string $couleur_principale2
     * @param string $couleur_principale3
     * @param string $couleur_secondaire1
     * @param string $couleur_secondaire2
     * @param string $couleur_secondaire3
     * @param string $logo Chemin ou nom de fichier du logo
     * @return array Tableau des messages d'erreurs (vide si aucune erreur)
     */
    function verifierInformationAsso($nom, $aPropos, $ville, $codePostal, $tel, $email, $mentions,
                                     $couleur_principale1, $couleur_principale2, $couleur_principale3,
                                     $couleur_secondaire1, $couleur_secondaire2, $couleur_secondaire3, $logo)
    {
        $erreurs = [];

        if (trim($nom) === "") {
            $erreurs[] = "Le champ Nom est obligatoire.";
        } elseif (strlen(trim($nom)) < 2) {
            $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
        }

        if (trim($aPropos) === "") {
            $erreurs[] = "Le champ À propos est obligatoire.";
        } elseif (strlen(trim($aPropos)) < 20) {
            $erreurs[] = "La description 'À propos' doit faire au moins 20 caractères.";
        }

        if (trim($mentions) === "") {
            $erreurs[] = "Le champ Mentions légales est obligatoire.";
        } elseif (strlen(trim($mentions)) < 20) {
            $erreurs[] = "Le champ 'Mentions légales' doit faire au moins 20 caractères.";
        }

        if (trim($ville) === "") $erreurs[] = "Le champ Ville est obligatoire.";

        if (trim($codePostal) === "") {
            $erreurs[] = "Le champ Code postal est obligatoire.";
        } elseif (!preg_match('/^[0-9]{5}$/', $codePostal)) {
            $erreurs[] = "Le code postal doit comporter 5 chiffres.";
        }

        if (trim($email) === "") {
            $erreurs[] = "L'email est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Le format de l'email est invalide.";
        }

        if (trim($tel) === "") {
            $erreurs[] = "Le téléphone est obligatoire.";
        } elseif (!preg_match('/^[0-9]{10}$/', $tel)) {
            $erreurs[] = "Le numéro de téléphone doit être composé de 10 chiffres (ex: 0612345678).";
        }

        if (trim($logo) === "") {
            $erreurs[] = "Le fichier logo est obligatoire.";
        }
        elseif (!preg_match('/\.(png|jpeg|jpg|gif)$/i', $logo)) {
            $erreurs[] = "Le fichier doit être une image (png, jpeg, jpg, gif).";
        }

        $couleurs = [
            'Principale 1' => $couleur_principale1,
            'Principale 2' => $couleur_principale2,
            'Principale 3' => $couleur_principale3,
            'Secondaire 1' => $couleur_secondaire1,
            'Secondaire 2' => $couleur_secondaire2,
            'Secondaire 3' => $couleur_secondaire3
        ];

        foreach ($couleurs as $nomChamp => $valeur) {
            if (trim($valeur) === "") {
                $erreurs[] = "La couleur $nomChamp est obligatoire.";
            } elseif (!preg_match('/^#[a-fA-F0-9]{6}$/', $valeur)) {
                $erreurs[] = "La couleur $nomChamp n'est pas au format valide (ex: #FFFFFF).";
            }
        }

        return $erreurs;
    }

    /**
     * Récupère toutes les informations de personnalisation du site de l'association.
     *
     * @param PDO $pdo Connexion PDO
     * @return PDOStatement Énoncé des résultats (utilisable avec fetch/fetchAll)
     */
    function recupererDonneSite($pdo) {
        $sql = "SELECT nom, a_propos, mentions_legales, logo, num_tel, email,
                       ville, code_postal, couleur_principale1, couleur_principale2, couleur_principale3, 
                       couleur_secondaire1, couleur_secondaire2, couleur_secondaire3 
                FROM association WHERE id_association = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Traite l'upload d'une image de logo et retourne le nouveau chemin si succès.
     * Conserve l'ancien logo si aucun fichier n'est uploadé.
     *
     * @param string|null $ancienLogo Chemin de l'ancien logo (peut être null)
     * @return string|false Chemin du nouveau logo, l'ancien chemin si non modifié, ou false en cas d'erreur
     */
    function uploadImage($ancienLogo) {
        // Vérifier si un fichier a été uploadé
        if (!isset($_FILES['imageUpload']) || $_FILES['imageUpload']['error'] === UPLOAD_ERR_NO_FILE) {
            // Garder l'ancien logo si pas nouveau fichier
            return $ancienLogo;
        }

        if ($_FILES['imageUpload']['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $dossierUpload = '../uploads/logo/';

        // Création du dossier s'il n'existe pas
        if (!is_dir($dossierUpload)) {
            mkdir($dossierUpload, 0755, true);
        }

        $typesAutorises = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $typeFichier = $_FILES['imageUpload']['type'];

        if (!in_array($typeFichier, $typesAutorises)) {
            return false;
        }

        // Vérifier la taille du fichier (max 1Mo)
        if ($_FILES['imageUpload']['size'] > 1048576) {
            return false;
        }

        // Génération d'un nom unique
        $extensionFichier = pathinfo($_FILES['imageUpload']['name'], PATHINFO_EXTENSION);
        $nomFichierUpload = uniqid('logo_', false) . 'php' . $extensionFichier;
        $cheminFichierUpload = $dossierUpload . $nomFichierUpload;

        // Déplacement de l'image
        if (move_uploaded_file($_FILES['imageUpload']['tmp_name'], $cheminFichierUpload)) {
            // Suppression de l'ancien logo si existe
            if ($ancienLogo && file_exists($ancienLogo)) {
                unlink($ancienLogo);
            }
            return $cheminFichierUpload;
        }
        return false;
    }
