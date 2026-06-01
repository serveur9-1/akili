@extends('layouts.dashboard')

@section('home')

@endsection

@section('trans')

@endsection

@section('stats')

@endsection

@section('data')

@endsection

@section('paie')

@endsection

@section('retrait')
active
@endsection

@section('resil')

@endsection

@section('distributeur')

@endsection

@section('content')
    <div class="main-panel">
        <nav class="navbar navbar-default">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar bar1"></span>
                        <span class="icon-bar bar2"></span>
                        <span class="icon-bar bar3"></span>
                    </button>
                    <a class="navbar-brand" href="{{ url('/') }}">Tableau de bord -
                        <script>
                            var month = new Array();
                            month[0] = "Janvier";
                            month[1] = "Février";
                            month[2] = "Mars";
                            month[3] = "Avril";
                            month[4] = "Mai";
                            month[5] = "Juin";
                            month[6] = "Juillet";
                            month[7] = "Août";
                            month[8] = "Septembre";
                            month[9] = "Octobre";
                            month[10] = "Novembre";
                            month[11] = "Décembre";
                            document.write(month[new Date().getMonth()]);
                        </script>
                    </a>
                </div>
                <div class="collapse navbar-collapse">
                    <ul class="nav navbar-nav navbar-right">
						<li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="ti-settings"></i>
                                    <p>{{ Auth::user()->name }} <span class="caret"></span></p>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Se déconnecter') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                        </li>
                    </ul>

                </div>
            </div>
        </nav>


        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Les Retraits {!! $transactionName !!}</h4>
                            </div>
                            <div class="content table-responsive table-full-width">
                                <fieldset>
                                    <Legend> <h6><font color="blue">Enregistrements de retraits client</font> </h6> </Legend>
                                    <form method="post" action="{{ route('storeRetrait') }}" >
                                        @csrf
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <select class="selectpicker" data-show-subtext="true" data-live-search="true" name="id_souscription">
                                                        <option>Choisir un client</option>
                                                        @if ( !empty($nepclients[0]))
                                                            @foreach ($nepclients as $nepclient)
                                                                <option data-subtext="{!! $nepclient->MSISDN !!}" value="{!! $nepclient->ID_SOUSCRIPTION !!}">{!! $nepclient->LAST_NAME.' '.$nepclient->FIRST_NAME !!}</option>
                                                            @endforeach
                                                        @else
                                                            <option>Aucune client pour l'instant</option>
                                                        @endif
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="cost">Montant</label>
                                                    <input type="text" name="montant" id="cost">
                                                    <input type="hidden" name="msisdn" value="{!! $nepclient->MSISDN !!}">
                                                </div>
                                                <div class="col-md-3">
                                                    <button type="submit" class="btn btn-primary">
                                                        {{ __('Envoyer') }}
                                                    </button>
                                                </div>

                                            </div>
                                            @if (!empty($status) && ($statusCode == "warning" ))
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="alert alert-warning">
                                                            {!! $status !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            @elseif (!empty($status) && ($statusCode == "success" ))
                                                <br>
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="alert alert-success">
                                                            {!! $status !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </form>
                                </fieldset>
                            </div>
                        </div>
                    </div>

                </div>
                <!--<div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Base de données</h4>
                                <p class="category">Historique des paiements effectués</p>
                            </div>
                            <div class="content table-responsive table-full-width">
                                @if ( !empty($transactions[0]))
                                    <table class="table table-striped">
                                        <thead>
                                            <th>Souscripteur</th>
                                            <th>Montant</th>
                                            <th>Référence</th>
                                            <th>Date souscription</th>
                                        </thead>
                                        <tbody>
                                        @foreach ($transactions as $transaction)
                                            <tr>
                                                <td>{!! $transaction->LAST_NAME.' '.$transaction->FIRST_NAME !!}</td>
                                                <td>{!! $transaction->MONTANT_PAIEMENT !!}</td>
                                                <td>{!! $transaction->REFERENCE_PAIEMENT !!}</td>
                                                <td>{!! $transaction->DATE_PAIEMENT !!}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    {!! $transactions->links() !!}
                                @else
                                    <div class="header">
                                        <p class="text-info">
                                            Aucun paiement n'a été effectué pour l'instant.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>-->
            </div>
        </div>


        <footer class="footer">
            <div class="container-fluid">
                <nav class="pull-left">
                    <ul>

                        <li>
                            <a href="http://www.mqash.com">
                                Licences
                            </a>
                        </li>
                        <li>
                            <a href="http://www.mqash.com">
                                MQash
                            </a>
                        </li>
                    </ul>
                </nav>
				<div class="copyright pull-right">
                    &copy; <script>document.write(new Date().getFullYear())</script>, Copyright <a href="http://www.mqash.com">MQash</a>
                </div>
            </div>
        </footer>

    </div>
@endsection
