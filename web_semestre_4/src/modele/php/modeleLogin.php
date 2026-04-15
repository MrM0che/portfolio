<?php
    /**
     * Indique si une association à déja été créée
     * @return bool vrai si une association a été créée, faux sinon
     */
    function associationPersonnalisee($pdo) {
        $requette = $pdo->prepare("select est_personnalise from association");
        $requette->execute();
        $resultat = $requette->fetch(PDO::FETCH_ASSOC);
        return $resultat['est_personnalise'] == 1;
    }
    /**
     * Vérifie les identifiants de connexion d'un membre.
     *
     * @param PDO    $pdo         Connexion PDO
     * @param string $identifiant Identifiant saisi
     * @param string $password    Mot de passe saisi (en clair)
     * @return bool true si l'authentification réussit et la session est initialisée, false sinon
     */
    function verifAuthentification($pdo, $identifiant, $password) {
        $stmt = $pdo->prepare("SELECT id_membre, mdp FROM membre_asso WHERE identifiant = ?");
        $stmt->execute([$identifiant]);
        $membre = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($membre && password_verify($password, $membre['mdp'])) {
            $_SESSION['idUtilisateur'] = $membre['id_membre'];
            $_SESSION['isConnect'] = true;
            return true;
        }

        return false;
    }
