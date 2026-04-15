<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Builder Pro - Version PHP</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js" defer></script>
    <script src="../JS/FormulaireInscription.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../CSS/styleFormulaireInscription.css" rel="stylesheet">
</head>
<body>

<div id="topbar">
    <div class="d-flex align-items-center">
        <i class="fas fa-shapes me-2"></i> <strong>FormBuilder Pro</strong>
    </div>
    <div>
        <button class="btn btn-sm btn-toolbar-custom" onclick="exportJSON()"><i class="fas fa-file-export me-1"></i> Exporter JSON</button>
        <button class="btn btn-sm btn-toolbar-custom" onclick="openImportModal()"><i class="fas fa-file-import me-1"></i> Importer JSON</button>

        <button class="btn btn-sm btn-success ms-2" onclick="submitToPhpPreview()"><i class="fas fa-eye me-1"></i> Prévisualiser (PHP)</button>
    </div>
</div>

<div id="editor-container">
    <div id="toolbox">
        <div class="toolbox-header">Outils</div>
        <div class="toolbox-content">
            <div class="toolbox-item draggable-source" data-type="group" style="border-left: 3px solid #6c757d;"><i class="fas fa-object-group"></i> Groupe / Section</div>
            <div class="toolbox-item draggable-source" data-type="text"><i class="fas fa-font"></i> Texte / Titre</div>
            <div class="toolbox-item draggable-source" data-type="input"><i class="fas fa-keyboard"></i> Champ Texte</div>
            <div class="toolbox-item draggable-source" data-type="checkbox"><i class="fas fa-check-square"></i> Checkbox (Liste)</div>
            <div class="toolbox-item draggable-source" data-type="radio"><i class="fas fa-dot-circle"></i> Boutons Radio</div>
            <div class="toolbox-item draggable-source" data-type="select"><i class="fas fa-list"></i> Liste Déroulante</div>
            <div class="toolbox-item draggable-source" data-type="file"><i class="fas fa-file-upload"></i> Fichier (1 Mo)</div>
        </div>
    </div>

    <div id="canvas-wrapper">
        <div id="col-indicators"></div>
        <div id="canvas"></div>

        <button id="btn-add-height" class="btn btn-outline-secondary btn-sm mt-3 mb-5" style="width: 200px;">
            <i class="fas fa-arrow-down me-2"></i> Ajouter des lignes
        </button>
    </div>

    <div id="properties-panel">
        <div class="props-header">Propriétés</div>
        <div class="props-content" id="prop-content">
            <p class="text-muted text-center mt-4">Sélectionnez un élément</p>
        </div>
        <div class="p-3 border-top bg-light" id="delete-zone" style="display:none;">
            <button class="btn btn-outline-danger w-100 btn-sm" id="btn-delete"><i class="fas fa-trash"></i> Supprimer</button>
        </div>
    </div>
</div>

<div class="modal fade" id="jsonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="jsonModalTitle">JSON Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <textarea id="jsonOutput" class="form-control" rows="10" style="font-family: monospace; font-size: 12px;"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="btn-import-action" style="display:none;" onclick="executeImport()">Importer</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="ModelPreviewFormulaire" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title"><i class="fas fa-eye text-success me-2"></i>Prévisualisation via PHP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="background-color: #f8f9fa; min-height: 500px; padding:0;">
                <iframe name="preview_frame" style="width:100%; height: 500px; border:none;"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Retour</button>
            </div>
        </div>
    </div>
</div>

<form id="hidden-preview-form" action="../methodes/model/ModelPreviewFormulaire.php" method="post" target="preview_frame" style="display:none;">
    <input type="hidden" name="json_data" id="hidden-json-input">
</form>
</body>
</html>