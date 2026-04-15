<?php
require_once("ChampInterface.php");

class ChampTexte_ implements ChampInterface {

    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {
        $texte = '<div class="mb-0 fs-2 fw-bold"> ' . htmlspecialchars($titre) . ' </div>';
        if ($placeholder != "") {
        $texte .= '<div class="mb-0 fs-5 ms-2">' . htmlspecialchars($placeholder) . '</div>';
        }
        return $texte;
    }
}
?>