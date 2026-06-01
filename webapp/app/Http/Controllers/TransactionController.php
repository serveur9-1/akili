<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\TransactionRepository;
use App\Repositories\NafSousRepository;
use App\Repositories\NepSousRepository;

use App\Transaction;

use Illuminate\Support\Collection;
//use Illuminate\Database\Eloquent\Collection;

class TransactionController extends Controller
{
    protected $transactionRepository;
    protected $NafSousRepository;
    protected $NepSousRepository;
    protected $nbrPerPage = 400;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct(TransactionRepository $transactionRepository, NafSousRepository $NafSousRepository, NepSousRepository $NepSousRepository)
    {
        $this->middleware('auth');
        $this->transactionRepository = $transactionRepository;
        $this->NafSousRepository = $NafSousRepository;
        $this->NepSousRepository = $NepSousRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $transactions = $this->transactionRepository->getPaginate($this->nbrPerPage);

        return view('transaction', compact('transactions'));
    }

    public function indexNep()
    {
        $trans = 'NEP_SOUS';

        $transactions = $this->NepSousRepository->getPaginate($this->nbrPerPage, $trans);
        //dd($transactions);
        $transactionName = "NSIA Epargne Projet - BlèBlè";
		$trans = "SousBlèBlè";

        return view('transaction', compact('transactions', 'transactionName', 'trans'));
    }

    public function indexNaf()
    {
        $trans = 'NAF_SOUS';
        $transactions = $this->NafSousRepository->getPaginate($this->nbrPerPage, $trans);
        $transactionName = "NSIA Assistance Funérailles - IFOH";
		$trans = "SousIFOH";

        return view('transaction', compact('transactions', 'transactionName', 'trans'));
    }

    public function indexAutres()
    {
        $trans = 'Other';
        $transactions = $this->transactionRepository->getPaginate($this->nbrPerPage, $trans);
        $transactionName = "Autres produits NSIA Vie";

        return view('transaction', compact('transactions', 'transactionName'));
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
