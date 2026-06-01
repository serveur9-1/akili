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
active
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
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extraction des prestations BlèBlè</h3>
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
                                                            <input type="hidden" name="ops" value="ResiliationBLEBLE">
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
                            <div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                <h4 class="title">DEMANDES DE PRESATIONS BlèBlè</h4>
                            </div>
							<div class="content table-responsive table-full-width">
                                    <div class="">
										<fieldset>
											<form method="post" action="{{ route('nepresiliation') }}" >
												@csrf
												<div class="header form-group">
													<div class="row">
														<div class="col">
															<div class="row">
																<div class="col-sm-3">
																	<label for="clientnep">Entrer le numéro ou nom du client</label>
																	<input type="text" name="clientnep" id="clientnep" required>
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
                                        <div class="content table-responsive table-full-width">
                                            @if ( !empty($prestations[0]))
                                                    <table class="table table-striped">
                                                        <thead class="bg-info">
                                                            <th colspan="3" scope="col" style="border-right : 1px solid white;">SOUSCRIPTEUR</th>
                                                            <th colspan="2" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">BENEFICIAIRE EN CAS DE DECES</th>
                                                            <th colspan="3" scope="col" style="border-left : 1px solid white;">MONTANT, TYPE ET DATES DE RETRAIT</th>
                                                        </thead>
                                                        <tbody>
                                                            <tr style="background-color:#FFD700; padding-bottom:10px;">
                                                                <td>Référence</td>
                                                                <td>Numéro</td>
                                                                <td style="border-right : 1px solid lightblue;">Nom & Prénoms</td>
                                                                <td style="border-left : 1px solid lightblue;">Nom & Prénoms</td>
                                                                <td style="border-right : 1px solid lightblue;">Numéro</td>
                                                                <th style="border-left : 1px solid lightblue;">Primes</th>
                                                                <th>Type</th>
                                                                <th>Date de retrait</th>
                                                            </tr>
                                                            @foreach ($prestations as $prestation)
								<tr>
                                                                <td style="font-size: 11px; font-weight: bold">{!! $prestation->REFERENCE_RETRAIT !!}</td>
                                                                <td style="font-size: 11px; font-weight: bold">225 {!! $prestation->MSISDN !!}</td>
                                                                <td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $prestation->LAST_NAME.' '.$prestation->FIRST_NAME !!}</td>
                                                                <td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold">{!! $prestation->NOM_BENEFICIAIRE !!}</td>
                                                                <td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">225 {!! $prestation->TELEPHONE_BENEFICIAIRE !!}</td>
                                                                <td style="text-align:center; font-size: 11px; font-weight: bold">{!! $prestation->MONTANT_RETRAIT !!}</td>
                                                                <td style="border-left : 1px solid lightblue; text-align:center; font-size: 11px; font-weight: bold">{!! $prestation->TYPE_RETRAIT !!}</td>
                                                                <td style="text-align:center; font-size: 11px; font-weight: bold">{!! $prestation->DATE_RETRAIT !!}</td>
                                                            </tr>
							    @endforeach
                                                        </tbody>
                                                    </table>
                                                    {!! $prestations->links() !!}
                                                @else
                                                    <div class="header">
                                                        <p class="text-info">
                                                            Pas de prestations effectuées. NSIA Vie vous remercie!!!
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
