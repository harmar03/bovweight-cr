<?php

namespace App\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;

class RegistroPesoSubject
{
    private array $observadores = [];

    public function suscribir(IRegistroPesoObserver $observador): void
    {
        $this->observadores[] = $observador;
    }

    public function desuscribir(IRegistroPesoObserver $observador): void
    {
        $this->observadores = array_filter(
            $this->observadores,
            fn($o) => $o !== $observador
        );
    }

    public function registrarPeso(RegistroPeso $registro): void
    {
        $this->notificar($registro);
    }

    private function notificar(RegistroPeso $registro): void
    {
        foreach ($this->observadores as $observador) {
            $observador->onPesoRegistrado($registro);
        }
    }
}
