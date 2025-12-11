<?php

namespace App\Entity;

use App\Repository\RezerwacjaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RezerwacjaRepository::class)]
class Rezerwacja
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $email = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $czasRezerwacji = null;

    #[ORM\ManyToOne(inversedBy: 'rezerwacjas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Sala $sala = null;

    /**
     * @var Collection<int, Miejsce>
     */
    #[ORM\ManyToMany(targetEntity: Miejsce::class, inversedBy: 'rezerwacjas')]
    private Collection $miejsca;

    public function __construct()
    {
        $this->miejsca = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getCzasRezerwacji(): ?\DateTimeImmutable
    {
        return $this->czasRezerwacji;
    }

    public function setCzasRezerwacji(\DateTimeImmutable $czasRezerwacji): static
    {
        $this->czasRezerwacji = $czasRezerwacji;

        return $this;
    }

    public function getSala(): ?Sala
    {
        return $this->sala;
    }

    public function setSala(?Sala $sala): static
    {
        $this->sala = $sala;

        return $this;
    }

    /**
     * @return Collection<int, Miejsce>
     */
    public function getMiejsca(): Collection
    {
        return $this->miejsca;
    }

    public function addMiejsca(Miejsce $miejsca): static
    {
        if (!$this->miejsca->contains($miejsca)) {
            $this->miejsca->add($miejsca);
        }

        return $this;
    }

    public function removeMiejsca(Miejsce $miejsca): static
    {
        $this->miejsca->removeElement($miejsca);

        return $this;
    }
}
