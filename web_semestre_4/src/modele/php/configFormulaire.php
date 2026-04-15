<?php

    /**
     * Retourne la configuration par défaut des rubriques et champs du formulaire d'adhésion.
     *
     * @return array Tableau de configuration structuré (rubriques et leurs champs)
     */
    function configChamps(): array
    {
        $config = [];

    $config[] = [
        'titre' => 'Identité de l\'adhérent',
        'id_rubrique' => 'identite', // <--- NOUVEAU : ID unique
        'champs' => [
            ['id' => 'nom', 'label' => 'Nom', 'type' => 'text', 'placeholder' => 'Votre nom', 'checked' => true],
            ['id' => 'prenom', 'label' => 'Prénom', 'type' => 'text', 'placeholder' => 'Votre prénom', 'checked' => true],
            ['id' => 'date_naissance', 'label' => 'Date de naissance', 'type' => 'date', 'placeholder' => '', 'checked' => true],
        ],
        'description' => 'Veuillez renseigner les informations personnelles concernant la personne qui souhaite adhérer.'
    ];

    $config[] = [
        'titre' => 'Coordonnées',
        'id_rubrique' => 'coordonnees',
        'champs' => [
            ['id' => 'adresse', 'label' => 'Adresse', 'type' => 'text', 'placeholder' => '', 'checked' => true],
            ['id' => 'cp', 'label' => 'Code Postal', 'type' => 'number', 'placeholder' => '', 'checked' => true],
            ['id' => 'ville', 'label' => 'Ville', 'type' => 'text', 'placeholder' => '', 'checked' => true],
            ['id' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => '', 'checked' => true],
            ['id' => 'tel', 'label' => 'Téléphone', 'type' => 'tel', 'placeholder' => '', 'checked' => true],
        ],
        'description' => 'Ces informations nous permettront de vous contacter pour la gestion administrative et la vie de l\'association.'
    ];

    $config[] = [
        'titre' => 'Contact d\'urgence',
        'id_rubrique' => 'urgence',
        'champs' => [
            ['id' => 'urgence_nom', 'label' => 'Nom contact', 'type' => 'text', 'placeholder' => '', 'checked' => true],
            ['id' => 'urgence_tel', 'label' => 'Tél contact', 'type' => 'tel', 'placeholder' => '', 'checked' => true],
        ],
        'description' => 'Personne à prévenir en priorité en cas d\'incident ou d\'urgence durant les activités.'
    ];

    $config[] = [
        'titre' => 'Documents requis',
        'id_rubrique' => 'documents',
        'champs' => [
            ['id' => 'certificat', 'label' => 'Certificat médical', 'type' => 'file', 'placeholder' => '', 'checked' => true],
        ],
        'description' => 'Merci de téléverser les documents obligatoires (format PDF ou Image, max 5Mo).'
    ];

    $config[] = [
        'titre' => 'Autres informations',
        'id_rubrique' => 'autres',
        'champs' => [], // Vide par défaut
        'description' => 'Espace réservé aux remarques libres ou informations complémentaires.'
    ];

    return $config;
}

/**
 * Nouvelle fonction pour récupérer la config depuis la BDD
 */
function recupererConfigDepuisBDD($pdo, $id_asso): array {
    $config = [];

    // Récupérer le formulaire de l'association
    $sqlForm = "SELECT id_formulaire FROM formulaire WHERE id_association = :id_asso LIMIT 1";
    $stmt = $pdo->prepare($sqlForm);
    $stmt->execute(['id_asso' => $id_asso]);
    $form = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si pas de formulaire en base, on retourne un tableau vide (on utilisera celui construit en dur)
    if (!$form) {
        return [];
    }

    $id_formulaire = $form['id_formulaire'];


    $sqlVerif = "SELECT DISTINCT id_champ FROM valeur_champ ";
    $stmtVerif = $pdo->query($sqlVerif);
    $champsUtilises = $stmtVerif->fetchAll(PDO::FETCH_COLUMN);

    // Récupérer les RUBRIQUES (ordonnées par position)
    $sqlRub = "SELECT * FROM rubrique WHERE id_formulaire = :id_form ORDER BY position ASC";
    $stmtRub = $pdo->prepare($sqlRub);
    $stmtRub->execute(['id_form' => $id_formulaire]);
    $rubriques = $stmtRub->fetchAll(PDO::FETCH_ASSOC);

    // Pour chaque rubrique, récupérer les CHAMPS
    $sqlChamp = "SELECT * FROM champ WHERE id_rubrique = :id_rub ORDER BY position ASC";
    $stmtChamp = $pdo->prepare($sqlChamp);

    foreach ($rubriques as $rubrique) {
        // On récupère les champs de cette rubrique
        $stmtChamp->execute(['id_rub' => $rubrique['id_rubrique']]);
        $champsBDD = $stmtChamp->fetchAll(PDO::FETCH_ASSOC);

        $listeChamps = [];
        foreach ($champsBDD as $champ) {

            // On vérifie si l'ID de ce champ est dans notre liste noire
            $estVerrouille = in_array($champ['id_champ'], $champsUtilises);

            $listeChamps[] = [
                'id'          => 'champ_' . $champ['id_champ'],
                'label'       => $champ['libelle'],
                'type'        => $champ['type'],
                'checked'     => true,
                'obligatoire' => ($champ['obligatoire'] == 1),
                'options'     => $champ['options'] ?? '',
                'locked' => $estVerrouille
            ];
        }

        $config[] = [
            'titre'       => $rubrique['nom_rubrique'],
            'id_rubrique' => $rubrique['id_rubrique'],
            'description' => $rubrique['description'],
            'champs'      => $listeChamps
        ];
    }

    return $config;
}
?>