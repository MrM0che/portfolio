<?php

class RequeteSQL
{

    /**
     * construit une requete à la table utilisateur avec uniquement des atributs standards (enum AttributsUtilisateurs)
     * @param array $attributs
     * @param array $orderBy
     * @return array
     */
    public static function buildRequeteAttributsStandard(array $attributs, array|null $orderBy): string|Exception
    {

        foreach ($attributs as $type => $value) {
            if(!in_array($type, AttributsUtilisateurs::casesValue())){
                throw new Exception("L'attribut $type de valeur $value n'est pas une valeur attribut standard.");
            }
        }


        /*attributs du select*/
        $requete = "SELECT ";
        foreach ($attributs as $type => $value) {
            $requete .= $type . ", ";
        }
        $requete = rtrim($requete, ", ");

        $requete .= " FROM utilisateur WHERE ";

        /*ajout des conditions*/
        foreach ($attributs as $attribut => $filtre) {
            if (empty($filtre) || $filtre == 0) {
                /*Filtre vide, ne rien filtrer*/
            } elseif ($attribut == AttributsUtilisateurs::ROLE->value) {
                $requete .= $attribut . " = " . $filtre . " AND ";
            } else {
                $requete .= $attribut . " LIKE '%" . $filtre . "%' AND ";
            }
        }
        $requete = rtrim($requete, "WHERE "); /*retrait du where si aucun filtre*/
        $requete = rtrim($requete, "AND ");

        if (!empty($orderBy)) {
            $requete .= " ORDER BY " . $orderBy[0] . " " . $orderBy[1];
        }

        return $requete;
    }

    /**
     * construit une requete à la table utilisateur avec uniquement des atributs standards (enum AttributsUtilisateurs)
     * ou seul l'identifiant est selectionné
     * Cela permet de passer la requete renvoyé en tant que sous requete pour une demande plus complexe
     * @param array $attributs
     * @param array $orderBy
     * @return array
     */
    public static function buildSousRequeteAttributsStandard(array $attributs, array|null $orderBy): string|Exception
    {

        foreach ($attributs as $type => $value) {
            if(!in_array($type, AttributsUtilisateurs::casesValue())){
                throw new Exception("L'attribut $type de valeur $value n'est pas une valeur attribut standard.");
            }
        }


        /*attributs du select*/
        $requete = "SELECT idUser FROM utilisateur WHERE ";

        /*ajout des conditions*/
        foreach ($attributs as $attribut => $filtre) {
            if (empty($filtre) || $filtre == 0) {
                /*Filtre vide, ne rien filtrer*/
            } elseif ($attribut == AttributsUtilisateurs::ROLE->value) {
                $requete .= $attribut . " = " . $filtre . " AND ";
            } else {
                $requete .= $attribut . " LIKE '%" . $filtre . "%' AND ";
            }
        }
        $requete = rtrim($requete, "WHERE "); /*retrait du where si aucun filtre*/
        $requete = rtrim($requete, "AND ");

        if (!empty($orderBy)) {
            $requete .= " ORDER BY " . $orderBy[0] . " " . $orderBy[1];
        }

        return $requete;
    }

    /**
     *
     * @param array|null $attributSelect attributs standards (enum AttributsUtilisateurs) à récupéré
     * @param array|null $idChampPersonalises identifiant des champs personalisées ou les information complementaires voulus sont stockés
     * @param string $sousRequete sous requete filtrant les id des adhérant ciblées
     * @return string|Exception string de la requete
     * @throws Exception si $attributSelect ET $idChampPersonalies sont tout les 2 null/vide
     */
    public static function buildRequeteInformationComplementaire(array|null $attributSelect, array $idChampPersonalises, string $sousRequete): string|Exception
    {
        if(empty($attributSelect) && empty($idChampPersonalises)){
            throw new Exception("Il n'y a aucun attribut standard ou champ personalisé.");
        }

        $requete = "SELECT idUser , ";
        if(!empty($attributSelect)){
            foreach($attributSelect as $attribut => $vide){
                $requete .= $attribut.", ";
            }
        }



        if(!empty($idChampPersonalises)){
            /*ajout des attribut personalisées (pivot)*/
            foreach($idChampPersonalises as $idChamp => $nom){
                $requete .="MAX(CASE WHEN champ = ".$idChamp." THEN infoComplementaire.info ELSE NULL END) AS "."'".$nom."'".", ";
            }
            $requete = rtrim($requete, ", ");

            $requete .= " FROM utilisateur LEFT JOIN infoComplementaire ON infoComplementaire.utilisateur = utilisateur.idUser WHERE";
        } else {
            $requete = rtrim($requete, ", ");

            $requete .= " FROM utilisateur WHERE";
        }

        /*ajout des conditions et du group by*/
        $requete .= " idUser IN(".$sousRequete.") GROUP BY idUser";
        foreach ($attributSelect as $attribut => $filtre) {
            $requete .= ", ".$attribut;
        }
        return $requete;
    }

    /**
     * Renvoie un tableau de requete constituant le corps de la transaction SQL pour l'insertion d'utilisateurs
     */
    public static function buildTransactionImportUser($pdo,array $data){

        $requeteArray = array(); //init variable
        foreach ($data as $dataUser) {
            //var_dump($data);
            /*Insertion de l'utilisateur avec ces attributs de base*/
            $transaction = "INSERT INTO utilisateur (";
            foreach ($dataUser as $attribut => $value) {
                if(in_array($attribut, AttributsUtilisateurs::casesValue()) && $attribut != AttributsUtilisateurs::ID->value) {
                    $transaction .= $attribut . ", ";
                }
            }
            $transaction = rtrim($transaction, ", ");
            $transaction .= " ) VALUES (";
            foreach ($dataUser as $attribut => $value) {
                if(in_array($attribut, AttributsUtilisateurs::casesValue()) && $attribut != AttributsUtilisateurs::ID->value){
                    if(empty($value)){
                        $value="NULL";
                    } else {
                        /*encapsuler la valeur entre ' afin qu'elle soit une chaine de characteres pour la BD*/
                        $value="'".$value."'";
                    }
                    $transaction .= $value . ", ";
                }
            }
            $transaction = rtrim($transaction, ", ");
            $transaction .= ");";

            $pdo->exec($transaction);

            /*Insertion des info liées aux champs personalisées*/
            $userId=$pdo->lastInsertId();
            foreach ($dataUser as $idChamp => $value) {
                if(!in_array($idChamp, AttributsUtilisateurs::casesValue())){
                    if(!empty($value)){
                        /*encapsuler la valeur entre ' afin qu'elle soit une chaine de characteres pour la BD*/
                        $value="'".$value."'";

                        $requeteArray[] ="INSERT INTO infoComplementaire (info,utilisateur,champ) VALUES (".$value.",'".$userId."','".$idChamp."');";
                    } /*si valeur ed l'info du champ personalisée = null, ne rien faire*/

                }
            }

        }

        return $requeteArray;

    }



    /**
     * retourne une requete permettant de vider la table des champs sans viser les champ standards
     */
    public static function buildEmptyChampPersonalisees(){
        return "DELETE FROM formulaire_champs WHERE id NOT IN (SELECT champ FROM champStandard)";
    }

    /**
     * retourne une requete permettant de vider la table des champs sans viser le groupe des champ standards
     */
    public static function buildEmptyGroupe(){
        return "DELETE FROM groupe WHERE idGroupe != 1";
    }
    
    /**
     * retourne une requete permettant de vider la table $name
     * @param string $name nom de la table à supprimer
     */
    public static function buildEmptyTableRequest(string $name){
        return "DELETE FROM ".$name;
    }

    public static function buildImportAsso(array $data) : string{

        $requete = "UPDATE association SET nom = '". $data["nom"] ."',numTel = '". $data["numTel"] ."',adresse = '".
            $data["adresse"] ."',ville = '". $data["ville"] ."',codePostal = '". $data["codePostal"] ."',mail = '".
            $data["mail"] . "' WHERE idAsso = '". $data["idAsso"] ."'";
        return $requete;
    }


}



