@extends('layouts.dashboard')

@section('home')
active
@endsection

@section('homeDistibuteur')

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
                    <a class="navbar-brand" href="{{ url('/') }}">Tableau de bord Marchands-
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
                @if ( Auth::user()->user_group == 1 )
			<div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-5">
                                        <div class="icon-big icon-warning text-center">
                                            <i class="ti-server"></i>
                                        </div>
                                    </div>
                                    <div class="col-xs-7">
                                        <div class="numbers">
                                            <p>Total Transactions (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nbrClientNaf + $nafTotalPay + $nbrClientNep + $nepTotalPay  !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-reload"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-5">
                                        <div class="icon-big icon-success text-center">
                                            <i class="ti-wallet"></i>
                                        </div>
                                    </div>
                                    <div class="col-xs-7">
                                        <div class="numbers">
                                            <p>Total Revenu</p>
                                            <h6 style="font-size:17px"><font color="red">{!! number_format((int)($nafTotalPrime + $nafTotalPaySum + $nepTotalPrime + $nepTotalPaySum)) !!} Fcfa</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-5">
                                        <div class="icon-big icon-danger text-center">
                                            <i class="ti-user"></i>
                                        </div>
                                    </div>
                                    <div class="col-xs-7">
                                        <div class="numbers">
                                            <p>Total Clients IFOH</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nbrClientNaf !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-timer"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-4">
                                        <div class="icon-big icon-info text-center">
                                            <i class="ti-user"></i>
                                        </div>
                                    </div>
                                    <div class="col-xs-8">
                                        <div class="numbers">
                                            <p>Total Clients BlèBlè</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nbrClientNep !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-reload"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
		@endif
                @if(Auth::user()->activity_flag == 0)
				<div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Transactions BlèBlè (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nbrClientNep + $nepTotalPay !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-reload"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Souscriptions BlèBlè (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nbrClientNep !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Renouvellements BlèBlè (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nepTotalPay !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-timer"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Revenu BlèBlè</p>
                                            <h6 style="font-size:17px"><font color="red">{!! number_format((int)($nepTotalPrime + $nepTotalPaySum)) !!} Fcfa</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-timer"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="row">
					<div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Transactions IFOH (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nbrClientNaf + $nafTotalPay !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Souscriptions IFOH (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nbrClientNaf !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Renouvellements IFOH (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nafTotalPay !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-reload"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Revenu IFOH</p>
                                            <h6 style="font-size:17px"><font color="red">{!! number_format((int)($nafTotalPrime + $nafTotalPaySum)) !!} Fcfa</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="row">
					<div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Souscriptions à IFOH et BlèBlè (En commun)(Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $commonClient !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Unique User</p>
                                            <h6 style="font-size:17px"><font color="red">{!! ($nbrClientNaf + $nbrClientNep ) - $commonClient !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Renouvellements (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $nbrTransaction - (($nbrClientNaf + $nbrClientNep ) - $commonClient) !!}</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Commisssion</p>
                                            <h6 style="font-size:17px"><font color="red">{!! $totalCommission !!} Fcfa</font></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    <hr />
                                    <div class="stats">
                                        <i class="ti-calendar"></i>  A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                <h4 class="title">Volume transactions par type de formule - BlèBlè (Qté)</h4>
                            </div>
							<div class="content table-responsive table-full-width">
								<ul class="list-group">
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 1 : Par semaine => 1500F
									<span class="badge badge-primary badge-pill">{!! $nbrPayWeek !!}</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 2 : Par mois => 5000F
									<span class="badge badge-primary badge-pill">{!! $nbrPayMonthOne !!}</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 3 : Par mois => 10000F
									<span class="badge badge-primary badge-pill">{!! $nbrPayMonthTwo !!}</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 4 : Paiement libre
									<span class="badge badge-primary badge-pill">{!! $nbrPayLibre !!}</span>
								  </li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                <h4 class="title">Revenu par type de formule - BlèBlè</h4>
                            </div>
							<div class="content table-responsive table-full-width">
								<ul class="list-group">
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 1 : Par semaine => 1500F
									<span class="badge badge-primary badge-pill">{!! number_format((int)$sumPayWeek) !!} Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 2 : Par mois => 5000F
									<span class="badge badge-primary badge-pill">{!! number_format((int)$sumPayMonthOne) !!} Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 3 : Par mois => 10000F
									<span class="badge badge-primary badge-pill">{!! number_format((int)$sumPayMonthTwo) !!} Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 4 : Paiement libre
									<span class="badge badge-primary badge-pill">{!! number_format((int)$sumPayLibre) !!} Fcfa</span>
								  </li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                <h4 class="title">Volume transactions par type de formule - IFOH (Qté)</h4>
                            </div>
							<div class="content table-responsive table-full-width">
								<ul class="list-group">
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 1 : Par mois => 1000F
									<span class="badge badge-primary badge-pill">{!! $nbrPayMonth !!}</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 2 : Par trimestre => 3000F
									<span class="badge badge-primary badge-pill">{!! $nbrPayThreeMonth !!}</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 3 : Par an => 12000F
									<span class="badge badge-primary badge-pill">{!! $nbrPayYear !!}</span>
								  </li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                <h4 class="title">Revenu par type de formule - IFOH</h4>
                            </div>
							<div class="content table-responsive table-full-width">
								<ul class="list-group">
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 1 : Par mois => 1000F
									<span class="badge badge-primary badge-pill">{!! number_format((int)$sumPayMonth) !!} Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 2 : Par trimestre => 3000F
									<span class="badge badge-primary badge-pill">{!! number_format((int)$sumPayThreeMonth) !!} Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 3 : Par an => 12000F
									<span class="badge badge-primary badge-pill">{!! number_format((int)$sumPayYear) !!} Fcfa</span>
								  </li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				@endif
				<div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Courbe évolutive des souscriptions </h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartHours" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i>BlèBlè
                                        <i class="fa fa-circle text-warning"></i> IFOH
                                    </div>
                                    <hr>
                                    <div class="stats">
                                        <i class="ti-reload"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Courbe évolutive des renouvellements</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartRenouv" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i>BlèBlè
                                        <i class="fa fa-circle text-warning"></i> IFOH
                                    </div>
                                    <hr>
                                    <div class="stats">
                                        <i class="ti-reload"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-md-12">
                        <div class="card ">
                            <div class="header">
                                <h4 class="title">Courbe évolutive du chiffre d'affaire</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartActivity"></div>

                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i>BlèBlè
                                        <i class="fa fa-circle text-warning"></i> IFOH
                                    </div>
                                    <hr>
                                    <div class="stats">
                                        <i class="ti-reload"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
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

@section('script')
	<script type="text/javascript">
    	$(document).ready(function(){

			var nepSous = ["{!! $nepMonthsSous[0] !!}", "{!! $nepMonthsSous[1] !!}", "{!! $nepMonthsSous[2] !!}", "{!! $nepMonthsSous[3] !!}", "{!! $nepMonthsSous[4] !!}", "{!! $nepMonthsSous[5] !!}", "{!! $nepMonthsSous[6] !!}", "{!! $nepMonthsSous[7] !!}", "{!! $nepMonthsSous[8] !!}", "{!! $nepMonthsSous[9] !!}", "{!! $nepMonthsSous[10]!!}", "{!! $nepMonthsSous[11] !!}"]
			var nafSous = ["{!! $nafMonthsSous[0] !!}", "{!! $nafMonthsSous[1] !!}", "{!! $nafMonthsSous[2] !!}", "{!! $nafMonthsSous[3] !!}", "{!! $nafMonthsSous[4] !!}", "{!! $nafMonthsSous[5] !!}", "{!! $nafMonthsSous[6] !!}", "{!! $nafMonthsSous[7] !!}", "{!! $nafMonthsSous[8] !!}", "{!! $nafMonthsSous[9] !!}", "{!! $nafMonthsSous[10] !!}", "{!! $nafMonthsSous[11] !!}"]
			var nbrSous = {!! $nbrClientNep + $nbrClientNaf !!}

			var nepPay = ["{!! $nepMonthsPay[0] !!}", "{!! $nepMonthsPay[1] !!}", "{!! $nepMonthsPay[2] !!}", "{!! $nepMonthsPay[3] !!}", "{!! $nepMonthsPay[4] !!}", "{!! $nepMonthsPay[5] !!}", "{!! $nepMonthsPay[6] !!}", "{!! $nepMonthsPay[7] !!}", "{!! $nepMonthsPay[8] !!}", "{!! $nepMonthsPay[9] !!}", "{!! $nepMonthsPay[10]!!}", "{!! $nepMonthsPay[11] !!}"]
			var nafPay = ["{!! $nafMonthsPay[0] !!}", "{!! $nafMonthsPay[1] !!}", "{!! $nafMonthsPay[2] !!}", "{!! $nafMonthsPay[3] !!}", "{!! $nafMonthsPay[4] !!}", "{!! $nafMonthsPay[5] !!}", "{!! $nafMonthsPay[6] !!}", "{!! $nafMonthsPay[7] !!}", "{!! $nafMonthsPay[8] !!}", "{!! $nafMonthsPay[9] !!}", "{!! $nafMonthsPay[10] !!}", "{!! $nafMonthsPay[11] !!}"]
			var nbrPay = {!! $nepTotalPay + $nafTotalPay !!}

			var caNep = ["{!! $nepMonthsPrimeSum[0] +  $nepMonthsPaySum[0]!!}", "{!! $nepMonthsPrimeSum[1] + $nepMonthsPaySum[1] !!}", "{!! $nepMonthsPrimeSum[2] + $nepMonthsPaySum[2] !!}", "{!! $nepMonthsPrimeSum[3]+ $nepMonthsPaySum[3] !!}", "{!! $nepMonthsPrimeSum[4]+ $nepMonthsPaySum[4] !!}", "{!! $nepMonthsPrimeSum[5]+ $nepMonthsPaySum[5] !!}", "{!! $nepMonthsPrimeSum[6]+ $nepMonthsPaySum[6] !!}", "{!! $nepMonthsPrimeSum[7]+ $nepMonthsPaySum[7] !!}", "{!! $nepMonthsPrimeSum[8]+ $nepMonthsPaySum[8] !!}", "{!! $nepMonthsPrimeSum[9] + $nepMonthsPaySum[9] !!}", "{!! $nepMonthsPrimeSum[10] + $nepMonthsPaySum[10] !!}", "{!! $nepMonthsPrimeSum[11]+ $nepMonthsPaySum[11] !!}"]
			var caNaf = ["{!! $nafMonthsPrimeSum[0] + $nafMonthsPaySum[0] !!}", "{!!  $nafMonthsPrimeSum[1] + $nafMonthsPaySum[1] !!}", "{!! $nafMonthsPrimeSum[2] + $nafMonthsPaySum[2] !!}", "{!! $nafMonthsPrimeSum[3] + $nafMonthsPaySum[3] !!}", "{!! $nafMonthsPrimeSum[4] + $nafMonthsPaySum[4] !!}", "{!! $nafMonthsPrimeSum[5] + $nafMonthsPaySum[5] !!}", "{!! $nafMonthsPrimeSum[6] + $nafMonthsPaySum[6] !!}", "{!! $nafMonthsPrimeSum[7] + $nafMonthsPaySum[7] !!}", "{!! $nafMonthsPrimeSum[8] + $nafMonthsPaySum[8] !!}", "{!! $nafMonthsPrimeSum[9] + $nafMonthsPaySum[9] !!}", "{!! $nafMonthsPrimeSum[10] + $nafMonthsPaySum[10] !!}", "{!! $nafMonthsPrimeSum[11] + $nafMonthsPaySum[11] !!}"]

			var caTotal = {!! $nepTotalPrime + $nepTotalPaySum + $nafTotalPrime + $nafTotalPaySum !!}

        	demo.initChartist(
						nepSous.join(','),
						nafSous.join(','),
						nbrSous,
						nepPay.join(','),
						nafPay.join(','),
						nbrPay,
						caNep.join(','),
						caNaf.join(','),
						caTotal);

        	/*$.notify({
            	icon: 'ti-gift',
            	message: "Welcome to <b>Paper Dashboard</b> - a beautiful Bootstrap freebie for your next project."

            },{
                type: 'success',
                timer: 4000
            });*/

    	});
	</script>
@endsection
