<?php
header("Content-type: text/css; charset: UTF-8");

require("../modele/php/configBd.php");
require("../modele/php/recuperationDonnees.php");
require_once("../modele/php/modelePersonalisationSite.php");

try {
    $pdo = connexion();
    $info = recupererDonneSite($pdo)->fetch();
} catch (Exception $e) {
    exit();
}

$c_primaire1 = $info['couleur_principale1'] ?? '#0055FF';
$c_primaire2 = $info['couleur_principale2'] ?? '#0044CC';
$c_primaire3 = $info['couleur_principale3'] ?? '#e6ecfb';

$c_secondaire1 = $info['couleur_secondaire1'] ?? '#0F172A';
$c_secondaire2 = $info['couleur_secondaire2'] ?? '#475569';
$c_secondaire3 = $info['couleur_secondaire3'] ?? '#FFFFFF';

?>

:root {
    --couleur-primaire: <?php echo $c_primaire1; ?>;
    --couleur-primaire-fonce: <?php echo $c_primaire2; ?>;
    --couleur-fond-page: <?php echo $c_primaire3; ?>;

    --texte-titre: <?php echo $c_secondaire1; ?>;
    --texte-corps: <?php echo $c_secondaire2; ?>;
    --couleur-secondaire-custom: <?php echo $c_secondaire3; ?>;

    --couleur-primaire-transparente: <?php echo $c_primaire1 . '33'; ?>;
    --couleur-primaire-fond-grille: <?php echo $c_primaire1 . '1A'; ?>;
}
