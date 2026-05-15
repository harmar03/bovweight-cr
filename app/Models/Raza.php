<?php

namespace App\Models;

abstract class Raza
{
    abstract public function getNombre(): string;
    abstract public function getDescripcion(): string;
}
