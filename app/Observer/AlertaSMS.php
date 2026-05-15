<?php

namespace App\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

/**
 * Cuarto observador agregado sin modificar RegistroPesoSubject ni observadores existentes.
 */
class AlertaSMS implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        Log::info("SMS enviado: peso {$registro->peso_kg} kg registrado para animal #{$registro->animal_id}.");
    }
}
