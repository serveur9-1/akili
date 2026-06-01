<?php

namespace App\Http\Controllers;

use DateTime;
use Carbon\Carbon;

use Illuminate\Http\Request;

use App\Models\Transaction;
use App\Models\Neppaiement;
use App\Models\Nafpaiement;
use App\Models\Distributeur;
use App\Models\Nepsouscription;
use App\Models\Nafsouscription;

class HomeController extends Controller
{
    private $beginDate;
    private $endDate;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');

        $this->beginDate = date('Y-m-01', strtotime("first day of this month"));
        $this->endDate = date('Y-m-t', strtotime("last day of this month"));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $pattern = "DIS";

		$nbrTransaction = Transaction::where('factures.RESPONSE_CODE','01')
                                        ->whereBetween('factures.Date_transaction', array($this->beginDate, $this->endDate))
										->where('factures.REFERENCE', 'NOT LIKE', "%{$pattern}%")
										->count();

		$nbrClientNaf = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION', '01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                        ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
										->count();

		$nbrClientNep = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                        ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
										->count();

        $commonClient = Nepsouscription ::join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
									->join('naf_clients', 'nep_clients.MSISDN', '=', 'naf_clients.MSISDN')
									->join('naf_souscriptions', 'naf_clients.ID_CLIENT', '=', 'naf_souscriptions.ID_CLIENT')
									->where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
									->where('naf_souscriptions.ETAT_SOUSCRIPTION', '01')
                                    ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                    ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
                                    ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
									->count();

		$nepTotalPay = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                                        ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
                                        ->count();

		$nafTotalPay = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
                                    ->count();

		$nepTotalPrime = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                        ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
                                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

        $nepTotalPaySum = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                                        ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
                                        ->sum('nep_paiements.MONTANT_PAIEMENT');

		$nafTotalPrime = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                        ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
                                        ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

        $nafTotalPaySum = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                                        ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
                                        ->sum('naf_paiements.MONTANT_PAIEMENT');

        return response()->json([
            'status' => true,
            'nbrTransaction' => $nbrTransaction,
            'nbrClientNaf'=> $nbrClientNaf,
            'nbrClientNep'=> $nbrClientNep,
            'nepTotalPay'=> $nepTotalPay,
            'nafTotalPay'=> $nafTotalPay,
            'nepTotalPrime'=> $nepTotalPrime,
            'nepTotalPaySum'=> $nepTotalPaySum,
            'nafTotalPrime'=> $nafTotalPrime,
            'nafTotalPaySum'=> $nafTotalPaySum,
            'commonClient'=> $commonClient
        ]);

    }

    public function indexDistributeur()
    {
        $pattern = "DIS";

        $totalCommission = Distributeur::sum("commission");

		$nbrTransaction = Transaction::where('factures.RESPONSE_CODE','01')
                                        ->whereBetween('factures.Date_transaction', array($this->beginDate, $this->endDate))
										->where('factures.REFERENCE', 'LIKE', "%{$pattern}%")
										->count();

		$nbrClientNaf = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION', '01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                        ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
										->count();

		$nbrClientNep = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                        ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
										->count();

        $commonClient = Nepsouscription ::join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                                    ->join('naf_clients', 'nep_clients.MSISDN', '=', 'naf_clients.MSISDN')
                                    ->join('naf_souscriptions', 'naf_clients.ID_CLIENT', '=', 'naf_souscriptions.ID_CLIENT')
                                    ->where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
                                    ->where('naf_souscriptions.ETAT_SOUSCRIPTION', '01')
                                    ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                    ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                    ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                    ->count();

        $nepTotalPay = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                                        ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                        ->count();

        $nafTotalPay = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->count();

        $nepTotalPrime = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                        ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

        $nepTotalPaySum = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                        ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                        ->sum('nep_paiements.MONTANT_PAIEMENT');

        $nafTotalPrime = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                                        ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                        ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

        $nafTotalPaySum = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                                        ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                        ->sum('naf_paiements.MONTANT_PAIEMENT');


        return response()->json([
            'status' => true,
            'totalCommission' => $totalCommission,
            'nbrTransaction'=> $nbrTransaction,
            'nbrClientNaf'=> $nbrClientNaf,
            'nbrClientNep'=> $nbrClientNep,
            'nepTotalPay'=> $nepTotalPay,
            'nafTotalPay'=> $nafTotalPay,
            'nepTotalPrime'=> $nepTotalPrime,
            'nepTotalPaySum'=> $nepTotalPaySum,
            'nafTotalPrime'=> $nafTotalPrime,
            'nafTotalPaySum'=> $nafTotalPaySum,
            'commonClient'=> $commonClient
        ]);
    }
}
