<?php
/**
 * Exporte en CSV une sélection de colonnes des utilisateurs selon les champs demandés.
 *
 * @param PDO    $pdo
 * @param string $nom Inclure la colonne nom si non vide
 * @param string $prenom Inclure la colonne prénom si non vide
 * @param string $mail Inclure la colonne email si non vide
 * @param string $numTel Inclure la colonne téléphone si non vide
 * @param string $identifiant Inclure la colonne identifiant si non vide
 * @param string $role Inclure le rôle si non vide
 * @param string $association Inclure le nom de l'association si non vide
 * @return void Déclenche un téléchargement CSV ou lève une exception si aucune donnée
 */
function exporterDonneesUtilisateurPersonnalise($pdo, $nom, $prenom, $mail, $numTel, $identifiant, $role, $association) {
    $sql = "select ";
    $sql .= $nom == "" ? "" : "membre_asso.nom, ";
    $sql .= $prenom == "" ? "" : "membre_asso.prenom, ";
    $sql .= $mail == "" ? "" : "membre_asso.mail, ";
    $sql .= $numTel == "" ? "" : "membre_asso.num_tel, ";
    $sql .= $identifiant == "" ? "" : "membre_asso.identifiant, ";
    $sql .= $role == "" ? "" : "role.role, ";
    $sql .= $association == "" ? "" : "association.nom as association, ";
    $sql = preg_replace('/,(\s*)$/', '$1', $sql);
    $sql .= "from membre_asso ";
    $sql .= $role == "" ? "" : "join role on membre_asso.id_role = role.id_role ";
    $sql .= $association == "" ? "" : "join association on membre_asso.id_association = association.id_association ";

    $requette = $pdo->prepare($sql);
    $requette->execute();
    $listeMembres = $requette->fetchAll(PDO::FETCH_ASSOC);

    if (empty($listeMembres)) {
        throw new Exception("Impossible d'exporter les membres. ");
    }

    exportCSV($listeMembres, "membres");
}

/**
 * Exporte en CSV l'intégralité de la table membre_asso.
 *
 * @param PDO $pdo
 * @return void
 */
function exporterTableUtilisateurs($pdo) {
    $sql = "select * from membre_asso";
    $requette = $pdo->prepare($sql);
    $requette->execute();
    $listeMembres = $requette->fetchAll(PDO::FETCH_ASSOC);
    exportCSV($listeMembres, "membres");
}

/**
 * Exporte en CSV la structure du formulaire (formulaire, rubriques, champs).
 *
 * @param PDO $pdo
 * @return void
 */
function exporterFormulaire($pdo) {
    $requette = "
        select f.id_association as `formulaire.id_association`,
       f.id_formulaire as `formulaire.id_formulaire`,
       f.nom as `formulaire.nom`,
       r.id_formulaire as `rubrique.id_formulaire`,
       r.id_rubrique as `rubrique.id_rubrique`,
       r.nom_rubrique as `rubrique.nom`,
       r.description as `rubrique.description`,
       r.position as `rubrique.position`,
       c.id_rubrique as `champ.id_rubrique`,
       c.id_champ as `champ.id_champ`,
       c.libelle as `champ.libelle`,
       c.type as `champ.type`,
       c.obligatoire as `champ.obligatoire`,
       c.position as `champ.position`,
       c.options as `champ.options`,
       c.texte_aide as `champ.texte_aide`,
       c.nb_max_fichier as `champ.nb_max_fichier`
       from formulaire f
       join rubrique r on r.id_formulaire = f.id_formulaire
       join champ c on c.id_rubrique = r.id_rubrique";


    $sql = $pdo->prepare($requette);
    $sql->execute();
    $donnees = $sql->fetchAll(PDO::FETCH_ASSOC);
    exportCSV($donnees, "formulaire");
}
/**
 * Écrit et envoie un CSV à partir d'un tableau associatif.
 *
 * @param array  $donnees    Données à exporter (tableau de lignes associatives)
 * @param string $nomfichier Nom de base du fichier (sans extension)
 * @return void Termine le script après envoi
 */
function exportCSV($donnees, $nomfichier) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.$nomfichier.'_' . date('Y-m-d_H-i-s') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');
    $output = fopen('php://output', 'w');// flux de sortie
    fprintf($output, exportDonnees . phpchr(0xEF) . chr(0xBB) . chr(0xBF));//Ajout du BOM UTF-8 pour Excel

    $output = fopen('php://output', 'w');

    fprintf($output, exportDonnees . phpchr(0xEF) . chr(0xBB) . chr(0xBF));
    if (!empty($donnees)) {
        $colonnes = array_keys($donnees[0]);
        fputcsv($output, $colonnes, ';', '"', '\\');
    }

    foreach ($donnees as $data) {
        // FIXED: Added enclosure (") and escape (\) parameters
        fputcsv($output, array_values($data), ';', '"', '\\');
    }
    fclose($output);
    exit();
}
