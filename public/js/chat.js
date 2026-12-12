// Éléments du panneau concierge
const formulaire = document.getElementById('chat-form');
const champ = document.getElementById('chat-input');
const zone = document.getElementById('chat-messages');

// Mémoire de la conversation (envoyée au serveur pour qu'Alfred se souvienne)
const historique = [];

// Ajoute un message dans la zone de discussion et le renvoie
function afficher(auteur, texte) {
    const p = document.createElement('p');
    const nom = document.createElement('strong');
    nom.textContent = auteur + ' : ';
    p.appendChild(nom);
    // textContent (et pas innerHTML) : le texte ne peut pas injecter de HTML
    p.appendChild(document.createTextNode(texte));
    zone.appendChild(p);
    zone.scrollTop = zone.scrollHeight;
    return p;
}

formulaire.addEventListener('submit', async (e) => {
    e.preventDefault(); // empêche le rechargement de la page
    const message = champ.value.trim();
    if (message === '') return;

    afficher('Vous', message);
    champ.value = '';
    const attente = afficher('Alfred', '…');

    // Au bout de 30 secondes, on abandonne la requête
    const controleur = new AbortController();
    const minuteur = setTimeout(() => controleur.abort(), 30000);

    try {
        // Envoi de la question et de l'historique au ChatController, en JSON
        const rep = await fetch(formulaire.dataset.url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: message, historique: historique }),
            signal: controleur.signal,
        });
        const data = await rep.json();
        attente.remove();
        afficher('Alfred', data.reponse);

        // On garde l'échange en mémoire pour la question suivante
        historique.push({ role: 'user', texte: message });
        historique.push({ role: 'model', texte: data.reponse });
    } catch {
        attente.remove();
        afficher('Alfred', 'Je suis momentanément indisponible. Réessayez dans un instant.');
    } finally {
        clearTimeout(minuteur);
    }
});