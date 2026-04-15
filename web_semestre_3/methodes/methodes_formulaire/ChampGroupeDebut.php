<?php
require_once("ChampInterface.php");

class ChampGroupeDebut implements ChampInterface {

    public function renderHtml(int $id, string $placeholder, string $titre, int $obligatoire, $info, $active = 0): string {
        $separateur = !empty($placeholder) ? ' - ' : '';

        $texte = '
        <div class="card mb-2 shadow-sm colorOutline colorBackground">
            
            <div class="card-header colorStandard d-flex align-items-center">
                <div class="mb-0 fs-6 fw-bold">' . htmlspecialchars($titre) . '</div>
                <span class="mb-0 fs-6 ms-2">' . $separateur . htmlspecialchars($placeholder) . '</span>
            </div>';
        $texte .= '<div class="card-body bg-transparent">';
        if (!empty($info)) {
            $texte .= '<div>
                <img class="card-img-top img-fluid" src="' . htmlspecialchars($info) . '" alt="' . htmlspecialchars($titre) . '">
            </div>';
        }
        return $texte;
    }
}
?>