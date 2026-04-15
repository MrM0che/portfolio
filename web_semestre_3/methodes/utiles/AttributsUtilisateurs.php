<?php

/**
 * Enumeration définisant les attributs standards d'un adhérant de l'association
 */
enum AttributsUtilisateurs : string
{
    case ID = 'idUser';
    case NOM = 'nom';
    case PRENOM = 'prenom';
    case MAIL = 'mail';
    case ROLE = 'role';
    case LOGIN = 'login';
    case PASSWORD = 'mdp';

    static function casesValue(){
        $return = [];
        foreach (AttributsUtilisateurs::cases() as $type) {
            $return[] = $type->value;
        }
        return $return;
    }


}

function getAttributFullName(AttributsUtilisateurs $attribut){
    switch($attribut->value){
        case AttributsUtilisateurs::ID->value : return "Identifiant";break;
        case AttributsUtilisateurs::NOM->value : return "Nom";break;
        case AttributsUtilisateurs::PRENOM->value : return "Prenom";break;
        case AttributsUtilisateurs::MAIL->value : return "Adresse Mail";break;
        case AttributsUtilisateurs::ROLE->value : return "Role de l'utilisateur";break;
        case AttributsUtilisateurs::LOGIN->value : return "Login";break;
        case AttributsUtilisateurs::PASSWORD->value : return "Mot de Passe";break;
    }
}




?>