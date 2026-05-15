<?php

namespace App\Services;

use App\Contracts\IAnimalRepository;

class ReporteService
{
    public function __construct(
        private readonly IAnimalRepository $animalRepository,
    ) {}

    public function generarReportePorRancho(int $ranchoId): array
    {
        $animales = $this->animalRepository->findAllByRancho($ranchoId);

        return array_map(fn($animal) => [
            'arete'          => $animal->arete,
            'nombre'         => $animal->nombre,
            'total_registros' => count($animal->registrosPeso ?? []),
        ], $animales);
    }

    public function buscarAnimalPorArete(string $arete): ?array
    {
        $animal = $this->animalRepository->findByArete($arete);

        if ($animal === null) {
            return null;
        }

        return [
            'arete'  => $animal->arete,
            'nombre' => $animal->nombre,
            'raza'   => $animal->raza,
        ];
    }
}
