@extends('layouts.auth')

@section('addMerchant')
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
            var table = $('#merchants').DataTable({
                orderCellsTop: false,
                fixedHeader: true,
                "searching": true,
                orderable: false,
                processing: true,
                serverSide: true,
                "destroy": true,
                ajax: "{{ route('addMerchant') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, "targets": 0},
                    {data: 'phoneNo', name: 'phoneNo'},
                    {data: 'noms_prenoms', name: 'noms_prenoms'},
                    {data: 'type_merchant_plus', name: 'type_merchant_plus'},
                    {data: 'commission', name: 'commission'},
                    {data: 'status_plus', name: 'status_plus'},
                    {data: 'action', name: 'action'},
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
                            <div class="card-body p-3">
                                <div class="container my-auto">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-8 mx-auto">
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
                                                        <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Selectionner un fichier pour importation</h4>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <form role="form" class="text-start" method="POST" action="{{ route('excel-file-form') }}">
                                                        @csrf
                                                        <div class="input-group input-group-static my-3">
                                                            <label class="ms-0" for="type">Fichier Excel en</label>
                                                            <input class="form-control" type="file" name="file" required/>
                                                        </div>
                                                        <div class="text-center">
                                                            <button type="submit" class="btn bg-gradient-info w-100 my-4 mb-2">Enregistrer</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="title">Liste des Distributeurs / Commerciaux </h4>
                            </div>
                            <div class="card-body"> 
                                <div class="row">
                                    <div class="col-lg-4 col-md-8 mx-auto">
                                        @if(session()->has('successusermessage'))
                                            <div class="alert alert-success text-white text-center" role="alert">
                                                <strong>{{ session()->get('successusermessage') }}</strong>
                                            </div>
                                        @endif

                                        @if(session()->has('errorusermessage'))
                                            <div class="alert alert-warning text-white text-center" role="alert">
                                                <strong>{{ session()->get('errorusermessage') }}</strong>
                                            </div>
                                        @endif
                                    </div>
                                </div>                               
                                <div class="table-responsive mt-4">
                                    <table class="table align-items-center mb-0" id="merchants">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Numéro Du Marchand</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nom & Prénoms</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Type</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total commissions à date</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Statut</th>
                                                <th class="text-secondary opacity-7"></th>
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