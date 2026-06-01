<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use App\Repositories\NafRepository;

use App\Models\Nafpaiement;
use DateTime;

class NafController extends Controller
{
    protected $transactionRepository;
    protected $nbrPerPage = 200;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct(NafRepository $nafRepository)
    {
        $this->middleware('auth');
        $this->transactionRepository = $nafRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $transactions = $this->transactionRepository->getPaginate($this->nbrPerPage);

        $transactionName = "NSIA Assistance Funérailles - IFOH";

		$trans = "payIFOH";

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

        if($input != ''){
            $transactions = $this->transactionRepository->getPaginateSearch($this->nbrPerPage, $input, $begin, $end);
            //dd($transactions);
            $transactionName = "NSIA Assistance Funérailles - IFOH";

			$trans = "payIFOH";

            return response()->json([
                'transactions' => $transactions,
                'transactionName' => $transactionName,
                'nepclients' => $nepclients,
                'statusCode' => $statusCode,
                'status' => true]);
        }else{

            $transactions = null;
            $transactionName = "NSIA Assistance Funérailles - IFOH";

			$trans = "payIFOH";

            return response()->json([
                'transactions' => $transactions,
                'transactionName' => $transactionName,
                'nepclients' => $nepclients,
                'statusCode' => $statusCode,
                'status' => true]);
        }
    }

    public function indexResiliation()
    {
		$nafclients = $this->transactionRepository->getNafClient();
        $Nafprestations = $this->transactionRepository->nafPrestations($this->nbrPerPage);

        $transactionName = "NSIA Assistance Funérailles - IFOH";
        $trans = "ResiliationIFOH";

        return response()->json([
            'transactionName' => $transactionName,
            'nafclients' => $nafclients,
            'Nafprestations' => $Nafprestations,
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

        if($diffdate[0]->DIFF_DATE > 365){
            $nafclientsUpdate = $this->transactionRepository->updateSouscriptionEtat($id_souscription);

            $nafclients = $this->transactionRepository->getNafClient();

            $transactionName = "NSIA Assistance Funérailles - IFOH";
            $status = "Votre contrat à bien été résilié";
            $statusCode ="success";

            return response()->json([
                'transactionName' => $transactionName,
                'nafclients' => $nafclients,
                'statusCode' => $statusCode,
                'status' => $status]);

        } else{
            $nafclients = $this->transactionRepository->getNafClient();

            $transactionName = "NSIA Assistance Funérailles - IFOH";
            $status = "Vous ne pouvez pas racheter votre contrat avant 1 an de cotisation effective";
            $statusCode ="warning";


            return response()->json([
                'transactionName' => $transactionName,
                'nafclients' => $nafclients,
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
