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
                                <h4 class="title">BlèBlè - Courbe évolutive des souscriptions (Qte) de Décembre 2019 à Mars 2020</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartSousQteBleBle" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i>BlèBlè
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
                                <h4 class="title"> Ifoh - Courbe évolutive des souscriptions (Qte) de Décembre 2019 à Mars 2020</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartSousQteIfoh" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i> IFOH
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
                                <h4 class="title">BlèBlè - Courbe évolutive du revenu - Souscriptions (Fcfa) de Décembre 2019 à Mars 2020</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartSousXofBleBle" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i>BlèBlè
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
                                <h4 class="title">Ifoh - Courbe évolutive du revenu - Souscriptions (Fcfa) de Décembre 2019 à Mars 2020</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartSousXofIfoh" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i> IFOH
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
                                <h4 class="title">BlèBlè - Courbe évolutive des renouvellements (Qte) de Décembre 2019 à Mars 2020</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartPayQteBleble" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i>BlèBlè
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
                                <h4 class="title">Ifoh - Courbe évolutive des renouvellements (Qte) de Décembre 2019 à Mars 2020</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartPayQteIfoh" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i> IFOH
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
                                <h4 class="title"> BlèBlè - Courbe évolutive du revenu - Renouvellements (Fcfa) de Décembre 2019 à Mars 2020</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartPayXofBleble" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i>BlèBlè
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
                                <h4 class="title"> Ifoh - Courbe évolutive du revenu - Renouvellements (Fcfa) de Décembre 2019 à Mars 2020</h4>
                                <p class="category"></p>
                            </div>
                            <div class="content">
                                <div id="chartPayXofIfoh" class="ct-chart"></div>
                                <div class="footer">
                                    <div class="chart-legend">
                                        <i class="fa fa-circle text-info"></i> IFOH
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

            var dates = ["Décembre 2019", "Janvier 2020", "Février 2020", "Mars 2020"]

            var nepQte = ["{!! $nepQte[0] !!}", "{!! $nepQte[1] !!}", "{!! $nepQte[2] !!}", "{!! $nepQte[3] !!}"]
            var maxNepQte = Math.max(...nepQte)

            var nafQte = ["{!! $nafQte[0] !!}", "{!! $nafQte[1] !!}", "{!! $nafQte[2] !!}", "{!! $nafQte[3] !!}"]
            var maxNafQte = Math.max(...nafQte)

            var maxQte = Math.max(maxNepQte, maxNafQte)

            var nepRev = ["{!! $nepRev[0] !!}", "{!! $nepRev[1] !!}", "{!! $nepRev[2] !!}", "{!! $nepRev[3] !!}"]
            var maxNepRev = Math.max(...nepRev)

            var nafRev = ["{!! $nafRev[0] !!}", "{!! $nafRev[1] !!}", "{!! $nafRev[2] !!}", "{!! $nafRev[3] !!}"]
            var maxNafRev = Math.max(...nafRev)

            var maxRev = Math.max(maxNepRev, maxNafRev)

            if(type === "souscriptions"){

                demo.initChartistGraphSousBleble(
                    dates.join(","),
                    nepQte.join(","),
                    maxNepQte,
                    nepRev.join(","),
                    maxNepRev
                );

                demo.initChartistGraphSousIfoh(
                    dates.join(","),
                    nafQte.join(","),
                    maxNafQte,
                    nafRev.join(","),
                    maxNafRev
                );

            }else if(type === "paiements"){

                demo.initChartistGraphPayBleble(
                    dates.join(","),
                    nepQte.join(","),
                    maxQte,
                    nepRev.join(","),
                    maxRev
                );

                demo.initChartistGraphPayIfoh(
                    dates.join(","),
                    nafQte.join(","),
                    maxQte,
                    nafRev.join(","),
                    maxRev
                );
            }

    	});
	</script>
@endsection
