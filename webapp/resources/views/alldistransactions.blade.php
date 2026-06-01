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
                                <h4 class="title">LISTES DE TOUTES LES TRANSACTIONS DISTRIBUTEURS & COMMERCIAUX</h4>
                                <form action="{{ route('merchantsListAll') }}" method="get">
                                        @csrf
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col-md-3">
                                                <button type="submit" class="btn btn-primary">
                                                    {{ __('Retour') }}
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                </form>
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
                                        <h3 align="center">Extraction des
                                            {!!
                                                ($partten === "NEP_SOUS")? 'souscriptions produit BlèBlè'
                                                :(($partten === "NEP_PAY")? 'renouvellement produit BlèBlè'
                                                :(($partten === "NAF_SOUS")? 'souscriptions produit IFOH'
                                                : 'renouvellement produit IFOH'
                                                ))
                                            !!}
                                        </h3>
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
                @if( $partten === "NEP_SOUS" )
                    <fieldset>
                        <legend>BLELE - SOUSCRIPTION</legend>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="header bg-info" style="padding-bottom:10px;">
                                            @if( !empty($blebleSouscriptions[0] ))
                                                <!--<button id="myButtonSousBleble" class="btn">Générer les extensions d'export</button>-->
                                            @endif
                                        </div>
                                        <div class="content table-responsive table-full-width">
                                            @if( !empty($blebleSouscriptions[0] ))
                                                <table class="sousBleble table-striped" >
                                                    <thead class="bg-info">
                                                        <th colspan="4" scope="col" style="border-right : 1px solid white;">MARCHANDS</th>
                                                        <th colspan="2" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">SOUSCRIPTEURS</th>
                                                        <th colspan="2" scope="col" style="border-left : 1px solid white;">SOUSCRIPTIONS</th>
                                                    </thead>
                                                    <tbody>
                                                        <tr style="background-color:#FFD700; padding-bottom:10px;">
                                                            <td style="text-align: left;">Numéro Du Marchand</td>
                                                            <td style="text-align: left;">Nom & Prénoms</td>
                                                            <td style="text-align: left;">Type</td>
                                                            <td style="text-align: left;">Commisions (Fcfa)</td>
                                                            <td style="text-align: left; border-right : 1px solid lightblue;">Bonus (Fcfa)</td>
                                                            <td style="text-align: left; border-left : 1px solid lightblue;">Numéro du Client</td>
                                                            <td style="text-align: left; border-right : 1px solid lightblue;">Nom & Prénoms du Client</td>
                                                            <td style="text-align: left; border-left : 1px solid lightblue;">Référence Souscription</td>
                                                            <td style="text-align: left;">Date Souscription</td>
                                                        </tr>
                                                    @foreach ($blebleSouscriptions as $blebleSouscription)
                                                        <tr>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $blebleSouscription->phoneNo !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $blebleSouscription->noms_prenoms !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! ($blebleSouscription->type_merchant == "1")? "Distributeur" : "Commercial" !!}</td>
                                                            @if($blebleSouscription->is_after == 1) 
                                                                    <td style="font-size: 11px; font-weight: bold">
                                                                        {!!  
                                                                            ($blebleSouscription->type_merchant == "1")? "500" : "2000" 
                                                                        !!}
                                                                    </td>
                                                            @else
                                                                    <td style="font-size: 11px; font-weight: bold">
                                                                        {!!  
                                                                            ($blebleSouscription->type_merchant == "1")? "1500" : "1500" 
                                                                        !!}
                                                                    </td>
                                                            @endif
                                                            <td style="text-align: center; border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">
                                                                @if($blebleSouscription->bonus == "") 
                                                                    0
                                                                @else
                                                                    {!! $blebleSouscription->bonus !!}
                                                                @endif 
                                                            </td>  
                                                            <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $blebleSouscription->MSISDN !!}</td>
                                                            <td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $blebleSouscription->LAST_NAME.' '.$blebleSouscription->FIRST_NAME !!}</td>
                                                            <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $blebleSouscription->reference_transaction !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $blebleSouscription->DATE_SOUSCRIPTION !!}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                                {!! $blebleSouscriptions->links() !!}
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
                @elseif( $partten === "NEP_PAY" )
                    <fieldset>
                        <legend>BLELE - RENOUVELLEMENT</legend>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="header bg-info" style="padding-bottom:10px;">
                                            @if( !empty($bleblePaiements[0] ))
                                                <!--<button id="myButtonPayBleble" class="btn">Générer les extensions d'export</button>
                                                <br><br>-->
                                            @endif
                                        </div>
                                        <div class="content table-responsive table-full-width">
                                            @if( !empty($bleblePaiements[0] ))
                                                <table class="payBleble table-striped" >
                                                    <thead class="bg-info">
                                                        <th colspan="4" scope="col" style="border-right : 1px solid white;">MARCHANDS</th>
                                                        <th colspan="2" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">SOUSCRIPTEURS</th>
                                                        <th colspan="2" scope="col" style="border-left : 1px solid white;">RENOUVELLEMENTS</th>
                                                    </thead>
                                                    <tbody>
                                                        <tr style="background-color:#FFD700; padding-bottom:10px;">
                                                            <td style="text-align: left;">Numéro Du Marchand</td>
                                                            <td style="text-align: left;">Nom & Prénoms</td>
                                                            <td style="text-align: left;">Type</td>
                                                            <td style="text-align: left; border-right : 1px solid lightblue;">Commisions (Fcfa)</td>
                                                            <td style="text-align: left; border-left : 1px solid lightblue;">Numéro du Client</td>
                                                            <td style="text-align: left; border-right : 1px solid lightblue;">Nom & Prénoms du Client</td>
                                                            <td style="text-align: left; border-left : 1px solid lightblue;">Référence Renouvellement</td>
                                                            <td style="text-align: left;">Date Renouvellement</td>
                                                        </tr>
                                                    @foreach ($bleblePaiements as $bleblePaiement)
                                                        <tr>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $bleblePaiement->phoneNo !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $bleblePaiement->noms_prenoms !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! ($bleblePaiement->type_merchant == "1")? "Distributeur" : "Commercial" !!}</td>
                                                            <td style="text-align: center; border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">0</td>
                                                            <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $bleblePaiement->MSISDN !!}</td>
                                                            <td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $bleblePaiement->LAST_NAME.' '.$bleblePaiement->FIRST_NAME !!}</td>
                                                            <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $bleblePaiement->reference_transaction !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $bleblePaiement->DATE_PAIEMENT !!}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                                {!! $bleblePaiements->links() !!}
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
                @elseif( $partten === "NAF_SOUS" )
                    <fieldset>
                        <legend>IFOH - SOUSCRIPTION</legend>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="header bg-info" style="padding-bottom:10px;">
                                            @if( !empty($ifohSouscriptions[0] ))
                                                <!--<button id="myButtonSousIfoh" class="btn">Générer les extensions d'export</button>
                                                <br><br>-->
                                            @endif
                                        </div>
                                        <div class="content table-responsive table-full-width">
                                            @if( !empty($ifohSouscriptions[0] ))
                                                <table class="sousIfoh table-striped" >
                                                    <thead class="bg-info">
                                                        <th colspan="4" scope="col" style="border-right : 1px solid white;">MARCHANDS</th>
                                                        <th colspan="2" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">SOUSCRIPTEURS</th>
                                                        <th colspan="2" scope="col" style="border-left : 1px solid white;">SOUSCRIPTIONS</th>
                                                    </thead>
                                                    <tbody>
                                                        <tr style="background-color:#FFD700; padding-bottom:10px;">
                                                            <td style="text-align: left;">Numéro Du Marchand</td>
                                                            <td style="text-align: left;">Nom & Prénoms</td>
                                                            <td style="text-align: left;">Type</td>
                                                            <td style="text-align: left;">Commisions (Fcfa)</td>
                                                            <td style="text-align: left; border-right : 1px solid lightblue;">Bonus (Fcfa)</td>
                                                            <td style="text-align: left; border-left : 1px solid lightblue;">Numéro du Client</td>
                                                            <td style="text-align: left; border-right : 1px solid lightblue;">Nom & Prénoms du Client</td>
                                                            <td style="text-align: left; border-left : 1px solid lightblue;">Référence Souscription</td>
                                                            <td style="text-align: left;">Date Souscription</td>
                                                        </tr>
                                                    @foreach ($ifohSouscriptions as $ifohSouscription)
                                                        <tr>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $ifohSouscription->phoneNo !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $ifohSouscription->noms_prenoms !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! ($ifohSouscription->type_merchant == "1")? "Distributeur" : "Commercial" !!}</td>
                                                            @if($ifohSouscription->is_after == 1) 
                                                                <td style="font-size: 11px; font-weight: bold">
                                                                    {!!  
                                                                        ($ifohSouscription->type_merchant == "1")? "500" : "700" 
                                                                    !!}
                                                                </td>
                                                            @else
                                                                <td style="font-size: 11px; font-weight: bold">
                                                                    {!!  
                                                                        ($ifohSouscription->type_merchant == "1")? "1000" : "1000" 
                                                                    !!}
                                                                </td>
                                                            @endif
                                                            <td style="text-align: center; border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">
                                                                @if($ifohSouscription->bonus == "") 
                                                                    0
                                                                @else
                                                                    {!! $ifohSouscription->bonus !!}
                                                                @endif 
                                                            </td>  
                                                            <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $ifohSouscription->MSISDN !!}</td>
                                                            <td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $ifohSouscription->LAST_NAME.' '.$ifohSouscription->FIRST_NAME !!}</td>
                                                            <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $ifohSouscription->reference_transaction !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $ifohSouscription->DATE_SOUSCRIPTION !!}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                                {!! $ifohSouscriptions->links() !!}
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
                @elseif( $partten === "NAF_PAY" )
                    <fieldset>
                        <legend>IFOH - REMOUVELLEMENT</legend>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card card-body">
                                        <div class="header bg-info" style="padding-bottom:10px;">
                                            @if( !empty($ifohPaiements[0] ))
                                                <!--<button id="myButtonPayIfoh" class="btn">Générer les extensions d'export</button>
                                                <br><br>-->
                                            @endif
                                        </div>
                                        <div class="content table-responsive table-full-width">
                                            @if( !empty($ifohPaiements[0] ))
                                                <table class="payIfoh table-striped" >
                                                    <thead class="bg-info">
                                                        <th colspan="4" scope="col" style="border-right : 1px solid white;">MARCHANDS</th>
                                                        <th colspan="2" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">SOUSCRIPTEURS</th>
                                                        <th colspan="1" scope="col" style="border-left : 1px solid white;">RENOUVELLEMENTS</th>
                                                    </thead>
                                                    <tbody>
                                                        <tr style="background-color:#FFD700; padding-bottom:10px;">
                                                            <td style="text-align: left;">Numéro Du Marchand</td>
                                                            <td style="text-align: left;">Nom & Prénoms</td>
                                                            <td style="text-align: left;">Type</td>
                                                            <td style="text-align: left; border-right : 1px solid lightblue;">Commisions (Fcfa)</td>
                                                            <td style="text-align: left; border-left : 1px solid lightblue;">Numéro du Client</td>
                                                            <td style="text-align: left; border-right : 1px solid lightblue;">Nom & Prénoms du Client</td>
                                                            <td style="text-align: left; border-left : 1px solid lightblue;">Référence Renouvellement</td>
                                                            <td style="text-align: left;">Date Renouvellement</td>
                                                        </tr>
                                                    @foreach ($ifohPaiements as $ifohPaiement)
                                                        <tr>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $ifohPaiement->phoneNo !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $ifohPaiement->noms_prenoms !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! ($ifohPaiement->type_merchant == "1")? "Distributeur" : "Commercial" !!}</td>
                                                            <td style="text-align: center; border-right : 1px solid lightblue;">0</td>
                                                            <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $ifohPaiement->MSISDN !!}</td>
                                                            <td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $ifohPaiement->LAST_NAME.' '.$ifohPaiement->FIRST_NAME !!}</td>
                                                            <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $ifohPaiement->reference_transaction !!}</td>
                                                            <td style="font-size: 11px; font-weight: bold">{!! $ifohPaiement->DATE_PAIEMENT !!}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                                {!! $ifohPaiements->links() !!}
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
                @endif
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
	var name = "{!! $partten !!}_"+ new Date().toLocaleDateString().replace("/", "").replace("/", "");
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
