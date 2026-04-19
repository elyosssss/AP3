<?php

namespace App\Entity;

use App\Repository\JeuRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JeuRepository::class)]
class Jeu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * @var Collection<int, Score>
     */
    #[ORM\ManyToMany(targetEntity: Score::class, mappedBy: 'lesJeux')]
    private Collection $lesScores;

    #[ORM\ManyToOne]
    private ?Statut $leStatuts = null;

    #[ORM\ManyToOne(inversedBy: 'lejeu')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypeJeu $LesTypes = null;

    public function __construct()
    {
        $this->lesScores = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * @return Collection<int, Score>
     */
    public function getLesScores(): Collection
    {
        return $this->lesScores;
    }

    public function addLesScore(Score $lesScore): static
    {
        if (!$this->lesScores->contains($lesScore)) {
            $this->lesScores->add($lesScore);
            $lesScore->addLesJeux($this);
        }

        return $this;
    }

    public function removeLesScore(Score $lesScore): static
    {
        if ($this->lesScores->removeElement($lesScore)) {
            $lesScore->removeLesJeux($this);
        }

        return $this;
    }

    public function getLeStatuts(): ?Statut
    {
        return $this->leStatuts;
    }

    public function setLeStatuts(?Statut $leStatuts): static
    {
        $this->leStatuts = $leStatuts;

        return $this;
    }

    public function getLesTypes(): ?TypeJeu
    {
        return $this->LesTypes;
    }

    public function setLesTypes(?TypeJeu $LesTypes): static
    {
        $this->LesTypes = $LesTypes;

        return $this;
    }
}
