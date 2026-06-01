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

@endsection

@section('mqash')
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
                @if( $type_transaction === "souscriptions" )
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="header">
                                    <h4 class="title">Courbe évolutive des souscriptions (Qte) du {!! $beginDateString !!} au {!! $endDateString !!}</h4>
                                    <p class="category"></p>
                                </div>
                                <div class="content">
                                    <div id="chartSousQte" class="ct-chart"></div>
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
                                    <h4 class="title">Courbe évolutive du revenu - Souscriptions (Fcfa) du {!! $beginDateString !!} au {!! $endDateString !!}</h4>
                                    <p class="category"></p>
                                </div>
                                <div class="content">
                                    <div id="chartSousXof" class="ct-chart"></div>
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
                @elseif( $type_transaction === "paiements" )
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="header">
                                    <h4 class="title">Courbe évolutive des renouvellements (Qte) du {!! $beginDateString !!} au {!! $endDateString !!}</h4>
                                    <p class="category"></p>
                                </div>
                                <div class="content">
                                    <div id="chartPayQte" class="ct-chart"></div>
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
                                    <h4 class="title">Courbe évolutive du revenu - Renouvellements (Fcfa) du {!! $beginDateString !!} au {!! $endDateString !!}</h4>
                                    <p class="category"></p>
                                </div>
                                <div class="content">
                                    <div id="chartPayXof" class="ct-chart"></div>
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
    	$(document).ready(function(){

            var type = "{!! $type_transaction !!}";

            var dates = ["{!! $intervalDate[0] !!}", "{!! $intervalDate[1] !!}", "{!! $intervalDate[2] !!}", "{!! $intervalDate[3] !!}", "{!! $intervalDate[4] !!}", "{!! $intervalDate[5] !!}", "{!! $intervalDate[6] !!}"]

            var nepQte = ["{!! $nepQte[0] !!}", "{!! $nepQte[1] !!}", "{!! $nepQte[2] !!}", "{!! $nepQte[3] !!}", "{!! $nepQte[4] !!}", "{!! $nepQte[5] !!}", "{!! $nepQte[6] !!}"]
            var maxNepQte = Math.max(...nepQte)

            var nafQte = ["{!! $nafQte[0] !!}", "{!! $nafQte[1] !!}", "{!! $nafQte[2] !!}", "{!! $nafQte[3] !!}", "{!! $nafQte[4] !!}", "{!! $nafQte[5] !!}", "{!! $nafQte[6] !!}"]
            var maxNafQte = Math.max(...nafQte)

            var maxQte = Math.max(maxNepQte, maxNafQte)

            var nepRev = ["{!! $nepRev[0] !!}", "{!! $nepRev[1] !!}", "{!! $nepRev[2] !!}", "{!! $nepRev[3] !!}", "{!! $nepRev[4] !!}", "{!! $nepRev[5] !!}", "{!! $nepRev[6] !!}"]
            var maxNepRev = Math.max(...nepRev)

            var nafRev = ["{!! $nafRev[0] !!}", "{!! $nafRev[1] !!}", "{!! $nafRev[2] !!}", "{!! $nafRev[3] !!}", "{!! $nafRev[4] !!}", "{!! $nafRev[5] !!}", "{!! $nafRev[6] !!}"]
            var maxNafRev = Math.max(...nafRev)

            var maxRev = Math.max(maxNepRev, maxNafRev)

            if(type === "souscriptions"){

                demo.initChartistGraphSous(
                    dates.join(","),
                    nepQte.join(","),
                    nafQte.join(","),
                    maxQte,
                    nepRev.join(","),
                    nafRev.join(","),
                    maxRev
                );

            }else if(type === "paiements"){
                demo.initChartistGraphPay(
                    dates.join(","),
                    nepQte.join(","),
                    nafQte.join(","),
                    maxQte,
                    nepRev.join(","),
                    nafRev.join(","),
                    maxRev
                );
            }

    	});
	</script>
@endsection
