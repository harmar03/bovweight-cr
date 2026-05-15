<?php

namespace App\Contracts;

use App\Models\Raza;

interface IRazaFactory
{
    public function create(string $nombreRaza): Raza;
}
