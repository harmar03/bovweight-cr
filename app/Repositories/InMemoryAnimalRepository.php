<?php

namespace App\Repositories;

use App\Contracts\IAnimalRepository;
use App\Models\Animal;

class InMemoryAnimalRepository implements IAnimalRepository
{
    private array $animales = [];

    public function findByArete(string $arete): ?Animal
    {
        foreach ($this->animales as $animal) {
            if ($animal->arete === $arete) {
                return $animal;
            }
        }
        return null;
    }

    public function findAllByRancho(int $ranchoId): array
    {
        return array_values(array_filter(
            $this->animales,
            fn(Animal $a) => $a->rancho_id === $ranchoId
        ));
    }

    public function save(Animal $animal): void
    {
        $this->animales[$animal->arete] = $animal;
    }

    public function delete(int $id): void
    {
        $this->animales = array_filter(
            $this->animales,
            fn(Animal $a) => $a->id !== $id
        );
    }
}
