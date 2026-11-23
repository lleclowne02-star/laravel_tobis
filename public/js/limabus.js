// Le serveur recalcule toujours le montant lors de la réservation.
const nombrePlaces = document.querySelector('[data-prix-centimes]');
if (nombrePlaces) {
    const montant = document.getElementById('montant');
    const afficherMontant = () => {
        const total = Number(nombrePlaces.value) * Number(nombrePlaces.dataset.prixCentimes) / 100;
        montant.textContent = total.toLocaleString('fr-FR', { maximumFractionDigits: 2 }) + ' MAD';
    };
    nombrePlaces.addEventListener('input', afficherMontant);
    afficherMontant();
}

document.querySelectorAll('form[data-confirmation]').forEach(formulaire => {
    formulaire.addEventListener('submit', evenement => {
        if (!window.confirm(formulaire.dataset.confirmation)) {
            evenement.preventDefault();
        }
    });
});
