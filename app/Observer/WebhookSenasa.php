<?php

namespace App\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class WebhookSenasa implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        Log::info("Webhook disparado a SENASA: animal #{$registro->animal_id}, peso {$registro->peso_kg} kg, fecha {$registro->fecha}.");
    }
}
