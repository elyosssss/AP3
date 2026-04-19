<?php

namespace App\Entity;

use App\Repository\CompetitionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CompetitionRepository::class)]
class Competition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $_dateDeb = null;

    #[ORM\Column]
    private ?\DateTime $_dateFin = null;

    #[ORM\ManyToOne(inversedBy: 'laCompetition')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Professeur $lesFrofs = null;

    /**
     * @var Collection<int, Score>
     */
    #[ORM\ManyToMany(targetEntity: Score::class, mappedBy: 'laCompetition')]
    private Collection $lesScores;

    public function __construct()
    {
        $this->lesScores = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateDeb(): ?\DateTime
    {
        return $this->_dateDeb;
    }

    public function setDateDeb(\DateTime $_dateDeb): static
    {
        $this->_dateDeb = $_dateDeb;

        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->_dateFin;
    }

    public function setDateFin(\DateTime $_dateFin): static
    {
        $this->_dateFin = $_dateFin;

        return $this;
    }

    public function getLesFrofs(): ?Professeur
    {
        return $this->lesFrofs;
    }

    public function setLesFrofs(?Professeur $lesFrofs): static
    {
        $this->lesFrofs = $lesFrofs;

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
            $lesScore->addLaCompetition($this);
        }

        return $this;
    }

    public function removeLesScore(Score $lesScore): static
    {
        if ($this->lesScores->removeElement($lesScore)) {
            $lesScore->removeLaCompetition($this);
        }

        return $this;
    }
}
