<?php
require_once("ChampInterface.php");

class ChampDate implements ChampInterface {

    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {
        $texte = '<label class="form-label fw-bold">' . htmlspecialchars($titre);
        if ($obligatoire == 1) {
            $texte .= '<span class="rouge">*</span>';
        }
        $texte .= '</label>
        <input type="date" class="form-control colorBackground colorOutline" name="'.$id.'" value="'.htmlspecialchars($info).'"';
        if ($obligatoire == 1) {
            $texte .= ' required';
        }
        $texte .= '>';
        return $texte;
    }
}
?>