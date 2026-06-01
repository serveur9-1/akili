<?php $__env->startSection('home'); ?>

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
active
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
                    <div class="col-md-12">
                        <div class="card">
                            <div class="content">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <h3 align="center">Extraction des résiliations <?php echo $transactionName; ?></h3>
                                        <br />

                                        <table class="table">
                                            <tr>
                                                <td width="10%" align="right">

                                                </td>
                                                <td  width="80" align="center">
                                                    <a href="<?php echo e(route('excel-file',['type'=>'xls', 'ops'=>'ResiliationIFOH'])); ?>">Télécharger Excel xls</a> |
                                                    <a href="<?php echo e(route('excel-file',['type'=>'xlsx', 'ops'=>'ResiliationIFOH'])); ?>">Télécharger Excel xlsx</a> |
                                                    <a href="<?php echo e(route('excel-file',['type'=>'csv', 'ops'=>'ResiliationIFOH'])); ?>">Télécharger CSV</a>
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
                                <h4 class="title">DEMANDES DE PRESTATIONS (Suspension) IFOH</h4>
                            </div>
							<div class= "content table-responsive table-full-width">
                                <div class="">
                                    <fieldset>
                                        <form method="post" action="<?php echo e(route('nafresiliation')); ?>" >
                                            <?php echo csrf_field(); ?>
                                            <div class="header form-group">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="clientnaf">Entrer le nom du client</label>
                                                                <input type="text" name="clientnaf" id="clientnaf" required>
                                                                <input type="hidden" name="transactionName" value="<?php echo $transactionName; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <label for="begin">Date de début</label><br>
                                                                <input type="date" name="begin" id="begin" required>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <label for="end">Date de fin</label><br>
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
                                    <div class="content table-responsive table-full-width">
                                        <?php if( !empty($Nafprestations[0])): ?>
                                            <table class="table table-striped">
                                                <thead class="bg-info">
                                                    <th>SOUSCRIPTEUR</th>
                                                    <th>BENEFICIAIRE EN CAS DE DECES</th>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <table class="table table-bordered">
                                                                <thead class="thead-light">
                                                                    <th>Numéro</th>
                                                                    <th>Nom & Prénoms</th>
                                                                    <th>Date de naissance</th>
                                                                </thead>
                                                                <tbody>
                                                                <?php $__currentLoopData = $Nafprestations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Nafprestation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <tr>
                                                                        <td><?php echo $Nafprestation->MSISDN; ?></td>
                                                                        <td><?php echo $Nafprestation->LAST_NAME.' '.$Nafprestation->FIRST_NAME; ?></td>
                                                                        <td><?php echo $Nafprestation->BIRTH_DATE; ?></td>
                                                                    </tr>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </tbody>

                                                            </table>
                                                        </td>
                                                        <td>
                                                            <table class="table table-bordered">
                                                                <thead class="thead-light">
                                                                    <th>Nom & Prénoms</th>
                                                                    <th>Numéro</th>
                                                                </thead>
                                                                <tbody>
                                                                <?php $__currentLoopData = $Nafprestations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Nafprestation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <tr>
                                                                        <td><?php echo $Nafprestation->NOM_BENEFICIAIRE; ?></td>
                                                                        <td><?php echo $Nafprestation->TELEPHONE_BENEFICIAIRE; ?></td>
                                                                    </tr>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <?php echo $Nafprestations->links(); ?>

                                        <?php else: ?>
                                            <div class="header">
                                                <p class="text-info">
                                                    Pas de prestations effectuées. NSIA Vie vous remercie!!!
                                                </p>
                                            </div>
                                        <?php endif; ?>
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

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>