<?php
enum StatutUser: int{
    case TOUT_UTILISATEUR = 0;
    case ADHERENT = 1;
    case MEMBRE_BUREAU = 2;
    case ADMIN = 3;

    static function valueToString (int $statut) : string {

         switch ($statut) {
            default : return "Tout Membre";
            case 1 :  return "Adhérent";
            case 2 :  return "Membre du bureau";
            case 3 :  return "Administrateur";
        }
    }

    static function stringToValue (string $statut) : int {
        switch ($statut) {
            case "adhérent":
                return statutUser::ADHERENT->value;
            case "membre du bureau":
                return statutUser::MEMBRE_BUREAU->value;
            case "administrateur":
                return statutUser::ADMIN->value;
            default:
                return statutUser::TOUT_UTILISATEUR->value;
        }
    }
}
?>
