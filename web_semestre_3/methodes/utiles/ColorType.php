<?php

enum ColorType : string
{
    case MAIN_1 = 'm1';
    case MAIN_2 = 'm2';
    case MAIN_3 = 'm3';
    case BASE_1 = 'b1';
    case BASE_2 = 'b2';
    case BASE_3 = 'b3';

    static function getFullName(ColorType $colorType)
    {
        switch($colorType){
            case ColorType::MAIN_1 : return 'Couleur Principale N°1';
            case ColorType::MAIN_2 : return 'Couleur Principale N°2';
            case ColorType::MAIN_3 : return 'Couleur Principale N°3';
            case ColorType::BASE_1 : return 'Couleur Secondaire N°1';
            case ColorType::BASE_2 : return 'Couleur Secondaire N°2';
            case ColorType::BASE_3 : return 'Couleur Secondaire N°3';
        }
    }

}



?>