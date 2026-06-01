<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8" />
	<link rel="apple-touch-icon" sizes="76x76" href="{{ asset('img/apple-icon.png') }}">
	<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('img/favicon.png') }}">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

	<title>Interface MQash Assurance</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />


    <!-- Bootstrap core CSS     -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" />

    <!-- Animation library for notifications   -->
    <link href="{{ asset('css/animate.min.css') }}" rel="stylesheet"/>

    <!--  Paper Dashboard core CSS    -->
    <link href="{{ asset('css/paper-dashboard.css') }}" rel="stylesheet"/>


    <!--  CSS for Demo Purpose, don't include it in your project     -->
    <link href="{{ asset('css/demo.css') }}" rel="stylesheet" />

    <link href="{{ asset('css/bootstrap-select.min.css') }}" rel="stylesheet" />


    <!--  Fonts and icons     -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link href='https://fonts.googleapis.com/css?family=Muli:400,300' rel='stylesheet' type='text/css'>
    <link href="{{ asset('css/themify-icons.css') }}" rel="stylesheet">

</head>

<style>
    table, tr{
        width : 100%;
    }
    th{
        text-align: center;
    }
</style>

<body>

<div class="wrapper">
    <div class="sidebar" data-background-color="white" data-active-color="danger">

    <!--
		Tip 1: you can change the color of the sidebar's background using: data-background-color="white | black"
		Tip 2: you can change the color of the active button using the data-active-color="primary | info | success | warning | danger"
	-->

    	<div class="sidebar-wrapper">
            <div class="logo">
                <a href="{{ url('/') }}" class="simple-text">
                @if ( Auth::user()->postname == "NSIA" )
                    <img src="{{ asset('images/nsia.jpeg') }}" alt="LOGO NSIA" width="120" height="50">
				@elseif ( Auth::user()->postname == "MQASH" )
					<img src="{{ asset('images/mqash.jpg') }}" alt="LOGO NSIA" width="120" height="50">
                @else
                    LOGO ASSUREUR
                @endif
                </a>
            </div>

            <ul class="nav"> 
                <li class="@yield('home') nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="ti-dashboard"></i>
                        <p>Accueil<span class="caret"></span></p>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                        <a class="dropdown-item" href="{{ url('/') }}">Canal Client</a> <br>
                        <a class="dropdown-item" href="{{ url('/homeDistributeur') }}">Canal Marchand</a>
                    </div>
                </li>
                <li class="@yield('trans') nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="ti-credit-card"></i>
                        <p>Souscriptions<span class="caret"></span></p>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                        <a class="dropdown-item" href="{{ url('/transaction/nep') }}">BlèBlè</a> <br>
                        <a class="dropdown-item" href="{{ url('/transaction/naf') }}">IFOH</a> <br>
                        <a class="dropdown-item" href="{{ url('/transaction/autresProduits') }}">Autres Produits NSIA VIE</a>
                    </div>
                </li>
                <li class="@yield('paie') nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="ti-money"></i>
                        <p>Renouvellements<span class="caret"></span></p>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                        <a class="dropdown-item" href="{{ url('/paiement/nep') }}">BlèBlè</a> <br>
                        <a class="dropdown-item" href="{{ url('/paiement/naf') }}">IFOH</a> <br>
                        <a class="dropdown-item" href="{{ url('/paiement/autresProduits') }}">Autres Produits NSIA VIE</a>
                    </div>
                    <!--<a href="{{ url('/transaction') }}">
                        <i class="ti-credit-card"></i>
                        <p>Transactions</p>
                    </a>-->
                </li>
                <!--li class="@yield('retrait') nav-item dropdown">
                    <a href="{{ url('/retrait/nep') }}">
                        <i class="ti-wallet"></i>
                        <p>BlèBlè - Rachat partiel</p>
                    </a>
                </li>-->
                <li class="@yield('resil') nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="ti-support"></i>
                        <p>Résiliation<span class="caret"></span></p>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                        <a class="dropdown-item" href="{{ url('/resiliation/nep') }}">BlèBlè</a> <br>
                        <a class="dropdown-item" href="{{ url('/resiliation/naf') }}">IFOH</a> <br>
                        <a class="dropdown-item" href="{{ url('/resiliation/autresProduits') }}">Autres Produits NSIA VIE</a>
                    </div>
                    <!--<a href="{{ url('/transaction') }}">
                        <i class="ti-credit-card"></i>
                        <p>Transactions</p>
                    </a>-->
                </li>
				@if ( Auth::user()->role_level == 2 )
                    <li class="@yield('distributeur') nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<i class="ti-briefcase"></i>
							<p>Marchands<span class="caret"></span></p>
						</a>
						<div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
							<a class="dropdown-item" href="{{ url('/distributeurs/transactions') }}">Transactions</a> <br>
							<a class="dropdown-item" href="{{ url('/distributeurs/enregistrement') }}">Ajout marchand</a>
						</div>
						<!--<a href="{{ url('/transaction') }}">
							<i class="ti-credit-card"></i>
							<p>Transactions</p>
						</a>-->
					</li>
					<li class="@yield('stats')">
						<a href="{{ url('/statistiques') }}">
							<i class="ti-stats-up"></i>
							<p>Statistiques</p>
						</a>
					</li>
					<li class="@yield('data')">
						<a href="{{ url('/uploadData') }}">
							<i class="ti-import"></i>
							<p>Telechargement de fichiers</p>
						</a>
                    </li>
                    @if ( Auth::user()->postname == "MQASH" )
                        <li class="@yield('mqash')">
                            <a href="{{ url('/mqash') }}">
                                <i class="ti-import"></i>
                                <p>MQash stats</p>
                            </a>
                        </li>
                    @endif
				@endif
            </ul>
    	</div>
    </div>
    @yield('content')
    </div>


</body>

    <!--   Core JS Files   -->
    <script src="{{ asset('js/jquery-1.10.2.js') }}" type="text/javascript"></script>
	<script src="{{ asset('js/bootstrap.min.js') }}" type="text/javascript"></script>
	<script src="{{ asset('js/bootstrap-select.min.js') }}" type="text/javascript"></script>

	<!--  Checkbox, Radio & Switch Plugins -->
	<script src="{{ asset('js/bootstrap-checkbox-radio.js') }}"></script>

	<!--  Charts Plugin -->
	<script src="{{ asset('js/chartist.min.js') }}"></script>

    <!--  Notifications Plugin    -->
    <script src="{{ asset('js/bootstrap-notify.js') }}"></script>

    <!--  Google Maps Plugin    -->
    <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js"></script>

    <!-- Paper Dashboard Core javascript and methods for Demo purpose -->
	<script src="{{ asset('js/paper-dashboard.js') }}"></script>

	<!-- Paper Dashboard DEMO methods, don't include it in your project! -->
	<script src="{{ asset('js/demo.js') }}"></script>

	<!-- Php/html table to excel -->
	<script src="{{ asset('js/jquery.table2excel.js') }}"></script>

	<script src="{{ asset('js/xlsx.core.min.js') }}"></script>
	<script src="{{ asset('js/Blob.js') }}"></script>
	<script src="{{ asset('js/FileSaver.js') }}"></script>
    <script src="{{ asset('js/tableexport.js') }}"></script>

	@yield('script')
</html>
