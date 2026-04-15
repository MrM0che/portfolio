<?php
require_once("ChampInterface.php");

class ChampSelect implements ChampInterface {
    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {

        $pdo = connexionPDO::connectBD();

        $options = getOption($id, $pdo);

        $texte = '
        <label class="form-label fw-bold">' . htmlspecialchars($titre);
        if ($obligatoire == 1) {
            $texte .= '<span class="rouge">*</span>';
        }
        $texte .= '</label>
        <div class="form-check">
        <select name="'.$id.'" class="form-select colorBackground colorOutline"';
        if ($obligatoire == 1) {
            $texte .= ' required';
        }
        $texte .= '>';

        foreach ($options as $valeur => $option) {
            if ($valeur == $info) {
                $texte = $texte . '<option value="' . $valeur . '" selected>' . $option . '</option>';
            } else {
                $texte = $texte . '<option value="' . $valeur . '">' . $option . '</option>';
            }
        }

        $texte = $texte.'</select></div>';

        return $texte;
    }
}
?>