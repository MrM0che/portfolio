document.addEventListener("DOMContentLoaded", function() {
    const etapes = [
        {
            selecteur: null,
            titre: "Fiche détaillée du membre",
            texte: "Bienvenue dans l'espace de gestion d'un membre. Faisons le tour des actions possibles."
        },
        {
            selecteur: '.text-end .badge',
            titre: "Statut du dossier",
            texte: "Vérifiez en un coup d'œil si le dossier du membre est complet et validé, ou s'il manque des éléments."
        },
        {
            selecteur: '.col-lg-4 .cadre:first-child',
            titre: "Informations générales",
            texte: "Retrouvez ici les coordonnées, le rôle et les informations de contact rapide du membre."
        },
        {
            selecteur: 'button[data-bs-target="#modalModifier"]',
            titre: "Édition",
            texte: "Cliquez ici pour corriger le nom, l'email, le téléphone ou changer le rôle du membre."
        },
        {
            selecteur: 'button[data-bs-target="#modalMdp"]',
            titre: "Sécurité",
            texte: "Si le membre a oublié son mot de passe, vous pouvez en générer un nouveau ici."
        },
        {
            selecteur: '#auto-validation',
            titre: "Validation",
            texte: "Ce dossier est le votre, vous ne pouvez donc pas le valider vous même. Les autres dossiers peuvent être validés une fois tous les documents sont vérifiés, ce bouton permet d'approuver définitivement le dossier."
        },
        {
            selecteur: '#dossier-incomplet',
            titre: "Validation",
            texte: "Une fois tous les documents vérifiés, ce bouton permet d'approuver définitivement le dossier."
        },
        {
            selecteur: 'button[data-bs-target="#modalValiderDossier"]',
            titre: "Validation",
            texte: "Une fois tous les documents vérifiés, ce bouton permet d'approuver définitivement le dossier."
        },
        {
            selecteur: 'button[data-bs-target="#modalSupprimerDossier"]',
            titre: "Zone de danger",
            texte: "Permet de supprimer définitivement le membre et toutes ses données associées."
        },
        {
            selecteur: '.col-lg-8 .cadre',
            titre: "Contenu du dossier",
            texte: "C'est ici que vous pouvez consulter les documents fournis, vérifier les champs du formulaire et valider ou refuser les pièces jointes."
        }
    ];

    const CLE_MEMOIRE = 'tuto_details';

    // Vérifier si le tuto a déjà été vu
    if (localStorage.getItem(CLE_MEMOIRE) === 'true') {
        return;
    }

    let etapeCourante = 0;

    // Création des éléments HTML dynamiquement
    const overlay = document.createElement('div');
    overlay.id = 'tuto-overlay';
    document.body.appendChild(overlay);

    const bulle = document.createElement('div');
    bulle.id = 'tuto-bulle';
    document.body.appendChild(bulle);

    function afficherEtape(index) {
        if (index >= etapes.length) {
            finirTuto();
            return;
        }

        const info = etapes[index];
        let elementCible = null;

        // Si on a un sélecteur, on cherche l'élément
        if (info.selecteur) {
            elementCible = document.querySelector(info.selecteur);
            // Si l'élément n'existe pas sur la page (ex: bouton valider absent), on passe au suivant
            if (!elementCible || elementCible.offsetParent === null) {
                afficherEtape(index + 1);
                return;
            }
        }

        etapeCourante = index;

        // Mise en place du contenu
        let htmlContent = `
            <h4>${info.titre}</h4>
            <p>${info.texte}</p>
            <div class="tuto-actions">
                <button class="btn-tuto-skip" id="btn-skip">Passer</button>
                <button class="btn-tuto-next" id="btn-next">${index === etapes.length - 1 ? 'Terminer' : 'Ok, suivant'}</button>
            </div>
        `;
        bulle.innerHTML = htmlContent;

        overlay.style.display = 'block';
        setTimeout(() => overlay.classList.add('active'), 10);

        document.querySelectorAll('.tuto-highlight').forEach(el => el.classList.remove('tuto-highlight'));

        bulle.style.display = 'block';

        if (elementCible) {
            elementCible.classList.add('tuto-highlight');
            elementCible.scrollIntoView({behavior: "smooth", block: "center"});

            const rect = elementCible.getBoundingClientRect();
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            let topPos = rect.bottom + scrollTop + 15;
            let leftPos = rect.left;

            if (leftPos + 320 > window.innerWidth) {
                leftPos = window.innerWidth - 340;
            }

            bulle.style.top = topPos + 'px';
            bulle.style.left = leftPos + 'px';
            bulle.style.transform = 'translate(0, 0)';
        } else {
            bulle.style.top = '15%';
            bulle.style.left = '50%';
            bulle.style.transform = 'translate(-50%, -50%)';
        }

        document.getElementById('btn-next').onclick = function() {
            afficherEtape(etapeCourante + 1);
        };
        document.getElementById('btn-skip').onclick = function() {
            finirTuto();
        };
    }

    function finirTuto() {
        overlay.classList.remove('active');
        bulle.style.display = 'none';
        document.querySelectorAll('.tuto-highlight').forEach(el => el.classList.remove('tuto-highlight'));

        setTimeout(() => {
            overlay.style.display = 'none';
        }, 300);

        localStorage.setItem(CLE_MEMOIRE, 'true');
    }

    // Lancer le tuto
    setTimeout(() => {
        afficherEtape(0);
    }, 700);
});