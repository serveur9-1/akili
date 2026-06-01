<?php $__env->startSection('home'); ?>
active
<?php $__env->stopSection(); ?>

<?php $__env->startSection('homeDistibuteur'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('trans'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('stats'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('data'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('paie'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('retrait'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('resil'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('distributeur'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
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
                    <a class="navbar-brand" href="<?php echo e(url('/')); ?>">Tableau de bord Marchands-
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
                                    <p><?php echo e(Auth::user()->name); ?> <span class="caret"></span></p>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <?php echo e(__('Se déconnecter')); ?>

                                    </a>

                                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                                        <?php echo csrf_field(); ?>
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
                <?php if( Auth::user()->user_group == 1 ): ?>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nbrClientNaf + $nafTotalPay + $nbrClientNep + $nepTotalPay; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo number_format((int)($nafTotalPrime + $nafTotalPaySum + $nepTotalPrime + $nepTotalPaySum)); ?> Fcfa</font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nbrClientNaf; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nbrClientNep; ?></font></h6>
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
		<?php endif; ?>
                <?php if(Auth::user()->activity_flag == 0): ?>
				<div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="content">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="numbers">
                                            <p>Total Transactions BlèBlè (Qté)</p>
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nbrClientNep + $nepTotalPay; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nbrClientNep; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nepTotalPay; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo number_format((int)($nepTotalPrime + $nepTotalPaySum)); ?> Fcfa</font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nbrClientNaf + $nafTotalPay; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nbrClientNaf; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nafTotalPay; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo number_format((int)($nafTotalPrime + $nafTotalPaySum)); ?> Fcfa</font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $commonClient; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo ($nbrClientNaf + $nbrClientNep ) - $commonClient; ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $nbrTransaction - (($nbrClientNaf + $nbrClientNep ) - $commonClient); ?></font></h6>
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
                                            <h6 style="font-size:17px"><font color="red"><?php echo $totalCommission; ?> Fcfa</font></h6>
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
									<span class="badge badge-primary badge-pill"><?php echo $nbrPayWeek; ?></span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 2 : Par mois => 5000F
									<span class="badge badge-primary badge-pill"><?php echo $nbrPayMonthOne; ?></span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 3 : Par mois => 10000F
									<span class="badge badge-primary badge-pill"><?php echo $nbrPayMonthTwo; ?></span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 4 : Paiement libre
									<span class="badge badge-primary badge-pill"><?php echo $nbrPayLibre; ?></span>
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
									<span class="badge badge-primary badge-pill"><?php echo number_format((int)$sumPayWeek); ?> Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 2 : Par mois => 5000F
									<span class="badge badge-primary badge-pill"><?php echo number_format((int)$sumPayMonthOne); ?> Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 3 : Par mois => 10000F
									<span class="badge badge-primary badge-pill"><?php echo number_format((int)$sumPayMonthTwo); ?> Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 4 : Paiement libre
									<span class="badge badge-primary badge-pill"><?php echo number_format((int)$sumPayLibre); ?> Fcfa</span>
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
									<span class="badge badge-primary badge-pill"><?php echo $nbrPayMonth; ?></span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 2 : Par trimestre => 3000F
									<span class="badge badge-primary badge-pill"><?php echo $nbrPayThreeMonth; ?></span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 3 : Par an => 12000F
									<span class="badge badge-primary badge-pill"><?php echo $nbrPayYear; ?></span>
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
									<span class="badge badge-primary badge-pill"><?php echo number_format((int)$sumPayMonth); ?> Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 2 : Par trimestre => 3000F
									<span class="badge badge-primary badge-pill"><?php echo number_format((int)$sumPayThreeMonth); ?> Fcfa</span>
								  </li>
								  <li class="list-group-item d-flex justify-content-between align-items-center">
									Formule 3 : Par an => 12000F
									<span class="badge badge-primary badge-pill"><?php echo number_format((int)$sumPayYear); ?> Fcfa</span>
								  </li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
	<script type="text/javascript">
    	$(document).ready(function(){

			var nepSous = ["<?php echo $nepMonthsSous[0]; ?>", "<?php echo $nepMonthsSous[1]; ?>", "<?php echo $nepMonthsSous[2]; ?>", "<?php echo $nepMonthsSous[3]; ?>", "<?php echo $nepMonthsSous[4]; ?>", "<?php echo $nepMonthsSous[5]; ?>", "<?php echo $nepMonthsSous[6]; ?>", "<?php echo $nepMonthsSous[7]; ?>", "<?php echo $nepMonthsSous[8]; ?>", "<?php echo $nepMonthsSous[9]; ?>", "<?php echo $nepMonthsSous[10]; ?>", "<?php echo $nepMonthsSous[11]; ?>"]
			var nafSous = ["<?php echo $nafMonthsSous[0]; ?>", "<?php echo $nafMonthsSous[1]; ?>", "<?php echo $nafMonthsSous[2]; ?>", "<?php echo $nafMonthsSous[3]; ?>", "<?php echo $nafMonthsSous[4]; ?>", "<?php echo $nafMonthsSous[5]; ?>", "<?php echo $nafMonthsSous[6]; ?>", "<?php echo $nafMonthsSous[7]; ?>", "<?php echo $nafMonthsSous[8]; ?>", "<?php echo $nafMonthsSous[9]; ?>", "<?php echo $nafMonthsSous[10]; ?>", "<?php echo $nafMonthsSous[11]; ?>"]
			var nbrSous = <?php echo $nbrClientNep + $nbrClientNaf; ?>


			var nepPay = ["<?php echo $nepMonthsPay[0]; ?>", "<?php echo $nepMonthsPay[1]; ?>", "<?php echo $nepMonthsPay[2]; ?>", "<?php echo $nepMonthsPay[3]; ?>", "<?php echo $nepMonthsPay[4]; ?>", "<?php echo $nepMonthsPay[5]; ?>", "<?php echo $nepMonthsPay[6]; ?>", "<?php echo $nepMonthsPay[7]; ?>", "<?php echo $nepMonthsPay[8]; ?>", "<?php echo $nepMonthsPay[9]; ?>", "<?php echo $nepMonthsPay[10]; ?>", "<?php echo $nepMonthsPay[11]; ?>"]
			var nafPay = ["<?php echo $nafMonthsPay[0]; ?>", "<?php echo $nafMonthsPay[1]; ?>", "<?php echo $nafMonthsPay[2]; ?>", "<?php echo $nafMonthsPay[3]; ?>", "<?php echo $nafMonthsPay[4]; ?>", "<?php echo $nafMonthsPay[5]; ?>", "<?php echo $nafMonthsPay[6]; ?>", "<?php echo $nafMonthsPay[7]; ?>", "<?php echo $nafMonthsPay[8]; ?>", "<?php echo $nafMonthsPay[9]; ?>", "<?php echo $nafMonthsPay[10]; ?>", "<?php echo $nafMonthsPay[11]; ?>"]
			var nbrPay = <?php echo $nepTotalPay + $nafTotalPay; ?>


			var caNep = ["<?php echo $nepMonthsPrimeSum[0] +  $nepMonthsPaySum[0]; ?>", "<?php echo $nepMonthsPrimeSum[1] + $nepMonthsPaySum[1]; ?>", "<?php echo $nepMonthsPrimeSum[2] + $nepMonthsPaySum[2]; ?>", "<?php echo $nepMonthsPrimeSum[3]+ $nepMonthsPaySum[3]; ?>", "<?php echo $nepMonthsPrimeSum[4]+ $nepMonthsPaySum[4]; ?>", "<?php echo $nepMonthsPrimeSum[5]+ $nepMonthsPaySum[5]; ?>", "<?php echo $nepMonthsPrimeSum[6]+ $nepMonthsPaySum[6]; ?>", "<?php echo $nepMonthsPrimeSum[7]+ $nepMonthsPaySum[7]; ?>", "<?php echo $nepMonthsPrimeSum[8]+ $nepMonthsPaySum[8]; ?>", "<?php echo $nepMonthsPrimeSum[9] + $nepMonthsPaySum[9]; ?>", "<?php echo $nepMonthsPrimeSum[10] + $nepMonthsPaySum[10]; ?>", "<?php echo $nepMonthsPrimeSum[11]+ $nepMonthsPaySum[11]; ?>"]
			var caNaf = ["<?php echo $nafMonthsPrimeSum[0] + $nafMonthsPaySum[0]; ?>", "<?php echo $nafMonthsPrimeSum[1] + $nafMonthsPaySum[1]; ?>", "<?php echo $nafMonthsPrimeSum[2] + $nafMonthsPaySum[2]; ?>", "<?php echo $nafMonthsPrimeSum[3] + $nafMonthsPaySum[3]; ?>", "<?php echo $nafMonthsPrimeSum[4] + $nafMonthsPaySum[4]; ?>", "<?php echo $nafMonthsPrimeSum[5] + $nafMonthsPaySum[5]; ?>", "<?php echo $nafMonthsPrimeSum[6] + $nafMonthsPaySum[6]; ?>", "<?php echo $nafMonthsPrimeSum[7] + $nafMonthsPaySum[7]; ?>", "<?php echo $nafMonthsPrimeSum[8] + $nafMonthsPaySum[8]; ?>", "<?php echo $nafMonthsPrimeSum[9] + $nafMonthsPaySum[9]; ?>", "<?php echo $nafMonthsPrimeSum[10] + $nafMonthsPaySum[10]; ?>", "<?php echo $nafMonthsPrimeSum[11] + $nafMonthsPaySum[11]; ?>"]

			var caTotal = <?php echo $nepTotalPrime + $nepTotalPaySum + $nafTotalPrime + $nafTotalPaySum; ?>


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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>