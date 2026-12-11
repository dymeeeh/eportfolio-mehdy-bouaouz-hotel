// Éléments du panneau concierge
const formulaire = document.getElementById('chat-form');
const champ = document.getElementById('chat-input');
const zone = document.getElementById('chat-messages');

// Ajoute un message dans la zone de discussion
function afficher(auteur, texte) {
    const p = document.createElement('p');
    const nom = document.createElement('strong');
    nom.textContent = auteur + ' : ';
    p.appendChild(nom);
    // textContent (et pas innerHTML) : le texte ne peut pas injecter de HTML
    p.appendChild(document.createTextNode(texte));
    zone.appendChild(p);
    zone.scrollTop = zone.scrollHeight;
}

formulaire.addEventListener('submit', async (e) => {
    e.preventDefault(); // empêche le rechargement de la page
    const message = champ.value.trim();
    if (message === '') return;

    afficher('Vous', message);
    champ.value = '';

    try {
        // Envoi du message au ChatController en JSON
        const rep = await fetch(formulaire.dataset.url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: message }),
        });
        const data = await rep.json();
        afficher('Concierge', data.reponse);
    } catch {
        afficher('Concierge', 'Je suis indisponible pour le moment.');
    }
});