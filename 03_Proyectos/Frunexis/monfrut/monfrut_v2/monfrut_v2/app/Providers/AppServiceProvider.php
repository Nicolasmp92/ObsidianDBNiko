<?php

namespace App\Providers;

use App\Models\Data\Estado;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $urlInformes = 'https://monfrutv2.qcmanager.cl';
            view()->share('urlInformes', $urlInformes);


        $urlLogin = 'https://monfrutv2.qcmanager.cl';
            view()->share('urlLogin', $urlLogin);

        $estados = Estado::orderBy('id')->get();
		    view()->share('estados', $estados);

        $imgLogin = 'https://qcmanager.cl/monfrut_v2/public/img/login/login_5.jpg';
            view()->share('imgLogin', $imgLogin);

        $imgExportadora = 'https://qcmanager.cl/monfrut_v2/storage/app/';
            view()->share('imgExportadora', $imgExportadora);


        $DescargaConsolidadosDespachos = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Despachos/";
            view()->share('DescargaConsolidadosDespachos', $DescargaConsolidadosDespachos);


        $controlesPacking = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/ControlesPacking/";
            view()->share('controlesPacking', $controlesPacking);


        $selladosBolsas = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/SelladosBolsas/";
            view()->share('selladosBolsas', $selladosBolsas);


        $imgInspecciones = "https://qcmanager.cl/monfrut_v2/storage/app/";
            view()->share('imgInspecciones', $imgInspecciones);

        $DescargaConsolidadosCerezas = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Cerezas/";
            view()->share('DescargaConsolidadosCerezas', $DescargaConsolidadosCerezas);

        $DescargaConsolidadosCarozos = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Carozos/";
            view()->share('DescargaConsolidadosCarozos', $DescargaConsolidadosCarozos);

        $DescargaConsolidadosDagen = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Dagen/";
            view()->share('DescargaConsolidadosDagen', $DescargaConsolidadosDagen);

        $DescargaConsolidadosManzanas = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Manzanas/";
            view()->share('DescargaConsolidadosManzanas', $DescargaConsolidadosManzanas);


        $DescargaConsolidadosPeras = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Peras/";
            view()->share('DescargaConsolidadosPeras', $DescargaConsolidadosPeras);


        $DescargaConsolidadosPreCosechas = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/PreCosechas/";
            view()->share('DescargaConsolidadosPreCosechas', $DescargaConsolidadosPreCosechas);


        $DescargaConsolidadosHidrocooler = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Hidrocooler/";
            view()->share('DescargaConsolidadosHidrocooler', $DescargaConsolidadosHidrocooler);

        $DescargaConsolidadosSadema = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Sadema/";
            view()->share('DescargaConsolidadosSadema', $DescargaConsolidadosSadema);


        $DescargaConsolidadosNueces  = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Nueces/";
            view()->share('DescargaConsolidadosNueces', $DescargaConsolidadosNueces );


        $DescargaConsolidadosAplicadores = "https://qcmanager.cl/monfrut_v2/storage/app/Descargas/Aplicadores/";
            view()->share('DescargaConsolidadosAplicadores', $DescargaConsolidadosAplicadores);


    }





}
