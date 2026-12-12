<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HotelController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        return $this->render('hotel/home.html.twig');
    }

    #[Route('/presentation', name: 'app_presentation')]
    public function presentation(): Response
    {
        return $this->render('hotel/presentation.html.twig');
    }

    #[Route('/competences', name: 'app_competences')]
    public function competences(): Response
    {
        // On envoie les 3 ailes au template, qui les affiche avec une boucle for
        return $this->render('hotel/competences.html.twig', [
            'ailes' => $this->donneesCompetences(),
        ]);
    }

    #[Route('/competences/rt1', name: 'app_rt1')]
    public function rt1(): Response
    {
        // Le même template aile.html.twig sert pour les 3 ailes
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

    #[Route('/more', name: 'app_more')]
    public function more(): Response
    {
        return $this->render('hotel/more.html.twig');
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('hotel/cv.html.twig');
    }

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

    /**
     * Toutes les données des compétences, rangées par aile (RT1, RT2, RT3).
     * Elles viennent de mon portfolio Excel (preuves et analyses de Gibbs).
     * Pour chaque AC : niveau (1 à 4), 'cle' = AC clé pour l'alternance visée,
     * synthèse (ce que je sais faire), preuve, image et analyse de Gibbs en 6 étapes.
     * L'AC12.04 (ToIP) n'a pas encore été travaillé en cours : il n'est pas affiché.
     */
    private function donneesCompetences(): array
    {
        return [
            'rt1' => [
                'code' => 'RT1',
                'titre' => 'Administrer les réseaux et l’Internet',
                'niveau' => 'Niveau 1 · Assister l’administrateur du réseau',
                'route' => 'app_rt1',
                'bilan' => 'Je sais configurer un switch Cisco (VLAN, accès sécurisés), administrer un poste Linux en ligne de commande et diagnostiquer une panne réseau avec méthode, en autonomie sur des réseaux simples. Prochaine étape : les liens trunk et le routage inter-VLAN.',
                'acs' => [
                [
                    'code' => 'AC11.01',
                    'intitule' => 'Maîtriser les lois fondamentales de l’électricité afin d’intervenir sur des équipements de réseaux et télécommunications',
                    'niveau' => 2,
                    'cle' => false,
                    'titre' => 'Mesure à l’oscilloscope – TP R1.04',
                    'date' => '01/12/2026',
                    'synthese' => 'Je sais régler un oscilloscope, relever une fréquence et une tension crête, puis vérifier la mesure par le calcul (loi d’Ohm, f = 1/T).',
                    'contexte' => 'R1.04 Fondamentaux des systèmes électroniques. TP en groupe B2 du 01/12. Montage alimenté par l’alim de labo 30 V / 1 A.',
                    'preuve' => 'Photo de l’oscilloscope Tektronix TDS2012B pendant le TP. On lit la fréquence (200 Hz) et la tension crête sur CH1 (3,44 V) et le calibre de temps (1 ms par carreau). Ça montre que je sais régler l’oscillo et relever des grandeurs électriques sur un vrai montage.',
                    'image' => 'ac1101.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.04 j’ai fait des TD et des TP d’électronique en groupe B2. Au TP du 01/12 j’ai câblé un montage alimenté par l’alim de labo. J’ai relevé le signal à l’oscilloscope Tektronix : une fréquence de 200 Hz avec un calibre de 1 ms par carreau. Les maths de R1.13 et R1.14 m’ont servi pour les calculs.',
                        'ressenti' => 'Au début je n’étais pas très à l’aise avec les montages et les appareils. Régler l’oscillo me prenait du temps. Par contre dès qu’il fallait exploiter les mesures avec les maths je me sentais confiant.',
                        'evaluation' => 'Ce qui a marché : j’ai su régler l’oscillo et lire la fréquence et la tension crête sur l’écran. J’ai pu comparer la mesure au calcul avec la loi d’Ohm. Ce qui a moins bien marché : le câblage du montage m’a pris plus de temps que prévu.',
                        'analyse' => 'J’ai utilisé la loi d’Ohm et le lien entre période et fréquence (f = 1/T). Mes facilités en maths m’aident beaucoup sur la théorie. L’écart avec l’AC est surtout sur la pratique : câbler vite et sans erreur.',
                        'conclusion' => 'Je retiens qu’une mesure n’a de sens que si je la compare à un calcul. Je peux réutiliser cette méthode en télécoms dès que je mesure un signal. La prochaine fois je préparerai le schéma du montage avant d’arriver en TP.',
                        'plan' => 'Refaire les montages des TP R1.04 sur un simulateur en ligne (Falstad ou Tinkercad) avant le prochain DS. Faire une fiche avec les réglages de base de l’oscillo. Objectif : niveau 3 à la fin du S2.',
                    ],
                ],
                [
                    'code' => 'AC11.02',
                    'intitule' => 'Comprendre l’architecture et les fondements des systèmes numériques, les principes du codage de l’information, des communications et de l’Internet',
                    'niveau' => 3,
                    'cle' => false,
                    'titre' => 'Trame Wireshark décodée – TP2 R1.01 + pile de couches Scapy – R1.02',
                    'date' => '23/10/2026 et 25/11/2026',
                    'synthese' => 'Je sais lire une trame octet par octet : ordre des couches, rôle des en-têtes Ethernet, IP et TCP, et repérer un protocole qui transmet un mot de passe en clair.',
                    'contexte' => 'R1.01 TP2 « Câblage et configurations » du 23/10 en binôme. R1.02 TP « Manipuler les paquets réseaux avec Scapy » du 25/11.',
                    'preuve' => 'Sur la capture Wireshark on voit l’ordre des protocoles : DHCP Discover en broadcast puis ARP pour trouver la MAC puis les echo request et reply en ICMP. En bas la trame est affichée en hexadécimal octet par octet. En R1.02 j’ai construit une trame Ether()/IP()/TCP() avec Scapy et j’ai expliqué chaque couche (type 0x800 et proto TCP et frag=0). Ça prouve que je comprends comment l’information est codée et encapsulée couche par couche.',
                    'image' => 'ac1102.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.01 au TP2 du 23/10 j’ai capturé des trames avec Wireshark entre deux PC. J’ai vu passer DHCP puis ARP puis ICMP. En R1.02 j’ai construit une trame Ether/IP/TCP avec Scapy et j’ai lu chaque champ en hexadécimal. En R1.06 j’ai travaillé le binaire et l’hexadécimal. En SAÉ1.01 (17/20) j’ai analysé des protocoles non chiffrés.',
                        'ressenti' => 'J’étais très motivé parce que ça touche la cybersécurité. Comprendre ce qu’il y a dans une trame octet par octet m’a vraiment plu. Je me suis senti à l’aise assez vite.',
                        'evaluation' => 'J’ai su retrouver l’ordre des couches dans une trame et expliquer le rôle de chaque en-tête. J’ai lu la taille des en-têtes : 14 octets pour Ethernet et 20 octets pour IPv4 et pour TCP. Le point à renforcer est la conversion binaire et hexadécimal à la main sans outil.',
                        'analyse' => 'J’ai mobilisé le modèle OSI et le modèle TCP/IP. Wireshark m’a montré la théorie en vrai. Scapy m’a obligé à construire chaque couche moi-même. Construire une trame à la main m’a fait mieux comprendre que de juste la lire.',
                        'conclusion' => 'Je retiens que chaque couche ajoute son en-tête autour des données. J’ai vu aussi que FTP envoie le mot de passe en clair. Ça me servira pour analyser un trafic suspect en cybersécurité.',
                        'plan' => 'Faire des cartes Anki de conversion binaire et hexadécimal chaque semaine. Continuer les rooms Wireshark sur TryHackMe. Capturer une connexion HTTPS pour la comparer à FTP avant fin janvier.',
                    ],
                ],
                [
                    'code' => 'AC11.03',
                    'intitule' => 'Configurer les fonctions de base du réseau local',
                    'niveau' => 3,
                    'cle' => true,
                    'titre' => 'Configuration d’un switch Cisco avec VLAN – TP R1.03',
                    'date' => '18/11/2026',
                    'synthese' => 'Je sais configurer un switch Cisco : accès sécurisés, création de VLAN, adresse d’administration, vérification et sauvegarde de la configuration.',
                    'contexte' => 'R1.03 Réseaux locaux et équipements actifs. TP en binôme sur un switch Catalyst de la baie de la salle.',
                    'preuve' => 'J’ai réinitialisé le switch et mis les mots de passe (console et vty et enable secret). J’ai créé le VLAN 3 adminSW et le VLAN 4 utilisateurs. J’ai donné l’adresse 192.168.100.3/24 à l’interface VLAN 3. J’ai réparti les ports entre les deux VLAN puis sauvegardé avec copy running-config startup-config. Vérif avec show vlan brief et show ip interface et des pings entre les PC en 192.168.100.31 et .32. La photo montre la baie avec les switchs utilisés en TP.',
                    'image' => 'ac1103.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.03 au TP du 18/11 j’ai configuré un switch Cisco Catalyst en binôme. J’ai réinitialisé le switch puis mis les mots de passe console et vty et l’enable secret. J’ai créé le VLAN 3 adminSW et le VLAN 4 utilisateurs. J’ai donné l’adresse 192.168.100.3 au VLAN 3 et sauvegardé la config. En R1.01 j’ai configuré l’adressage IP des PC (moyenne de TP 17/20).',
                        'ressenti' => 'J’étais confiant parce que j’avais déjà configuré des routeurs Cisco dans des labs TryHackMe. Taper les commandes dans PuTTY m’a paru naturel.',
                        'evaluation' => 'La config a marché : les ports étaient dans le bon VLAN et les pings passaient entre les PC du même VLAN. J’ai vérifié avec show vlan brief et show ip interface. J’ai fait attention à sauvegarder avec copy running-config startup-config pour ne rien perdre au redémarrage.',
                        'analyse' => 'J’ai utilisé l’IOS Cisco et la notion de domaine de diffusion. J’ai compris pourquoi on sépare l’admin des utilisateurs : un utilisateur ne peut pas joindre le switch. Je suis au niveau attendu en BUT1. La prochaine marche est la config des trunks entre plusieurs switchs.',
                        'conclusion' => 'Je retiens qu’il faut vérifier chaque étape avec une commande show. Cette méthode marche pour n’importe quel équipement réseau. Je pourrai la réutiliser en alternance sur du vrai matériel.',
                        'plan' => 'Refaire les TP R1.03 sur Packet Tracer en ajoutant des trunks et du routage inter-VLAN. Avancer le parcours Cisco NetAcad. Objectif : être autonome sur une config VLAN complète avant le S2.',
                    ],
                ],
                [
                    'code' => 'AC11.04',
                    'intitule' => 'Maîtriser les rôles et les principes fondamentaux des systèmes d’exploitation afin d’interagir avec ceux-ci pour la configuration et l’administration des réseaux et services fournis',
                    'niveau' => 3,
                    'cle' => true,
                    'titre' => 'Installation de Scapy sous Linux en ligne de commande – R1.02',
                    'date' => '25/11/2026',
                    'synthese' => 'Je sais administrer un poste Linux en ligne de commande : gestion des paquets, droits root et sudo, configuration réseau de la machine.',
                    'contexte' => 'R1.02 TP Scapy sur une VM Linux. Complété par le DM1 de R1.08 (17/20).',
                    'preuve' => 'Toute l’install s’est faite au terminal : sudo apt-get update puis sudo apt-get install python3-pip puis l’install de Scapy avec pip. J’ai lancé Scapy avec sudo parce qu’il a besoin des droits root pour envoyer des paquets. J’ai utilisé ip route pour trouver la passerelle de la VM. Ça montre que je sais utiliser le système et ses droits (sudo et gestionnaire de paquets) pour installer et configurer un outil réseau.',
                    'image' => 'ac1104.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.08 j’ai fait des TP sous Linux : arborescence et droits et utilisateurs. Pour le DM1 j’ai installé une VM Ubuntu (17/20). En R1.02 j’ai installé Scapy au terminal avec sudo apt-get et pip. Je pratique aussi PowerShell sous Windows.',
                        'ressenti' => 'Je suis à l’aise avec le terminal. J’aime faire les choses en ligne de commande plutôt qu’à la souris.',
                        'evaluation' => 'J’ai su installer un outil avec le gestionnaire de paquets et j’ai compris pourquoi il faut sudo. J’ai trouvé la passerelle de la VM avec ip route. Le point à travailler est l’écriture de scripts bash plus longs.',
                        'analyse' => 'J’ai mobilisé les droits Linux (root et sudo) et la gestion des paquets avec apt. Scapy a besoin des droits root pour envoyer des paquets. J’ai compris le lien entre le système et le réseau. Je suis au niveau attendu sur les commandes de base.',
                        'conclusion' => 'Je retiens que l’OS contrôle tout ce qui touche au réseau. Cette logique de droits est la base de la sécurité d’un serveur. Je pourrai l’appliquer en admin système.',
                        'plan' => 'Faire la room Linux Fundamentals sur TryHackMe. Écrire un script bash qui met à jour ma VM tout seul. Les deux avant fin janvier.',
                    ],
                ],
                [
                    'code' => 'AC11.05',
                    'intitule' => 'Savoir identifier les dysfonctionnements du réseau local',
                    'niveau' => 3,
                    'cle' => true,
                    'titre' => 'Recherche d’un hôte malveillant sur le réseau – TP3 R1.03',
                    'date' => '02/12/2026',
                    'synthese' => 'Je sais diagnostiquer une panne réseau avec méthode, du symptôme jusqu’au port physique : Wireshark, table MAC du switch, port miroir et testeur de câble.',
                    'contexte' => 'R1.03 TP3 en binôme. Réseau avec plusieurs switchs reliés au SWT. VLAN 3 et 4 et 5 avec des liens trunk.',
                    'preuve' => 'Un hôte envoyait des requêtes en boucle sur le VLAN 3. Avec Wireshark et le filtre icmp on a trouvé son nom. On a eu sa MAC (000a.f78a.00d6) grâce aux trames broadcast. On s’est connectés en telnet au SW8 et on a fait show mac address-table : la MAC remontait par le port 11. On a vérifié dans la baie : c’était le serveur qui envoyait les requêtes. Au TP du 18/11 j’avais aussi trouvé pourquoi un ping ne passait pas : il n’y avait que des requêtes ARP sans réponse. C’était donc un problème de VLAN au niveau 2 et pas d’adressage IP.',
                    'image' => 'ac1105.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.03 au TP3 du 02/12 un hôte envoyait des requêtes en boucle sur le VLAN 3. Avec mon binôme on devait le trouver. On a filtré icmp dans Wireshark puis récupéré sa MAC dans les trames broadcast. Avec show mac address-table on a remonté jusqu’au port 11 : c’était le serveur. En SAÉ1.03 j’ai aussi trouvé au CableIQ le câble C3 avec les fils 1 et 2 croisés.',
                        'ressenti' => 'J’ai bien aimé ce TP parce que ça ressemble à une vraie enquête. J’étais concentré et motivé. Trouver la source du problème m’a donné confiance.',
                        'evaluation' => 'Notre démarche a marché : partir du symptôme puis descendre couche par couche jusqu’au port physique. Au TP du 18/11 j’avais déjà trouvé qu’un ping ne passait pas à cause du VLAN et pas de l’adresse IP : il n’y avait que des requêtes ARP sans réponse. Au début on a mis un peu de temps avant de penser au port miroir.',
                        'analyse' => 'J’ai utilisé Wireshark et la table MAC du switch et le port miroir. Savoir à quelle couche se trouve le problème m’a fait gagner du temps. C’est l’attendu de l’AC : identifier un dysfonctionnement avec une méthode.',
                        'conclusion' => 'Je retiens qu’il faut suivre une méthode et ne pas tester au hasard. C’est la même démarche qu’en SOC quand on cherche une machine compromise. Je peux la réutiliser sur n’importe quel réseau.',
                        'plan' => 'Écrire une fiche de dépannage par couche : physique puis liaison puis réseau. M’entraîner sur les rooms Wireshark et réseau de TryHackMe. Les deux avant le S2.',
                    ],
                ],
                [
                    'code' => 'AC11.06',
                    'intitule' => 'Installer un poste client, expliquer la procédure mise en place',
                    'niveau' => 3,
                    'cle' => true,
                    'titre' => 'VM Ubuntu sous VirtualBox avec dossier partagé – DM1 R1.08',
                    'date' => '23/09/2026',
                    'synthese' => 'Je sais installer et configurer un poste Linux virtualisé, et rédiger une procédure qu’un autre peut refaire.',
                    'contexte' => 'R1.08 Bases des systèmes d’exploitation. DM1 noté 17/20.',
                    'preuve' => 'J’ai installé Ubuntu dans VirtualBox sur mon PC et configuré un dossier partagé entre Windows et la VM. Sur la capture le dossier test créé côté Windows apparaît dans /media/sf_public côté Ubuntu. Ça prouve que je sais installer un poste client et le relier à la machine hôte.',
                    'image' => 'ac1106.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'Pour le DM1 de R1.08 j’ai installé Ubuntu dans VirtualBox sur mon PC (17/20). J’ai configuré un dossier partagé entre Windows et la VM. Chez moi j’ai aussi installé Ubuntu Desktop et Ubuntu Server et je les tiens à jour.',
                        'ressenti' => 'Très à l’aise. Installer un poste me paraît simple et j’y prends plaisir.',
                        'evaluation' => 'L’installation a marché du premier coup. Le dossier partagé apparaît bien dans /media/sf_public. J’ai su expliquer chaque étape dans mon DM.',
                        'analyse' => 'J’ai mobilisé la virtualisation et la notion d’hôte et d’invité. Les Additions invité de VirtualBox sont nécessaires pour le dossier partagé. Je vais un peu au-delà du niveau attendu parce que j’installe aussi des serveurs.',
                        'conclusion' => 'Je retiens qu’une procédure claire permet à quelqu’un d’autre de refaire l’installation. C’est utile en entreprise pour déployer des postes.',
                        'plan' => 'Rédiger une procédure d’installation d’Ubuntu Server avec SSH et la mettre sur mon GitHub. Tester les modes réseau NAT et pont dans VirtualBox. Avant fin janvier.',
                    ],
                ],
                ],
            ],
            'rt2' => [
                'code' => 'RT2',
                'titre' => 'Connecter les entreprises et les usagers',
                'niveau' => 'Niveau 1 · Découvrir les transmissions et la ToIP',
                'route' => 'app_rt2',
                'bilan' => 'Je sais mener un audit Wi-Fi complet, interpréter les mesures en décibels et réaliser la recette d’un câblage cuivre, puis présenter ces résultats à un public non spécialiste, y compris en anglais. Prochaine étape : la téléphonie sur IP au semestre 2.',
                'acs' => [
                [
                    'code' => 'AC12.01',
                    'intitule' => 'Mesurer et analyser les signaux',
                    'niveau' => 3,
                    'cle' => false,
                    'titre' => 'Audit Wi-Fi eduroam à l’AirCheck G2 – SAÉ1.03',
                    'date' => 'Octobre 2026',
                    'synthese' => 'Je sais mener un audit Wi-Fi : 33 points mesurés dans 5 bâtiments (signal, bruit, SNR, canal) avec un AirCheck G2.',
                    'contexte' => 'SAÉ1.03 Découvrir un dispositif de transmission. Groupe B2. J’étais responsable de l’audit Wi-Fi.',
                    'preuve' => 'On a mesuré le Wi-Fi eduroam sur 33 points dans 5 bâtiments avant les travaux d’isolation. Sur la photo : signal -62 dBm et bruit -86 dBm donc SNR 24 dB. Réseau en WPA2-Enterprise sur les deux bandes. Résultat : 29 points verts et 1 vert clair et 3 orange dehors et 0 rouge. Ça montre que je sais mesurer un signal radio et l’interpréter.',
                    'image' => 'ac1201.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En SAÉ1.03 j’étais responsable de l’audit Wi-Fi de notre groupe B2. Avec l’AirCheck G2 on a mesuré eduroam sur 33 points dans 5 bâtiments. Pour chaque point on a relevé le signal en dBm et le bruit et le SNR et le canal.',
                        'ressenti' => 'C’était intuitif pour moi. J’étais à l’aise avec l’appareil et avec les tableaux de mesures.',
                        'evaluation' => 'On a mesuré tous les points prévus. Résultat : 29 points verts et 1 vert clair et 3 orange dehors et aucun rouge. Les mesures dehors étaient plus délicates à cause de la distance aux bornes.',
                        'analyse' => 'J’ai utilisé l’AirCheck et les unités dBm et dB. R1.13 m’a aidé à comprendre la différence entre un signal et du bruit. J’ai su relier les chiffres à la qualité réelle du Wi-Fi.',
                        'conclusion' => 'Je retiens qu’il faut mesurer toujours de la même façon pour pouvoir comparer les points. Cette méthode sert pour n’importe quel audit radio. Elle peut aussi servir à repérer une borne pirate en cybersécurité.',
                        'plan' => 'Refaire un relevé chez moi avec une appli Wi-Fi Analyzer pour comparer les deux bandes. Revoir le cours de R1.13 sur le spectre avant le DS de février.',
                    ],
                ],
                [
                    'code' => 'AC12.02',
                    'intitule' => 'Caractériser des systèmes de transmissions élémentaires et découvrir la modélisation mathématique de leur fonctionnement',
                    'niveau' => 3,
                    'cle' => false,
                    'titre' => 'Calcul du SNR en dB et seuils de classement – SAÉ1.03',
                    'date' => '27/11/2026',
                    'synthese' => 'Je sais modéliser une transmission avec les décibels : calcul du SNR et seuils de qualité pour classer chaque mesure.',
                    'contexte' => 'SAÉ1.03 : slide 4 de notre soutenance et tableau des mesures. Outils de R1.14 (logarithmes et dB).',
                    'preuve' => 'Le SNR se calcule en faisant signal moins bruit en dB. Par exemple au point 1 : -45 - (-92) = 47 dB. Sur ma photo : -62 - (-86) = 24 dB. On a classé chaque point en 4 zones avec des seuils sur le signal et sur le SNR. On garde la moins bonne des deux (rouge si signal < -85 dBm ou SNR < 10 dB). Le graphique montre le SNR des 33 points. Ça prouve que je sais caractériser une liaison radio avec un modèle chiffré.',
                    'image' => 'ac1202.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.14 j’ai travaillé les logarithmes et les dB et les complexes. En SAÉ1.03 j’ai calculé le SNR de chaque point : signal moins bruit en dB. Par exemple -45 - (-92) = 47 dB. On a fixé des seuils pour classer les points en 4 zones.',
                        'ressenti' => 'Confiant. J’ai des facilités en maths et j’ai aimé voir à quoi servent les dB en vrai.',
                        'evaluation' => 'Le calcul du SNR et le classement ont bien marché. Pour chaque point on a gardé la moins bonne des deux valeurs. Ça rend le classement plus sûr. Choisir les seuils nous a demandé de bien discuter dans le groupe.',
                        'analyse' => 'J’ai mobilisé le passage en dB avec le logarithme. En dB une soustraction remplace une division. Les maths de R1.14 ont servi directement dans la SAÉ. C’est le lien entre modèle et mesure que demande l’AC.',
                        'conclusion' => 'Je retiens que les dB simplifient les calculs de transmission. Je pourrai réutiliser ça pour un bilan de liaison en BUT2.',
                        'plan' => 'Faire des exercices de bilan de liaison en dB. Créer des cartes Anki sur les dB et les logarithmes. Revoir les complexes au S2.',
                    ],
                ],
                [
                    'code' => 'AC12.03',
                    'intitule' => 'Déployer des supports de transmission',
                    'niveau' => 3,
                    'cle' => false,
                    'titre' => 'Recette du câblage de la salle G007 au CableIQ – SAÉ1.03',
                    'date' => '19/10/2026',
                    'synthese' => 'Je sais réaliser la recette d’un câblage : 32 liens testés au Fluke CableIQ, et le défaut du lien C3 identifié.',
                    'contexte' => 'SAÉ1.03 : recette des 32 liens cuivre de la salle G007. Complété par le TP2 R1.01 (câble droit et croisé et MDI/MDI-X).',
                    'preuve' => 'On a testé chaque lien avec le Fluke CableIQ : bouchon sur la prise de la table et testeur sur le port de la baie puis autotest. La photo montre la longueur des 4 paires (environ 17 m pour une limite de 90 m). 31 câbles sur 32 sont conformes. Le C3 a les fils 1 et 2 croisés : il faut refaire le raccordement et retester. Ça montre que je sais vérifier un support de transmission déployé.',
                    'image' => 'ac1203.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.05 et en R1.03 j’ai câblé des postes en RJ45. En SAÉ1.03 le 19/10 on a fait la recette des 32 liens de la salle G007 avec le Fluke CableIQ. On mettait le bouchon côté prise et le testeur côté baie puis on lançait l’autotest.',
                        'ressenti' => 'Très à l’aise. Brancher et tester un câble est devenu un geste simple.',
                        'evaluation' => '31 câbles sur 32 sont conformes en Cat 6 à 1000 Mb/s. Le C3 avait les fils 1 et 2 croisés. On l’a noté non conforme et à refaire. Les longueurs tournaient autour de 15 à 17 m donc loin de la limite de 90 m.',
                        'analyse' => 'J’ai mobilisé le brochage RJ45 et la différence MDI et MDI-X vue en R1.01. Savoir lire un résultat de test m’a fait trouver le défaut tout de suite.',
                        'conclusion' => 'Je retiens qu’un câble posé doit toujours être testé avant d’être utilisé. C’est la base d’une recette en entreprise.',
                        'plan' => 'M’entraîner à sertir un câble droit et un câble croisé avec la norme T568B. Revoir les catégories de câbles et la fibre. En TP au S2.',
                    ],
                ],
                [
                    'code' => 'AC12.05',
                    'intitule' => 'Communiquer avec un tiers (client, collaborateur...) et adapter son discours et sa langue à son interlocuteur',
                    'niveau' => 3,
                    'cle' => false,
                    'titre' => 'Soutenance SAÉ1.03 bilingue – mes slides audit Wi-Fi et conclusion',
                    'date' => '09/12/2026',
                    'synthese' => 'Je sais expliquer un sujet technique à un public non spécialiste, en français et en anglais.',
                    'contexte' => 'Soutenance SAÉ1.03 du groupe B2 devant le jury avec une partie en anglais.',
                    'preuve' => 'J’ai présenté l’audit Wi-Fi et la conclusion de la soutenance SAÉ1.03 (slides 3 à 6 et 13). J’ai expliqué le dBm et le SNR simplement pour un public non spécialiste avec un plan 3D coloré. Sur l’image : mes slides de l’oral R1.11 du 23/11 et la soutenance SAÉ1.01 du 22/09 (17/20). Autre trace : vlog en anglais pour R1.10.',
                    'image' => 'ac1205.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'J’ai soutenu à l’oral en SAÉ1.01 le 22/09 (17/20) et en SAÉ1.03 le 09/12. En SAÉ1.03 j’ai présenté l’audit Wi-Fi et la conclusion avec une partie en anglais. En R1.11 j’ai fait un oral en groupe le 23/11. En R1.10 j’ai fait un vlog en anglais.',
                        'ressenti' => 'Fier d’avoir présenté une partie en anglais. J’avais un peu de stress avant de passer puis ça s’est bien passé.',
                        'evaluation' => 'J’ai expliqué le dBm et le SNR simplement avec un plan 3D coloré. Un jury non spécialiste pouvait suivre. Je veux encore travailler un rythme plus posé à l’oral.',
                        'analyse' => 'J’ai mobilisé les techniques d’oral de R1.11 et mon anglais de R1.10. Adapter le vocabulaire au public est le cœur de l’AC.',
                        'conclusion' => 'Je retiens qu’un bon visuel vaut mieux qu’un long texte. Ça me servira en entretien d’alternance et devant un client.',
                        'plan' => 'M’entraîner à présenter mon projet en 2 minutes en français et en anglais. Regarder du contenu technique en anglais chaque jour. Avant les candidatures de janvier.',
                    ],
                ],
                ],
            ],
            'rt3' => [
                'code' => 'RT3',
                'titre' => 'Créer des outils et des applications informatiques pour les R&T',
                'niveau' => 'Niveau 1 · S’intégrer dans un service informatique',
                'route' => 'app_rt3',
                'bilan' => 'Je prends en main vite les outils de développement, je sais corriger un programme, traduire un algorithme en C et en Python, structurer des données et versionner mon travail avec Git. Ce site Symfony en est la preuve. Prochaine étape : les branches Git et l’automatisation (scripts, Terraform).',
                'acs' => [
                [
                    'code' => 'AC13.01',
                    'intitule' => 'Utiliser un système informatique et ses outils',
                    'niveau' => 3,
                    'cle' => false,
                    'titre' => 'Arduino IDE et outils utilisés en TP',
                    'date' => '01/10/2026',
                    'synthese' => 'Je prends en main rapidement les outils d’un service informatique, sous Windows comme sous Linux.',
                    'contexte' => 'R1.06 TP1 Arduino du 01/10. Autres outils du S1 : VirtualBox et PuTTY et Wireshark et Packet Tracer et draw.io et VS Code.',
                    'preuve' => 'La photo montre Arduino IDE 2.3.2 avec mon programme compilé pour l’Arduino UNO (924 octets utilisés). Pendant le semestre j’ai aussi utilisé PuTTY en liaison série (port COM4) pour configurer les switchs. J’ai utilisé Wireshark pour analyser les trames et Packet Tracer pour l’IPv6 et VirtualBox pour mes VM. Ça montre que je sais utiliser un système informatique et ses outils.',
                    'image' => 'ac1301.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'Au S1 j’ai utilisé beaucoup d’outils. En R1.06 Arduino IDE. En R1.08 VirtualBox et le terminal Linux. En réseau PuTTY en liaison série pour les switchs et Wireshark et Packet Tracer. En R1.07 VS Code pour le C et le Python. En SAÉ1.04 draw.io et Symfony pour mon site.',
                        'ressenti' => 'Très à l’aise. J’aime découvrir un nouvel outil et le prendre en main vite.',
                        'evaluation' => 'J’ai pris en main chaque outil sans blocage. Par exemple j’ai compilé et téléversé mon programme sur l’Arduino UNO du premier coup. Je peux encore mieux configurer mes outils avec des raccourcis et des extensions.',
                        'analyse' => 'J’ai su choisir le bon outil pour chaque tâche. Je travaille aussi bien sous Windows que sous Linux. Je suis au niveau attendu et au-dessus sur le terminal.',
                        'conclusion' => 'Je retiens que bien maîtriser ses outils fait gagner beaucoup de temps. C’est utile pour tout le BUT.',
                        'plan' => 'Installer WSL sur mon PC et utiliser Git en ligne de commande tous les jours. Configurer VS Code avec les extensions C et Python. Dès janvier.',
                    ],
                ],
                [
                    'code' => 'AC13.02',
                    'intitule' => 'Lire, exécuter, corriger et modifier un programme',
                    'niveau' => 3,
                    'cle' => false,
                    'titre' => 'Correction du programme du clavier matriciel + écran OLED – TP1 R1.06',
                    'date' => '01/10/2026',
                    'synthese' => 'Je sais lire un programme, trouver ses erreurs et le corriger en suivant son exécution pas à pas.',
                    'contexte' => 'R1.06 TP1 en binôme : clavier matriciel branché sur Arduino UNO avec affichage sur écran OLED.',
                    'preuve' => 'Le programme fourni avait des erreurs : la touche 0 était sur la mauvaise broche et les conditions if étaient mal écrites. On a corrigé les broches et les if. On a ajouté Serial.begin() et Serial.println() pour voir la touche puis une variable pour n’afficher que quand la touche change. L’ESP32 n’était pas reconnu donc j’ai branché l’OLED en I2C sur l’Arduino (adresse 0x3C). Sur l’image : le montage qui affiche « Touche = 7 » et le code corrigé tiré de notre CR.',
                    'image' => 'ac1302.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.06 au TP1 le programme du clavier matriciel était faux. Avec mon binôme on l’a lu puis corrigé : la touche 0 était sur la mauvaise broche et les if étaient mal écrits. On a ajouté Serial.begin et Serial.println pour voir les touches. Ensuite on a branché un écran OLED en I2C.',
                        'ressenti' => 'Confiant. Corriger un programme me motive parce que c’est comme résoudre une énigme.',
                        'evaluation' => 'Le programme corrigé affiche bien « Touche = 7 » sur l’OLED. L’ESP32 n’était pas reconnu par le PC alors on est passés sur l’Arduino. On a su s’adapter vite.',
                        'analyse' => 'J’ai utilisé le moniteur série pour suivre le programme pas à pas. Lire le code avant de le modifier évite d’ajouter d’autres erreurs. C’est l’attendu de l’AC.',
                        'conclusion' => 'Je retiens qu’afficher des valeurs pendant l’exécution aide à trouver un bug. Je fais pareil en Python avec print.',
                        'plan' => 'Apprendre à utiliser le débogueur de VS Code en C et en Python. Le tester sur mes TP de R1.07 avant fin janvier.',
                    ],
                ],
                [
                    'code' => 'AC13.03',
                    'intitule' => 'Traduire un algorithme, dans un langage et pour un environnement donné',
                    'niveau' => 3,
                    'cle' => false,
                    'titre' => 'Projet R1.07 : tri de tableaux en C et fractales en Python',
                    'date' => '13/11/2026',
                    'synthese' => 'Je sais traduire un algorithme en C et en Python, et vérifier qu’il fonctionne avec une fonction de test.',
                    'contexte' => 'R1.07 Fondamentaux de la programmation. Projet individuel de 6 h rendu sur Moodle le 13/11 (projet_tri.c et projet_fractales.py).',
                    'preuve' => 'Le sujet donnait les algorithmes en pseudo-code. Je les ai traduits en C : tri_bulles (on s’arrête quand un parcours ne fait aucun échange) et tri_selection (on cherche le max et on le place à la fin). Pour tester j’ai écrit valid_tri qui affiche une erreur si le tableau n’est pas trié. J’ai mesuré le temps de chaque tri avec clock(). En Python j’ai codé la suite z = z² + c pour tracer Mandelbrot et Julia avec numpy et matplotlib.',
                    'image' => 'ac1303.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.07 j’ai fait un projet individuel de 6 h rendu le 13/11. J’ai traduit en C le tri à bulles et le tri par sélection à partir du pseudo-code. J’ai mesuré leur temps avec clock(). En Python j’ai codé les fractales de Mandelbrot et de Julia avec numpy et matplotlib.',
                        'ressenti' => 'Motivé. Passer d’un pseudo-code au C puis au Python m’a plu même si le C demande plus de rigueur.',
                        'evaluation' => 'Mes fonctions de tri trient bien le tableau. J’ai écrit valid_tri pour le vérifier. Les fractales s’affichent. Je veux aller plus loin en comparant les tris sur de très grands tableaux.',
                        'analyse' => 'J’ai mobilisé les boucles while et les tableaux et les pointeurs en C avec la fonction echanger. En Python j’ai utilisé les nombres complexes. Tester avec valid_tri est une bonne habitude de développeur.',
                        'conclusion' => 'Je retiens qu’un algorithme se traduit dans n’importe quel langage si on comprend sa logique. Je réutilise ça en SAÉ1.05 en Python.',
                        'plan' => 'Ajouter le tri rapide à ma comparaison. Mettre le projet sur GitHub en janvier.',
                    ],
                ],
                [
                    'code' => 'AC13.04',
                    'intitule' => 'Connaître l’architecture et les technologies d’un site Web',
                    'niveau' => 2,
                    'cle' => false,
                    'titre' => 'Architecture de mon site e-portfolio Symfony – SAÉ1.04',
                    'date' => '07/12/2026',
                    'synthese' => 'Je sais concevoir l’architecture d’un site Symfony (routes, contrôleur, templates Twig) avant de le coder : ce site en est la preuve.',
                    'contexte' => 'SAÉ1.04 Se présenter sur Internet. Schéma fait sur draw.io (architecture.drawio). R1.09 : QCM HTML/CSS 20/20.',
                    'preuve' => 'Mon site est fait avec Symfony sur le thème d’un hôtel. Un HotelController gère les pages : /presentation puis /competences avec /rt1 /rt2 et /rt3 puis /more /cv /labs et /mentions-legales. La navbar et le footer sont dans base.html.twig et communs à toutes les pages. Un chatbot passe par /api/chat vers un ChatController qui appelle une API. L’image est le schéma architecture.drawio que j’ai fait. Il prouve que je connais l’architecture d’un site Web côté client et côté serveur.',
                    'image' => 'ac1304.jpg',
                    'lien' => null,
                    'gibbs' => [
                        'description' => 'En R1.09 j’ai fait des TD et des TP en HTML et CSS (QCM 20/20). En SAÉ1.04 je construis mon e-portfolio avec Symfony sur le thème d’un hôtel. J’ai fait le schéma de l’architecture sur draw.io avec les routes et les contrôleurs et les templates Twig.',
                        'ressenti' => 'Content. Le 20/20 au QCM m’a donné confiance pour la SAÉ.',
                        'evaluation' => 'Mon schéma montre toutes les pages et le HotelController. La navbar et le footer sont dans base.html.twig. Le chatbot passe par /api/chat. Je veux encore approfondir la partie serveur de Symfony.',
                        'analyse' => 'J’ai mobilisé HTML et CSS et le modèle MVC de Symfony. J’ai compris la différence entre le client et le serveur. Faire le schéma avant de coder m’a aidé à organiser le site.',
                        'conclusion' => 'Je retiens qu’un schéma clair évite de se perdre dans le code. Ça marche pour tout projet web.',
                        'plan' => 'Finir le site et le mettre en ligne. Suivre la doc officielle de Symfony sur les routes et les formulaires. Avant la soutenance du S1.',
                    ],
                ],
                [
                    'code' => 'AC13.05',
                    'intitule' => 'Choisir les mécanismes de gestion de données adaptés au développement de l’outil et argumenter ses choix',
                    'niveau' => 2,
                    'cle' => false,
                    'titre' => 'Extraire un emploi du temps iCal vers un CSV en Python – SAÉ1.05',
                    'date' => '10/12/2026',
                    'synthese' => 'Je sais choisir une structure de données adaptée et justifier ce choix : une liste de dictionnaires exportée en CSV.',
                    'contexte' => 'SAÉ1.05 Traiter des données. TD iCal du 10/12. Code dans mon dépôt GitHub SAE105-traiter-les-donnees (dossier TD-ical).',
                    'preuve' => 'Je lis le fichier emploi.ics ligne par ligne dans une liste. Chaque événement devient un dictionnaire (SUMMARY et DTSTART et LOCATION). Ensuite chaque cours devient un dictionnaire propre avec le code et l’intitulé et la date et les horaires et la salle et l’enseignant. L’heure UTC est convertie en heure locale. J’ai choisi des dictionnaires pour accéder aux champs par leur nom. À la fin j’exporte tout dans cours.csv avec csv.DictWriter et le séparateur « ; » pour l’ouvrir dans Excel : 35 cours exportés.',
                    'image' => 'ac1305.jpg',
                    'lien' => 'https://github.com/dymeeeh/SAE105-traiter-les-donnees',
                    'gibbs' => [
                        'description' => 'En SAÉ1.05 au TD du 10/12 j’ai écrit un programme Python qui lit un emploi du temps iCal. Chaque cours devient un dictionnaire avec le code et la salle et les horaires. J’ai exporté les 35 cours dans un fichier CSV avec csv.DictWriter. En R1.07 j’ai stocké les fractales dans un tableau numpy.',
                        'ressenti' => 'Satisfait. Voir le CSV s’ouvrir proprement dans Excel m’a fait plaisir.',
                        'evaluation' => 'L’export marche et les heures sont bien converties de UTC en heure locale. Le séparateur point-virgule permet d’ouvrir le fichier dans Excel sans souci. La suite de la SAÉ va me faire analyser ces données.',
                        'analyse' => 'J’ai choisi une liste pour garder l’ordre des cours et des dictionnaires pour accéder aux champs par leur nom. C’est l’attendu de l’AC : choisir une structure de données et justifier ce choix.',
                        'conclusion' => 'Je retiens que la bonne structure de données rend le code plus simple à lire. Je réutiliserai ça pour traiter des logs en cybersécurité.',
                        'plan' => 'Continuer la SAÉ1.05 avec les heures par module. Apprendre pandas pour les gros fichiers. En janvier.',
                    ],
                ],
                [
                    'code' => 'AC13.06',
                    'intitule' => 'S’intégrer dans un environnement propice au développement et au travail collaboratif',
                    'niveau' => 3,
                    'cle' => true,
                    'titre' => 'Dépôt GitHub de la SAÉ1.05 et historique des commits',
                    'date' => '10/12/2026',
                    'synthese' => 'Je travaille avec Git et GitHub : clone, commits explicites et historique consultable par l’équipe.',
                    'contexte' => 'SAÉ1.05 TD iCal. Dépôt sur GitHub cloné sur mon PC et code écrit dans VS Code.',
                    'preuve' => 'J’ai cloné le dépôt avec git clone puis fait mes commits : « Ajout fichiers TD iCal » à 9h08 et « TD iCal : exercices 1 a 3 + compte rendu » à 10h03. Je les envoie sur GitHub avec git push. Le dépôt garde l’historique de mon travail et le prof peut suivre l’avancement en ligne. J’utilise aussi VS Code pour mes TP en C et en Python de R1.07.',
                    'image' => 'ac1306.jpg',
                    'lien' => 'https://github.com/dymeeeh/SAE105-traiter-les-donnees',
                    'gibbs' => [
                        'description' => 'En SAÉ1.05 j’ai cloné mon dépôt GitHub sur mon PC. J’ai codé dans VS Code et fait des commits avec des messages clairs. En R1.15 j’ai vu la gestion de projet. J’ai travaillé en groupe en SAÉ1.03 et en SAÉ1.04.',
                        'ressenti' => 'À l’aise. J’utilise déjà Git et GitHub pour mes projets perso.',
                        'evaluation' => 'L’historique du dépôt montre mon avancement et le prof peut suivre mon travail en ligne. En SAÉ1.03 on s’est réparti les tâches et on a fini en avance.',
                        'analyse' => 'J’ai mobilisé git clone puis commit puis push et un README. Travailler avec Git évite de perdre du code et permet de revenir en arrière.',
                        'conclusion' => 'Je retiens qu’un bon environnement de travail fait gagner du temps à toute l’équipe. C’est la base du DevOps que je vise.',
                        'plan' => 'Apprendre les branches et les pull requests sur GitHub. Les utiliser dans un projet de groupe au S2.',
                    ],
                ],
                ],
            ],
        ];
    }
}
