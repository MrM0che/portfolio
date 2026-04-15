<?php

require('../modele/php/recuperationDonnees.php');

function verifierInformationProfil($pdo, $idUtilisateur, $nom, $prenom, $identifiant, $mdp, $mdpConfirm, $tel, $email): array {
    $erreurs = [];

    if (trim($nom) === "") {
        $erreurs[] = "Le champ Nom est obligatoire.";
    } elseif (strlen(trim($nom)) < 2) {
        $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
    }

    if (trim($prenom) === "") {
        $erreurs[] = "Le champ Prenom est obligatoire.";
    } elseif (strlen(trim($prenom)) < 2) {
        $erreurs[] = "Le prenom doit contenir au moins 2 caractères.";
    }

    if (trim($identifiant) === "") {
        $erreurs[] = "Le champ Identifiant est obligatoire.";
    } elseif (!isIdentifiantValide($pdo, $idUtilisateur, $identifiant)) {
        $erreurs[] = "Cet identifiant est déjà utilisé ou il doit contenir au moins 4 caractères.";
    }

    if (!isMdpValide($mdp)) {
        if (!empty($mdp)) {
            $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères. Une majuscule, une minuscule, un chiffre et un caractère spécial sont requis.";
        } elseif ($mdp !== $mdpConfirm) {
            $erreurs[] = "La confirmation du mot de passe ne correspond pas.";
        }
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

    return $erreurs;
}

function isIdentifiantValide($pdo, $idUtilisateur, $identifiant): bool {
    if (trim($identifiant) === "" || strlen($identifiant) < 4) {
        return false;
    }

    $sql = "SELECT COUNT(*) FROM membre_asso WHERE identifiant = ? AND id_membre != ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$identifiant, $idUtilisateur]);
    $existeDeja = $stmt->fetchColumn();

    if ($existeDeja > 0) {
        return false;
    }

    return true;
}

/**
 * Vérifie si le mot de passe respecte les critères de sécurité
 */
function isMdpValide($mdp) {
    // Si null ou vide, on retourne false
    if (empty($mdp) || strlen($mdp) < 8) {
        return false;
    }
    $regex = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^a-zA-Z\d]).{8,}$/';

    return preg_match($regex, $mdp);
}

/**
 * Modifie les informations personnelles du membre.
 * Si $mdp est rempli, on le chiffre et on le met à jour.
 * Sinon, on garde l'ancien mot de passe.
 */
function modifierInfoMembre($pdo, $idMembre, $nom, $prenom, $identifiant, $email, $tel, $mdp) {
    try {
        if (!empty($mdp)) {
            $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);

            $sql = "UPDATE membre_asso 
                            SET nom = ?, prenom = ?, identifiant = ?, mail = ?, num_tel = ?, mdp = ? 
                            WHERE id_membre = ?";

            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$nom, $prenom, $identifiant, $email, $tel, $mdpHash, $idMembre]);
        }

        else {
            $sql = "UPDATE membre_asso 
                            SET nom = ?, prenom = ?, identifiant = ?, mail = ?, num_tel = ? 
                            WHERE id_membre = ?";

            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$nom, $prenom, $identifiant, $email, $tel, $idMembre]);
        }

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            return "Cet identifiant ou cet email est déjà utilisé par un autre membre.";
        }
        return "Erreur lors de la modification : " . $e->getMessage();
    }
}