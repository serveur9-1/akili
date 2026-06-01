<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\newTransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/auth/register', [AuthController::class, 'createUser']);
Route::post('/auth/login', [AuthController::class, 'loginUser']);
//mot de passe oublié
Route::post('/auth/forgot-password', [AuthController::class, 'resetPassword']);

Route::post('/test/admin', function(){
    return "Welcome to your AKILI Open API";
   });

//change password
Route::post('/auth/new-password', [AuthController::class, 'newPassword']);

//valide code
Route::post('/auth/valide-reset', [AuthController::class, 'forgotPasswordValidate']);

//activation de compte
Route::post('/auth/user/resend', [AuthController::class, 'resendCode']);

Route::group(['middleware' => ['auth:sanctum']], function () {

    Route::post('/uploadData', [UploadController::class, 'store']);

    Route::get('/uploadData', [UploadController::class, 'index']);

    //Info personnelle
    Route::get('me', [AuthController::class, 'me']);
    //deconnexion
    Route::post('logout', [AuthController::class, 'logout']);

    Route::post('change-password', [AuthController::class, 'changePassword']);

    // Les routes que j'ai ajouté

    // Retourne tous les éléments qui s'affiche sur le dashbord. Ceci concerne le canal client du shortcode USSD
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index']);

    // Retourne tous les éléments qui s'affiche sur le dashbord. Ceci concerne le canal distributeur/commerciaux du shortcode USSD
    Route::get('/homeDistributeur', [App\Http\Controllers\HomeController::class, 'indexDistributeur']);

    // Retourne un tableau de clients BLEBLE
    Route::get('/souscription/nep', [App\Http\Controllers\TransactionController::class, 'indexNep']);
    // Retourne le details de la souscription effectuée par ledit client sélectionné
    Route::get('/souscription/nep/{id}', [App\Http\Controllers\TransactionController::class, 'nepSouscriptionDetails']);

    // Retourne un tableau de clients IFOH
    Route::get('/souscription/naf', [App\Http\Controllers\TransactionController::class, 'indexNaf']);
    // Retourne le details de la souscription effectuée par ledit client sélectionné
    Route::get('/souscription/naf/{id}', [App\Http\Controllers\TransactionController::class, 'nafSouscriptionDetails']);

    // Retourne un tableau de clients ayant une souscription BLEBLE active
    Route::get('/paiement/nep', [App\Http\Controllers\TransactionController::class, 'paiementNep']);
    // Retourne les paiements effectués par ledit client sélectionné
    Route::get('/paiement/nep/{id}', [App\Http\Controllers\TransactionController::class, 'nepPaiementDetails']);

    // Retourne un tableau de clients ayant une souscription IFOH active
    Route::get('/paiement/naf', [App\Http\Controllers\TransactionController::class, 'paiementNaf']);
    // Retourne un tableau de clients ayant une souscription IFOH
    Route::get('/paiement/naf/{id}', [App\Http\Controllers\TransactionController::class, 'nafPaiementDetails']);

    Route::get('/prestation/nep', [App\Http\Controllers\TransactionController::class, 'resiliationNep']);
    Route::get('/resiliation/naf', [App\Http\Controllers\TransactionController::class, 'resiliationNaf']);

    // Retourne les informations sur les contrats IFOH
    Route::get('/contrat/naf', [App\Http\Controllers\TransactionController::class, 'contractIfoh']);
    Route::get('/contrat/naf/benefinconnu', [App\Http\Controllers\TransactionController::class, 'contractIfohBenefInconnu']);
    Route::get('/contrat/naf/nopayment', [App\Http\Controllers\TransactionController::class, 'contractIfohNoPayment']);
    Route::get('/contrat/naf/benefinconnu/nopayment', [App\Http\Controllers\TransactionController::class, 'contractIfohNoPaymentBenefInconnu']);

    // Retourne les informations sur les contrats BLEBLE
    Route::get('/contrat/nep', [App\Http\Controllers\TransactionController::class, 'contractBleble']);
    Route::get('/contrat/nep/benefinconnu', [App\Http\Controllers\TransactionController::class, 'contractBlebleBenefInconnu']);
    Route::get('/contrat/nep/nopayment', [App\Http\Controllers\TransactionController::class, 'contractBlebleNoPayment']);
    Route::get('/contrat/nep/benefinconnu/nopayment', [App\Http\Controllers\TransactionController::class, 'contractBlebleNoPaymentBenefInconnu']);

    // Retourne un tableau de distributeurs/commerciaux
    Route::get('/distributeurs', [App\Http\Controllers\DistributeurController::class, 'showMerchant']);
    // Change le status d'un distributeur/commercial
    Route::post('/distributeurs/changestatus', [App\Http\Controllers\DistributeurController::class, 'updateMerchantStatus']);

    //Exportation des paiements

    Route::post('/paiement/naf/customer', [newTransactionController::class, 'paiementNafCustomer']);

    Route::post('/paiement/nep/customer', [newTransactionController::class, 'paiementNepCustomer']);

    Route::post('/paiement/naf/merchant', [newTransactionController::class, 'paiementNafMerchant']);

    Route::post('/paiement/nep/merchant', [newTransactionController::class, 'paiementNepMerchant']);

    //Exportation des souscription

    Route::post('/souscription/naf/customer', [newTransactionController::class, 'sousNafCustomer']);

    Route::post('/souscription/nep/customer', [newTransactionController::class, 'sousNepCustomer']);

    Route::post('/souscription/naf/merchant', [newTransactionController::class, 'sousNafMerchant']);

    Route::post('/souscription/nep/merchant', [newTransactionController::class, 'sousNepMerchant']);

 });
