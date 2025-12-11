<?php

namespace App\Entity;

use App\Repository\MiejsceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MiejsceRepository::class)]
class Miejsce
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $rzad = null;

    #[ORM\Column]
    private ?int $numer = null;

    #[ORM\ManyToOne(inversedBy: 'miejsca')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Sala $sala = null;

    /**
     * @var Collection<int, Rezerwacja>
     */
    #[ORM\ManyToMany(targetEntity: Rezerwacja::class, mappedBy: 'miejsca')]
    private Collection $rezerwacjas;

    public function __construct()
    {
        $this->rezerwacjas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRzad(): ?int
    {
        return $this->rzad;
    }

    public function setRzad(int $rzad): static
    {
        $this->rzad = $rzad;

        return $this;
    }

    public function getNumer(): ?int
    {
        return $this->numer;
    }

    public function setNumer(int $numer): static
    {
        $this->numer = $numer;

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
     * @return Collection<int, Rezerwacja>
     */
    public function getRezerwacjas(): Collection
    {
        return $this->rezerwacjas;
    }

    public function addRezerwacja(Rezerwacja $rezerwacja): static
    {
        if (!$this->rezerwacjas->contains($rezerwacja)) {
            $this->rezerwacjas->add($rezerwacja);
            $rezerwacja->addMiejsca($this);
        }

        return $this;
    }

    public function removeRezerwacja(Rezerwacja $rezerwacja): static
    {
        if ($this->rezerwacjas->removeElement($rezerwacja)) {
            $rezerwacja->removeMiejsca($this);
        }

        return $this;
    }
}
