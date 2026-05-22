<?php

namespace App\Entity;

use App\Repository\VeloRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VeloRepository::class)]
class Velo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $numVelo = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateMiseEnCirculation = null;

    #[ORM\Column]
    private ?bool $enMaintenance = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumVelo(): ?string
    {
        return $this->numVelo;
    }

    public function setNumVelo(string $numVelo): static
    {
        $this->numVelo = $numVelo;

        return $this;
    }

    public function getDateMiseEnCirculation(): ?\DateTime
    {
        return $this->dateMiseEnCirculation;
    }

    public function setDateMiseEnCirculation(\DateTime $dateMiseEnCirculation): static
    {
        $this->dateMiseEnCirculation = $dateMiseEnCirculation;

        return $this;
    }

    public function isEnMaintenance(): ?bool
    {
        return $this->enMaintenance;
    }

    public function setEnMaintenance(bool $enMaintenance): static
    {
        $this->enMaintenance = $enMaintenance;

        return $this;
    }

}
