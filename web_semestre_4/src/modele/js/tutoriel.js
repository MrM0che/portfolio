document.addEventListener("DOMContentLoaded", function() {
    const etapes = [
        {
            selecteur: null,
            titre: "Bienvenue sur votre association grâce à WeMember !",
            texte: "Bienvenue dans votre espace de gestion de l'association. Laissez-nous vous présenter les fonctionnalités principales en quelques secondes."
        },
        {
            selecteur: 'a[href="./accueil.php"]',
            titre: "L'Accueil",
            texte: "Ici, vous retrouverez la page principale de votre site. Page sur laquelle les nouveaux et anciens membres vont arriver lors de leur connexion"
        },
        {
            selecteur: 'a[href="./profil.php"]',
            titre: "Votre Profil",
            texte: "Gérez vos informations personnelles, changez votre mot de passe et vos préférences ici."
        },
        {
            selecteur: 'a[href="administration.php"]',
            titre: "Administration",
            texte: "L'espace réservé aux administrateurs et aux membres du bureau pour gérer les membres, leurs informations et leurs rôles."
        },
        {
            selecteur: 'a[href="./personalisationSite.php"]',
            titre: "Association",
            texte: "C'est la page actuelle ! Modifiez le logo, les couleurs et les textes publics de votre site."
        },
        {
            selecteur: 'a[href="./persoFormulaire.php"]',
            titre: "Formulaire",
            texte: "Vous pouvez éditer dans cette page le formulaire que vos futurs membres devront remplirs afin de s'inscrire dans votre association"
        }
    ];

    // Vérifier si le tuto a déjà été vu
    if (localStorage.getItem('tuto_termine') === 'true') {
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

        if (info.selecteur) {
            elementCible = document.querySelector(info.selecteur);
            if (!elementCible) {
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

        localStorage.setItem('tuto_termine', 'true');
    }

    setTimeout(() => {
        afficherEtape(0);
    }, 1000);
});