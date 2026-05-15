<?php

namespace App\Models;

class Brahman extends Raza
{
    public function getNombre(): string
    {
        return 'Brahman';
    }

    public function getDescripcion(): string
    {
        return 'Raza cebuina de origen indio, adaptada a climas tropicales.';
    }
}
