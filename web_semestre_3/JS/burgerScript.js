function ajusterMenuLateral() {
    const header = document.getElementById('mainHeader');
    const menu = document.getElementById('menuLateral');
    
    if (header && menu) {
        // 1. Calcul précis de la hauteur du header
        const hauteurHeader = header.offsetHeight;
        
        // 2. Application au menu
        // Le menu commence exactement sous le header
        menu.style.top = hauteurHeader + 'px';
        
        // La hauteur du menu remplit le reste de l'écran
        menu.style.height = `calc(100vh - ${hauteurHeader}px)`;
    }
}

const lesFormulaires = document.getElementsByClassName("supprimerAdherent");
for(let formulaire of lesFormulaires) {
    formulaire.addEventListener("submit", function(e) {
        let supprimer = confirm("êtes vous sure de vouloir supprimer cet adhérents");
        console.log(supprimer);
        if (!supprimer) {
            e.preventDefault();
        }
    });
}


// Écouteurs d'événements pour garantir l'ajustement à tout moment
window.addEventListener('load', ajusterMenuLateral);   // Au chargement
window.addEventListener('resize', ajusterMenuLateral); // Au redimensionnement (rotation mobile)



// Sécurité supplémentaire à l'ouverture du menu
const menuLateral = document.getElementById('menuLateral');
if (menuLateral) {
    menuLateral.addEventListener('show.bs.offcanvas', ajusterMenuLateral);
}

/*coloration de l'onglet association dans l'accordeon*/
const associationAccordeon = document.getElementById("accordionHeader");
const accordionButton = document.getElementById("accordionButton");
var isAccordionOpen = false;

const pagesInAssociationTab = [];
pagesInAssociationTab.push(
    "GestionAssosiation.php"
    /*ajouter ci dessous les autres pages sous l'onglet asso (l'accordéon) dans le menuburger*/
)




var fileName = location.href.split("/").slice(-1)[0];/*nom du fichier*/
//console.log("current page : ".fileName);

if(fileName === "GestionAssosiation.php"){
    window.addEventListener('load', colorAccordion);
    accordionButton.addEventListener('click', switchColorAccordion);
}


function colorAccordion(){
    associationAccordeon.classList.add("colorBackground");
}

function switchColorAccordion(){
    if(isAccordionOpen){
        associationAccordeon.classList.add("colorBackground");
    } else {
        associationAccordeon.classList.remove("colorBackground");
    }
    isAccordionOpen = !isAccordionOpen

}
