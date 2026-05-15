<?php

namespace App\Models;

class Nelore extends Raza
{
    public function getNombre(): string
    {
        return 'Nelore';
    }

    public function getDescripcion(): string
    {
        return 'Raza bovina cebú de origen brasileño, alta resistencia y productividad.';
    }
}
