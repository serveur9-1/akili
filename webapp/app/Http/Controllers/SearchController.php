<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use App\Repositories\NepRepository;
use App\Repositories\NepSousRepository;

use App\Repositories\NafRepository;
use App\Repositories\NafSousRepository;

use App\Repositories\TransactionRepository;

use App\Neppaiement;
use App\Nafpaiement;
use App\Transaction;

use DateTime;

class SearchController extends Controller
{
    protected $transactionRepository;
    protected $NafSousRepository;
    protected $NepSousRepository;
    protected $nbrPerPage = 200;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct(
        TransactionRepository $transactionRepository,
        NafSousRepository $NafRepository,
        NafSousRepository $NafSousRepository,
        NepSousRepository $NepRepository,
        NepSousRepository $NepSousRepository)
    {
        $this->middleware('auth');
        $this->transactionRepository = $transactionRepository;
        $this->NafSousRepository = $NafSousRepository;
        $this->NafRepository = $NafSousRepository;
        $this->NepRepository = $NepSousRepository;
        $this->NepSousRepository = $NepSousRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $input = Input::get('transactionName');

        // indexNafSous
        if($input == "NSIA Assistance Funérailles - IFOH"){
            $input = Input::get('client');
            $inputDateOne = Input::get('begin');
            $inputDateTwo = Input::get('end');
            $trans = 'NAF_SOUS';

            $begin = new DateTime($inputDateOne);
            $begin->format('d/m/Y');
            $end = new DateTime($inputDateTwo);
            $end->format('d/m/Y');

            //dd($begin, $end);

            if($input != ''){
                $transactions = $this->NafSousRepository->getPaginateSearchDate($this->nbrPerPage, $trans, $input, $begin, $end);
                //dd($transactions);
                $transactionName = "NSIA Assistance Funérailles - IFOH";
				
				$trans = "SousIFOH";

                return view('transaction', compact('transactions', 'transactionName', 'trans'));
            }else{

                $transactions = null;
                $transactionName = "NSIA Assistance Funérailles - IFOH";
				$trans = "SousIFOH";

                return view('transaction', compact('transactions', 'transactionName', 'trans'));
            }
        } elseif($input == "NSIA Epargne Projet - BlèBlè"){
            $input = Input::get('client');
            $inputDateOne = Input::get('begin');
            $inputDateTwo = Input::get('end');
            $trans = 'NEP_SOUS';

            $begin = new DateTime($inputDateOne);
            $begin->format('d/m/Y');
            $end = new DateTime($inputDateTwo);
            $end->format('d/m/Y');

            if($input != ''){
                $transactions = $this->NepSousRepository->getPaginateSearchDate($this->nbrPerPage, $trans, $input, $begin, $end);
                //dd($transactions);
                $transactionName = "NSIA Epargne Projet - BlèBlè";
				$trans = "SousBlèBlè";

                return view('transaction', compact('transactions', 'transactionName', 'trans'));
            }else{

                $transactions = null;
                $transactionName = "NSIA Epargne Projet - BlèBlè";
				$trans = "SousBlèBlè";

                return view('transaction', compact('transactions', 'transactionName', 'trans'));
            }
        } elseif($input == "Autres produits NSIA Vie"){
            $input = Input::get('client');
            $trans = 'Other';
            if($input != ''){

                $transactions = $this->transactionRepository->getPaginate($this->nbrPerPage, $trans);
                $transactionName = "Autres produits NSIA Vie";

                return view('transaction', compact('transactions', 'transactionName'));
            }else{

                $transactions = null;
                $transactionName = "Autres produits NSIA Vie";

                return view('transaction', compact('transactions', 'transactionName'));
            }
        }
        else{
            return redirect('/home');
        }
    }

    public function indexByDate(){
        $input = Input::get('transactionName');

        // indexNafSous
        if($input == "NSIA Assistance Funérailles - IFOH"){
            $inputOne = Input::get('begin');
            $inputTwo = Input::get('end');
            $trans = 'NAF_SOUS';
            if($input != ''){
                $transactions = $this->NafSousRepository->getPaginateSearchDate($this->nbrPerPage, $trans, $inputOne, $inputTwo);
                //dd($transactions);
                $transactionName = "NSIA Assistance Funérailles - IFOH";

                return view('transaction', compact('transactions', 'transactionName'));
            }else{

                $transactions = null;
                $transactionName = "NSIA Assistance Funérailles - IFOH";

                return view('transaction', compact('transactions', 'transactionName'));
            }
        } elseif($input == "NSIA Epargne Projet - BlèBlè"){
            $inputOne = Input::get('begin');
            $inputTwo = Input::get('end');

            $begin = new DateTime($inputOne);
            $begin->format('d/m/Y');
            $end = new DateTime($inputTwo);
            $end->format('d/m/Y');

            //dd($begin, $end);

            $trans = 'NEP_SOUS';
            if($input != ''){
                $transactions = $this->NepSousRepository->getPaginateSearchDate($this->nbrPerPage, $trans, $begin, $end);
                //dd($transactions);
                $transactionName = "NSIA Epargne Projet - BlèBlè";

                return view('transaction', compact('transactions', 'transactionName'));
            }else{

                $transactions = null;
                $transactionName = "NSIA Epargne Projet - BlèBlè";

                return view('transaction', compact('transactions', 'transactionName'));
            }
        } elseif($input == "Autres produits NSIA Vie"){
            $inputOne = Input::get('begin');
            $inputTwo = Input::get('end');
            $trans = 'Other';
            if($input != ''){

                $transactions = $this->transactionRepository->getPaginate($this->nbrPerPage, $trans);
                $transactionName = "Autres produits NSIA Vie";

                return view('transaction', compact('transactions', 'transactionName'));
            }else{

                $transactions = null;
                $transactionName = "Autres produits NSIA Vie";

                return view('transaction', compact('transactions', 'transactionName'));
            }
        }
        else{
            return redirect('/home');
        }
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
