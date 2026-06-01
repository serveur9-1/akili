<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\DistributeurRepository;
use App\Distributeur;
use App\MerchantsTransactions;
use Illuminate\Support\Facades\Input;
use Carbon\Carbon;
use DateTime;
use Excel;

class DistributeurController extends Controller
{
    protected $merchantsRepository;
    protected $nbrPerPage = 200;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct(DistributeurRepository $merchantsRepository)
    {
        $this->middleware('auth');
        $this->merchantsRepository = $merchantsRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $merchantsTransactions = $this->merchantsRepository->getPaginate($this->nbrPerPage);
        $merchantsTransctionsNep = array();
        $merchantsTransctionsNaf = array();
        $temp = 0;

        $parttenNep = "NEP_SOUS";
        $parttenNaf = "NAF_SOUS";

        foreach ($merchantsTransactions as $merchantsTransaction) {

            $merchantsTransctionsNep[$temp] = MerchantsTransactions::where("etat_transaction", "01")
                                                    ->where("reference_transaction", 'LIKE' , "%{$parttenNep}%")
                                                    ->where("id_merchant", $merchantsTransaction->id)
                                                    ->count();

            $merchantsTransctionsNaf[$temp] = MerchantsTransactions::where("etat_transaction", "01")
                                                    ->where("reference_transaction", 'LIKE' , "%{$parttenNaf}%")
                                                    ->where("id_merchant", $merchantsTransaction->id)
                                                    ->count();

            $temp++;
        }

        //dd($merchantsTransctionsNep, $merchantsTransctionsNaf, $merchantsTransactions);

        return view('distransactions', compact('merchantsTransactions','merchantsTransctionsNep', 'merchantsTransctionsNaf'));
    }

    public function indexAll()
    {
        return view('disAccueil');
    }

    public function indexAllBS()
    {
        $partten = "NEP_SOUS";
        $trans = "SOUS_BLEBLE_DIS";
        $blebleSouscriptions = $this->merchantsRepository->getPaginateAllBS($this->nbrPerPage, $partten);

        return view(
            'alldistransactions',
            compact(
                'blebleSouscriptions',
                'partten',
                'trans'
            ));
    }

    public function indexAllBP()
    {
        $partten = "NEP_PAY";
        $trans = "PAY_BLEBLE_DIS";
        $bleblePaiements = $this->merchantsRepository->getPaginateAllBP($this->nbrPerPage, $partten);

        return view(
            'alldistransactions',
             compact(
                'bleblePaiements',
                'partten',
                'trans'
            ));
    }

    public function indexAllIS()
    {
        $partten = "NAF_SOUS";
        $trans = "SOUS_IFOH_DIS";
        $ifohSouscriptions = $this->merchantsRepository->getPaginateAllIS($this->nbrPerPage, $partten);

        return view(
            'alldistransactions',
             compact(
                'ifohSouscriptions',
                'partten',
                'trans'
            ));
    }

    public function indexAllIP()
    {
        $partten = "NAF_PAY";
        $trans = "PAY_IFOH_DIS";
        $ifohPaiements = $this->merchantsRepository->getPaginateAllIP($this->nbrPerPage, $partten);

        return view(
            'alldistransactions',
             compact(
                'ifohPaiements',
                'partten',
                'trans'
            ));
    }

    public function indexSearch()
    {
        $client = Input::get('client');

        $merchantsTransactions = $this->merchantsRepository->getPaginateSearch($this->nbrPerPage, $client);
	$merchantsTransctionsNep = array();
        $merchantsTransctionsNaf = array();
        $temp = 0;

        $parttenNep = "NEP_SOUS";
        $parttenNaf = "NAF_SOUS";

        foreach ($merchantsTransactions as $merchantsTransaction) {

            $merchantsTransctionsNep[$temp] = MerchantsTransactions::where("etat_transaction", "01")
                                                    ->where("reference_transaction", 'LIKE' , "%{$parttenNep}%")
                                                    ->where("id_merchant", $merchantsTransaction->id)
                                                    ->count();

            $merchantsTransctionsNaf[$temp] = MerchantsTransactions::where("etat_transaction", "01")
                                                    ->where("reference_transaction", 'LIKE' , "%{$parttenNaf}%")
                                                    ->where("id_merchant", $merchantsTransaction->id)
                                                    ->count();

            $temp++;
        }

        return view('distransactions', compact('merchantsTransactions','merchantsTransctionsNep', 'merchantsTransctionsNaf'));
    }

    public function indexSave()
    {
        $merchants = Distributeur::orderBy('noms_prenoms', 'desc')->get();

        return view('disenregistrement', compact('merchants'));
    }

    public function merchantSearch()
    {

        $merchant = Input::get('merchant_info');

        $merchants = Distributeur::where('merchant.noms_prenoms', 'LIKE', "%{$merchant}%")
                        ->orWhere('merchant.phoneNo', 'LIKE', "%{'225'+$merchant}%")
                        ->orWhere('merchant.phoneNo', 'LIKE', "%{$merchant}%")
                        ->orderBy('noms_prenoms', 'desc')
                        ->get();

        return view('disenregistrement', compact('merchants'));
    }

    public function searchBS()
    {
        $client = Input::get('client');
        $inputDateOne = Input::get('begin');
        $inputDateTwo = Input::get('end');

        $id_merchant = Input::get('id_merchant');
        $merchant_name = Input::get('merchant_name');
        $type_merchant = Input::get('type_merchant');

        $nepSousPartten = "NEP_SOUS";
        $nafSousPartten = "NAF_SOUS";
        $nepPayPartten = "NEP_PAY";
        $nafPayPartten = "NAF_PAY";

        $begin = new DateTime($inputDateOne);
        $begin->format('d/m/Y');
        $end = new DateTime($inputDateTwo);
        $end->format('d/m/Y');

        $blebleSouscriptions = MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_souscriptions.DATE_SOUSCRIPTION',
                                    'nep_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin, $end))
                                ->where('nep_clients.LAST_NAME', 'LIKE', "%{$client}%")
                                ->orWhere('nep_clients.FIRST_NAME', 'LIKE', "%{$client}%")
                                ->orWhere('nep_clients.MSISDN', 'LIKE', "%{$client}%")
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $bleblePaiements= MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_paiements.DATE_PAIEMENT',
                                    'nep_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohSouscriptions = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_souscriptions.DATE_SOUSCRIPTION',
                                    'naf_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohPaiements = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_paiements.DATE_PAIEMENT',
                                    'naf_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        return view(
            'onedistransactions',
            compact(
                'id_merchant',
                'merchant_name',
                'type_merchant',
                'blebleSouscriptions',
                'bleblePaiements',
                'ifohSouscriptions',
                'ifohPaiements'
            ));
    }

    public function searchBP()
    {
        $client = Input::get('client');
        $inputDateOne = Input::get('begin');
        $inputDateTwo = Input::get('end');

        $id_merchant = Input::get('id_merchant');
        $merchant_name = Input::get('merchant_name');
        $type_merchant = Input::get('type_merchant');

        $nepSousPartten = "NEP_SOUS";
        $nafSousPartten = "NAF_SOUS";
        $nepPayPartten = "NEP_PAY";
        $nafPayPartten = "NAF_PAY";

        $begin = new DateTime($inputDateOne);
        $begin->format('d/m/Y');
        $end = new DateTime($inputDateTwo);
        $end->format('d/m/Y');

        $blebleSouscriptions = MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_souscriptions.DATE_SOUSCRIPTION',
                                    'nep_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $bleblePaiements= MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_paiements.DATE_PAIEMENT',
                                    'nep_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin, $end))
                                ->where('nep_clients.LAST_NAME', 'LIKE', "%{$client}%")
                                ->orWhere('nep_clients.FIRST_NAME', 'LIKE', "%{$client}%")
                                ->orWhere('nep_clients.MSISDN', 'LIKE', "%{$client}%")
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohSouscriptions = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_souscriptions.DATE_SOUSCRIPTION',
                                    'naf_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohPaiements = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_paiements.DATE_PAIEMENT',
                                    'nep_souscriptions.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();


        return view(
            'onedistransactions',
            compact(
                'id_merchant',
                'merchant_name',
                'type_merchant',
                'blebleSouscriptions',
                'bleblePaiements',
                'ifohSouscriptions',
                'ifohPaiements'
            ));
    }

    public function searchIS()
    {
        $client = Input::get('client');
        $inputDateOne = Input::get('begin');
        $inputDateTwo = Input::get('end');

        $id_merchant = Input::get('id_merchant');
        $merchant_name = Input::get('merchant_name');
        $type_merchant = Input::get('type_merchant');

        $nepSousPartten = "NEP_SOUS";
        $nafSousPartten = "NAF_SOUS";
        $nepPayPartten = "NEP_PAY";
        $nafPayPartten = "NAF_PAY";

        $begin = new DateTime($inputDateOne);
        $begin->format('d/m/Y');
        $end = new DateTime($inputDateTwo);
        $end->format('d/m/Y');

        $blebleSouscriptions = MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_souscriptions.DATE_SOUSCRIPTION',
                                    'nep_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $bleblePaiements= MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_paiements.DATE_PAIEMENT',
                                    'nep_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohSouscriptions = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_souscriptions.DATE_SOUSCRIPTION',
                                    'naf_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin, $end))
                                ->where('naf_clients.LAST_NAME', 'LIKE', "%{$client}%")
                                ->orWhere('naf_clients.FIRST_NAME', 'LIKE', "%{$client}%")
                                ->orWhere('naf_clients.MSISDN', 'LIKE', "%{$client}%")
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohPaiements = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_paiements.DATE_PAIEMENT',
                                    'naf_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        return view(
            'onedistransactions',
            compact(
                'id_merchant',
                'merchant_name',
                'type_merchant',
                'blebleSouscriptions',
                'bleblePaiements',
                'ifohSouscriptions',
                'ifohPaiements'
            ));
    }

    public function searchIP()
    {
        $client = Input::get('client');
        $inputDateOne = Input::get('begin');
        $inputDateTwo = Input::get('end');

        $id_merchant = Input::get('id_merchant');
        $merchant_name = Input::get('merchant_name');
        $type_merchant = Input::get('type_merchant');

        $nepSousPartten = "NEP_SOUS";
        $nafSousPartten = "NAF_SOUS";
        $nepPayPartten = "NEP_PAY";
        $nafPayPartten = "NAF_PAY";

        $begin = new DateTime($inputDateOne);
        $begin->format('d/m/Y');
        $end = new DateTime($inputDateTwo);
        $end->format('d/m/Y');

        $blebleSouscriptions = MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_souscriptions.DATE_SOUSCRIPTION',
                                    'nep_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $bleblePaiements= MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_paiements.DATE_PAIEMENT',
                                    'nep_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohSouscriptions = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_souscriptions.DATE_SOUSCRIPTION',
                                    'naf_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohPaiements = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_paiements.DATE_PAIEMENT',
                                    'naf_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin, $end))
                                ->where('naf_clients.LAST_NAME', 'LIKE', "%{$client}%")
                                ->orWhere('naf_clients.FIRST_NAME', 'LIKE', "%{$client}%")
                                ->orWhere('naf_clients.MSISDN', 'LIKE', "%{$client}%")
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();


        return view(
            'onedistransactions',
            compact(
                'id_merchant',
                'merchant_name',
                'type_merchant',
                'blebleSouscriptions',
                'bleblePaiements',
                'ifohSouscriptions',
                'ifohPaiements'
            ));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show()
    {
        $id_merchant = Input::get('id_merchant');
        $merchant_name = Input::get('merchant_name');
        $type_merchant = Input::get('type_merchant');

        $nepSousPartten = "NEP_SOUS";
        $nafSousPartten = "NAF_SOUS";
        $nepPayPartten = "NEP_PAY";
        $nafPayPartten = "NAF_PAY";

        $blebleSouscriptions = MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_souscriptions.DATE_SOUSCRIPTION',
                                    'nep_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $bleblePaiements= MerchantsTransactions::join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                                ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'nep_clients.LAST_NAME',
                                    'nep_clients.FIRST_NAME',
                                    'nep_clients.MSISDN',
                                    'nep_paiements.DATE_PAIEMENT',
                                    'nep_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohSouscriptions = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_souscriptions.DATE_SOUSCRIPTION',
                                    'naf_souscriptions.REFERENCE_SOUSCRIPTION'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafSousPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        $ifohPaiements = MerchantsTransactions::join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
                                ->select(
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.MSISDN',
                                    'naf_paiements.DATE_PAIEMENT',
                                    'naf_paiements.REFERENCE_PAIEMENT'
                                )
                                ->where('merchant_transactions.id_merchant', $id_merchant)
                                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafPayPartten}%")
                                ->where('merchant_transactions.etat_transaction','01')
                                ->get();

        return view(
            'onedistransactions',
            compact(
                'id_merchant',
                'merchant_name',
                'type_merchant',
                'blebleSouscriptions',
                'bleblePaiements',
                'ifohSouscriptions',
                'ifohPaiements'
            ));
    }

    public function showPerformance()
    {
        $id_merchant = Input::get('id_merchant');
        $merchant_name = Input::get('merchant_name');
        $type_merchant = Input::get('type_merchant');

        $SousPartten = "SOUS";
        $PayPartten = "PAY";

        $nepSousPartten = "NEP_SOUS";
        $nafSousPartten = "NAF_SOUS";
        $nepPayPartten = "NEP_PAY";
        $nafPayPartten = "NAF_PAY";

        $now = Carbon::now();
        $begin = [
            "01-01", "02-01", "03-01",  "04-01", "05-01", "06-01", "07-01","08-01", "09-01", "10-01", "11-01",
            "12-01"];
        $end = [
            "01-31", "02-29", "03-31",  "04-30", "05-31", "06-30", "07-31", "08-31", "09-30", "10-31", "11-30",
             "12-31"];
        $months = [
            'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre',
            'Novembre', 'Décembre'
        ];

        for($i = 0; $i<12; $i++){
            $begin[$i] = $now->year."-".$begin[$i];
            $end[$i] = $now->year."-".$end[$i];
        }

        $ca = array();
        $nbrPaiements = array();
        $nbrTransactions = array();
        $nbrSouscriptions = array();

        for($i = 0; $i<12; $i++){

            $nbrTransactions[$i] = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->whereBetween('merchant_transactions.date_transaction', array($begin[$i], $end[$i]))
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->count();

            $ca[$i] = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                            ->whereBetween('merchant_transactions.date_transaction', array($begin[$i], $end[$i]))
                            ->where('merchant_transactions.etat_transaction','01')
                            ->sum('merchant_transactions.montant_transaction');

            $nbrSouscriptions[$i] = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                        ->whereBetween('merchant_transactions.date_transaction', array($begin[$i], $end[$i]))
                                        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$SousPartten}%")
                                        ->where('merchant_transactions.etat_transaction','01')
                                        ->count();

            $nbrPaiements[$i] = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                        ->whereBetween('merchant_transactions.date_transaction', array($begin[$i], $end[$i]))
                                        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$PayPartten}%")
                                        ->where('merchant_transactions.etat_transaction','01')
                                        ->count();
        }

        $nbrTransactionsAnnuel = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->count();

        $caAnnuel = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                        ->where('merchant_transactions.etat_transaction','01')
                        ->sum('merchant_transactions.montant_transaction');

        $nbrSouscriptionsAnnuel = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$SousPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->count();

        $nbrPaiementsAnnuel = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$PayPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->count();
        //BLEBLE
        $blebleNbrSouscriptions = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepSousPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->count();

        $blebleNbrPaiements = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepPayPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->count();

        $blebleSouscriptions = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepSousPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->sum('merchant_transactions.montant_transaction');

        $bleblePaiements = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nepPayPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->sum('merchant_transactions.montant_transaction');
        //IFOH
        $ifohNbrSouscriptions = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafSousPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->count();

        $ifohNbrPaiements = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafPayPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->count();

        $ifohSouscriptions = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafSousPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->sum('merchant_transactions.montant_transaction');

        $ifohPaiements = MerchantsTransactions::where('merchant_transactions.id_merchant', $id_merchant)
                                    ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$nafPayPartten}%")
                                    ->where('merchant_transactions.etat_transaction','01')
                                    ->sum('merchant_transactions.montant_transaction');

        return view(
            'disperformances',
            compact(
                'merchant_name',
                'type_merchant',
                'nbrTransactions',
                'ca',
                'nbrSouscriptions',
                'nbrPaiements',
                'nbrTransactionsAnnuel',
                'caAnnuel',
                'nbrSouscriptionsAnnuel',
                'nbrPaiementsAnnuel',
                'months',
                'blebleNbrSouscriptions',
                'blebleNbrPaiements',
                'blebleSouscriptions',
                'bleblePaiements',
                'ifohNbrSouscriptions',
                'ifohNbrPaiements',
                'ifohSouscriptions',
                'ifohPaiements'
            ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

     public function store(Request $request)
     {
        $merchant = new Distributeur();

        $merchant->noms_prenoms = request('merchant_name');
        $merchant->phoneNo = request('merchant_phoneNumber');
        $merchant->type_merchant = request('type_merchant');
        $merchant->commission = 0;
        $merchant->id_equipe = 0;
        $merchant->status = 1;

        $merchant->save();

        session()->flash('successStored', 'Enrégistrement effectué avec succès.');

        return redirect('/distributeurs/enregistrement');
     }

    public function import(Request $request){

        //validate the xls file
        $this->validate($request, array('file' => 'required'));

        if($request->hasFile('file')){

            $uploadedFile = $request->file('file');
            $filename = time().$uploadedFile->getClientOriginalName();
            $extension = explode(".", $filename);

            if ($extension[1] == "xlsx" || $extension[1] == "xls" || $extension[1] == "csv") {

                $path = $request->file('file')->getRealPath();

                $data = Excel::load($path, function($reader){})->get();

                if(!empty($data) && $data->count()){

                    foreach ($data as $key => $value) {
                        $insert[] = [
                            'noms_prenoms' => $value->nom_prenoms,
                            'phoneNo' => $value->telephone,
                            'commission' => 0,
                            'id_equipe' => 0,
                            'type_merchant' => ($value->type_marchand === "Distributeur")? 1 : 2,
                            'status' => 1,
                            'created_at' => new DateTime(),
                            'updated_at' => new DateTime()
                        ];
                    }

                    if(!empty($insert)){

                        $insertData = Distributeur::insert($insert);

                        if ($insertData) {
                            session()->flash('success', 'Enregistrement des données effectué avec succès');
                        }else {
                            session()->flash('error', 'Une erreur s\'est produite. Veuillez recommencer s\'il vous plaît!!!');
                            return back();
                        }
                    }
                }

                return back();

            }else {
                session()->flash('error', 'Votre fichier est sous extension : '.$extension[1].'!! Veuillez choisir un fichier xlsx/xls/csv ..!!');
                return back();
            }
        }
    }

     /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $id_merchant = Input::get('id_merchant');

        Distributeur::where('id', $id_merchant)
            ->update(['status' => 0]);

        session()->flash('successUpdated', 'Opération effectuée avec succès.');

        return redirect('/distributeurs/enregistrement');
    }
}
