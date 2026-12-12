# Hôtel Mehdy — e-portfolio

Mon e-portfolio de compétences, présenté comme un hôtel : chaque étage est une page, et un concierge répond aux questions sur mon parcours.

Projet réalisé pour la **SAÉ 1.04 « Se présenter sur Internet »** du BUT Réseaux & Télécommunications (parcours Cybersécurité), IUT de Roanne, 2026-2027.

![Symfony 7.4 LTS](https://img.shields.io/badge/Symfony-7.4_LTS-000000?logo=symfony)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootswatch-Bootstrap_5-7952B3?logo=bootstrap&logoColor=white)

## Gabarit des pages

![Gabarit commun à toutes les pages](docs/gabarit-page.svg)

Chaque page reprend le même cadre, écrit une seule fois dans `templates/base.html.twig` : header, navbar, footer et concierge. Seul le contenu central (`{% block body %}`) change d'un étage à l'autre. Le schéma modifiable est dans [`docs/gabarit-page.drawio`](docs/gabarit-page.drawio).

## Le concept : un hôtel à étages

| Étage | Route | Contenu | Langue |
| --- | --- | --- | --- |
| Façade | `/` | Nom, groupe TP, phrase de présentation, container « Find out more » | EN |
| RDC | `/presentation` | Présentation, statue qui mène à ma vidéo CV | FR |
| 1er | `/competences` | Les 3 compétences du BUT (RT1, RT2, RT3) | FR |
| 1er, ailes | `/competences/rt1`, `/rt2`, `/rt3` | Une section par apprentissage critique : preuve, niveau, analyse réflexive (Gibbs) | FR |
| 2e | `/more` | Loisirs, passions, projets | EN |
| 3e | `/cv` | CV (formations, expériences, compétences) + formulaire pour obtenir le PDF | FR |
| 4e | `/labs` | Mes projets en autonomie : home lab, GitHub, TryHackMe | FR |
| — | `/mentions-legales` | Éditeur du site, crédits des images | FR |

## Technologies

- **Symfony 7.4 LTS** : routes, contrôleurs, templates Twig
- **Twig** : héritage de templates (`extends`, `block`), boucles `for`
- **Bootswatch** (thème Bootstrap) + feuille de style perso (`public/css/style.css`)
- **HTML / CSS** : balises sémantiques, Flexbox, Grid, responsive
- **API Gemini** (palier gratuit) pour le concierge, avec une FAQ de secours

## Organisation du code

```text
src/Controller/
├── HotelController.php    une fonction par étage (route → template)
└── ChatController.php     le concierge (/api/chat)
templates/
├── base.html.twig         cadre commun : header, navbar, footer
└── hotel/                 un template par page
public/
├── css/style.css          style de l'hôtel
├── js/chat.js             fenêtre du concierge
├── images/                visuels et captures des preuves
└── files/cv.pdf           CV téléchargeable
docs/                      schémas d'architecture (draw.io)
```

## Installation

Prérequis : PHP 8.2 ou plus, Composer, Symfony CLI, Git.

```bash
git clone https://github.com/dymeeeh/eportfolio-mehdy-bouaouz-hotel.git
cd eportfolio-mehdy-bouaouz-hotel
composer install
symfony serve
```

Puis ouvrir http://127.0.0.1:8000.

**Concierge (optionnel)** : créer un fichier `.env.local` à la racine avec une clé API gratuite de [Google AI Studio](https://aistudio.google.com/) :

```text
GEMINI_API_KEY=votre_cle
```

Sans clé, le concierge répond avec sa FAQ. Le fichier `.env.local` n'est jamais versionné.

### Configurer le concierge (facultatif)

Le concierge utilise l’API Gemini (offre gratuite). La clé n’est **jamais** dans le dépôt.

1. Créer une clé sur https://aistudio.google.com/apikey
2. Créer un fichier `.env.local` à la racine du projet :
   ```
   GEMINI_API_KEY=votre_cle
   ```
3. Relancer le serveur : `symfony server:stop` puis `symfony serve`

Sans clé, le site fonctionne : le concierge répond avec une FAQ de secours.

## Documentation

- [Gabarit des pages](docs/gabarit-page.drawio) : la structure qui se répète sur chaque page
- [Plan du site](docs/architecturehotel.drawio) : l'enchaînement des étages et des routes

## Auteur

**Mehdy Bouaouz** · BUT R&T Cybersécurité, IUT de Roanne · groupe TP B2

Contenu du site sous licence [CC BY-NC-ND 4.0](https://creativecommons.org/licenses/by-nc-nd/4.0/deed.fr).
## Design et intelligence artificielle

- Thème : [Bootswatch Superhero](https://bootswatch.com/superhero/) (Bootstrap 5), personnalisé dans `public/css/style.css`.
- Illustrations pixel art (façade, hall, couloir, majordome, statue, montgolfières) et feuille de style : réalisées avec l'aide d'une IA (Claude).
- Alfred, le concierge : `ChatController` (route `/api/chat`) envoie la question à l'API Gemini avec une consigne limitée aux informations publiques. Si Gemini ne répond pas, une FAQ prend le relais.
- La structure du site, les routes, le contrôleur `HotelController` et les templates Twig sont mon travail.