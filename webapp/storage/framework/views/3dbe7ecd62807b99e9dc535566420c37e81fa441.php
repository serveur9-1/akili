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
                <div class="row">
                    <a class="btn btn-info" href="<?php echo e(URL::previous()); ?>">Retour</a>
                </div>
                <br>
				<?php if($trans == "BlèBlè"): ?>
		        <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extraction des contrats <?php echo $trans; ?></h3>
                                        <br />

                                        <table class="table">
                                            <tr>
                                                <td width="10%" align="right">

                                                </td>
                                                <td  width="80" align="center">
                                                    <a href="<?php echo e(route('excel-file',['type'=>'xls', 'ops'=>'contratBlèBlè'])); ?>">Télécharger Excel xls</a> |
                                                    <a href="<?php echo e(route('excel-file',['type'=>'xlsx', 'ops'=>'contratBlèBlè'])); ?>">Télécharger Excel xlsx</a> |
                                                    <a href="<?php echo e(route('excel-file',['type'=>'csv', 'ops'=>'contratBlèBlè'])); ?>">Télécharger CSV</a>
                                                </td>
                                                <td  width="10%">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="10%" align="right"></td>
                                                <td width="80"><span class="text-muted"></span></td>
                                                <td width="10%" align="left"></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
                                <?php if($case == "renouv"): ?>
                                    <h4 class="title">ETAT DES CONTRATS DES SOUSCRIPTEURS AYANT EFFECTUE DES COTISATIONS(clients en impayé et à jour) - BléBlé</h4>
                                <?php elseif($case == "notRenouv"): ?>
                                    <h4 class="title">ETAT DES CONTRATS DES SOUSCRIPTEURS N'AYANT EFFECTUE AUCUNE COTISATION(clients en impayé) - BléBlé</h4>
                                <?php else: ?>
                                    <h4 class="title">Désolé vous avez effectué une demande qui n'est pas gérée par le système. Nsia Vie vous remercie!!!</h4>
                                <?php endif; ?>
                            </div>
                            <?php if($case == "renouv" || $case == "notRenouv"): ?>
                                <div class="content table-responsive table-full-width">
                                    <fieldset>
                                        <form method="post" action="<?php echo e(route('etatContratNepSearch')); ?>" >
                                            <?php echo csrf_field(); ?>
                                            <div class="header form-group">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="clientnep">Entrer le nom ou numéro du client </label>
                                                                <input type="text" name="clientnep" id="clientnep" required>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="beginep">Date de début</label> <br>
                                                                <input type="date" name="beginep" id="beginep" required>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <label for="endnep">Date de fin</label> <br>
                                                                <input type="date" name="endnep" id="endnep" required>
                                                                <input type="hidden" name="ops" value="<?php echo e($case); ?>">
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
                                    <?php if( !empty($nepContratStates[0] )): ?>
                                        <table class="table table-striped">
                                            <thead class="bg-info">
                                                <th>Numéro</th>
                                                <th>Nom & Prénoms</th>
                                                <th>Date de naissance</th>
                                                <th>Nom Bénéficiaire</th>
                                                <th>Numéro Bénéficiaire</th>
                                                <th>Date</th>
                                                <th>Etat_contrats</th>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $nepContratStates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nepContratState): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td>225 <?php echo $nepContratState["NUMERO_TELEPHONE_SOUSCRIPTEUR"]; ?></td>
                                                        <td><?php echo $nepContratState["NOM_SOUSCRIPTEUR"].' '.$nepContratState["PRENOM_SOUSCRIPTEUR"]; ?></td>
                                                        <td><?php echo $nepContratState["DATE_NAISSANCE_SOUSCRIPTEUR"]; ?></td>
                                                        <td><?php echo $nepContratState["NOM_BENEFICIAIRE"]; ?></td>
                                                        <td>225 <?php echo $nepContratState["TELEPHONE_BENEFICIAIRE"]; ?></td>
                                                        <td style="text-align: center;"><?php echo $nepContratState["DATE_SOUSCRIPTION"]; ?></td>
                                                        <?php if($case == "renouv"): ?>
                                                            <?php if(((int)$nepContratState["TOTAL_PAIEMENT"] !=0) && ((int)$nepContratState["TOTAL_PAIEMENT"] >= (ceil((int)$nepContratState["NBR_JOUR_SOUSCRIPTION"]/30) * (int)$littlePay))): ?>
                                                                <td style="text-align: center;">A jour</td>
                                                            <?php else: ?>
                                                                <td style="text-align: center;">Impayé</td>
                                                            <?php endif; ?>
                                                        <?php elseif($case == "notRenouv"): ?>
                                                            <td style="text-align: center;">Impayé</td>
                                                        <?php endif; ?>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                            </tbody>
                                        </table>
                                        <?php echo $nepContratStates->render(); ?>

                                    <?php else: ?>
                                        <div class="header">
                                            <p class="text-info">
                                                Pas de trasantions effectuées. NSIA Vie vous remercie!!!
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
						</div>
					</div>
				</div>
                <?php elseif($trans == "IFOH"): ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extraction des contrats <?php echo $trans; ?></h3>
                                        <br />

                                        <table class="table">
                                            <tr>
                                                <td width="10%" align="right">

                                                </td>
                                                <td  width="80" align="center">
                                                    <a href="<?php echo e(route('excel-file',['type'=>'xls', 'ops'=>'contratIFOH'])); ?>">Télécharger Excel xls</a> |
                                                    <a href="<?php echo e(route('excel-file',['type'=>'xlsx', 'ops'=>'contratIFOH'])); ?>">Télécharger Excel xlsx</a> |
                                                    <a href="<?php echo e(route('excel-file',['type'=>'csv', 'ops'=>'contratIFOH'])); ?>">Télécharger CSV</a>
                                                </td>
                                                <td  width="10%">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="10%" align="right"></td>
                                                <td width="80"><span class="text-muted"></span></td>
                                                <td width="10%" align="left"></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="header" style="background-color:#FFD700; padding-bottom:10px;">
								<h4 class="title">ETAT DES CONTRATS DES SOUSCRIPTEURS(clients en impayé et à jour) - IFOH</h4>
								<!--<br>
								<button id="myButton" class="btn">Générer les extensions d'export</button>-->
							</div>
							<div class="content table-responsive table-full-width">
								<fieldset>
                                    <form method="post" action="<?php echo e(route('etatContratNafSearch')); ?>" >
                                        <?php echo csrf_field(); ?>
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="nafclient">Entrer le nom ou numéro du client </label>
                                                            <input type="text" name="nafClient" id="nafclient" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="nafbegin">Date de début</label> <br>
                                                            <input type="date" name="nafBegin" id="nafbegin" required>
                                                        </div>
                                                        <div class="col-sm-3">
                                                            <label for="nafend">Date de fin</label> <br>
                                                            <input type="date" name="nafEnd" id="nafend" required>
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
								<?php if( !empty($nafContratStates[0] )): ?>
									<table class="table table-striped">
										<thead class="bg-info">
											<th>Numéro</th>
											<th>Nom & Prénoms</th>
											<th>Date de naissance</th>
											<th>Nom Bénéficiaire</th>
											<th>Numéro Bénéficiaire</th>
											<th>Prime</th>
											<th>Date</th>
											<th>Etat_contrats</th>
										</thead>
										<tbody>
											<?php $__currentLoopData = $nafContratStates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nafContratState): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<?php
													$nowTemp = date('Y-m-d');
													$nowNaf = DateTime::createFromFormat('Y-m-d', $nowTemp);
													$dateNaf = DateTime::createFromFormat('Y-m-d', $nafContratState->PROCHAIN_PAIEMENT);
												?>
												<tr>
													<td>225 <?php echo $nafContratState->MSISDN; ?></td>
													<td><?php echo $nafContratState->LAST_NAME.' '.$nafContratState->FIRST_NAME; ?></td>
													<td><?php echo $nafContratState->BIRTH_DATE; ?></td>
													<td><?php echo $nafContratState->NOM_BENEFICIAIRE; ?></td>
													<td>255 <?php echo $nafContratState->TELEPHONE_BENEFICIAIRE; ?></td>
													<td><?php echo $nafContratState->MONTANT_SOUSCRIPTION; ?></td>
													<td style="text-align: center;"><?php echo $nafContratState->DATE_SOUSCRIPTION; ?></td>
													<?php if( $dateNaf >= $nowNaf): ?>
														<td style="text-align: center;">A jour</td>
													<?php else: ?>
														<td style="text-align: center;">Impayé</td>
													<?php endif; ?>
												</tr>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</tbody>
									</table>
									<?php echo $nafContratStates->links(); ?>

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

<?php $__env->startSection('script'); ?>
	<script type="text/javascript">
	var name = "Contrat<?php echo $trans; ?>-"+ new Date().toLocaleDateString().replace("/", "").replace("/", "")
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