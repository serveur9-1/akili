<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/unauthorized', function(){
	return view('unauthorized');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/homeDistributeur', [App\Http\Controllers\HomeController::class, 'indexDistributeur'])->name('homeDistributeur');

Route::get('/souscription/nep', [App\Http\Controllers\TransactionController::class, 'indexNep'])->name('blebleSouscription');
Route::get('/souscription/nep/{id}', [App\Http\Controllers\TransactionController::class, 'nepSouscriptionDetails']);

Route::get('/souscription/naf', [App\Http\Controllers\TransactionController::class, 'indexNaf'])->name('ifohSouscription');
Route::get('/souscription/naf/{id}', [App\Http\Controllers\TransactionController::class, 'nafSouscriptionDetails']);

Route::get('/paiement/nep', [App\Http\Controllers\TransactionController::class, 'paiementNep'])->name('bleblePaiement');
Route::get('/paiement/nep/{id}', [App\Http\Controllers\TransactionController::class, 'nepPaiementDetails'])->name('blebleDetailsPaiement');

Route::get('/paiement/naf', [App\Http\Controllers\TransactionController::class, 'paiementNaf'])->name('ifohPaiement');
Route::get('/paiement/naf/{id}', [App\Http\Controllers\TransactionController::class, 'nafPaiementDetails'])->name('ifohDetailsPaiement');

Route::get('/prestation/nep', [App\Http\Controllers\TransactionController::class, 'resiliationNep'])->name('bleblePrestation');
Route::get('/resiliation/naf', [App\Http\Controllers\TransactionController::class, 'resiliationNaf'])->name('ifohResiliation');

Route::get('/contrat/naf', [App\Http\Controllers\TransactionController::class, 'contractIfoh'])->name('ifohContrat');
Route::get('/contrat/naf/benefinconnu', [App\Http\Controllers\TransactionController::class, 'contractIfohBenefInconnu'])->name('ifohContratBenefInconnu');
Route::get('/contrat/naf/nopayment', [App\Http\Controllers\TransactionController::class, 'contractIfohNoPayment'])->name('ifohContratNoPayment');
Route::get('/contrat/naf/benefinconnu/nopayment', [App\Http\Controllers\TransactionController::class, 'contractIfohNoPaymentBenefInconnu'])->name('ifohContratNoPaymentBenefInconnu');

Route::get('/contrat/nep', [App\Http\Controllers\TransactionController::class, 'contractBleble'])->name('blebleContrat');
Route::get('/contrat/nep/benefinconnu', [App\Http\Controllers\TransactionController::class, 'contractBlebleBenefInconnu'])->name('blebleContratBenefInconnu');
Route::get('/contrat/nep/nopayment', [App\Http\Controllers\TransactionController::class, 'contractBlebleNoPayment'])->name('blebleContratNoPayment');
Route::get('/contrat/nep/benefinconnu/nopayment', [App\Http\Controllers\TransactionController::class, 'contractBlebleNoPaymentBenefInconnu'])->name('blebleContratNoPaymentBenefInconnu');

Route::get('/distributeurs/enregistrement', [App\Http\Controllers\DistributeurController::class, 'addMerchant'])->name('addMerchant');
Route::post('/distributeurs/modification', [App\Http\Controllers\DistributeurController::class, 'updateMerchant'])->name('updateMerchants');

Route::get('/comingsoon', function(){
	return view('comingsoon');
});

Route::post('/transaction/excel-file/form', [App\Http\Controllers\ExportFileController::class, 'exportExcelFile'])->name('excel-file-form');