# Hôtel Mehdy — e-portfolio

Mon e-portfolio de compétences, présenté comme un hôtel : chaque étage est une page, l'ascenseur sert de navigation, et Alfred, le concierge, répond aux questions sur mon parcours.

Projet réalisé pour la **SAÉ 1.04 « Se présenter sur Internet »** du BUT Réseaux & Télécommunications (parcours Cybersécurité), IUT de Roanne, 2026-2027.

![Symfony 7.4 LTS](https://img.shields.io/badge/Symfony-7.4_LTS-000000?logo=symfony)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Bootswatch Superhero](https://img.shields.io/badge/Bootswatch-Superhero-7952B3?logo=bootstrap&logoColor=white)

## Gabarit des pages

![Gabarit commun à toutes les pages](docs/gabarit-page.svg)

Chaque page reprend le même cadre, écrit une seule fois dans `templates/base.html.twig` : l'enseigne, l'ascenseur (la navigation), Alfred et le pied de page. Seul le contenu central (`{% block body %}`) change d'un étage à l'autre. Le schéma modifiable est dans [`docs/gabarit-page.drawio`](docs/gabarit-page.drawio).

## Le concept : un hôtel à étages

| Étage | Route | Contenu | Langue |
| --- | --- | --- | --- |
| Façade | `/` | Nom, groupe TP, présentation, Alfred devant la porte, container « Find out more » | EN |
| RDC, le hall | `/presentation` | Présentation, statue qui mène à ma vidéo CV, plan de l'hôtel | FR |
| 1er, le couloir | `/competences` | Les 3 compétences du BUT, une porte par aile (RT1, RT2, RT3) | FR |
| 1er, les ailes | `/competences/rt1`, `/rt2`, `/rt3` | Une chambre par apprentissage critique : niveau, ce que je sais faire, preuve, analyse réflexive (Gibbs) | FR |
| 2e, le salon | `/more` | Sport et voyages | EN |
| 3e, le bureau | `/cv` | CV (formations, expériences, compétences) + formulaire pour obtenir le PDF | FR |
| 4e, l'atelier | `/labs` | Mes projets en autonomie : SOC Home Lab, TryHackMe, projets cloud, certifications | FR |
| — | `/mentions-legales` | Éditeur du site, licence, crédits, données personnelles | FR |

## Technologies

- **Symfony 7.4 LTS** : routes en attributs, contrôleurs, templates Twig
- **Twig** : héritage de templates (`extends`, `block`), boucles `for`, conditions `if`, `path()` et `asset()`
- **Bootswatch Superhero** (thème Bootstrap 5) + feuille de style de l'hôtel (`public/css/style.css`)
- **HTML / CSS** : balises sémantiques (`header`, `nav`, `main`, `section`, `aside`, `footer`), responsive
- **API Gemini** (palier gratuit) pour Alfred, avec une FAQ de secours

## Organisation du code

```text
src/Controller/
├── HotelController.php    une méthode par page + les données des compétences (16 AC)
└── ChatController.php     Alfred, le concierge (/api/chat)
templates/
├── base.html.twig         cadre commun : enseigne, ascenseur, Alfred, pied de page
└── hotel/                 un template par page (aile.html.twig sert aux 3 ailes)
public/
├── css/style.css          style de l'hôtel
├── js/chat.js             fenêtre du concierge
├── images/hotel/          illustrations pixel art
├── images/preuves/        captures des preuves des AC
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

### Configurer Alfred (facultatif)

Alfred utilise l'API Gemini (offre gratuite). La clé n'est **jamais** dans le dépôt.

1. Créer une clé sur https://aistudio.google.com/apikey
2. Créer un fichier `.env.local` à la racine du projet :
   ```text
   GEMINI_API_KEY=votre_cle
   ```
3. Relancer le serveur : `symfony server:stop` puis `symfony serve`

Sans clé, le site fonctionne : Alfred répond avec une FAQ de secours.

## Design et intelligence artificielle

- Thème : [Bootswatch Superhero](https://bootswatch.com/superhero/) (Bootstrap 5), personnalisé dans `public/css/style.css`.
- Illustrations pixel art (façade, hall, couloir, majordome, statue, montgolfières) et feuille de style : réalisées avec l'aide d'une IA (Claude).
- Alfred : `ChatController` (route `/api/chat`) envoie la question à l'API Gemini avec une consigne limitée aux informations publiques. Si Gemini ne répond pas, une FAQ prend le relais.
- La structure du site, les routes, le contrôleur `HotelController`, les templates Twig et les contenus sont mon travail.

## Documentation

- [Gabarit des pages](docs/gabarit-page.drawio) : la structure qui se répète sur chaque page
- [Plan du site](docs/architecturehotel.drawio) : l'enchaînement des étages et des routes

## Auteur

**Mehdy Bouaouz** · BUT R&T Cybersécurité, IUT de Roanne · groupe TP B2

Contenu du site sous licence [CC BY-NC-ND 4.0](https://creativecommons.org/licenses/by-nc-nd/4.0/deed.fr).
