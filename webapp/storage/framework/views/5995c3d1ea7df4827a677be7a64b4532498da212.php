<?php $__env->startSection('home'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('trans'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('stats'); ?>
active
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
                    <a class="navbar-brand" href="<?php echo e(url('/')); ?>">Tableau de bord -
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


        <div class="content">
            <div class="container-fluid">
				<?php if($trans == "BlèBlè"): ?>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
									<h4 class="title">ETAT FINANCIER PORTEFEUILLE Blèblè</h4>
									<br>
									<button id="myButton" class="btn">Générer les extensions d'export</button>
                                </div>

                                <div class="header">
                                    <h3 align="center">Selection de l'année d'exercice - Année choisie : <?php echo e($value); ?></h3>
                                    <br />
                                    <form action="<?php echo e(route('etatFinanPortNepPost')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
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
                                                                <option value="<?php echo e($i); ?>"><?php echo e($i); ?></option>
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
											<?php $__currentLoopData = $nepMonthsSous; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nepMonthsSou): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<tr>
													<td><?php echo $months[$nepStep]; ?></td>
													<td><?php echo $nepMonthsSou; ?></td>
													<td><?php echo $nepMonthsPrime[$nepStep]; ?></td>
													<td><?php echo $nepMonthsRenouv[$nepStep]; ?></td>
													<td><?php echo $nepMonthsPay[$nepStep]; ?></td>
													<td><?php echo $nepMonthsPrime[$nepStep] + $nepMonthsPay[$nepStep]; ?></td>
												</tr>
												<?php $nepStep++; ?>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											<tr>
												<td>TOTAL ANNUEL</td>
												<td><?php echo $nepTotalSous; ?></td>
												<td><?php echo $nepTotalPrime; ?></td>
												<td><?php echo $nepTotalRenouv; ?></td>
												<td><?php echo $nepTotalPay; ?></td>
												<td><?php echo $nepTotalPrime + $nepTotalPay; ?></td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				<?php elseif($trans == "IFOH"): ?>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="header"  style="background-color:#FFD700; padding-bottom:10px;">
									<h4 class="title">ETAT FINANCIER PORTEFEUILLE IFOH</h4>
									<br>
									<button id="myButton" class="btn">Générer les extensions d'export</button>
                                </div>
                                <div class="header">
                                    <h3 align="center">Selection de l'année d'exercice - Année choisie : <?php echo e($value); ?></h3>
                                    <br />
                                    <form action="<?php echo e(route('etatFinanPortNafPost')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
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
                                                                <option value="<?php echo e($i); ?>"><?php echo e($i); ?></option>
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
											<?php $__currentLoopData = $nafMonthsSous; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nafMonthsSou): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<tr>
													<td><?php echo $months[$nafStep]; ?></td>
													<td><?php echo $nafMonthsSou; ?></td>
													<td><?php echo $nafMonthsPrime[$nafStep]; ?></td>
													<td><?php echo $nafMonthsRenouv[$nafStep]; ?></td>
													<td><?php echo $nafMonthsPay[$nafStep]; ?></td>
													<td><?php echo $nafMonthsPrime[$nafStep] + $nafMonthsPay[$nafStep]; ?></td>
												</tr>
												<?php $nafStep++; ?>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											<tr>
												<td>TOTAL ANNUEL</td>
												<td><?php echo $nafTotalSous; ?></td>
												<td><?php echo $nafTotalPrime; ?></td>
												<td><?php echo $nafTotalRenouv; ?></td>
												<td><?php echo $nafTotalPay; ?></td>
												<td><?php echo $nafTotalPrime + $nafTotalPay; ?></td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				<?php endif; ?>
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
	var name = "Etat<?php echo $trans; ?>-"+ new Date().toLocaleDateString().replace("/", "").replace("/", "")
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>