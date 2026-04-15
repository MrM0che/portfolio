function cocherToutesLesCases() {
    // Sélectionne toutes les checkboxes à l'intérieur du formulaire d'export
    const checkbox = document.querySelectorAll('#formExport input[type="checkbox"]');

    checkbox.forEach(box => {
        box.checked = true;
    });
}

function decocherToutesLesCases() {
    // Désélectionne toutes les checkboxes à l'intérieur du formulaire d'export
    const checkbox = document.querySelectorAll('#formExport input[type="checkbox"]');

    checkbox.forEach(box => {
        box.checked = false;
    });
}