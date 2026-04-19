<?php

namespace App\Entity;

use App\Repository\ScoreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ScoreRepository::class)]
class Score
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Competition>
     */
    #[ORM\ManyToMany(targetEntity: Competition::class, inversedBy: 'lesScores')]
    private Collection $laCompetition;

    /**
     * @var Collection<int, Jeu>
     */
    #[ORM\ManyToMany(targetEntity: Jeu::class, inversedBy: 'lesScores')]
    private Collection $lesJeux;

    #[ORM\ManyToOne(inversedBy: 'lesScores')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Equipe $lesEquipes = null;

    public function __construct()
    {
        $this->laCompetition = new ArrayCollection();
        $this->lesJeux = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Competition>
     */
    public function getLaCompetition(): Collection
    {
        return $this->laCompetition;
    }

    public function addLaCompetition(Competition $laCompetition): static
    {
        if (!$this->laCompetition->contains($laCompetition)) {
            $this->laCompetition->add($laCompetition);
        }

        return $this;
    }

    public function removeLaCompetition(Competition $laCompetition): static
    {
        $this->laCompetition->removeElement($laCompetition);

        return $this;
    }

    /**
     * @return Collection<int, Jeu>
     */
    public function getLesJeux(): Collection
    {
        return $this->lesJeux;
    }

    public function addLesJeux(Jeu $lesJeux): static
    {
        if (!$this->lesJeux->contains($lesJeux)) {
            $this->lesJeux->add($lesJeux);
        }

        return $this;
    }

    public function removeLesJeux(Jeu $lesJeux): static
    {
        $this->lesJeux->removeElement($lesJeux);

        return $this;
    }

    public function getLesEquipes(): ?Equipe
    {
        return $this->lesEquipes;
    }

    public function setLesEquipes(?Equipe $lesEquipes): static
    {
        $this->lesEquipes = $lesEquipes;

        return $this;
    }
}
