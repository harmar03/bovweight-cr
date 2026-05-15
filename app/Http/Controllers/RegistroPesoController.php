<?php

namespace App\Http\Controllers;

use App\Models\RegistroPeso;
use App\Observer\ActualizadorDashboard;
use App\Observer\AlertaSMS;
use App\Observer\NotificadorPropietario;
use App\Observer\RecalculadorICC;
use App\Observer\RegistroPesoSubject;
use App\Observer\WebhookSenasa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegistroPesoController extends Controller
{
    public function __construct(
        private readonly RegistroPesoSubject $subject,
    ) {
        $this->subject->suscribir(new NotificadorPropietario());
        $this->subject->suscribir(new RecalculadorICC());
        $this->subject->suscribir(new WebhookSenasa());
        // Cuarto observador: se agrega sin tocar los anteriores ni el Subject
        $this->subject->suscribir(new AlertaSMS());
    }

    public function store(Request $request): JsonResponse
    {
        $registro             = new RegistroPeso();
        $registro->animal_id  = $request->input('animal_id');
        $registro->peso_kg    = $request->input('peso_kg');
        $registro->fecha      = $request->input('fecha', now()->toDateString());
        $registro->metodo_estimacion = $request->input('metodo_estimacion', 'manual');

        $this->subject->registrarPeso($registro);

        return response()->json(['message' => 'Peso registrado y observadores notificados.']);
    }
}
