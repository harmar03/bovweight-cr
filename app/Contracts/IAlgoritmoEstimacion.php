<?php

namespace App\Contracts;

use App\Strategy\ResultadoEstimacion;

interface IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion;
}
