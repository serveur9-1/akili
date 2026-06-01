@extends('layouts.auth')

@section('blebleRenouvellement')
bg-gradient-success
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
@endsection

@section('datatableScript')
    <script>
        $(function() {

            var table = $('#paiements').DataTable({
                orderCellsTop: false,
                fixedHeader: true,
                "searching": true,
                orderable: false,
                processing: true,
                serverSide: true,
                "destroy": true,
                ajax: {
                    type: "GET",
                    url: "/paiement/nep/" + {!! json_encode($id) !!}
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, "targets": 0},
                    {data: 'reference_paiement', name: 'reference_paiement'},
                    {data: 'montant_paiement', name: 'montant_paiement'},
                    {data: 'date_paiement', name: 'date_paiement'}
                ],
                "language": {
                    "processing": "Chargement ...",
                    "lengthMenu": "Affichage  _MENU_",
                    "zeroRecords": "Aucun élément retrouvé pour cette recherche",
                    "emptyTable": "Aucune donnée enregistré pour l'instant",
                    "info": "Page _PAGE_ / _PAGES_",
                    "infoEmpty": "Page 0 / 0",
                    "infoFiltered": "- _TOTAL_ éléments (sur _MAX_ éléments)",
                    "search": "Recherche: ",
                    "paginate": {
                        "first": "Début",
                        "last": "Fin",
                        "next": ">>",
                        "previous": "<<"
                    },
                },
            });
        });
    </script>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-md-12 mb-lg-0 mb-4">
                        <div class="card mt-4">
                            <div class="card-header">DETAILS DU CONTRAT</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm"> <strong>NOM SOUSCRIPTEUR</strong> </div>
                                    <div class="col-sm">{{ $contrat[0]->lastname ." ".$contrat[0]->firstname }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>NUMERO DE TELEPHONE SOUSCRIPTEUR</strong> </div>
                                    <div class="col-sm">{{ $contrat[0]->telephone }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>NOM BENEFICIAIRE</strong> </div>
                                    <div class="col-sm">{{ $contrat[0]->benefname }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>NUMERO DE TELEPHONE BENEFICIAIRE</strong> </div>
                                    <div class="col-sm">{{ $contrat[0]->beneftelephone }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>TOTAL RENOUVELLEMENT A DATE</strong> </div>
                                    <div class="col-sm">{{ $contrat[0]->totalpaiement }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>NBR JOUR SOUSCRIPTION</strong> </div>
                                    <div class="col-sm">{{ $contrat[0]->nbrjrpaiement }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-sm"> <strong>ETAT CONTRAT</strong> </div>
                                    <div class="col-sm"> <strong style="color:red">{{ $contrat[0]->etatcontrat }}</strong></div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="title">LISTE DES RENOUVELLEMENTS</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table align-items-center mb-0" id="paiements">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Reference Renouvellement</th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Montant Renouvellement</th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date Renouvellement</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection