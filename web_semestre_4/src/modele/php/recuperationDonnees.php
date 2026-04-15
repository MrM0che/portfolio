<?php

    /**
     * Récupère le rôle d'un utilisateur à partir de son ID
     * @param $pdo la connexion à la base de donnée
     * @param $idUser l'id de l'utilisateur
     * @return mixed
     */
    function recupererRole($pdo, $idUser) {
        $stmt = $pdo->prepare("SELECT role.id_role FROM role JOIN membre_asso ON role.id_role = membre_asso.id_role WHERE membre_asso.id_membre = ?");
        $stmt->execute([$idUser]);

        $role = $stmt->fetch();
        return $role[0];
    }

    /**
     * Récupère le nombre d'administrateurs dans l'association
     * @param $pdo la connexion à la base de donnée
     * @return mixed
     */
    function recupererNombreAdmin($pdo) {
        $stmt = $pdo->query("SELECT COUNT(*) AS nombre_admin FROM membre_asso WHERE id_role = 1");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['nombre_admin'];
    }

    /**
     * Récupère tous les rôles présents de l'associatin
     * @param $pdo la connexion à la base de donnée
     * @return mixed
     */
    function recupererTousLesRoles($pdo) {
        $stmt = $pdo->query("SELECT DISTINCT id_role, role FROM role ORDER BY id_role");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les informations de profil d'un utilisateur à partir de son ID
     * @param $pdo la connexion à la base de donnée
     * @param $idUser l'id de l'utilisateur
     * @return mixed
     */
    function recupererInfoProfil($pdo, $idUser) {
        $stmt = $pdo->prepare("SELECT nom, prenom, identifiant, num_tel, mail FROM membre_asso WHERE id_membre = ?");
        $stmt->execute([$idUser]);

        return $stmt;
    }

    /**
     * Récupère tous les membres de l'association avec leurs rôles et statut de formulaire
     * @param $pdo la connexion à la base de donnée
     * @return array
     */
    function recupererTousLesMembres($pdo): array {
        $stmt = $pdo->query("SELECT m.id_membre, m.nom, m.prenom, m.identifiant, m.mail AS email, r.role, 
                       COALESCE(f.est_complet, 0) as formulaire_ok,
                       f.date_creation, 
                       f.date_maj
                FROM membre_asso m
                INNER JOIN role r ON r.id_role = m.id_role
                LEFT JOIN formulaire_remplis f ON m.id_membre = f.id_membre
                ORDER BY m.nom ASC, m.prenom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère tous les identifiants des membres de l'association
     * @param $pdo
     * @return array
     */
    function recupererIdentifiantsMembres($pdo): array {
        $stmt = $pdo->query("SELECT identifiant FROM membre_asso");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Récupère les informations publiques de l'association (nom, à propos, coordonnées, logo, couleurs...).
     *
     * @param PDO $pdo Connexion PDO
     * @return PDOStatement Énoncé prêt à être parcouru (fetch/foreach)
     */
    function recupererInfosAsso($pdo) {
        $sql = "SELECT nom, a_propos, mentions_legales, num_tel, email, ville, code_postal, logo
                    FROM association
                    WHERE id_association = 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    function recupererChamp($pdo, $rubrique) {
        $sql = "SELECT id_champ, id_rubrique, libelle, type, obligatoire, position, options, texte_aide, nb_max_fichier 
                FROM champ
                WHERE id_rubrique = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$rubrique]);
        return $stmt;
    }

function recupererRubrique($pdo) {
    $sql = "SELECT id_rubrique, nom_rubrique, description, position
            FROM rubrique
            ORDER BY position ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt;
}