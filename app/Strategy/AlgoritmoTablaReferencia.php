<?php

namespace App\Strategy;

use App\Contracts\IAlgoritmoEstimacion;

class AlgoritmoTablaReferencia implements IAlgoritmoEstimacion
{
    private array $tabla = [
        100 => 180,
        120 => 220,
        140 => 270,
        160 => 330,
        180 => 400,
        200 => 480,
    ];

    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $perimetro = $datosEntrada['perimetro_toracico_cm'] ?? 150;

        $pesoEstimado = $this->interpolar($perimetro);

        return new ResultadoEstimacion(
            pesoKg: round($pesoEstimado, 2),
            confianzaPorcentaje: 65.0,
            metodoUsado: 'tabla_referencia',
        );
    }

    private function interpolar(float $perimetro): float
    {
        $claves = array_keys($this->tabla);
        sort($claves);

        if ($perimetro <= $claves[0]) {
            return $this->tabla[$claves[0]];
        }

        $ultimo = end($claves);
        if ($perimetro >= $ultimo) {
            return $this->tabla[$ultimo];
        }

        foreach ($claves as $i => $clave) {
            if ($perimetro <= $clave) {
                $anterior = $claves[$i - 1];
                $fraccion = ($perimetro - $anterior) / ($clave - $anterior);
                return $this->tabla[$anterior] + $fraccion * ($this->tabla[$clave] - $this->tabla[$anterior]);
            }
        }

        return 0;
    }
}
