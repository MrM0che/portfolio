<?php
require_once("ChampInterface.php");

class ChampRadio implements ChampInterface {
    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {

        $pdo = connexionPDO::connectBD();

        $options = getOption($id, $pdo);

        $texte = '
        <label class="form-label fw-bold">' . htmlspecialchars($titre);
        if ($obligatoire == 1) {
            $texte .= '<span class="rouge">*</span>';
        }
        $texte .= '</label>
        <div class="form-check">';

        foreach ($options as $valeur => $option) {
            $texte = $texte.'<input class="form-check-input" type="radio" name="'.$id.'" value="'.$valeur.'" id="'.$valeur.$id.'"';
            if ($valeur == $info) {
                $texte = $texte.' checked';
            }
            if ($obligatoire == 1) {
                $texte = $texte.' required';
            }
            $texte = $texte.'>';
            $texte = $texte
                .'<label class="form-check-label" for="'.$valeur.$id.'">
                        ' . htmlspecialchars($option) . '
                    </label><br>';
        }

        $texte = $texte.'</div>';

        return $texte;
    }
}
?>