<?php

namespace App\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class NotificadorPropietario implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        Log::info("Email enviado al propietario: nuevo peso {$registro->peso_kg} kg registrado para animal #{$registro->animal_id}.");
    }
}
