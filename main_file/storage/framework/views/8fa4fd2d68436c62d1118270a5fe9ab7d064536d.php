<?php echo e(Form::open(['url'=>'note','method'=>'post', 'enctype' => "multipart/form-data"])); ?>

<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            <?php echo e(Form::label('title',__('Title'),array('class'=>'form-label'))); ?>

            <?php echo e(Form::text('title',null,array('class'=>'form-control','placeholder'=>__('Enter note title')))); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('attachment',__('Attachment'),array('class'=>'form-label'))); ?>

            <?php echo e(Form::file('attachment',array('class'=>'form-control'))); ?>

        </div>
        
        
        <?php
            // These are the roles an Owner/Manager can target.
            // Note: 'owner' is automatically added for Manager posts in the controller.
            $roles = [
                'tenant' => 'Tenants', 
                'manager' => 'Managers', 
                'artisan' => 'Artisans',
                'owner' => 'Owners', // Owners can target other Owners in the SaaS (optional, based on requirement)
            ];
            
            // Assume $user_type is passed from the controller (See Step 2)
            $user_type = \Auth::user()->type;
        ?>

        
        <?php if($user_type == 'owner' || $user_type == 'manager'): ?>
            <div class="form-group col-md-12 mt-2">
                <?php echo e(Form::label('target_roles', __('Target Roles'), ['class' => 'form-label'])); ?>

                <div class="d-flex flex-wrap">
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleKey => $roleLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        
                        <?php if($roleKey != 'super admin'): ?>
                            <div class="form-check me-3 mb-2">
                                <?php echo e(Form::checkbox('target_roles[]', $roleKey, false, ['class' => 'form-check-input', 'id' => 'role-' . $roleKey])); ?>

                                <?php echo e(Form::label('role-' . $roleKey, __($roleLabel), ['class' => 'form-check-label'])); ?>

                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="form-group col-md-12">
            <?php echo e(Form::label('description',__('Description'),array('class'=>'form-label'))); ?>

            <?php echo e(Form::textarea('description',null,array('class'=>'form-control','rows'=>5))); ?>

        </div>
    </div>
</div>
<div class="modal-footer">
    <?php echo e(Form::submit(__('Create'),array('class'=>'btn btn-primary btn-rounded'))); ?>

</div>
<?php echo e(Form::close()); ?><?php /**PATH C:\xampp\htdocs\My_Projects\Smart_Tenant_SaaS - Copy\main_file\resources\views/note/create.blade.php ENDPATH**/ ?>