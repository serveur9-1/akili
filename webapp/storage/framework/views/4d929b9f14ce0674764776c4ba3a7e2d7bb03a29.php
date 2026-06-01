<?php $__env->startSection('home'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('trans'); ?>
active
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
                        <!--<li>
                            <a href="<?php echo e(url('/statistiques')); ?>" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="ti-panel"></i>
								<p>Statistiques</p>
                            </a>
                        </li>-->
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
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Les transactions <?php echo $transactionName; ?></h4>
                            </div>
                            <br>
                            <div class="content table-responsive table-full-width">
                                <fieldset>
                                    <form method="post" action="<?php echo e(route('searchByName')); ?>" >
                                        <?php echo csrf_field(); ?>
                                        <div class="header form-group">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <label for="clientname">Entrer le nom ou numéro du client </label>
                                                            <input type="text" name="client" id="clientname" required>
                                                            <input type="hidden" name="transactionName" value="<?php echo $transactionName; ?>">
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
                                        <h3 align="center">Extraction des souscriptions <?php echo $transactionName; ?></h3>
                                        <br />

                                        <form action="<?php echo e(route('excel-file-form')); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <div class="form-group">
                                                <table class="table">
                                                    <tr>
                                                        <td width="30%" align="right">
                                                            <label for="begin">Date de début</label> <br>
                                                            <input type="date" name="begin" id="begin" required>
                                                        </td>
                                                        <td>
                                                            <label for="end">Date de fin</label> <br>
                                                            <input type="date" name="end" id="end" required>
                                                        </td>
                                                        <td width="30%">
                                                            <label for="type">Fichier Excel en</label> <br>
                                                            <select class="form-control form-control-sm" name="type" style="border: 1px solid black" required>
                                                                <option>Choisir une valeur</option>
                                                                <option value="xls">.xls</option>
                                                                <option value="xlsx">.xlsx</option>
                                                                <option value="csv">.csv</option>
                                                            </select>
                                                        </td>
                                                        <td width="30%" align="left">
                                                            <br>
                                                            <input type="submit" name="upload" class="btn btn-primary" value="Télécharger">
                                                            <input type="hidden" name="ops" value="<?php echo $trans; ?>">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td width="40%" align="right"></td>
                                                        <td width="30"><span class="text-muted"></span></td>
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
                <!--<div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extraction des souscriptions <?php echo $transactionName; ?></h3>
                                        <br />

                                        <table class="table">
                                            <tr>
                                                <td width="10%" align="right">

                                                </td>
                                                <td  width="80" align="center">
                                                    <a href="<?php echo e(route('excel-file',['type'=>'xls', 'ops'=>'NEP_SOUS'])); ?>">Télécharger Excel xls</a> |
                                                    <a href="<?php echo e(route('excel-file',['type'=>'xlsx', 'ops'=>'NEP_SOUS'])); ?>">Télécharger Excel xlsx</a> |
                                                    <a href="<?php echo e(route('excel-file',['type'=>'csv', 'ops'=>'NEP_SOUS'])); ?>">Télécharger CSV</a>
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
                </div>-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">LISTES DES SOUSCRIPTIONS</h4>
								<!--<br>
                                <button id="myButton" class="btn">Générer les extensions d'export</button>-->
                            </div>
                            <div class="content table-responsive table-full-width">
                                <?php if( !empty($transactions[0])): ?>
                                    <table class="table table-striped myTable" name="table">
                                        <thead class="bg-info">
                                            <th colspan="3" scope="col" style="border-right : 1px solid white;">SOUSCRIPTEUR</th>
											<?php if($transactionName == 'NSIA Assistance Funérailles - IFOH'): ?>
												<th colspan="3" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">BENEFICIAIRE EN CAS DE DECES</th>
											<?php else: ?>
												<th colspan="2" scope="col" style="border-right : 1px solid white; border-left : 1px solid white;">BENEFICIAIRE EN CAS DE DECES</th>
											<?php endif; ?>
                                            <th colspan="3" scope="col" style="border-left : 1px solid white;">MONTANT ET DATES DE SOUSCRIPTION</th>
                                        </thead>
                                        <tbody>
											<tr style="background-color:#FFD700; padding-bottom:10px;">
												<td>Numéro</td>
												<td>Nom & Prénoms</td>
												<td style="border-right : 1px solid lightblue;">Date de naissance</td>
												<td style="border-left : 1px solid lightblue;">Nom & Prénoms</td>
												<?php if($transactionName == 'NSIA Assistance Funérailles - IFOH'): ?>
													<td>Numéro</td>
													<td style="border-right : 1px solid lightblue;">Type</td>
												<?php else: ?>
													<td style="border-right : 1px solid lightblue;">Numéro</td>
                                                <?php endif; ?>
                                                <th style="border-left : 1px solid lightblue;">Référence souscription</th>
												<th>Primes</th>
                                                <th>Date de souscription</th>
											</tr>
											<?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<tr>
													<td style="font-size: 11px; font-weight: bold">225 <?php echo $transaction->MSISDN; ?></td>
                                                    <td style="font-size: 11px; font-weight: bold"><?php echo $transaction->LAST_NAME.' '.$transaction->FIRST_NAME; ?></td>
                                                    <td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold"><?php echo $transaction->BIRTH_DATE; ?></td>
													<td style="border-left : 1px solid lightblue; font-size: 11px; font-weight: bold"><?php echo $transaction->NOM_BENEFICIAIRE; ?></td>
													<?php if($transactionName == 'NSIA Assistance Funérailles - IFOH'): ?>
														<td style="font-size: 11px; font-weight: bold">225 <?php echo $transaction->TELEPHONE_BENEFICIAIRE; ?></td>
														<td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold"><?php echo $transaction->TYPE_BENEFICIAIRE; ?></td>
													<?php else: ?>
														<td style="border-right : 1px solid lightblue; font-size: 11px; font-weight: bold">225 <?php echo $transaction->TELEPHONE_BENEFICIAIRE; ?></td>
													<?php endif; ?>
                                                    <td style="text-align:center; font-size: 11px; font-weight: bold"><?php echo $transaction->REFERENCE; ?></td>
													<td style="border-left : 1px solid lightblue; text-align:center; font-size: 11px; font-weight: bold"><?php echo $transaction->AMOUNT; ?></td>
                                                    <td style="text-align:center; font-size: 11px; font-weight: bold"><?php echo $transaction->Date_transaction; ?></td>
												</tr>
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
	var name = "<?php echo $trans; ?>-"+ new Date().toLocaleDateString().replace("/", "").replace("/", "")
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
	/*var name = "Sous-<?php echo $transactionName; ?>-" + new Date().toISOString().replace(/[\-\:\.]/g, "") + ".xls"
    	$(document).ready(function(){
			$("#myButton").click(function(e) {

				$(".myTable").table2excel({
					exclude: ".noExl",
					name: "souscriptions",
					filename: name,
					fileext: ".xls",
					exclude_img: true,
					exclude_links: true,
					exclude_inputs: true
				});
			});
    	});*/
	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>