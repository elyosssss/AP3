<?php

namespace App\Entity;

use App\Repository\EquipeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EquipeRepository::class)]
class Equipe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $_nbPlaces = null;

    /**
     * @var Collection<int, Score>
     */
    #[ORM\OneToMany(targetEntity: Score::class, mappedBy: 'lesEquipes')]
    private Collection $lesScores;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'lesEquipes')]
    private Collection $lesEleves;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?User $leCapitaine = null;

    public function __construct()
    {
        $this->lesScores = new ArrayCollection();
        $this->lesEleves = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNbPlaces(): ?int
    {
        return $this->_nbPlaces;
    }

    public function setNbPlaces(int $_nbPlaces): static
    {
        $this->_nbPlaces = $_nbPlaces;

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
            $lesScore->setLesEquipes($this);
        }

        return $this;
    }

    public function removeLesScore(Score $lesScore): static
    {
        if ($this->lesScores->removeElement($lesScore)) {
            // set the owning side to null (unless already changed)
            if ($lesScore->getLesEquipes() === $this) {
                $lesScore->setLesEquipes(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getLesEleves(): Collection
    {
        return $this->lesEleves;
    }

    public function addLesElefe(User $lesElefe): static
    {
        if (!$this->lesEleves->contains($lesElefe)) {
            $this->lesEleves->add($lesElefe);
            $lesElefe->setLesEquipes($this);
        }

        return $this;
    }

    public function removeLesElefe(User $lesElefe): static
    {
        if ($this->lesEleves->removeElement($lesElefe)) {
            // set the owning side to null (unless already changed)
            if ($lesElefe->getLesEquipes() === $this) {
                $lesElefe->setLesEquipes(null);
            }
        }

        return $this;
    }

    public function getLeCapitaine(): ?User
    {
        return $this->leCapitaine;
    }

    public function setLeCapitaine(?User $leCapitaine): static
    {
        $this->leCapitaine = $leCapitaine;

        return $this;
    }
}
