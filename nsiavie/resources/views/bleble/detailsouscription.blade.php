@extends('layouts.auth')

@section('blebleSouscription')
bg-gradient-success
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-md-12 mb-lg-0 mb-4">
                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="title">DETAILS DE LA SOUSCRIPTION</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm"> <strong>NOM BENEFICIAIRE</strong> </div>
                                    <div class="col-sm">{{ $transaction->nom_beneficiaire }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>TELEPHONE BENEFICIAIRE</strong> </div>
                                    <div class="col-sm">{{ $transaction->telephone_beneficiaire }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>MONTANT SOUSCRIPTION</strong> </div>
                                    <div class="col-sm">{{ $transaction->montant_souscription }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>DATE SOUSCRIPTION</strong> </div>
                                    <div class="col-sm">{{ $transaction->date_souscription }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>REFERENCE SOUSCRIPTION</strong> </div>
                                    <div class="col-sm">{{ $transaction->reference_souscription }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection