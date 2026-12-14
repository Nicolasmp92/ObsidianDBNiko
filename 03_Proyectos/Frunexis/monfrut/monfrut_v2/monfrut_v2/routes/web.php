<?php

use App\Events\MuestrasSecadoresChangedEvent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


//Login
Route::get('/',      'Extras\LoginController@Login')->name('login');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');






// //----------------------------------SELECT DINAMIC GENERAL-------------------------------------------//
Route::get('Select/General/Variedades/{id}',                       'DinamicSelect\SelectGeneralesController@Variedades');
Route::get('Select/Consolidados/EspeciesExportadora/{id}',         'DinamicSelect\SelectGeneralesController@EspeciesExportadoraConsolidados');
Route::get('Select/Consolidados/VariedadExportadora/{Exp}/{id}',   'DinamicSelect\SelectGeneralesController@VariedadExportadoraConsolidados');




//----------------------------------SELECT DINAMIC CONTROLES PACKING-------------------------------------------//
Route::get('Select/ControlesPacking/Variedades/{id}',             'DinamicSelect\SelectControlesPackingController@Variedades');
Route::get('/Select/ControlesPacking/ExportadoraCSG/{exp}',       'DinamicSelect\SelectControlesPackingController@ExportadoraCSG');
Route::get('/Select/ControlesPacking/CSGData/{csg}',              'DinamicSelect\SelectControlesPackingController@CSGData');
Route::get('/Select/ControlesPacking/ExportadoraEmbalaje/{exp}/{esp}',  'DinamicSelect\SelectControlesPackingController@ExportadoraEmbalaje');
Route::get('/Select/ControlesPacking/EmbalajeEtiqueta/{id}',      'DinamicSelect\SelectControlesPackingController@EmbalajeEtiqueta');




//----------------------------------SELECT DINAMIC INSPECCIONES-------------------------------------------//
Route::get('/Select/CSGData/{id}/{especie}',                  'DinamicSelect\SelectInspeccionesController@CSGData');
Route::get('/Select/ExportadoraCSG/{id}',                     'DinamicSelect\SelectInspeccionesController@ExportadoraCSG');
Route::get('/Select/ExportadoraEmbalaje/{exp}/{especie}',     'DinamicSelect\SelectInspeccionesController@ExportadoraEmbalaje');
Route::get('/Select/EmbalajeEtiqueta/{id}',                   'DinamicSelect\SelectInspeccionesController@EmbalajeEtiqueta');
Route::get('/Select/PuertoDestino/{id}',                      'DinamicSelect\SelectInspeccionesController@PuertosDestinos');
//FILTROS DE BUSQUEDA
Route::get('/Select/Filter/ProductorCampo/{id}',              'DinamicSelect\SelectInspeccionesController@ProductorCampoFilter');
//PRECOSECHAS
Route::get('/Select/PreCosechas/Calibre/{esp}/{vari}/{exp}/{peso}',   'DinamicSelect\SelectInspeccionesController@PreCosechasCalibre');



// //----------------------------------SELECT EVALUACIONES CALIBRES-------------------------------------------//
Route::get('/FrutasRedondas/Evaluaciones/Calibres/Rangos/{exp}/{esp}/{vari}/{cal}',   'DinamicSelect\SelectCalibresRedondasController@FrutasRedondas');





// //----------------------------------SELECT SADEMA MUESTRAS PRE FRIO-------------------------------------------//
Route::get('/Select/Sadema/MuestrasPreFrio/{id}/{orie}',      'DinamicSelect\SelectInspeccionesController@OrientacionMuestrasPreFrio');



//----------------------------------SELECT APLICADORES-------------------------------------------//
Route::get('/Select/QuimicosPozos/BuscarPozos/{id}',                'DinamicSelect\SelectInspeccionesController@BuscarPozos');
Route::get('/Select/QuimicosPozos/ProductosEspecies/{esp}',         'DinamicSelect\SelectInspeccionesController@ProductosEspecies');
Route::get('/Select/QuimicosPozos/ProductoData/{id}',               'DinamicSelect\SelectInspeccionesController@ProductoData');















//--------------------------------------------------USUARIOS---------------------------------------------------------//
Route::get('Usuarios',                           'Extras\UsuariosController@Index')->name('usuarios.index');
Route::post('Usuarios/Guardar',                  'Extras\UsuariosController@GuardarUsuarios')->name('usuarios.guardar');
Route::get('Usuarios/Editar/{id}',               'Extras\UsuariosController@EditarUsuarios')->name('usuarios.editar');
Route::put('Usuarios/Update/{id}',               'Extras\UsuariosController@UpdateUsuarios')->name('usuarios.update');
Route::delete('Usuarios/Delete/{id}',            'Extras\UsuariosController@DeleteUsuarios')->name('usuarios.delete');
//Mi Perfil
Route::get('MiPerfil/{id}',                      'Extras\UsuariosController@MiPerfil')->name('usuarios.miperfil');
Route::PUT('MiPerfil/Update/{id}',               'Extras\UsuariosController@MiPerfilUpdate')->name('usuarios.miperfil.update');
//Productores Usuarios
Route::post('Usuarios/productor/Guardar/{id}',   'Extras\UsuariosController@GuardarProductorUser')->name('usuarios.producto.guardar');
Route::get('Usuarios/productor/Delete/{id}',     'Extras\UsuariosController@DeleteProductorUser')->name('usuarios.producto.delete');







//--------------------------------------------------TEMPORADAS---------------------------------------------------------//
Route::get('Temporadas',                          'Extras\TemporadasController@Index')->name('temporadas');
Route::post('Temporadas/Guardar',                 'Extras\TemporadasController@Save')->name('temporadas.save');
Route::put('Temporadas/Update',                   'Extras\TemporadasController@Update')->name('temporadas.update');
Route::delete('Temporadas/Delete/{id}',           'Extras\TemporadasController@Delete')->name('temporadas.delete');






//--------------------------------------------------DATA---------------------------------------------------------//
//Mis Emails
Route::get('Data/MisEmails',                      'Data\MisEmailsController@Index')->name('data.MisEmails');
Route::post('Data/MisEmails/Guardar',             'Data\MisEmailsController@Save')->name('data.MisEmails.save');
Route::get('Data/MisEmails/Editar/{id}',          'Data\MisEmailsController@Edit')->name('data.MisEmails.edit');
Route::put('Data/MisEmails/Update/{id}',          'Data\MisEmailsController@Update')->name('data.MisEmails.update');
Route::delete('Data/MisEmails/Delete/{id}',       'Data\MisEmailsController@Delete')->name('data.MisEmails.delete');
//Inspectores
Route::get('Data/Inspectores',                    'Data\InspectoresController@Index')->name('data.inspectores');
Route::post('Data/Inspectores',                   'Data\InspectoresController@Save')->name('data.inspectores.save');
Route::get('Data/Inspectores/Editar/{id}',        'Data\InspectoresController@Edit')->name('data.inspectores.editar');
Route::put('Data/Inspectores/Update/{id}',        'Data\InspectoresController@Update')->name('data.inspectores.update');
Route::delete('Data/Inspectores/Delete/{id}',     'Data\InspectoresController@Delete')->name('data.inspectores.delete');
//Plantas
Route::get('Data/Plantas',                        'Data\PlantasController@Plantas')->name('data.plantas');
Route::post('Data/Plantas',                       'Data\PlantasController@PlantasGuardar')->name('data.plantas.guardar');
Route::get('Data/Plantas/Editar/{id}',            'Data\PlantasController@PlantasEditar')->name('data.plantas.editar');
Route::put('Data/Plantas/Update/{id}',            'Data\PlantasController@PlantasUpdate')->name('data.plantas.update');
Route::delete('Data/Plantas/Delete/{id}',         'Data\PlantasController@PlantasDelete')->name('data.plantas.delete');
//Termografos
Route::get('Data/Termografos',                    'Data\TermografosController@Index')->name('data.termografos');
Route::post('Data/Termografos',                   'Data\TermografosController@Save')->name('data.termografos.save');
Route::get('Data/Termografos/Editar/{id}',        'Data\TermografosController@Edit')->name('data.termografos.editar');
Route::put('Data/Termografos/Update/{id}',        'Data\TermografosController@Update')->name('data.termografos.update');
Route::delete('Data/Termografos/Delete/{id}',     'Data\TermografosController@Delete')->name('data.termografos.delete');
//Naves
Route::get('Data/Naves',                          'Data\NavesController@Index')->name('data.naves');
Route::post('Data/Naves',                         'Data\NavesController@Save')->name('data.naves.save');
Route::get('Data/Naves/Editar/{id}',              'Data\NavesController@Edit')->name('data.naves.editar');
Route::put('Data/Naves/Update/{id}',              'Data\NavesController@Update')->name('data.naves.update');
Route::delete('Data/Naves/Delete/{id}',           'Data\NavesController@Delete')->name('data.naves.delete');
//Normas de Calidad
Route::get('Data/NormasCalidad',                  'Data\NormaCalidadController@Index')->name('data.normasCalidad');
Route::post('Data/NormasCalidad/Guardar',         'Data\NormaCalidadController@Save')->name('data.normasCalidad.save');
Route::get('Data/NormasCalidad/Download/{id}',    'Data\NormaCalidadController@Download')->name('data.normasCalidad.download');
Route::delete('Data/NormasCalidad/Delete/{id}',   'Data\NormaCalidadController@Delete')->name('data.normasCalidad.delete');
//Recibidores
Route::get('Data/Recibidores',                    'Data\RecibidoresController@Index')->name('data.recibidores');
Route::post('Data/Recibidores',                   'Data\RecibidoresController@Save')->name('data.recibidores.save');
Route::get('Data/Recibidores/Editar/{id}',        'Data\RecibidoresController@Edit')->name('data.recibidores.editar');
Route::put('Data/Recibidores/Update/{id}',        'Data\RecibidoresController@Update')->name('data.recibidores.update');
Route::delete('Data/Recibidores/Delete/{id}',     'Data\RecibidoresController@Delete')->name('data.recibidores.delete');










//--------------------------------------------------ESPECIES---------------------------------------------------------//
Route::get('Especies',                             'Especies\EspeciesController@Index')->name('especies');
Route::post('Especies/Guardar',                    'Especies\EspeciesController@Save')->name('especies.save');
Route::put('Especies/Update/{id}',                 'Especies\EspeciesController@Update')->name('especies.update');
Route::delete('Especies/Delete/{id}',              'Especies\EspeciesController@Delete')->name('especies.delete');
//Variedades
Route::get('Especies/Variedades/{id}',             'Especies\VariedadesController@Index')->name('especies.variedades');
Route::post('Especies/Variedades/Guardar/{id}',    'Especies\VariedadesController@Save')->name('especies.variedades.save');
Route::get('Especies/Variedades/Editar/{id}',      'Especies\VariedadesController@Edit')->name('especies.variedades.edit');
Route::put('Especies/Variedades/Update/{id}',      'Especies\VariedadesController@Update')->name('especies.variedades.update');
Route::delete('Especies/Variedades/Delete/{id}',   'Especies\VariedadesController@Delete')->name('especies.variedades.delete');
//Calibres
Route::get('Especies/Calibres/{id}',               'Especies\CalibresController@Index')->name('especies.calibres');
Route::post('Especies/Calibres/Guardar/{id}',      'Especies\CalibresController@Save')->name('especies.calibres.save');
Route::get('Especies/Calibres/Editar/{id}',        'Especies\CalibresController@Edit')->name('especies.calibres.edit');
Route::put('Especies/Calibres/Update/{id}',        'Especies\CalibresController@Update')->name('especies.calibres.update');
Route::delete('Especies/Calibres/Delete/{id}',     'Especies\CalibresController@Delete')->name('especies.calibres.delete');
//Colores
Route::get('Especies/Colores/{id}',                'Especies\ColoresController@Index')->name('especies.colores');
Route::post('Especies/Colores/Guardar/{id}',       'Especies\ColoresController@Save')->name('especies.colores.save');
Route::get('Especies/Colores/Editar/{id}',         'Especies\ColoresController@Edit')->name('especies.colores.edit');
Route::put('Especies/Colores/Update/{id}',         'Especies\ColoresController@Update')->name('especies.colores.update');
Route::delete('Especies/Colores/Delete/{id}',      'Especies\ColoresController@Delete')->name('especies.colores.delete');







//--------------------------------------------------EXPORTADORAS---------------------------------------------------------//
Route::get('Exportadoras',                                'Exportadoras\ExportadorasController@Index')->name('exportadoras');
Route::post('Exportadoras/Guardar',                       'Exportadoras\ExportadorasController@Save')->name('exportadoras.save');
Route::put('Exportadoras/Update/{id}',                    'Exportadoras\ExportadorasController@Update')->name('exportadoras.update');
Route::delete('Exportadoras/Delete/{id}',                 'Exportadoras\ExportadorasController@Delete')->name('exportadoras.delete');
Route::get('Exportadoras/Export',                         'Exportadoras\ExportadorasController@ExportExcel')->name('exportadoras.exportExcel');
//Email Exportadoras
Route::get('Exportadoras/Emails/Index/{id}',              'Exportadoras\ExportadorasController@EmailsIndex')->name('exportadoras.emailsIndex');
Route::post('Exportadoras/Emails/Guardar/{id}',           'Exportadoras\ExportadorasController@EmailSave')->name('exportadoras.emailSave');
Route::get('Exportadoras/Emails/Editar/{id}',             'Exportadoras\ExportadorasController@EmailEdit')->name('exportadoras.emailEdit');
Route::put('Exportadoras/Emails/Update/{id}',             'Exportadoras\ExportadorasController@EmailUpdate')->name('exportadoras.emailUpdate');
Route::delete('Exportadoras/Emails/Delete/{id}',          'Exportadoras\ExportadorasController@EmailDelete')->name('exportadoras.emailDelete');
//Embalajes Exportadoras
Route::get('Exportadoras/Embalajes/Index/{id}',           'Exportadoras\ExportadorasController@EmbalajesIndex')->name('exportadoras.embalajesIndex');
Route::post('Exportadoras/Embalajes/Guardar/{id}',        'Exportadoras\ExportadorasController@EmbalajesSave')->name('exportadoras.embalajesSave');
Route::get('Exportadoras/Embalajes/Editar/{id}',          'Exportadoras\ExportadorasController@EmbalajesEdit')->name('exportadoras.embalajesEdit');
Route::put('Exportadoras/Embalajes/Update/{id}',          'Exportadoras\ExportadorasController@EmbalajesUpdate')->name('exportadoras.embalajesUpdate');
Route::delete('Exportadoras/Embalajes/Delete/{id}',       'Exportadoras\ExportadorasController@EmbalajesDelete')->name('exportadoras.embalajesDelete');
//Contratistas Exportadoras
Route::get('Exportadoras/Contratistas/Index/{id}',        'Exportadoras\ExportadorasController@ContratistasIndex')->name('exportadoras.contratistasIndex');
Route::post('Exportadoras/Contratistas/Guardar/{id}',     'Exportadoras\ExportadorasController@ContratistasSave')->name('exportadoras.contratistasSave');
Route::get('Exportadoras/Contratistas/Editar/{id}',       'Exportadoras\ExportadorasController@ContratistasEdit')->name('exportadoras.contratistasEdit');
Route::put('Exportadoras/Contratistas/Update/{id}',       'Exportadoras\ExportadorasController@ContratistasUpdate')->name('exportadoras.contratistasUpdate');
Route::delete('Exportadoras/Contratistas/Delete/{id}',    'Exportadoras\ExportadorasController@ContratistasDelete')->name('exportadoras.contratistasDelete');
//Especies Exportadoras
Route::get('Exportadoras/Especies/Index/{id}',            'Exportadoras\ExportadorasEspeciesController@Index')->name('exportadoras.especies.index');
Route::post('Exportadoras/Especies/Guardar/{id}',         'Exportadoras\ExportadorasEspeciesController@Save')->name('exportadoras.especies.save');
Route::put('Exportadoras/Especies/Update/{id}',           'Exportadoras\ExportadorasEspeciesController@Update')->name('exportadoras.especies.update');
Route::delete('Exportadoras/Especies/Delete/{id}',        'Exportadoras\ExportadorasEspeciesController@Delete')->name('exportadoras.especies.delete');
//Calibres por Especie
Route::get('Exportadoras/Especies/Calibres/{id}/{es}',    'Exportadoras\ExportadorasEspeciesController@CalibresIndex')->name('exportadoras.especies.calibres.index');
Route::post('Exportadoras/Especies/Calibres/Guardar',     'Exportadoras\ExportadorasEspeciesController@CalibresSave')->name('exportadoras.especies.calibres.save');
Route::put('Exportadoras/Especies/Calibres/Update/{id}',     'Exportadoras\ExportadorasEspeciesController@CalibresUpdate')->name('exportadoras.especies.calibres.update');
Route::delete('Exportadoras/Especies/Calibres/Delete/{id}',  'Exportadoras\ExportadorasEspeciesController@CalibresDelete')->name('exportadoras.especies.calibres.delete');
//Variedades Exportadoras
Route::get('Exportadoras/Variedades/Index/{id}',           'Exportadoras\ExportadorasVariedadesController@Index')->name('exportadoras.variedades.index');
Route::post('Exportadoras/Variedades/Guardar/{id}',        'Exportadoras\ExportadorasVariedadesController@Save')->name('exportadoras.variedades.save');
Route::put('Exportadoras/Variedades/Update/{id}',          'Exportadoras\ExportadorasVariedadesController@Update')->name('exportadoras.variedades.update');
Route::delete('Exportadoras/Variedades/Delete/{id}',       'Exportadoras\ExportadorasVariedadesController@Delete')->name('exportadoras.variedades.delete');
//Calibres por Variedades
Route::get('Exportadoras/Variedades/Calibres/{id}/{es}/{var}',    'Exportadoras\ExportadorasVariedadesController@CalibresIndex')->name('exportadoras.variedades.calibres.index');
Route::post('Exportadoras/Variedades/Calibres/Guardar',     'Exportadoras\ExportadorasVariedadesController@CalibresSave')->name('exportadoras.variedades.calibres.save');
Route::put('Exportadoras/Variedades/Calibres/Update/{id}',     'Exportadoras\ExportadorasVariedadesController@CalibresUpdate')->name('exportadoras.variedades.calibres.update');
Route::delete('Exportadoras/Variedades/Calibres/Delete/{id}',  'Exportadoras\ExportadorasVariedadesController@CalibresDelete')->name('exportadoras.variedades.calibres.delete');











//--------------------------------------------------PRODUCTORES---------------------------------------------------------//
Route::get('Productores',                                  'Productores\ProductoresController@Index')->name('productores');
Route::post('Productores/Guardar',                         'Productores\ProductoresController@Save')->name('productores.save');
Route::put('Productores/Update/{id}',                      'Productores\ProductoresController@Update')->name('productores.update');
Route::delete('Productores/Delete/{id}',                   'Productores\ProductoresController@Delete')->name('productores.delete');
Route::get('Productores/ExportExcel',                       'Productores\ProductoresController@ExportExcel')->name('productores.exportExcel');
//Campos/Predios
Route::get('Productores/Index/{id}',                       'Productores\ProductoresController@CampoIndex')->name('productores.campos.index');
Route::post('Productores/Campos/Guardar/{id}',             'Productores\ProductoresController@CampoSave')->name('productores.campos.save');
Route::get('Productores/Campos/Edit/{id}',                 'Productores\ProductoresController@CampoEdit')->name('productores.campos.edit');
Route::put('Productores/Campos/Update/{id}',               'Productores\ProductoresController@CampoUpdate')->name('productores.campos.update');
Route::delete('Productores/Campos/Delete/{id}',            'Productores\ProductoresController@CampoDelete')->name('productores.campos.delete');
//Emails
Route::get('Productores/Emails/{id}',                      'Productores\ProductoresController@EmailsIndex')->name('productores.emails');
Route::post('Productores/Emails/Guardar/{id}',             'Productores\ProductoresController@EmailsSave')->name('productores.emails.save');
Route::get('Productores/Emails/Editar/{id}',               'Productores\ProductoresController@EmailsEdit')->name('productores.emails.edit');
Route::put('Productores/Emails/Update/{id}',               'Productores\ProductoresController@EmailsUpdate')->name('productores.emails.update');
Route::delete('Productores/Emails/Delete/{id}',            'Productores\ProductoresController@EmailsDelete')->name('productores.emails.delete');
//Especies Variedades
Route::get('Productores/EspeciesVariedad/{id}',            'Productores\ProductoresController@EspecieVariedadIndex')->name('productores.especieVariedad');
Route::post('Productores/EspeciesVariedad/Guardar/{id}',   'Productores\ProductoresController@EspecieVariedadSave')->name('productores.especieVariedad.save');
Route::delete('Productores/EspeciesVariedad/Delete/{id}',  'Productores\ProductoresController@EspecieVariedadDelete')->name('productores.especieVariedad.delete');










//--------------------------------------------------DESPACHOS---------------------------------------------------------//
Route::get('Despachos/Consolidados/Index',                   'Despachos\ConsolidadosDespachosController@Index')->name('despachos.consolidados.index');
Route::post('Despachos/Consolidados/Guardar',                'Despachos\ConsolidadosDespachosController@Save')->name('despachos.consolidados.save');
Route::get('Despachos/Consolidados/Editar/{id}',             'Despachos\ConsolidadosDespachosController@Edit')->name('despachos.consolidados.edit');
Route::put('Despachos/Consolidados/Update/{id}',             'Despachos\ConsolidadosDespachosController@Update')->name('despachos.consolidados.update');
Route::delete('Despachos/Consolidados/Delete/{id}',          'Despachos\ConsolidadosDespachosController@Delete')->name('despachos.consolidados.delete');
//Plano Estiba
Route::get('Despachos/PlanoEstiba/{id}',                     'Despachos\ConsolidadosDespachosController@PlanoEstiba')->name('despachos.planoEstiba');
Route::post('Despachos/PlanoEstiba/Guardar/{id}',            'Despachos\ConsolidadosDespachosController@PlanoEstibaSave')->name('despachos.planoEstiba.save');
Route::get('Despachos/PlanoEstiba/Editar/{id}',              'Despachos\ConsolidadosDespachosController@PlanoEstibaEditar')->name('despachos.planoEstiba.editar');
Route::put('Despachos/PlanoEstiba/Update',                   'Despachos\ConsolidadosDespachosController@PlanoEstibaUpdate')->name('despachos.planoEstiba.update');
Route::delete('Despachos/PlanoEstiba/Delete',                'Despachos\ConsolidadosDespachosController@PlanoEstibaDelete')->name('despachos.planoEstiba.delete');

Route::put('Despachos/PlanoEstibaSinAsig/Update',            'Despachos\ConsolidadosDespachosController@EstibaSinAsigUpdate')->name('despachos.planoEstiba.SinAsigUpdate');
Route::get('Despachos/PlanoEstibaSinAsig/Delete/{id}',       'Despachos\ConsolidadosDespachosController@EstibaSinAsigDelete')->name('despachos.planoEstiba.SinAsigDelete');
//Imagenes
Route::get('Despachos/Imagenes/{id}',                        'Despachos\ConsolidadosDespachosController@Imagenes')->name('despachos.imagenes');
Route::post('Despachos/Imagenes/Guardar/{id}',               'Despachos\ConsolidadosDespachosController@ImagenesSave')->name('despachos.imagenes.save');
Route::put('Despachos/Imagenes/Update',                      'Despachos\ConsolidadosDespachosController@ImagenesUpdate')->name('despachos.imagenes.update');
Route::delete('Despachos/Imagenes/Delete',                   'Despachos\ConsolidadosDespachosController@ImagenesDelete')->name('despachos.imagenes.delete');
//Informe
Route::get('Despachos/Informe/PDF/{id}',                     'Despachos\ConsolidadosDespachosController@InformePDF')->name('despachos.informe.PDF');
//Consolidados
Route::get('Despachos/Consolidados/Despachos',               'Despachos\ConsolidadosController@Despachos')->name('despachos.consolidados.despachos');
Route::get('Despachos/Consolidados/Despachos/ExportExcel',   'Despachos\ConsolidadosController@DespachosExportExcel')->name('despachos.consolidados.despachos.ExportExcel');
Route::get('Despachos/Consolidados/Estibas',                 'Despachos\ConsolidadosController@Estibas')->name('despachos.consolidados.estibas');
Route::get('Despachos/Consolidados/Estibas/ExportExcel',     'Despachos\ConsolidadosController@EstibasExportExcel')->name('despachos.consolidados.estibas.ExportExcel');









//--------------------------------------------------CONTROLES PACKING---------------------------------------------------------//
//****************HIDROCOOLER************************ */
Route::get('Hidrocooler/Index',                        'ControlesPacking\TempHidrocoolerController@Index')->name('hidrocooler.index');
Route::post('Hidrocooler/Guardar',                     'ControlesPacking\TempHidrocoolerController@Save')->name('hidrocooler.save');
Route::get('Hidrocooler/Editar/{id}',                  'ControlesPacking\TempHidrocoolerController@Edit')->name('hidrocooler.edit');
Route::put('Hidrocooler/Update/{id}',                  'ControlesPacking\TempHidrocoolerController@Update')->name('hidrocooler.update');
Route::delete('Hidrocooler/Delete/{id}',               'ControlesPacking\TempHidrocoolerController@Delete')->name('hidrocooler.delete');
Route::get('Hidrocooler/ExportExcel',                  'ControlesPacking\TempHidrocoolerController@ExportExcel')->name('hidrocooler.ExportExcel');

//****************T° GRANEL************************ */
Route::get('TemperaturasGranel/Index',                 'ControlesPacking\TemperaturasGranelController@Index')->name('temperaturasGranel.index');
Route::post('TemperaturasGranel/Guardar',              'ControlesPacking\TemperaturasGranelController@Save')->name('temperaturasGranel.save');
Route::get('TemperaturasGranel/Editar/{id}',           'ControlesPacking\TemperaturasGranelController@Edit')->name('temperaturasGranel.edit');
Route::put('TemperaturasGranel/Update/{id}',           'ControlesPacking\TemperaturasGranelController@Update')->name('temperaturasGranel.update');
Route::delete('TemperaturasGranel/Delete/{id}',        'ControlesPacking\TemperaturasGranelController@Delete')->name('temperaturasGranel.delete');
Route::get('TemperaturasGranel/ExportExcel',           'ControlesPacking\TemperaturasGranelController@ExportExcel')->name('temperaturasGranel.ExportExcel');

//****************T° VACIADO************************ */
Route::get('TemperaturasVaciado/Index',                 'ControlesPacking\TemperaturasVaciadoController@Index')->name('temperaturasVaciado.index');
Route::post('TemperaturasVaciado/Guardar',              'ControlesPacking\TemperaturasVaciadoController@Save')->name('temperaturasVaciado.save');
Route::get('TemperaturasVaciado/Editar/{id}',           'ControlesPacking\TemperaturasVaciadoController@Edit')->name('temperaturasVaciado.edit');
Route::put('TemperaturasVaciado/Update/{id}',           'ControlesPacking\TemperaturasVaciadoController@Update')->name('temperaturasVaciado.update');
Route::delete('TemperaturasVaciado/Delete/{id}',        'ControlesPacking\TemperaturasVaciadoController@Delete')->name('temperaturasVaciado.delete');
Route::get('TemperaturasVaciado/ExportExcel',           'ControlesPacking\TemperaturasVaciadoController@ExportExcel')->name('temperaturasVaciado.ExportExcel');

//****************T° CONTROL PACKING************************ */
Route::get('TemperaturasControlPacking/Index',           'ControlesPacking\TemperaturasControlPackingController@Index')->name('temperaturasControlPacking.index');
Route::post('TemperaturasControlPacking/Guardar',        'ControlesPacking\TemperaturasControlPackingController@Save')->name('temperaturasControlPacking.save');
Route::get('TemperaturasControlPacking/Editar/{id}',     'ControlesPacking\TemperaturasControlPackingController@Edit')->name('temperaturasControlPacking.edit');
Route::put('TemperaturasControlPacking/Update/{id}',     'ControlesPacking\TemperaturasControlPackingController@Update')->name('temperaturasControlPacking.update');
Route::delete('TemperaturasControlPacking/Delete/{id}',  'ControlesPacking\TemperaturasControlPackingController@Delete')->name('temperaturasControlPacking.delete');
Route::get('TemperaturasControlPacking/ExportExcel',     'ControlesPacking\TemperaturasControlPackingController@ExportExcel')->name('temperaturasControlPacking.ExportExcel');

//****************T° PRODUCTO TERMINADO************************ */
Route::get('TemperaturasProductoTerminado/Index',           'ControlesPacking\TemperaturasProductoTerminado@Index')->name('temperaturasProductoTerminado.index');
Route::post('TemperaturasProductoTerminado/Guardar',        'ControlesPacking\TemperaturasProductoTerminado@Save')->name('temperaturasProductoTerminado.save');
Route::get('TemperaturasProductoTerminado/Editar/{id}',     'ControlesPacking\TemperaturasProductoTerminado@Edit')->name('temperaturasProductoTerminado.edit');
Route::put('TemperaturasProductoTerminado/Update/{id}',     'ControlesPacking\TemperaturasProductoTerminado@Update')->name('temperaturasProductoTerminado.update');
Route::delete('TemperaturasProductoTerminado/Delete/{id}',  'ControlesPacking\TemperaturasProductoTerminado@Delete')->name('temperaturasProductoTerminado.delete');
Route::get('TemperaturasProductoTerminado/ExportExcel',     'ControlesPacking\TemperaturasProductoTerminado@ExportExcel')->name('temperaturasProductoTerminado.ExportExcel');








//--------------------------------------------------SELLADOS DE BOLSAS---------------------------------------------------------//
Route::get('SelladosBolsas/Index',                           'SelladosBolsas\SelladosBolsasController@Index')->name('selladosBolsas.index');
Route::post('SelladosBolsas/Guardar',                        'SelladosBolsas\SelladosBolsasController@Save')->name('selladosBolsas.save');
Route::get('SelladosBolsas/Info/{id}',                       'SelladosBolsas\SelladosBolsasController@Info')->name('selladosBolsas.info');
Route::put('SelladosBolsas/Info/{id}',                       'SelladosBolsas\SelladosBolsasController@InfoUpdate')->name('selladosBolsas.infoUpdate');
Route::delete('SelladosBolsas/Delete/{id}',                  'SelladosBolsas\SelladosBolsasController@Delete')->name('selladosBolsas.delete');

//Embalajes
Route::get('SelladosBolsas/Embalaje/{id}/{muestra}',         'SelladosBolsas\SelladosBolsasController@EmbalajeIndex')->name('selladosBolsas.embalaje.index');
Route::post('SelladosBolsas/Embalaje/Guardar/{id}',          'SelladosBolsas\SelladosBolsasController@EmbalajeSave')->name('selladosBolsas.embalaje.save');
Route::put('SelladosBolsas/Embalaje/Update/{id}',            'SelladosBolsas\SelladosBolsasController@EmbalajeUpdate')->name('selladosBolsas.embalaje.update');
Route::get('Sellados/Embalaje/Delete/{id}',                  'SelladosBolsas\SelladosBolsasController@EmbalajeDelete')->name('selladosBolsas.embalaje.delete');

//Muestras
Route::post('SelladosBolsas/Muestras/Guardar/{id}',          'SelladosBolsas\SelladosBolsasMuestrasController@Save')->name('selladosBolsas.muestras.save');
Route::get('/SelladosBolsas/Muestras/Show/{id}/{num}',       'SelladosBolsas\SelladosBolsasMuestrasController@ShowMuestras');
Route::delete('/SelladosBolsas/Muestras/Delete/{id}/{num}',  'SelladosBolsas\SelladosBolsasMuestrasController@DeleteMuestras');

//Imagenes
Route::post('SelladosBolsas/Imagenes/Guardar/{id}',          'SelladosBolsas\SelladosBolsasImagenesController@Save')->name('selladosBolsas.imagenes.save');
Route::put('SelladosBolsas/Imagenes/Update',                 'SelladosBolsas\SelladosBolsasImagenesController@Update')->name('selladosBolsas.imagenes.update');
Route::delete('SelladosBolsas/Imagenes/Delete',              'SelladosBolsas\SelladosBolsasImagenesController@Delete')->name('selladosBolsas.imagenes.delete');

//Consolidados
Route::get('SelladosBolsas/Consolidados',                    'SelladosBolsas\SelladosBolsasController@Consolidado')->name('selladosBolsas.Consolidado');
Route::get('SelladosBolsas/Consolidados/ExportExcel',        'SelladosBolsas\SelladosBolsasController@ConsolidadoExportExcel')->name('selladosBolsas.Consolidado.ExportExcel');

//Informe
Route::get('SelladosBolsas/InformPDF/{id}',                  'SelladosBolsas\SelladosBolsasController@PDF')->name('selladosBolsas.informe.PDF');












//--------------------------------------------------CONTROL DE PESOS---------------------------------------------------------//
Route::get('ControlPesos/Index',                           'ControlPesos\ControlPesosController@Index')->name('controlPesos.index');
Route::post('ControlPesos/Guardar',                        'ControlPesos\ControlPesosController@Save')->name('controlPesos.save');
Route::get('ControlPesos/Info/{id}',                       'ControlPesos\ControlPesosController@Info')->name('controlPesos.info');
Route::put('ControlPesos/Info/{id}',                       'ControlPesos\ControlPesosController@InfoUpdate')->name('controlPesos.infoUpdate');
Route::delete('ControlPesos/Delete/{id}',                  'ControlPesos\ControlPesosController@Delete')->name('controlPesos.delete');

//Embalajes
Route::get('ControlPesos/Embalaje/{id}/{muestra}',         'ControlPesos\ControlPesosController@EmbalajeIndex')->name('controlPesos.embalaje.index');
Route::post('ControlPesos/Embalaje/Guardar/{id}',          'ControlPesos\ControlPesosController@EmbalajeSave')->name('controlPesos.embalaje.save');
Route::put('ControlPesos/Embalaje/Update/{id}',            'ControlPesos\ControlPesosController@EmbalajeUpdate')->name('controlPesos.embalaje.update');
Route::get('ControlPesos/Emb/Delete/{id}',                 'ControlPesos\ControlPesosController@EmbalajeDelete')->name('controlPesos.embalaje.delete');

//Muestras
Route::post('ControlPesos/Muestras/Guardar/{id}',          'ControlPesos\ControlPesosMuestrasController@Save')->name('controlPesos.muestras.save');
Route::get('/ControlPesos/Muestras/Show/{id}/{num}',       'ControlPesos\ControlPesosMuestrasController@ShowMuestras');
Route::delete('/ControlPesos/Muestras/Delete/{id}',        'ControlPesos\ControlPesosMuestrasController@DeleteMuestras');

//Informe
Route::get('ControlPesos/InformPDF/{id}',                  'ControlPesos\ControlPesosController@PDF')->name('controlPesos.informe.PDF');
Route::get('ControlPesos/InformExcel/{id}',                'ControlPesos\ControlPesosController@Excel')->name('controlPesos.informe.Excel');























//--------------------------------------------------ESPECIES---------------------------------------------------------//
//**************************CEREZAS************************//

//**************Recepciones******************//
Route::get('Cerezas/Recepciones/Monfrut',                                 'Cerezas\Recepciones\CerezasRecepcionController@IndexMonfrut')->name('cerezas.recepciones.IndexMonfrut');
Route::get('Cerezas/Recepciones/Clientes',                                'Cerezas\Recepciones\CerezasRecepcionController@IndexClientes')->name('cerezas.recepciones.IndexClientes');
Route::post('Cerezas/Recepciones/Guardar',                                'Cerezas\Recepciones\CerezasRecepcionController@Save')->name('cerezas.recepciones.save');
Route::get('Cerezas/Recepciones/Info/{id}',                               'Cerezas\Recepciones\CerezasRecepcionController@Info')->name('cerezas.recepciones.info');
Route::put('Cerezas/Recepciones/Info/Update/{id}',                        'Cerezas\Recepciones\CerezasRecepcionController@InfoUpdate')->name('cerezas.recepciones.InfoUpdate');
Route::delete('Cerezas/Recepciones/Delete/{id}',                          'Cerezas\Recepciones\CerezasRecepcionController@Delete')->name('cerezas.recepciones.delete');
//Muestras
Route::get('Cerezas/Recepciones/Muestra/{id}/{muestra}',                  'Cerezas\Recepciones\CerezasRecepcionController@Samples')->name('cerezas.recepciones.samples');
Route::put('Cerezas/Recepciones/Muestra/Update/{id}',                     'Cerezas\Recepciones\CerezasRecepcionController@SamplesUpdate')->name('cerezas.recepciones.samples.update');
Route::post('Cerezas/Recepciones/Muestra/New/{id}',                       'Cerezas\Recepciones\CerezasRecepcionController@SamplesNew')->name('cerezas.recepciones.samples.new');
Route::delete('Cerezas/Recepciones/Muestra/Delete/{id}',                  'Cerezas\Recepciones\CerezasRecepcionController@SamplesDelete')->name('cerezas.recepciones.samples.delete');
//Imágenes
Route::post('Cerezas/Recepciones/Imagenes/Guardar/{id}',                  'Cerezas\Recepciones\CerezasImagenesController@Save')->name('cerezas.recepciones.imagenes.save');
Route::put('Cerezas/Recepciones/Imagenes/Update',                         'Cerezas\Recepciones\CerezasImagenesController@Update')->name('cerezas.recepciones.imagenes.update');
Route::delete('Cerezas/Recepciones/Imagenes/Delete',                      'Cerezas\Recepciones\CerezasImagenesController@Delete')->name('cerezas.recepciones.imagenes.delete');

//Calibres
Route::post('Cerezas/Recepciones/Calibres/{id}',                            'Cerezas\Recepciones\CerezasCalibresController@Save')->name('cerezas.recepciones.calibres.save');
Route::get('/Cerezas/Recepciones/Calibres/Show/{id}/{muestra}',             'Cerezas\Recepciones\CerezasCalibresController@Show')->name('cerezas.recepciones.calibres.show');
Route::get('/Cerezas/Recepciones/Calibres/Diametros/{id}',                  'Cerezas\Recepciones\CerezasCalibresController@Diametros')->name('cerezas.recepciones.calibres.diametros');
Route::delete('/Cerezas/Recepciones/CalibresDelete/{id}/{recep}/{muestra}', 'Cerezas\Recepciones\CerezasCalibresController@Delete')->name('cerezas.recepciones.calibresDelete');

//Colores
Route::post('Cerezas/Recepciones/Colores/{id}',                             'Cerezas\Recepciones\CerezasColoresController@Save')->name('cerezas.recepciones.colores.save');
Route::get('/Cerezas/Recepciones/Colores/Show/{id}/{muestra}',              'Cerezas\Recepciones\CerezasColoresController@Show')->name('cerezas.recepciones.colores.show');
Route::delete('/Cerezas/Recepciones/Colores/Delete/{id}/{recep}/{muestra}', 'Cerezas\Recepciones\CerezasColoresController@Delete')->name('cerezas.recepciones.colores.delete');

//Sólidos Solubles
Route::post('Cerezas/Recepciones/Brix/Guardar/{id}',                      'Cerezas\Recepciones\CerezasBrixController@Save')->name('cerezas.recepciones.brix.save');
Route::get('Cerezas/Recepciones/Brix/Muestras/{id}/{muestra}',            'Cerezas\Recepciones\CerezasBrixController@Samples')->name('cerezas.recepciones.brix.samples');
Route::put('Cerezas/Recepciones/Brix/Update',                             'Cerezas\Recepciones\CerezasBrixController@Update')->name('cerezas.recepciones.brix.update');
Route::get('Cerezas/Recepciones/Brix/Delete/{id}',                        'Cerezas\Recepciones\CerezasBrixController@Delete')->name('cerezas.recepciones.brix.delete');
Route::get('Cerezas/Recepciones/Brix/AllDelete',                          'Cerezas\Recepciones\CerezasBrixController@AllDelete')->name('cerezas.recepciones.brix.AllDelete');

//Firmezas
Route::post('Cerezas/Recepciones/Firmezas/Guardar/{id}',              'Cerezas\Recepciones\CerezasFirmezasController@Save')->name('cerezas.recepciones.firmezas.save');
Route::get('Cerezas/Recepciones/Firmezas/Muestras/{id}/{muestra}',    'Cerezas\Recepciones\CerezasFirmezasController@Samples')->name('cerezas.recepciones.firmezas.samples');
Route::put('Cerezas/Recepciones/Firmezas/Update',                     'Cerezas\Recepciones\CerezasFirmezasController@Update')->name('cerezas.recepciones.firmezas.update');
Route::get('Cerezas/Recepciones/Firmezas/Delete/{id}',                'Cerezas\Recepciones\CerezasFirmezasController@Delete')->name('cerezas.recepciones.firmezas.delete');
Route::get('Cerezas/Recepciones/Firmezas/AllDelete',                  'Cerezas\Recepciones\CerezasFirmezasController@AllDelete')->name('cerezas.recepciones.firmezas.AllDelete');

//Temperaturas
Route::post('Cerezas/Recepciones/Temperaturas/Guardar/{id}',              'Cerezas\Recepciones\CerezasTemperaturasController@Save')->name('cerezas.recepciones.temperaturas.save');
Route::get('Cerezas/Recepciones/Temperaturas/Muestras/{id}/{muestra}',    'Cerezas\Recepciones\CerezasTemperaturasController@Samples')->name('cerezas.recepciones.temperaturas.samples');
Route::put('Cerezas/Recepciones/Temperaturas/Update',                     'Cerezas\Recepciones\CerezasTemperaturasController@Update')->name('cerezas.recepciones.temperaturas.update');
Route::get('Cerezas/Recepciones/Temperaturas/Delete/{id}',                'Cerezas\Recepciones\CerezasTemperaturasController@Delete')->name('cerezas.recepciones.temperaturas.delete');
Route::get('Cerezas/Recepciones/Temperaturas/AllDelete',                  'Cerezas\Recepciones\CerezasTemperaturasController@AllDelete')->name('cerezas.recepciones.temperaturas.AllDelete');

//Informes
Route::get('Cerezas/Recepciones/Informe/{id}/{muestra}',                  'Cerezas\Recepciones\CerezasInformeRecepcionController@Informe')->name('cerezas.recepciones.informe');
Route::get('Cerezas/Recepciones/Informe/PDF/{id}/{muestra}',              'Cerezas\Recepciones\CerezasInformeRecepcionController@PdfInforme')->name('cerezas.recepciones.PDFinforme');
//Descargas Informes
Route::get('Cerezas/Recepciones/Informe/BrixExportExcel/{id}/{muestra}',  'Cerezas\Recepciones\CerezasInformeRecepcionController@BrixExportExcel')->name('cerezas.recepciones.BrixExportExcel');
Route::get('Cerezas/Recepciones/Informe/FirmExportExcel/{id}/{muestra}',  'Cerezas\Recepciones\CerezasInformeRecepcionController@FirmExportExcel')->name('cerezas.recepciones.FirmExportExcel');
//Emails
Route::post('Cerezas/Recepciones/Emails/{id}',                            'Cerezas\CerezasController@EmailRecepcion')->name('cerezas.recepciones.emails');
//Consolidado
Route::get('Cerezas/Recepciones/Consolidado',                             'Cerezas\ConsolidadosCerezasController@Recepcion')->name('cerezas.recepciones.consolidados');
Route::get('Cerezas/Recepciones/Consolidado/ExportExcel',                 'Cerezas\ConsolidadosCerezasController@RecepcionExportExcel')->name('cerezas.recepciones.consolidados.RecepcionExportExcel');
Route::get('Cerezas/Recepciones/ConsolidadoBrix/Excel',                   'Cerezas\ConsolidadosCerezasController@RecepcionBrixExcel')->name('cerezas.recepciones.consolidados.RecepcionBrixExcel');
Route::get('Cerezas/Recepciones/ConsolidadoFirmezas/Excel',               'Cerezas\ConsolidadosCerezasController@RecepcionFirmezaExcel')->name('cerezas.recepciones.consolidados.RecepcionFirmezaExcel');
Route::get('Cerezas/Recepciones/ConsolidadoTemperaturas/Excel',           'Cerezas\ConsolidadosCerezasController@RecepcionTemperaturasExcel')->name('cerezas.recepciones.consolidados.RecepcionTemperaturasExcel');


//**************Procesos******************//
Route::get('Cerezas/Procesos/Index',                                 'Cerezas\Procesos\CerezasProcesosController@Index')->name('cerezas.procesos.index');
Route::post('Cerezas/Procesos/Guardar',                              'Cerezas\Procesos\CerezasProcesosController@Save')->name('cerezas.procesos.save');
Route::get('Cerezas/Procesos/Info/{id}',                             'Cerezas\Procesos\CerezasProcesosController@Info')->name('cerezas.procesos.info');
Route::put('Cerezas/Procesos/Info/Update/{id}',                      'Cerezas\Procesos\CerezasProcesosController@InfoUpdate')->name('cerezas.procesos.infoUpdate');
Route::delete('Cerezas/Procesos/Delete/{id}',                        'Cerezas\Procesos\CerezasProcesosController@Delete')->name('cerezas.procesos.delete');
//Embalajes
Route::get('Cerezas/Procesos/Embalaje/{id}/{muestra}',               'Cerezas\Procesos\CerezasProcesosController@Embalaje');
Route::post('Cerezas/Procesos/Embalaje/Guardar/{id}',                'Cerezas\Procesos\CerezasProcesosController@EmbalajeSave')->name('cerezas.procesos.embalajes.save');
Route::put('Cerezas/Procesos/Embalaje/Update/{id}',                  'Cerezas\Procesos\CerezasProcesosController@EmbalajeUpdate')->name('cerezas.procesos.embalajes.update');
Route::get('Cerezas/Procesos/Delete/Embalaje/{id}',                  'Cerezas\Procesos\CerezasProcesosController@EmbalajeDelete')->name('cerezas.procesos.embalajes.delete');
//Muestras
Route::post('Cerezas/Procesos/Muestras/Guardar/{id}',                'Cerezas\Procesos\CerezasMuestrasController@Save')->name('cerezas.procesos.muestras.save');
Route::get('Cerezas/Procesos/Muestras/Editar/{id}',                  'Cerezas\Procesos\CerezasMuestrasController@Edit')->name('cerezas.procesos.muestras.edit');
Route::put('Cerezas/Procesos/Muestras/Update/{id}',                  'Cerezas\Procesos\CerezasMuestrasController@Update')->name('cerezas.procesos.muestras.update');
Route::delete('Cerezas/Procesos/Muestras/Delete/{id}',               'Cerezas\Procesos\CerezasMuestrasController@Delete')->name('cerezas.procesos.muestras.delete');
//Imagenes
Route::post('Cerezas/Procesos/Imagenes/Guardar/{id}',                'Cerezas\Procesos\CerezasImagenesController@Save')->name('cerezas.procesos.imagenes.save');
Route::put('Cerezas/Procesos/Imagenes/Update',                       'Cerezas\Procesos\CerezasImagenesController@Update')->name('cerezas.procesos.imagenes.update');
Route::delete('Cerezas/Procesos/Imagenes/Delete',                    'Cerezas\Procesos\CerezasImagenesController@Delete')->name('cerezas.procesos.imagenes.delete');
//Descarte
Route::get('Cerezas/Procesos/Descarte/{id}',                         'Cerezas\Procesos\CerezasDescarteController@Index')->name('cerezas.procesos.descarte');
Route::post('Cerezas/Procesos/Descarte/Guardar/{id}',                'Cerezas\Procesos\CerezasDescarteController@Save')->name('cerezas.procesos.descarte.save');
Route::get('Cerezas/Procesos/Descarte/Editar/{id}',                  'Cerezas\Procesos\CerezasDescarteController@Edit')->name('cerezas.procesos.descarte.edit');
Route::put('Cerezas/Procesos/Descarte/Update/{id}',                  'Cerezas\Procesos\CerezasDescarteController@Update')->name('cerezas.procesos.descarte.update');
Route::delete('Cerezas/Procesos/Descarte/Delete/{id}',               'Cerezas\Procesos\CerezasDescarteController@Delete')->name('cerezas.procesos.descarte.delete');
//Imagenes Descarte
Route::post('Cerezas/Procesos/Descarte/Imagenes/Guardar/{id}',       'Cerezas\Procesos\CerezasDescarteController@ImgSave')->name('cerezas.procesos.imagenes.descarte.save');
Route::put('Cerezas/Procesos/Descarte/Imagenes/Update',              'Cerezas\Procesos\CerezasDescarteController@ImgUpdate')->name('cerezas.procesos.imagenes.descarte.update');
Route::delete('Cerezas/Procesos/Descarte/Imagenes/Delete',           'Cerezas\Procesos\CerezasDescarteController@ImgDelete')->name('cerezas.procesos.imagenes.descarte.delete');
//Pesos Envases
Route::post('Cerezas/Procesos/PesosEnvases/Guardar/{id}',            'Cerezas\Procesos\CerezasPesosEnvasesController@Save')->name('cerezas.procesos.pesosEnvases.save');
Route::get('Cerezas/Procesos/PesosEnvases/Editar/{id}',              'Cerezas\Procesos\CerezasPesosEnvasesController@Edit')->name('cerezas.procesos.pesosEnvases.edit');
Route::put('Cerezas/Procesos/PesosEnvases/Update/{id}',              'Cerezas\Procesos\CerezasPesosEnvasesController@Update')->name('cerezas.procesos.pesosEnvases.update');
Route::delete('Cerezas/Procesos/PesosEnvases/Delete/{id}',           'Cerezas\Procesos\CerezasPesosEnvasesController@Delete')->name('cerezas.procesos.pesosEnvases.delete');

//Informes
Route::get('Cerezas/Procesos/InformeWeb/{id}/{muestra}',             'Cerezas\Procesos\ProcesosCerezasInformeController@InformeWeb')->name('cerezas.procesos.informeWeb');
Route::get('Cerezas/Procesos/InformeDescarte/{id}',                  'Cerezas\Procesos\ProcesosCerezasInformeController@InformeDescarte')->name('cerezas.procesos.informeDescarte');
Route::get('Cerezas/Procesos/PDFInforme/{id}/{muestra}',             'Cerezas\Procesos\ProcesosCerezasInformeController@PDFInforme')->name('cerezas.procesos.PDFInforme');
//Consolidados
Route::get('Cerezas/Procesos/Consolidados/Procesos',                 'Cerezas\ConsolidadosCerezasController@Procesos')->name('cerezas.procesos.consolidados.procesos');
Route::get('Cerezas/Procesos/Consolidados/ExcelProcesos',            'Cerezas\ConsolidadosCerezasController@ExcelProcesos')->name('cerezas.procesos.consolidados.ExcelProcesos');
Route::get('Cerezas/Procesos/Consolidados/Descartes',                'Cerezas\ConsolidadosCerezasController@Descartes')->name('cerezas.procesos.consolidados.descartes');
Route::get('Cerezas/Procesos/Consolidados/ExcelDescartes',           'Cerezas\ConsolidadosCerezasController@ExcelDescartes')->name('cerezas.procesos.consolidados.ExcelDescartes');
Route::get('Cerezas/Procesos/Consolidados/PesosEnvases',             'Cerezas\ConsolidadosCerezasController@PesosEnvases')->name('cerezas.procesos.consolidados.PesosEnvases');
Route::get('Cerezas/Procesos/Consolidados/ExcelPesosEnvases',        'Cerezas\ConsolidadosCerezasController@ExcelPesosEnvases')->name('cerezas.procesos.consolidados.ExcelPesosEnvases');
//Emails
Route::post('Cerezas/Procesos/Emails/{id}',                          'Cerezas\CerezasController@Emailprocesos')->name('cerezas.procesos.emails');








//**************************CAROZOS************************//
//**************Recepciones******************//
Route::get('Carozos/Recepciones/Monfrut',                         'Carozos\Recepciones\CarozosRecepcionController@IndexMonfrut')->name('carozos.recepciones.IndexMonfrut');
Route::get('Carozos/Recepciones/Clientes',                        'Carozos\Recepciones\CarozosRecepcionController@IndexClientes')->name('carozos.recepciones.IndexClientes');

Route::post('Carozos/Recepciones/Guardar',                        'Carozos\Recepciones\CarozosRecepcionController@Save')->name('carozos.recepciones.save');
Route::get('Carozos/Recepciones/Info/{id}',                       'Carozos\Recepciones\CarozosRecepcionController@Info')->name('carozos.recepciones.info');
Route::put('Carozos/Recepciones/Info/Update/{id}',                'Carozos\Recepciones\CarozosRecepcionController@InfoUpdate')->name('carozos.recepciones.InfoUpdate');
Route::delete('Carozos/Recepciones/Delete/{id}',                  'Carozos\Recepciones\CarozosRecepcionController@Delete')->name('carozos.recepciones.delete');
//Muestras
Route::get('Carozos/Recepciones/Muestra/{id}/{muestra}',          'Carozos\Recepciones\CarozosRecepcionController@Samples')->name('carozos.recepciones.samples');
Route::put('Carozos/Recepciones/Muestra/Update/{id}',             'Carozos\Recepciones\CarozosRecepcionController@SamplesUpdate')->name('carozos.recepciones.samples.update');
Route::post('Carozos/Recepciones/Muestra/New/{id}',               'Carozos\Recepciones\CarozosRecepcionController@SamplesNew')->name('carozos.recepciones.samples.new');
Route::delete('Carozos/Recepciones/Muestra/Delete/{id}',          'Carozos\Recepciones\CarozosRecepcionController@SamplesDelete')->name('carozos.recepciones.samples.delete');
//Imágenes
Route::post('Carozos/Recepciones/Imagenes/Guardar/{id}',          'Carozos\Recepciones\CarozosImagenesController@Save')->name('carozos.recepciones.imagenes.save');
Route::put('Carozos/Recepciones/Imagenes/Update',                 'Carozos\Recepciones\CarozosImagenesController@Update')->name('carozos.recepciones.imagenes.update');
Route::delete('Carozos/Recepciones/Imagenes/Delete',              'Carozos\Recepciones\CarozosImagenesController@Delete')->name('carozos.recepciones.imagenes.delete');
//Temperaturas
Route::post('Carozos/Recepciones/Temperaturas/Guardar/{id}',              'Carozos\Recepciones\CarozosTemperaturasController@Save')->name('carozos.recepciones.temperaturas.save');
Route::get('Carozos/Recepciones/Temperaturas/Muestras/{id}/{muestra}',    'Carozos\Recepciones\CarozosTemperaturasController@Samples')->name('carozos.recepciones.temperaturas.samples');
Route::put('Carozos/Recepciones/Temperaturas/Update',                     'Carozos\Recepciones\CarozosTemperaturasController@Update')->name('carozos.recepciones.temperaturas.update');
Route::get('Carozos/Recepciones/Temperaturas/Delete/{id}',                'Carozos\Recepciones\CarozosTemperaturasController@Delete')->name('carozos.recepciones.temperaturas.delete');
//Calibres
Route::post('Carozos/Recepciones/Calibres/Guardar/{id}',                  'Carozos\Recepciones\CarozosCalibreController@Save')->name('carozos.recepciones.calibres.save');
Route::get('Carozos/Recepciones/Calibres/Muestras/{id}/{muestra}',        'Carozos\Recepciones\CarozosCalibreController@Samples')->name('carozos.recepciones.calibres.samples');
Route::put('Carozos/Recepciones/Calibres/Update',                         'Carozos\Recepciones\CarozosCalibreController@Update')->name('carozos.recepciones.calibres.update');
Route::get('Carozos/Recepciones/Calibres/Delete/{id}',                    'Carozos\Recepciones\CarozosCalibreController@Delete')->name('carozos.recepciones.calibres.delete');
Route::get('Carozos/Recepciones/Calibres/AllDelete',                      'Carozos\Recepciones\CarozosCalibreController@AllDelete')->name('carozos.recepciones.calibres.AllDelete');
//Firmezas
Route::get('Carozos/Recepciones/Firmezas/{id}/{muestra}',                 'Carozos\Recepciones\CarozosFirmezasController@Index')->name('carozos.recepciones.firmezas');
Route::post('Carozos/Recepciones/Firmezas/Guardar/{id}',                  'Carozos\Recepciones\CarozosFirmezasController@Save')->name('carozos.recepciones.firmezas.save');
Route::put('Carozos/Recepciones/FirmezasUpdate/{id}',                     'Carozos\Recepciones\CarozosFirmezasController@Update')->name('carozos.recepciones.firmezas.update');
Route::get('Carozos/Recepciones/FirmezasDelete/{id}',                     'Carozos\Recepciones\CarozosFirmezasController@Delete')->name('carozos.recepciones.firmezas.delete');
//Informes
Route::get('Carozos/Recepciones/Informe/{id}/{muestra}',                  'Carozos\Recepciones\CarozosInformeRecepcionController@Informe')->name('carozos.recepciones.informe');
Route::get('Carozos/Recepciones/Informe/PDF/{id}/{muestra}',              'Carozos\Recepciones\CarozosInformeRecepcionController@PdfInforme')->name('carozos.recepciones.PDFinforme');
//Descargas Informes
Route::get('Carozos/Recepciones/Informe/FirmezaExportExcel/{id}/{muestra}',  'Carozos\Recepciones\CarozosInformeRecepcionController@FirmezaExportExcel')->name('carozos.recepciones.informe.FirmezaExportExcel');
//Consolidado
Route::get('Carozos/Recepciones/Consolidado',                             'Carozos\ConsolidadosCarozosController@Recepcion')->name('carozos.recepciones.consolidados');
Route::get('Carozos/Recepciones/ConsolidadoFirmezas/Excel',               'Carozos\ConsolidadosCarozosController@RecepcionFirmezaExcel')->name('carozos.recepciones.consolidados.RecepcionFirmezaExcel');
Route::get('Carozos/Recepciones/ConsolidadoTemperaturas/Excel',           'Carozos\ConsolidadosCarozosController@RecepcionTemperaturasExcel')->name('carozos.recepciones.consolidados.RecepcionTemperaturasExcel');

//Emails
Route::post('Carozos/Recepciones/Emails/{id}',                            'Carozos\CarozosController@EmailRecepcion')->name('carozos.recepciones.emails');




//**************Procesos******************//
Route::get('Carozos/Procesos/Index',                                 'Carozos\Procesos\CarozosProcesosController@Index')->name('carozos.procesos.index');
Route::post('Carozos/Procesos/Guardar',                              'Carozos\Procesos\CarozosProcesosController@Save')->name('carozos.procesos.save');
Route::get('Carozos/Procesos/Info/{id}',                             'Carozos\Procesos\CarozosProcesosController@Info')->name('carozos.procesos.info');
Route::put('Carozos/Procesos/Info/Update/{id}',                      'Carozos\Procesos\CarozosProcesosController@InfoUpdate')->name('carozos.procesos.infoUpdate');
Route::delete('Carozos/Procesos/Delete/{id}',                        'Carozos\Procesos\CarozosProcesosController@Delete')->name('carozos.procesos.delete');
//Embalajes
Route::get('Carozos/Procesos/Embalaje/{id}/{muestra}',               'Carozos\Procesos\CarozosProcesosController@Embalaje');
Route::post('Carozos/Procesos/Embalaje/Guardar/{id}',                'Carozos\Procesos\CarozosProcesosController@EmbalajeSave')->name('carozos.procesos.embalajes.save');
Route::put('Carozos/Procesos/Embalaje/Update/{id}',                  'Carozos\Procesos\CarozosProcesosController@EmbalajeUpdate')->name('carozos.procesos.embalajes.update');
Route::get('Carozos/Procesos/Delete/Embalaje/{id}',                  'Carozos\Procesos\CarozosProcesosController@EmbalajeDelete')->name('carozos.procesos.embalajes.delete');
//Muestras
Route::post('Carozos/Procesos/Muestras/Guardar/{id}',                'Carozos\Procesos\CarozosMuestrasController@Save')->name('carozos.procesos.muestras.save');
Route::get('Carozos/Procesos/Muestras/Editar/{id}',                  'Carozos\Procesos\CarozosMuestrasController@Edit')->name('carozos.procesos.muestras.edit');
Route::put('Carozos/Procesos/Muestras/Update/{id}',                  'Carozos\Procesos\CarozosMuestrasController@Update')->name('carozos.procesos.muestras.update');
Route::delete('Carozos/Procesos/Muestras/Delete/{id}',               'Carozos\Procesos\CarozosMuestrasController@Delete')->name('carozos.procesos.muestras.delete');
//Imagenes
Route::post('Carozos/Procesos/Imagenes/Guardar/{id}',                'Carozos\Procesos\CarozosImagenesController@Save')->name('carozos.procesos.imagenes.save');
Route::put('Carozos/Procesos/Imagenes/Update',                       'Carozos\Procesos\CarozosImagenesController@Update')->name('carozos.procesos.imagenes.update');
Route::delete('Carozos/Procesos/Imagenes/Delete',                    'Carozos\Procesos\CarozosImagenesController@Delete')->name('carozos.procesos.imagenes.delete');
//Descarte
Route::get('Carozos/Procesos/Descarte/{id}',                         'Carozos\Procesos\CarozosDescarteController@Index')->name('carozos.procesos.descarte');
Route::post('Carozos/Procesos/Descarte/Guardar/{id}',                'Carozos\Procesos\CarozosDescarteController@Save')->name('carozos.procesos.descarte.save');
Route::get('Carozos/Procesos/Descarte/Editar/{id}',                  'Carozos\Procesos\CarozosDescarteController@Edit')->name('carozos.procesos.descarte.edit');
Route::put('Carozos/Procesos/Descarte/Update/{id}',                  'Carozos\Procesos\CarozosDescarteController@Update')->name('carozos.procesos.descarte.update');
Route::delete('Carozos/Procesos/Descarte/Delete/{id}',               'Carozos\Procesos\CarozosDescarteController@Delete')->name('carozos.procesos.descarte.delete');
//Imagenes Descarte
Route::post('Carozos/Procesos/Descarte/Imagenes/Guardar/{id}',       'Carozos\Procesos\CarozosDescarteController@ImgSave')->name('carozos.procesos.imagenes.descarte.save');
Route::put('Carozos/Procesos/Descarte/Imagenes/Update',              'Carozos\Procesos\CarozosDescarteController@ImgUpdate')->name('carozos.procesos.imagenes.descarte.update');
Route::delete('Carozos/Procesos/Descarte/Imagenes/Delete',           'Carozos\Procesos\CarozosDescarteController@ImgDelete')->name('carozos.procesos.imagenes.descarte.delete');
//Pesos Envases
Route::post('Carozos/Procesos/PesosEnvases/Guardar/{id}',            'Carozos\Procesos\CarozosPesosEnvasesController@Save')->name('carozos.procesos.pesosEnvases.save');
Route::get('Carozos/Procesos/PesosEnvases/Editar/{id}',              'Carozos\Procesos\CarozosPesosEnvasesController@Edit')->name('carozos.procesos.pesosEnvases.edit');
Route::put('Carozos/Procesos/PesosEnvases/Update/{id}',              'Carozos\Procesos\CarozosPesosEnvasesController@Update')->name('carozos.procesos.pesosEnvases.update');
Route::delete('Carozos/Procesos/PesosEnvases/Delete/{id}',           'Carozos\Procesos\CarozosPesosEnvasesController@Delete')->name('carozos.procesos.pesosEnvases.delete');
//Evaluacion Calibres
Route::get('Carozos/Procesos/EvaluacionCalibres/Index/{id}',         'Carozos\Procesos\CarozosEvaluacionCalibresController@Index')->name('carozos.procesos.evaluacionCalibres.index');
Route::post('Carozos/Procesos/EvaluacionCalibres/Guardar/{id}',      'Carozos\Procesos\CarozosEvaluacionCalibresController@Save')->name('carozos.procesos.evaluacionCalibres.save');
Route::get('Carozos/Procesos/EvaluacionCalibres/Editar/{id}',        'Carozos\Procesos\CarozosEvaluacionCalibresController@Edit')->name('carozos.procesos.evaluacionCalibres.edit');
Route::put('Carozos/Procesos/EvaluacionCalibres/Update/{id}',        'Carozos\Procesos\CarozosEvaluacionCalibresController@Update')->name('carozos.procesos.evaluacionCalibres.update');
Route::delete('Carozos/Procesos/EvaluacionCalibres/Delete/{id}',     'Carozos\Procesos\CarozosEvaluacionCalibresController@Delete')->name('carozos.procesos.evaluacionCalibres.delete');


//Informes
Route::get('Carozos/Procesos/InformeWeb/{id}/{muestra}',             'Carozos\Procesos\ProcesosCarozosInformeController@InformeWeb')->name('carozos.procesos.informeWeb');
Route::get('Carozos/Procesos/InformeDescarte/{id}',                  'Carozos\Procesos\ProcesosCarozosInformeController@InformeDescarte')->name('carozos.procesos.informeDescarte');
Route::get('Carozos/Procesos/PDFInforme/{id}/{muestra}',             'Carozos\Procesos\ProcesosCarozosInformeController@PDFInforme')->name('carozos.procesos.PDFInforme');
Route::get('Carozos/Procesos/InformeCalibres/{id}',                  'Carozos\Procesos\ProcesosCarozosInformeController@InformeCalibres')->name('carozos.procesos.InformeCalibres');
//Consolidados
Route::get('Carozos/Procesos/Consolidados/Procesos',                 'Carozos\ConsolidadosCarozosController@Procesos')->name('carozos.procesos.consolidados.procesos');
Route::get('Carozos/Procesos/Consolidados/ExcelProcesos',            'Carozos\ConsolidadosCarozosController@ExcelProcesos')->name('carozos.procesos.consolidados.ExcelProcesos');
Route::get('Carozos/Procesos/Consolidados/Descartes',                'Carozos\ConsolidadosCarozosController@Descartes')->name('carozos.procesos.consolidados.descartes');
Route::get('Carozos/Procesos/Consolidados/ExcelDescartes',           'Carozos\ConsolidadosCarozosController@ExcelDescartes')->name('carozos.procesos.consolidados.ExcelDescartes');
Route::get('Carozos/Procesos/Consolidados/PesosEnvases',             'Carozos\ConsolidadosCarozosController@PesosEnvases')->name('carozos.procesos.consolidados.PesosEnvases');
Route::get('Carozos/Procesos/Consolidados/ExcelPesosEnvases',        'Carozos\ConsolidadosCarozosController@ExcelPesosEnvases')->name('carozos.procesos.consolidados.ExcelPesosEnvases');
//Emails
Route::post('Carozos/Procesos/Emails/{id}',                          'Carozos\CarozosController@Emailprocesos')->name('carozos.procesos.emails');












//**************************DAGEN************************//
//**************Recepciones******************//
Route::get('Dagen/Recepciones/Monfrut',                                 'Dagen\Recepciones\DagenRecepcionController@IndexMonfrut')->name('dagen.recepciones.IndexMonfrut');
Route::get('Dagen/Recepciones/Clientes',                                'Dagen\Recepciones\DagenRecepcionController@IndexClientes')->name('dagen.recepciones.IndexClientes');

Route::post('Dagen/Recepciones/Guardar',                                'Dagen\Recepciones\DagenRecepcionController@Save')->name('dagen.recepciones.save');
Route::get('Dagen/Recepciones/Info/{id}',                               'Dagen\Recepciones\DagenRecepcionController@Info')->name('dagen.recepciones.info');
Route::put('Dagen/Recepciones/Info/Update/{id}',                        'Dagen\Recepciones\DagenRecepcionController@InfoUpdate')->name('dagen.recepciones.InfoUpdate');
Route::delete('Dagen/Recepciones/Delete/{id}',                          'Dagen\Recepciones\DagenRecepcionController@Delete')->name('dagen.recepciones.delete');
//Muestras
Route::get('Dagen/Recepciones/Muestra/{id}/{muestra}',                  'Dagen\Recepciones\DagenRecepcionController@Samples')->name('dagen.recepciones.samples');
Route::put('Dagen/Recepciones/Muestra/Update/{id}',                     'Dagen\Recepciones\DagenRecepcionController@SamplesUpdate')->name('dagen.recepciones.samples.update');
Route::post('Dagen/Recepciones/Muestra/New/{id}',                       'Dagen\Recepciones\DagenRecepcionController@SamplesNew')->name('dagen.recepciones.samples.new');
Route::delete('Dagen/Recepciones/Muestra/Delete/{id}',                  'Dagen\Recepciones\DagenRecepcionController@SamplesDelete')->name('dagen.recepciones.samples.delete');
//Imágenes
Route::post('Dagen/Recepciones/Imagenes/Guardar/{id}',                  'Dagen\Recepciones\DagenImagenesController@Save')->name('dagen.recepciones.imagenes.save');
Route::put('Dagen/Recepciones/Imagenes/Update',                         'Dagen\Recepciones\DagenImagenesController@Update')->name('dagen.recepciones.imagenes.update');
Route::delete('Dagen/Recepciones/Imagenes/Delete',                      'Dagen\Recepciones\DagenImagenesController@Delete')->name('dagen.recepciones.imagenes.delete');
//Temperaturas
Route::post('Dagen/Recepciones/Temperaturas/Guardar/{id}',              'Dagen\Recepciones\DagenTemperaturasController@Save')->name('dagen.recepciones.temperaturas.save');
Route::get('Dagen/Recepciones/Temperaturas/Muestras/{id}/{muestra}',    'Dagen\Recepciones\DagenTemperaturasController@Samples')->name('dagen.recepciones.temperaturas.samples');
Route::put('Dagen/Recepciones/Temperaturas/Update',                     'Dagen\Recepciones\DagenTemperaturasController@Update')->name('dagen.recepciones.temperaturas.update');
Route::get('Dagen/Recepciones/Temperaturas/Delete/{id}',                'Dagen\Recepciones\DagenTemperaturasController@Delete')->name('dagen.recepciones.temperaturas.delete');
//Calibres
Route::post('Dagen/Recepciones/Calibres/{id}',                            'Dagen\Recepciones\DagenCalibresController@Save')->name('dagen.recepciones.calibres.save');
Route::get('/Dagen/Recepciones/Calibres/Show/{id}/{muestra}',             'Dagen\Recepciones\DagenCalibresController@Show')->name('dagen.recepciones.calibres.show');
Route::get('/Dagen/Recepciones/Calibres/Diametros/{id}',                  'Dagen\Recepciones\DagenCalibresController@Diametros')->name('dagen.recepciones.calibres.diametros');
Route::delete('/Dagen/Recepciones/CalibresDelete/{id}/{recep}/{muestra}', 'Dagen\Recepciones\DagenCalibresController@Delete')->name('dagen.recepciones.calibresDelete');
//Firmezas
Route::get('Dagen/Recepciones/Firmezas/{id}/{muestra}',                 'Dagen\Recepciones\DagenFirmezasController@Index')->name('dagen.recepciones.firmezas');
Route::post('Dagen/Recepciones/Firmezas/Guardar/{id}',                  'Dagen\Recepciones\DagenFirmezasController@Save')->name('dagen.recepciones.firmezas.save');
Route::put('Dagen/Recepciones/FirmezasUpdate/{id}',                     'Dagen\Recepciones\DagenFirmezasController@Update')->name('dagen.recepciones.firmezas.update');
Route::get('Dagen/Recepciones/FirmezasDelete/{id}',                     'Dagen\Recepciones\DagenFirmezasController@Delete')->name('dagen.recepciones.firmezas.delete');
//Informes
Route::get('Dagen/Recepciones/Informe/{id}/{muestra}',                  'Dagen\Recepciones\DagenInformeRecepcionController@Informe')->name('dagen.recepciones.informe');
Route::get('Dagen/Recepciones/Informe/PDF/{id}/{muestra}',              'Dagen\Recepciones\DagenInformeRecepcionController@PdfInforme')->name('dagen.recepciones.PDFinforme');
//Descargas Informes
Route::get('Dagen/Recepciones/Informe/FirmezaExportExcel/{id}/{muestra}',  'Dagen\Recepciones\DagenInformeRecepcionController@FirmezaExportExcel')->name('dagen.recepciones.informe.FirmezaExportExcel');
//Emails
Route::post('Dagen/Recepciones/Emails/{id}',                            'Dagen\DagenController@EmailRecepcion')->name('dagen.recepciones.emails');
//Consolidado
Route::get('Dagen/Recepciones/Consolidado',                             'Dagen\ConsolidadosDagenController@Recepcion')->name('dagen.recepciones.consolidados');
Route::get('Dagen/Recepciones/Consolidado/ExportExcel',                 'Dagen\ConsolidadosDagenController@RecepcionExportExcel')->name('dagen.recepciones.consolidados.RecepcionExportExcel');
Route::get('Dagen/Recepciones/ConsolidadoFirmezas/Excel',               'Dagen\ConsolidadosDagenController@RecepcionFirmezaExcel')->name('dagen.recepciones.consolidados.RecepcionFirmezaExcel');
Route::get('Dagen/Recepciones/ConsolidadoTemperaturas/Excel',           'Dagen\ConsolidadosDagenController@RecepcionTemperaturasExcel')->name('dagen.recepciones.consolidados.RecepcionTemperaturasExcel');





//**************Procesos******************//
Route::get('Dagen/Procesos/Index',                                 'Dagen\Procesos\DagenProcesosController@Index')->name('dagen.procesos.index');
Route::post('Dagen/Procesos/Guardar',                              'Dagen\Procesos\DagenProcesosController@Save')->name('dagen.procesos.save');
Route::get('Dagen/Procesos/Info/{id}',                             'Dagen\Procesos\DagenProcesosController@Info')->name('dagen.procesos.info');
Route::put('Dagen/Procesos/Info/Update/{id}',                      'Dagen\Procesos\DagenProcesosController@InfoUpdate')->name('dagen.procesos.infoUpdate');
Route::delete('Dagen/Procesos/Delete/{id}',                        'Dagen\Procesos\DagenProcesosController@Delete')->name('dagen.procesos.delete');
//Embalajes
Route::get('Dagen/Procesos/Embalaje/{id}/{muestra}',               'Dagen\Procesos\DagenProcesosController@Embalaje');
Route::post('Dagen/Procesos/Embalaje/Guardar/{id}',                'Dagen\Procesos\DagenProcesosController@EmbalajeSave')->name('dagen.procesos.embalajes.save');
Route::put('Dagen/Procesos/Embalaje/Update/{id}',                  'Dagen\Procesos\DagenProcesosController@EmbalajeUpdate')->name('dagen.procesos.embalajes.update');
Route::get('Dagen/Procesos/Delete/Embalaje/{id}',                  'Dagen\Procesos\DagenProcesosController@EmbalajeDelete')->name('dagen.procesos.embalajes.delete');
//Muestras
Route::post('Dagen/Procesos/Muestras/Guardar/{id}',                'Dagen\Procesos\DagenMuestrasController@Save')->name('dagen.procesos.muestras.save');
Route::get('Dagen/Procesos/Muestras/Editar/{id}',                  'Dagen\Procesos\DagenMuestrasController@Edit')->name('dagen.procesos.muestras.edit');
Route::put('Dagen/Procesos/Muestras/Update/{id}',                  'Dagen\Procesos\DagenMuestrasController@Update')->name('dagen.procesos.muestras.update');
Route::delete('Dagen/Procesos/Muestras/Delete/{id}',               'Dagen\Procesos\DagenMuestrasController@Delete')->name('dagen.procesos.muestras.delete');
//Imagenes
Route::post('Dagen/Procesos/Imagenes/Guardar/{id}',                'Dagen\Procesos\DagenImagenesController@Save')->name('dagen.procesos.imagenes.save');
Route::put('Dagen/Procesos/Imagenes/Update',                       'Dagen\Procesos\DagenImagenesController@Update')->name('dagen.procesos.imagenes.update');
Route::delete('Dagen/Procesos/Imagenes/Delete',                    'Dagen\Procesos\DagenImagenesController@Delete')->name('dagen.procesos.imagenes.delete');
//Descarte
Route::get('Dagen/Procesos/Descarte/{id}',                         'Dagen\Procesos\DagenDescarteController@Index')->name('dagen.procesos.descarte');
Route::post('Dagen/Procesos/Descarte/Guardar/{id}',                'Dagen\Procesos\DagenDescarteController@Save')->name('dagen.procesos.descarte.save');
Route::get('Dagen/Procesos/Descarte/Editar/{id}',                  'Dagen\Procesos\DagenDescarteController@Edit')->name('dagen.procesos.descarte.edit');
Route::put('Dagen/Procesos/Descarte/Update/{id}',                  'Dagen\Procesos\DagenDescarteController@Update')->name('dagen.procesos.descarte.update');
Route::delete('Dagen/Procesos/Descarte/Delete/{id}',               'Dagen\Procesos\DagenDescarteController@Delete')->name('dagen.procesos.descarte.delete');
//Imagenes Descarte
Route::post('Dagen/Procesos/Descarte/Imagenes/Guardar/{id}',       'Dagen\Procesos\DagenDescarteController@ImgSave')->name('dagen.procesos.imagenes.descarte.save');
Route::put('Dagen/Procesos/Descarte/Imagenes/Update',              'Dagen\Procesos\DagenDescarteController@ImgUpdate')->name('dagen.procesos.imagenes.descarte.update');
Route::delete('Dagen/Procesos/Descarte/Imagenes/Delete',           'Dagen\Procesos\DagenDescarteController@ImgDelete')->name('dagen.procesos.imagenes.descarte.delete');
//Pesos Envases
Route::post('Dagen/Procesos/PesosEnvases/Guardar/{id}',            'Dagen\Procesos\DagenPesosEnvasesController@Save')->name('dagen.procesos.pesosEnvases.save');
Route::get('Dagen/Procesos/PesosEnvases/Editar/{id}',              'Dagen\Procesos\DagenPesosEnvasesController@Edit')->name('dagen.procesos.pesosEnvases.edit');
Route::put('Dagen/Procesos/PesosEnvases/Update/{id}',              'Dagen\Procesos\DagenPesosEnvasesController@Update')->name('dagen.procesos.pesosEnvases.update');
Route::delete('Dagen/Procesos/PesosEnvases/Delete/{id}',           'Dagen\Procesos\DagenPesosEnvasesController@Delete')->name('dagen.procesos.pesosEnvases.delete');
//Informes
Route::get('Dagen/Procesos/InformeWeb/{id}/{muestra}',             'Dagen\Procesos\ProcesosDagenInformeController@InformeWeb')->name('dagen.procesos.informeWeb');
Route::get('Dagen/Procesos/InformeDescarte/{id}',                  'Dagen\Procesos\ProcesosDagenInformeController@InformeDescarte')->name('dagen.procesos.informeDescarte');
Route::get('Dagen/Procesos/PDFInforme/{id}/{muestra}',             'Dagen\Procesos\ProcesosDagenInformeController@PDFInforme')->name('dagen.procesos.PDFInforme');
//Consolidados
Route::get('Dagen/Procesos/Consolidados/Procesos',                 'Dagen\ConsolidadosDagenController@Procesos')->name('dagen.procesos.consolidados.procesos');
Route::get('Dagen/Procesos/Consolidados/ExcelProcesos',            'Dagen\ConsolidadosDagenController@ExcelProcesos')->name('dagen.procesos.consolidados.ExcelProcesos');
Route::get('Dagen/Procesos/Consolidados/Descartes',                'Dagen\ConsolidadosDagenController@Descartes')->name('dagen.procesos.consolidados.descartes');
Route::get('Dagen/Procesos/Consolidados/ExcelDescartes',           'Dagen\ConsolidadosDagenController@ExcelDescartes')->name('dagen.procesos.consolidados.ExcelDescartes');
Route::get('Dagen/Procesos/Consolidados/PesosEnvases',             'Dagen\ConsolidadosDagenController@PesosEnvases')->name('dagen.procesos.consolidados.PesosEnvases');
Route::get('Dagen/Procesos/Consolidados/ExcelPesosEnvases',        'Dagen\ConsolidadosDagenController@ExcelPesosEnvases')->name('dagen.procesos.consolidados.ExcelPesosEnvases');
//Emails
Route::post('Dagen/Procesos/Emails/{id}',                          'Dagen\DagenController@Emailprocesos')->name('dagen.procesos.emails');












//--------------------------------------------------MANZANA---------------------------------------------------------//
//**************Recepciones******************//
Route::get('Manzana/Recepciones/Monfrut',                     'Manzana\Recepciones\ManzanaRecepcionController@IndexMonfrut')->name('manzana.recepciones.monfrut');
Route::get('Manzana/Recepciones/Clientes',                    'Manzana\Recepciones\ManzanaRecepcionController@IndexClientes')->name('manzana.recepciones.clientes');
Route::post('Manzana/Recepciones/Guardar',                    'Manzana\Recepciones\ManzanaRecepcionController@Save')->name('manzana.recepciones.save');
Route::get('Manzana/Recepciones/Info/{id}',                   'Manzana\Recepciones\ManzanaRecepcionController@Info')->name('manzana.recepciones.info');
Route::put('Manzana/Recepciones/Info/Update/{id}',            'Manzana\Recepciones\ManzanaRecepcionController@InfoUpdate')->name('manzana.recepciones.update');
Route::delete('Manzana/Recepciones/Delete/{id}',              'Manzana\Recepciones\ManzanaRecepcionController@Delete')->name('manzana.recepciones.delete');
//Muestras
Route::get('Manzana/Recepciones/Muestra/{id}/{muestra}',          'Manzana\Recepciones\ManzanaRecepcionController@Samples')->name('manzana.recepciones.samples');
Route::put('Manzana/Recepciones/Muestra/Update/{id}',             'Manzana\Recepciones\ManzanaRecepcionController@SamplesUpdate')->name('manzana.recepciones.samples.update');
Route::post('Manzana/Recepciones/Muestra/New/{id}',               'Manzana\Recepciones\ManzanaRecepcionController@SamplesNew')->name('manzana.recepciones.samples.new');
Route::delete('Manzana/Recepciones/Muestra/Delete/{id}',          'Manzana\Recepciones\ManzanaRecepcionController@SamplesDelete')->name('manzana.recepciones.samples.delete');
//Imágenes
Route::post('Manzana/Recepciones/Imagenes/Guardar/{id}',         'Manzana\Recepciones\ManzanaImagenesController@Save')->name('manzana.recepciones.imagenes.save');
Route::put('Manzana/Recepciones/Imagenes/Update',                'Manzana\Recepciones\ManzanaImagenesController@Update')->name('manzana.recepciones.imagenes.update');
Route::delete('Manzana/Recepciones/Imagenes/Delete',             'Manzana\Recepciones\ManzanaImagenesController@Delete')->name('manzana.recepciones.imagenes.delete');
//Temperaturas
Route::post('Manzana/Recepciones/Temperaturas/Guardar/{id}',              'Manzana\Recepciones\ManzanaTemperaturasController@TemperaturaSave')->name('manzana.recepciones.temperaturas.save');
Route::get('Manzana/Recepciones/Temperaturas/Muestras/{id}/{muestra}',    'Manzana\Recepciones\ManzanaTemperaturasController@TemperaturaSamples')->name('manzana.recepciones.temperaturas.samples');
Route::put('Manzana/Recepciones/Temperaturas/Update',                     'Manzana\Recepciones\ManzanaTemperaturasController@TemperaturaUpdate')->name('manzana.recepciones.temperaturas.update');
Route::get('Manzana/Recepciones/Temperaturas/Delete/{id}',                'Manzana\Recepciones\ManzanaTemperaturasController@TemperaturaDelete')->name('manzana.recepciones.temperaturas.delete');
//Calibres
Route::post('Manzana/Recepciones/Calibres/Guardar/{id}',                  'Manzana\Recepciones\ManzanaCalibreController@Save')->name('manzana.recepciones.calibres.save');
Route::get('Manzana/Recepciones/Calibres/Muestras/{id}/{muestra}',        'Manzana\Recepciones\ManzanaCalibreController@Samples')->name('manzana.recepciones.calibres.samples');
Route::put('Manzana/Recepciones/Calibres/Update',                         'Manzana\Recepciones\ManzanaCalibreController@Update')->name('manzana.recepciones.calibres.update');
Route::get('Manzana/Recepciones/Calibres/Delete/{id}',                    'Manzana\Recepciones\ManzanaCalibreController@Delete')->name('manzana.recepciones.calibres.delete');
Route::get('Manzana/Recepciones/Calibres/AllDelete',                      'Manzana\Recepciones\ManzanaCalibreController@AllDelete')->name('manzana.recepciones.calibres.AllDelete');
//Firmezas
Route::get('Manzana/Recepciones/Firmezas/{id}/{muestra}',                 'Manzana\Recepciones\ManzanaFirmezasController@Index')->name('manzana.recepciones.firmezas');
Route::post('Manzana/Recepciones/Firmezas/Guardar/{id}',                  'Manzana\Recepciones\ManzanaFirmezasController@Save')->name('manzana.recepciones.firmezas.save');
Route::put('Manzana/Recepciones/FirmezasUpdate',                          'Manzana\Recepciones\ManzanaFirmezasController@Update')->name('manzana.recepciones.firmezas.update');
Route::get('Manzana/Recepciones/FirmezasDelete/{id}',                     'Manzana\Recepciones\ManzanaFirmezasController@Delete')->name('manzana.recepciones.firmezas.delete');
//Informes
Route::get('Manzana/Recepciones/Informe/{url}/{muestra}',                  'Manzana\Recepciones\ManzanaInformeRecepcionController@Informe')->name('manzana.recepciones.informe');
Route::get('Manzana/Recepciones/Informe/PDF/{url}/{muestra}',              'Manzana\Recepciones\ManzanaInformeRecepcionController@PdfInforme')->name('manzana.recepciones.PDFinforme');
//Descargas Informes
Route::get('Manzana/Recepciones/Informe/FirmezaExportExcel/{id}/{muestra}',  'Manzana\Recepciones\ManzanaInformeRecepcionController@FirmezaExportExcel')->name('manzana.recepciones.informe.FirmezaExportExcel');
//Emails
Route::post('Manzana/Recepciones/Emails/{id}',                            'Manzana\ManzanaController@EmailRecepcion')->name('manzana.recepciones.emails');
//Consolidado
Route::get('Manzana/Recepciones/Consolidado',                             'Manzana\ConsolidadosManzanaController@Recepcion')->name('manzana.recepciones.consolidados');
Route::get('Manzana/Recepciones/ConsolidadoFirmezas/Excel',               'Manzana\ConsolidadosManzanaController@RecepcionFirmezaExcel')->name('manzana.recepciones.consolidados.RecepcionFirmezaExcel');
Route::get('Manzana/Recepciones/ConsolidadoTemperaturas/Excel',           'Manzana\ConsolidadosManzanaController@RecepcionTemperaturasExcel')->name('manzana.recepciones.consolidados.RecepcionTemperaturasExcel');


//**************Procesos******************//
Route::get('Manzanas/Procesos/Index',                                 'Manzana\Procesos\ManzanasProcesosController@Index')->name('manzanas.procesos.index');
Route::post('Manzanas/Procesos/Guardar',                              'Manzana\Procesos\ManzanasProcesosController@Save')->name('manzanas.procesos.save');
Route::get('Manzanas/Procesos/Info/{id}',                             'Manzana\Procesos\ManzanasProcesosController@Info')->name('manzanas.procesos.info');
Route::put('Manzanas/Procesos/Info/Update/{id}',                      'Manzana\Procesos\ManzanasProcesosController@InfoUpdate')->name('manzanas.procesos.infoUpdate');
Route::delete('Manzanas/Procesos/Delete/{id}',                        'Manzana\Procesos\ManzanasProcesosController@Delete')->name('manzanas.procesos.delete');
//Embalajes
Route::get('Manzanas/Procesos/Embalaje/{id}/{muestra}',               'Manzana\Procesos\ManzanasProcesosController@Embalaje');
Route::post('Manzanas/Procesos/Embalaje/Guardar/{id}',                'Manzana\Procesos\ManzanasProcesosController@EmbalajeSave')->name('manzanas.procesos.embalajes.save');
Route::put('Manzanas/Procesos/Embalaje/Update/{id}',                  'Manzana\Procesos\ManzanasProcesosController@EmbalajeUpdate')->name('manzanas.procesos.embalajes.update');
Route::get('Manzanas/Procesos/Delete/Embalaje/{id}',                  'Manzana\Procesos\ManzanasProcesosController@EmbalajeDelete')->name('manzanas.procesos.embalajes.delete');
//Muestras
Route::post('Manzanas/Procesos/Muestras/Guardar/{id}',                'Manzana\Procesos\ManzanasMuestrasController@Save')->name('manzanas.procesos.muestras.save');
Route::get('Manzanas/Procesos/Muestras/Editar/{id}',                  'Manzana\Procesos\ManzanasMuestrasController@Edit')->name('manzanas.procesos.muestras.edit');
Route::put('Manzanas/Procesos/Muestras/Update/{id}',                  'Manzana\Procesos\ManzanasMuestrasController@Update')->name('manzanas.procesos.muestras.update');
Route::delete('Manzanas/Procesos/Muestras/Delete/{id}',               'Manzana\Procesos\ManzanasMuestrasController@Delete')->name('manzanas.procesos.muestras.delete');
//Imagenes
Route::post('Manzanas/Procesos/Imagenes/Guardar/{id}',                'Manzana\Procesos\ManzanasImagenesController@Save')->name('manzanas.procesos.imagenes.save');
Route::put('Manzanas/Procesos/Imagenes/Update',                       'Manzana\Procesos\ManzanasImagenesController@Update')->name('manzanas.procesos.imagenes.update');
Route::delete('Manzanas/Procesos/Imagenes/Delete',                    'Manzana\Procesos\ManzanasImagenesController@Delete')->name('manzanas.procesos.imagenes.delete');
//Descarte
Route::get('Manzanas/Procesos/Descarte/{id}',                         'Manzana\Procesos\ManzanasDescarteController@Index')->name('manzanas.procesos.descarte');
Route::post('Manzanas/Procesos/Descarte/Guardar/{id}',                'Manzana\Procesos\ManzanasDescarteController@Save')->name('manzanas.procesos.descarte.save');
Route::get('Manzanas/Procesos/Descarte/Editar/{id}',                  'Manzana\Procesos\ManzanasDescarteController@Edit')->name('manzanas.procesos.descarte.edit');
Route::put('Manzanas/Procesos/Descarte/Update/{id}',                  'Manzana\Procesos\ManzanasDescarteController@Update')->name('manzanas.procesos.descarte.update');
Route::delete('Manzanas/Procesos/Descarte/Delete/{id}',               'Manzana\Procesos\ManzanasDescarteController@Delete')->name('manzanas.procesos.descarte.delete');
//Imagenes Descarte
Route::post('Manzanas/Procesos/Descarte/Imagenes/Guardar/{id}',       'Manzana\Procesos\ManzanasDescarteController@ImgSave')->name('manzanas.procesos.imagenes.descarte.save');
Route::put('Manzanas/Procesos/Descarte/Imagenes/Update',              'Manzana\Procesos\ManzanasDescarteController@ImgUpdate')->name('manzanas.procesos.imagenes.descarte.update');
Route::delete('Manzanas/Procesos/Descarte/Imagenes/Delete',           'Manzana\Procesos\ManzanasDescarteController@ImgDelete')->name('manzanas.procesos.imagenes.descarte.delete');
//Pesos Envases
Route::post('Manzanas/Procesos/PesosEnvases/Guardar/{id}',            'Manzana\Procesos\ManzanasPesosEnvasesController@Save')->name('manzanas.procesos.pesosEnvases.save');
Route::get('Manzanas/Procesos/PesosEnvases/Editar/{id}',              'Manzana\Procesos\ManzanasPesosEnvasesController@Edit')->name('manzanas.procesos.pesosEnvases.edit');
Route::put('Manzanas/Procesos/PesosEnvases/Update/{id}',              'Manzana\Procesos\ManzanasPesosEnvasesController@Update')->name('manzanas.procesos.pesosEnvases.update');
Route::delete('Manzanas/Procesos/PesosEnvases/Delete/{id}',           'Manzana\Procesos\ManzanasPesosEnvasesController@Delete')->name('manzanas.procesos.pesosEnvases.delete');

//Informes
Route::get('Manzanas/Procesos/InformeWeb/{id}/{muestra}',             'Manzana\Procesos\ProcesosManzanasInformeController@InformeWeb')->name('manzanas.procesos.informeWeb');
Route::get('Manzanas/Procesos/InformeDescarte/{id}',                  'Manzana\Procesos\ProcesosManzanasInformeController@InformeDescarte')->name('manzanas.procesos.informeDescarte');
Route::get('Manzanas/Procesos/PDFInforme/{id}/{muestra}',             'Manzana\Procesos\ProcesosManzanasInformeController@PDFInforme')->name('manzanas.procesos.PDFInforme');
//Consolidados
Route::get('Manzanas/Procesos/Consolidados/Procesos',                 'Manzana\ConsolidadosManzanaController@Procesos')->name('manzanas.procesos.consolidados.procesos');
Route::get('Manzanas/Procesos/Consolidados/ExcelProcesos',            'Manzana\ConsolidadosManzanaController@ExcelProcesos')->name('manzanas.procesos.consolidados.ExcelProcesos');
Route::get('Manzanas/Procesos/Consolidados/Descartes',                'Manzana\ConsolidadosManzanaController@Descartes')->name('manzanas.procesos.consolidados.descartes');
Route::get('Manzanas/Procesos/Consolidados/ExcelDescartes',           'Manzana\ConsolidadosManzanaController@ExcelDescartes')->name('manzanas.procesos.consolidados.ExcelDescartes');
//Emails
Route::post('Manzanas/Procesos/Emails/{id}',                          'Manzana\ManzanaController@Emailprocesos')->name('manzanas.procesos.emails');















//**************************PERAS************************//
//**************Recepciones******************//
Route::get('Peras/Recepciones/Monfrut',                         'Peras\Recepciones\PerasRecepcionController@IndexMonfrut')->name('peras.recepciones.IndexMonfrut');
Route::get('Peras/Recepciones/Clientes',                        'Peras\Recepciones\PerasRecepcionController@IndexClientes')->name('peras.recepciones.IndexClientes');

Route::post('Peras/Recepciones/Guardar',                        'Peras\Recepciones\PerasRecepcionController@Save')->name('peras.recepciones.save');
Route::get('Peras/Recepciones/Info/{id}',                       'Peras\Recepciones\PerasRecepcionController@Info')->name('peras.recepciones.info');
Route::put('Peras/Recepciones/Info/Update/{id}',                'Peras\Recepciones\PerasRecepcionController@InfoUpdate')->name('peras.recepciones.InfoUpdate');
Route::delete('Peras/Recepciones/Delete/{id}',                  'Peras\Recepciones\PerasRecepcionController@Delete')->name('peras.recepciones.delete');
//Muestras
Route::get('Peras/Recepciones/Muestra/{id}/{muestra}',          'Peras\Recepciones\PerasRecepcionController@Samples')->name('peras.recepciones.samples');
Route::put('Peras/Recepciones/Muestra/Update/{id}',             'Peras\Recepciones\PerasRecepcionController@SamplesUpdate')->name('peras.recepciones.samples.update');
Route::post('Peras/Recepciones/Muestra/New/{id}',               'Peras\Recepciones\PerasRecepcionController@SamplesNew')->name('peras.recepciones.samples.new');
Route::delete('Peras/Recepciones/Muestra/Delete/{id}',          'Peras\Recepciones\PerasRecepcionController@SamplesDelete')->name('peras.recepciones.samples.delete');
//Imágenes
Route::post('Peras/Recepciones/Imagenes/Guardar/{id}',          'Peras\Recepciones\PerasImagenesController@Save')->name('peras.recepciones.imagenes.save');
Route::put('Peras/Recepciones/Imagenes/Update',                 'Peras\Recepciones\PerasImagenesController@Update')->name('peras.recepciones.imagenes.update');
Route::delete('Peras/Recepciones/Imagenes/Delete',              'Peras\Recepciones\PerasImagenesController@Delete')->name('peras.recepciones.imagenes.delete');
//Temperaturas
Route::post('Peras/Recepciones/Temperaturas/Guardar/{id}',              'Peras\Recepciones\PerasTemperaturasController@Save')->name('peras.recepciones.temperaturas.save');
Route::get('Peras/Recepciones/Temperaturas/Muestras/{id}/{muestra}',    'Peras\Recepciones\PerasTemperaturasController@Samples')->name('peras.recepciones.temperaturas.samples');
Route::put('Peras/Recepciones/Temperaturas/Update',                     'Peras\Recepciones\PerasTemperaturasController@Update')->name('peras.recepciones.temperaturas.update');
Route::get('Peras/Recepciones/Temperaturas/Delete/{id}',                'Peras\Recepciones\PerasTemperaturasController@Delete')->name('peras.recepciones.temperaturas.delete');
//Calibres
Route::post('Peras/Recepciones/Calibres/Guardar/{id}',                  'Peras\Recepciones\PerasCalibreController@Save')->name('peras.recepciones.calibres.save');
Route::get('Peras/Recepciones/Calibres/Muestras/{id}/{muestra}',        'Peras\Recepciones\PerasCalibreController@Samples')->name('peras.recepciones.calibres.samples');
Route::put('Peras/Recepciones/Calibres/Update',                         'Peras\Recepciones\PerasCalibreController@Update')->name('peras.recepciones.calibres.update');
Route::get('Peras/Recepciones/Calibres/Delete/{id}',                    'Peras\Recepciones\PerasCalibreController@Delete')->name('peras.recepciones.calibres.delete');
Route::get('Peras/Recepciones/Calibres/AllDelete',                      'Peras\Recepciones\PerasCalibreController@AllDelete')->name('peras.recepciones.calibres.AllDelete');
//Firmezas
Route::get('Peras/Recepciones/Firmezas/{id}/{muestra}',                 'Peras\Recepciones\PerasFirmezasController@Index')->name('peras.recepciones.firmezas');
Route::post('Peras/Recepciones/Firmezas/Guardar/{id}',                  'Peras\Recepciones\PerasFirmezasController@Save')->name('peras.recepciones.firmezas.save');
Route::put('Peras/Recepciones/FirmezasUpdate',                          'Peras\Recepciones\PerasFirmezasController@Update')->name('peras.recepciones.firmezas.update');
Route::get('Peras/Recepciones/FirmezasDelete/{id}',                     'Peras\Recepciones\PerasFirmezasController@Delete')->name('peras.recepciones.firmezas.delete');
//Informes
Route::get('Peras/Recepciones/Informe/{url}/{muestra}',                 'Peras\Recepciones\PerasInformeRecepcionController@Informe')->name('peras.recepciones.informe');
Route::get('Peras/Recepciones/Informe/PDF/{url}/{muestra}',             'Peras\Recepciones\PerasInformeRecepcionController@PdfInforme')->name('peras.recepciones.PDFinforme');
//Descargas Informes
Route::get('Peras/Recepciones/Informe/FirmezaExportExcel/{id}/{muestra}',  'Peras\Recepciones\PerasInformeRecepcionController@FirmezaExportExcel')->name('peras.recepciones.informe.FirmezaExportExcel');
//Consolidado
Route::get('Peras/Recepciones/Consolidado',                             'Peras\ConsolidadosPerasController@Recepcion')->name('peras.recepciones.consolidados');
Route::get('Peras/Recepciones/ConsolidadoFirmezas/Excel',               'Peras\ConsolidadosPerasController@RecepcionFirmezaExcel')->name('peras.recepciones.consolidados.RecepcionFirmezaExcel');
Route::get('Peras/Recepciones/ConsolidadoTemperaturas/Excel',           'Peras\ConsolidadosPerasController@RecepcionTemperaturasExcel')->name('peras.recepciones.consolidados.RecepcionTemperaturasExcel');
//Emails
Route::post('Peras/Recepciones/Emails/{id}',                            'Peras\PerasController@EmailRecepcion')->name('peras.recepciones.emails');



//**************Procesos******************//
Route::get('Peras/Procesos/Index',                                 'Peras\Procesos\PerasProcesosController@Index')->name('peras.procesos.index');
Route::post('Peras/Procesos/Guardar',                              'Peras\Procesos\PerasProcesosController@Save')->name('peras.procesos.save');
Route::get('Peras/Procesos/Info/{id}',                             'Peras\Procesos\PerasProcesosController@Info')->name('peras.procesos.info');
Route::put('Peras/Procesos/Info/Update/{id}',                      'Peras\Procesos\PerasProcesosController@InfoUpdate')->name('peras.procesos.infoUpdate');
Route::delete('Peras/Procesos/Delete/{id}',                        'Peras\Procesos\PerasProcesosController@Delete')->name('peras.procesos.delete');
//Embalajes
Route::get('Peras/Procesos/Embalaje/{id}/{muestra}',               'Peras\Procesos\PerasProcesosController@Embalaje');
Route::post('Peras/Procesos/Embalaje/Guardar/{id}',                'Peras\Procesos\PerasProcesosController@EmbalajeSave')->name('peras.procesos.embalajes.save');
Route::put('Peras/Procesos/Embalaje/Update/{id}',                  'Peras\Procesos\PerasProcesosController@EmbalajeUpdate')->name('peras.procesos.embalajes.update');
Route::get('Peras/Procesos/Delete/Embalaje/{id}',                  'Peras\Procesos\PerasProcesosController@EmbalajeDelete')->name('peras.procesos.embalajes.delete');
//Muestras
Route::post('Peras/Procesos/Muestras/Guardar/{id}',                'Peras\Procesos\PerasMuestrasController@Save')->name('peras.procesos.muestras.save');
Route::get('Peras/Procesos/Muestras/Editar/{id}',                  'Peras\Procesos\PerasMuestrasController@Edit')->name('peras.procesos.muestras.edit');
Route::put('Peras/Procesos/Muestras/Update/{id}',                  'Peras\Procesos\PerasMuestrasController@Update')->name('peras.procesos.muestras.update');
Route::delete('Peras/Procesos/Muestras/Delete/{id}',               'Peras\Procesos\PerasMuestrasController@Delete')->name('peras.procesos.muestras.delete');
//Imagenes
Route::post('Peras/Procesos/Imagenes/Guardar/{id}',                'Peras\Procesos\PerasImagenesController@Save')->name('peras.procesos.imagenes.save');
Route::put('Peras/Procesos/Imagenes/Update',                       'Peras\Procesos\PerasImagenesController@Update')->name('peras.procesos.imagenes.update');
Route::delete('Peras/Procesos/Imagenes/Delete',                    'Peras\Procesos\PerasImagenesController@Delete')->name('peras.procesos.imagenes.delete');
//Descarte
Route::get('Peras/Procesos/Descarte/{id}',                         'Peras\Procesos\PerasDescarteController@Index')->name('peras.procesos.descarte');
Route::post('Peras/Procesos/Descarte/Guardar/{id}',                'Peras\Procesos\PerasDescarteController@Save')->name('peras.procesos.descarte.save');
Route::get('Peras/Procesos/Descarte/Editar/{id}',                  'Peras\Procesos\PerasDescarteController@Edit')->name('peras.procesos.descarte.edit');
Route::put('Peras/Procesos/Descarte/Update/{id}',                  'Peras\Procesos\PerasDescarteController@Update')->name('peras.procesos.descarte.update');
Route::delete('Peras/Procesos/Descarte/Delete/{id}',               'Peras\Procesos\PerasDescarteController@Delete')->name('peras.procesos.descarte.delete');
//Imagenes Descarte
Route::post('Peras/Procesos/Descarte/Imagenes/Guardar/{id}',       'Peras\Procesos\PerasDescarteController@ImgSave')->name('peras.procesos.imagenes.descarte.save');
Route::put('Peras/Procesos/Descarte/Imagenes/Update',              'Peras\Procesos\PerasDescarteController@ImgUpdate')->name('peras.procesos.imagenes.descarte.update');
Route::delete('Peras/Procesos/Descarte/Imagenes/Delete',           'Peras\Procesos\PerasDescarteController@ImgDelete')->name('peras.procesos.imagenes.descarte.delete');
//Pesos Envases
Route::post('Peras/Procesos/PesosEnvases/Guardar/{id}',            'Peras\Procesos\PerasPesosEnvasesController@Save')->name('peras.procesos.pesosEnvases.save');
Route::get('Peras/Procesos/PesosEnvases/Editar/{id}',              'Peras\Procesos\PerasPesosEnvasesController@Edit')->name('peras.procesos.pesosEnvases.edit');
Route::put('Peras/Procesos/PesosEnvases/Update/{id}',              'Peras\Procesos\PerasPesosEnvasesController@Update')->name('peras.procesos.pesosEnvases.update');
Route::delete('Peras/Procesos/PesosEnvases/Delete/{id}',           'Peras\Procesos\PerasPesosEnvasesController@Delete')->name('peras.procesos.pesosEnvases.delete');
//Evaluacion Calibres
Route::get('Peras/Procesos/EvaluacionCalibres/Index/{id}',         'Peras\Procesos\PerasEvaluacionCalibresController@Index')->name('peras.procesos.evaluacionCalibres.index');
Route::post('Peras/Procesos/EvaluacionCalibres/Guardar/{id}',      'Peras\Procesos\PerasEvaluacionCalibresController@Save')->name('peras.procesos.evaluacionCalibres.save');
Route::get('Peras/Procesos/EvaluacionCalibres/Editar/{id}',        'Peras\Procesos\PerasEvaluacionCalibresController@Edit')->name('peras.procesos.evaluacionCalibres.edit');
Route::put('Peras/Procesos/EvaluacionCalibres/Update/{id}',        'Peras\Procesos\PerasEvaluacionCalibresController@Update')->name('peras.procesos.evaluacionCalibres.update');
Route::delete('Peras/Procesos/EvaluacionCalibres/Delete/{id}',     'Peras\Procesos\PerasEvaluacionCalibresController@Delete')->name('peras.procesos.evaluacionCalibres.delete');
//Informes
Route::get('Peras/Procesos/InformeWeb/{id}/{muestra}',             'Peras\Procesos\ProcesosPerasInformeController@InformeWeb')->name('peras.procesos.informeWeb');
Route::get('Peras/Procesos/InformeDescarte/{id}',                  'Peras\Procesos\ProcesosPerasInformeController@InformeDescarte')->name('peras.procesos.informeDescarte');
Route::get('Peras/Procesos/PDFInforme/{id}/{muestra}',             'Peras\Procesos\ProcesosPerasInformeController@PDFInforme')->name('peras.procesos.PDFInforme');
Route::get('Peras/Procesos/InformeCalibres/{id}',                  'Peras\Procesos\ProcesosPerasInformeController@InformeCalibres')->name('peras.procesos.InformeCalibres');
//Consolidados
Route::get('Peras/Procesos/Consolidados/Procesos',                 'Peras\ConsolidadosPerasController@Procesos')->name('peras.procesos.consolidados.procesos');
Route::get('Peras/Procesos/Consolidados/ExcelProcesos',            'Peras\ConsolidadosPerasController@ExcelProcesos')->name('peras.procesos.consolidados.ExcelProcesos');
Route::get('Peras/Procesos/Consolidados/Descartes',                'Peras\ConsolidadosPerasController@Descartes')->name('peras.procesos.consolidados.descartes');
Route::get('Peras/Procesos/Consolidados/ExcelDescartes',           'Peras\ConsolidadosPerasController@ExcelDescartes')->name('peras.procesos.consolidados.ExcelDescartes');
Route::get('Peras/Procesos/Consolidados/PesosEnvases',             'Peras\ConsolidadosPerasController@PesosEnvases')->name('peras.procesos.consolidados.PesosEnvases');
Route::get('Peras/Procesos/Consolidados/ExcelPesosEnvases',        'Peras\ConsolidadosPerasController@ExcelPesosEnvases')->name('peras.procesos.consolidados.ExcelPesosEnvases');
//Emails
Route::post('Peras/Procesos/Emails/{id}',                          'Peras\PerasController@Emailprocesos')->name('peras.procesos.emails');














//--------------------------------------------------NUECES---------------------------------------------------------//
//**************Recepciones******************//
Route::get('Nueces/Recepciones/Monfrut',                        'Nueces\Recepciones\NuecesRecepcionController@IndexMonfrut')->name('nueces.recepciones.monfrut');
Route::get('Nueces/Recepciones/Clientes',                       'Nueces\Recepciones\NuecesRecepcionController@IndexClientes')->name('nueces.recepciones.clientes');
Route::post('Nueces/Recepciones/Guardar',                       'Nueces\Recepciones\NuecesRecepcionController@Save')->name('nueces.recepciones.save');
Route::get('Nueces/Recepciones/Info/{id}',                      'Nueces\Recepciones\NuecesRecepcionController@Info')->name('nueces.recepciones.info');
Route::put('Nueces/Recepciones/Info/Update/{id}',               'Nueces\Recepciones\NuecesRecepcionController@InfoUpdate')->name('nueces.recepciones.update');
Route::delete('Nueces/Recepciones/Delete/{id}',                 'Nueces\Recepciones\NuecesRecepcionController@Delete')->name('nueces.recepciones.delete');
//Muestras
Route::get('Nueces/Recepciones/Muestra/{id}/{muestra}',         'Nueces\Recepciones\NuecesRecepcionController@Samples')->name('nueces.recepciones.samples');
Route::put('Nueces/Recepciones/Muestra/Update/{id}',            'Nueces\Recepciones\NuecesRecepcionController@SamplesUpdate')->name('nueces.recepciones.samples.update');
Route::post('Nueces/Recepciones/Muestra/New/{id}',              'Nueces\Recepciones\NuecesRecepcionController@SamplesNew')->name('nueces.recepciones.samples.new');
Route::delete('Nueces/Recepciones/Muestra/Delete/{id}',         'Nueces\Recepciones\NuecesRecepcionController@SamplesDelete')->name('nueces.recepciones.samples.delete');
//Imágenes
Route::post('Nueces/Recepciones/Imagenes/Guardar/{id}',         'Nueces\Recepciones\NuecesImagenesController@Save')->name('nueces.recepciones.imagenes.save');
Route::put('Nueces/Recepciones/Imagenes/Update',                'Nueces\Recepciones\NuecesImagenesController@Update')->name('nueces.recepciones.imagenes.update');
Route::delete('Nueces/Recepciones/Imagenes/Delete',             'Nueces\Recepciones\NuecesImagenesController@Delete')->name('nueces.recepciones.imagenes.delete');
//Calibres
Route::put('Nueces/Recepciones/Calibres/Update/{id}',           'Nueces\Recepciones\NuecesCalibresController@Update')->name('nueces.recepciones.calibres.update');
//Colores
Route::put('Nueces/Recepciones/Colores/Update/{id}',           'Nueces\Recepciones\NuecesColoresController@Update')->name('nueces.recepciones.colores.update');
//Informes
Route::get('Nueces/Recepciones/Informe/{url}/{muestra}',        'Nueces\Recepciones\NuecesInformeRecepcionController@Informe')->name('nueces.recepciones.informe');
Route::get('Nueces/Recepciones/Informe/PDF/{url}/{muestra}',    'Nueces\Recepciones\NuecesInformeRecepcionController@PdfInforme')->name('nueces.recepciones.PDFinforme');
//Emails
Route::post('Nueces/Recepciones/Emails/{id}',                   'Nueces\NuecesController@EmailRecepcion')->name('nueces.recepciones.emails');
//Consolidado
Route::get('Nueces/Recepciones/Consolidado',                    'Nueces\NuecesConsolidadosController@RecepcionConsolidado')->name('nueces.recepciones.consolidados');


//**************Ensacado******************//
Route::get('Nueces/Ensacado/Index',                                 'Nueces\Ensacado\NuecesProcesosController@Index')->name('nueces.ensacado.index');
Route::post('Nueces/Ensacado/Guardar',                              'Nueces\Ensacado\NuecesProcesosController@Save')->name('nueces.ensacado.save');
Route::get('Nueces/Ensacado/Info/{id}',                             'Nueces\Ensacado\NuecesProcesosController@Info')->name('nueces.ensacado.info');
Route::put('Nueces/Ensacado/Info/Update/{id}',                      'Nueces\Ensacado\NuecesProcesosController@InfoUpdate')->name('nueces.ensacado.infoUpdate');
Route::delete('Nueces/Ensacado/Delete/{id}',                        'Nueces\Ensacado\NuecesProcesosController@Delete')->name('nueces.ensacado.delete');

//Embalajes
Route::get('Nueces/Ensacado/Embalaje/{id}/{muestra}',               'Nueces\Ensacado\NuecesProcesosController@Embalaje');
Route::post('Nueces/Ensacado/Embalaje/Guardar/{id}',                'Nueces\Ensacado\NuecesProcesosController@EmbalajeSave')->name('nueces.ensacado.embalajes.save');
Route::put('Nueces/Ensacado/Embalaje/Update/{id}',                  'Nueces\Ensacado\NuecesProcesosController@EmbalajeUpdate')->name('nueces.ensacado.embalajes.update');
Route::get('Nueces/Ensacado/Delete/Embalaje/{id}',                  'Nueces\Ensacado\NuecesProcesosController@EmbalajeDelete')->name('nueces.ensacado.embalajes.delete');
//Muestras
Route::post('Nueces/Ensacado/Muestras/Guardar/{id}',                'Nueces\Ensacado\NuecesMuestrasController@Save')->name('nueces.ensacado.muestras.save');
Route::get('Nueces/Ensacado/Muestras/Editar/{id}',                  'Nueces\Ensacado\NuecesMuestrasController@Edit')->name('nueces.ensacado.muestras.edit');
Route::put('Nueces/Ensacado/Muestras/Update/{id}',                  'Nueces\Ensacado\NuecesMuestrasController@Update')->name('nueces.ensacado.muestras.update');
Route::delete('Nueces/Ensacado/Muestras/Delete/{id}',               'Nueces\Ensacado\NuecesMuestrasController@Delete')->name('nueces.ensacado.muestras.delete');
//Pesos Envases
Route::post('Nueces/Ensacado/PesosEnvases/Guardar/{id}',            'Nueces\Ensacado\NuecesPesosEnvasesController@Save')->name('nueces.ensacado.pesosEnvases.save');
Route::get('Nueces/Ensacado/PesosEnvases/Editar/{id}',              'Nueces\Ensacado\NuecesPesosEnvasesController@Edit')->name('nueces.ensacado.pesosEnvases.edit');
Route::put('Nueces/Ensacado/PesosEnvases/Update/{id}',              'Nueces\Ensacado\NuecesPesosEnvasesController@Update')->name('nueces.ensacado.pesosEnvases.update');
Route::delete('Nueces/Ensacado/PesosEnvases/Delete/{id}',           'Nueces\Ensacado\NuecesPesosEnvasesController@Delete')->name('nueces.ensacado.pesosEnvases.delete');
//Imagenes
Route::post('Nueces/Ensacado/Imagenes/Guardar/{id}',                'Nueces\Ensacado\NuecesImagenesController@Save')->name('nueces.ensacado.imagenes.save');
Route::put('Nueces/Ensacado/Imagenes/Update',                       'Nueces\Ensacado\NuecesImagenesController@Update')->name('nueces.ensacado.imagenes.update');
Route::delete('Nueces/Ensacado/Imagenes/Delete',                    'Nueces\Ensacado\NuecesImagenesController@Delete')->name('nueces.ensacado.imagenes.delete');
//Descarte
Route::get('Nueces/Ensacado/Descarte/{id}',                         'Nueces\Ensacado\NuecesDescarteController@Index')->name('nueces.ensacado.descarte');
Route::post('Nueces/Ensacado/Descarte/Guardar/{id}',                'Nueces\Ensacado\NuecesDescarteController@Save')->name('nueces.ensacado.descarte.save');
Route::get('Nueces/Ensacado/Descarte/Editar/{id}',                  'Nueces\Ensacado\NuecesDescarteController@Edit')->name('nueces.ensacado.descarte.edit');
Route::put('Nueces/Ensacado/Descarte/Update/{id}',                  'Nueces\Ensacado\NuecesDescarteController@Update')->name('nueces.ensacado.descarte.update');
Route::delete('Nueces/Ensacado/Descarte/Delete/{id}',               'Nueces\Ensacado\NuecesDescarteController@Delete')->name('nueces.ensacado.descarte.delete');
//Imagenes Descarte
Route::post('Nueces/Ensacado/Descarte/Imagenes/Guardar/{id}',       'Nueces\Ensacado\NuecesDescarteController@ImgSave')->name('nueces.ensacado.imagenes.descarte.save');
Route::put('Nueces/Ensacado/Descarte/Imagenes/Update',              'Nueces\Ensacado\NuecesDescarteController@ImgUpdate')->name('nueces.ensacado.imagenes.descarte.update');
Route::delete('Nueces/Ensacado/Descarte/Imagenes/Delete',           'Nueces\Ensacado\NuecesDescarteController@ImgDelete')->name('nueces.ensacado.imagenes.descarte.delete');
//Muestras Analisis Semillas
Route::post('Nueces/Ensacado/AnalisisSemilla/Guardar/{id}',         'Nueces\Ensacado\NuecesAnalisisSemillaController@Save')->name('nueces.ensacado.analisisSemilla.save');
Route::get('Nueces/Ensacado/AnalisisSemilla/Editar/{id}',           'Nueces\Ensacado\NuecesAnalisisSemillaController@Edit')->name('nueces.ensacado.analisisSemilla.edit');
Route::put('Nueces/Ensacado/AnalisisSemilla/Update/{id}',           'Nueces\Ensacado\NuecesAnalisisSemillaController@Update')->name('nueces.ensacado.analisisSemilla.update');
Route::delete('Nueces/Ensacado/AnalisisSemilla/Delete/{id}',        'Nueces\Ensacado\NuecesAnalisisSemillaController@Delete')->name('nueces.ensacado.analisisSemilla.delete');



//Informes
Route::get('Nueces/Ensacado/InformeWeb/{url}/{muestra}',            'Nueces\Ensacado\NuecesInformeController@InformeWeb')->name('nueces.ensacado.informeWeb');
Route::get('Nueces/Ensacado/InformeDescarte/{url}',                 'Nueces\Ensacado\NuecesInformeController@InformeDescarte')->name('nueces.ensacado.informeDescarte');
Route::get('Nueces/Ensacado/PDFInforme/{url}/{muestra}',            'Nueces\Ensacado\NuecesInformeController@PDFInforme')->name('nueces.ensacado.PDFInforme');

//Consolidados
Route::get('Nueces/Ensacado/Consolidados/Procesos',                 'Nueces\NuecesConsolidadosController@Procesos')->name('nueces.ensacado.consolidados.procesos');
Route::get('Nueces/Ensacado/Consolidados/ExcelProcesos',            'Nueces\NuecesConsolidadosController@ExcelProcesos')->name('nueces.ensacado.consolidados.ExcelProcesos');
Route::get('Nueces/Ensacado/Consolidados/Descartes',                'Nueces\NuecesConsolidadosController@Descartes')->name('nueces.ensacado.consolidados.descartes');
Route::get('Nueces/Ensacado/Consolidados/ExcelDescartes',           'Nueces\NuecesConsolidadosController@ExcelDescartes')->name('nueces.ensacado.consolidados.ExcelDescartes');
Route::get('Nueces/Ensacado/Consolidados/PesosEnvases',             'Nueces\NuecesConsolidadosController@PesosEnvases')->name('nueces.ensacado.consolidados.PesosEnvases');
Route::get('Nueces/Ensacado/Consolidados/ExcelPesosEnvases',        'Nueces\NuecesConsolidadosController@ExcelPesosEnvases')->name('nueces.ensacado.consolidados.ExcelPesosEnvases');
Route::get('Nueces/Ensacado/Consolidados/AnalisisSemilla',          'Nueces\NuecesConsolidadosController@AnalisisSemilla')->name('nueces.ensacado.consolidados.AnalisisSemilla');
Route::get('Nueces/Ensacado/Consolidados/ExcelAnalisisSemilla',     'Nueces\NuecesConsolidadosController@ExcelAnalisisSemilla')->name('nueces.ensacado.consolidados.ExcelAnalisisSemilla');
//Emails
Route::post('Nueces/Ensacado/Emails/{id}',                          'Nueces\NuecesController@Emailprocesos')->name('nueces.ensacado.emails');





//**************Pre Embarques******************//
Route::get('Nueces/PreEmbarques',                                   'Nueces\PreEmbarques\PreEmbarquesController@Index')->name('nueces.preEmbarques.index');
Route::post('Nueces/PreEmbarques/Guardar',                          'Nueces\PreEmbarques\PreEmbarquesController@Save')->name('nueces.preEmbarques.save');
Route::get('Nueces/PreEmbarques/Info/{id}',                         'Nueces\PreEmbarques\PreEmbarquesController@Info')->name('nueces.preEmbarques.info');
Route::put('Nueces/PreEmbarques/InfoUpdate/{id}',                   'Nueces\PreEmbarques\PreEmbarquesController@InfoUpdate')->name('nueces.preEmbarques.infoUpdate');
Route::delete('Nueces/PreEmbarques/Delete/{id}',                    'Nueces\PreEmbarques\PreEmbarquesController@Delete')->name('nueces.preEmbarques.delete');
//MUESTRAS
Route::get('Nueces/PreEmbarques/Muestra/{id}/{muestra}',            'Nueces\PreEmbarques\PreEmbarquesController@Samples')->name('nueces.preEmbarques.samples');
Route::put('Nueces/PreEmbarques/Muestra/Update/{id}',               'Nueces\PreEmbarques\PreEmbarquesController@SamplesUpdate')->name('nueces.preEmbarques.samples.update');
Route::post('Nueces/PreEmbarques/Muestra/New/{id}',                 'Nueces\PreEmbarques\PreEmbarquesController@SamplesNew')->name('nueces.preEmbarques.samples.new');
Route::delete('Nueces/PreEmbarques/Muestra/Delete/{id}',            'Nueces\PreEmbarques\PreEmbarquesController@SamplesDelete')->name('nueces.preEmbarques.samples.delete');
//Imágenes
Route::post('Nueces/PreEmbarques/Imagenes/Guardar/{id}',            'Nueces\PreEmbarques\PreEmbarquesImagenesController@Save')->name('nueces.preEmbarques.imagenes.save');
Route::put('Nueces/PreEmbarques/Imagenes/Update',                   'Nueces\PreEmbarques\PreEmbarquesImagenesController@Update')->name('nueces.preEmbarques.imagenes.update');
Route::delete('Nueces/PreEmbarques/Imagenes/Delete',                'Nueces\PreEmbarques\PreEmbarquesImagenesController@Delete')->name('nueces.preEmbarques.imagenes.delete');
//Calibres
Route::put('Nueces/PreEmbarques/Calibres/Update/{id}',              'Nueces\PreEmbarques\PreEmbarquesCalibresController@Update')->name('nueces.preEmbarques.calibres.update');
//Colores
Route::put('Nueces/PreEmbarques/Colores/Update/{id}',               'Nueces\PreEmbarques\PreEmbarquesColoresController@Update')->name('nueces.preEmbarques.colores.update');

//Emails
Route::post('Nueces/PreEmbarques/Emails/{id}',                      'Nueces\NuecesController@EmailPreEmbarque')->name('nueces.preEmbarques.emails');

//Informes
Route::get('Nueces/PreEmbarques/Informe/{url}/{muestra}/{id}',      'Nueces\PreEmbarques\NuecesInformePreEmbarquesController@Informe')->name('nueces.preEmbarques.informe');
Route::get('Nueces/PreEmbarques/Informe/PDF/{url}/{muestra}/{id}',  'Nueces\PreEmbarques\NuecesInformePreEmbarquesController@PdfInforme')->name('nueces.preEmbarques.PDFinforme');

//Consolidados
Route::get('Nueces/PreEmbarques/Consolidados/PreEmbarques',         'Nueces\NuecesConsolidadosController@PreEmbarques')->name('nueces.preEmbarques.consolidados.preEmbarques');
Route::get('Nueces/PreEmbarques/Consolidados/ExcelPreEmbarques',    'Nueces\NuecesConsolidadosController@ExcelPreEmbarques')->name('nueces.preEmbarques.consolidados.ExcelPreEmbarques');



































//--------------------------------------------------PRESIF---------------------------------------------------------//
Route::get('Operarios/Home',                               'Operarios\HomeController@Index')->name('operarios.home');

Route::get('PreSif/Cerezas/Index',                          'PreSif\PreSifCerezasController@Index')->name('preSif.cerezas.index');
Route::post('PreSif/Cerezas/Guardar',                       'PreSif\PreSifCerezasController@Save')->name('preSif.cerezas.save');
Route::get('PreSif/Cerezas/Detalle/{id}',                   'PreSif\PreSifCerezasController@Detalle')->name('preSif.cerezas.detalle');
Route::put('PreSif/Cerezas/Detalle/Update/{id}',            'PreSif\PreSifCerezasController@DetalleUpdate')->name('preSif.cerezas.detalle.update');
Route::get('PreSif/Cerezas/Detalle/Delete/{id}',            'PreSif\PreSifCerezasController@DetalleDelete')->name('preSif.cerezas.detalle.delete');
//Nuevos Lotes
Route::post('PreSif/Cerezas/LotesNew/Guardar/{id}',         'PreSif\PreSifCerezasController@LotesNewSave')->name('preSif.cerezas.lotesNew.save');
//Exportaciones
Route::get('PreSif/Cerezas/ExportExcel/{id}',               'PreSif\PreSifCerezasController@ExportExcel')->name('preSif.cerezas.exportExcel');
Route::get('PreSif/Cerezas/ExportPDF/{id}',                 'PreSif\PreSifCerezasController@ExportPDF')->name('preSif.cerezas.exportPDF');
//Registros Pre Sif
//lista Pre Sif
Route::get('PreSif/Cerezas/Registros',                      'PreSif\PreSifCerezasController@RegistrosPreSif')->name('preSif.cerezas.registros');
Route::delete('PreSif/Cerezas/Registros/Delete/{id}',       'PreSif\PreSifCerezasController@RegistrosPreSifDelete')->name('preSif.cerezas.registros.delete');


//********CAROZOS******** */
Route::get('PreSif/Carozos/Index',                          'PreSif\PreSifCarozosController@Index')->name('preSif.carozos.index');
Route::get('PreSif/Carozos/InformePDF/{id}',                'PreSif\PreSifCarozosController@InformePDF')->name('preSif.carozos.InformePDF');


//********DAGEN******** */
Route::get('PreSif/Dagen/Index',                          'PreSif\PreSifDagenController@Index')->name('preSif.dagen.index');
Route::get('PreSif/Dagen/InformePDF/{id}',                'PreSif\PreSifDagenController@InformePDF')->name('preSif.dagen.InformePDF');



















//--------------------------------------------------CONTRAMUESTRAS---------------------------------------------------------//
//*********CEREZAS************//
Route::get('Contramuestras/Cerezas/',                'Contramuestras\ContramuestrasCerezasController@Index')->name('contramuestras.cerezas.index');
Route::post('Contramuestras/Cerezas/Guardar',        'Contramuestras\ContramuestrasCerezasController@Save')->name('contramuestras.cerezas.save');
Route::get('Contramuestras/Cerezas/Edit/{id}',       'Contramuestras\ContramuestrasCerezasController@Edit')->name('contramuestras.cerezas.edit');
Route::put('Contramuestras/Cerezas/Update/{id}',     'Contramuestras\ContramuestrasCerezasController@Update')->name('contramuestras.cerezas.update');
Route::delete('Contramuestras/Cerezas/Delete/{id}',  'Contramuestras\ContramuestrasCerezasController@Delete')->name('contramuestras.cerezas.delete');
//Info
Route::get('Contramuestras/Cerezas/Info/{id}',                  'Contramuestras\ContramuestrasCerezasController@Info')->name('contramuestras.cerezas.info');
Route::put('Contramuestras/Cerezas/InfoUpdate/{id}',            'Contramuestras\ContramuestrasCerezasController@InfoUpdate')->name('contramuestras.cerezas.infoUpdate');
//Imagenes
Route::post('Contramuestras/Cerezas/Imagenes/Guardar/{id}',     'Contramuestras\ContramuestrasCerezasController@ImgSave')->name('contramuestras.cerezas.ImgSave');
Route::put('Contramuestras/Cerezas/Imagenes/Update',            'Contramuestras\ContramuestrasCerezasController@ImgUpdate')->name('contramuestras.cerezas.ImgUpdate');
Route::delete('Contramuestras/Cerezas/Imagenes/Delete',         'Contramuestras\ContramuestrasCerezasController@ImgDelete')->name('contramuestras.cerezas.ImgDelete');
//Consolidado
Route::get('Contramuestras/Cerezas/Consolidado',                'Contramuestras\ContramuestrasCerezasController@Consolidado')->name('contramuestras.cerezas.consolidado');
Route::get('Contramuestras/Cerezas/ExportExcel',                'Contramuestras\ContramuestrasCerezasController@ExportExcel')->name('contramuestras.cerezas.ExportExcel');
//Informe
Route::get('Contramuestras/Cerezas/PDF/{id}',                   'Contramuestras\ContramuestrasCerezasController@PDF')->name('contramuestras.cerezas.PDF');


//*********CAROZOS************//
Route::get('Contramuestras/Carozos/',                           'Contramuestras\ContramuestrasCarozosController@Index')->name('contramuestras.carozos.index');
Route::post('Contramuestras/Carozos/Guardar',                   'Contramuestras\ContramuestrasCarozosController@Save')->name('contramuestras.carozos.save');
Route::get('Contramuestras/Carozos/Edit/{id}',                  'Contramuestras\ContramuestrasCarozosController@Edit')->name('contramuestras.carozos.edit');
Route::put('Contramuestras/Carozos/Update/{id}',                'Contramuestras\ContramuestrasCarozosController@Update')->name('contramuestras.carozos.update');
Route::delete('Contramuestras/Carozos/Delete/{id}',             'Contramuestras\ContramuestrasCarozosController@Delete')->name('contramuestras.carozos.delete');
//Info
Route::get('Contramuestras/Carozos/Info/{id}',                  'Contramuestras\ContramuestrasCarozosController@Info')->name('contramuestras.carozos.info');
Route::put('Contramuestras/Carozos/InfoUpdate/{id}',            'Contramuestras\ContramuestrasCarozosController@InfoUpdate')->name('contramuestras.carozos.infoUpdate');
//Imagenes
Route::post('Contramuestras/Carozos/Imagenes/Guardar/{id}',     'Contramuestras\ContramuestrasCarozosController@ImgSave')->name('contramuestras.carozos.ImgSave');
Route::put('Contramuestras/Carozos/Imagenes/Update',            'Contramuestras\ContramuestrasCarozosController@ImgUpdate')->name('contramuestras.carozos.ImgUpdate');
Route::delete('Contramuestras/Carozos/Imagenes/Delete',         'Contramuestras\ContramuestrasCarozosController@ImgDelete')->name('contramuestras.carozos.ImgDelete');
//Consolidado
Route::get('Contramuestras/Carozos/Consolidado',                'Contramuestras\ContramuestrasCarozosController@Consolidado')->name('contramuestras.carozos.consolidado');
Route::get('Contramuestras/Carozos/ExportExcel',                'Contramuestras\ContramuestrasCarozosController@ExportExcel')->name('contramuestras.carozos.ExportExcel');
//Informe
Route::get('Contramuestras/Carozos/PDF/{id}',                   'Contramuestras\ContramuestrasCarozosController@PDF')->name('contramuestras.carozos.PDF');


//*********D'AGEN************//
Route::get('Contramuestras/Dagen/',                           'Contramuestras\ContramuestrasDagenController@Index')->name('contramuestras.dagen.index');
Route::post('Contramuestras/Dagen/Guardar',                   'Contramuestras\ContramuestrasDagenController@Save')->name('contramuestras.dagen.save');
Route::get('Contramuestras/Dagen/Edit/{id}',                  'Contramuestras\ContramuestrasDagenController@Edit')->name('contramuestras.dagen.edit');
Route::put('Contramuestras/Dagen/Update/{id}',                'Contramuestras\ContramuestrasDagenController@Update')->name('contramuestras.dagen.update');
Route::delete('Contramuestras/Dagen/Delete/{id}',             'Contramuestras\ContramuestrasDagenController@Delete')->name('contramuestras.dagen.delete');
//Info
Route::get('Contramuestras/Dagen/Info/{id}',                  'Contramuestras\ContramuestrasDagenController@Info')->name('contramuestras.dagen.info');
Route::put('Contramuestras/Dagen/InfoUpdate/{id}',            'Contramuestras\ContramuestrasDagenController@InfoUpdate')->name('contramuestras.dagen.infoUpdate');
//Imagenes
Route::post('Contramuestras/Dagen/Imagenes/Guardar/{id}',     'Contramuestras\ContramuestrasDagenController@ImgSave')->name('contramuestras.dagen.ImgSave');
Route::put('Contramuestras/Dagen/Imagenes/Update',            'Contramuestras\ContramuestrasDagenController@ImgUpdate')->name('contramuestras.dagen.ImgUpdate');
Route::delete('Contramuestras/Dagen/Imagenes/Delete',         'Contramuestras\ContramuestrasDagenController@ImgDelete')->name('contramuestras.dagen.ImgDelete');
//Consolidado
Route::get('Contramuestras/Dagen/Consolidado',                'Contramuestras\ContramuestrasDagenController@Consolidado')->name('contramuestras.dagen.consolidado');
Route::get('Contramuestras/Dagen/ExportExcel',                'Contramuestras\ContramuestrasDagenController@ExportExcel')->name('contramuestras.dagen.ExportExcel');
//Informe
Route::get('Contramuestras/Dagen/PDF/{id}',                   'Contramuestras\ContramuestrasDagenController@PDF')->name('contramuestras.dagen.PDF');




//*********MANZANAS************//
Route::get('Contramuestras/Manzanas/',                           'Contramuestras\ContramuestrasManzanasController@Index')->name('contramuestras.manzanas.index');
Route::post('Contramuestras/Manzanas/Guardar',                   'Contramuestras\ContramuestrasManzanasController@Save')->name('contramuestras.manzanas.save');
Route::get('Contramuestras/Manzanas/Edit/{id}',                  'Contramuestras\ContramuestrasManzanasController@Edit')->name('contramuestras.manzanas.edit');
Route::put('Contramuestras/Manzanas/Update/{id}',                'Contramuestras\ContramuestrasManzanasController@Update')->name('contramuestras.manzanas.update');
Route::delete('Contramuestras/Manzanas/Delete/{id}',             'Contramuestras\ContramuestrasManzanasController@Delete')->name('contramuestras.manzanas.delete');
//Info
Route::get('Contramuestras/Manzanas/Info/{id}',                  'Contramuestras\ContramuestrasManzanasController@Info')->name('contramuestras.manzanas.info');
Route::put('Contramuestras/Manzanas/InfoUpdate/{id}',            'Contramuestras\ContramuestrasManzanasController@InfoUpdate')->name('contramuestras.manzanas.infoUpdate');
//Imagenes
Route::post('Contramuestras/Manzanas/Imagenes/Guardar/{id}',     'Contramuestras\ContramuestrasManzanasController@ImgSave')->name('contramuestras.manzanas.ImgSave');
Route::put('Contramuestras/Manzanas/Imagenes/Update',            'Contramuestras\ContramuestrasManzanasController@ImgUpdate')->name('contramuestras.manzanas.ImgUpdate');
Route::delete('Contramuestras/Manzanas/Imagenes/Delete',         'Contramuestras\ContramuestrasManzanasController@ImgDelete')->name('contramuestras.manzanas.ImgDelete');
//Consolidado
Route::get('Contramuestras/Manzanas/Consolidado',                'Contramuestras\ContramuestrasManzanasController@Consolidado')->name('contramuestras.manzanas.consolidado');
Route::get('Contramuestras/Manzanas/ExportExcel',                'Contramuestras\ContramuestrasManzanasController@ExportExcel')->name('contramuestras.manzanas.ExportExcel');
//Informe
Route::get('Contramuestras/Manzanas/PDF/{id}',                   'Contramuestras\ContramuestrasManzanasController@PDF')->name('contramuestras.manzanas.PDF');




//*********PERAS************//
Route::get('Contramuestras/Peras/',                           'Contramuestras\ContramuestrasPerasController@Index')->name('contramuestras.peras.index');
Route::post('Contramuestras/Peras/Guardar',                   'Contramuestras\ContramuestrasPerasController@Save')->name('contramuestras.peras.save');
Route::get('Contramuestras/Peras/Edit/{id}',                  'Contramuestras\ContramuestrasPerasController@Edit')->name('contramuestras.peras.edit');
Route::put('Contramuestras/Peras/Update/{id}',                'Contramuestras\ContramuestrasPerasController@Update')->name('contramuestras.peras.update');
Route::delete('Contramuestras/Peras/Delete/{id}',             'Contramuestras\ContramuestrasPerasController@Delete')->name('contramuestras.peras.delete');
//Info
Route::get('Contramuestras/Peras/Info/{id}',                  'Contramuestras\ContramuestrasPerasController@Info')->name('contramuestras.peras.info');
Route::put('Contramuestras/Peras/InfoUpdate/{id}',            'Contramuestras\ContramuestrasPerasController@InfoUpdate')->name('contramuestras.peras.infoUpdate');
//Imagenes
Route::post('Contramuestras/Peras/Imagenes/Guardar/{id}',     'Contramuestras\ContramuestrasPerasController@ImgSave')->name('contramuestras.peras.ImgSave');
Route::put('Contramuestras/Peras/Imagenes/Update',            'Contramuestras\ContramuestrasPerasController@ImgUpdate')->name('contramuestras.peras.ImgUpdate');
Route::delete('Contramuestras/Peras/Imagenes/Delete',         'Contramuestras\ContramuestrasPerasController@ImgDelete')->name('contramuestras.peras.ImgDelete');
//Consolidado
Route::get('Contramuestras/Peras/Consolidado',                'Contramuestras\ContramuestrasPerasController@Consolidado')->name('contramuestras.peras.consolidado');
Route::get('Contramuestras/Peras/ExportExcel',                'Contramuestras\ContramuestrasPerasController@ExportExcel')->name('contramuestras.peras.ExportExcel');
//Informe
Route::get('Contramuestras/Peras/PDF/{id}',                   'Contramuestras\ContramuestrasPerasController@PDF')->name('contramuestras.peras.PDF');














//--------------------------------------------------PRE COSECHAS---------------------------------------------------------//
//****************CAROZOS****************//
Route::get('PreCosechas/Carozos/Index',                      'PreCosechas\Carozos\CarozosPreCosechaController@Index')->name('PreCosechas.Carozos.index');
Route::post('PreCosechas/Carozos/Guardar',                   'PreCosechas\Carozos\CarozosPreCosechaController@Save')->name('PreCosechas.Carozos.save');
Route::get('PreCosechas/Carozos/Info/{id}',                  'PreCosechas\Carozos\CarozosPreCosechaController@Info')->name('PreCosechas.Carozos.info');
Route::put('PreCosechas/Carozos/Info/Update/{id}',           'PreCosechas\Carozos\CarozosPreCosechaController@InfoUpdate')->name('PreCosechas.Carozos.InfoUpdate');
Route::delete('PreCosechas/Carozos/Delete/{id}',             'PreCosechas\Carozos\CarozosPreCosechaController@Delete')->name('PreCosechas.Carozos.delete');
//Muestras
Route::get('PreCosechas/Carozos/Muestra/{id}/{muestra}',     'PreCosechas\Carozos\CarozosPreCosechaController@Samples')->name('PreCosechas.Carozos.samples');
Route::put('PreCosechas/Carozos/Muestra/Update/{id}',        'PreCosechas\Carozos\CarozosPreCosechaController@SamplesUpdate')->name('PreCosechas.Carozos.samples.update');
Route::post('PreCosechas/Carozos/Muestra/New/{id}',          'PreCosechas\Carozos\CarozosPreCosechaController@SamplesNew')->name('PreCosechas.Carozos.samples.new');
Route::delete('PreCosechas/Carozos/Muestra/Delete/{id}',     'PreCosechas\Carozos\CarozosPreCosechaController@SamplesDelete')->name('PreCosechas.Carozos.samples.delete');
//Mediciones
Route::post('PreCosechas/Carozos/Mediciones/Guardar/{id}',    'PreCosechas\Carozos\CarozosPreCosechaController@SaveMediciones')->name('PreCosechas.Carozos.Mediciones.save');
Route::put('PreCosechas/Carozos/Mediciones/Update',           'PreCosechas\Carozos\CarozosPreCosechaController@UpdateMediciones')->name('PreCosechas.Carozos.Mediciones.update');
Route::get('PreCosechas/Carozos/Mediciones/Delete/{id}',      'PreCosechas\Carozos\CarozosPreCosechaController@DeleteMediciones')->name('PreCosechas.Carozos.Mediciones.delete');
//Imágenes
Route::post('PreCosechas/Carozos/Imagenes/Guardar/{id}',     'PreCosechas\Carozos\CarozosPreCosechaController@SaveImagen')->name('PreCosechas.Carozos.imagenes.save');
Route::put('PreCosechas/Carozos/Imagenes/Update',            'PreCosechas\Carozos\CarozosPreCosechaController@UpdateImagen')->name('PreCosechas.Carozos.imagenes.update');
Route::delete('PreCosechas/Carozos/Imagenes/Delete',         'PreCosechas\Carozos\CarozosPreCosechaController@DeleteImagen')->name('PreCosechas.Carozos.imagenes.delete');
//INFORME
Route::get('PreCosechas/Carozos/InformePDF/{id}',            'PreCosechas\Carozos\CarozosPreCosechaController@InformePDF')->name('PreCosechas.Carozos.InformePDF');
//CONSOLIDADO
Route::get('PreCosechas/Carozos/Consolidado',                'PreCosechas\Carozos\CarozosPreCosechaController@Consolidado')->name('PreCosechas.Carozos.Consolidado');
Route::get('PreCosechas/Carozos/Consolidado/ExportExcel',    'PreCosechas\Carozos\CarozosPreCosechaController@ExportExcel')->name('PreCosechas.Carozos.ExportExcel');



//****************DAGEN****************//
Route::get('PreCosechas/Dagen/Index',                      'PreCosechas\Dagen\DagenPreCosechaController@Index')->name('PreCosechas.Dagen.index');
Route::post('PreCosechas/Dagen/Guardar',                   'PreCosechas\Dagen\DagenPreCosechaController@Save')->name('PreCosechas.Dagen.save');
Route::get('PreCosechas/Dagen/Info/{id}',                  'PreCosechas\Dagen\DagenPreCosechaController@Info')->name('PreCosechas.Dagen.info');
Route::put('PreCosechas/Dagen/Info/Update/{id}',           'PreCosechas\Dagen\DagenPreCosechaController@InfoUpdate')->name('PreCosechas.Dagen.InfoUpdate');
Route::delete('PreCosechas/Dagen/Delete/{id}',             'PreCosechas\Dagen\DagenPreCosechaController@Delete')->name('PreCosechas.Dagen.delete');
//Muestras
Route::get('PreCosechas/Dagen/Muestra/{id}/{muestra}',     'PreCosechas\Dagen\DagenPreCosechaController@Samples')->name('PreCosechas.Dagen.samples');
Route::put('PreCosechas/Dagen/Muestra/Update/{id}',        'PreCosechas\Dagen\DagenPreCosechaController@SamplesUpdate')->name('PreCosechas.Dagen.samples.update');
Route::post('PreCosechas/Dagen/Muestra/New/{id}',          'PreCosechas\Dagen\DagenPreCosechaController@SamplesNew')->name('PreCosechas.Dagen.samples.new');
Route::delete('PreCosechas/Dagen/Muestra/Delete/{id}',     'PreCosechas\Dagen\DagenPreCosechaController@SamplesDelete')->name('PreCosechas.Dagen.samples.delete');
//Mediciones
Route::post('PreCosechas/Dagen/Mediciones/Guardar/{id}',    'PreCosechas\Dagen\DagenPreCosechaController@SaveMediciones')->name('PreCosechas.Dagen.Mediciones.save');
Route::put('PreCosechas/Dagen/Mediciones/Update',           'PreCosechas\Dagen\DagenPreCosechaController@UpdateMediciones')->name('PreCosechas.Dagen.Mediciones.update');
Route::get('PreCosechas/Dagen/Mediciones/Delete/{id}',      'PreCosechas\Dagen\DagenPreCosechaController@DeleteMediciones')->name('PreCosechas.Dagen.Mediciones.delete');
//Imágenes
Route::post('PreCosechas/Dagen/Imagenes/Guardar/{id}',     'PreCosechas\Dagen\DagenPreCosechaController@SaveImagen')->name('PreCosechas.Dagen.imagenes.save');
Route::put('PreCosechas/Dagen/Imagenes/Update',            'PreCosechas\Dagen\DagenPreCosechaController@UpdateImagen')->name('PreCosechas.Dagen.imagenes.update');
Route::delete('PreCosechas/Dagen/Imagenes/Delete',         'PreCosechas\Dagen\DagenPreCosechaController@DeleteImagen')->name('PreCosechas.Dagen.imagenes.delete');
//calibres
Route::put('PreCosechas/Dagen/Calibres/Update/{id}',       'PreCosechas\Dagen\DagenPreCosechaController@UpdateCalibres')->name('PreCosechas.Dagen.calibres.update');
//colores
Route::put('PreCosechas/Dagen/Colores/Update/{id}',       'PreCosechas\Dagen\DagenPreCosechaController@UpdateColores')->name('PreCosechas.Dagen.colores.update');

//INFORME
Route::get('PreCosechas/Dagen/InformePDF/{id}',            'PreCosechas\Dagen\DagenPreCosechaController@InformePDF')->name('PreCosechas.Dagen.InformePDF');
//CONSOLIDADO
Route::get('PreCosechas/Dagen/Consolidado',                'PreCosechas\Dagen\DagenPreCosechaController@Consolidado')->name('PreCosechas.Dagen.Consolidado');
Route::get('PreCosechas/Dagen/Consolidado/ExportExcel',    'PreCosechas\Dagen\DagenPreCosechaController@ExportExcel')->name('PreCosechas.DagenExportExcel');


//****************MANZANAS****************//
Route::get('PreCosechas/Manzanas/Index',                      'PreCosechas\Manzanas\ManzanasPreCosechaController@Index')->name('PreCosechas.Manzanas.index');
Route::post('PreCosechas/Manzanas/Guardar',                   'PreCosechas\Manzanas\ManzanasPreCosechaController@Save')->name('PreCosechas.Manzanas.save');
Route::get('PreCosechas/Manzanas/Info/{id}',                  'PreCosechas\Manzanas\ManzanasPreCosechaController@Info')->name('PreCosechas.Manzanas.info');
Route::put('PreCosechas/Manzanas/Info/Update/{id}',           'PreCosechas\Manzanas\ManzanasPreCosechaController@InfoUpdate')->name('PreCosechas.Manzanas.InfoUpdate');
Route::delete('PreCosechas/Manzanas/Delete/{id}',             'PreCosechas\Manzanas\ManzanasPreCosechaController@Delete')->name('PreCosechas.Manzanas.delete');
//Muestras
Route::get('PreCosechas/Manzanas/Muestra/{id}/{muestra}',     'PreCosechas\Manzanas\ManzanasPreCosechaController@Samples')->name('PreCosechas.Manzanas.samples');
Route::put('PreCosechas/Manzanas/Muestra/Update/{id}',        'PreCosechas\Manzanas\ManzanasPreCosechaController@SamplesUpdate')->name('PreCosechas.Manzanas.samples.update');
Route::post('PreCosechas/Manzanas/Muestra/New/{id}',          'PreCosechas\Manzanas\ManzanasPreCosechaController@SamplesNew')->name('PreCosechas.Manzanas.samples.new');
Route::delete('PreCosechas/Manzanas/Muestra/Delete/{id}',     'PreCosechas\Manzanas\ManzanasPreCosechaController@SamplesDelete')->name('PreCosechas.Manzanas.samples.delete');
//Mediciones
Route::post('PreCosechas/Manzanas/Mediciones/Guardar/{id}',    'PreCosechas\Manzanas\ManzanasPreCosechaController@SaveMediciones')->name('PreCosechas.Manzanas.Mediciones.save');
Route::put('PreCosechas/Manzanas/Mediciones/Update',           'PreCosechas\Manzanas\ManzanasPreCosechaController@UpdateMediciones')->name('PreCosechas.Manzanas.Mediciones.update');
Route::get('PreCosechas/Manzanas/Mediciones/Delete/{id}',      'PreCosechas\Manzanas\ManzanasPreCosechaController@DeleteMediciones')->name('PreCosechas.Manzanas.Mediciones.delete');
//Imágenes
Route::post('PreCosechas/Manzanas/Imagenes/Guardar/{id}',     'PreCosechas\Manzanas\ManzanasPreCosechaController@SaveImagen')->name('PreCosechas.Manzanas.imagenes.save');
Route::put('PreCosechas/Manzanas/Imagenes/Update',            'PreCosechas\Manzanas\ManzanasPreCosechaController@UpdateImagen')->name('PreCosechas.Manzanas.imagenes.update');
Route::delete('PreCosechas/Manzanas/Imagenes/Delete',         'PreCosechas\Manzanas\ManzanasPreCosechaController@DeleteImagen')->name('PreCosechas.Manzanas.imagenes.delete');
//INFORME
Route::get('PreCosechas/Manzanas/InformePDF/{id}',            'PreCosechas\Manzanas\ManzanasPreCosechaController@InformePDF')->name('PreCosechas.Manzanas.InformePDF');
//CONSOLIDADO
Route::get('PreCosechas/Manzanas/Consolidado',                'PreCosechas\Manzanas\ManzanasPreCosechaController@Consolidado')->name('PreCosechas.Manzanas.Consolidado');
Route::get('PreCosechas/Manzanas/Consolidado/ExportExcel',    'PreCosechas\Manzanas\ManzanasPreCosechaController@ExportExcel')->name('PreCosechas.Manzanas.ExportExcel');





//****************PERAS****************//
Route::get('PreCosechas/Peras/Index',                      'PreCosechas\Peras\PerasPreCosechaController@Index')->name('PreCosechas.Peras.index');
Route::post('PreCosechas/Peras/Guardar',                   'PreCosechas\Peras\PerasPreCosechaController@Save')->name('PreCosechas.Peras.save');
Route::get('PreCosechas/Peras/Info/{id}',                  'PreCosechas\Peras\PerasPreCosechaController@Info')->name('PreCosechas.Peras.info');
Route::put('PreCosechas/Peras/Info/Update/{id}',           'PreCosechas\Peras\PerasPreCosechaController@InfoUpdate')->name('PreCosechas.Peras.InfoUpdate');
Route::delete('PreCosechas/Peras/Delete/{id}',             'PreCosechas\Peras\PerasPreCosechaController@Delete')->name('PreCosechas.Peras.delete');
//Muestras
Route::get('PreCosechas/Peras/Muestra/{id}/{muestra}',     'PreCosechas\Peras\PerasPreCosechaController@Samples')->name('PreCosechas.Peras.samples');
Route::put('PreCosechas/Peras/Muestra/Update/{id}',        'PreCosechas\Peras\PerasPreCosechaController@SamplesUpdate')->name('PreCosechas.Peras.samples.update');
Route::post('PreCosechas/Peras/Muestra/New/{id}',          'PreCosechas\Peras\PerasPreCosechaController@SamplesNew')->name('PreCosechas.Peras.samples.new');
Route::delete('PreCosechas/Peras/Muestra/Delete/{id}',     'PreCosechas\Peras\PerasPreCosechaController@SamplesDelete')->name('PreCosechas.Peras.samples.delete');
//Mediciones
Route::post('PreCosechas/Peras/Mediciones/Guardar/{id}',    'PreCosechas\Peras\PerasPreCosechaController@SaveMediciones')->name('PreCosechas.Peras.Mediciones.save');
Route::put('PreCosechas/Peras/Mediciones/Update',           'PreCosechas\Peras\PerasPreCosechaController@UpdateMediciones')->name('PreCosechas.Peras.Mediciones.update');
Route::get('PreCosechas/Peras/Mediciones/Delete/{id}',      'PreCosechas\Peras\PerasPreCosechaController@DeleteMediciones')->name('PreCosechas.Peras.Mediciones.delete');
//Imágenes
Route::post('PreCosechas/Peras/Imagenes/Guardar/{id}',     'PreCosechas\Peras\PerasPreCosechaController@SaveImagen')->name('PreCosechas.Peras.imagenes.save');
Route::put('PreCosechas/Peras/Imagenes/Update',            'PreCosechas\Peras\PerasPreCosechaController@UpdateImagen')->name('PreCosechas.Peras.imagenes.update');
Route::delete('PreCosechas/Peras/Imagenes/Delete',         'PreCosechas\Peras\PerasPreCosechaController@DeleteImagen')->name('PreCosechas.Peras.imagenes.delete');
//INFORME
Route::get('PreCosechas/Peras/InformePDF/{id}',            'PreCosechas\Peras\PerasPreCosechaController@InformePDF')->name('PreCosechas.Peras.InformePDF');
//CONSOLIDADO
Route::get('PreCosechas/Peras/Consolidado',                'PreCosechas\Peras\PerasPreCosechaController@Consolidado')->name('PreCosechas.Peras.Consolidado');
Route::get('PreCosechas/Peras/Consolidado/ExportExcel',    'PreCosechas\Peras\PerasPreCosechaController@ExportExcel')->name('PreCosechas.Peras.ExportExcel');































//--------------------------------------------------HIDROCOOLER---------------------------------------------------------//
Route::get('v2/Hidrocooler/Index',                          'Hidroccoler\HidrocoolerController@Index')->name('v2.Hidrocooler.index');
Route::post('v2/Hidrocooler/Guardar',                       'Hidroccoler\HidrocoolerController@Save')->name('v2.Hidrocooler.save');
Route::get('v2/Hidrocooler/Editar/{id}',                    'Hidroccoler\HidrocoolerController@Edit')->name('v2.Hidrocooler.edit');
Route::get('v2/Hidrocooler/Info/{id}',                      'Hidroccoler\HidrocoolerController@Info')->name('v2.Hidrocooler.info');
Route::put('v2/Hidrocooler/InfoUpdate/{id}',                'Hidroccoler\HidrocoolerController@InfoUpdate')->name('v2.Hidrocooler.InfoUpdate');
Route::delete('v2/Hidrocooler/Delete/{id}',                 'Hidroccoler\HidrocoolerController@Delete')->name('v2.Hidrocooler.delete');

//MUESTRAS
Route::post('v2/Hidrocooler/Muestras/Save/{id}',            'Hidroccoler\HidrocoolerController@SamplesSave')->name('v2.Hidrocooler.samples.save');
Route::get('v2/Hidrocooler/Muestras/Edit/{id}',             'Hidroccoler\HidrocoolerController@SamplesEdit')->name('v2.Hidrocooler.samples.edit');
Route::put('v2/Hidrocooler/Muestras/Update/{id}',           'Hidroccoler\HidrocoolerController@SamplesUpdate')->name('v2.Hidrocooler.samples.update');
Route::delete('v2/Hidrocooler/Muestras/Delete/{id}',        'Hidroccoler\HidrocoolerController@SamplesDelete')->name('v2.Hidrocooler.samples.delete');
Route::get('v2/Hidrocooler/Muestras/DownloadExcel/{id}',    'Hidroccoler\HidrocoolerController@SamplesDownloadExcel')->name('v2.Hidrocooler.samples.downloadExcel');

//CONSOLIDADO
Route::get('v2/Hidrocooler/Consolidado',                    'Hidroccoler\HidrocoolerController@Consolidado')->name('v2.Hidrocooler.consolidado');
Route::get('v2/Hidrocooler/Consolidado/DownloadExcel',      'Hidroccoler\HidrocoolerController@ConsolidadoDownloadExcel')->name('v2.Hidrocooler.consolidado.downloadExcel');

//INFORME
Route::get('v2/Hidrocooler/InformePdf/{id}',                'Hidroccoler\HidrocoolerController@InformePdf')->name('v2.Hidrocooler.InformePdf');









//--------------------------------------------------PROCESOS EN VIVO---------------------------------------------------------//
Route::get('ProcesosVivo/Cerezas/Index',                'ProcesosVivo\Cerezas\CerezasVivoController@Index')->name('ProcesosVivo.cerezas.index');
Route::get('ProcesosVivo/Cerezas/VivoIndex/{id}',       'ProcesosVivo\Cerezas\CerezasVivoController@VivoIndex')->name('ProcesosVivo.cerezas.VivoIndex');
Route::get('ProcesosVivo/Cerezas/AntiguosVivo/{id}',    'ProcesosVivo\Cerezas\CerezasVivoController@AntiguosVivo')->name('ProcesosVivo.cerezas.AntiguosVivo');












//--------------------------------------------------HUMEDAD SECADO DE NUECES---------------------------------------------------------//
//RANGOS
Route::get('SecadoNueces/Data/Rangos/Index',                'SecadoNueces\Data\RangosController@Index')->name('secadoNueces.data.rangos.index');
Route::post('SecadoNueces/Data/Rangos/Guardar',             'SecadoNueces\Data\RangosController@Save')->name('secadoNueces.data.rangos.save');
Route::get('SecadoNueces/Data/Rangos/Editar/{id}',          'SecadoNueces\Data\RangosController@Edit')->name('secadoNueces.data.rangos.edit');
Route::put('SecadoNueces/Data/Rangos/Update/{id}',          'SecadoNueces\Data\RangosController@Update')->name('secadoNueces.data.rangos.update');
Route::delete('SecadoNueces/Data/Rangos/Delete/{id}',       'SecadoNueces\Data\RangosController@Delete')->name('secadoNueces.data.rangos.delete');
//SECADORES
Route::get('SecadoNueces/Data/Secadores/Index',                'SecadoNueces\Data\SecadoresController@Index')->name('secadoNueces.data.secadores.index');
Route::post('SecadoNueces/Data/Secadores/Guardar',             'SecadoNueces\Data\SecadoresController@Save')->name('secadoNueces.data.secadores.save');
Route::get('SecadoNueces/Data/Secadores/Editar/{id}',          'SecadoNueces\Data\SecadoresController@Edit')->name('secadoNueces.data.secadores.edit');
Route::put('SecadoNueces/Data/Secadores/Update/{id}',          'SecadoNueces\Data\SecadoresController@Update')->name('secadoNueces.data.secadores.update');
Route::delete('SecadoNueces/Data/Secadores/Delete/{id}',       'SecadoNueces\Data\SecadoresController@Delete')->name('secadoNueces.data.secadores.delete');
//CONTROL DE HUMEDAD
Route::get('SecadoNueces/ControlHumedad/Index',                'SecadoNueces\Control\ControlHumedadController@Index')->name('secadoNueces.controlHumedad.index');
Route::post('SecadoNueces/ControlHumedad/Guardar',             'SecadoNueces\Control\ControlHumedadController@Save')->name('secadoNueces.controlHumedad.save');
Route::get('SecadoNueces/ControlHumedad/Info/{id}',            'SecadoNueces\Control\ControlHumedadController@Info')->name('secadoNueces.controlHumedad.info');
Route::put('SecadoNueces/ControlHumedad/InfoUpdate/{id}',      'SecadoNueces\Control\ControlHumedadController@InfoUpdate')->name('secadoNueces.controlHumedad.infoUpdate');
Route::delete('SecadoNueces/ControlHumedad/Delete/{id}',       'SecadoNueces\Control\ControlHumedadController@Delete')->name('secadoNueces.controlHumedad.delete');
//MUESTRA CONTROL H.
Route::get('SecadoNueces/ControlHumedad/Muestra/{id}',                   'SecadoNueces\Control\MuestrasController@Index')->name('secadoNueces.controlHumedad.muestras.index');
Route::delete('SecadoNueces/ControlHumedad/Muestra/Delete/{id}',         'SecadoNueces\Control\MuestrasController@Delete')->name('secadoNueces.controlHumedad.muestras.delete');
//MUESTRAS CASCARA SEMILLA
Route::post('SecadoNueces/ControlHumedad/CascaraSemilla/Guardar/{id}',   'SecadoNueces\Control\MuestrasController@SaveCascaraSemilla')->name('secadoNueces.controlHumedad.CascaraSemilla.save');
Route::get('SecadoNueces/ControlHumedad/CascaraSemilla/Editar/{id}',     'SecadoNueces\Control\MuestrasController@EditCascaraSemilla')->name('secadoNueces.controlHumedad.CascaraSemilla.edit');
Route::put('SecadoNueces/ControlHumedad/CascaraSemilla/Update/{id}',     'SecadoNueces\Control\MuestrasController@UpdateCascaraSemilla')->name('secadoNueces.controlHumedad.CascaraSemilla.update');
//MUESTRAS SEMILLA
Route::post('SecadoNueces/ControlHumedad/Semilla/Guardar/{id}',          'SecadoNueces\Control\MuestrasController@SaveSemilla')->name('secadoNueces.controlHumedad.Semilla.save');
Route::get('SecadoNueces/ControlHumedad/Semilla/Editar/{id}',            'SecadoNueces\Control\MuestrasController@EditSemilla')->name('secadoNueces.controlHumedad.Semilla.edit');
Route::put('SecadoNueces/ControlHumedad/Semilla/Update/{id}',            'SecadoNueces\Control\MuestrasController@UpdateSemilla')->name('secadoNueces.controlHumedad.Semilla.update');
//CONSOLIDADO
Route::get('SecadoNueces/ControlHumedad/Consolidado/Index',              'SecadoNueces\Control\ConsolidadosController@Index')->name('secadoNueces.controlHumedad.consolidado.index');
Route::get('SecadoNueces/ControlHumedad/Consolidado/ExportExcel',        'SecadoNueces\Control\ConsolidadosController@ExportExcel')->name('secadoNueces.controlHumedad.consolidado.exportExcel');
//INFORMES
Route::get('SecadoNueces/ControlHumedad/InformeWeb/{id}',                'SecadoNueces\Control\ControlHumedadInformesController@InformeWeb')->name('secadoNueces.controlHumedad.informeWeb');
//EMAIL
Route::post('SecadoNueces/ControlHumedad/Emails/{id}',                    'SecadoNueces\Control\ControlHumedadController@Emails')->name('secadoNueces.controlHumedad.emails');
//VISTA SECADORES
Route::get('SecadoNueces/VistaSecadores/Index',                  'SecadoNueces\VistaSecadoresController@Index')->name('secadoNueces.vistaSecadores.index');




















//--------------------------------------------------SADEMA---------------------------------------------------------//
Route::get('Sadema/Home',                'Sadema\HomeController@Home')->name('sadema.home');


//*********CONTROL PRE FRIOS***********//
Route::get('Sadema/PreFrios/Index',                'Sadema\PreFrios\PreFriosController@Index')->name('sadema.preFrios.index');
Route::post('Sadema/PreFrios/Guardar',             'Sadema\PreFrios\PreFriosController@Save')->name('sadema.preFrios.save');
Route::get('Sadema/PreFrios/Editar/{id}',          'Sadema\PreFrios\PreFriosController@Edit')->name('sadema.preFrios.edit');
Route::get('Sadema/PreFrios/Info/{id}',            'Sadema\PreFrios\PreFriosController@Info')->name('sadema.preFrios.info');
Route::put('Sadema/PreFrios/InfoUpdate/{id}',      'Sadema\PreFrios\PreFriosController@InfoUpdate')->name('sadema.preFrios.infoUpdate');
Route::delete('Sadema/PreFrios/Delete/{id}',       'Sadema\PreFrios\PreFriosController@Delete')->name('sadema.preFrios.delete');

//DESCARGAS
Route::get('Sadema/PreFrios/Muestras/Excel/{id}',      'Sadema\PreFrios\PreFriosController@Excel')->name('sadema.preFrios.muestras.excel');
Route::get('Sadema/PreFrios/Muestras/PDF/{id}',        'Sadema\PreFrios\PreFriosController@PDF')->name('sadema.preFrios.muestras.PDF');

//CONSOLIDADO
Route::get('Sadema/PreFrios/Consolidado',              'Sadema\PreFrios\PreFriosController@Consolidado')->name('sadema.preFrios.consolidado');
Route::get('Sadema/PreFrios/Consolidado/ExportExcel',  'Sadema\PreFrios\PreFriosController@ExportExcel')->name('sadema.preFrios.exportExcel');

//MUESTRAS
Route::post('Sadema/PreFrios/Muestras/Guardar/{id}',   'Sadema\PreFrios\MuestrasController@Save')->name('sadema.preFrios.muestras.save');
Route::get('Sadema/PreFrios/Muestras/Editar/{id}',     'Sadema\PreFrios\MuestrasController@Edit')->name('sadema.preFrios.muestras.edit');
Route::put('Sadema/PreFrios/Muestras/Update/{id}',     'Sadema\PreFrios\MuestrasController@Update')->name('sadema.preFrios.muestras.update');
Route::get('Sadema/PreFrios/Muestras/Delete/{id}',     'Sadema\PreFrios\MuestrasController@Delete')->name('sadema.preFrios.muestras.delete');

//TRANSITORIOS
Route::get('Sadema/PreFrios/Muestras/Transitorios/{id}',   'Sadema\PreFrios\MuestrasController@Transitorios')->name('sadema.preFrios.muestras.transitorios');






//*********CAMARA MANTENCION***********//
Route::get('Sadema/CamaraMantencion/Index',                'Sadema\CamaraMantencion\CamaraMantencionController@Index')->name('sadema.camaraMantencion.index');
Route::post('Sadema/CamaraMantencion/Guardar',             'Sadema\CamaraMantencion\CamaraMantencionController@Save')->name('sadema.camaraMantencion.save');
Route::get('Sadema/CamaraMantencion/Editar/{id}',          'Sadema\CamaraMantencion\CamaraMantencionController@Edit')->name('sadema.camaraMantencion.edit');
Route::get('Sadema/CamaraMantencion/Info/{id}',            'Sadema\CamaraMantencion\CamaraMantencionController@Info')->name('sadema.camaraMantencion.info');
Route::put('Sadema/CamaraMantencion/InfoUpdate/{id}',      'Sadema\CamaraMantencion\CamaraMantencionController@InfoUpdate')->name('sadema.camaraMantencion.infoUpdate');
Route::delete('Sadema/CamaraMantencion/Delete/{id}',       'Sadema\CamaraMantencion\CamaraMantencionController@Delete')->name('sadema.camaraMantencion.delete');


//DESCARGAS
Route::get('Sadema/CamaraMantencion/Muestras/Excel/{id}',      'Sadema\CamaraMantencion\CamaraMantencionController@Excel')->name('sadema.camaraMantencion.muestras.excel');
Route::get('Sadema/CamaraMantencion/Muestras/PDF/{id}',        'Sadema\CamaraMantencion\CamaraMantencionController@PDF')->name('sadema.camaraMantencion.muestras.PDF');

//CONSOLIDADO
Route::get('Sadema/CamaraMantencion/Consolidado',              'Sadema\CamaraMantencion\CamaraMantencionController@Consolidado')->name('sadema.camaraMantencion.consolidado');
Route::get('Sadema/CamaraMantencion/Consolidado/ExportExcel',  'Sadema\CamaraMantencion\CamaraMantencionController@ExportExcel')->name('sadema.camaraMantencion.exportExcel');


//MUESTRAS
Route::post('Sadema/CamaraMantencion/Muestras/Guardar/{id}',   'Sadema\CamaraMantencion\MuestrasController@Save')->name('sadema.camaraMantencion.muestras.save');
Route::get('Sadema/CamaraMantencion/Muestras/Editar/{id}',     'Sadema\CamaraMantencion\MuestrasController@Edit')->name('sadema.camaraMantencion.muestras.edit');
Route::put('Sadema/CamaraMantencion/Muestras/Update/{id}',     'Sadema\CamaraMantencion\MuestrasController@Update')->name('sadema.camaraMantencion.muestras.update');
Route::delete('Sadema/CamaraMantencion/Muestras/Delete/{id}',  'Sadema\CamaraMantencion\MuestrasController@Delete')->name('sadema.camaraMantencion.muestras.delete');















//--------------------------------------------------APLICADORES---------------------------------------------------------//
Route::get('Aplicadores/Home',                       'Aplicadores\HomeController@Home')->name('aplicadores.Home');

//**********POZOS************ */
Route::get('Aplicadores/Pozos/Index',                 'Aplicadores\PozosController@Index')->name('aplicadores.pozos.index');
Route::post('Aplicadores/Pozos/Guardar',              'Aplicadores\PozosController@Save')->name('aplicadores.pozos.save');
Route::get('Aplicadores/Pozos/Editar/{id}',           'Aplicadores\PozosController@Edit')->name('aplicadores.pozos.edit');
Route::put('Aplicadores/Pozos/Update/{id}',           'Aplicadores\PozosController@Update')->name('aplicadores.pozos.update');
Route::delete('Aplicadores/Pozos/Delete/{id}',        'Aplicadores\PozosController@Delete')->name('aplicadores.pozos.delete');

//**********PRODUCTOS QUIMICOS************ */
Route::get('Aplicadores/Productos/Index',             'Aplicadores\ProductosController@Index')->name('aplicadores.productos.index');
Route::post('Aplicadores/Productos/Guardar',          'Aplicadores\ProductosController@Save')->name('aplicadores.productos.save');
Route::get('Aplicadores/Productos/Editar/{id}',       'Aplicadores\ProductosController@Edit')->name('aplicadores.productos.edit');
Route::put('Aplicadores/Productos/Update/{id}',       'Aplicadores\ProductosController@Update')->name('aplicadores.productos.update');
Route::delete('Aplicadores/Productos/Delete/{id}',    'Aplicadores\ProductosController@Delete')->name('aplicadores.productos.delete');

//**********PRODUCTOS QUIMICOS ESPECIES************ */
Route::get('Aplicadores/Productos/Especies/Index',             'Aplicadores\ProductosEspeciesController@Index')->name('aplicadores.productosEspecies.index');

Route::get('Aplicadores/Productos/Especies/Datos/{id}',        'Aplicadores\ProductosEspeciesController@Datos')->name('aplicadores.productosEspecies.datos');
Route::post('Aplicadores/Productos/Especies/Guardar/{id}',     'Aplicadores\ProductosEspeciesController@Save')->name('aplicadores.productosEspecies.save');
Route::put('Aplicadores/Productos/Especies/Update',            'Aplicadores\ProductosEspeciesController@Update')->name('aplicadores.productosEspecies.update');
Route::get('Aplicadores/Productos/Especies/Delete/{id}',       'Aplicadores\ProductosEspeciesController@Delete')->name('aplicadores.productosEspecies.delete');

//*********QUIMICOS POZO***********//
Route::get('Aplicadores/QuimicosPozo/Index',                   'Aplicadores\QuimicosPozoController@Index')->name('aplicadores.quimicosPozo.index');
Route::post('Aplicadores/QuimicosPozo/Guardar',                'Aplicadores\QuimicosPozoController@Save')->name('aplicadores.quimicosPozo.save');
Route::get('Aplicadores/QuimicosPozo/Editar/{id}',             'Aplicadores\QuimicosPozoController@Edit')->name('aplicadores.quimicosPozo.edit');
Route::get('Aplicadores/QuimicosPozo/Info/{id}',               'Aplicadores\QuimicosPozoController@Info')->name('aplicadores.quimicosPozo.info');
Route::put('Aplicadores/QuimicosPozo/InfoUpdate/{id}',         'Aplicadores\QuimicosPozoController@InfoUpdate')->name('aplicadores.quimicosPozo.infoUpdate');
Route::delete('Aplicadores/QuimicosPozo/Delete/{id}',          'Aplicadores\QuimicosPozoController@Delete')->name('aplicadores.quimicosPozo.delete');

//MUESTRAS
Route::post('Aplicadores/QuimicosPozo/Muestras/Guardar/{id}',    'Aplicadores\QuimicosPozoController@MuestrasSave')->name('aplicadores.quimicosPozo.muestras.save');
Route::get('Aplicadores/QuimicosPozo/Muestras/Editar/{id}',      'Aplicadores\QuimicosPozoController@MuestrasEdit')->name('aplicadores.quimicosPozo.muestras.edit');
Route::put('Aplicadores/QuimicosPozo/Muestras/Update/{id}',      'Aplicadores\QuimicosPozoController@MuestrasUpdate')->name('aplicadores.quimicosPozo.muestras.update');
Route::delete('Aplicadores/QuimicosPozo/Muestras/Delete/{id}',   'Aplicadores\QuimicosPozoController@MuestrasDelete')->name('aplicadores.quimicosPozo.muestras.delete');

//DESCARGAS
Route::get('Aplicadores/QuimicosPozo/Muestras/Excel/{id}',     'Aplicadores\QuimicosPozoController@Excel')->name('aplicadores.quimicosPozo.muestras.excel');
Route::get('Aplicadores/QuimicosPozo/Muestras/PDF/{id}',       'Aplicadores\QuimicosPozoController@PDF')->name('aplicadores.quimicosPozo.muestras.PDF');

//CONSOLIDADO
Route::get('Aplicadores/QuimicosPozo/Consolidado',             'Aplicadores\QuimicosPozoController@Consolidado')->name('aplicadores.quimicosPozo.consolidado');
Route::get('Aplicadores/QuimicosPozo/Consolidado/ExportExcel', 'Aplicadores\QuimicosPozoController@ConsolidadoExportExcel')->name('aplicadores.quimicosPozo.consolidado.exportExcel');

//INFORME CONSUMO
Route::get('Aplicadores/QuimicosPozo/InformeConsumo',           'Aplicadores\QuimicosPozoController@InformeConsumo')->name('aplicadores.quimicosPozo.informeConsumo');
Route::post('Aplicadores/QuimicosPozo/InformeConsumo/PDF',      'Aplicadores\QuimicosPozoController@InformeConsumoPDF')->name('aplicadores.quimicosPozo.informeConsumo.PDF');






//*********VERIFICACION AGUA***********//
Route::get('Aplicadores/VerificacionAgua/Index',                   'Aplicadores\VerificacionAguaController@Index')->name('aplicadores.verificacionAgua.index');
Route::post('Aplicadores/VerificacionAgua/Guardar',                'Aplicadores\VerificacionAguaController@Save')->name('aplicadores.verificacionAgua.save');
Route::get('Aplicadores/VerificacionAgua/Editar/{id}',             'Aplicadores\VerificacionAguaController@Edit')->name('aplicadores.verificacionAgua.edit');
Route::get('Aplicadores/VerificacionAgua/Info/{id}',               'Aplicadores\VerificacionAguaController@Info')->name('aplicadores.verificacionAgua.info');
Route::put('Aplicadores/VerificacionAgua/InfoUpdate/{id}',         'Aplicadores\VerificacionAguaController@InfoUpdate')->name('aplicadores.verificacionAgua.infoUpdate');
Route::delete('Aplicadores/VerificacionAgua/Delete/{id}',          'Aplicadores\VerificacionAguaController@Delete')->name('aplicadores.verificacionAgua.delete');

//MUESTRAS
Route::post('Aplicadores/VerificacionAgua/Muestras/Guardar/{id}',  'Aplicadores\VerificacionAguaController@MuestrasSave')->name('aplicadores.verificacionAgua.muestras.save');
Route::get('Aplicadores/VerificacionAgua/Muestras/Editar/{id}',    'Aplicadores\VerificacionAguaController@MuestrasEdit')->name('aplicadores.verificacionAgua.muestras.edit');
Route::put('Aplicadores/VerificacionAgua/Muestras/Update/{id}',    'Aplicadores\VerificacionAguaController@MuestrasUpdate')->name('aplicadores.verificacionAgua.muestras.update');
Route::delete('Aplicadores/VerificacionAgua/Muestras/Delete/{id}', 'Aplicadores\VerificacionAguaController@MuestrasDelete')->name('aplicadores.verificacionAgua.muestras.delete');

//DESCARGAS
Route::get('Aplicadores/VerificacionAgua/Muestras/Excel/{id}',     'Aplicadores\VerificacionAguaController@Excel')->name('aplicadores.verificacionAgua.muestras.excel');
Route::get('Aplicadores/VerificacionAgua/Muestras/PDF/{id}',       'Aplicadores\VerificacionAguaController@PDF')->name('aplicadores.verificacionAgua.muestras.PDF');

//CONSOLIDADO
Route::get('Aplicadores/VerificacionAgua/Consolidado',             'Aplicadores\VerificacionAguaController@Consolidado')->name('aplicadores.verificacionAgua.consolidado');
Route::get('Aplicadores/VerificacionAgua/Consolidado/ExportExcel', 'Aplicadores\VerificacionAguaController@ConsolidadoExportExcel')->name('aplicadores.verificacionAgua.consolidado.exportExcel');








//--------------------------------------------------ASESORES---------------------------------------------------------//
Route::get('Asesor/Home',                   'AsesorController@Home')->name('asesor.home');
