<?php

namespace App\Http\Controllers;

use App\Models\Nepretrait;
use App\Repositories\NepRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

use DateTime;

class NepController extends Controller
{
    protected $transactionRepository;
    protected $nepretrait;
    protected $nbrPerPage = 400;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct(
        NepRepository $nepRepository,
        Nepretrait $nepretrait) {
        $this->middleware('auth');
        $this->transactionRepository = $nepRepository;
        $this->nepretrait = $nepretrait;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $transactions = $this->transactionRepository->getPaginate($this->nbrPerPage);

        $transactionName = "NSIA Epargne Projet - BlèBlè";

		$trans = "payBlèBlè";

        return response()->json([
            'transactions' => $transactions,
            'transactionName' => $transactionName,
            'trans' => $trans,
            'status' => true]);
    }

    public function indexSearch()
    {
        $input = Input::get('client');
        $inputDateOne = Input::get('begin');
        $inputDateTwo = Input::get('end');

        $begin = new DateTime($inputDateOne);
        $begin->format('d/m/Y');
        $end = new DateTime($inputDateTwo);
        $end->format('d/m/Y');

        if ($input != '') {
            $transactions = $this->transactionRepository->getPaginateSearch($this->nbrPerPage, $input, $begin, $end);
            //dd($transactions);
            $transactionName = "NSIA Epargne Projet - BlèBlè";

			$trans = "payBlèBlè";

            return response()->json([
                'transactions' => $transactions,
                'transactionName' => $transactionName,
                'trans' => $trans,
                'status' => true]);
        } else {

            $transactions = null;
            $transactionName = "NSIA Epargne Projet - BlèBlè";
			$trans = "payBlèBlè";

            return response()->json([
                'transactions' => $transactions,
                'transactionName' => $transactionName,
                'trans' => $trans,
                'status' => true]);
        }
    }

    public function indexRetrait()
    {
        $transactions = $this->transactionRepository->getPaginateRetrait($this->nbrPerPage);
        $nepclients = $this->transactionRepository->getNepClient();

        $transactionName = "NSIA Epargne Projet - BlèBlè";

        return response()->json([
            'transactions' => $transactions,
            'transactionName' => $transactionName,
            'nepclients' => $nepclients,
            'status' => true]);
        //return "hello world";
    }

    public function indexResiliation()
    {
        $transactions = $this->transactionRepository->getPaginateRetrait($this->nbrPerPage);
        $nepclients = $this->transactionRepository->getNepClient();
        $prestations = $this->transactionRepository->nepPrestations($this->nbrPerPage);

        $transactionName = "NSIA Epargne Projet - BlèBlè";

        return response()->json([
            'transactions' => $transactions,
            'transactionName' => $transactionName,
            'nepclients' => $nepclients,
            'prestations' => $prestations,
            'status' => true]);

    }

    public function indexResiliationSearch()
    {

        $client = Input::get('clientnep');
        $inputDateOne = Input::get('begin');
        $inputDateTwo = Input::get('end');

        $beginDate = new DateTime($inputDateOne);
        $beginDate->format('d/m/Y');
        $endDate = new DateTime($inputDateTwo);
        $endDate->format('d/m/Y');

        $transactions = $this->transactionRepository->getPaginateRetrait($this->nbrPerPage);
        $nepclients = $this->transactionRepository->getNepClient();
        $prestations = $this->transactionRepository->nepPrestationsSearch($this->nbrPerPage, $client, $beginDate, $endDate);

        $transactionName = "NSIA Epargne Projet - BlèBlè";

        return response()->json([
            'transactions' => $transactions,
            'transactionName' => $transactionName,
            'nepclients' => $nepclients,
            'prestations' => $prestations,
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
        $id_souscription = Input::get('id_souscription');
        $montant = Input::get('montant');
        $msisdn = Input::get('msisdn');
        $reference = $this->nepretrait->generateReference("NEP", "RETR", $msisdn);
        $diffdate = $this->transactionRepository->getDiffDate($id_souscription);

        if ($diffdate[0]->DIFF_DATE > 0) {
            $totalpaiement = $this->transactionRepository->getTotalBills($id_souscription);
            $totalretrait = $this->transactionRepository->getTotalRetrive($id_souscription);

            if ($totalpaiement == null) {
                $totalpaiement[0]->SOMME = 0;
                if ($totalretrait == null) {
                    $totalretrait[0]->SOMME = 0;
                }
            }

            $solde = $totalpaiement[0]->SOMME - $totalretrait[0]->SOMME;

            $halfsolde = $solde / 2;

            if ($montant <= $halfsolde) {
                $this->nepretrait->ID_SOUSCRIPTION = $id_souscription;
                $this->nepretrait->MONTANT_RETRAIT = $montant;
                $this->nepretrait->DATE_RETRAIT = Carbon::now();
                $this->nepretrait->REFERENCE_RETRAIT = $reference;

                $this->nepretrait->save();

                $transactions = $this->transactionRepository->getPaginateRetrait($this->nbrPerPage);
                $nepclients = $this->transactionRepository->getNepClient();

                $transactionName = "NSIA Epargne Projet - BlèBlè";
                $status = "Vous avez retiré un montant de " . $montant . " Fcfa";
                $statusCode = "success";


                return response()->json([
                    'transactions' => $transactions,
                    'transactionName' => $transactionName,
                    'nepclients' => $nepclients,
                    'statusCode' => $statusCode,
                    'status' => $status]);

            } else {
                $transactions = $this->transactionRepository->getPaginateRetrait($this->nbrPerPage);
                $nepclients = $this->transactionRepository->getNepClient();

                $transactionName = "NSIA Epargne Projet - BlèBlè";
                $status = "Vous devez retirer un montant inferieur ou égale à " . $halfsolde . " Fcfa";
                $statusCode = "warning";

                return response()->json([
                    'transactions' => $transactions,
                    'transactionName' => $transactionName,
                    'nepclients' => $nepclients,
                    'statusCode' => $statusCode,
                    'status' => $status]);
            }
        } else {
            $transactions = $this->transactionRepository->getPaginateRetrait($this->nbrPerPage);
            $nepclients = $this->transactionRepository->getNepClient();

            $transactionName = "NSIA Epargne Projet - BlèBlè";
            $status = "Vous ne pouvez pas racheter votre contrat avant 1 an de cotisation effective";
            $statusCode = "warning";

            return response()->json([
                'transactions' => $transactions,
                'transactionName' => $transactionName,
                'nepclients' => $nepclients,
                'statusCode' => $statusCode,
                'status' => $status]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
    public function update(Request $request)
    {
        $id_souscription = Input::get('id_souscription');
        $diffdate = $this->transactionRepository->getDiffDate($id_souscription);

        if ($diffdate[0]->DIFF_DATE > 365) {
            $nepclientsUpdate = $this->transactionRepository->updateSouscriptionEtat($id_souscription);

            $transactions = $this->transactionRepository->getPaginateRetrait($this->nbrPerPage);
            $nepclients = $this->transactionRepository->getNepClient();

            $transactionName = "NSIA Epargne Projet - BlèBlè";
            $status = "Votre contrat à bien été résilié";
            $statusCode = "success";

            return response()->json([
                'transactions' => $transactions,
                'transactionName' => $transactionName,
                'nepclients' => $nepclients,
                'statusCode' => $statusCode,
                'status' => $status]);

        } else {
            $transactions = $this->transactionRepository->getPaginateRetrait($this->nbrPerPage);
            $nepclients = $this->transactionRepository->getNepClient();

            $transactionName = "NSIA Epargne Projet - BlèBlè";
            $status = "Vous ne pouvez pas racheter votre contrat avant 1 an de cotisation effective";
            $statusCode = "warning";

            return response()->json([
                'transactions' => $transactions,
                'transactionName' => $transactionName,
                'nepclients' => $nepclients,
                'statusCode' => $statusCode,
                'status' => $status]);
        }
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
