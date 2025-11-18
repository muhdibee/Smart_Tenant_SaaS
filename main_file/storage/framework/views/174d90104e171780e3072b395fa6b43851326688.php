<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Notice Board')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>"><h1><?php echo e(__('Dashboard')); ?></h1></a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#"><?php echo e(__('Notice Board')); ?></a>
        </li>
    </ul>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('card-action-btn'); ?>
    <?php if(Gate::check('create note') || \Auth::user()->type=='super admin'): ?>
        <a class="btn btn-primary btn-sm ml-20 customModal" href="#" data-size="md"
           data-url="<?php echo e(route('note.create')); ?>"
           data-title="<?php echo e(__('Create New Note')); ?>"> <i class="ti-plus mr-5"></i><?php echo e(__('Create Note')); ?></a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-12">
            <div class="row">
                <?php $__currentLoopData = $notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-4 col-md-6 cdx-xxl-50 cdx-xl-50">
                        <div class="card contact-card">
                            <div class="card-body">
                                <div class="media align-items-center">
                                    <div class="media-body">
                                        <h4><?php echo e($note->title); ?></h4>
                                    </div>
                                    <?php if(Gate::check('edit note') || Gate::check('delete note')): ?>
                                        <div class="user-setting">
                                            <div class="action-menu">
                                                <div class="action-toggle"><i data-feather="more-vertical"></i></div>
                                                <ul class="action-dropdown">
                                                    <?php echo Form::open(['method' => 'DELETE', 'route' => ['note.destroy', $note->id]]); ?>

                                                    <?php if(Gate::check('edit note')): ?>
                                                        <li><a class="modal-toggle customModal" href="javascript:void(0);"
                                                                data-bs-toggle="tooltip" data-title="<?php echo e(__('Edit Note')); ?>"
                                                                data-bs-toggle="modal"
                                                                data-url="<?php echo e(route('note.edit', $note->id)); ?>"
                                                                data-bs-target="#contactmodal"> <i data-feather="edit">
                                                                </i><?php echo e(__('Edit')); ?></a>
                                                        </li>
                                                    <?php endif; ?>
                                                    <?php if(Gate::check('delete note')): ?>
                                                        <li>
                                                            <a class="confirm_dialog" href="#">
                                                                <i data-feather="trash"></i>
                                                                <?php echo e(__('Delete')); ?>

                                                            </a>
                                                        </li>
                                                    <?php endif; ?>
                                                    <?php echo Form::close(); ?>

                                                </ul>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="user-detail">
                                    <h5 class="text-primary mb-10"> <i class="fa fa-info-circle mr-10"></i><?php echo e(__('Description')); ?>

                                    </h5>
                                    <p class="text-light"><?php echo e($note->description); ?></p>
                                    <ul class="info-list">
                                        <li>
                                            <span><?php echo e(__('create date')); ?> :- </span> <?php echo e(dateFormat($note->created_at)); ?>

                                        </li>
                                        <li><span><?php echo e(__('attachment')); ?> :-</span>
                                            <?php if(!empty($note->attachment)): ?>
                                                <a href="<?php echo e(asset('/storage/upload/applicant/attachment/' . $note->attachment)); ?>"
                                                    download="download">
                                                    <i class="ti-download"></i></a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </li>

                                    </ul>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\My_Projects\Smart_Tenant_SaaS\main_file\resources\views/note/index.blade.php ENDPATH**/ ?>