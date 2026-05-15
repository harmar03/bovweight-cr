<?php

namespace App\Strategy;

use App\Contracts\IAlgoritmoEstimacion;

class AlgoritmoYolov8 implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        // Simula llamada HTTP al servicio YOLOv8
        $anchoCm = $datosEntrada['ancho_cm'] ?? 80;
        $largoCm  = $datosEntrada['largo_cm'] ?? 120;

        $pesoEstimado = ($anchoCm * $largoCm * 0.035);

        return new ResultadoEstimacion(
            pesoKg: round($pesoEstimado, 2),
            confianzaPorcentaje: 92.5,
            metodoUsado: 'yolov8',
        );
    }
}
