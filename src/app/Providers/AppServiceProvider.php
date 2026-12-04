<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Models\Categoria;
use Illuminate\Support\ServiceProvider;
//use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.header', function ($view) {
            $listaCategoria = Categoria::where('status_categoria', 'ATIVO')
            ->orderBy('nome_categoria')
            ->get();

            //dd($listaCategoria);
            //var_dump($listaCategoria);

              $view->with('lista', $listaCategoria);
        });    
    }
}
