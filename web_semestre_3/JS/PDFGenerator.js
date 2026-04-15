const btnPdf = document.getElementById('btn-pdf');

btnPdf.addEventListener('click',generatePDF);

function generatePDF() {
        // 1. On récupère le code HTML de la div
        const contenu = document.getElementById('toPDF').innerHTML;

        // 2. On stocke le contenu original de la page
        const originalBody = document.body.innerHTML;

        // 3. On remplace TOUTE la page par seulement la div
        document.body.innerHTML = contenu;

        // 4. On lance l'impression
        window.print();

        // 5. IMPORTANT : On recharge la page après l'impression.
        document.body.innerHTML = originalBody;
    }

