<?php
// Fichier : methodes/model/ModelPreviewFormulaire.php

define('COL_WIDTH', 80);

function renderSingleItemHTML($item) {
    $props = $item['props'];

    // Récupération des propriétés
    $align = isset($props['textAlign']) ? $props['textAlign'] : 'text-start';
    $labelAlign = isset($props['labelAlign']) ? $props['labelAlign'] : 'text-start';
    $placeholder = isset($props['placeholder']) ? $props['placeholder'] : '';
    $label = isset($props['label']) ? $props['label'] : '';

    // Le type spécifique (date, email...) sauvegardé en BDD
    $inputType = isset($props['inputType']) ? $props['inputType'] : 'text';

    // Gestion de l'obligatoire
    $requiredStar = (isset($props['required']) && $props['required']) ? '<span class="text-danger">*</span>' : '';
    $requiredAttr = (isset($props['required']) && $props['required']) ? 'required' : '';

    // Gestion de la lecture seule
    $isReadOnly = (isset($props['readOnly']) && $props['readOnly']);

    // Attributs HTML : readonly pour les inputs, disabled pour les selects
    $readOnlyAttr = $isReadOnly ? 'readonly' : '';
    $disabledAttr = $isReadOnly ? 'disabled' : '';
    $readOnlyClass = $isReadOnly ? 'bg-light text-muted' : '';

    $h = $item['h'];
    $style = "min-height: {$h}px;";

    $html = '';

    switch ($item['type']) {
        case 'text':
            $html = "<div class=\"form-group\" style=\"{$style}\">
                        <h5 class=\"{$labelAlign}\">{$label}</h5>
                        <p class=\"text-muted {$align}\">{$placeholder}</p>
                     </div>";
            break;

        case 'input':
            // On injecte le bon type (date, number, password...)
            $html = "<div class=\"form-group\" style=\"{$style}\">
                        <label class=\"form-label {$labelAlign}\">{$label} {$requiredStar}</label>
                        <input type=\"{$inputType}\" 
                               class=\"form-input {$align} {$readOnlyClass}\" 
                               placeholder=\"{$placeholder}\" 
                               {$requiredAttr} 
                               {$readOnlyAttr}>
                     </div>";
            break;

        case 'select':
            $options = explode(',', isset($props['options']) ? $props['options'] : '');
            $optsHtml = '';
            foreach ($options as $o) {
                $optsHtml .= "<option>" . trim($o) . "</option>";
            }
            $html = "<div class=\"form-group\" style=\"{$style}\">
                        <label class=\"form-label {$labelAlign}\">{$label} {$requiredStar}</label>
                        <select class=\"form-select {$align}\" {$requiredAttr} {$disabledAttr}>
                            {$optsHtml}
                        </select>
                     </div>";
            break;

        case 'checkbox':
            $options = explode(',', isset($props['options']) ? $props['options'] : '');
            $checks = '';
            foreach ($options as $opt) {
                $val = trim($opt);
                $checks .= "<div class=\"form-check\">
                                <input class=\"form-check-input\" type=\"checkbox\" value=\"{$val}\" {$disabledAttr}>
                                <label>{$val}</label>
                            </div>";
            }
            $html = "<div class=\"form-group\" style=\"{$style}; justify-content: flex-start;\">
                        <label class=\"form-label {$labelAlign}\">{$label} {$requiredStar}</label>
                        <div class=\"{$align}\">{$checks}</div>
                     </div>";
            break;

        case 'radio':
            $options = explode(',', isset($props['options']) ? $props['options'] : '');
            $groupName = 'radio_preview_' . $item['id'];
            $radios = '';
            foreach ($options as $opt) {
                $val = trim($opt);
                $radios .= "<div class=\"form-check\">
                                <input class=\"form-check-input\" type=\"radio\" name=\"{$groupName}\" value=\"{$val}\" {$disabledAttr}>
                                <label>{$val}</label>
                            </div>";
            }
            $html = "<div class=\"form-group\" style=\"{$style}; justify-content: flex-start;\">
                        <label class=\"form-label {$labelAlign}\">{$label} {$requiredStar}</label>
                        <div class=\"{$align}\">{$radios}</div>
                     </div>";
            break;

        case 'file':
            $html = "<div class=\"form-group\" style=\"{$style}\">
                        <label class=\"form-label {$labelAlign}\">{$label} {$requiredStar}</label>
                        <input type=\"file\" class=\"form-input\" {$requiredAttr} {$disabledAttr}>
                        <div class=\"text-muted {$align} small\">Taille maximale : 1 Mo</div>
                     </div>";
            break;

        case 'button':
            $html = "<div class=\"{$align}\" style=\"margin-top: auto;\">
                        <button class=\"btn btn-primary\" {$disabledAttr}>{$label}</button>
                     </div>";
            break;
    }
    return $html;
}

function renderListToHTML($itemList) {
    $remainingItems = $itemList;
    $html = '';
    while (!empty($remainingItems)) {
        $anchor = array_values($remainingItems)[0];
        $rowY = $anchor['y'];
        $rowStarters = array_filter($remainingItems, function($i) use ($rowY) { return abs($i['y'] - $rowY) < 5; });
        $maxBottom = 0;
        foreach ($rowStarters as $i) {
            $bottom = $i['y'] + $i['h'];
            if ($bottom > $maxBottom) $maxBottom = $bottom;
        }
        $bandItems = array_filter($remainingItems, function($i) use ($rowY, $maxBottom) {
            return $i['y'] >= ($rowY - 5) && ($i['y'] + $i['h']) <= ($maxBottom + 5);
        });
        if (empty($bandItems)) { array_shift($remainingItems); continue; }

        $cols = [];
        foreach ($bandItems as $item) {
            $xKey = (string)$item['x'];
            if (!isset($cols[$xKey])) $cols[$xKey] = [];
            $cols[$xKey][] = $item;
        }
        ksort($cols);

        $html .= '<div class="grid-row">';
        $currentGridColumn = 0;
        foreach ($cols as $xKey => $colGroup) {
            usort($colGroup, function($a, $b) { return $a['y'] - $b['y']; });
            $xPos = intval($xKey);
            $startColIndex = round($xPos / COL_WIDTH);
            $w = $colGroup[0]['w'];
            $colSpan = round($w / COL_WIDTH);
            if ($colSpan < 1) $colSpan = 1;
            if ($colSpan > 12) $colSpan = 12;
            $offset = $startColIndex - $currentGridColumn;
            $classString = "grid-col-{$colSpan}";
            if ($offset > 0) $classString .= " grid-offset-{$offset}";

            $html .= "<div class=\"{$classString}\">";
            if (count($colGroup) > 1) {
                foreach ($colGroup as $item) {
                    $renderedItem = renderAnyItem($item);
                    $html .= "<div style=\"margin-bottom: 15px;\">{$renderedItem}</div>";
                }
            } else {
                $html .= renderAnyItem($colGroup[0]);
            }
            $html .= "</div>";
            $currentGridColumn = $startColIndex + $colSpan;
        }
        $html .= '</div>';
        $processedIds = array_column($bandItems, 'id');
        $remainingItems = array_filter($remainingItems, function($i) use ($processedIds) { return !in_array($i['id'], $processedIds); });
    }
    return $html;
}

function renderAnyItem($item) {
    if ($item['type'] === 'group') {
        $props = $item['props'];
        $showBorder = isset($props['showBorder']) ? $props['showBorder'] : true;
        $borderColor = $showBorder ? (isset($props['borderColor']) ? $props['borderColor'] : '#000') : 'transparent';
        $borderWidth = $showBorder ? (isset($props['borderWidth']) ? $props['borderWidth'] : 1) . 'px' : '0';
        $borderStyle = $showBorder ? 'solid' : 'none';
        $groupHtml = "<div class=\"card\" style=\"border: {$borderWidth} {$borderStyle} {$borderColor};\">";
        if (!empty($props['label'])) { $groupHtml .= "<div class=\"card-header\">{$props['label']}</div>"; }
        $groupHtml .= "<div class=\"card-body\">";
        if (!empty($item['children'])) { $groupHtml .= renderListToHTML($item['children']); }
        $groupHtml .= "</div></div>";
        return $groupHtml;
    } else { return renderSingleItemHTML($item); }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aperçu Final</title>
    <link rel="stylesheet" href="../../CSS/stylePreview.css">
</head>
<body>
<div class="container">
    <h2>Prévisualisation du Formulaire</h2>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['json_data'])) {
        $rawData = json_decode($_POST['json_data'], true);
        $items = isset($rawData['items']) ? $rawData['items'] : (is_array($rawData) ? $rawData : []);

        if (!empty($items)) {
            $groups = array_filter($items, function($i) { return $i['type'] === 'group'; });
            $freeAtoms = array_filter($items, function($i) { return $i['type'] !== 'group'; });
            $renderTree = [];

            foreach ($groups as $group) {
                $groupObj = $group;
                $groupObj['children'] = [];
                $groupRight = $group['x'] + $group['w'];
                $groupBottom = $group['y'] + $group['h'];
                $children = [];
                foreach ($freeAtoms as $key => $atom) {
                    if ($atom['x'] >= ($group['x'] - 5) && ($atom['x'] + $atom['w']) <= ($groupRight + 5) && $atom['y'] >= ($group['y'] - 5) && ($atom['y'] + $atom['h']) <= ($groupBottom + 5)) {
                        $children[] = $atom;
                        unset($freeAtoms[$key]);
                    }
                }
                $relativeChildren = array_map(function($child) use ($group) {
                    $child['x'] = $child['x'] - $group['x'];
                    $child['y'] = $child['y'] - $group['y'];
                    return $child;
                }, $children);
                usort($relativeChildren, function($a, $b) { return ($a['y'] - $b['y']) ?: ($a['x'] - $b['x']); });
                $groupObj['children'] = $relativeChildren;
                $renderTree[] = $groupObj;
            }
            $renderTree = array_merge($renderTree, $freeAtoms);
            usort($renderTree, function($a, $b) { return ($a['y'] - $b['y']) ?: ($a['x'] - $b['x']); });

            echo "<form>" . renderListToHTML($renderTree) . "</form>";
        } else { echo '<div class="text-center">Aucun élément à afficher.</div>'; }
    } else { echo '<div class="text-center">En attente de données JSON (POST).</div>'; }
    ?>
</div>
</body>
</html>