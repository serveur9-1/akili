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
                            </div>
                        </div>
                    </div>
                </div>
                <fieldset>
                    <legend>BLELE - SOUSCRIPTION</legend>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <fieldset>
                                        <form method="post" action="{{ route('merchantsTransactionsListSearchBS') }}" >
                                            @csrf
                                            <div class="header form-group">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="clientname">Entrer le nom ou numéro du client </label>
                                                                <input type="text" name="client" id="clientname" required>
                                                                <input type="hidden" name="id_merchant" value="{!! $id_merchant !!}">
                                                                <input type="hidden" name="merchant_name" value="{!! $merchant_name !!}">
                                                                <input type="hidden" name="type_merchant" value="{!! $type_merchant !!}">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="begin">Date de début</label> <br>
                                                                <input type="date" name="begin" id="begin" required>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <label for="end">Date de fin</label> <br>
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
                                <div class="card-body">
                                    <div class="header bg-info" style="padding-bottom:10px;">
                                        @if( !empty($blebleSouscriptions[0] ))
                                            <button id="myButtonSousBleble" class="btn">Générer les extensions d'export</button>
                                        @endif
                                    </div>
                                    <div class="content table-responsive table-full-width">
                                        @if( !empty($blebleSouscriptions[0] ))
                                            <table class="sousBleble table-striped" >
                                                <thead style="background-color:#FFD700; padding-bottom:10px;">
                                                    <th style="text-align: left;">Référence</th>
                                                    <th style="text-align: left;">Numéro du Client</th>
                                                    <th style="text-align: left;">Nom & Prénoms du Client</th>
                                                    <th style="text-align: left;">Date Souscription</th>
                                                </thead>
                                                <tbody>
                                                @foreach ($blebleSouscriptions as $blebleSouscription)
                                                    <tr>
                                                        <td>{!! $blebleSouscription->REFERENCE_SOUSCRIPTION !!}</td>
                                                        <td>{!! $blebleSouscription->MSISDN !!}</td>
                                                        <td>{!! $blebleSouscription->LAST_NAME.' '.$blebleSouscription->FIRST_NAME !!}</td>
                                                        <td>{!! $blebleSouscription->DATE_SOUSCRIPTION !!}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            <div class="header">
                                                <p class="text-info">
                                                    Pas de ransactions enrégistrées pour l'instant. NSIA Vie vous remercie!!!
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>BLELE - RENOUVELLEMENT</legend>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <fieldset>
                                        <form method="post" action="{{ route('merchantsTransactionsListSearchBP') }}" >
                                            @csrf
                                            <div class="header form-group">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="clientname">Entrer le nom ou numéro du client </label>
                                                                <input type="text" name="client" id="clientname" required>
                                                                <input type="hidden" name="id_merchant" value="{!! $id_merchant !!}">
                                                                <input type="hidden" name="merchant_name" value="{!! $merchant_name !!}">
                                                                <input type="hidden" name="type_merchant" value="{!! $type_merchant !!}">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="begin">Date de début</label> <br>
                                                                <input type="date" name="begin" id="begin" required>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <label for="end">Date de fin</label> <br>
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
                                <div class="card-body">
                                    <div class="header bg-info" style="padding-bottom:10px;">
                                        @if( !empty($bleblePaiements[0] ))
                                            <button id="myButtonPayBleble" class="btn">Générer les extensions d'export</button>
                                            <br><br>
                                        @endif
                                    </div>
                                    <div class="content table-responsive table-full-width">
                                        @if( !empty($bleblePaiements[0] ))
                                            <table class="payBleble table-striped" >
                                                <thead style="background-color:#FFD700; padding-bottom:10px;">
                                                    <th style="text-align: left;">Référence</th>
                                                    <th style="text-align: left;">Numéro du Client</th>
                                                    <th style="text-align: left;">Nom & Prénoms du Client</th>
                                                    <th style="text-align: left;">Date Paiement</th>
                                                </thead>
                                                <tbody>
                                                @foreach ($bleblePaiements as $bleblePaiement)
                                                    <tr>
                                                        <td>{!! $bleblePaiement->REFERENCE_PAIEMENT !!}</td>
                                                        <td>{!! $bleblePaiement->MSISDN !!}</td>
                                                        <td>{!! $bleblePaiement->LAST_NAME.' '.$bleblePaiement->FIRST_NAME !!}</td>
                                                        <td>{!! $bleblePaiement->DATE_PAIEMENT !!}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            <div class="header">
                                                <p class="text-info">
                                                    Pas de ransactions enrégistrées pour l'instant. NSIA Vie vous remercie!!!
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>IFOH - SOUSCRIPTION</legend>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <fieldset>
                                        <form method="post" action="{{ route('merchantsTransactionsListSearchIS') }}" >
                                            @csrf
                                            <div class="header form-group">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="clientname">Entrer le nom ou numéro du client </label>
                                                                <input type="text" name="client" id="clientname" required>
                                                                <input type="hidden" name="id_merchant" value="{!! $id_merchant !!}">
                                                                <input type="hidden" name="merchant_name" value="{!! $merchant_name !!}">
                                                                <input type="hidden" name="type_merchant" value="{!! $type_merchant !!}">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="begin">Date de début</label> <br>
                                                                <input type="date" name="begin" id="begin" required>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <label for="end">Date de fin</label> <br>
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
                                <div class="card-body">
                                    <div class="header bg-info" style="padding-bottom:10px;">
                                        @if( !empty($ifohSouscriptions[0] ))
                                            <button id="myButtonSousIfoh" class="btn">Générer les extensions d'export</button>
                                            <br><br>
                                        @endif
                                    </div>
                                    <div class="content table-responsive table-full-width">
                                        @if( !empty($ifohSouscriptions[0] ))
                                            <table class="sousIfoh table-striped" >
                                                <thead style="background-color:#FFD700; padding-bottom:10px;">
                                                    <th style="text-align: left;">Référence</th>
                                                    <th style="text-align: left;">Numéro du Client</th>
                                                    <th style="text-align: left;">Nom & Prénoms du Client</th>
                                                    <th style="text-align: left;">Date Souscription</th>
                                                </thead>
                                                <tbody>
                                                @foreach ($ifohSouscriptions as $ifohSouscription)
                                                    <tr>
                                                        <td>{!! $ifohSouscription->REFERENCE_SOUSCRIPTION !!}</td>
                                                        <td>{!! $ifohSouscription->MSISDN !!}</td>
                                                        <td>{!! $ifohSouscription->LAST_NAME.' '.$ifohSouscription->FIRST_NAME !!}</td>
                                                        <td>{!! $ifohSouscription->DATE_SOUSCRIPTION !!}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            <div class="header">
                                                <p class="text-info">
                                                    Pas de ransactions enrégistrées pour l'instant. NSIA Vie vous remercie!!!
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>IFOH - REMOUVELLEMENT</legend>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <fieldset>
                                        <form method="post" action="{{ route('merchantsTransactionsListSearchIP') }}" >
                                            @csrf
                                            <div class="header form-group">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="clientname">Entrer le nom ou numéro du client </label>
                                                                <input type="text" name="client" id="clientname" required>
                                                                <input type="hidden" name="id_merchant" value="{!! $id_merchant !!}">
                                                                <input type="hidden" name="merchant_name" value="{!! $merchant_name !!}">
                                                                <input type="hidden" name="type_merchant" value="{!! $type_merchant !!}">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="begin">Date de début</label> <br>
                                                                <input type="date" name="begin" id="begin" required>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <label for="end">Date de fin</label> <br>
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
                                <div class="card card-body">
                                    <div class="header bg-info" style="padding-bottom:10px;">
                                        @if( !empty($ifohPaiements[0] ))
                                            <button id="myButtonPayIfoh" class="btn">Générer les extensions d'export</button>
                                            <br><br>
                                        @endif
                                    </div>
                                    <div class="content table-responsive table-full-width">
                                        @if( !empty($ifohPaiements[0] ))
                                            <table class="payIfoh table-striped" >
                                                <thead style="background-color:#FFD700; padding-bottom:10px;">
                                                    <th style="text-align: left;">Référence</th>
                                                    <th style="text-align: left;">Numéro du Client</th>
                                                    <th style="text-align: left;">Nom & Prénoms du Client</th>
                                                    <th style="text-align: left;">Date Paiement</th>
                                                </thead>
                                                <tbody>
                                                @foreach ($ifohPaiements as $ifohPaiement)
                                                    <tr>
                                                        <td>{!! $ifohPaiement->REFERENCE_PAIEMENT !!}</td>
                                                        <td>{!! $ifohPaiement->MSISDN !!}</td>
                                                        <td>{!! $ifohPaiement->LAST_NAME.' '.$ifohPaiement->FIRST_NAME !!}</td>
                                                        <td>{!! $ifohPaiement->DATE_PAIEMENT !!}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            <div class="header">
                                                <p class="text-info">
                                                    Pas de ransactions enrégistrées pour l'instant. NSIA Vie vous remercie!!!
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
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
	var name = "{!! $merchant_name !!}"+ new Date().toLocaleDateString().replace("/", "").replace("/", "");
	$(document).ready(function(){
		$("#myButtonSousBleble").click(function(e) {
				TableExport(document.getElementsByClassName("sousBleble"), {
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
			var element = document.getElementById("myButtonSousBleble")
			element.disabled = true;
        });

        $("#myButtonPayBleble").click(function(e) {

            TableExport(document.getElementsByClassName("payBleble"), {
                headers: true,                              // (Boolean), display table headers (th or td elements) in the <thead>, (default: true)
                footers: true,                              // (Boolean), display table footers (th or td elements) in the <tfoot>, (default: false)
                formats: ['xlsx', 'csv', 'txt'],            // (String[]), filetype(s) for the export, (default: ['xlsx', 'csv', 'txt'])
                filename: name,                              // (id, String), filename for the downloaded file, (default: 'id')
                bootstrap: true,                           // (Boolean), style buttons using bootstrap, (default: true)
                exportButtons: true,                        // (Boolean), automatically generate the built-in export buttons for each of the specified formats (default: true)
                position: 'top',                         // (top, bottom), position of the caption element relative to table, (default: 'bottom')
                ignoreRows: null,                           // (Number, Number[]), row indices to exclude from the exported file(s) (default: null)
                ignoreCols: [5],                           // (Number, Number[]), column indices to exclude from the exported file(s) (default: null)
                trimWhitespace: true                        // (Boolean), remove all leading/trailing newlines, spaces, and tabs from cell text in the exported file(s) (default: false)
            });
            var element = document.getElementById("myButtonPayBleble")
            element.disabled = true;
        });

        $("#myButtonSousIfoh").click(function(e) {

            TableExport(document.getElementsByClassName("sousIfoh"), {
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
            var element = document.getElementById("myButtonSousIfoh")
            element.disabled = true;
        });

        $("#myButtonPayIfoh").click(function(e) {

            TableExport(document.getElementsByClassName("payIfoh"), {
                headers: true,                              // (Boolean), display table headers (th or td elements) in the <thead>, (default: true)
                footers: true,                              // (Boolean), display table footers (th or td elements) in the <tfoot>, (default: false)
                formats: ['xlsx', 'csv', 'txt'],            // (String[]), filetype(s) for the export, (default: ['xlsx', 'csv', 'txt'])
                filename: name,                              // (id, String), filename for the downloaded file, (default: 'id')
                bootstrap: true,                           // (Boolean), style buttons using bootstrap, (default: true)
                exportButtons: true,                        // (Boolean), automatically generate the built-in export buttons for each of the specified formats (default: true)
                position: 'top',                         // (top, bottom), position of the caption element relative to table, (default: 'bottom')
                ignoreRows: null,                           // (Number, Number[]), row indices to exclude from the exported file(s) (default: null)
                ignoreCols: [5],                           // (Number, Number[]), column indices to exclude from the exported file(s) (default: null)
                trimWhitespace: true                        // (Boolean), remove all leading/trailing newlines, spaces, and tabs from cell text in the exported file(s) (default: false)
            });
            var element = document.getElementById("myButtonPayIfoh")
            element.disabled = true;
        });
    });
	</script>
@endsection
