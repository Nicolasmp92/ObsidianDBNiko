<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



//**********************************SECADORES NUECES*****************************************//
Route::get('secadores/muestras/',                 'Api\ApiMuestrasSecadoresController@Index');










//**********************************RUTAS CEREZAS*****************************************//
//RECEPCION
Route::get('/json/cerezas/recepciones/',                 'Api\ApiCerezasController@Index');
Route::get('/json/cerezas/recepciones/muestras/',        'Api\ApiCerezasController@Muestras');
Route::get('/json/cerezas/recepciones/brix/',            'Api\ApiCerezasController@Brix');
Route::get('/json/cerezas/recepciones/calibres/',        'Api\ApiCerezasController@Calibres');
Route::get('/json/cerezas/recepciones/colores/',         'Api\ApiCerezasController@Colores');
Route::get('/json/cerezas/recepciones/firmezas/',        'Api\ApiCerezasController@Firmezas');
Route::get('/json/cerezas/recepciones/temperaturas/',    'Api\ApiCerezasController@Temperaturas');

//PROCESOS
Route::get('/json/cerezas/procesos/',                    'Api\ApiCerezasController@ProcesoIndex');
Route::get('/json/cerezas/procesos/descarte/',           'Api\ApiCerezasController@ProcesoDescarte');
Route::get('/json/cerezas/procesos/muestras/',           'Api\ApiCerezasController@ProcesoMuestras');
Route::get('/json/cerezas/procesos/pesos/',              'Api\ApiCerezasController@ProcesoPesos');



//**********************************RUTAS CAROZOS*****************************************//
//RECEPCION
Route::get('/json/carozos/recepciones/',                 'Api\ApiCarozosController@Index');
Route::get('/json/carozos/recepciones/muestras/',        'Api\ApiCarozosController@Muestras');
Route::get('/json/carozos/recepciones/calibres/',        'Api\ApiCarozosController@Calibres');
Route::get('/json/carozos/recepciones/firmezas/',        'Api\ApiCarozosController@Firmezas');
Route::get('/json/carozos/recepciones/temperaturas/',    'Api\ApiCarozosController@Temperaturas');

//PROCESOS
Route::get('/json/carozos/procesos/',                    'Api\ApiCarozosController@ProcesoIndex');
Route::get('/json/carozos/procesos/descarte/',           'Api\ApiCarozosController@ProcesoDescarte');
Route::get('/json/carozos/procesos/muestras/',           'Api\ApiCarozosController@ProcesoMuestras');
Route::get('/json/carozos/procesos/pesos/',              'Api\ApiCarozosController@ProcesoPesos');




//**********************************RUTAS D'AGEN*****************************************//
//RECEPCION
Route::get('/json/dagen/recepciones/',                 'Api\ApiDagenController@Index');
Route::get('/json/dagen/recepciones/muestras/',        'Api\ApiDagenController@Muestras');
Route::get('/json/dagen/recepciones/calibres/',        'Api\ApiDagenController@Calibres');
Route::get('/json/dagen/recepciones/firmezas/',        'Api\ApiDagenController@Firmezas');
Route::get('/json/dagen/recepciones/temperaturas/',    'Api\ApiDagenController@Temperaturas');

//PROCESOS
Route::get('/json/dagen/procesos/',                    'Api\ApiDagenController@ProcesoIndex');
Route::get('/json/dagen/procesos/descarte/',           'Api\ApiDagenController@ProcesoDescarte');
Route::get('/json/dagen/procesos/muestras/',           'Api\ApiDagenController@ProcesoMuestras');
Route::get('/json/dagen/procesos/pesos/',              'Api\ApiDagenController@ProcesoPesos');



//**********************************RUTAS MANZANAS*****************************************//
//RECEPCION
Route::get('/json/manzanas/recepciones/',                 'Api\ApiManzanasController@Index');
Route::get('/json/manzanas/recepciones/muestras/',        'Api\ApiManzanasController@Muestras');
Route::get('/json/manzanas/recepciones/calibres/',        'Api\ApiManzanasController@Calibres');
Route::get('/json/manzanas/recepciones/firmezas/',        'Api\ApiManzanasController@Firmezas');
Route::get('/json/manzanas/recepciones/temperaturas/',    'Api\ApiManzanasController@Temperaturas');

//PROCESOS
Route::get('/json/manzanas/procesos/',                    'Api\ApiManzanasController@ProcesoIndex');
Route::get('/json/manzanas/procesos/descarte/',           'Api\ApiManzanasController@ProcesoDescarte');
Route::get('/json/manzanas/procesos/muestras/',           'Api\ApiManzanasController@ProcesoMuestras');
Route::get('/json/manzanas/procesos/pesos/',              'Api\ApiManzanasController@ProcesoPesos');






//**********************************RUTAS PERAS*****************************************//
//RECEPCION
Route::get('/json/peras/recepciones/',                 'Api\ApiPerasController@Index');
Route::get('/json/peras/recepciones/muestras/',        'Api\ApiPerasController@Muestras');
Route::get('/json/peras/recepciones/calibres/',        'Api\ApiPerasController@Calibres');
Route::get('/json/peras/recepciones/firmezas/',        'Api\ApiPerasController@Firmezas');
Route::get('/json/peras/recepciones/temperaturas/',    'Api\ApiPerasController@Temperaturas');

//PROCESOS
Route::get('/json/peras/procesos/',                    'Api\ApiPerasController@ProcesoIndex');
Route::get('/json/peras/procesos/descarte/',           'Api\ApiPerasController@ProcesoDescarte');
Route::get('/json/peras/procesos/muestras/',           'Api\ApiPerasController@ProcesoMuestras');
Route::get('/json/peras/procesos/pesos/',              'Api\ApiPerasController@ProcesoPesos');




//**********************************RUTAS NUECES*****************************************//
//RECEPCION
Route::get('/json/nueces/recepciones/',                 'Api\ApiNuecesController@Index');
Route::get('/json/nueces/recepciones/muestras/',        'Api\ApiNuecesController@Muestras');


//PROCESOS
Route::get('/json/nueces/procesos/',                    'Api\ApiNuecesController@ProcesoIndex');
Route::get('/json/nueces/procesos/descarte/',           'Api\ApiNuecesController@ProcesoDescarte');
Route::get('/json/nueces/procesos/muestras/',           'Api\ApiNuecesController@ProcesoMuestras');
Route::get('/json/nueces/procesos/pesos/',              'Api\ApiNuecesController@ProcesoPesos');
Route::get('/json/nueces/procesos/AnalisisSemilla/',    'Api\ApiNuecesController@AnalisisSemilla');


//SECADOS
Route::get('/json/nueces/secadoNueces/',                    'Api\ApiNuecesController@SecadosIndex');
Route::get('/json/nueces/secadoNueces/muestras/',           'Api\ApiNuecesController@SecadosMuestras');

//PRE EMBARQUES
Route::get('/json/nueces/PreEmbarques/muestras/',           'Api\ApiNuecesController@PreEmbarques');









//**********************************RUTAS CONTRAMUESTRAS*****************************************//
Route::get('/json/contramuestras/cerezas/',                 'Api\ApiContramuestrasController@Cerezas');
Route::get('/json/contramuestras/carozos/',                 'Api\ApiContramuestrasController@Carozos');
Route::get('/json/contramuestras/dagen/',                   'Api\ApiContramuestrasController@Dagen');
Route::get('/json/contramuestras/manzanas/',                'Api\ApiContramuestrasController@Manzanas');
Route::get('/json/contramuestras/peras/',                   'Api\ApiContramuestrasController@Peras');






//**********************************RUTAS DESPACHOS*****************************************//
Route::get('/json/despachos/',                 'Api\ApiDespachosController@Index');
Route::get('/json/despachos/estibas/',         'Api\ApiDespachosController@Estibas');



//**********************************RUTAS HIDROCOOLER*****************************************//
Route::get('/json/hidrocooler/',                 'Api\ApiHidrocooler@Index');



