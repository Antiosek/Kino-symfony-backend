<?php

namespace App\Entity;

use App\Repository\FilmRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FilmRepository::class)]
class Film
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $tytul = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $opis = null;

    #[ORM\Column]
    private ?int $czasTrwania = null;

    #[ORM\ManyToMany(targetEntity: Sala::class, mappedBy: 'filmy')]
    private Collection $sale;

    public function __construct()
    {
        $this->sale = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTytul(): ?string
    {
        return $this->tytul;
    }

    public function setTytul(string $tytul): static
    {
        $this->tytul = $tytul;

        return $this;
    }

    public function getOpis(): ?string
    {
        return $this->opis;
    }

    public function setOpis(?string $opis): static
    {
        $this->opis = $opis;

        return $this;
    }

    public function getCzasTrwania(): ?int
    {
        return $this->czasTrwania;
    }

    public function setCzasTrwania(int $czasTrwania): static
    {
        $this->czasTrwania = $czasTrwania;

        return $this;
    }

    /**
     * @return Collection<int, Sala>
     */
    public function getSale(): Collection
    {
        return $this->sale;
    }

    public function addSala(Sala $sala): static
    {
        if (!$this->sale->contains($sala)) {
            $this->sale->add($sala);
            $sala->addFilm($this);
        }

        return $this;
    }

    public function removeSala(Sala $sala): static
    {
        if ($this->sale->removeElement($sala)) {
            $sala->removeFilm($this);
        }

        return $this;
    }
}
