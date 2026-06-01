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
							<div class="header bg-info" style="padding-bottom:10px;">
                                <h4 class="title">LISTES DES SOUSCRIPTIONS ET RENOUVELLEMENTS - BlèBlè</h4>
                            </div>
							<div class="content table-responsive table-full-width">
								<fieldset>
                                    <form method="post" action="<?php echo e(route('sousRenouNepSearch')); ?>" >
                                        <?php echo csrf_field(); ?>
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="clientname">Entrer le nom ou numéro du client </label>
                                                            <input type="text" name="client" id="clientname" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="begin">Date de début</label> <br>
                                                            <input type="date" name="begin" id="begin" required>
                                                        </div>
                                                        <div class="col-sm-3">
                                                            <label for="end">Date de fin</label> <br>
                                                            <input type="date" name="end" id="end" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="col">
                                                    <div class="row"></div>
                                                    <div class="row">
                                                        <div class="container-fluid">
                                                            <button type="submit" class="btn btn-primary">
                                                                <?php echo e(__('Filtrer')); ?>

                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </fieldset>
								<?php if( !empty($transactions[0] )): ?>
									<table class="table-striped">
										<thead class="bg-info">
                                            <th colspan="3" scope="col" style="border-right : 1px solid white;">SOUSCRIPTEUR</th>
                                            <th colspan="2" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">BENEFICIAIRE EN CAS DE DECES</th>
                                            <th colspan="3" scope="col" style="border-left : 1px solid white;">MONTANT ET DATES DE SOUSCRIPTION</th>
                                        </thead>
										<tbody>
											<?php $val = 0; $valPai = 0;?>
                                            <tr style="background-color:#FFD700; padding-bottom:10px;">
												<td>Numéro</td>
												<td>Nom & Prénoms</td>
												<td style="border-right : 1px solid lightblue;">Date de naissance</td>
												<td style="border-left : 1px solid lightblue;">Nom & Prénoms</td>
												<td style="border-right : 1px solid lightblue;">Numéro</td>
												<td style="border-left : 1px solid lightblue;">Primes</td>
												<td>Date</td>
												<td>Paiements</td>
											</tr>
											<?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<tr>
													<?php if($val != $transaction->ID_CLIENT): ?>
														<td><?php echo $transaction->MSISDN; ?></td>
														<td><?php echo $transaction->LAST_NAME.' '.$transaction->FIRST_NAME; ?></td>
														<td style="border-right : 1px solid lightblue;"><?php echo $transaction->BIRTH_DATE; ?></td>
														<td style="border-left : 1px solid lightblue;"><?php echo $transaction->NOM_BENEFICIAIRE; ?></td>
														<td style="border-right : 1px solid lightblue;"><?php echo $transaction->TELEPHONE_BENEFICIAIRE; ?></td>
														<td style="border-left : 1px solid lightblue; font-size:11px;">
															<div><?php echo $transaction->MONTANT_SOUSCRIPTION; ?></div>
															<!--<div><?php echo $transaction->MONTANT_PAIEMENT; ?></div>-->
														</td>
														<td style="font-size:11px;">
															<div><?php echo $transaction->DATE_SOUSCRIPTION; ?></div>
															<!--<div><?php echo $transaction->DATE_PAIEMENT; ?></div>-->
														</td>
														<td>
															<form action="<?php echo e(route('getOwnerPayment')); ?>" method="post">
																<?php echo csrf_field(); ?>
																<div class="header form-group">
																	<div class="row">
																		<div class="col-md-3">
																		<input type="hidden" name="id_souscription" value="<?php echo $transaction->ID_SOUSCRIPTION; ?>">
																		<input type="hidden" name="client" value="<?php echo $transaction->LAST_NAME.' '.$transaction->FIRST_NAME; ?>">
																		<input type="hidden" name="operation" value="NEP">
																		<button type="submit" class="btn btn-primary">
																			<?php echo e(__('Voir')); ?>

																		</button>
																		</div>
																	</div>
																</div>
															</form>
														</td>
													<?php endif; ?>
												</tr>
												<?php $val = $transaction->ID_CLIENT;?>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</tbody>
									</table>
									<?php echo $transactions->links(); ?>

								<?php else: ?>
                                    <div class="header">
                                        <p class="text-info">
                                            Pas de trasantions effectuées. NSIA Vie vous remercie!!!
                                        </p>
                                    </div>
                                <?php endif; ?>
							</div>
						</div>
					</div>
				</div>
				<?php elseif($trans == "IFOH"): ?>
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="header bg-info" style="padding-bottom:10px;">
                                <h4 class="title">LISTES DES SOUSCRIPTIONS ET RENOUVELLEMENTS - IFOH</h4>
                            </div>
							<div class="content table-responsive table-full-width">
								<fieldset>
                                    <form method="post" action="<?php echo e(route('sousRenouNafSearch')); ?>" >
                                        <?php echo csrf_field(); ?>
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="clientnaf">Entrer le nom ou numéro du client </label>
                                                            <input type="text" name="clientNaf" id="clientnaf" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="beginaf">Date de début</label> <br>
                                                            <input type="date" name="beginNaf" id="beginaf" required>
                                                        </div>
                                                        <div class="col-sm-3">
                                                            <label for="endnaf">Date de fin</label> <br>
                                                            <input type="date" name="endNaf" id="endnaf" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="col">
                                                    <div class="row"></div>
                                                    <div class="row">
                                                        <div class="container-fluid">
                                                            <button type="submit" class="btn btn-primary">
                                                                <?php echo e(__('Filtrer')); ?>

                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </fieldset>
								<?php if( !empty($transactions[0] )): ?>
									<table class="table-striped">
										<thead class="bg-info">
                                            <th colspan="3" scope="col" style="border-right : 1px solid white;">SOUSCRIPTEUR</th>
                                            <th colspan="2" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">BENEFICIAIRE EN CAS DE DECES</th>
                                            <th colspan="3" scope="col" style="border-left : 1px solid white;">MONTANT ET DATES DE SOUSCRIPTION</th>
                                        </thead>
										<tbody>
											<?php $val = 0; $valPai = 0;?>
                                            <tr style="background-color:#FFD700; padding-bottom:10px;">
												<td>Numéro</td>
												<td>Nom & Prénoms</td>
												<td style="border-right : 1px solid lightblue;">Date de naissance</td>
												<td style="border-left : 1px solid lightblue;">Nom & Prénoms</td>
												<td style="border-right : 1px solid lightblue;">Numéro</td>
												<td style="border-left : 1px solid lightblue;">Primes</td>
												<td>Date</td>
												<td>Paiements</td>
											</tr>
											<?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<tr>
													<?php if($val != $transaction->ID_CLIENT): ?>
														<td><?php echo $transaction->MSISDN; ?></td>
														<td><?php echo $transaction->LAST_NAME.' '.$transaction->FIRST_NAME; ?></td>
														<td style="border-right : 1px solid lightblue;"><?php echo $transaction->BIRTH_DATE; ?></td>
														<td style="border-left : 1px solid lightblue;"><?php echo $transaction->NOM_BENEFICIAIRE; ?></td>
														<td style="border-right : 1px solid lightblue;"><?php echo $transaction->TELEPHONE_BENEFICIAIRE; ?></td>
														<td style="border-left : 1px solid lightblue; font-size:11px;">
															<div><?php echo $transaction->MONTANT_SOUSCRIPTION; ?></div>
														</td>
														<td style="font-size:11px;">
															<div><?php echo $transaction->DATE_SOUSCRIPTION; ?></div>
														</td>
														<td>
															<form action="<?php echo e(route('getOwnerPayment')); ?>" method="post">
																<?php echo csrf_field(); ?>
																<div class="header form-group">
																	<div class="row">
																		<div class="col-md-3">
																		<input type="hidden" name="id_souscription" value="<?php echo $transaction->ID_SOUSCRIPTION; ?>">
																		<input type="hidden" name="client" value="<?php echo $transaction->LAST_NAME.' '.$transaction->FIRST_NAME; ?>">
																		<input type="hidden" name="operation" value="NAF">
																		<button type="submit" class="btn btn-primary">
																			<?php echo e(__('Voir')); ?>

																		</button>
																		</div>
																	</div>
																</div>
															</form>
														</td>
													<?php endif; ?>
												</tr>
												<?php $val = $transaction->ID_CLIENT;?>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</tbody>
									</table>
									<?php echo $transactions->links(); ?>

								<?php else: ?>
                                    <div class="header">
                                        <p class="text-info">
                                            Pas de trasantions effectuées. NSIA Vie vous remercie!!!
                                        </p>
                                    </div>
                                <?php endif; ?>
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

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>