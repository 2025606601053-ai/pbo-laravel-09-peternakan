<?php

namespace App\Domain\Livestock;

use App\Exceptions\InvalidLivestockStateException;
use App\Interfaces\FeedRationInterface;
use App\Interfaces\HarvestableInterface;
use App\Traits\HasFarmAuditAndFormat;

abstract class Livestock implements FeedRationInterface, HarvestableInterface
{
    use HasFarmAuditAndFormat;

    protected string $tagCode;
    private int $population;
    private float $averageWeightKg;

    public function __construct(string $tagCode, int $population, float $averageWeightKg)
    {
        if (trim($tagCode) === '') {
            throw new InvalidLivestockStateException('Kode tag ternak tidak boleh kosong.');
        }
        if ($population <= 0) {
            throw new InvalidLivestockStateException('Populasi ternak harus lebih dari 0 ekor.');
        }
        if ($averageWeightKg <= 0) {
            throw new InvalidLivestockStateException('Bobot rata-rata ternak harus lebih dari 0 kg.');
        }

        $this->tagCode = strtoupper(trim($tagCode));
        $this->population = $population;
        $this->averageWeightKg = $averageWeightKg;
    }

    public function getTagCode(): string
    {
        return $this->tagCode;
    }

    public function getPopulation(): int
    {
        return $this->population;
    }

    public function setPopulation(int $population): void
    {
        if ($population <= 0) {
            throw new InvalidLivestockStateException('Populasi ternak harus lebih dari 0 ekor.');
        }
        $this->population = $population;
    }

    public function getAverageWeightKg(): float
    {
        return $this->averageWeightKg;
    }

    public function setAverageWeightKg(float $weightKg): void
    {
        if ($weightKg <= 0) {
            throw new InvalidLivestockStateException('Bobot rata-rata ternak harus lebih dari 0 kg.');
        }
        $this->averageWeightKg = $weightKg;
    }

    abstract public function categoryLabel(): string;
}