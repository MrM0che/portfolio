/**
 * Synchronise les inputs color et text pour les couleurs
 */
function synchroniserCouleurs(inputCouleur, inputTexte) {
    if (inputCouleur && inputTexte) {
        // Synchroniser le color picker avec le champ texte
        inputCouleur.addEventListener('input', function () {
            inputTexte.value = this.value.toUpperCase();
        });

        // Synchroniser le champ texte avec le color picker
        inputTexte.addEventListener('input', function () {
            const value = this.value.trim();
            if (/^#[0-9A-Fa-f]{6}$/.test(value)) {
                inputCouleur.value = value.toUpperCase();
                this.style.borderColor = ''; // Enlever l'erreur si présente
            } else if (value !== '') {
                this.style.borderColor = 'red'; // Indiquer une erreur
            }
        });

        // Formater automatiquement en majuscules et ajouter # si oublié
        inputTexte.addEventListener('blur', function () {
            let value = this.value.trim();

            if (value && !value.startsWith('#')) {
                value = '#' + value;
            }

            value = value.toUpperCase();

            if (value && /^#[0-9A-Fa-f]{6}$/.test(value)) {
                this.value = value;
                inputCouleur.value = value;
                this.style.borderColor = '';
            } else if (value !== '' && value !== '#') {
                this.style.borderColor = 'red';
            }
        });
    }
}

function affichageCouleursInput1() {
    for (let i = 1; i <= 3; i++) {
        const inputCouleurPrincipale = document.getElementById(`couleurPrincipale${i}`);
        const inputCouleurPrincipaleText = document.getElementById(`couleurPrincipale${i}Text`);
        const inputCouleurSecondaire = document.getElementById(`couleurSecondaire${i}`);
        const inputCouleurSecondaireText = document.getElementById(`couleurSecondaire${i}Text`);

        synchroniserCouleurs(inputCouleurPrincipale, inputCouleurPrincipaleText);
        synchroniserCouleurs(inputCouleurSecondaire, inputCouleurSecondaireText);
    }
}


/**
 * Prévisualise l'image sélectionnée avant l'upload
 */
function previewImage() {
    const input = document.getElementById('imageUpload');

    if (input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];

            if (file && file.type.startsWith('image/')) {
                if (file.size > 1048576) {
                    alert('Le fichier est trop volumineux. Taille maximum : 1Mo');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    const parentDiv = input.closest('.col-md-12');
                    let previewDiv = parentDiv.querySelector('.preview-container');

                    if (!previewDiv) {
                        // Conteneur de prévisualisation
                        previewDiv = document.createElement('div');
                        previewDiv.className = 'preview-container mb-2';

                        const img = document.createElement('img');
                        img.id = 'preview-image';
                        img.style.maxWidth = '200px';
                        img.style.height = 'auto';
                        img.style.borderRadius = '8px';
                        img.style.border = '2px solid #ddd';

                        previewDiv.appendChild(img);

                        // Insérer avant la zone drag-drop
                        const dragZone = parentDiv.querySelector('.drag-drop-zone');
                        dragZone.parentNode.insertBefore(previewDiv, dragZone);
                    }

                    // Mettre à jour l'image
                    const img = previewDiv.querySelector('img');
                    img.src = e.target.result;
                };

                reader.readAsDataURL(file);
            } else if (file) {
                alert('Veuillez sélectionner une image (JPG, PNG ou GIF)');
                this.value = '';
            }
        });
    }
}

/**
 * Initialisation au chargement de la page
 */
document.addEventListener('DOMContentLoaded', function() {
    affichageCouleursInput1();
    previewImage();

    console.log('Script de personnalisation chargé avec succès');
});