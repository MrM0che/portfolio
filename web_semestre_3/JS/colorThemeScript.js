/*Initialisation*/
const rootElement = document.documentElement;
// On sélectionne tous les inputs de type radio qui ont la classe .color-radio
const mainColorInputs = document.getElementsByName("main");
const baseColorInputs = document.getElementsByName("base");




// On ajoute un écouteur sur CHAQUE bouton radio de couleur
mainColorInputs.forEach(input => {
    input.addEventListener('change',updateMainColor);
});
baseColorInputs.forEach(input => {
    input.addEventListener('change',updateBaseColor);
});

/*appels initiaux*/
initColor();


/*Fonctions*/
function initColor(){
    if(window.localStorage.getItem("main")!=null){
        document.documentElement.style.setProperty("--mainColor", window.localStorage.getItem("main"));
    }
    if(window.localStorage.getItem("base")!=null){
        document.documentElement.style.setProperty("--baseColor", window.localStorage.getItem("base"));
    }
}


/**
 * Fonction qui définie la variable mainColor en valeur (hexcode) de l'element appelant
 */
function updateMainColor(event) {
    console.log('updateMainColor Called');
    window.localStorage.setItem("main",event.target.value);
    initColor();
}
/**
 * Fonction qui définie la variable baseColor en valeur (hexcode) de l'element appelant
 */
function updateBaseColor(event) {
    console.log('updateBaseColor Called');
    window.localStorage.setItem("base",event.target.value);
    initColor();
}