<?php

namespace App\Strategy;

use App\Contracts\IAlgoritmoEstimacion;

class AlgoritmoRegresionLineal implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        // Fórmula simplificada: peso = (perímetro_torácico * 2.1) - 45
        $perimetro = $datosEntrada['perimetro_toracico_cm'] ?? 150;

        $pesoEstimado = ($perimetro * 2.1) - 45;

        return new ResultadoEstimacion(
            pesoKg: round(max(0, $pesoEstimado), 2),
            confianzaPorcentaje: 78.0,
            metodoUsado: 'regresion_lineal',
        );
    }
}
