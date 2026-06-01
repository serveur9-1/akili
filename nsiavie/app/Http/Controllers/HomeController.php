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
        
        return view('home', compact(
            'nbrTransaction',
            'nbrClientNaf',
            'nbrClientNep',
            'nepTotalPay',
            'nafTotalPay',
            'nepTotalPrime',
            'nepTotalPaySum',
            'nafTotalPrime',
            'nafTotalPaySum',
            'commonClient'
            )
        );

    }

    public function indexPrime()
    {
        $pattern = "DIS";

		$nbrTransaction = Transaction::where('factures.RESPONSE_CODE','01')
										->where('factures.Date_transaction', '>=', '2018-12-05')
										->where('factures.REFERENCE', 'NOT LIKE', "%{$pattern}%")
										->count();

		// $totalRevenu = Transaction::where('factures.RESPONSE_CODE','01')
        //                             ->where('factures.Date_transaction', '>=', '2018-12-05')
        //                             ->where('factures.REFERENCE', 'NOT LIKE', "%{$pattern}%")
		// 							->sum('factures.AMOUNT');

		$nbrClientNaf = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION', '01')
										->where('naf_souscriptions.DATE_SOUSCRIPTION', '>=', '2018-12-05')
                                        ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
										->count();

		$nbrClientNep = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
										->where('nep_souscriptions.DATE_SOUSCRIPTION', '>=', '2018-12-05')
                                        ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
										->count();

        $commonClient = Nepsouscription ::join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
									->join('naf_clients', 'nep_clients.MSISDN', '=', 'naf_clients.MSISDN')
									->join('naf_souscriptions', 'naf_clients.ID_CLIENT', '=', 'naf_souscriptions.ID_CLIENT')
									->where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
									->where('naf_souscriptions.ETAT_SOUSCRIPTION', '01')
									->where('nep_souscriptions.DATE_SOUSCRIPTION', '>=', '2018-12-05')
									->where('naf_souscriptions.DATE_SOUSCRIPTION', '>=', '2018-12-05')
                                    ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
                                    ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
									->count();

        // $now = Carbon::now();
        // $begin = [
        //     "01-01", "02-01", "03-01",  "04-01", "05-01", "06-01", "07-01","08-01", "09-01", "10-01", "11-01",
        //     "12-01"];
        // $end = [
        //     "01-31", "02-29", "03-31",  "04-30", "05-31", "06-30", "07-31", "08-31", "09-30", "10-31", "11-30",
        //         "12-31"];
        // $months = [
        //     'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre',
        //     'Novembre', 'Décembre'
        // ];

        // for($i = 0; $i<12; $i++){
        //     $begin[$i] = $now->year."-".$begin[$i];
        //     $end[$i] = $now->year."-".$end[$i];
        // }

        // $nepMonthsSous = array();
        // $nafMonthsSous = array();
        // $nepMonthsPay = array();
        // $nafMonthsPay = array();

        // for($i = 0; $i<12; $i++){
        //     $nepMonthsSous[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
        //                                         ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
        //                                         ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
        //                                         ->count();
        //     $nafMonthsSous[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
        //                                         ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
        //                                         ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
        //                                         ->count();

		// 	$nepMonthsPay[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
        //                                         ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
        //                                         ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
        //                                         ->count();
        //     $nafMonthsPay[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
        //                                         ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
        //                                         ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
        //                                         ->count();

		// 	$nepMonthsPrimeSum[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
        //                                         ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
        //                                         ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
        //                                         ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');
        //     $nafMonthsPrimeSum[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
        //                                         ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
        //                                         ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
        //                                         ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');
        //     $nepMonthsPaySum[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
        //                                         ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
        //                                         ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
        //                                         ->sum('nep_paiements.MONTANT_PAIEMENT');
        //     $nafMonthsPaySum[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
        //                                         ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
        //                                         ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
        //                                         ->sum('naf_paiements.MONTANT_PAIEMENT');
        // }

		$nepTotalPay = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
										->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                        ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
                                        //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->count();

		$nafTotalPay = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
									->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
                                    //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->count();

		$nepTotalPrime = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        //->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
										->where('nep_souscriptions.DATE_SOUSCRIPTION','>=', '2018-12-05')
                                        ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
                                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

        $nepTotalPaySum = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
										->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                        ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
                                        ->sum('nep_paiements.MONTANT_PAIEMENT');

		$nafTotalPrime = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        //->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
										->where('naf_souscriptions.DATE_SOUSCRIPTION','>=', '2018-12-05')
                                        ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'NOT LIKE', "%{$pattern}%")
                                        ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

        $nafTotalPaySum = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
										->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                        ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
                                        ->sum('naf_paiements.MONTANT_PAIEMENT');

		// $nbrPayWeek = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-WEEK%')
        //                             ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->count();

		// $sumPayWeek = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-WEEK%')
        //                             ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->sum('nep_paiements.MONTANT_PAIEMENT');

		// $nbrPayMonthOne = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('nep_paiements.MONTANT_PAIEMENT', '5500')
		// 							//->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_'.$now->year.'%')
		// 							->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_2%')
        //                             ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->count();

		// $sumPayMonthOne = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('nep_paiements.MONTANT_PAIEMENT', '5500')
		// 							->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_2%')
        //                             ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->sum('nep_paiements.MONTANT_PAIEMENT');

		// $nbrPayMonthTwo = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('nep_paiements.MONTANT_PAIEMENT', '11000')
		// 							->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_2%')
        //                             ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->count();

		// $sumPayMonthTwo = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('nep_paiements.MONTANT_PAIEMENT', '11000')
		// 							->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_2%')
        //                             ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->sum('nep_paiements.MONTANT_PAIEMENT');

		// $nbrPayLibre = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH-FREE%')
        //                             ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->count();

		// $sumPayLibre = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH-FREE%')
        //                             ->where('nep_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->sum('nep_paiements.MONTANT_PAIEMENT');

		// $nbrPayMonth = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH%')
        //                             ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->count();
		// $sumPayMonth = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH%')
        //                             ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->sum('naf_paiements.MONTANT_PAIEMENT');

		// $nbrPayThreeMonth = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-3-MONTH%')
        //                             ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->count();
		// $sumPayThreeMonth = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-3-MONTH%')
        //                             ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->sum('naf_paiements.MONTANT_PAIEMENT');

		// $nbrPayYear = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-YEAR%')
        //                             ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->count();
		// $sumPayYear = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
		// 							//->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
		// 							->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
		// 							->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-YEAR%')
        //                             ->where('naf_paiements.REFERENCE_PAIEMENT', 'NOT LIKE', "%{$pattern}%")
		// 							->sum('naf_paiements.MONTANT_PAIEMENT');
        
        return view('home', compact(
            'nbrTransaction',
            // 'nbrPayWeek',
            // 'sumPayWeek',
            // 'nbrPayMonthOne',
            // 'sumPayMonthOne',
            // 'nbrPayMonthTwo',
            // 'sumPayMonthTwo',
            // 'nbrPayLibre',
            // 'sumPayLibre',
            // 'nbrPayMonth',
            // 'sumPayMonth',
            // 'nbrPayThreeMonth',
            // 'sumPayThreeMonth',
            // 'nbrPayYear',
            // 'sumPayYear',
            // 'totalRevenu',
            'nbrClientNaf',
            'nbrClientNep',
            // 'nepMonthsSous',
            // 'nafMonthsSous',
            // 'nepMonthsPay',
            // 'nafMonthsPay',
            'nepTotalPay',
            'nafTotalPay',
            'nepTotalPrime',
            'nepTotalPaySum',
            'nafTotalPrime',
            'nafTotalPaySum',
            // 'nepMonthsPrimeSum',
            // 'nafMonthsPrimeSum',
            // 'nepMonthsPaySum',
            // 'nafMonthsPaySum',
            'commonClient'
            )
        );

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

        return view('homeDistributeur', compact(
            'totalCommission',
            'nbrTransaction',
            'nbrClientNaf',
            'nbrClientNep',
            'nepTotalPay',
            'nafTotalPay',
            'nepTotalPrime',
            'nepTotalPaySum',
            'nafTotalPrime',
            'nafTotalPaySum',
            'commonClient'
            )
        );             

        
    }

    public function indexDistributeurPrime()
    {
        $pattern = "DIS";

        $totalCommission = Distributeur::sum("commission");

		$nbrTransaction = Transaction::where('factures.RESPONSE_CODE','01')
										->where('factures.Date_transaction', '>=', '2018-12-05')
										->where('factures.REFERENCE', 'LIKE', "%{$pattern}%")
										->count();

		$totalRevenu = Transaction::where('factures.RESPONSE_CODE','01')
                                    ->where('factures.Date_transaction', '>=', '2018-12-05')
                                    ->where('factures.REFERENCE', 'LIKE', "%{$pattern}%")
									->sum('factures.AMOUNT');

		$nbrClientNaf = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION', '01')
										->where('naf_souscriptions.DATE_SOUSCRIPTION', '>=', '2018-12-05')
                                        ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
										->count();

		$nbrClientNep = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
										->where('nep_souscriptions.DATE_SOUSCRIPTION', '>=', '2018-12-05')
                                        ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
										->count();

        $commonClient = Nepsouscription ::join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                                    ->join('naf_clients', 'nep_clients.MSISDN', '=', 'naf_clients.MSISDN')
                                    ->join('naf_souscriptions', 'naf_clients.ID_CLIENT', '=', 'naf_souscriptions.ID_CLIENT')
                                    ->where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
                                    ->where('naf_souscriptions.ETAT_SOUSCRIPTION', '01')
                                    ->where('nep_souscriptions.DATE_SOUSCRIPTION', '>=', '2019-09-19')
                                    ->where('naf_souscriptions.DATE_SOUSCRIPTION', '>=', '2019-09-19')
                                    ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                    ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                    ->count();$now = Carbon::now();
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

        $nepMonthsSous = array();
        $nafMonthsSous = array();
        $nepMonthsPay = array();
        $nafMonthsPay = array();

        for($i = 0; $i<12; $i++){
            $nepMonthsSous[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                                ->count();
            $nafMonthsSous[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                                ->count();

            $nepMonthsPay[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                                ->count();
            $nafMonthsPay[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                                ->count();

            $nepMonthsPrimeSum[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                                ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');
            $nafMonthsPrimeSum[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                                ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');
            $nepMonthsPaySum[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                                ->sum('nep_paiements.MONTANT_PAIEMENT');
            $nafMonthsPaySum[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                                ->sum('naf_paiements.MONTANT_PAIEMENT');
        }

        $nepTotalPay = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                        ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                        //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->count();

        $nafTotalPay = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    ->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->count();

        $nepTotalPrime = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        //->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->where('nep_souscriptions.DATE_SOUSCRIPTION','>=', '2018-12-05')
                                        ->where('nep_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

        $nepTotalPaySum = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                        ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                        ->sum('nep_paiements.MONTANT_PAIEMENT');

        $nafTotalPrime = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        //->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->where('naf_souscriptions.DATE_SOUSCRIPTION','>=', '2018-12-05')
                                        ->where('naf_souscriptions.REFERENCE_SOUSCRIPTION', 'LIKE', "%{$pattern}%")
                                        ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

        $nafTotalPaySum = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                        ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                        ->sum('naf_paiements.MONTANT_PAIEMENT');

        $nbrPayWeek = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-WEEK%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->count();

        $sumPayWeek = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-WEEK%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->sum('nep_paiements.MONTANT_PAIEMENT');

        $nbrPayMonthOne = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('nep_paiements.MONTANT_PAIEMENT', '5500')
                                    //->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_'.$now->year.'%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_2%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->count();

        $sumPayMonthOne = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('nep_paiements.MONTANT_PAIEMENT', '5500')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_2%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->sum('nep_paiements.MONTANT_PAIEMENT');

        $nbrPayMonthTwo = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('nep_paiements.MONTANT_PAIEMENT', '11000')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_2%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->count();

        $sumPayMonthTwo = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('nep_paiements.MONTANT_PAIEMENT', '11000')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH_2%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->sum('nep_paiements.MONTANT_PAIEMENT');

        $nbrPayLibre = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH-FREE%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->count();

        $sumPayLibre = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('nep_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH-FREE%')
                                    ->where('nep_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->sum('nep_paiements.MONTANT_PAIEMENT');

        $nbrPayMonth = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH%')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->count();
        $sumPayMonth = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-MONTH%')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->sum('naf_paiements.MONTANT_PAIEMENT');

        $nbrPayThreeMonth = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-3-MONTH%')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->count();
        $sumPayThreeMonth = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-3-MONTH%')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->sum('naf_paiements.MONTANT_PAIEMENT');

        $nbrPayYear = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-YEAR%')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->count();
        $sumPayYear = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                    //->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                    ->where('naf_paiements.DATE_PAIEMENT','>=', '2018-12-05')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', '%PAY-1-YEAR%')
                                    ->where('naf_paiements.REFERENCE_PAIEMENT', 'LIKE', "%{$pattern}%")
                                    ->sum('naf_paiements.MONTANT_PAIEMENT');

        return view('homeDistributeur', compact(
            'totalCommission',
            'nbrTransaction',
            'nbrPayWeek',
            'sumPayWeek',
            'nbrPayMonthOne',
            'sumPayMonthOne',
            'nbrPayMonthTwo',
            'sumPayMonthTwo',
            'nbrPayLibre',
            'sumPayLibre',
            'nbrPayMonth',
            'sumPayMonth',
            'nbrPayThreeMonth',
            'sumPayThreeMonth',
            'nbrPayYear',
            'sumPayYear',
            'totalRevenu',
            'nbrClientNaf',
            'nbrClientNep',
            'nepMonthsSous',
            'nafMonthsSous',
            'nepMonthsPay',
            'nafMonthsPay',
            'nepTotalPay',
            'nafTotalPay',
            'nepTotalPrime',
            'nepTotalPaySum',
            'nafTotalPrime',
            'nafTotalPaySum',
            'nepMonthsPrimeSum',
            'nafMonthsPrimeSum',
            'nepMonthsPaySum',
            'nafMonthsPaySum',
            'commonClient'
            )
        );             

        
    }
}
