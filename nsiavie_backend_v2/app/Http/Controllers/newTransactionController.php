<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
use App\Models\MerchantsTransactions;
use App\Models\Nepclient;
use App\Models\Nafclient;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Neppaiement;
use App\Models\Nafpaiement;
use App\Models\Transaction;

use App\Models\Nepsouscription;
use App\Models\Nafsouscription;

use App\Models\Nepretrait;

class newTransactionController extends Controller
{
    protected $nbrPerPage = 50;
    protected $urlname;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');

        //Current URL
        $this->urlname = URL::current();
    }

    public function paiementNafCustomer(Request $request)
    {
        $data = $request->all();
        $validateUser = Validator::make($data,
        [
            'begin' => 'required|string',
            'end' => 'required|string',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()
            ], 401);
        }

        $souscriptions = Nafpaiement::join('naf_souscriptions', 'naf_paiements.ID_SOUSCRIPTION', '=', 'naf_souscriptions.ID_SOUSCRIPTION')
        ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
        ->select(
            'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
            'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
            'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
            'naf_paiements.REFERENCE_PAIEMENT',
            'naf_paiements.MONTANT_PAIEMENT',
            'naf_paiements.DATE_PAIEMENT'
        )
        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($data['begin'], $data['end']))
        ->where('ETAT_PAIEMENT', '01')
        ->orderBy('naf_paiements.DATE_PAIEMENT', 'desc')
        ->get();

        return response()->json(['status' => true, 'renouvellements' => $souscriptions ]);
    }

    public function paiementNepCustomer(Request $request)
    {
        $data = $request->all();
        $validateUser = Validator::make($data,
        [
            'begin' => 'required|string',
            'end' => 'required|string',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()
            ], 401);
        }

        $souscriptions = Neppaiement::join('nep_souscriptions', 'nep_paiements.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
        ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
        ->select(
            'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
            'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
            'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
            'nep_paiements.REFERENCE_PAIEMENT',
            'nep_paiements.MONTANT_PAIEMENT',
            'nep_paiements.DATE_PAIEMENT')
        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($data['begin'], $data['end']))
        ->where('ETAT_PAIEMENT', '01')
        ->orderBy('nep_paiements.DATE_PAIEMENT', 'desc')
        ->get();

        return response()->json(['status' => true, 'renouvellements' => $souscriptions ]);
    }

    public function paiementNepMerchant(Request $request)
    {
        $data = $request->all();
        $validateUser = Validator::make($data,
        [
            'begin' => 'required|string',
            'end' => 'required|string',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()
            ], 401);
        }

        $partten = "NEP_PAY";

        $souscriptions = MerchantsTransactions::join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
        ->join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
        ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
        ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
        ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
        ->select(
            'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
            'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
            DB::raw('
                (CASE WHEN (commission.produit = "BLEBLE" AND commission.type_transaction = "paiement" AND commission.type_merchant = "2") THEN "0" ELSE "0" END) as COMMISSIONS
            '),
            'type_merchant.libelle as TYPES',
            'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
            'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
            'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
            'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
            'nep_paiements.DATE_PAIEMENT'
        )
        ->where('commission.produit', 'BLEBLE')
        ->where('commission.type_transaction', 'paiement')
        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($data['begin'], $data['end']))
        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
        ->where('merchant_transactions.etat_transaction','01')
        ->get();

        return response()->json(['status' => true, 'renouvellements' => $souscriptions ]);
    }

    public function paiementNafMerchant(Request $request)
    {
        $data = $request->all();
        $validateUser = Validator::make($data,
        [
            'begin' => 'required|string',
            'end' => 'required|string',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()
            ], 401);
        }
        $partten = "NAF_PAY";

        $souscriptions = MerchantsTransactions::join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
        ->join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
        ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
        ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
        ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
        ->select(
            'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
            'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
            DB::raw('
                (CASE WHEN (commission.produit = "IFOH" AND commission.type_transaction = "paiement" AND commission.type_merchant = "2") THEN "0" ELSE "0" END) as COMMISSIONS
            '),
            'type_merchant.libelle as TYPES',
            'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
            'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
            'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
            'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
            'naf_paiements.DATE_PAIEMENT'
        )
        ->where('commission.produit', 'IFOH')
        ->where('commission.type_transaction', 'paiement')
        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($data['begin'], $data['end']))
        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
        ->where('merchant_transactions.etat_transaction','01')
        ->get();

        return response()->json(['status' => true, 'renouvellements' => $souscriptions ]);
    }



    public function sousNafCustomer(Request $request)
    {
        $data = $request->all();
        $validateUser = Validator::make($data,
        [
            'begin' => 'required|string',
            'end' => 'required|string',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()
            ], 401);
        }

        $trans = 'NAF_SOUS';

        $souscriptions = Transaction::join('naf_souscriptions', 'factures.REFERENCE', '=', 'naf_souscriptions.REFERENCE_SOUSCRIPTION')
        ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
        ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
        ->select(
            'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
            'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
            'naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
            'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
            'naf_beneficiaires.NOM_BENEFICIAIRE',
            'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
            'naf_beneficiaires.TYPE_BENEFICIAIRE',
            'factures.REFERENCE',
            'factures.AMOUNT as MONTANT_SOUSCRIPTION',
            'factures.Date_transaction as DATE_SOUSCRIPTION'
            )
        ->whereBetween('factures.Date_transaction', array($data['begin'], $data['end']))
        ->where('REFERENCE', 'LIKE', "%{$trans}%")
        ->where('RESPONSE_CODE', '01')
        ->orderBy('factures.Date_transaction', 'desc')
        ->get();

        return response()->json(['status' => true, 'souscriptions' => $souscriptions ]);
    }

    public function sousNepCustomer(Request $request)
    {
        $data = $request->all();
        $validateUser = Validator::make($data,
        [
            'begin' => 'required|string',
            'end' => 'required|string',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()
            ], 401);
        }

        $trans = 'NEP_SOUS';

        $souscriptions = Transaction::join('nep_souscriptions', 'factures.REFERENCE', '=', 'nep_souscriptions.REFERENCE_SOUSCRIPTION')
        ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
        ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
        ->select(
            'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
            'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
            'nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
            'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
            'nep_beneficiaires.NOM_BENEFICIAIRE',
            'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
            'factures.REFERENCE as REFERENCE',
            'factures.AMOUNT as MONTANT_SOUSCRIPTION',
            'factures.Date_transaction as DATE_SOUSCRIPTION'
            )
        ->whereBetween('factures.Date_transaction', array($data['begin'], $data['end']))
        ->where('REFERENCE', 'LIKE', "%{$trans}%")
        ->where('RESPONSE_CODE', '01')
        ->orderBy('factures.Date_transaction', 'desc')
        ->get();

        return response()->json(['status' => true, 'souscriptions' => $souscriptions ]);
    }

    public function sousNepMerchant(Request $request)
    {
        $data = $request->all();
        $validateUser = Validator::make($data,
        [
            'begin' => 'required|string',
            'end' => 'required|string',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()
            ], 401);
        }

        $partten = "NEP_SOUS";

        $souscriptions = MerchantsTransactions::leftJoin('nep_bonus', 'merchant_transactions.id', '=', 'nep_bonus.id_merchant_transaction')
        ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
        ->join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
        ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
        ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
        ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
        ->select(
            'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
            'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
            DB::raw('
                (CASE WHEN nep_souscriptions.DATE_SOUSCRIPTION <= "2020-09-02" THEN (CASE WHEN (commission.produit = "BLEBLE" AND commission.type_transaction = "souscription" AND commission.type_merchant = "2") THEN "2000" ELSE "500" END) ELSE 1500 END) as COMMISSIONS
            '),
            'nep_bonus.montant as BONUS',
            'type_merchant.libelle as TYPES',
            'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
            'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
            'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
            'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
            'nep_souscriptions.DATE_SOUSCRIPTION'
        )
        ->where('commission.produit', 'BLEBLE')
        ->where('commission.type_transaction', 'souscription')
        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($data['begin'], $data['end']))
        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
        ->where('merchant_transactions.etat_transaction','01')
        ->orderBy('merchant.noms_prenoms', 'asc')
        ->get();

        return response()->json(['status' => true, 'souscriptions' => $souscriptions ]);
    }

    public function sousNafMerchant(Request $request)
    {
        $data = $request->all();
        $validateUser = Validator::make($data,
        [
            'begin' => 'required|string',
            'end' => 'required|string',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()
            ], 401);
        }
        $partten = "NAF_SOUS";

        $souscriptions = MerchantsTransactions::leftJoin('naf_bonus', 'merchant_transactions.id', '=', 'naf_bonus.id_merchant_transaction')
        ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
        ->join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
        ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
        ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
        ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
        ->select(
            'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
            'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
            DB::raw('
                (CASE WHEN naf_souscriptions.DATE_SOUSCRIPTION <= "2020-09-02" THEN (CASE WHEN (commission.produit = "IFOH" AND commission.type_transaction = "souscription" AND commission.type_merchant = "2") THEN "700" ELSE "500" END) ELSE 1000 END) as COMMISSIONS
            '),
            DB::raw('
                (CASE WHEN naf_bonus.montant = "" THEN 0 ELSE naf_bonus.montant END) as BONUS
            '),
            'type_merchant.libelle as TYPES',
            'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
            'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
            'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
            'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
            'naf_souscriptions.DATE_SOUSCRIPTION'
        )
        ->where('commission.produit', 'IFOH')
        ->where('commission.type_transaction', 'souscription')
        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($data['begin'], $data['end']))
        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
        ->where('merchant_transactions.etat_transaction','01')
        ->orderBy('merchant.noms_prenoms', 'asc')
        ->get();

        return response()->json(['status' => true, 'souscriptions' => $souscriptions ]);
    }
}
