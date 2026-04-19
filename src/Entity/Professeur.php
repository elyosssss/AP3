<?php

namespace App\Entity;

use App\Repository\ProfesseurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProfesseurRepository::class)]
class Professeur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Competition>
     */
    #[ORM\OneToMany(targetEntity: Competition::class, mappedBy: 'lesFrofs')]
    private Collection $laCompetition;

    public function __construct()
    {
        $this->laCompetition = new ArrayCollection();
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
            $laCompetition->setLesFrofs($this);
        }

        return $this;
    }

    public function removeLaCompetition(Competition $laCompetition): static
    {
        if ($this->laCompetition->removeElement($laCompetition)) {
            // set the owning side to null (unless already changed)
            if ($laCompetition->getLesFrofs() === $this) {
                $laCompetition->setLesFrofs(null);
            }
        }

        return $this;
    }
}
