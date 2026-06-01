@extends('layouts.auth')

@section('home')

@endsection

@section('homeDistributeur')
bg-gradient-success
@endsection

@section('blebleSouscription')

@endsection

@section('content')
    <?php setlocale(LC_MONETARY, 'en_US'); ?>

    <div class="container-fluid py-4">

        @if ( Auth::user()->user_group == 1 ) 
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                        <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
                            <i class="material-icons opacity-10">weekend</i>
                        </div>
                        <div class="text-end pt-1">
                            <p class="text-sm mb-0 text-capitalize">Total Transactions (Qté)</p>
                            <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nbrClientNaf + $nafTotalPay + $nbrClientNep + $nepTotalPay) !!}</h4>
                        </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                                <i class="material-icons opacity-10">weekend</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Revenu</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format((int)($nafTotalPrime + $nafTotalPaySum + $nepTotalPrime + $nepTotalPaySum)) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                                <i class="material-icons opacity-10">person</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Clients IFOH</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nbrClientNaf) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                                <i class="material-icons opacity-10">person</i>
                            </div>
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Clients BlèBlè</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nbrClientNep) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <br>
        @endif

        @if(Auth::user()->activity_flag == 0)
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Transactions BlèBlè (Qté)</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nbrClientNep + $nepTotalPay) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Souscriptions BlèBlè (Qté)</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nbrClientNep) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Renouvellements BlèBlè (Qté)</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nepTotalPay) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Revenu BlèBlè</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format((int)($nepTotalPrime + $nepTotalPaySum)) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Transactions IFOH (Qté)</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nbrClientNaf + $nafTotalPay) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Souscriptions IFOH (Qté)</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nbrClientNaf) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Renouvellements IFOH (Qté)</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nafTotalPay) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Revenu IFOH</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format((int)($nafTotalPrime + $nafTotalPaySum)) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Souscriptions à IFOH et BlèBlè (En commun)(Qté)</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($commonClient) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Unique User</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format(($nbrClientNaf + $nbrClientNep) - $commonClient) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Renouvellements (Qté)</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($nbrTransaction - (($nbrClientNaf + $nbrClientNep) - $commonClient)) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card">
                        <div class="card-header p-3 pt-2">
                            <div class="text-end pt-1">
                                <p class="text-sm mb-0 text-capitalize">Total Commisssion</p>
                                <h4 class="mb-0 text-danger text-sm font-weight-bolder">{!! number_format($totalCommission) !!}</h4>
                            </div>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <p class="mb-0">
                                <i class="fa fa-calendar"></i> A date du <script>document.write(new Date().toLocaleDateString('fr'))</script>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <br>

        <footer class="footer py-4  ">
            <div class="container-fluid">
            <div class="row align-items-center justify-content-lg-between">
                <div class="col-lg-6 mb-lg-0 mb-4">
                <div class="copyright text-center text-sm text-muted text-lg-start">
                    © <script>
                    document.write(new Date().getFullYear())
                    </script>,
                    Copyright
                    <a href="http://www.akilicorp.com/" class="font-weight-bold" target="_blank">MQash</a>
                </div>
                </div>
                <div class="col-lg-6">
                <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                    <li class="nav-item">
                    <a href="http://www.akilicorp.com/" class="nav-link text-muted" target="_blank">Licences</a>
                    </li>
                    <li class="nav-item">
                    <a href="http://www.akilicorp.com/" class="nav-link text-muted" target="_blank">MQash</a>
                    </li>
                </ul>
                </div>
            </div>
            </div>
        </footer>
    </div>
@endsection