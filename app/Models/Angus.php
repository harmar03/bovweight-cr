<?php

namespace App\Models;

class Angus extends Raza
{
    public function getNombre(): string
    {
        return 'Angus';
    }

    public function getDescripcion(): string
    {
        return 'Raza de origen escocés, excelente calidad de carne, incluida en programa SENASA.';
    }
}
