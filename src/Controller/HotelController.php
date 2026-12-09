<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Un seul contrôleur pour tout l'hôtel : une fonction = une route = un étage
final class HotelController extends AbstractController
{
    // Façade de l'hôtel (page d'accueil, en anglais)
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        return $this->render('hotel/home.html.twig');
    }

    // RDC : présentation
    #[Route('/presentation', name: 'app_presentation')]
    public function presentation(): Response
    {
        return $this->render('hotel/presentation.html.twig');
    }

    // 1er étage : le couloir avec les 3 ailes
    #[Route('/competences', name: 'app_competences')]
    public function competences(): Response
    {
        return $this->render('hotel/competences.html.twig', [
            'ailes' => $this->donneesCompetences(),
        ]);
    }

    // Les 3 ailes utilisent le même template : seule la partie du tableau change
    #[Route('/competences/rt1', name: 'app_rt1')]
    public function rt1(): Response
    {
        return $this->render('hotel/aile.html.twig', [
            'aile' => $this->donneesCompetences()['rt1'],
        ]);
    }

    #[Route('/competences/rt2', name: 'app_rt2')]
    public function rt2(): Response
    {
        return $this->render('hotel/aile.html.twig', [
            'aile' => $this->donneesCompetences()['rt2'],
        ]);
    }

    #[Route('/competences/rt3', name: 'app_rt3')]
    public function rt3(): Response
    {
        return $this->render('hotel/aile.html.twig', [
            'aile' => $this->donneesCompetences()['rt3'],
        ]);
    }

    // 2e étage : pour en savoir plus (en anglais)
    #[Route('/more', name: 'app_more')]
    public function more(): Response
    {
        return $this->render('hotel/more.html.twig');
    }

    // 3e étage : CV + formulaire
    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('hotel/cv.html.twig');
    }

    // 4e étage : labs perso
    #[Route('/labs', name: 'app_labs')]
    public function labs(): Response
    {
        return $this->render('hotel/labs.html.twig');
    }

    #[Route('/mentions-legales', name: 'app_mentions')]
    public function mentions(): Response
    {
        return $this->render('hotel/mentions.html.twig');
    }

    // Toutes mes compétences du BUT 1, recopiées de mon Excel portfolio.
    // null = pas encore rempli : le template affiche alors « à venir ».
    private function donneesCompetences(): array
    {
        return [
            'rt1' => [
                'code' => 'RT1',
                'titre' => 'Administrer les réseaux et l’Internet',
                'niveau' => 'Niveau 1 · Assister l’administrateur du réseau',
                'route' => 'app_rt1',
                'acs' => [
                    ['code' => 'AC11.01', 'intitule' => 'Maîtriser les lois fondamentales de l’électricité afin d’intervenir sur des équipements de réseaux et télécommunications', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC11.02', 'intitule' => 'Comprendre l’architecture et les fondements des systèmes numériques, les principes du codage de l’information, des communications et de l’Internet', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC11.03', 'intitule' => 'Configurer les fonctions de base du réseau local', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC11.04', 'intitule' => 'Maîtriser les rôles et les principes fondamentaux des systèmes d’exploitation afin d’interagir avec ceux-ci pour la configuration et l’administration des réseaux et services fournis', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    // Exemple d'AC complète : remplace les crochets par ton texte
                    ['code' => 'AC11.05', 'intitule' => 'Savoir identifier les dysfonctionnements du réseau local', 'niveau' => 3,
                        'preuve' => 'Audit Wi-Fi et test de câbles RJ45 (SAÉ 1.03)', 'image' => 'ac1105.png',
                        'gibbs' => [
                            'description' => '[Ce que j’ai fait, dans quelle SAÉ]',
                            'ressenti' => '[Ce que j’ai ressenti avant et pendant]',
                            'evaluation' => '[Ce qui a marché, ce qui a été difficile]',
                            'analyse' => '[Pourquoi, et ce que j’ai appris]',
                            'conclusion' => '[Ce que je retiens]',
                            'plan' => '[Ce que je ferai la prochaine fois]',
                        ]],
                    ['code' => 'AC11.06', 'intitule' => 'Installer un poste client, expliquer la procédure mise en place', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                ],
            ],
            'rt2' => [
                'code' => 'RT2',
                'titre' => 'Connecter les entreprises et les usagers',
                'niveau' => 'Niveau 1 · Découvrir les transmissions et la ToIP',
                'route' => 'app_rt2',
                'acs' => [
                    ['code' => 'AC12.01', 'intitule' => 'Mesurer et analyser les signaux', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC12.02', 'intitule' => 'Caractériser des systèmes de transmissions élémentaires et découvrir la modélisation mathématique de leur fonctionnement', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC12.03', 'intitule' => 'Déployer des supports de transmission', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC12.04', 'intitule' => 'Connecter les systèmes de ToIP', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC12.05', 'intitule' => 'Communiquer avec un tiers (client, collaborateur...) et adapter son discours et sa langue à son interlocuteur', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                ],
            ],
            'rt3' => [
                'code' => 'RT3',
                'titre' => 'Créer des outils et des applications informatiques pour les R&T',
                'niveau' => 'Niveau 1 · S’intégrer dans un service informatique',
                'route' => 'app_rt3',
                'acs' => [
                    ['code' => 'AC13.01', 'intitule' => 'Utiliser un système informatique et ses outils', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC13.02', 'intitule' => 'Lire, exécuter, corriger et modifier un programme', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC13.03', 'intitule' => 'Traduire un algorithme, dans un langage et pour un environnement donné', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC13.04', 'intitule' => 'Connaître l’architecture et les technologies d’un site Web', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC13.05', 'intitule' => 'Choisir les mécanismes de gestion de données adaptés au développement de l’outil et argumenter ses choix', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                    ['code' => 'AC13.06', 'intitule' => 'S’intégrer dans un environnement propice au développement et au travail collaboratif', 'niveau' => null, 'preuve' => null, 'image' => null, 'gibbs' => null],
                ],
            ],
        ];
    }
}