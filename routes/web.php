<?php

//use App\Http\Livewire\Mdmies;

use App\Models\Mdmie;
use App\Models\Mggrp;
use App\Models\Diezmo;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AfijoController;
use App\Http\Controllers\GdzmoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MacarController;
use App\Http\Controllers\MacatController;
use App\Http\Controllers\MadepController;
use App\Http\Controllers\MdfamController;
use App\Http\Controllers\MdlidController;
use App\Http\Controllers\MdmieController;
use App\Http\Controllers\MggrpController;
use Yajra\DataTables\CollectionDataTable;
use App\Http\Controllers\DiezmoController;
use App\Http\Controllers\MaftafController;
use App\Http\Controllers\ProfesController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MafactfController;
use App\Http\Controllers\MafareaController;
use App\Http\Controllers\MdmiedepController;
use App\Http\Controllers\MggrpmieController;
use App\Http\Controllers\SeguridadController;
use App\Http\Controllers\ComprobanteController;
use App\Http\Controllers\MiedatatableController;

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
/*Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
Route::get('/', [HomeController::class, 'index'] )->name('home.index');*/

Route::get('/', function () {
    return view('auth.login');
});
Route::get('/', [LoginController::class, 'showLoginForm']);
Route::get('/', [LoginController::class, 'index'])->name('dash.index');
Route::get('/mdmie', 'Controlador@metodo')->name('mdmie');
Route::get('mdmie', [MdmieController::class, 'index'])->name('mdmie.index');
Route::get('mdmie/listado', [MdmieController::class, 'getAll'])->name('mdmie.listado');
Route::get('mdmie/create', [MdmieController::class, 'create'])->name('mdmie.create');
Route::post('mdmie', [MdmieController::class, 'store'])->name('mdmie.store');
Route::get('mdmie/reporte', [MdmieController::class, 'rptReporte'])->name('mdmie.reporte');
Route::post('mdmie/guardar1', [MdmieController::class, 'update'])->name('mdmie.guardar');


//Route::get('dash','App\Http\Controllers\DashboardController@index');
Route::resource('mdper', 'App\Http\Controllers\MdperController');
//Route::resource('mdmie', 'App\Http\Controllers\MdmieController');
//Route::resource('macar', 'App\Http\Controllers\MacarController');
//Route::resource('macat', 'App\Http\Controllers\MacatController');
//Route::resource('madep', 'App\Http\Controllers\MadepController');
//Route::resource('mdmiedep', 'App\Http\Controllers\MdmiedepController');
Route::resource('matlid', 'App\Http\Controllers\MatlidController');
Route::resource('matmie', 'App\Http\Controllers\MatmieController');
//Route::resource('mdfam', 'App\Http\Controllers\MdfamController');
//Route::resource('mdlid', 'App\Http\Controllers\MdlidController');
//Route::resource('mggrp', 'App\Http\Controllers\MggrpController');
//Route::resource('mggrpmie', 'App\Http\Controllers\MggrpmieController');
//Route::resource('gengrpmie', 'App\Http\Controllers\GengrpmieController');
/*****rutas para cargos****/
Route::get('macar', [MacarController::class, 'index']);
Route::get('/macar/create', [MacarController::class, 'create'])->name('macar.create');
Route::post('macar', [MacarController::class, 'store'])->name('macar.store');
Route::get('/macar/{macar}/edit', [MacarController::class, 'edit'])->name('macar.edit');
Route::put('/macar/{macar}', [MacarController::class, 'update'])->name('macar.update');
Route::delete('/macar/{macar}', [MacarController::class, 'destroy'])->name('macar.destroy');
/**************rutas de macat***********/
Route::get('macat', [MacatController::class, 'index'])->name('macat.index');
Route::get('macat/create', [MacatController::class, 'create'])->name('macat.create');
Route::post('macat', [MacatController::class, 'store'])->name('macat.store');
//Route::get('macat/{macat}', [MacatController::class, 'show'])->name('macat.show');
Route::get('macat/{macat}/edit', [MacatController::class, 'edit'])->name('macat.edit');
Route::put('macat/{macat}', [MacatController::class, 'update'])->name('macat.update');
Route::delete('macat/{macat}', [MacatController::class, 'destroy'])->name('macat.destroy');
/*************mdmie**********/
Route::get('mdmie', [MdmieController::class, 'index'])->name('mdmie.index');
Route::get('mdmie/create', [MdmieController::class, 'create'])->name('mdmie.create');
Route::post('mdmie', [MdmieController::class, 'store'])->name('mdmie.store');
Route::get('mdmie/{mdmie}', [MdmieController::class, 'show'])->name('mdmie.show');
Route::get('mdmie/{mdmie}/edit', [MdmieController::class, 'edit'])->name('mdmie.edit');
Route::put('mdmie/{mdmie}', [MdmieController::class, 'update'])->name('mdmie.update');
Route::delete('mdmie/{mdmie}', [MdmieController::class, 'destroy'])->name('mdmie.destroy');
/**para ingresar datos de membresia por familia* */
Route::get('mdmie/createfam/{mdMieCmie}', [MdfamController::class, 'createmie'])->name('mdmie.createfam');
Route::post('mdmie/storefam', [MdmieController::class, 'storefam'])->name('mdmie.storefam');
Route::post('mdmie/storecar', [MdMieController::class, 'storecar'])->name('mdmie.storecar');
Route::post('mdmie/storedep', [MdMieController::class, 'storedep'])->name('mdmie.storedep');
Route::post('mdmie/storegrp', [MdMieController::class, 'storegrp'])->name('mdmie.storegrp');

/******busca datos de membresia*** */
Route::get('/mdmie/get_mie', [MdmieController::class,'getProducts'])->name('mdmie.get_mie');
Route::get('/mdmie/quick_add', [MdmieController::class,'quickAdd']);
Route::get('mdmie/autocompleteMie', [MdmieController::class, 'autocomplete'] )->name('mdmie.autocomplete');
Route::post('mdmie/autocompletar', [MdmieController::class, 'autocompleteSearch'])->name('mdmie.autocompletar');

Route::post('diezmo/obtenernro', [DiezmoController::class, 'obtenernro'] )->name('diezmo.get');

/*************area de familia******** */
Route::get('mdfam/createmie/{mdFamCfam}', [MdfamController::class, 'createmie'])->name('mdfam.createmie');
Route::post('mdfam/createmie', [MdfamController::class, 'storemie'])->name('mdfam.storemie');
//eliminar desde editar membresia
Route::delete('mdmie/destroylid/{mdLidClid}', [MdmieController::class, 'destroylid'])->name('mdmie.destroylid');
Route::delete('mdmie/destroydep/{mdLidClid}', [MdmieController::class, 'destroydep'])->name('mdmie.destroydep');
Route::delete('mdmie/destroygrp/{mdLidClid}', [MdmieController::class, 'destroygrp'])->name('mdmie.destroygrp');
//Route::get('mdfam/editmiem/{mdMieCmie}', [MdfamController::class,'editmiem'])->name('mdfam.editmiem');
//Route::put('mdfam/editmie/{mdMieCmie}', [MdfamController::class,'updatemie'])->name('mdfam.updatemie');
/******mdfam*****/
Route::get('mdfam', [MdfamController::class, 'index'])->name('mdfam.index');
Route::get('mdfam/create', [MdfamController::class, 'create'])->name('mdfam.create');
Route::post('mdfam', [MdfamController::class, 'store'])->name('mdfam.store');
Route::get('mdfam/{mdfam}', [MdfamController::class, 'show'])->name('mdfam.show');
Route::get('mdfam/{mdfam}/edit', [MdfamController::class, 'edit'])->name('mdfam.edit');
Route::put('mdfam/{mdfam}', [MdfamController::class, 'update'])->name('mdfam.update');
Route::delete('mdfam/{mdfam}', [MdfamController::class, 'destroy'])->name('mdfam.destroy');
Route::delete('mdfam/destroymie/{mdMieCmie}', [MdfamController::class, 'destroymie'])->name('mdfam.destroymie');
//Route::post('edit_miem', [MdfamController::class,'editmiem'])->name('edit_miem');
Route::put('mdfam/updatemie/{mdMieCmie}', [MdfamController::class, 'updatemie'])->name('mdfam.updatemie');
Route::post('mdfam/storemie', [MdfamController::class, 'storemie'])->name('mdfam.storemie');
/**************************/
Route::post('mdfam.edit_mie', [MdmieController::class, 'editmie'])->name('mdfam.edit_mie');
Route::put('mdmie/updateLine/{mdMieCmie}', [MdmieController::class, 'updateLine'])->name('mdmie.updateLine');
//Route::get('repocumple', 'App\Http\Controllers\MdmieController@repocumple')->name('repocumple');
Route::get('repocumple', function () {

    return view('mdmie.repocumple');
});
/******manejo de departamentos**** */
/*******madep*****/
Route::get('madep', [MadepController::class, 'index'])->name('madep.index');
Route::get('madep/create', [MadepController::class, 'create'])->name('madep.create');
Route::post('madep', [MadepController::class, 'store'])->name('madep.store');
//Route::get('madep/{madep}', [MadepController::class, 'show'])->name('madep.show');
Route::get('madep/{madep}/edit', [MadepController::class, 'edit'])->name('madep.edit');
Route::put('madep/{madep}', [MadepController::class, 'update'])->name('madep.update');
Route::delete('madep/{madep}', [MadepController::class, 'destroy'])->name('madep.destroy');
Route::get('madep/createcar/{maDepCdep}', [MadepController::class, 'createcar'])->name('madep.createcar');
Route::post('madep/createcar', [MadepController::class, 'storecar'])->name('mddep.storecar');
//Route::get('madep/editcar/{maDepCdep}', [MadepController::class,'editcar'])->name('madep.editcar');
//Route::put('madep/editcar/{maDepCdep}', [MadepController::class,'updatecar'])->name('madep.updatecar');
/*********************************************************/
Route::post('edit_car', [MadepController::class, 'editcar'])->name('edit_car');
Route::put('madep/updatecar/{maCarCcar}', [MadepController::class, 'updatecar'])->name('madep.updatecar');
Route::post('madep/storecar', [MadepController::class, 'storecar'])->name('madep.storecar');
Route::delete('madep/destroycar/{maCarCcar}', [MadepController::class, 'destroycar'])->name('madep.destroycar');
/****************************************************************************************************/
/************************lideres***************************************************************************** */
// Ruta para mostrar la lista de recursos
Route::get('mdlid', [MdlidController::class, 'index'])->name('mdlid.index');
Route::get('mdlid/create', [MdlidController::class, 'create'])->name('mdlid.create');
Route::post('mdlid', [MdlidController::class, 'store'])->name('mdlid.store');
//Route::get('mdlid/{mdlid}', [MdlidController::class, 'show'])->name('mdlid.show');
Route::get('mdlid/{mdlid}/edit', [MdlidController::class, 'edit'])->name('mdlid.edit');
Route::put('mdlid/{mdlid}', [MdlidController::class, 'update'])->name('mdlid.update');
Route::delete('mdlid/{mdlid}', [MdlidController::class, 'destroy'])->name('mdlid.destroy');

Route::get('mdlid/create/{maDepCdep}', [MdlidController::class, 'create'])->name('mdlid.create');
Route::post('edit_lid', [MdlidController::class, 'editlid'])->name('edit_lid');
Route::put('mdlid/updatelid/{mdLidClid}', [MdlidController::class, 'updatelid'])->name('mdlid.updatelid');
Route::put('mdlid/updatedep/{maDepCdep}', [MdlidController::class, 'updatedep'])->name('mdlid.updatedep');
//Route::put('mdlid/updatemie/{mdMieCmie}', [MdlidController::class,'updatemie'])->name('mdlid.updatemie');
//Route::put('mdlid/updatelidxcar/{mdLidClid}', [MdlidController::class,'updatelidxcar'])->name('mdlid.updatelidxcar');
Route::get('lidxdep', [MdlidController::class, 'lidxdep'])->name('lidxdep');
//Route::get('mdlid/edit_ld/{mdLidCmie}', [MdlidController::class,'editld'])->name('mdlid.edit_ld');
route::get('edit_ld/{id}', [MdlidController::class, 'editld'])->name('editld'); //muestra pantalla detalle de cargos por lideres
/***********************************************************************************************************/
Route::post('mdlid/storecar', [MdLidController::class, 'storecar'])->name('mdlid.storecar');
//Route::put('mdlid/updatelidxcar/{mdLidClid}', [MdlidController::class,'updatelidxcar'])->name('mdlid.updatelidxcar');
Route::delete('mdlid/destroylid/{mdLidClid}', [MdlidController::class, 'destroylid'])->name('mdlid.destroylid');
Route::put('mdlid/updatemie/{mdMieCmie}', [MdlidController::class, 'updatemie'])->name('mdlid.updatemie');
Route::post('estadoMdlidacti', [MdlidController::class, 'estadoMdlidacti'])->name('estadoMdlidacti'); //actualiza estado de lideres
Route::post('estadoMdlidbaja', [MdlidController::class, 'estadoMdlidbaja'])->name('estadoMdlidbaja'); //actualiza estado de grupo

/***********************************************************************************************************/

/**********************membresia de departamentos***********************************************************/
Route::get('mdmiedep', [MdmiedepController::class, 'index'])->name('mdmiedep.index');
Route::get('mdmiedep/create', [MdmiedepController::class, 'create'])->name('mdmiedep.create');
Route::post('mdmiedep', [MdmiedepController::class, 'store'])->name('mdmiedep.store');
//Route::get('mdmiedep/{mdmiedep}', [MdmiedepController::class, 'show'])->name('mdmiedep.show');
Route::get('mdmiedep/{mdmiedep}/edit', [MdmiedepController::class, 'edit'])->name('mdmiedep.edit');
Route::put('mdmiedep/{mdmiedep}', [MdmiedepController::class, 'update'])->name('mdmiedep.update');
Route::delete('mdmiedep/{mdmiedep}', [MdmiedepController::class, 'destroy'])->name('mdmiedep.destroy');

Route::get('mdmiedep/create/{maDepCdep}', [MdmiedepController::class, 'create'])->name('mdmiedep.create');
Route::post('mdmiedep/create', [MdmiedepController::class, 'store'])->name('mdmiedep.store');

Route::post('mdmiedep.edit_mie', [MdmiedepController::class, 'editmie'])->name('mdmiedep.edit_mie');
Route::put('mdmiedep/updatemie/{id}', [MdmiedepController::class, 'updatemie'])->name('mdmiedep.updatemie');
Route::post('mdmiedep/store', [MdmiedepController::class, 'store'])->name('mdmiedep.store');
Route::post('mdmiedep/storemie', [MdmiedepController::class, 'storemie'])->name('mdmiedep.storemie');
Route::delete('mdmiedep/destroymie/{id}', [MdmiedepController::class, 'destroymie'])->name('mdmiedep.destroymie');
Route::post('estadoMadepbaja', [MdmiedepController::class, 'estadoMadepbaja'])->name('estadoMadepbaja'); //actualiza estado de grupo
/***********************************************************************************************************/
/*******grupos**** */
Route::get('mggrp', [MggrpController::class, 'index'])->name('mggrp.index');
Route::get('mggrp/create', [MggrpController::class, 'create'])->name('mggrp.create');
Route::post('mggrp', [MggrpController::class, 'store'])->name('mggrp.store');
//Route::get('mggrp/{mggrp}', [MggrpController::class, 'show'])->name('mggrp.show');
Route::get('mggrp/{mggrp}/edit', [MggrpController::class, 'edit'])->name('mggrp.edit');
Route::put('mggrp/{mggrp}', [MggrpController::class, 'update'])->name('mggrp.update');
Route::delete('mggrp/{mggrp}', [MggrpController::class, 'destroy'])->name('mggrp.destroy');
/***********************************************************************************************************/
/**********************membresia de grupos familiares***********************************************************/
Route::get('mggrpmie', [MggrpmieController::class, 'index'])->name('mggrpmie.index');
Route::get('mggrpmie/create', [MggrpmieController::class, 'create'])->name('mggrpmie.create');
Route::post('mggrpmie', [MggrpmieController::class, 'store'])->name('mggrpmie.store');
//Route::get('mggrpmie/{mggrpmie}', [MggrpmieController::class, 'show'])->name('mggrpmie.show');
Route::get('mggrpmie/{mggrpmie}/edit', [MggrpmieController::class, 'edit'])->name('mggrpmie.edit');
Route::put('mggrpmie/{mggrpmie}', [MggrpmieController::class, 'update'])->name('mggrpmie.update');
Route::delete('mggrpmie/{mggrpmie}', [MggrpmieController::class, 'destroy'])->name('mggrpmie.destroy');
Route::get('mggrpmie/create/{maDepCdep}', [MggrpmieController::class, 'create'])->name('mggrpmie.create');
Route::post('mggrpmie/create', [MggrpmieController::class, 'store'])->name('mggrpmie.store');

Route::post('edit_mie', [MggrpmieController::class, 'editmie'])->name('mggrpmie.edit_mie');
Route::put('mggrpmie/updatemie/{id}', [MggrpmieController::class, 'updatemie'])->name('mggrpmie.updatemie');
Route::post('mggrpmie/store', [MggrpmieController::class, 'store'])->name('mggrpmie.store');
Route::post('mggrpmie/storemie', [MggrpmieController::class, 'storemie'])->name('mggrpmie.storemie');
Route::delete('mggrpmie/destroymie/{id}', [MggrpmieController::class, 'destroymie'])->name('mggrpmie.destroymie');

Route::post('estadoMggrp', [MggrpController::class, 'estadoMggrp'])->name('estadoMggrp'); //actualiza estado de grupo
//Route::post('/mggrp/estadoMggrp/{idLocal}', [MggrpController::class,'estadoMggrp'])->name('mggrp.estadoMggrp');
Route::post('estadoMadep', [MadepController::class, 'estadoMadep'])->name('estadoMadep'); //actualiza estado de grupo
Route::post('estadoMggrpbaja', [MggrpmieController::class, 'estadoMggrpbaja'])->name('estadoMggrpbaja'); //actualiza estado de grupo
/***********************************************************************************************************/
Route::get('ajax_familia', [MdmieController::class, 'buscarFamilias']);
//direcciondeseleccioncargos
//Route::post('/mggrpmie','App\Http\Controllers\MggrpmieController@generarmie');
Route::get('/generarmie', [MggrpmieController::class, 'generarmie']);

Route::get('api/miembros', [MiedatatableController::class, 'miembros']);
Route::post('api/miembros_ajax/{id?}', [MiedatatableController::class, 'miembros_ajax']);
Route::get('pdf', [ReportController::class, 'generar']);
/**prueba en livewire */
Route::view('mdfams', 'livewire.home');

Route::post('/mi_ruta_post', 'App\Http\Controllers\MdmieController@accion');

Route::get('reports/rptcumple', [ReportController::class, 'getrptcumple'])->name('reports.rptcumple');
/*Route::get('reports/rptcumple', function () {
    return view('reports/rptcumple');
});*/

Route::post('/reports/rptcumple', [ReportController::class, 'accion']);

//Route::post('/reports/pdfCumple', 'App\Http\Controllers\ReportController@PDFCumple')->name('decargarPDFCumple');
Route::get('/reports/pdfCumple', [ReportController::class, 'PDFCumple'])->name('reports.decargarPDFCumple');


/********************** */
Route::get('reports/rptlistagen', [ReportController::class, 'getrptlistagen'])->name('reports.rptlistagen');
Route::post('/reports/rptlistagen', [ReportController::class, 'accionlistagen']);
Route::get('/reports/pdfListagen', [ReportController::class, 'PDFListagen']);
Route::post('mdmie/mdmie-import', [MdmieController::class, 'mdmieImport'])->name('mdmie-import');
Route::get('/mdmie/mdmie-export/{tipo}/{sexo}/{clasif}/{baja}', [MdmieController::class, 'mdmieExport'])->name('mdmie-export');

Route::get('reports/rptlistaxfam', [ReportController::class, 'getrptlistaxfam'])->name('reports.rptlistaxfam');
Route::post('/reports/rptlistaxfam', [ReportController::class, 'accionlistaxfam']);
Route::get('/reports/pdfListaxfam', [ReportController::class, 'PDFListaxfam']);
Route::get('/mdmie/fam-export/{tipo}/{familia}/{grupo}', [MdmieController::class, 'famExport'])->name('fam-export');

Route::get('reports/rptlistalideres', [ReportController::class, 'getrptlistalideres'])->name('reports.rptlistalideres');
Route::post('/reports/rptlistalideres', [ReportController::class, 'accionlistalideres'])->name('reports.rptlistalideres2');
Route::get('/reports/pdfListalideres', [ReportController::class, 'PDFListalideres'])->name('reports.pdfListalideres');
Route::get('/mdlid/mdlid-export/{depto}/{gestion}/{opc}/{solodepto}/{orden}', [MdlidController::class, 'mdlidExport'])->name('mdlid-export');

/**************** ***********************************************/
/***********************listados de membresia por grupos familiares********************************** */
Route::get('reports/rptlistamgf', [ReportController::class, 'getrptlistamgf'])->name('reports.rptlistamgf');
Route::post('/reports/rptlistamgf', [ReportController::class, 'accionlistamgf'])->name('reports.rptlistamgf');
Route::get('/reports/pdfListamgf', [ReportController::class, 'PDFListamgf']);
Route::get('/mggrpmie/mggrpmie-export/{id}', [MggrpmieController::class, 'mggrpmieExport'])->name('mggrpmie-export');

/************************************************ */
/********************MIEMBROS DE DEPARTAMENTOS Y MINISTERIOS********************** */
Route::get('reports/rptlistamd', [ReportController::class, 'getrptlistamd'])->name('reports.rptlistamd');
Route::post('/reports/rptlistamd', [ReportController::class, 'accionlistamd']);
Route::get('/reports/pdfListamd', [ReportController::class, 'PDFListamd']);
Route::get('/mdmiedep/mdmiedep-export/{id}', [MdmiedepController::class, 'mdmiedepExport'])->name('mdmiedep-export');

Route::get('afijo', [AfijoController::class, 'index'])->name('afijo.index');
/********************activos fijos***************** */
Route::get('mafactf', [MafactfController::class, 'index'])->name('mafactf.index');
Route::get('mafactf/create', [MafactfController::class, 'create'])->name('mafactf.create');
Route::post('mafactf', [MafactfController::class, 'store'])->name('mafactf.store');
Route::get('mafactf/{mafactf}/show', [MafactfController::class, 'show'])->name('mafactf.show');
Route::get('mafactf/{mafactf}/edit', [MafactfController::class, 'edit'])->name('mafactf.edit');
Route::put('mafactf/{mafactf}', [MafactfController::class, 'update'])->name('mafactf.update');
Route::get('mafactf/{mafactf}/changeState', [MafactfController::class, 'changeState'])->name('mafactf.changeState');

Route::get('mafarea', [MafareaController::class, 'index'])->name('mafarea.index');
Route::get('mafarea/create', [MafareaController::class, 'create'])->name('mafarea.create');
Route::post('mafarea', [MafareaController::class, 'store'])->name('mafarea.store');
Route::get('mafarea/{mafarea}/show', [MafareaController::class, 'show'])->name('mafarea.show');
Route::get('mafarea/{mafarea}/edit', [MafareaController::class, 'edit'])->name('mafarea.edit');
Route::put('mafarea/{mafarea}', [MafareaController::class, 'update'])->name('mafarea.update');
Route::get('mafarea/{mafarea}/changeState', [MafareaController::class, 'changeState'])->name('mafarea.changeState');

Route::get('maftaf', [MaftafController::class, 'index'])->name('maftaf.index');
Route::get('maftaf/create', [MaftafController::class, 'create'])->name('maftaf.create');
Route::post('maftaf', [MaftafController::class, 'store'])->name('maftaf.store');
Route::get('maftaf/{maftaf}/show', [MaftafController::class, 'show'])->name('maftaf.show');
Route::get('maftaf/{maftaf}/edit', [MaftafController::class, 'edit'])->name('maftaf.edit');
Route::put('maftaf/{maftaf}', [MaftafController::class, 'update'])->name('maftaf.update');
Route::get('maftaf/{maftaf}/changeState', [MaftafController::class, 'changeState'])->name('maftaf.changeState');

//Route::get('mafactf/{mafactf}', 'MafactfController@show')->name('mafactf.show');
/************************************* */
Route::get('profes', [ProfesController::class, 'index'])->name('profes.index');
Route::get('profes/create', [ProfesController::class, 'create'])->name('profes.create');
Route::post('profes', [ProfesController::class, 'store'])->name('profes.store');

Route::post('mdmie/parientes', [MdmieController::class, 'buscarParientes'])->name('mdmie.parientes');

/************************************* */
Route::get('comprobante', [ComprobanteController::class, 'index'])->name('comprobante.index');
Route::get('comprobante/create', [ComprobanteController::class, 'create'])->name('comprobante.create');
Route::post('comprobante', [ComprobanteController::class, 'store'])->name('comprobante.store');
Route::get('comprobante/{item}', [ComprobanteController::class, 'show'])->name('comprobante.show');
Route::get('comprobante/{item}/edit', [ComprobanteController::class, 'edit'])->name('comprobante.edit');
Route::put('comprobante/{item}', [ComprobanteController::class, 'update'])->name('comprobante.update');
Route::post('comprobante/uploadpdf', [ComprobanteController::class, 'uploadPdf'])->name('comprobante.uploadpdf');
//Route::get('comprobante/{item}/changeState', [ComprobanteController::class, 'changeState'])->name('comprobante.changeState');

/********************************** */
Route::get('getCatexmie/{id}', function ($id) {
    $cargos = App\Models\Mdmie::where('mdMieBaja', 0)
        ->where('mdMieClas', $id)
        ->get();
    return response()->json($cargos);
});

Route::get('getCatexcate/{id}', function ($id) {
    $cargos = App\Models\Mdmie::where('mdMieBaja', 0)
        ->where('mdMieClas', $id)
        ->get();
    return response()->json($cargos);
});
/*************************************** */
//Route::get('diezmo', [DiezmoController::class, 'index']);
Route::get('diezmo', [DiezmoController::class, 'index'])->name('diezmo.index');
Route::get('diezmo/create', [DiezmoController::class, 'create'])->name('diezmo.create');
Route::post('diezmo', [DiezmoController::class, 'store'])->name('diezmo.store');
Route::get('diezmo/{diezmo}/edit', [DiezmoController::class, 'edit'])->name('diezmo.edit');
Route::put('diezmo/{diezmo}', [DiezmoController::class, 'update'])->name('diezmo.update');
Route::delete('diezmo/{diezmo}', [DiezmoController::class, 'destroy'])->name('diezmo.destroy');
/*************************************** */
Route::get('gdzmo', [GdzmoController::class, 'index'])->name('gdzmo.index');
Route::get('gdzmo/create', [GdzmoController::class, 'create'])->name('gdzmo.create');
Route::post('gdzmo', [GdzmoController::class, 'store'])->name('gdzmo.store');
Route::get('gdzmo/{diezmo}/edit', [GdzmoController::class, 'edit'])->name('gdzmo.edit');
Route::put('gdzmo/{gdzmo}', [GdzmoController::class, 'update'])->name('gdzmo.update');
Route::delete('gdzmo/{gdzmo}', [GdzmoController::class, 'destroy'])->name('gdzmo.destroy');
Route::post('gdzmo/autocompletar', [GdzmoController::class, 'autocompleteSearch'])->name('gdzmo.autocompletar');
Route::post('gdzmo/obtenernro', [GdzmoController::class, 'obtenernro'] )->name('gdzmo.get');
//mdmiedep/updatemie/{id}
Route::post('gdzmo/editdzmo', [GdzmoController::class, 'editdzmo'])->name('gdzmo.editdzmo');
Route::put('gdzmo/updatemie/{id}', [GdzmoController::class, 'updatemie'])->name('gdzmo.updatemie');
//Route::get('gdzmo/edit/{gdzmo}', [GdzmoController::class, 'edit'])->name('gdzmo.edit');
//Route::get('salary/{defecha}/{afecha}', 'App\Http\Controllers\MdmieController@getcumples')->name('salary');
Route::post('gdzmo/storedlle', [GdzmoController::class, 'storedlle'])->name('gdzmo.storedlle');
Route::get('gddzmo/editddzmo/{id_dzmo}', [GdzmoController::class, 'editddzmo'])->name('gdzmo.editddzmo');
Route::post('gdzmo/storedd/', [GdzmoController::class, 'storedd'])->name('gdzmo.storedd');
// Route::get('/dash/mdmies', function () {
//     return view('livewire.mdmie');
// });
/***para cambio de pasword*** */
Route::get('usuario/changePsw', [UserController::class, 'changePsw'])->name('usuario.changePsw');
Route::put('usuario/changePsw', [UserController::class, 'updcambio'])->name('usuario.updchgpsw');

Route::get('usuario', [UserController::class, 'index'] )->name('usuario.index');
Route::get('usuario/create', [UserController::class, 'create'])->name('usuario.create');
Route::post('usuario', [UserController::class, 'store'])->name('usuario.store');
Route::get('usuario/{user}/edit', [UserController::class, 'edit'])->name('usuario.edit');
Route::put('usuario/{user}', [UserController::class, 'update'])->name('usuario.update');
Route::get('usuario/{user}', [UserController::class, 'show'])->name('usuario.show');
Route::get('usuario/{user}/changeState', [UserController::class, 'changeState'])->name('usuario.changeState');

Route::get('roles', [RolController::class, 'index'] )->name('roles.index');
Route::get('roles/create', [RolController::class, 'create'])->name('roles.create');
Route::post('roles', [RolController::class, 'store'])->name('roles.store');
Route::get('roles/{rol}/edit', [RolController::class, 'edit'])->name('roles.edit');
Route::put('roles/{rol}', [RolController::class, 'update'])->name('roles.update');
Route::get('roles/{rol}/modulos_asignados', [RolController::class, 'modulosAsignados'] )->name('roles.modulos_asignados');
Route::post('roles/updateRolModulo', [RolController::class, 'updateRolModulo'])->name('roles.updateRolModulo');
Route::post('roles/updateWriterRolModulo', [RolController::class, 'updateWriterRolModulo'])->name('roles.updateWriterRolModulo');

Route::get('reports/{IdComprobante}/comprobante', [ReportController::class, 'getComprobante'] )->name('reports.comprobante');

Route::get('reports/{IdDiezmo}/dllediezmos', [ReportController::class, 'getDllediezmos'] )->name('reports.dllediezmos');

Route::post('estadoDiezmo', [GdzmoController::class, 'estadoDiezmo'])->name('estadoDiezmo'); //actualiza estado de grupo

Route::get('seguridad/acceso/{modulo}', [SeguridadController::class, 'acceso'] )->name('seguridad.acceso');



Route::middleware(['auth:sanctum', 'verified'])->get('/dash', function () {
    return view('dash.index');
})->name('dashboard');

Route::get('user/{name?}', function ($name = 'John') {
    return $name;
});
Route::get('getCargos/{id}', function ($id) {
    $cargos = App\Models\Macar::where('maCarCdep', $id)->get();
    return response()->json($cargos);
});
Route::get('/get_Cargos/{id}', function ($id) {
    $cargos = App\Models\Macar::where('maCarCdep', $id)->get();
    return response()->json($cargos);
});
Route::get('/get_Seccion/{id}', function ($id) {
    $cargos = App\Models\Mgsec::where('mgSecIdArea', $id)->get();
    return response()->json($cargos);
});
Route::get('/get_Zonas/{id}', function ($id) {
    $cargos = App\Models\Mgzona::where('mgZonaIdSec', $id)->get();
    return response()->json($cargos);
});
Route::get('/get_Cate/{id}', function ($id) {
    $cargos = App\Models\Macat::where('maCatTmie', $id)->get();
    return response()->json($cargos);
});
Route::get('/get_Miembro/{id}', function ($id) {
    $cargos = App\Models\Mdmie::where('mdMieCmie', $id)->get();
    return response()->json($cargos);
});
Route::get('/get_mie/{id}', function ($id) {
    $cargos = App\Models\Mdmie::where('mdMieCmie', $id)->get();
    return response()->json($cargos);
});
Route::get('/user-data', function () {
    $collection = App\Models\Mdmie::all();

    return (new CollectionDataTable($collection))->toJson();
});
//"<button class='btn btn-danger'>71.25</button>"
Route::get('user-data2', function (DataTables $dataTables) {
    $collection = collect([
        [0 => 1, 1 => 'John', 2 => "<button class='btn btn-success'>100</button>"],
        [0 => 2, 1 => 'Jane', 2 => "<button class='btn btn-success'>150</button>"],
        [0 => 3, 1 => 'James', 2 => "<button class='btn btn-success'>200</button>"]
    ]);

    return $dataTables->collection($collection)->toJson();
});
Route::get('user-data3', function () {

    $cargos = App\Models\Mdmie::all();
    echo ("<script>console.log('PHP array  " . json_encode($cargos) . "');</script>");
    return response()->json($cargos);
});

Route::get('Calendar/event/{mes}', 'CalendarController@index_month');
Route::get('Calendar/event', 'CalendarController@index');
