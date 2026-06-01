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


        <div class="content">
            <div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                <h4 class="title">TRANSACTIONS - MARCHANDS BlèBlè</h4>
                            </div>
							<div class="content table-responsive table-full-width">
								<ul class="list-group">
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									<a href="{{ route('merchantsListAllBS') }}">Listes des souscriptions </a>
									<span class="badge badge-primary badge-pill">>></span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									<a href="{{ route('merchantsListAllBP') }}">Listes des renouvellements</a>
									<span class="badge badge-primary badge-pill">>></span>
								  </li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                <h4 class="title">TRANSACTIONS - MARCHANDS IFOH</h4>
                            </div>
							<div class="content table-responsive table-full-width">
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('merchantsListAllIS') }}">Listes des souscriptions </a>
                                    <span class="badge badge-primary badge-pill">>></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('merchantsListAllIP') }}">Listes des renouvellements</a>
                                    <span class="badge badge-primary badge-pill">>></span>
                                    </li>
                                </ul>
                            </div>
						</div>
					</div>
                </div>
                <div class="row">
                    <form action="{{ route('merchantsList') }}" method="get">
                            @csrf
                            <div class="header form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Revenir à la liste classée') }}
                                    </button>
                                    </div>
                                </div>
                            </div>
                    </form>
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
