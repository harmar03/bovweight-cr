<?php

namespace App\Http\Controllers;

use App\Contracts\IRazaFactory;
use App\Contracts\IAnimalRepository;
use App\Models\Animal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function __construct(
        private readonly IRazaFactory $razaFactory,
        private readonly IAnimalRepository $animalRepository,
    ) {}

    public function store(Request $request): JsonResponse
    {
        $raza = $this->razaFactory->create($request->input('raza'));

        $animal = new Animal();
        $animal->arete     = $request->input('arete');
        $animal->nombre    = $request->input('nombre');
        $animal->rancho_id = $request->input('rancho_id');
        $animal->raza      = $raza->getNombre();

        $this->animalRepository->save($animal);

        return response()->json(['message' => 'Animal registrado', 'raza' => $raza->getNombre()]);
    }

    public function show(string $arete): JsonResponse
    {
        $animal = $this->animalRepository->findByArete($arete);

        if ($animal === null) {
            return response()->json(['message' => 'Animal no encontrado'], 404);
        }

        return response()->json($animal);
    }
}
