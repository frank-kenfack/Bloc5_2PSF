<?php

namespace App\Controller;

use App\Repository\GameRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class GameController extends AbstractController
{
    // Gère la page d'accueil du site.
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        return $this->render('game/index.html.twig', [
            'controller_name' => 'GameController',
        ]);
    }


    #[Route('/', name: 'app_home')] 
    public function list(GameRepository $gameRepository): Response 
    {
        $games = $gameRepository->findAllWithTeams();

        return $this->render('game/index.html.twig', [
            'games' => $games,
        ]);
    }

    // route pour la mise a jour de la page qui mous renvoi directement a la page d'acceuil

    #[Route('/refresh', name: 'app_game_refresh')] 
    public function refresh(): Response
    {
        return $this->redirectToRoute('app_home');
    }
}