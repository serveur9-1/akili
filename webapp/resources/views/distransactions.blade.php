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
                                <h4 class="title">LISTES DES TRANSACTIONS - CLASSEEE PAR DISTRIBUTEURS & COMMERCIAUX</h4>
                                <div class="row">
                                    <div class="col-md-2" style="padding-top: 6px">
					<br>
                                        <button id="myButton" class="btn">Générer les extensions d'export</button>
                                    </div>
                                    <div class="col-md-3" style="margin-left: 15px">
                                        <form action="{{ route('merchantsListAll') }}" method="get">
                                                @csrf
                                                <div class="header form-group">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                        <button type="submit" class="btn">
                                                            {{ __('Liste de toutes les transactions') }}
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="content table-responsive table-full-width">
                                <fieldset>
                                    <form method="post" action="{{ route('merchantsListSearch') }}" >
                                        @csrf
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="clientname">Entrer le nom ou numéro du marchand </label>
                                                            <input type="text" name="client" id="clientname" required>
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
                                @if( !empty($merchantsTransactions[0] ))
                                    <table class="table table-striped" >
                                        <thead style="background-color:#FFD700; padding-bottom:10px;">
                                            <th style="text-align: left;">Numéro Du Marchand</th>
                                            <th style="text-align: left;">Nom & Prénoms</th>
                                            <th style="text-align: left;">Type</th>
                                            <th style="text-align: left;">Total commissions à date</th>
                                            <th style="text-align: left;">Nombre Ifoh</th>
                                            <th style="text-align: left;">Nombre BlèBlè</th>
                                            <th style="text-align: left;">Performances</th>
                                            <th style="text-align: left;">Transactions</th>
                                        </thead>
                                        <tbody>
                                        <?php $temp = 0 ?>
                                        @foreach ($merchantsTransactions as $merchantsTransaction)
                                            <tr>
                                                <td>{!! $merchantsTransaction->phoneNo !!}</td>
                                                <td>{!! $merchantsTransaction->noms_prenoms !!}</td>
                                                <td>{!! ($merchantsTransaction->type_merchant == "1")? "Distributeur" : "Commercial" !!}</td>
                                                <td style="text-align: center;">{!! $merchantsTransaction->commission !!}</td>
                                                <td style="text-align: center;">{!! $merchantsTransctionsNaf[$temp] !!}</td>
                                                <td style="text-align: center;">{!! $merchantsTransctionsNep[$temp] !!}</td>
                                                <td>
                                                    <form action="{{ route('merchantsPerformance') }}" method="post">
                                                        @csrf
                                                        <div class="header form-group">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                <input type="hidden" name="id_merchant" value="{!! $merchantsTransaction->id !!}">
                                                                <input type="hidden" name="merchant_name" value="{!! $merchantsTransaction->noms_prenoms !!}">
                                                                <input type="hidden" name="type_merchant" value="{!! $merchantsTransaction->type_merchant !!}">
                                                                <button type="submit" class="btn btn-primary">
                                                                    {{ __('Voir') }}
                                                                </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </td>
                                                <td>
                                                    <form action="{{ route('merchantsTransactionsList') }}" method="post">
                                                        @csrf
                                                        <div class="header form-group">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                <input type="hidden" name="id_merchant" value="{!! $merchantsTransaction->id !!}">
                                                                <input type="hidden" name="merchant_name" value="{!! $merchantsTransaction->noms_prenoms !!}">
                                                                <input type="hidden" name="type_merchant" value="{!! $merchantsTransaction->type_merchant !!}">
                                                                <button type="submit" class="btn btn-primary">
                                                                    {{ __('Voir') }}
                                                                </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php $temp++ ?>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    {!! $merchantsTransactions->links() !!}
                                @else
                                    <div class="header">
                                        <p class="text-info">
                                            Pas de transactions distributeurs ou commerciaux enrégistrées pour l'instant. NSIA Vie vous remercie!!!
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
	var name = "ListeMarchands-"+ new Date().toLocaleDateString().replace("/", "").replace("/", "")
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
					ignoreCols: [6],                           // (Number, Number[]), column indices to exclude from the exported file(s) (default: null)
					trimWhitespace: true                        // (Boolean), remove all leading/trailing newlines, spaces, and tabs from cell text in the exported file(s) (default: false)
				});
			var element = document.getElementById("myButton")
			element.disabled = true;
		});
    });
	</script>
@endsection
