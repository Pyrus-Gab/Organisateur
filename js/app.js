// Script réalisé avec l'assistance de Google Mode IA de base
// Revu et ajusté pour les besoins du cours par Ève Février

// Variables globales
const dialog = document.getElementById("confirmDialog");
const dialogDesc = document.getElementById("dialogDesc");
const cancelBtn = document.getElementById("cancelBtn");
const statusMessage = document.getElementById("statusMessage");
const openButtons = document.querySelectorAll(".btn-open-modal");
const champId = document.getElementById("idListeSuppression");

let triggerButton = null;

// Écouteurs d'événement
for (let i = 0; i < openButtons.length; i++) {
    openButtons[i].addEventListener("click", ouvrirModale);
}
cancelBtn.addEventListener("click", fermerModale);
dialog.addEventListener("click", clicExterieur);
dialog.addEventListener("close", restituerFocus);

// 1. Ouvrir la modale
function ouvrirModale() {
    triggerButton = this; // "this" contient la référence du bouton Supprimer cliqué
    champId.value = this.dataset.id;
    const itemName = this.dataset.itemName;

    dialogDesc.innerHTML = "Êtes-vous sûr de vouloir supprimer <strong>« " + itemName + " »</strong> ? Cette action est irréversible.";
    dialog.showModal();
    cancelBtn.focus();
}

// 2. Fermer via le bouton Annuler
function fermerModale() {
    dialog.close();
}

// 3. Fermer en cliquant sur l'arrière-plan (backdrop)
function clicExterieur(event) {
    if (event.target === dialog) {
        dialog.close();
    }
}

// 4. Replacer le focus sur le bouton d'origine à la fermeture
function restituerFocus() {
    if (triggerButton && document.body.contains(triggerButton)) {
        triggerButton.focus();
    }
}
