@extends('layouts.dashboard')

@section('home')

@endsection

@section('trans')

@endsection

@section('stats')
active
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
                    <a class="btn btn-info" href="{{ URL::previous() }}">Retour</a>
                </div>
                <br>
				@if($trans == "BlèBlè")
		        <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extraction des contrats {!! $trans !!}</h3>
                                        <br />

                                        <table class="table">
                                            <tr>
                                                <td width="10%" align="right">

                                                </td>
                                                <td  width="80" align="center">
                                                    <a href="{{ route('excel-file',['type'=>'xls', 'ops'=>'contratBlèBlè']) }}">Télécharger Excel xls</a> |
                                                    <a href="{{ route('excel-file',['type'=>'xlsx', 'ops'=>'contratBlèBlè']) }}">Télécharger Excel xlsx</a> |
                                                    <a href="{{ route('excel-file',['type'=>'csv', 'ops'=>'contratBlèBlè']) }}">Télécharger CSV</a>
                                                </td>
                                                <td  width="10%">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="10%" align="right"></td>
                                                <td width="80"><span class="text-muted"></span></td>
                                                <td width="10%" align="left"></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                @if($case == "renouv")
                                    <h4 class="title">ETAT DES CONTRATS DES SOUSCRIPTEURS AYANT EFFECTUE DES COTISATIONS(clients en impayé et à jour) - BléBlé</h4>
                                @elseif($case == "notRenouv")
                                    <h4 class="title">ETAT DES CONTRATS DES SOUSCRIPTEURS N'AYANT EFFECTUE AUCUNE COTISATION(clients en impayé) - BléBlé</h4>
                                @else
                                    <h4 class="title">Désolé vous avez effectué une demande qui n'est pas gérée par le système. Nsia Vie vous remercie!!!</h4>
                                @endif
                            </div>
                            @if($case == "renouv" || $case == "notRenouv")
                                <div class="content table-responsive table-full-width">
                                    <fieldset>
                                        <form method="post" action="{{route('etatContratNepSearch')}}" >
                                            @csrf
                                            <div class="header form-group">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="clientnep">Entrer le nom ou numéro du client </label>
                                                                <input type="text" name="clientnep" id="clientnep" required>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="beginep">Date de début</label> <br>
                                                                <input type="date" name="beginep" id="beginep" required>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <label for="endnep">Date de fin</label> <br>
                                                                <input type="date" name="endnep" id="endnep" required>
                                                                <input type="hidden" name="ops" value="{{ $case }}">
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
                                    @if( !empty($nepContratStates[0] ))
                                        <table class="table table-striped">
                                            <thead class="bg-info">
                                                <th>Numéro</th>
                                                <th>Nom & Prénoms</th>
                                                <th>Date de naissance</th>
                                                <th>Nom Bénéficiaire</th>
                                                <th>Numéro Bénéficiaire</th>
                                                <th>Date</th>
                                                <th>Etat_contrats</th>
                                            </thead>
                                            <tbody>
                                                @foreach ($nepContratStates as $nepContratState)
                                                    <tr>
                                                        <td>225 {!! $nepContratState["NUMERO_TELEPHONE_SOUSCRIPTEUR"] !!}</td>
                                                        <td>{!! $nepContratState["NOM_SOUSCRIPTEUR"].' '.$nepContratState["PRENOM_SOUSCRIPTEUR"] !!}</td>
                                                        <td>{!! $nepContratState["DATE_NAISSANCE_SOUSCRIPTEUR"] !!}</td>
                                                        <td>{!! $nepContratState["NOM_BENEFICIAIRE"] !!}</td>
                                                        <td>225 {!! $nepContratState["TELEPHONE_BENEFICIAIRE"] !!}</td>
                                                        <td style="text-align: center;">{!! $nepContratState["DATE_SOUSCRIPTION"] !!}</td>
                                                        @if($case == "renouv")
                                                            @if(((int)$nepContratState["TOTAL_PAIEMENT"] !=0) && ((int)$nepContratState["TOTAL_PAIEMENT"] >= (ceil((int)$nepContratState["NBR_JOUR_SOUSCRIPTION"]/30) * (int)$littlePay)))
                                                                <td style="text-align: center;">A jour</td>
                                                            @else
                                                                <td style="text-align: center;">Impayé</td>
                                                            @endif
                                                        @elseif($case == "notRenouv")
                                                            <td style="text-align: center;">Impayé</td>
                                                        @endif
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                        {!! $nepContratStates->render() !!}
                                    @else
                                        <div class="header">
                                            <p class="text-info">
                                                Pas de trasantions effectuées. NSIA Vie vous remercie!!!
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endif
						</div>
					</div>
				</div>
                @elseif($trans == "IFOH")
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extraction des contrats {!! $trans !!}</h3>
                                        <br />

                                        <table class="table">
                                            <tr>
                                                <td width="10%" align="right">

                                                </td>
                                                <td  width="80" align="center">
                                                    <a href="{{ route('excel-file',['type'=>'xls', 'ops'=>'contratIFOH']) }}">Télécharger Excel xls</a> |
                                                    <a href="{{ route('excel-file',['type'=>'xlsx', 'ops'=>'contratIFOH']) }}">Télécharger Excel xlsx</a> |
                                                    <a href="{{ route('excel-file',['type'=>'csv', 'ops'=>'contratIFOH']) }}">Télécharger CSV</a>
                                                </td>
                                                <td  width="10%">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="10%" align="right"></td>
                                                <td width="80"><span class="text-muted"></span></td>
                                                <td width="10%" align="left"></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
								<h4 class="title">ETAT DES CONTRATS DES SOUSCRIPTEURS(clients en impayé et à jour) - IFOH</h4>
								<!--<br>
								<button id="myButton" class="btn">Générer les extensions d'export</button>-->
							</div>
							<div class="content table-responsive table-full-width">
								<fieldset>
                                    <form method="post" action="{{route('etatContratNafSearch')}}" >
                                        @csrf
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="nafclient">Entrer le nom ou numéro du client </label>
                                                            <input type="text" name="nafClient" id="nafclient" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="nafbegin">Date de début</label> <br>
                                                            <input type="date" name="nafBegin" id="nafbegin" required>
                                                        </div>
                                                        <div class="col-sm-3">
                                                            <label for="nafend">Date de fin</label> <br>
                                                            <input type="date" name="nafEnd" id="nafend" required>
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
								@if( !empty($nafContratStates[0] ))
									<table class="table table-striped">
										<thead class="bg-info">
											<th>Numéro</th>
											<th>Nom & Prénoms</th>
											<th>Date de naissance</th>
											<th>Nom Bénéficiaire</th>
											<th>Numéro Bénéficiaire</th>
											<th>Prime</th>
											<th>Date</th>
											<th>Etat_contrats</th>
										</thead>
										<tbody>
											@foreach ($nafContratStates as $nafContratState)
												<?php
													$nowTemp = date('Y-m-d');
													$nowNaf = DateTime::createFromFormat('Y-m-d', $nowTemp);
													$dateNaf = DateTime::createFromFormat('Y-m-d', $nafContratState->PROCHAIN_PAIEMENT);
												?>
												<tr>
													<td>225 {!! $nafContratState->MSISDN !!}</td>
													<td>{!! $nafContratState->LAST_NAME.' '.$nafContratState->FIRST_NAME!!}</td>
													<td>{!! $nafContratState->BIRTH_DATE !!}</td>
													<td>{!! $nafContratState->NOM_BENEFICIAIRE !!}</td>
													<td>255 {!! $nafContratState->TELEPHONE_BENEFICIAIRE !!}</td>
													<td>{!! $nafContratState->MONTANT_SOUSCRIPTION !!}</td>
													<td style="text-align: center;">{!! $nafContratState->DATE_SOUSCRIPTION !!}</td>
													@if( $dateNaf >= $nowNaf)
														<td style="text-align: center;">A jour</td>
													@else
														<td style="text-align: center;">Impayé</td>
													@endif
												</tr>
											@endforeach
										</tbody>
									</table>
									{!! $nafContratStates->links() !!}
								@else
                                    <div class="header">
                                        <p class="text-info">
                                            Pas de trasantions effectuées. NSIA Vie vous remercie!!!
                                        </p>
                                    </div>
                                @endif
							</div>
						</div>
					</div>
				</div>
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
	var name = "Contrat{!! $trans !!}-"+ new Date().toLocaleDateString().replace("/", "").replace("/", "")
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
