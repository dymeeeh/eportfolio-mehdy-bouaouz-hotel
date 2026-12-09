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

    // 1er étage : vue d'ensemble des 3 compétences
    #[Route('/competences', name: 'app_competences')]
    public function competences(): Response
    {
        return $this->render('hotel/competences.html.twig');
    }

    // Les 3 ailes du 1er étage (on y mettra les AC jeudi)
    #[Route('/competences/rt1', name: 'app_rt1')]
    public function rt1(): Response
    {
        return $this->render('hotel/rt1.html.twig');
    }

    #[Route('/competences/rt2', name: 'app_rt2')]
    public function rt2(): Response
    {
        return $this->render('hotel/rt2.html.twig');
    }

    #[Route('/competences/rt3', name: 'app_rt3')]
    public function rt3(): Response
    {
        return $this->render('hotel/rt3.html.twig');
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
}