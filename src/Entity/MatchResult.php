<?php

namespace App\Entity;

use App\Repository\MatchResultRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MatchResultRepository::class)]
class MatchResult
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $equipe_domicile_id = null;

    #[ORM\Column]
    private ?int $score_domicile = null;

    #[ORM\Column]
    private ?int $equipe_exterieur_id = null;

    #[ORM\Column]
    private ?int $score_exterieur = null;

    #[ORM\Column]
    private ?\DateTime $date_match = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEquipeDomicileId(): ?int
    {
        return $this->equipe_domicile_id;
    }

    public function setEquipeDomicileId(int $equipe_domicile_id): static
    {
        $this->equipe_domicile_id = $equipe_domicile_id;

        return $this;
    }

    public function getScoreDomicile(): ?int
    {
        return $this->score_domicile;
    }

    public function setScoreDomicile(int $score_domicile): static
    {
        $this->score_domicile = $score_domicile;

        return $this;
    }

    public function getEquipeExterieurId(): ?int
    {
        return $this->equipe_exterieur_id;
    }

    public function setEquipeExterieurId(int $equipe_exterieur_id): static
    {
        $this->equipe_exterieur_id = $equipe_exterieur_id;

        return $this;
    }

    public function getScoreExterieur(): ?int
    {
        return $this->score_exterieur;
    }

    public function setScoreExterieur(int $score_exterieur): static
    {
        $this->score_exterieur = $score_exterieur;

        return $this;
    }

    public function getDateMatch(): ?\DateTime
    {
        return $this->date_match;
    }

    public function setDateMatch(\DateTime $date_match): static
    {
        $this->date_match = $date_match;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
}
