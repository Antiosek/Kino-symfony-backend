<?php

namespace App\Entity;

use App\Repository\SalaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SalaRepository::class)]
class Sala
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nazwa = null;

    #[ORM\Column]
    private ?int $rzedy = null;

    #[ORM\Column]
    private ?int $miejscaWRzedzie = null;

    #[ORM\OneToMany(mappedBy: 'sala', targetEntity: Miejsce::class, cascade: ['persist', 'remove'])]
    private Collection $miejsca;

    #[ORM\ManyToMany(targetEntity: Film::class, inversedBy: 'sale', cascade: ['persist', 'remove'])]
    private Collection $filmy;

    public function __construct()
    {
        $this->miejsca = new ArrayCollection();
        $this->filmy = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getRzedy(): ?int
    {
        return $this->rzedy;
    }

    public function setRzedy(int $rzedy): static
    {
        $this->rzedy = $rzedy;

        return $this;
    }

    public function getMiejscaWRzedzie(): ?int
    {
        return $this->miejscaWRzedzie;
    }

    public function setMiejscaWRzedzie(int $miejscaWRzedzie): static
    {
        $this->miejscaWRzedzie = $miejscaWRzedzie;

        return $this;
    }

    /**
     * @return Collection<int, Miejsce>
     */
    public function getMiejsca(): Collection
    {
        return $this->miejsca;
    }

    public function addMiejsce(Miejsce $miejsce): static
    {
        if (!$this->miejsca->contains($miejsce)) {
            $this->miejsca->add($miejsce);
            $miejsce->setSala($this);
        }

        return $this;
    }

    public function removeMiejsce(Miejsce $miejsce): static
    {
        if ($this->miejsca->removeElement($miejsce)) {
            // Set the owning side to null (unless already changed)
            if ($miejsce->getSala() === $this) {
                $miejsce->setSala(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Film>
     */
    public function getFilmy(): Collection
    {
        return $this->filmy;
    }

    public function addFilm(Film $film): static
    {
        if (!$this->filmy->contains($film)) {
            $this->filmy->add($film);
        }

        return $this;
    }

    public function removeFilm(Film $film): static
    {
        $this->filmy->removeElement($film);

        return $this;
    }
}
