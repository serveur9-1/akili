<?php $__env->startSection('home'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('trans'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('stats'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('data'); ?>
active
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
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Téléchargement de données</h4>
                                <p class="category">Télécharger les données récentes sur le serveur</p>
                            </div>
                            <div class="content table-responsive table-full-width">
                                <form method="post" action="<?php echo e(route('uploadData')); ?>" enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <div class="header form-group">
                                        <label for="filename">Fichier</label>
                                        <input class="form-control" type="file" name="filename" id="filename">
                                        <button type="submit" class="btn btn-primary">
                                            <?php echo e(__('Télécharger')); ?>

                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Base de données</h4>
                                <p class="category">Historique des fichiers téléchargés vers la base de données</p>
                            </div>
                            <div class="content table-responsive table-full-width">
                                <?php if( !empty($uploads)): ?>
                                    <table class="table table-striped">
                                        <thead>
                                            <th>ID</th>
                                            <th>Nom du fichier</th>
                                            <th>Date du téléchargement</th>
                                        </thead>
                                        <tbody>
                                        <?php $__currentLoopData = $uploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo $upload->id; ?></td>
                                                <td><?php echo $upload->filename; ?></td>
                                                <td><?php echo $upload->created_at; ?></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                    <?php echo $uploads->links(); ?>

                                <?php else: ?>
                                    <div class="header">
                                        <p class="text-info">
                                            Aucune donnée uploder pour l'instant.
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

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>