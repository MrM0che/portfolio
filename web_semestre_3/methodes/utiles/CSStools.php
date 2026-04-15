<?php
    require "ColorType.php";

    /**
     * assigne les couleurs de l'administrateur dans couleurs.csv
     * @param $couleurs tableau clé-valeur des couleurs.
     *                  l'ordre d'affectation est Main 1,2,3 puis Base 1,2,3.
     * @return void
     * @throws Exception
     */
    function regenCSS($couleurs) {
        // ... (Génération du contenu $contenuCSS identique à votre code) ...
        $contenuCSS = "/* Fichier généré automatiquement */\n";

        $contenuCSS .= "
            :root{
                --mainColor1: {$couleurs[ColorType::MAIN_1->value]};
                --mainColor2: {$couleurs[ColorType::MAIN_2->value]};
                --mainColor3: {$couleurs[ColorType::MAIN_3->value]};
            
                --baseColor1: {$couleurs[ColorType::BASE_1->value]};
                --baseColor2: {$couleurs[ColorType::BASE_2->value]};
                --baseColor3: {$couleurs[ColorType::BASE_3->value]};
            
            }";




        // TENTATIVE DE CORRECTION DU NIVEAU :
        $racine = dirname(__DIR__, 2);

        $dossierCible = $racine . "/CSS";
        $fichierCible = $dossierCible . "/couleurs.css";


        // --- DIAGNOSTIC DES ERREURS ---
        // 1. Vérifier si le dossier CSS est trouvé via ce chemin
        if (!is_dir($dossierCible)) {
            // Cette erreur s'affiche si le chemin calculé est mauvais
            throw new Exception("Chemin introuvable : Le dossier n'existe pas à l'endroit : " . $dossierCible);
        }

        // 2. Vérifier si on a le droit d'écrire dedans
        if (!is_writable($dossierCible)) {
            throw new Exception("Permissions refusées : Impossible d'écrire dans le dossier : " . $dossierCible);
        }

        // 3. Tentative d'écriture
        if (file_put_contents($fichierCible, $contenuCSS) === false) {
            // Erreur générique si les deux tests précédents passent mais que ça échoue quand même
            throw new Exception("Erreur inconnue lors de l'écriture sur : " . $fichierCible);
        }
    }

/**
 * @return string[] contenant les codes hexadecimaux des couleurs utilisés par l'association
 *      dans l'ordre suivant:
 *              'mainColor1'
 *              'mainColor2'
 *              'mainColor3'
 *              'baseColor1'
 *              'baseColor2'
 *              'baseColor3'
 */
function getColorsHexCodes() {
    // 1. Chemin du fichier (Adapté à ta structure methodes/model -> Racine)
    $fichierCible = dirname(__DIR__, 2) . "/CSS/couleurs.css";

    // 2. Valeurs par défaut (Sécurité)
    $couleurs = array(
        ColorType::MAIN_1->value  => '3FB5D4', // Valeur par défaut si fichier vide
        ColorType::MAIN_2->value  => 'FF8800',
        ColorType::MAIN_3->value  => '206312',

        ColorType::BASE_1->value  => '000000',
        ColorType::BASE_2->value  => 'ffffff',
        ColorType::BASE_3->value  => 'a3a3a3'
    );



    if (!file_exists($fichierCible)) {
        return $couleurs;
    }

    //Lecture du fichier
    $contenu = file_get_contents($fichierCible);

    // On découpe le texte à chaque fois qu'on trouve un hexcode "#"
    $morceaux = explode('#', $contenu);

    //le premier morceau est ignoré, les autres contiennent le nom d'une couleur utilisé
    if (count($morceaux) >= 7) { //Extraction du nom de la couleur utilisé

        //Ordre d'écriture dans regenererFichierCSS : mainColor 1,2,3 puis baseColor 1,2 et 3
        $couleurs[ColorType::MAIN_1->value] = '#'.substr($morceaux[1], 0, 6);
        $couleurs[ColorType::MAIN_2->value] = '#'.substr($morceaux[2], 0, 6);
        $couleurs[ColorType::MAIN_3->value] = '#'.substr($morceaux[3], 0, 6);
        $couleurs[ColorType::BASE_1->value] = '#'.substr($morceaux[4], 0, 6);
        $couleurs[ColorType::BASE_2->value] = '#'.substr($morceaux[5], 0, 6);
        $couleurs[ColorType::BASE_3->value] = '#'.substr($morceaux[6], 0, 6);
    }

    return $couleurs;
}

/**
 * Affiche automatiquement les radios boutons pour les couleurs principales.
 */
function printMainColorSelector() {

    $listeCouleurs = getColorsHexCodes();
    unset($listeCouleurs[ColorType::BASE_1->value]);
    unset($listeCouleurs[ColorType::BASE_2->value]);
    unset($listeCouleurs[ColorType::BASE_3->value]);

    foreach ($listeCouleurs as $key => $hexCode) {

        // ID unique pour le DOM
        $idUnique = 'opt-' . $key;

        echo '<input type="radio" ';
        echo 'id="' . $idUnique . '" ';
        echo 'name="main" ';
        echo 'value="' . $hexCode . '" ';
        echo 'class="color-radio" ';
        echo '>' . "\n";

        echo '<label for="' . $idUnique . '" ';
        echo 'class="color-swatch color-' . $key . '" ';
        echo 'title="' . ColorType::getFullName(ColorType::from($key)) . '">';
        echo '</label>' . "\n";
    }
}

/**
 * Affiche automatiquement les radios boutons pour les couleurs principales.
 */
function printBaseColorSelector() {

    $listeCouleurs = getColorsHexCodes();

    unset($listeCouleurs[ColorType::MAIN_1->value]);
    unset($listeCouleurs[ColorType::MAIN_2->value]);
    unset($listeCouleurs[ColorType::MAIN_3->value]);

    foreach ($listeCouleurs as $key => $hexCode) {

        // ID unique pour le DOM
        $idUnique = 'opt-' . $key;

        echo '<input type="radio" ';
        echo 'id="' . $idUnique . '" ';
        echo 'name="base" ';
        echo 'value="' . $hexCode . '" ';
        echo 'class="color-radio" ';
        echo '>' . "\n";

        echo '<label for="' . $idUnique . '" ';
        echo 'class="color-swatch color-' . $key . '" ';
        echo 'title="' . ColorType::getFullName(ColorType::from($key)) . '">';
        echo '</label>' . "\n";
    }
}


function printMainColorSetter() {
    $actualColors = getColorsHexCodes();
    echo '
        <input type="color" name="'.ColorType::MAIN_1->value.'" value="'.$actualColors[ColorType::MAIN_1->value].'">
        <input type="color" name="'.ColorType::MAIN_2->value.'" value="'.$actualColors[ColorType::MAIN_2->value].'">
        <input type="color" name="'.ColorType::MAIN_3->value.'" value="'.$actualColors[ColorType::MAIN_3->value].'">
    ';

}

function printBaseColorSetter() {
    $actualColors = getColorsHexCodes();
    echo '
        <input type="color" name="'.ColorType::BASE_1->value.'" value="'.$actualColors[ColorType::BASE_1->value].'">
        <input type="color" name="'.ColorType::BASE_2->value.'" value="'.$actualColors[ColorType::BASE_2->value].'">
        <input type="color" name="'.ColorType::BASE_3->value.'" value="'.$actualColors[ColorType::BASE_3->value].'">
    ';

}



?>