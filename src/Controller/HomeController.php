<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// #[IsGranted('ADMIN')]
final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]


    public function index(): Response
    {
        return $this->redirectToRoute('app_about');
    }
    #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('about/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }
}
