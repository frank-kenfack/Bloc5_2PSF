<?php

namespace App\Controller;

use App\Repository\MatchResultRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MatchController extends AbstractController
{

    #[Route('/', name: 'app_match_list')]
     
    public function index(MatchResultRepository $matchRepository): Response
    {
        $matches = $matchRepository->findBy([], ['date_match' => 'DESC']);

        return $this->render('match/index.html.twig', [
            'matches' => $matches,
            'error' => null,
        ]);
    }

    
    #[Route('/refresh', name: 'app_match_refresh')]
     
    public function refresh(): Response
    {
        return $this->redirectToRoute('app_match_list');
    }
}