function commande(nomCommande, argument = null) {

    if (nomCommande === 'formatBlock' && argument === '<h3>') {
        let formatActuel = document.queryCommandValue('formatBlock');

        if (formatActuel === 'h3') {
            argument = '<p>';
        }
    }

    if (nomCommande === 'removeFormat') {
        document.execCommand('removeFormat', false, null);
        document.execCommand('formatBlock', false, '<p>');
    } else {
        document.execCommand(nomCommande, false, argument);
    }

    document.getElementById('mentionLegal').focus();
}

document.addEventListener('DOMContentLoaded', function() {

    const formulaire = document.getElementById('formAsso');

    if (formulaire) {
        formulaire.addEventListener('submit', function(e) {

            const editeur = document.getElementById('mentionLegal');
            const inputCache = document.getElementById('inputCacheMentions');

            if (editeur && inputCache) {
                inputCache.value = editeur.innerHTML;
            }
        });
    }
});