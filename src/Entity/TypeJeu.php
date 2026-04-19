<?php

namespace App\Entity;

use App\Repository\TypeJeuRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeJeuRepository::class)]
class TypeJeu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Jeu>
     */
    #[ORM\OneToMany(targetEntity: Jeu::class, mappedBy: 'LesTypes')]
    private Collection $lejeu;

    public function __construct()
    {
        $this->lejeu = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Jeu>
     */
    public function getLejeu(): Collection
    {
        return $this->lejeu;
    }

    public function addLejeu(Jeu $lejeu): static
    {
        if (!$this->lejeu->contains($lejeu)) {
            $this->lejeu->add($lejeu);
            $lejeu->setLesTypes($this);
        }

        return $this;
    }

    public function removeLejeu(Jeu $lejeu): static
    {
        if ($this->lejeu->removeElement($lejeu)) {
            // set the owning side to null (unless already changed)
            if ($lejeu->getLesTypes() === $this) {
                $lejeu->setLesTypes(null);
            }
        }

        return $this;
    }
}
