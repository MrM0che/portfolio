<?php
require_once("ChampInterface.php");

class ChampFile implements ChampInterface {

    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {

        $texte =  '<label class="form-label fw-bold">' . htmlspecialchars($titre);
        if ($obligatoire == 1) {
            $texte .= '<span class="rouge">*</span>';
        }

        $texte .= '</label>
        <div class="mb-3">';
        if ($info == "") {
            $texte .= "vous n'avez pas encore déposer ce fichier";
        } else {
            $texte .= 'vous avez deja déposé ce fichier';
        }
        $texte .= '<label for="' . $id . '" class="form-label">' . htmlspecialchars($placeholder) . '</label>
            <input class="form-control colorBackground colorOutline" type="file" id="' . $id . '" name="'.$id.'"';
        if ($obligatoire == 1 && $info == null) {
            $texte .= ' required';
        }
        $texte .= '>
        </div>';
        // accept=".pdf,.jpg,.png"
        return $texte;
    }
}
?>