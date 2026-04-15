function preparerSuppression(id, nomComplet) {
    // Cible l'input caché qui servira à l'action PHP
    const inputId = document.getElementById('idMembreInput');
    // Cible le texte de confirmation pour l'affichage
    const spanNom = document.getElementById('nomMembreASupprimer');

    if (inputId && spanNom) {
        inputId.value = id;
        spanNom.textContent = nomComplet;
    }
}