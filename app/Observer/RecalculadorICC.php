<?php

namespace App\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class RecalculadorICC implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        // Fórmula simplificada: ICC = peso / (edad_meses * factor_raza)
        $icc = $registro->peso_kg / 100;
        Log::info("ICC recalculado para animal #{$registro->animal_id}: {$icc}");
    }
}
