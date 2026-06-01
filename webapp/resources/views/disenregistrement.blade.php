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
                <!--<div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    @if(Session::has('successStored'))
                                        <div class="card-header alert alert-success">
                                            {{ Session::get('successStored') }}
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <form method="post" action="{{ route('storeMerchants') }}" >
                                            @csrf
                                            <div class="form-group">
                                                <label for="merchant_name">Nom & prénoms</label>
                                                <input name="merchant_name" type="text" class="form-control" id="merchant_name" required style="border: 1px solid black" max="20">
                                            </div>
                                            <div class="form-group">
                                                <label for="merchant_phoneNumber">Numéro de téléphone</label>
                                                <input name="merchant_phoneNumber" type="text" class="form-control" id="merchant_phoneNumber" style="border: 1px solid black" min="11" max="11">
                                            </div>
                                            <div class="form-group">
                                                <label for="type_merchant">Catégorie Marchand</label>
                                                <select class="form-control form-control-sm" name="type_merchant" style="border: 1px solid black">
                                                    <option>Choisir une valeur</option>
                                                    <option value="1">Distributeur</option>
                                                    <option value="2">Commercial</option>
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Enregistrement des marchands par fichier Excel</h3>
                                        <br />

                                        @if ( Session::has('success') )
                                            <div class="alert alert-success alert-dismissible" role="alert">
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                    <span class="sr-only">Close</span>
                                                </button>
                                                <strong>{{ Session::get('success') }}</strong>
                                            </div>
                                        @endif

                                        @if ( Session::has('error') )
                                            <div class="alert alert-danger alert-dismissible" role="alert">
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                    <span class="sr-only">Close</span>
                                                </button>
                                                <strong>{{ Session::get('error') }}</strong>
                                            </div>
                                        @endif

                                        @if (count($errors) > 0)
                                            <div class="alert alert-danger">
                                                a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                                                <div>
                                                    @foreach ($errors->all() as $error)
                                                        <p>{{ $error }}</p>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        <form action="{{ route('storeMerchants') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group">
                                                <table class="table">
                                                    <tr>
                                                        <td width="40%" align="right"><label>Selectionner un fichier pour importation</label></td>
                                                        <td width="30">
                                                            <input type="file" name="file" />
                                                        </td>
                                                        <td width="30%" align="left">
                                                            <input type="submit" name="upload" class="btn btn-primary" value="Enregistrer">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="40%" align="right"></td>
                                                        <td width="30"><span class="text-muted">.xls, .xslx, .csv</span></td>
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
                            @if(Session::has('successUpdated'))
                                <div class="card-header alert alert-success">
                                    {{ Session::get('successUpdated') }}
                                </div>
                            @endif
                            <div class="card-body">
                                <div class="header bg-info" style="padding-bottom:10px;">
                                    <h4 class="title">Listes des Distributeurs / Commerciaux</h4>
                                    <br>
									<button id="myButton" class="btn">Générer les extensions d'export</button>
                                </div>
                                <div class="content table-responsive table-full-width">
                                    <fieldset>
                                        <form method="post" action="{{ route('merchantsSearch') }}" >
                                            @csrf
                                            <div class="header form-group">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="clientname">Entrer le nom ou numéro du marchand </label>
                                                                <input type="text" name="merchant_info" id="clientname" required>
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
                                    @if( !empty($merchants[0] ))
                                        <table class="table table-striped" id="tableExport" >
                                            <thead style="background-color:#FFD700; padding-bottom:10px;">
                                                <th style="text-align: center;">Numéro Du Marchand</th>
                                                <th style="text-align: center;">Nom & Prénoms</th>
                                                <th style="text-align: center;">Type</th>
                                                <th style="text-align: center;">Total commissions à date</th>
                                                <th style="text-align: center;">Statut</th>
                                                <th style="text-align: center;">Actions</th>
                                            </thead>
                                            <tbody>
                                                @foreach ($merchants as $merchant)
						@if($merchant->phoneNo)	
                                                <tr>
                                                    <td>{!! $merchant->phoneNo !!}</td>
                                                    <td>{!! $merchant->noms_prenoms !!}</td>
                                                    <td>{!! ($merchant->type_merchant == "1")? "Distributeur" : "Commercial" !!}</td>
                                                    <td style="text-align: center;">{!! $merchant->commission !!}</td>
                                                    <td>{!! ($merchant->status == "1")? "Compte Actif" : "Compte inactif" !!}</td>
                                                    <td>
                                                        <form action="{{ route('updateMerchants') }}" method="post">
                                                            @csrf
                                                            <div class="header form-group">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                    <input type="hidden" name="id_merchant" value="{!! $merchant->id !!}">
                                                                    <button type="submit" class="btn btn-primary">
                                                                        {!! ($merchant->status == "1")? "Désactiver Compte" : "Activer Compte" !!}
                                                                    </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </td>
                                                </tr>
						@endif
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="header">
                                            <p class="text-info">
                                                Pas distributeurs ou commerciaux enrégistrés pour l'instant. NSIA Vie vous remercie!!!
                                            </p>
                                        </div>
                                    @endif
                                </div>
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

				TableExport(document.getElementById("tableExport"), {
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
