<?php
require_once("ChampInterface.php");

class ChampCheckbox implements ChampInterface {
    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {

        $pdo = connexionPDO::connectBD();

        $options = getOption($id, $pdo);

        $infos = explode(",", $info);

        $texte = '
        <label class="form-label fw-bold">' . htmlspecialchars($titre);
        $texte .= '</label>
        <div class="form-check">';

        foreach ($options as $valeur => $option) {
            $requis = "";
            $texte = $texte
                    .'<input class="form-check-input colorBackground colorOutline" type="checkbox" name="checkbox'.$valeur."_".$id.'" value="'.$valeur.'" id="'.$valeur.$id.'"';
            foreach ($infos as $info) {
                if ($valeur == $info) {
                    $requis = " checked";
                }
            }
            $texte .= $requis.'>
                    <label class="form-check-label" for="'.$valeur.$id.'">
                        ' . htmlspecialchars($option) . '
                    </label><br>';
        }

        $texte = $texte.'</div>';

        return $texte;
    }
}
?>