<?php

namespace Tests\Unit;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use App\Observer\RegistroPesoSubject;
use Mockery;
use Tests\TestCase;

class ObserverTest extends TestCase
{
    public function test_todos_los_observadores_suscritos_reciben_la_llamada(): void
    {
        $subject = new RegistroPesoSubject();

        $observador1 = Mockery::mock(IRegistroPesoObserver::class);
        $observador2 = Mockery::mock(IRegistroPesoObserver::class);
        $observador3 = Mockery::mock(IRegistroPesoObserver::class);

        $registro = new RegistroPeso();
        $registro->animal_id = 1;
        $registro->peso_kg   = 350.5;
        $registro->fecha     = '2026-05-15';

        $observador1->shouldReceive('onPesoRegistrado')->once()->with($registro);
        $observador2->shouldReceive('onPesoRegistrado')->once()->with($registro);
        $observador3->shouldReceive('onPesoRegistrado')->once()->with($registro);

        $subject->suscribir($observador1);
        $subject->suscribir($observador2);
        $subject->suscribir($observador3);

        $subject->registrarPeso($registro);

        $this->addToAssertionCount(
            Mockery::getContainer()->mockery_getExpectationCount()
        );
    }

    public function test_observador_desuscrito_no_recibe_la_llamada(): void
    {
        $subject = new RegistroPesoSubject();

        $observador1 = Mockery::mock(IRegistroPesoObserver::class);
        $observador2 = Mockery::mock(IRegistroPesoObserver::class);

        $registro = new RegistroPeso();
        $registro->animal_id = 2;
        $registro->peso_kg   = 400.0;

        $observador1->shouldReceive('onPesoRegistrado')->once()->with($registro);
        $observador2->shouldReceive('onPesoRegistrado')->never();

        $subject->suscribir($observador1);
        $subject->suscribir($observador2);
        $subject->desuscribir($observador2);

        $subject->registrarPeso($registro);

        $this->addToAssertionCount(
            Mockery::getContainer()->mockery_getExpectationCount()
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
