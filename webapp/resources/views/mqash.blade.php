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

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extractitons Sousciptions Revenues à partir d'une date à date</h3>
                                        <br />

                                        <form action="{{ route('mqashPost') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <table class="table">
                                                    <tr>
                                                        <td width="30%" align="right">
                                                            <label for="begin">Date de début</label> <br>
                                                            <input type="date" name="begin" id="begin" required>
                                                        </td>
                                                        <td width="30%">
                                                            <label for="produit">Produit</label> <br>
                                                            <select class="form-control form-control-sm" name="produit" style="border: 1px solid black" required>
                                                                <option>Choisir une valeur</option>
                                                                <option value="BLEBLE">BlèBlè</option>
                                                                <option value="IFOH">Ifoh</option>
                                                            </select>
                                                        </td>
                                                        <td width="30%" align="left">
                                                            <br>
                                                            <input type="submit" name="upload" class="btn btn-primary" value="Télécharger">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="40%" align="right"></td>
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
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Graphes Sousciptions Revenues à partir d'une date (durée sur une semaine)</h3>
                                        <br />

                                        <form action="{{ route('mqashPostGraphes') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <table class="table">
                                                    <tr>
                                                        <td width="30%" align="right">
                                                            <label for="begin">Date de début</label> <br>
                                                            <input type="date" name="begin" id="begin" required>
                                                        </td>
                                                        <td width="30%">
                                                            <label for="type_transaction">Type transaction</label> <br>
                                                            <select class="form-control form-control-sm" name="type_transaction" style="border: 1px solid black" required>
                                                                <option>Choisir une valeur</option>
                                                                <option value="souscriptions">BlèBlè | IFOH - Souscriptions</option>
                                                                <option value="paiements">BlèBlè | IFOH - Renouvellements</option>
                                                            </select>
                                                        </td>
                                                        <td width="30%" align="left">
                                                            <br>
                                                            <input type="submit" name="upload" class="btn btn-primary" value="Afficher Graphe">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="40%" align="right"></td>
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
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Graphes Sousciptions Revenues à partir de Décembre 2019 à mars 2020</h3>
                                        <br />

                                        <form action="{{ route('mqashPostMonthGraphes') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <table class="table">
                                                    <tr>
                                                        <td width="30%" align="right">
                                                        </td>
                                                        <td width="30%">
                                                            <label for="type_transaction">Type transaction</label> <br>
                                                            <select class="form-control form-control-sm" name="type_transaction" style="border: 1px solid black" required>
                                                                <option>Choisir une valeur</option>
                                                                <option value="souscriptions">BlèBlè | IFOH - Souscriptions</option>
                                                                <option value="paiements">BlèBlè | IFOH - Renouvellements</option>
                                                            </select>
                                                        </td>
                                                        <td width="30%" align="left">
                                                            <br>
                                                            <input type="submit" name="upload" class="btn btn-primary" value="Afficher Graphe">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="40%" align="right"></td>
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
