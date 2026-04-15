<?php
require_once("ChampInterface.php");

class ChampGroupeFin implements ChampInterface {
    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {
        return '</div></div>';
    }
}
?>