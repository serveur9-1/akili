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
				@if($trans == "BlèBlè")
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
									<h4 class="title">ETAT FINANCIER PORTEFEUILLE Blèblè</h4>
									<br>
									<button id="myButton" class="btn">Générer les extensions d'export</button>
                                </div>

                                <div class="header">
                                    <h3 align="center">Selection de l'année d'exercice - Année choisie : {{ $value }}</h3>
                                    <br />
                                    <form action="{{ route('etatFinanPortNepPost') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <table class="table">
                                                <tr>
                                                    <td width="30%" align="right">

                                                    </td>
                                                    <td  width="30" align="center">
                                                        <select class="form-control form-control-sm" style="border: 1px solid black" name="value" required>
                                                            <option value="2018">Choisir une valeur</option>
                                                            <?php
                                                                for ($i = 2018; $i <= 2099; $i++) {
                                                            ?>
                                                                <option value="{{ $i }}">{{ $i }}</option>
                                                            <?php
                                                                }
                                                            ?>
                                                        </select>
                                                    </td>
                                                    <td  width="30%">
                                                        <input type="submit" name="send" class="btn btn-primary" value="Rafraichir">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="30%" align="right"></td>
                                                    <td width="30"><span class="text-muted"></span></td>
                                                    <td width="30%" align="left"></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </form>
                                </div>

								<div class="content table-responsive table-full-width">
									<table class="table table-striped">
										<thead class="bg-info">
											<th style="text-align: left;">Mois</th>
											<th style="text-align: left;">Nombre de souscription (Transaction)</th>
											<th style="text-align: left;">Total souscription payé (FCFA)</th>
											<th style="text-align: left;">Nombre de renouvellement (Transaction)</th>
											<th style="text-align: left;">Total renouvellement (FCFA)</th>
											<th>C A TOTAL</th>
										</thead>
										<tbody>
											<?php $nepStep = 0; ?>
											@foreach ($nepMonthsSous as $nepMonthsSou)
												<tr>
													<td>{!! $months[$nepStep] !!}</td>
													<td>{!! $nepMonthsSou !!}</td>
													<td>{!! $nepMonthsPrime[$nepStep] !!}</td>
													<td>{!! $nepMonthsRenouv[$nepStep] !!}</td>
													<td>{!! $nepMonthsPay[$nepStep] !!}</td>
													<td>{!! $nepMonthsPrime[$nepStep] + $nepMonthsPay[$nepStep] !!}</td>
												</tr>
												<?php $nepStep++; ?>
											@endforeach
											<tr>
												<td>TOTAL ANNUEL</td>
												<td>{!! $nepTotalSous !!}</td>
												<td>{!! $nepTotalPrime !!}</td>
												<td>{!! $nepTotalRenouv !!}</td>
												<td>{!! $nepTotalPay !!}</td>
												<td>{!! $nepTotalPrime + $nepTotalPay !!}</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				@elseif($trans == "IFOH")
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="header"  style="background-color:#FFD700; padding-bottom:10px;">
									<h4 class="title">ETAT FINANCIER PORTEFEUILLE IFOH</h4>
									<br>
									<button id="myButton" class="btn">Générer les extensions d'export</button>
                                </div>
                                <div class="header">
                                    <h3 align="center">Selection de l'année d'exercice - Année choisie : {{ $value }}</h3>
                                    <br />
                                    <form action="{{ route('etatFinanPortNafPost') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <table class="table">
                                                <tr>
                                                    <td width="30%" align="right">

                                                    </td>
                                                    <td  width="30" align="center">
                                                        <select class="form-control form-control-sm" style="border: 1px solid black" name="value" required>
                                                            <option value="2018">Choisir une valeur</option>
                                                            <?php
                                                                for ($i = 2018; $i <= 2099; $i++) {
                                                            ?>
                                                                <option value="{{ $i }}">{{ $i }}</option>
                                                            <?php
                                                                }
                                                            ?>
                                                        </select>
                                                    </td>
                                                    <td  width="30%">
                                                        <input type="submit" name="send" class="btn btn-primary" value="Rafraichir">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="30%" align="right"></td>
                                                    <td width="30"><span class="text-muted"></span></td>
                                                    <td width="30%" align="left"></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </form>
                                </div>
								<div class="content table-responsive table-full-width">
									<table class="table table-striped">
										<thead class="bg-info">
											<th style="text-align: left;">Mois</th>
											<th style="text-align: left;">Nombre de souscription (Transaction)</th>
											<th style="text-align: left;">Total souscription payé (FCFA)</th>
											<th style="text-align: left;">Nombre de renouvellement (Transaction)</th>
											<th style="text-align: left;">Total renouvellement (FCFA)</th>
											<th style="text-align: left;">C A TOTAL</th>
										</thead>
										<tbody>
											<?php $nafStep = 0; ?>
											@foreach ($nafMonthsSous as $nafMonthsSou)
												<tr>
													<td>{!! $months[$nafStep] !!}</td>
													<td>{!! $nafMonthsSou !!}</td>
													<td>{!! $nafMonthsPrime[$nafStep] !!}</td>
													<td>{!! $nafMonthsRenouv[$nafStep] !!}</td>
													<td>{!! $nafMonthsPay[$nafStep] !!}</td>
													<td>{!! $nafMonthsPrime[$nafStep] + $nafMonthsPay[$nafStep]  !!}</td>
												</tr>
												<?php $nafStep++; ?>
											@endforeach
											<tr>
												<td>TOTAL ANNUEL</td>
												<td>{!! $nafTotalSous !!}</td>
												<td>{!! $nafTotalPrime !!}</td>
												<td>{!! $nafTotalRenouv !!}</td>
												<td>{!! $nafTotalPay !!}</td>
												<td>{!! $nafTotalPrime + $nafTotalPay !!}</td>
											</tr>
										</tbody>
									</table>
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
	var name = "Etat{!! $trans !!}-"+ new Date().toLocaleDateString().replace("/", "").replace("/", "")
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
