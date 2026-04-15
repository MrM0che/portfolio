<?php
require_once("ChampInterface.php");

class ChampEmail implements ChampInterface {

    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {

        $texte = '<label class="form-label fw-bold">' . htmlspecialchars($titre);
        if ($obligatoire == 1) {
            $texte .= '<span class="rouge">*</span>';
        }
        $texte .= '</label>
        <input type="email" class="form-control colorBackground colorOutline" name="'.$id.'" placeholder="' . htmlspecialchars($placeholder) . '" value="'.htmlspecialchars($info).'"';
        if ($obligatoire == 1) {
            $texte .= ' required';
        }
        if ($active == 1) {
            $texte .= ' disabled';
        }
        $texte .= '>';
        return $texte;
    }
}
?>