<?php

namespace App\Entity;

use App\Enum\StatutMatch;
use App\Repository\GameRepository;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Table(name: 'matchs')] // Liaison explicite à la table "matchs" 
#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Equipe::class)]
    #[ORM\JoinColumn(name: 'equipe_domicile_id', referencedColumnName: 'id', nullable: false)]
    private ?Equipe $equipeDomicile = null;

    #[ORM\Column]
    private ?int $scoreDomicile = null;

    #[ORM\ManyToOne(targetEntity: Equipe::class)]
    #[ORM\JoinColumn(name: 'equipe_exterieur_id', referencedColumnName: 'id', nullable: false)]
    private ?Equipe $equipeExterieur = null;

    #[ORM\Column]
    private ?int $scoreExterieur = null;

    #[ORM\Column(type: 'string', enumType: StatutMatch::class)]
    private ?StatutMatch $statut = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEquipeDomicile(): ?Equipe
    {
        return $this->equipeDomicile;
    }

    public function getScoreDomicile(): ?int
    {
        return $this->scoreDomicile;
    }

    public function getEquipeExterieur(): ?Equipe
    {
        return $this->equipeExterieur;
    }

    public function getScoreExterieur(): ?int
    {
        return $this->scoreExterieur;
    }

    public function getStatut(): ?StatutMatch
    {
        return $this->statut;
    }

    public function setEquipeDomicile(?Equipe $equipeDomicile): static
    {
        $this->equipeDomicile = $equipeDomicile;

        return $this;
    }

    public function setScoreDomicile(int $scoreDomicile): static
    {
        $this->scoreDomicile = $scoreDomicile;

        return $this;
    }

    public function setEquipeExterieur(?Equipe $equipeExterieur): static
    {
        $this->equipeExterieur = $equipeExterieur;

        return $this;
    }

    public function setScoreExterieur(int $scoreExterieur): static
    {
        $this->scoreExterieur = $scoreExterieur;

        return $this;
    }

    public function setStatut(StatutMatch $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
}