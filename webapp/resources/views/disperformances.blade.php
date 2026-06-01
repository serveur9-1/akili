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

@endsection

@section('resil')

@endsection

@section('distributeur')
active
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

    <?php setlocale(LC_MONETARY, 'en_US'); ?>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="header bg-info" style="padding-bottom:10px;">
                            <h4 class="title">{!! ($type_merchant == "1")? "Distributeur ".$merchant_name : "Commercial ".$merchant_name !!}</h4>
                            <br>
							<button id="myButton" class="btn">Générer les extensions d'export</button>
                        </div>
                        <div class="content table-responsive table-full-width">
                            <table class="table table-striped" >
                                <thead style="background-color:#FFD700; padding-bottom:10px;">
                                    <th style="text-align: center;">Mois</th>
                                    <th style="text-align: center;">Total transactions (Qté)</th>
                                    <th style="text-align: center;">Total Chiffre d'affaire (Fcfa)</th>
                                    <th style="text-align: center;">Total souscriptions (Qté)</th>
                                    <th style="text-align: center;">Total Renouvellements (Qté)</th>
                                </thead>
                                <tbody>
                                    <?php $nepStep = 0; ?>
                                    @foreach ($nbrTransactions as $nbrTransaction)
                                        <tr>
                                            <td style="text-align: center;">{!! $months[$nepStep] !!}</td>
                                            <td style="text-align: center;">{!! $nbrTransaction !!}</td>
                                            <td style="text-align: center;">{!! $ca[$nepStep] !!}</td>
                                            <td style="text-align: center;">{!! $nbrSouscriptions[$nepStep] !!}</td>
                                            <td style="text-align: center;">{!! $nbrPaiements[$nepStep] !!}</td>
                                        </tr>
                                        <?php $nepStep++; ?>
                                    @endforeach
                                    <tr>
                                        <td style="text-align: center;">TOTAL ANNUEL</td>
                                        <td style="text-align: center;">{!! $nbrTransactionsAnnuel !!}</td>
                                        <td style="text-align: center;">{!! $caAnnuel !!}</td>
                                        <td style="text-align: center;">{!! $nbrSouscriptionsAnnuel !!}</td>
                                        <td style="text-align: center;">{!! $nbrPaiementsAnnuel !!}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <fieldset>
                <legend>BLELE</legend>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content table-responsive table-full-width">
                                <table class="table-striped" >
                                    <thead style="background-color:#FFD700; padding-bottom:10px;">
                                        <th style="text-align: center;">Total souscriptions (Qté)</th>
                                        <th style="text-align: center;">Total revenu souscriptions (Fcfa)</th>
                                        <th style="text-align: center;">Total renouvellements (Qté)</th>
                                        <th style="text-align: center;">Total revenu renouvellements (Fcfa)</th>
                                        <th style="text-align: center;">Total Chiffre d'affaire</th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;">{!! $blebleNbrSouscriptions !!}</td>
                                            <td style="text-align: center;">{!! $blebleSouscriptions !!}</td>
                                            <td style="text-align: center;">{!! $blebleNbrPaiements !!}</td>
                                            <td style="text-align: center;">{!! $bleblePaiements !!}</td>
                                            <td style="text-align: center;">{!! $blebleSouscriptions + $bleblePaiements !!}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>IFOH</legend>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content table-responsive table-full-width">
                                <table class="table-striped" >
                                    <thead style="background-color:#FFD700; padding-bottom:10px;">
                                        <th style="text-align: center;">Total souscriptions (Qté)</th>
                                        <th style="text-align: center;">Total revenu souscriptions (Fcfa)</th>
                                        <th style="text-align: center;">Total renouvellements (Qté)</th>
                                        <th style="text-align: center;">Total revenu renouvellements (Fcfa)</th>
                                        <th style="text-align: center;">Total Chiffre d'affaire</th>
                                    </thead>
                                    <tbody>
                                        <td style="text-align: center;">{!! $ifohNbrSouscriptions !!}</td>
                                        <td style="text-align: center;">{!! $ifohSouscriptions !!}</td>
                                        <td style="text-align: center;">{!! $ifohNbrPaiements !!}</td>
                                        <td style="text-align: center;">{!! $ifohPaiements !!}</td>
                                        <td style="text-align: center;">{!! $ifohSouscriptions + $ifohPaiements !!}</td>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>
@endsection

@section('script')
	<script type="text/javascript">
	var name = "{!! $merchant_name !!}-"+ new Date().toLocaleDateString().replace("/", "").replace("/", "")
	$(document).ready(function(){
		$("#myButton").click(function(e) {

				TableExport(document.getElementsByClassName("table"), {
					headers: true,                              // (Boolean), display table headers (th or td elements) in the <thead>, (default: true)
					footers: true,                              // (Boolean), display table footers (th or td elements) in the <tfoot>, (default: false)
					formats: ['xlsx', 'csv', 'txt'],            // (String[]), filetype(s) for the export, (default: ['xlsx', 'csv', 'txt'])
					filename: name,                             // (id, String), filename for the downloaded file, (default: 'id')
					bootstrap: true,                           // (Boolean), style buttons using bootstrap, (default: true)
					exportButtons: true,                        // (Boolean), automatically generate the built-in export buttons for each of the specified formats (default: true)
					position: 'top',                         // (top, bottom), position of the caption element relative to table, (default: 'bottom')
					ignoreRows: null,                           // (Number, Number[]), row indices to exclude from the exported file(s) (default: null)
					ignoreCols: [5],                           // (Number, Number[]), column indices to exclude from the exported file(s) (default: null)
					trimWhitespace: true                        // (Boolean), remove all leading/trailing newlines, spaces, and tabs from cell text in the exported file(s) (default: false)
				});
			var element = document.getElementById("myButton")
			element.disabled = true;
		});
    });
	</script>
@endsection
