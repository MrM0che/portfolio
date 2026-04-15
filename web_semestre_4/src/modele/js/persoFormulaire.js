document.addEventListener("DOMContentLoaded", () => {

    const conteneurPrincipal = document.getElementById('sidebar');

    if (conteneurPrincipal) {
        conteneurPrincipal.addEventListener('change', function(event) {
            if (event.target.classList.contains('check-obligation')) {
                console.log("Switch détecté : ", event.target.id);

                toggleObligation(event.target.id, event.target.checked);
            }
        });
    }

    // GESTION RESPONSIVE DE LA SIDEBAR

    const sidebar = document.getElementById('sidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const openSidebarBtn = document.getElementById('openSidebar');

    if (sidebar && closeSidebarBtn && openSidebarBtn) {

        // Ouvrir (sur mobile)
        openSidebarBtn.addEventListener('click', () => {
            sidebar.classList.add('mobile-open');
            openSidebarBtn.style.display = 'none';
        });

        // Fermer (sur mobile)
        closeSidebarBtn.addEventListener('click', () => {
            sidebar.classList.remove('mobile-open');
            openSidebarBtn.style.display = 'block';
        });
    }


    // GESTION DES CHECKBOXES
    const checkboxes = document.querySelectorAll('.form-check-input');

    checkboxes.forEach(checkbox => {
        if (!checkbox.id) return;

        let blocId = "";
        let isObligation = false;

        if (checkbox.id.startsWith("oblig_")) {
            let simpleId = checkbox.id.replace("oblig_", "");
            blocId = "bloc_" + simpleId;
            isObligation = true;
        } else {
            blocId = "bloc_" + checkbox.id;
        }

        const bloc = document.getElementById(blocId);

        if (bloc) {
            // GESTION DE L'OBLIGATION
            if (isObligation) {
                const inputCible = bloc.querySelector('input, select, textarea');
                const labelCible = bloc.querySelector('label');

                if (inputCible) {
                    toggleObligation(checkbox.id,checkbox.checked);
                    checkbox.addEventListener("change", toggleObligation);
                }
            }
            // GESTION DE LA VISIBILITÉ
            else {
                const toggleVisibility = () => {
                    if (checkbox.checked) {
                        bloc.classList.remove('d-none');
                        bloc.style.display = "";
                    } else {
                        bloc.classList.add('d-none');
                        bloc.style.display = "none";
                    }

                    const divReq = document.getElementById("div_obligation_" + checkbox.id);

                    if (divReq) {
                        if (checkbox.checked) {
                            divReq.classList.remove('d-none');
                        } else {
                            divReq.classList.add('d-none');
                            const chkReq = divReq.querySelector('input');
                            if (chkReq && chkReq.checked) {
                                chkReq.checked = false;
                                chkReq.dispatchEvent(new Event('change'));
                            }
                        }
                    }
                };

                toggleVisibility();
                checkbox.addEventListener("change", toggleVisibility);
            }
        } else {
            console.log(`Attention : Aucun bloc trouvé avec l'ID "${blocId}" pour la checkbox "${checkbox.id}"`);
        }
    });

    function toggleObligation(checkboxId, isChecked) {
        let fieldId = "";

        if (checkboxId.startsWith('oblig_')) {
            fieldId = checkboxId.replace('oblig_', '');
        } else {
            // Cas de sécurité
            fieldId = checkboxId;
        }

        // On cherche la div visuelle correspondante
        const formDiv = document.getElementById('bloc_' + fieldId);

        if (formDiv) {
            const inputElement = formDiv.querySelector('input, textarea, select');
            const labelElement = formDiv.querySelector('label');

            if (inputElement && labelElement) {
                const etoileExistante = labelElement.querySelector('.marqueur-obligatoire');
                if (isChecked) {
                    inputElement.setAttribute('required', 'required');
                    const span = document.createElement('span');
                    const etoile = "*";
                    span.className = 'text-danger marqueur-obligatoire';
                    span.innerHTML = " " + etoile;
                    labelElement.appendChild(span);
                } else {
                    inputElement.removeAttribute('required');
                    // SI DÉCOCHÉ : On doit retirer l'étoile
                    if (etoileExistante) {
                        etoileExistante.remove();
                    }
                }
            }
        }
    }





    // AJOUT DE CHAMP PERSONNALISÉ

    const btnAjouter = document.getElementById('btnAjouterChamp');

    if (btnAjouter) {
        btnAjouter.addEventListener('click', () => {
            const labelVal = document.getElementById('nouveauLabel').value.trim();
            const typeVal = document.getElementById('nouveauType').value;
            const rubriqueSelect = document.getElementById('selectRubrique');
            const etoile = "*";
            const rubriqueId = rubriqueSelect ? rubriqueSelect.value : 'autres';

            if (labelVal === "") {
                alert("Veuillez donner un nom au champ.");
                return;
            }

            if (typeVal === 'file') {
                const nbActuel = document.querySelectorAll('input[type="file"]').length;
                if (nbActuel >= 10) {
                    alert("Vous ne pouvez pas ajouter plus de 10 champs de fichiers.");
                    return;
                }
            }

            const newId = 'custom_' + Date.now();



            // CRÉATION DANS LA SIDEBAR
            const sidebarGroup = document.getElementById(`sidebar_group_${rubriqueId}`);
            if (sidebarGroup) {
                const div = document.createElement('div');
                div.className = "d-flex align-items-center justify-content-between sidebar-item sidebar-item-global";
                div.id = `div_chk_${newId}`;
                div.setAttribute('data-field-id', newId);
                div.setAttribute('data-type', typeVal);

                div.innerHTML = `
                    <div class="form-check text-truncate">
                        <input class="form-check-input" type="checkbox" id="${newId}" checked>
                        <label class="form-check-label text-truncate" for="${newId}">${labelVal}</label>
                        <button type="button" class="btn-icon edit"
                                onclick="renommerChamp(this)">
                            <i class="fa fa-pencil"></i>
                        </button>
                    </div>
                    <div>
                        <select class="form-select form-select-sm select-position-global"></select>
                    </div>
                `;

                sidebarGroup.appendChild(div);
            }

            // CRÉATION DANS LE FORMULAIRE (VISUEL)
            const formRow = document.getElementById(`row_rubrique_${rubriqueId}`);
            if (formRow) {
                const divCol = document.createElement('div');
                const colClass = (typeVal === 'textarea' || typeVal === 'file') ? 'col-md-12' : 'col-md-6';
                divCol.className = `${colClass} mb-3`;
                divCol.id = `bloc_${newId}`;


                if(typeVal === 'checkbox') {
                    const optionsStr = prompt("Si vous voulez une liste entrez les options de la liste séparé par une virgule (ex: Option 1,Option 2,Option 3) :");
                    let optionsHtml = "";
                    if (optionsStr && optionsStr.trim() !== "") {
                        const optionsArr = optionsStr.split(',');
                        optionsArr.forEach(opt => {
                            const optTrim = opt.trim(); // Enlève les espaces inutiles autour
                            if(optTrim !== "") {
                                optionsHtml += `
                                    <input type="${typeVal}" class="form-check-input">
                                    <label class="form-label">
                                        ${optTrim}  
                                    </label>
                                `;
                            }
                        });
                    }
                    if (optionsHtml === "") {
                        divCol.innerHTML = `
                             <input type="checkbox" class="form-check-input">
                             <label class="form-label">
                                ${labelVal} <span class="text-danger marqueur-obligatoire">${etoile}</span>
                             </label>                             
                        `;
                    } else {
                        divCol.innerHTML = `
                             <label class="form-label">
                                ${labelVal} <span class="text-danger marqueur-obligatoire">${etoile}</span>
                             </label><br>
                             ${optionsHtml}
                        `;
                    }

                } else if (typeVal === 'textarea') {
                    divCol.innerHTML = `                         
                         <label class="form-label">
                            ${labelVal} <span class="text-danger marqueur-obligatoire">${etoile}</span>
                         </label>
                         <textarea cols="auto" class="form-control"></textarea> 
                    `;
                } else if (typeVal === 'select') {
                    const optionsStr = prompt("Entrez les options de la liste séparées par une virgule (ex: Option 1,Option 2,Option 3) :");
                    let optionsHtml = "";
                    if (optionsStr && optionsStr.trim() !== "") {
                        const optionsArr = optionsStr.split(',');
                        optionsArr.forEach(opt => {
                            const optTrim = opt.trim();
                            if(optTrim !== "") {
                                optionsHtml += `<option value="${optTrim}">${optTrim}</option>`;
                            }
                        });
                    } else {
                        optionsHtml = `<option value="">-- Aucune option définie --</option>`;
                    }
                    divCol.innerHTML = `
                        <label class="form-label">
                            ${labelVal} <span class="text-danger marqueur-obligatoire">${etoile}</span>
                        </label>  <br>
                        <select id="select_${labelVal}"> 
                            ${optionsHtml}
                        </select>   
                    `;
                } else if (typeVal === 'radio') {
                    const optionsStr = prompt("Si vous voulez une liste entrez les options de la liste séparé par une virgule (ex: Option 1,Option 2,etc) :");
                    let optionsHtml = "";
                    if (optionsStr && optionsStr.trim() !== "") {
                        const optionsArr = optionsStr.split(',');
                        optionsArr.forEach(opt => {
                            const optTrim = opt.trim();
                            if(optTrim !== "") {
                                optionsHtml += `
                                    <input type="${typeVal}" class="form-check-input" value="${optTrim}" name="radio_${labelVal}">
                                    <label class="form-label">
                                        ${optTrim}  
                                    </label>
                                `;
                            }
                        });
                    }
                    if (optionsHtml === "") {
                        divCol.innerHTML = `       
                         <input type="${typeVal}" class="form-check-input" value="${labelVal}" name="radio">
                         <label class="form-label">
                            ${labelVal} <span class="text-danger marqueur-obligatoire">${etoile}</span>
                         </label>
                    `;
                    } else {
                        divCol.innerHTML = `
                             <label class="form-label">
                                ${labelVal} <span class="text-danger marqueur-obligatoire">${etoile}</span>
                             </label><br>
                             ${optionsHtml}
                        `;
                    }
                } else {
                    divCol.innerHTML = `
                         <label class="form-label">
                            ${labelVal} <span class="text-danger marqueur-obligatoire">${etoile}</span>
                         </label>
                         <input type="${typeVal}" class="form-control">
                    `;
                }



                formRow.appendChild(divCol);

                divCol.scrollIntoView({behavior: "smooth", block: "center"});
                divCol.style.backgroundColor = "#d1e7dd";
                setTimeout(() => divCol.style.backgroundColor = "transparent", 800);
            }

            document.getElementById('nouveauLabel').value = "";
            updateAllPositions();

            // CRÉATION LISTE OBLIGATION (BAS) - C'EST LA PARTIE QUI MANQUAIT !
            const obligGroup = document.getElementById(`obligation_group_${rubriqueId}`);
            if (obligGroup) {
                const divOblig = document.createElement('div');
                divOblig.className = "form-check switch-obligatoire";
                divOblig.id = `div_oblig_${newId}`;

                divOblig.innerHTML = `
                    <input class="form-check-input check-obligation" type="checkbox" 
                           id="oblig_${newId}">
                    <label class="form-check-label text-truncate" for="oblig_${newId}">
                        ${labelVal}
                    </label>
                `;
                obligGroup.appendChild(divOblig);
            }

            const checkOblig = document.getElementById(`oblig_${newId}`);
            const isOblig = checkOblig ? checkOblig.checked : false;

            const checkObligId = checkOblig.id


            if (checkOblig) {
                toggleObligation(checkObligId, isOblig);
            }

            document.getElementById('nouveauLabel').value = "";
            updateAllPositions();
        });
    }


    // GESTION DE LA HAUTEUR DE LA SIDEBAR (Anti-chevauchement Footer)
    function ajusterHauteurSidebar() {
        const sidebar = document.getElementById('sidebar');
        const footer = document.querySelector('footer');

        // Sécurité : si un des éléments n'existe pas, on arrête
        if (!sidebar || !footer) return;

        if (window.innerWidth < 768) {
            sidebar.style.bottom = "0";
            return;
        }

        // On calcule la position du footer par rapport à la fenêtre visible
        const footerRect = footer.getBoundingClientRect();
        const hauteurFenetre = window.innerHeight;

        // Si le haut du footer est visible dans la fenêtre (footerRect.top < hauteurFenetre)
        if (footerRect.top < hauteurFenetre) {
            // On calcule de combien le footer dépasse
            const hauteurFooterVisible = hauteurFenetre - footerRect.top;

            // On remonte le bas de la sidebar d'autant
            sidebar.style.bottom = `${hauteurFooterVisible}px`;
        } else {
            sidebar.style.bottom = "0";
        }
    }
    // On écoute le scroll et le redimensionnement
    window.addEventListener('scroll', ajusterHauteurSidebar);
    window.addEventListener('resize', ajusterHauteurSidebar);


    // GESTION DU CHANGEMENT DE POSITION (GLOBAL / INTER-RUBRIQUES)

    document.body.addEventListener('change', function(e) {

        if (e.target && e.target.classList.contains('select-position-global')) {

            const select = e.target;
            const targetPos = parseInt(select.value);


            const itemToMove = select.closest('.sidebar-item-global');

            const allItems = Array.from(document.querySelectorAll('.sidebar-item-global'));

            let targetItem = allItems[targetPos - 1];

            const idObligatoire = "div_oblig_" + targetItem.id.replace("div_chk_","");
            const itemObligatoire = document.getElementById(idObligatoire);
            const idObligatoireToMove = "div_oblig_" + itemToMove.id.replace("div_chk_","");
            const itemObligatoireToMove = document.getElementById(idObligatoireToMove);

            if (targetPos > allItems.length) {
                targetItem = null;
            }

            // ---  DÉPLACEMENT DANS LA SIDEBAR ---
            if (targetItem) {
                targetItem.parentNode.insertBefore(itemToMove, targetItem);
            } else {
                const allGroups = document.querySelectorAll('.rubrique-container-sidebar');
                const lastGroup = allGroups[allGroups.length - 1];
                lastGroup.appendChild(itemToMove);
            }

            console.log(itemObligatoire);
            console.log(itemObligatoireToMove);

            // ---  DÉPLACEMENT DANS LA SIDEBAR OBIGATION ---
            if (itemObligatoire) {
                itemObligatoire.parentNode.insertBefore(itemObligatoireToMove, itemObligatoire);
            } else {
                const allGroups = document.querySelectorAll('.rubrique-container-sidebar');
                const lastGroup = allGroups[allGroups.length - 1];
                console.log(lastGroup);
                lastGroup.appendChild(itemObligatoireToMove);
            }

            const fieldId = itemToMove.getAttribute('data-field-id');
            const blocToMove = document.getElementById('bloc_' + fieldId);

            if (blocToMove) {
                const newOrderedItems = document.querySelectorAll('.sidebar-item-global');

                let nextSidebarItem = itemToMove.nextElementSibling;

                if (!nextSidebarItem) {
                    const parentGroup = itemToMove.parentNode;
                    let nextGroup = parentGroup.nextElementSibling;

                    while (nextGroup && !nextGroup.classList.contains('rubrique-container-sidebar')) {
                        nextGroup = nextGroup.nextElementSibling;
                    }
                    if (nextGroup) {
                        nextSidebarItem = nextGroup.firstElementChild;
                    }
                }

                if (nextSidebarItem) {
                    const nextFieldId = nextSidebarItem.getAttribute('data-field-id');
                    const nextBloc = document.getElementById('bloc_' + nextFieldId);

                    if (nextBloc && nextBloc.parentNode) {
                        nextBloc.parentNode.insertBefore(blocToMove, nextBloc);
                    }
                } else {
                    const rows = document.querySelectorAll('.rubrique-display .row');
                    const lastRow = rows[rows.length - 1];
                    lastRow.appendChild(blocToMove);
                }
            }

            const finalOrderItems = document.querySelectorAll('.sidebar-item-global');
            finalOrderItems.forEach((itm, index) => {
                const sel = itm.querySelector('.select-position-global');
                if (sel) sel.value = index + 1;
            });
        }
    });

    // --- FONCTIONS UTILITAIRES ---

    // Cette fonction recalcule les numéros 1, 2, 3... pour
    function updateAllPositions() {
        const allItems = document.querySelectorAll('.sidebar-item-global');
        const total = allItems.length;

        allItems.forEach((item, idx) => {
            const select = item.querySelector('.select-position-global');
            if (select) {
                select.innerHTML = '';
                for(let i=1; i<=total; i++) {
                    const opt = document.createElement('option');
                    opt.value = i;
                    opt.text = i;
                    // idx commence à 0, donc position = idx + 1
                    if (i === (idx + 1)) opt.selected = true;
                    select.appendChild(opt);
                }
            }
        });
    }

    // GESTION DES CHECKBOXES

    document.body.addEventListener('change', function(e) {

        const checkbox = e.target;

        if (!checkbox.classList.contains('form-check-input')) return;

        if (!checkbox.id) return;

        let blocId = "";
        let simpleId = "";

        if (checkbox.id.startsWith("oblig_")) {
            simpleId = checkbox.id.replace("oblig_", "");
            blocId = "bloc_" + simpleId;
        } else {
            simpleId = checkbox.id;
            blocId = "bloc_" + simpleId;

            const bloc = document.getElementById(blocId);

            if (bloc) {
                if (!checkbox.checked) {
                    bloc.style.display = "none";
                } else {
                    bloc.style.display = "";
                }
            }


        }
    });

    function recupererTexteUniquement(element) {
        let texteDirect = "";

        element.childNodes.forEach(function(node) {
            // Si c'est un noeud TEXTE (Type 3)
            if (node.nodeType === 3) {
                texteDirect += node.textContent;
            }
        });

        return texteDirect.trim();
    }

    //  SAUVEGARDE LE FORMULAIRE EN BASE DE DONNEES

    const btnSauvegarder = document.getElementById('btnSauvegarder');
    const formConfig = document.getElementById('formConfig');

    if (btnSauvegarder && formConfig) {

        btnSauvegarder.addEventListener('click', function(e) {
            e.preventDefault();

            const config = [];
            let positionGlobale = 1;

            const items = document.querySelectorAll('.sidebar-item-global');

            items.forEach(item => {
                const checkbox = item.querySelector('.form-check-input');

                if (checkbox && checkbox.checked) {
                    const fieldId = item.getAttribute('data-field-id');
                    const type = item.getAttribute('data-type') || 'text';
                    const label = item.querySelector('label').innerText;
                    let options = null;
                    const blocItemId = "bloc_" + item.id.replace("div_chk_","");
                    const blocItem = document.getElementById(blocItemId);

                    if (type === "select") {
                        const optionsAll = blocItem.querySelectorAll('option');
                        options = Array.from(optionsAll).map(opt => opt.value).join(',');
                    }
                    if (type === "radio") {
                        options = "";
                        const optionsAll = blocItem.querySelectorAll('input[type="radio"]');
                        optionsAll.forEach(option => {
                            options += option.value + ",";
                        });
                        options = options.slice(0, -1);
                    }
                    if (type === "checkbox") {
                        options = "";
                        const optionsAll = blocItem.querySelectorAll('input[type="checkbox"]');
                        options = Array.from(optionsAll).map(checkbox => {
                            const label = checkbox.nextElementSibling;
                            return label ? label.innerText.trim() : "";
                        }).join(',');
                    }


                    const checkOblig = document.querySelector(`#oblig_${fieldId}`);
                    const isOblig = checkOblig ? checkOblig.checked : false;

                    const parentGroup = item.closest('.rubrique-container-sidebar');

                    let rubriqueCode = 'general';
                    if (parentGroup && parentGroup.id) {
                        rubriqueCode = parentGroup.id.replace('sidebar_group_', '');
                    }

                    let idRubriqueTitre = "sidebar_titre_" + rubriqueCode;


                    if (idRubriqueTitre.startsWith("sidebar_titre_custom_")) {
                    }

                    const divRubrique = document.getElementById(idRubriqueTitre);

                    const descriptionParagraphe = "description_rubrique_" + rubriqueCode;
                    const divDescription = document.getElementById(descriptionParagraphe);

                    const description = divDescription.innerText;

                    let champCode = blocItem.id.replace("bloc_champ_","");

                    if (blocItem.id.startsWith("bloc_custom_")) {
                        champCode = blocItem.id.replace("bloc_custom_","");
                    }

                    const texte = recupererTexteUniquement(divRubrique);

                    config.push({
                        label: label,
                        type: type,
                        options: options,
                        obligatoire: isOblig,
                        position: positionGlobale,
                        code_rubrique: rubriqueCode,
                        code_champ: champCode,
                        titre_rubrique: texte,
                        description: description
                    });
                    positionGlobale++;
                }
            });

            let nomFormulaire = prompt("Veuillez donner un nom à votre formulaire :", "Formulaire d'adhésion");

            if (nomFormulaire === null) {
                console.log("Annulation par l'utilisateur.");
                return; // On arrête tout
            }

            if (nomFormulaire.trim() === "") {
                nomFormulaire = "Formulaire sans nom";
            }

            const inputJson = document.getElementById('hidden_json_input');
            const inputNom = document.getElementById('hidden_nom_formulaire');

            if(inputJson) inputJson.value = JSON.stringify(config);
            if(inputNom) inputNom.value = nomFormulaire;

            formConfig.submit();
        });
    } else {
        console.error("ERREUR CRITIQUE : Bouton 'btnSauvegarder' ou Formulaire 'formConfig' introuvable !");
        console.log("Bouton trouvé ?", btnSauvegarder);
        console.log("Formulaire trouvé ?", formConfig);
    }

    // AJOUTER UNE NOUVELLE RUBRIQUE

    const btnAjouterRubrique = document.getElementById('btnAjouterRubrique');
    const selectRubriqueAjout = document.getElementById('selectRubrique');

    if (btnAjouterRubrique) {
        btnAjouterRubrique.addEventListener('click', () => {

            const sidebarContainer = document.getElementById('zone_sidebar_rubriques');
            const visualContainer = document.getElementById('zone_visuel_rubriques');

            // SÉCURITÉ
            if (!sidebarContainer) {
                alert("Erreur critique : Impossible de trouver la zone 'zone_sidebar_rubriques' dans le HTML.");
                return;
            }

            // Demander le nom
            const nomRubrique = prompt("Nom de la nouvelle rubrique (ex: Documents à fournir) :");
            if (!nomRubrique || nomRubrique.trim() === "") return;

            // Créer des IDs uniques
            const idUnique = "custom_" + Date.now();
            const idSidebar = "sidebar_group_" + idUnique;
            const idVisuel = "row_rubrique_" + idUnique;

            // CRÉATION DANS LA SIDEBAR
            const divSidebar = document.createElement('div');
            divSidebar.className = "mt-2 mb-1 px-2 fw-bold text-uppercase small text-muted";
            divSidebar.id = `sidebar_titre_${idUnique}`;

            divSidebar.innerHTML = `
                ${nomRubrique}
                <button type="button" class="btn-icon edit"
                        onclick="ajouterDescriptionRubrique(this)">
                    <i class="fa fa-pencil"></i>
                </button>
                <button type="button" class="btn-icon delete"
                        onclick="tenterSuppressionRubrique('${idUnique}')">
                    <i class="fa fa-trash"></i>
                </button>
                <div id="${idSidebar}" class="rubrique-container-sidebar">                  
                </div>               
            `;

            sidebarContainer.appendChild(divSidebar);


            // CRÉATION DANS LE VISUEL (Si la zone existe)
            if (visualContainer) {
                const divVisuel = document.createElement('div');
                divVisuel.className = "mb-5 rubrique-display";
                divVisuel.id = "rubrique_display_" + idUnique;
                divVisuel.innerHTML = `
                    <h4 class="mb-4 text-primary border-bottom pb-2">${nomRubrique}</h4>
                     <p class="text-muted fst-italic mb-4 description-rubrique" id="description_rubrique_${idUnique}">
                        Vous pouvez modifier la description en cliquant sur le crayon à côté de la rubrique
                     </p>
                    <div class="row" id="${idVisuel}">
                        </div>
                `;

                // On essaie d'insérer avant le formulaire caché (pour l'esthétique)
                const formConfig = document.getElementById('formConfig');
                if(formConfig && visualContainer.contains(formConfig)) {
                    visualContainer.insertBefore(divVisuel, formConfig);
                } else {
                    visualContainer.appendChild(divVisuel);
                }
            } else {
                console.warn("Attention : 'zone_visuel_rubriques' introuvable, l'aperçu ne sera pas ajouté.");
            }

            // METTRE À JOUR LE SELECT (Pour ajouter des champs dedans)
            if (selectRubriqueAjout) {
                const option = document.createElement('option');
                option.value = idUnique;
                option.innerText = nomRubrique;
                selectRubriqueAjout.appendChild(option);
                selectRubriqueAjout.value = idUnique; // Sélectionner auto
            }

            // CRÉATION DANS LA SIDEBAR (Liste des obligations/champs)
            const sidebarListObligation = document.getElementById('liste-obligatoires');

            if (sidebarListObligation) {
                const divTitreSidebar = document.createElement('div');

                // On donne un ID pour pouvoir le supprimer plus tard si besoin
                divTitreSidebar.id = `obligation_group_${idUnique}`;

                // Style pour que ça ressemble à une séparation de rubrique
                divTitreSidebar.className = "mb-3";
                divTitreSidebar.innerHTML = `
                    <strong class="text-muted small text-uppercase">${nomRubrique}</strong>
                `;

                // On ajoute ce titre à la fin de la liste
                sidebarListObligation.appendChild(divTitreSidebar);
            }
        });
    }

    // TÉLÉCHARGEMENT DU FORMULAIRE EN PDF
    const btnTelechargerPDF = document.getElementById('btnTelechargerPDF');
    if (btnTelechargerPDF) {
        btnTelechargerPDF.addEventListener('click', function() {
            console.log('DEBUG: btnTelechargerPDF click');

            // Sauvegarder l'état actuel du corps de la page
            const body = document.body;
            const originalOverflow = body.style.overflow;

            // Masquer tous les éléments indésirables avant l'impression
            const elementsToHide = [
                '.navbar',
                '.sidebar',
                '#openSidebar',
                'footer',
                '.btn-main',
                '#btnSauvegarder',
                '#btnTelechargerPDF',
                '#importExport',
                '.alert',
                'input[type="file"]'
            ];

            elementsToHide.forEach(selector => {
                document.querySelectorAll(selector).forEach(el => {
                    el.classList.add('d-print-none');
                });
            });

            // Lancer l'impression
            window.print();

            // Restaurer l'état original après l'impression
            setTimeout(() => {
                elementsToHide.forEach(selector => {
                    document.querySelectorAll(selector).forEach(el => {
                        el.classList.remove('d-print-none');
                    });
                });
                body.style.overflow = originalOverflow;
            }, 1000);
        });
    }
});

// --- FONCTION DE SUPPRESSION  ---
function tenterSuppressionRubrique(idRubrique) {

    const divIdRubirque = "row_rubrique_" + idRubrique;
    const containerChamps = document.getElementById(divIdRubirque);

    if (!containerChamps) {
        console.error("Erreur : Impossible de trouver la rubrique avec l'ID " + idRubrique);
        return;
    }

    // VÉRIFICATION DE SÉCURITÉ
    if (containerChamps.children.length > 0) {
        alert("⚠️ Impossible de supprimer cette rubrique !\n\nElle contient encore des champs. Veuillez les supprimer ou les déplacer avant.");
        return;
    }

    // DEMANDE DE CONFIRMATION
    if (confirm("Voulez-vous vraiment supprimer cette rubrique vide ?")) {


        const blocVisuel = containerChamps.closest('.rubrique-display');
        if (blocVisuel) {
            blocVisuel.remove();
        }


        const sidebarTitre = document.getElementById(`sidebar_titre_${idRubrique}`);
        const sidebarGroupe = document.getElementById(`sidebar_group_${idRubrique}`);
        const sidebarObligationGroupe = document.getElementById(`obligation_group_${idRubrique}`);
        if (sidebarTitre) {
            sidebarTitre.remove();
            sidebarGroupe.remove();
            sidebarObligationGroupe.remove();
        }

        // SUPPRESSION DANS LE SELECT
        const selectRubrique = document.getElementById('selectRubrique');
        if (selectRubrique) {
            const option = selectRubrique.querySelector(`option[value="${idRubrique}"]`);
            if (option) {
                option.remove();
            }
            selectRubrique.selectedIndex = 0;
        }
    }
}

// --- FONCTION DE RENOMMAGE ---
function renommerChamp(bouton) {
    const headerChamp = bouton.closest('.d-flex');


    const idChamp = headerChamp.id.replace("div_chk_", "");


    const leLabelTitre = headerChamp.querySelector('label');
    const lInputTitre = headerChamp.querySelector('input');
    console.log(headerChamp);
    console.log(leLabelTitre);


    const ancienNom = leLabelTitre.innerText;


    let nouveauNom = prompt("Renommer le champ :", ancienNom);

    if (nouveauNom === null || nouveauNom.trim() === "") {
        console.error("Le nom que vous voulez définir est vide !");
        return;
    }

    headerChamp.setAttribute("data-field-id", nouveauNom);

    if (leLabelTitre) {
        leLabelTitre.htmlFor = nouveauNom;
        leLabelTitre.innerText = nouveauNom;
    }

    if (lInputTitre) {
        lInputTitre.id = nouveauNom;
    }

    const sidebarId = headerChamp.id;

    const sidebarChamp = document.getElementById(sidebarId);

    if (sidebarChamp) {
        sidebarChamp.id = "div_chk_" + nouveauNom;
    }

    const blocIdChamp = "bloc_" + idChamp;

    const blocChamp = document.getElementById(blocIdChamp);

    if (blocChamp) {
        blocChamp.id = "bloc_" + nouveauNom;

        const leLabel = blocChamp.querySelector('label');

        if (leLabel) {
            leLabel.innerText = nouveauNom;
        }
    }

    const idObligChamp = "div_oblig_" + idChamp;

    const divObligChamp = document.getElementById(idObligChamp);

    if(divObligChamp) {
        divObligChamp.id = "div_oblig_" + nouveauNom;

        const leLabel = divObligChamp.querySelector('label');
        const lInput = divObligChamp.querySelector('input');

        if (leLabel) {
            leLabel.htmlFor = "oblig_" + nouveauNom;
            leLabel.innerText = nouveauNom;
        }
        if (lInput) {
            lInput.id = "oblig_" + nouveauNom;
        }
    }
}

function ajouterDescriptionRubrique(bouton) {
    const headerDiv = bouton.closest('[id^="sidebar_titre_"]');
    if (!headerDiv) return;


    const idRubrique = headerDiv.id.replace('sidebar_titre_', '');


    const zoneVisuelle = document.getElementById("rubrique_display_" + idRubrique);

    if (zoneVisuelle) {
        const pDescription = zoneVisuelle.querySelector('.description-rubrique');


        let ancienTexte = pDescription.style.display === 'none' ? '' : pDescription.innerText;


        let nouveauTexte = prompt("Description de la rubrique :", ancienTexte);

        if (nouveauTexte !== null) {
            if (nouveauTexte.trim() !== "") {
                pDescription.innerText = nouveauTexte;
                pDescription.style.display = 'block';
            } else {
                // S'il a tout effacé
                pDescription.innerText = "";
                pDescription.style.display = 'none';
            }
        }
    } else {
        console.error("Erreur : Zone visuelle introuvable pour " + idRubrique);
    }
}