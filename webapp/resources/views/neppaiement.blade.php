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
active
@endsection

@section('retrait')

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
                                <h4 class="title">Les paiements {!! $transactionName !!}</h4>
                            </div>
                            <div class="content table-responsive table-full-width">
                                <fieldset>
                                    <form method="post" action="{{ route('searchByNameNep') }}" >
                                        @csrf
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="clientname">Entrer le nom du client</label>
                                                            <input type="text" name="client" id="clientname" required>
                                                            <input type="hidden" name="transactionName" value="{!! $transactionName !!}">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="begin">Date de début</label><br>
                                                            <input type="date" name="begin" id="begin" required>
                                                        </div>
                                                        <div class="col-sm-3">
                                                            <label for="end">Date de fin</label><br>
                                                            <input type="date" name="end" id="end" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="col">
                                                    <div class="row"></div>
                                                    <div class="row">
                                                        <div class="container-fluid">
                                                            <button type="submit" class="btn btn-primary">
                                                                {{ __('Filtrer') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </fieldset>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extraction des souscriptions {!! $transactionName !!}</h3>
                                        <br />

                                        <form action="{{ route('excel-file-form') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <table class="table">
                                                    <tr>
                                                        <td width="30%" align="right">
                                                            <label for="begin">Date de début</label> <br>
                                                            <input type="date" name="begin" id="begin" required>
                                                        </td>
                                                        <td>
                                                            <label for="end">Date de fin</label> <br>
                                                            <input type="date" name="end" id="end" required>
                                                        </td>
                                                        <td width="30%">
                                                            <label for="type">Fichier Excel en</label> <br>
                                                            <select class="form-control form-control-sm" name="type" style="border: 1px solid black" required>
                                                                <option>Choisir une valeur</option>
                                                                <option value="xls">.xls</option>
                                                                <option value="xlsx">.xlsx</option>
                                                                <option value="csv">.csv</option>
                                                            </select>
                                                        </td>
                                                        <td width="30%" align="left">
                                                            <br>
                                                            <input type="submit" name="upload" class="btn btn-primary" value="Télécharger">
                                                            <input type="hidden" name="ops" value="{!! $trans !!}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="40%" align="right"></td>
                                                        <td width="30"><span class="text-muted"></span></td>
                                                        <td width="30"><span class="text-muted"></span></td>
                                                        <td width="30%" align="left"></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Liste des renouvellements</h4>
								<!--<br>
								<button id="myButton" class="btn">Générer les extensions d'export</button>-->
                            </div>
                            <div class="content table-responsive table-full-width">
                                @if ( !empty($transactions[0]))
                                    <table class="table table-striped" >
                                        <thead style="background-color:#FFD700; padding-bottom:10px;">
                                            <th style="text-align: left;">Numéro Souscripteur</th>
                                            <th style="text-align: left;">Nom & Prénoms</th>
                                            <th style="text-align: left;">Référence Paiement</th>
                                            <th style="text-align: left;">Prime</th>
                                            <th style="text-align: left;">Date paiement</th>
                                            <th style="text-align: left;">Formules</th>
                                        </thead>
                                        <tbody>
                                        @foreach ($transactions as $transaction)
                                            <tr>
                                                <td>225 {!! $transaction->MSISDN !!}</td>
                                                <td>{!! $transaction->LAST_NAME.' '.$transaction->FIRST_NAME !!}</td>
                                                <td>{!! $transaction->REFERENCE_PAIEMENT !!}</td>
                                                <td>{!! $transaction->MONTANT_PAIEMENT !!}</td>
                                                <td>{!! $transaction->DATE_PAIEMENT !!}</td>
                                                @if(strpos($transaction->REFERENCE_PAIEMENT, "PAY-1-WEEK"))
                                                    <td>semaine</td>
                                                @elseif(strpos($transaction->REFERENCE_PAIEMENT, "PAY-1-MONTH_"))
                                                    <td>mois</td>
                                                @elseif(strpos($transaction->REFERENCE_PAIEMENT, "PAY-1-MONTH-FREE"))
                                                    <td>Paiement libre</td>
                                                @endif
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
                </div>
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

@section('script')
	<script type="text/javascript">
	var name = "{!! $trans !!}-"+ new Date().toLocaleDateString().replace("/", "").replace("/", "")
	$(document).ready(function(){
		$("#myButton").click(function(e) {

				TableExport(document.getElementsByTagName("table"), {
					headers: true,                              // (Boolean), display table headers (th or td elements) in the <thead>, (default: true)
					footers: true,                              // (Boolean), display table footers (th or td elements) in the <tfoot>, (default: false)
					formats: ['xlsx', 'csv', 'txt'],            // (String[]), filetype(s) for the export, (default: ['xlsx', 'csv', 'txt'])
					filename: name,                             // (id, String), filename for the downloaded file, (default: 'id')
					bootstrap: true,                           // (Boolean), style buttons using bootstrap, (default: true)
					exportButtons: true,                        // (Boolean), automatically generate the built-in export buttons for each of the specified formats (default: true)
					position: 'top',                         // (top, bottom), position of the caption element relative to table, (default: 'bottom')
					ignoreRows: null,                           // (Number, Number[]), row indices to exclude from the exported file(s) (default: null)
					ignoreCols: null,                           // (Number, Number[]), column indices to exclude from the exported file(s) (default: null)
					trimWhitespace: true                        // (Boolean), remove all leading/trailing newlines, spaces, and tabs from cell text in the exported file(s) (default: false)
				});
			var element = document.getElementById("myButton")
			element.disabled = true;
		});
    });
	</script>
@endsection
