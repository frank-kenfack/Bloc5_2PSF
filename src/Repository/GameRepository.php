<?php

namespace App\Repository;

use App\Entity\Game;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class GameRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Game::class);
    }

    public function findAllWithTeams(): array
    {        
        // 'g' est un alias pour l'entité Game (notre table 'matchs').
        return $this->createQueryBuilder('g')
           
            // 'dom' est l'alias pour l'équipe domicile, 'ext' pour l'équipe extérieur.
            ->addSelect('dom', 'ext')

            // Jointure avec la relation 'equipeDomicile' de l'entité Game.
            ->leftJoin('g.equipeDomicile', 'dom')

            // Jointure avec la relation 'equipeExterieur' de l'entité Game.
            ->leftJoin('g.equipeExterieur', 'ext')

            // On trie les résultats pour afficher les plus récents en premier.
            ->orderBy('g.id', 'DESC')

            // Execution de la requete
            ->getQuery()

            // Recuperation des resultats sous forme d'un tableau objet
            ->getResult();
    }
}