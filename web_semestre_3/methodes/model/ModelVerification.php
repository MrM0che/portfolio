<?php
    function verifLongeur($identite, $longueurAttendu){
        if ($identite != "" && strlen($identite) <= $longueurAttendu){
            return true;
        }
        return false;
    }

    function verifLogin($login, $longueurAttendu){
        if (strlen($login) <= $longueurAttendu){
            return true;
        }
        return false;
    }

    function verifMotDePasse($mdp,$longueurMinAttendu, $longueurAttendu){
        if ($mdp != "" && $longueurMinAttendu <= strlen($mdp) && strlen($mdp)<= $longueurAttendu && preg_match("#^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).+$#", $mdp)){
            return true;
        }
        return false;
    }
    function verifTel($tel){
        if ($tel != "" && preg_match("#^[0-9]{10}$#", $tel)){
            return true;
        }
        return false;
    }


    function verifMail($mail){
        if ($mail != "" && filter_var($mail, FILTER_VALIDATE_EMAIL) && verifLongeur($mail, 30)) {
            return true;
        }
        return false;
    }

    function verifCodePostal($cp){
        if ($cp != "" && preg_match("/^(?:0[1-9]|[1-8]\d|9[0-8])\d{3}$/", $cp)){
            return true;
        }
        return false;
    }

?>
