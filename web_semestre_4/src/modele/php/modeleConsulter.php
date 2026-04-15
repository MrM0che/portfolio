<?php
    /**
     * Récupère les membres avec tris, filtres par rôle/statut et recherche textuelle
     */
    function recupererMembreTrie($pdo, $tri, $filtreRole = null, $recherche = null, $filtreStatut = null) {
        // Requête de base
        $sql = "SELECT m.id_membre, m.nom, m.prenom, m.identifiant, m.mail AS email, r.role, 
                       COALESCE(f.est_complet, 0) as formulaire_ok,
                       f.date_creation, 
                       f.date_maj
                FROM membre_asso m
                INNER JOIN role r ON r.id_role = m.id_role
                LEFT JOIN formulaire_remplis f ON m.id_membre = f.id_membre
                WHERE 1=1";

        $params = [];

        if (!empty($filtreRole)) {
            $sql .= " AND r.role = ?";
            $params[] = $filtreRole;
        }

        if (!empty($filtreStatut)) {
            $sql .= " AND (f.est_complet = 0 OR f.est_complet IS NULL)";
        }

        if (!empty($recherche)) {
            $sql .= " AND (m.nom LIKE ? OR m.prenom LIKE ?)";
            $searchTerm = "%" . $recherche . "%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        switch ($tri) {
            case 'nom_decroissant':
                $sql .= " ORDER BY m.nom DESC, m.prenom ASC";
                break;
            case 'date_creation':
                $sql .= " ORDER BY f.date_creation DESC";
                break;
            case 'date_modification':
                $sql .= " ORDER BY f.date_maj DESC";
                break;
            default:
                $sql .= " ORDER BY m.nom ASC, m.prenom ASC";
                break;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
