@extends('layouts.auth')

@section('blebleContract')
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
            var table = $('#contratspe').DataTable({
                orderCellsTop: false,
                fixedHeader: true,
                "searching": true,
                orderable: false,
                processing: true,
                serverSide: true,
                "destroy": true,
                ajax: "{{ route('blebleContrat') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, "targets": 0},
                    {data: 'fullname_souscripteur', name: 'fullname_souscripteur'},
                    {data: 'telephone_souscripteur', name: 'telephone_souscripteur'},
                    {data: 'date_naissance_souscripteur', name: 'date_naissance_souscripteur'},
                    {data: 'fullname_beneficiaire', name: 'fullname_beneficiaire'},
                    {data: 'telephone_beneficiaire', name: 'telephone_beneficiaire'},
                    {data: 'total_renouvellement', name: 'total_renouvellement'},
                    {data: 'date_souscription', name: 'date_souscription'},
                    {data: 'nbr_jour_souscription', name: 'nbr_jour_souscription'},
                    {data: 'etat_contrat_plus', name: 'etat_contrat_plus'},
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

            var table_benef_inconnu = $('#contratspebenefinconnu').DataTable({
                orderCellsTop: false,
                fixedHeader: true,
                "searching": true,
                orderable: false,
                processing: true,
                serverSide: true,
                "destroy": true,
                ajax: "{{ route('blebleContratBenefInconnu') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, "targets": 0},
                    {data: 'fullname_souscripteur', name: 'fullname_souscripteur'},
                    {data: 'telephone_souscripteur', name: 'telephone_souscripteur'},
                    {data: 'date_naissance_souscripteur', name: 'date_naissance_souscripteur'},
                    {data: 'total_renouvellement', name: 'total_renouvellement'},
                    {data: 'date_souscription', name: 'date_souscription'},
                    {data: 'nbr_jour_souscription', name: 'nbr_jour_souscription'},
                    {data: 'etat_contrat_plus', name: 'etat_contrat_plus'},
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

            var table_no_payment = $('#contratsnope').DataTable({
                orderCellsTop: false,
                fixedHeader: true,
                "searching": true,
                orderable: false,
                processing: true,
                serverSide: true,
                "destroy": true,
                ajax: "{{ route('blebleContratNoPayment') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, "targets": 0},
                    {data: 'fullname_souscripteur', name: 'fullname_souscripteur'},
                    {data: 'telephone_souscripteur', name: 'telephone_souscripteur'},
                    {data: 'date_naissance_souscripteur', name: 'date_naissance_souscripteur'},
                    {data: 'fullname_beneficiaire', name: 'fullname_beneficiaire'},
                    {data: 'telephone_beneficiaire', name: 'telephone_beneficiaire'},
                    {data: 'date_souscription', name: 'date_souscription'},
                    {data: 'nbr_jour_souscription', name: 'nbr_jour_souscription'},
                    {data: 'etat_contrat_plus', name: 'etat_contrat_plus'},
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

            var table_benef_inconnu_no_payment = $('#contratsnopebenefinconnu').DataTable({
                orderCellsTop: false,
                fixedHeader: true,
                "searching": true,
                orderable: false,
                processing: true,
                serverSide: true,
                "destroy": true,
                ajax: "{{ route('blebleContratNoPaymentBenefInconnu') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, "targets": 0},
                    {data: 'fullname_souscripteur', name: 'fullname_souscripteur'},
                    {data: 'telephone_souscripteur', name: 'telephone_souscripteur'},
                    {data: 'date_naissance_souscripteur', name: 'date_naissance_souscripteur'},
                    {data: 'date_souscription', name: 'date_souscription'},
                    {data: 'nbr_jour_souscription', name: 'nbr_jour_souscription'},
                    {data: 'etat_contrat_plus', name: 'etat_contrat_plus'},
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
                    @if ( Auth::user()->postname == "MQASH" )
                        <div class="card mt-4">
                            <div class="card-body p-3">
                                <div class="container my-auto">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-10 mx-auto">
                                            @if($errors->has('type'))
                                                <div class="alert alert-danger text-white text-center" role="alert">
                                                    <strong>{{ $errors->first('type') }}</strong>
                                                </div>
                                            @endif

                                            @if(session()->has('message'))
                                                <div class="alert alert-success text-white text-center" role="alert">
                                                    <strong>{{ session()->get('message') }}</strong>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top: 50px;">
                                        <div class="col-lg-6 col-md-10 col-12 mx-auto">
                                            <div class="card z-index-0 fadeIn3 fadeInBottom">

                                                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                                    <div class="bg-gradient-info shadow-primary border-radius-lg py-3 pe-1">
                                                        <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Extraction des contrats NSIA Epargne Projet - BlèBlè</h4>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <form role="form" class="text-start" method="POST" action="{{ route('excel-file-form') }}">
                                                        @csrf
                                                        <div class="input-group input-group-static my-3">
                                                            <label class="ms-0" for="type">Fichier Excel en</label>
                                                            <select class="form-control" name="type" required="required">
                                                                <option value="">Choisir une valeur</option>
                                                                <option value="xls">.xls</option>
                                                                <option value="xlsx">.xlsx</option>
                                                                <option value="csv">.csv</option>
                                                            </select>
                                                        </div>
                                                        <div class="text-center">
                                                            <button type="submit" class="btn bg-gradient-info w-100 my-4 mb-2">Télécharger</button>
                                                            <input type="hidden" name="ops" value="{!! $trans !!}">
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="title">CONTRATS BLEBLE - Renouvellements Enregistrés (RE)</h4>
                            </div>
                            <div class="card-body">                                
                                <div class="table-responsive mt-4">
                                    <table class="table align-items-center mb-0" id="contratspe">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nom & Prénoms Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Téléphone Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date de Naissance Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nom & Prénoms Bénéficiaire</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Téléphone Bénéficiaire</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total Renouvellement</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date Souscription</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nbr Jour Souscription</th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Etat Contrat</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="title">CONTRATS BLEBLE - RE | Bénéficiaire Inconnus</h4>
                            </div>
                            <div class="card-body">                                
                                <div class="table-responsive mt-4">
                                    <table class="table align-items-center mb-0" id="contratspebenefinconnu">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nom & Prénoms Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Téléphone Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date de Naissance Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total Renouvellement</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date Souscription</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nbr Jour Souscription</th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Etat Contrat</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="title">CONTRATS BLEBLE - Aucun Renouvellement Enregistré</h4>
                            </div>
                            <div class="card-body">                                
                                <div class="table-responsive mt-4">
                                    <table class="table align-items-center mb-0" id="contratsnope">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nom & Prénoms Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Téléphone Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date de Naissance Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nom & Prénoms Bénéficiaire</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Téléphone Bénéficiaire</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date Souscription</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nbr Jour Souscription</th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Etat Contrat</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="title">CONTRATS BLEBLE - Aucun RE | Bénéficiaire Inconnus</h4>
                            </div>
                            <div class="card-body">                                
                                <div class="table-responsive mt-4">
                                    <table class="table align-items-center mb-0" id="contratsnopebenefinconnu">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nom & Prénoms Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Téléphone Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date de Naissance Souscripteur</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date Souscription</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nbr Jour Souscription</th>
                                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Etat Contrat</th>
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