<?php

namespace App\Factory;

use App\Contracts\IRazaFactory;
use App\Models\Angus;
use App\Models\Brahman;
use App\Models\Nelore;
use App\Models\Raza;
use InvalidArgumentException;

class RazaFactory implements IRazaFactory
{
    private array $razas = [
        'brahman' => Brahman::class,
        'nelore'  => Nelore::class,
        'angus'   => Angus::class,
    ];

    public function create(string $nombreRaza): Raza
    {
        $clave = strtolower($nombreRaza);

        if (!isset($this->razas[$clave])) {
            throw new InvalidArgumentException("Raza '{$nombreRaza}' no registrada en el sistema.");
        }

        $clase = $this->razas[$clave];
        return new $clase();
    }
}
