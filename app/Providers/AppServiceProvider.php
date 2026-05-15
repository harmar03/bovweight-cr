<?php

namespace App\Providers;

use App\Contracts\IAlgoritmoEstimacion;
use App\Contracts\IAnimalRepository;
use App\Contracts\IRazaFactory;
use App\Factory\RazaFactory;
use App\Repositories\EloquentAnimalRepository;
use App\Strategy\AlgoritmoYolov8;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Factory: singleton, un único punto de creación de razas
        $this->app->singleton(IRazaFactory::class, RazaFactory::class);

        // Repository: bind de interfaz a implementación Eloquent
        $this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);

        // Strategy: algoritmo por defecto es YOLOv8
        $this->app->bind(IAlgoritmoEstimacion::class, AlgoritmoYolov8::class);
    }

    public function boot(): void
    {
        //
    }
}
