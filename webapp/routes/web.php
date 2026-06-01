<?php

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

Route::get('/', function () {
    return redirect()->guest('login');
});

Route::get('/unauthorized', function(){
	return view('unauthorized');
});

Auth::routes();


//Route::group(['middleware' => 'ip'], function(){
    // Registration Routes...
	Route::get('/password/reset','Auth\LoginController@resetpassword')->name('resetPassword');
	Route::post('/password/reset','Auth\LoginController@updatepassword')->name('passwordUpdate');
	Route::get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
	Route::post('register', 'Auth\RegisterController@register');

    Route::get('/transaction', 'TransactionController@index')->name('trans');
//});

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/homeDistributeur', 'HomeController@indexDistributeur')->name('homeDistributeur');

Route::get('/resiliation/nep', 'NepController@indexResiliation');
Route::post('/resilNepSous', 'NepController@update')->name('resilNepSous');
Route::post('/resiliation/nep/search','NepController@indexResiliationSearch')->name('nepresiliation');

Route::get('/resiliation/naf', 'NafController@indexResiliation');
Route::post('/resilNafSous', 'NafController@update')->name('resilNafSous');
Route::post('/resiliationTempNaf', 'NafController@indexResiliation')->name('nafresiliation');

Route::get('/resiliation/autresProduits', function(){
	return view('comingsoon');
});

Route::group(['middleware' => 'admin'], function(){

	Route::get('/statistiques', 'StatistisqueController@index')->name('statistique');
	//Souscriptions & Renouvellements
	Route::get('/statistiques/listerenouv/nep','StatistisqueController@listerenouvnep')->name('listeRenouvNep');
	Route::get('/statistiques/listerenouv/naf','StatistisqueController@listerenouvnaf')->name('listeRenouvNaf');
	//Etats financiers
	Route::get('/statistiques/etatfinanport/nep/{value}','StatistisqueController@etatfinanportnep')->name('etatFinanPortNep');
    Route::get('/statistiques/etatfinanport/naf/{value}','StatistisqueController@etatfinanportnaf')->name('etatFinanPortNaf');

    Route::post('/statistiques/etatfinanport/nep/','StatistisqueController@etatfinanportnepPost')->name('etatFinanPortNepPost');
    Route::post('/statistiques/etatfinanport/naf/','StatistisqueController@etatfinanportnafPost')->name('etatFinanPortNafPost');

	//Etats contrats
	Route::get('/statistiques/etatcontrat/nep','StatistisqueController@indexEtatcontratnep')->name('indexEtatContratNep');
	Route::get('/statistiques/etatcontrat/nep/{case}','StatistisqueController@etatcontratnep')->name('etatContratNep');
	Route::get('/statistiques/etatcontrat/naf','StatistisqueController@etatcontratnaf')->name('etatContratNaf');

	Route::post('/statistiques/getownerpayment', 'StatistisqueController@show')->name('getOwnerPayment');

	//Search in Souscriptions & Renouvellements
	Route::post('/statistiques/Sous/Renouv/nep', 'StatistisqueController@sousRenouNepSearch')->name('sousRenouNepSearch');
	Route::post('/statistiques/Sous/Renouv/naf', 'StatistisqueController@sousRenouNafSearch')->name('sousRenouNafSearch');

	//Search in Etats contrats
	Route::post('/statistiques/Etats/Contrats/nep/', 'StatistisqueController@etatContratNepSearch')->name('etatContratNepSearch');
	Route::post('/statistiques/Etats/Contrats/naf', 'StatistisqueController@etatContratNafSearch')->name('etatContratNafSearch');

	Route::get('/uploadData', 'UploadController@index')->name('uploadData');
	Route::post('/uploadData', 'UploadController@store');

    //Distributeurs
    Route::get('/distributeurs/transactions', 'DistributeurController@index')->name('merchantsList');
    Route::get('/distributeurs/transactions/all', 'DistributeurController@indexAll')->name('merchantsListAll');
    Route::get('/distributeurs/transactions/all/BS', 'DistributeurController@indexAllBS')->name('merchantsListAllBS');
    Route::get('/distributeurs/transactions/all/BP', 'DistributeurController@indexAllBP')->name('merchantsListAllBP');
    Route::get('/distributeurs/transactions/all/IS', 'DistributeurController@indexAllIS')->name('merchantsListAllIS');
    Route::get('/distributeurs/transactions/all/IP', 'DistributeurController@indexAllIP')->name('merchantsListAllIP');
    Route::post('/distributeurs/transactions/search', 'DistributeurController@indexSearch')->name('merchantsListSearch');

    Route::post('/distributeurs/transactions/performances', 'DistributeurController@showPerformance')->name('merchantsPerformance');

    Route::post('/distributeurs/transactions/liste', 'DistributeurController@show')->name('merchantsTransactionsList');
    Route::post('/distributeurs/transactions/liste/searchBS', 'DistributeurController@searchBS')->name('merchantsTransactionsListSearchBS');
    Route::post('/distributeurs/transactions/liste/searchBP', 'DistributeurController@searchBP')->name('merchantsTransactionsListSearchBP');
    Route::post('/distributeurs/transactions/liste/searchIS', 'DistributeurController@searchIS')->name('merchantsTransactionsListSearchIS');
    Route::post('/distributeurs/transactions/liste/searchIP', 'DistributeurController@searchIP')->name('merchantsTransactionsListSearchIP');

    Route::get('/distributeurs/enregistrement', 'DistributeurController@indexSave');
    Route::post('/distributeurs/enregistrement', 'DistributeurController@import')->name('storeMerchants');
    Route::post('/distributeurs/modification', 'DistributeurController@update')->name('updateMerchants');
    Route::post('/distributeurs/enregistrement/search', 'DistributeurController@merchantSearch')->name('merchantsSearch');

    //MQash
    Route::get('/mqash', 'ExportFileController@index')->name('mqash');
    Route::post('/mqash', 'ExportFileController@exportExcelMqashSubsRev')->name('mqashPost');
	Route::post('/mqash/graphes', 'ExportFileController@exportExcelGraphes')->name('mqashPostGraphes');
	Route::post('/mqash/monthgraphes', 'ExportFileController@exportExcelGraphesForMonth')->name('mqashPostMonthGraphes');
});


Route::get('/transaction/nep', 'TransactionController@indexNep');
Route::get('/transaction/naf', 'TransactionController@indexNaf');
Route::get('/transaction/excel-file/{type}/{ops}', 'ExportFileController@exportExcelFileGet')->name('excel-file');
Route::post('/transaction/excel-file/form', 'ExportFileController@exportExcelFile')->name('excel-file-form');

Route::get('/transaction/autresProduits', function(){
	return view('comingsoon');
});

Route::get('/paiement/naf', 'NafController@index');
Route::post('/searchByName/paiement/naf', 'NafController@indexSearch')->name('searchByNameNaf');

Route::get('/paiement/nep', 'NepController@index');
Route::post('/searchByName/paiement/nep', 'NepController@indexSearch')->name('searchByNameNep');

Route::get('/paiement/autresProduits', function(){
    return view('comingsoon');
});

//Route::get('/retrait/nep', 'NepController@indexRetrait');
//Route::post('/storeNewRetrait', 'NepController@store')->name('storeRetrait');

Route::post('/searchByName/transactions', 'SearchController@index')->name('searchByName');// Contains date search algorithms
//Route::post('/searchByDate/transactions', 'SearchController@indexByDate')->name('searchByDate'); searchByNameNaf

