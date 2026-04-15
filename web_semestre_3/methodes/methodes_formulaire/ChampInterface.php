<?php
    interface ChampInterface {
        /** Le rendu en html du champ */
        public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string;
    }
?>
