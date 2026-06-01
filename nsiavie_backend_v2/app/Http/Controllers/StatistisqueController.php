<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\NepSousRepository;
use App\Repositories\NafSousRepository;
use App\Models\Neppaiement;
use App\Models\Nafpaiement;
use App\Models\Nepsouscription;
use App\Models\Nafsouscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Input;
use DateTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;


class StatistisqueController extends Controller
{
	protected $nepSousRepository;
	protected $nafSousRepository;
	protected $nbrPerPage = 20;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct(NepSousRepository $nepSousRepository, NafSousRepository $nafSousRepository)
    {
        $this->middleware('auth');
		$this->nepSousRepository = $nepSousRepository;
		$this->nafSousRepository = $nafSousRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        //Nep souscriptions et renouvellements
        $transactions = $this->nepSousRepository->getPaginateNep($this->nbrPerPage);

        //Naf souscriptions et renouvellements
        $naftransactions = $this->nafSousRepository->getPaginateNaf($this->nbrPerPage);

        //Etat financier portefeuille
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

        $nepMonthsSous = array();
        $nepMonthsPay = array();
        $nepMonthsPrime = array();
        $nafMonthsSous = array();
        $nafMonthsPay = array();
        $nafMonthsPrime = array();

        for($i = 0; $i<12; $i++){
            $nepMonthsSous[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->count();
            $nafMonthsSous[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->count();
            $nepMonthsPrime[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');
            $nafMonthsPrime[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');
            $nepMonthsPay[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->sum('nep_paiements.MONTANT_PAIEMENT');
            $nafMonthsPay[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->sum('naf_paiements.MONTANT_PAIEMENT');
        }

        $nepTotalSous = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->count();
        $nepTotalPrime = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');
        $nepTotalPay = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->sum('nep_paiements.MONTANT_PAIEMENT');
        $nafTotalSous = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->count();
        $nafTotalPrime = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');
        $nafTotalPay = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->sum('naf_paiements.MONTANT_PAIEMENT');

        //Etats contrats
        $nepContratStates = $this->nepSousRepository->nepSouscriptionState($this->nbrPerPage);
        $nafContratStates = $this->nafSousRepository->nafSouscriptionState($this->nbrPerPage);

        return response()->json([
            'transactions' => $transactions,
            'naftransactions' => $naftransactions,
            'months' => $months,
            'nepMonthsSous' => $nepMonthsSous,
            'nafMonthsSous' => $nafMonthsSous,
            'nepTotalSous' => $nepTotalSous,
            'nafTotalSous' => $nafTotalSous,
            'nepMonthsPrime' => $nepMonthsPrime,
            'nafMonthsPrime' => $nafMonthsPrime,
            'nepTotalPrime' => $nepTotalPrime,

            'nafTotalPrime' => $nafTotalPrime,
            'nepMonthsPay' => $nepMonthsPay,
            'nafMonthsPay' => $nafMonthsPay,
            'nepTotalPay' => $nepTotalPay,
            'nafTotalPay' => $nafTotalPay,
            'nepContratStates' => $nepContratStates,
            'nafContratStates' => $nafContratStates,
            'status' => true]);
    }

	public function listerenouvnep(){
		//Nep souscriptions et renouvellements
        $transactions = $this->nepSousRepository->getPaginateNep($this->nbrPerPage);

		$trans = "BlèBlè";

        return response()->json(['transactions' => $transactions,'trans' => $trans,'status' => true]);
	}

	public function listerenouvnaf(){
		//Naf souscriptions et renouvellements
        $transactions = $this->nafSousRepository->getPaginateNaf($this->nbrPerPage);

		$trans = "IFOH";

        return response()->json(['transactions' => $transactions,'trans' => $trans,'status' => true]);
	}

	public function etatfinanportnep($value){

		$trans = "BlèBlè";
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
            $begin[$i] = $value."-".$begin[$i];
            $end[$i] = $value."-".$end[$i];
        }

        $nepMonthsSous = array();
        $nepMonthsRenouv = array();
        $nepMonthsPay = array();
        $nepMonthsPrime = array();

        for($i = 0; $i<12; $i++){
            $nepMonthsSous[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->count();
            $nepMonthsPrime[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');
            $nepMonthsPay[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->sum('nep_paiements.MONTANT_PAIEMENT');
			$nepMonthsRenouv[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->count();
        }

        $nepTotalSous = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->count();
        $nepTotalPrime = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');
        $nepTotalPay = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->sum('nep_paiements.MONTANT_PAIEMENT');
		$nepTotalRenouv = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->count();


        return response()->json([
            'trans' => $trans,
            'months' => $months,
            'nepMonthsSous' => $nepMonthsSous,
            'nepTotalSous' => $nepTotalSous,
            'nepMonthsPrime' => $nepMonthsPrime,
            'nepMonthsRenouv' => $nepMonthsRenouv,
            'nepTotalPrime' => $nepTotalPrime,
            'nepMonthsPay' => $nepMonthsPay,
            'nepTotalPay' => $nepTotalPay,
            'nepTotalRenouv' => $nepTotalRenouv,
            'value' => $value,
            'status' => true]);


	}

	public function etatfinanportnaf($value){
		$trans = "IFOH";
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
            $begin[$i] = $value."-".$begin[$i];
            $end[$i] = $value."-".$end[$i];
        }

        $nafMonthsSous = array();
        $nafMonthsPay = array();
        $nafMonthsPrime = array();
        $nafMonthsRenouv = array();

        for($i = 0; $i<12; $i++){

            $nafMonthsSous[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->count();

            $nafMonthsPrime[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

            $nafMonthsPay[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->sum('naf_paiements.MONTANT_PAIEMENT');

			$nafMonthsRenouv[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->count();
        }

        $nafTotalSous = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->count();
        $nafTotalPrime = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');
        $nafTotalPay = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->sum('naf_paiements.MONTANT_PAIEMENT');
		$nafTotalRenouv = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->count();

        return response()->json([
            'trans' => $trans,
            'months' => $months,
            'nafMonthsSous' => $nafMonthsSous,
            'nafTotalSous' => $nafTotalSous,
            'nafMonthsPrime' => $nafMonthsPrime,
            'nafMonthsRenouv' => $nafMonthsRenouv,
            'nafTotalPrime' => $nafTotalPrime,
            'nafMonthsPay' => $nafMonthsPay,
            'nafTotalPay' => $nafTotalPay,
            'nafTotalRenouv' => $nafTotalRenouv,
            'value' => $value,
            'status' => true]);
    }

    public function etatfinanportnepPost(){

        $trans = "BlèBlè";
        $value = Input::get('value');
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
            $begin[$i] = $value."-".$begin[$i];
            $end[$i] = $value."-".$end[$i];
        }

        $nepMonthsSous = array();
        $nepMonthsRenouv = array();
        $nepMonthsPay = array();
        $nepMonthsPrime = array();

        for($i = 0; $i<12; $i++){
            $nepMonthsSous[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->count();
            $nepMonthsPrime[$i] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');
            $nepMonthsPay[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->sum('nep_paiements.MONTANT_PAIEMENT');
			$nepMonthsRenouv[$i] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->count();
        }

        $nepTotalSous = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->count();
        $nepTotalPrime = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');
        $nepTotalPay = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->sum('nep_paiements.MONTANT_PAIEMENT');
		$nepTotalRenouv = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->count();


        return response()->json([
            'trans' => $trans,
            'months' => $months,
            'nepMonthsSous' => $nepMonthsSous,
            'nepTotalSous' => $nepTotalSous,
            'nepMonthsPrime' => $nepMonthsPrime,
            'nepMonthsRenouv' => $nepMonthsRenouv,
            'nepTotalPrime' => $nepTotalPrime,
            'nepMonthsPay' => $nepMonthsPay,
            'nepTotalPay' => $nepTotalPay,
            'nepTotalRenouv' => $nepTotalRenouv,
            'value' => $value,
            'status' => true]);
	}

	public function etatfinanportnafPost(){
        $trans = "IFOH";
        $value = Input::get('value');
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
            $begin[$i] = $value."-".$begin[$i];
            $end[$i] = $value."-".$end[$i];
        }

        $nafMonthsSous = array();
        $nafMonthsPay = array();
        $nafMonthsPrime = array();
        $nafMonthsRenouv = array();

        for($i = 0; $i<12; $i++){

            $nafMonthsSous[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->count();

            $nafMonthsPrime[$i] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[$i], $end[$i]))
                                                ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

            $nafMonthsPay[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->sum('naf_paiements.MONTANT_PAIEMENT');

			$nafMonthsRenouv[$i] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[$i], $end[$i]))
                                                ->count();
        }

        $nafTotalSous = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->count();
        $nafTotalPrime = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin[0], $end[11]))
                                        ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');
        $nafTotalPay = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->sum('naf_paiements.MONTANT_PAIEMENT');
		$nafTotalRenouv = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                                        ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin[0], $end[11]))
                                        ->count();

        return response()->json([
            'trans' => $trans,
            'months' => $months,
            'nafMonthsSous' => $nafMonthsSous,
            'nafTotalSous' => $nafTotalSous,
            'nafMonthsPrime' => $nafMonthsPrime,
            'nafMonthsRenouv' => $nafMonthsRenouv,
            'nafTotalPrime' => $nafTotalPrime,
            'nafMonthsPay' => $nafMonthsPay,
            'nafTotalPay' => $nafTotalPay,
            'nafTotalRenouv' => $nafTotalRenouv,
            'value' => $value,
            'status' => true]);
	}

    public function indexEtatcontratnep(){
        return view('etatcontratindex');
    }

    public function etatcontratnep($case){

		$littlePay = 5000;
        $trans = "BlèBlè";
        $nepContratStates = null;
        $page = Input::get("page", 1);

        if($case === "renouv"){

            $nepContratStatesCollection = Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_beneficiaires.NOM_BENEFICIAIRE, nep_beneficiaires.TELEPHONE_BENEFICIAIRE, SUM(nep_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                FROM nep_souscriptions, nep_paiements, nep_clients, nep_beneficiaires
                WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_paiements.ETAT_PAIEMENT = "01" AND nep_souscriptions.ID_SOUSCRIPTION = nep_paiements.ID_SOUSCRIPTION AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE
                GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
            ');

            $nepContratStates = new LengthAwarePaginator(
                array_slice($nepContratStatesCollection->toArray(), (($page - 1) * $this->nbrPerPage), $this->nbrPerPage),
                sizeof($nepContratStatesCollection->toArray()),
                $this->nbrPerPage,
                $page,
                ["path" => Paginator::resolveCurrentPath()]
            );

        }else if ($case === "notRenouv"){

            $nepContratStatesCollection = Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_beneficiaires.NOM_BENEFICIAIRE, nep_beneficiaires.TELEPHONE_BENEFICIAIRE, nep_souscriptions.DATE_SOUSCRIPTION
                FROM nep_souscriptions, nep_clients, nep_beneficiaires
                WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT nep_paiements.ID_SOUSCRIPTION FROM nep_paiements WHERE nep_paiements.ETAT_PAIEMENT = "01") AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE
                GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
            ');

            $nepContratStates = new LengthAwarePaginator(
                array_slice($nepContratStatesCollection->toArray(), (($page - 1) * $this->nbrPerPage), $this->nbrPerPage),
                sizeof($nepContratStatesCollection->toArray()),
                $this->nbrPerPage,
                $page,
                ["path" => Paginator::resolveCurrentPath()]
            );
        }

        return response()->json([
            'nepContratStates' => $nepContratStates,
            'trans' => $trans,
            'littlePay' => $littlePay,
            'case' => $case,
            'status' => true]);
	}

	public function etatcontratnaf(){
		$nafContratStates = $this->nafSousRepository->nafSouscriptionState($this->nbrPerPage);

		$trans = "IFOH";

        return response()->json([
            'nafContratStates' => $nafContratStates,
            'trans' => $trans,
            'status' => true]);
	}

	public function sousRenouNepSearch(){

        $client = Input::get('client');
        $inputDateOne = Input::get('begin');
        $inputDateTwo = Input::get('end');

        $beginDate = new DateTime($inputDateOne);
        $beginDate->format('d/m/Y');
        $endDate = new DateTime($inputDateTwo);
        $endDate->format('d/m/Y');

        //Nep souscriptions et renouvellements
        $transactions = $this->nepSousRepository->getPaginateNepSousRenou($this->nbrPerPage, $client, $beginDate, $endDate);

		$trans = "BlèBlè";

        return response()->json([
            'transactions' => $transactions,
            'trans' => $trans,
            'status' => true]);
    }

	public function sousRenouNafSearch(){

        $client = Input::get('clientNaf');
        $inputDateOne = Input::get('beginNaf');
        $inputDateTwo = Input::get('endNaf');

        $beginDate = new DateTime($inputDateOne);
        $beginDate->format('d/m/Y');
        $endDate = new DateTime($inputDateTwo);
        $endDate->format('d/m/Y');

        //Naf souscriptions et renouvellements
        $transactions = $this->nafSousRepository->getPaginateNafSousRenou($this->nbrPerPage, $client, $beginDate, $endDate);

        $trans = "IFOH";

        return response()->json([
            'transactions' => $transactions,
            'trans' => $trans,
            'status' => true]);


    }

	public function etatContratNepSearch(){

        $client_LN = $client_FN = $client_number = Input::get('clientnep');
        $inputDateOne = Input::get('beginep');
        $inputDateTwo = Input::get('endnep');
        $ops = Input::get('ops');
        $case = $ops;

        $beginDate = new DateTime($inputDateOne);
        $beginDate->format('d/m/Y');
        $endDate = new DateTime($inputDateTwo);
        $endDate->format('d/m/Y');

        //Etats contrats
        $littlePay = 5000;
        $trans = "BlèBlè";
        $nepContratStates = null;
        $page = Input::get("page", 1);

        if($ops === "renouv"){

            $nepContratStatesCollection = Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_beneficiaires.NOM_BENEFICIAIRE, nep_beneficiaires.TELEPHONE_BENEFICIAIRE, SUM(nep_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                FROM nep_souscriptions, nep_paiements, nep_clients, nep_beneficiaires
                WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_paiements.ETAT_PAIEMENT = "01" AND nep_souscriptions.ID_SOUSCRIPTION = nep_paiements.ID_SOUSCRIPTION AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE AND (nep_souscriptions.DATE_SOUSCRIPTION BETWEEN :beginDate AND :endDate) AND (nep_clients.MSISDN LIKE :client_number OR nep_clients.LAST_NAME LIKE :client_LN OR nep_clients.FIRST_NAME LIKE :client_FN)
                GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
            ', ['beginDate' => $beginDate, "endDate" => $endDate, "client_LN" => $client_LN, "client_FN" => $client_FN, "client_number" => $client_number]);

            $nepContratStates = new LengthAwarePaginator(
                array_slice($nepContratStatesCollection->toArray(), (($page - 1) * $this->nbrPerPage), $this->nbrPerPage),
                sizeof($nepContratStatesCollection->toArray()),
                $this->nbrPerPage,
                $page,
                ["path" => Paginator::resolveCurrentPath()]
            );

        }else if ($ops === "notRenouv"){

            $nepContratStatesCollection = Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_beneficiaires.NOM_BENEFICIAIRE, nep_beneficiaires.TELEPHONE_BENEFICIAIRE, nep_souscriptions.DATE_SOUSCRIPTION
                FROM nep_souscriptions, nep_clients, nep_beneficiaires
                WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT nep_paiements.ID_SOUSCRIPTION FROM nep_paiements WHERE nep_paiements.ETAT_PAIEMENT = "01") AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE AND (nep_souscriptions.DATE_SOUSCRIPTION BETWEEN :beginDate AND :endDate) AND (nep_clients.MSISDN LIKE :client_number OR nep_clients.LAST_NAME LIKE :client_LN OR nep_clients.FIRST_NAME LIKE :client_FN)
                GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
            ', ['beginDate' => $beginDate, "endDate" => $endDate, "client_LN" => $client_LN, "client_FN" => $client_FN, "client_number" => $client_number]);

            $nepContratStates = new LengthAwarePaginator(
                array_slice($nepContratStatesCollection->toArray(), (($page - 1) * $this->nbrPerPage), $this->nbrPerPage),
                sizeof($nepContratStatesCollection->toArray()),
                $this->nbrPerPage,
                $page,
                ["path" => Paginator::resolveCurrentPath()]
            );
        }

        return response()->json([
            'nepContratStates' => $nepContratStates,
            'trans' => $trans,
            'littlePay' => $littlePay,
            'case' => $case,
            'status' => true]);
    }

	public function etatContratNafSearch(){

        $client = Input::get('nafClient');
        $inputDateOne = Input::get('nafBegin');
        $inputDateTwo = Input::get('nafEnd');

        $beginDate = new DateTime($inputDateOne);
        $beginDate->format('d/m/Y');
        $endDate = new DateTime($inputDateTwo);
        $endDate->format('d/m/Y');

        $nafContratStates = $this->nafSousRepository->nafSouscriptionStateSearch($this->nbrPerPage, $client, $beginDate, $endDate);

        $trans = "IFOH";

        return response()->json([
            'nafContratStates' => $nafContratStates,
            'trans' => $trans,
            'status' => true]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        $id_souscription = Input::get('id_souscription');
        $client = Input::get('client');
        $operation = Input::get('operation');
        if($operation == "NEP"){
            $paiements = Neppaiement::where("ID_SOUSCRIPTION",$id_souscription)
									->where("ETAT_PAIEMENT","01")
									->get();
        }else{
            $paiements = Nafpaiement::where("ID_SOUSCRIPTION",$id_souscription)
									->where("ETAT_PAIEMENT","01")
									->get();
        }

        return response()->json([
            'paiements' => $paiements,
            'client' => $client,
            'status' => true]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
