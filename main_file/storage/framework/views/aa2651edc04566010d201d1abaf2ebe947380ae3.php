<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Payment Settings')); ?>

<?php $__env->stopSection(); ?>
<?php
    $settings = settings();
?>
<?php $__env->startSection('breadcrumb'); ?>
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('dashboard')); ?>">
                <h1><?php echo e(__('Dashboard')); ?></h1>
            </a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#"><?php echo e(__('Payment Settings')); ?></a>
        </li>
    </ul>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <?php echo e(Form::model($settings, ['route' => ['setting.payment'], 'method' => 'post'])); ?>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('CURRENCY_SYMBOL', __('Currency Icon'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('CURRENCY_SYMBOL', $settings['CURRENCY_SYMBOL'], ['class' => 'form-control', 'placeholder' => __('Enter currency icon'), 'required'])); ?>

                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('CURRENCY', __('Currency Code'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('CURRENCY', $settings['CURRENCY'], ['class' => 'form-control font-style', 'placeholder' => __('Enter currency code'), 'required'])); ?>

                        </div>
                    </div>
                    <hr>

                    
                    <div class="row mt-2">
                        <div class="col-auto">
                            <?php echo e(Form::label('stripe_payment', __('Stripe Payment'), ['class' => 'form-label'])); ?>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check custom-chek">
                                    <input class="form-check-input" type="checkbox" name="stripe_payment"
                                        id="stripe_payment" <?php echo e($settings['STRIPE_PAYMENT'] == 'on' ? 'checked' : ''); ?>>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('stripe_key', __('Account Key'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('stripe_key', $settings['STRIPE_KEY'], ['class' => 'form-control', 'placeholder' => __('Enter stripe key')])); ?>

                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('stripe_secret', __('Account Secret Key'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('stripe_secret', $settings['STRIPE_SECRET'], ['class' => 'form-control ', 'placeholder' => __('Enter stripe secret')])); ?>

                        </div>
                    </div>
                    <hr>
                    
                    <div class="row mt-2">
                        <div class="col-auto">
                            <?php echo e(Form::label('paypal_payment', __('Paypal Payment'), ['class' => 'form-label'])); ?>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check custom-chek">
                                    <input class="form-check-input" type="checkbox" name="paypal_payment"
                                        id="paypal_payment" <?php echo e($settings['paypal_payment'] == 'on' ? 'checked' : ''); ?>>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-12">
                            <?php echo e(Form::label('paypal_mode', __('Account Mode'), ['class' => 'form-label me-2'])); ?>

                            <div class="form-check custom-chek form-check-inline">
                                <input class="form-check-input" type="radio" value="sandbox" id="sandbox"
                                    name="paypal_mode" <?php echo e($settings['paypal_mode'] == 'sandbox' ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="sandbox"><?php echo e(__('Sandbox')); ?> </label>
                            </div>
                            <div class="form-check custom-chek form-check-inline">
                                <input class="form-check-input" type="radio" value="live" id="live"
                                    name="paypal_mode" <?php echo e($settings['paypal_mode'] == 'live' ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="live"><?php echo e(__('Live')); ?> </label>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('paypal_client_id', __('Account Client ID'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('paypal_client_id', $settings['paypal_client_id'], ['class' => 'form-control', 'placeholder' => __('Enter client id')])); ?>

                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('paypal_secret_key', __('Account Secret Key'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('paypal_secret_key', $settings['paypal_secret_key'], ['class' => 'form-control ', 'placeholder' => __('Enter secret key')])); ?>

                        </div>
                    </div>
                    <hr>
                    
                    <div class="row mt-2">
                        <div class="col-auto">
                            <?php echo e(Form::label('bank_transfer_payment', __('Bank Transfer Payment'), ['class' => 'form-label'])); ?>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check custom-chek">
                                    <input class="form-check-input" type="checkbox" name="bank_transfer_payment"
                                        id="bank_transfer_payment"
                                        <?php echo e($settings['bank_transfer_payment'] == 'on' ? 'checked' : ''); ?>>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('bank_name', __('Bank Name'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('bank_name', $settings['bank_name'], ['class' => 'form-control', 'placeholder' => __('Enter bank name')])); ?>

                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('bank_holder_name', __('Bank Holder Name'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('bank_holder_name', $settings['bank_holder_name'], ['class' => 'form-control', 'placeholder' => __('Enter bank holder name')])); ?>

                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('bank_account_number', __('Bank Account Number'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('bank_account_number', $settings['bank_account_number'], ['class' => 'form-control', 'placeholder' => __('Enter bank account number')])); ?>

                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('bank_ifsc_code', __('Bank IFSC'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('bank_ifsc_code', $settings['bank_ifsc_code'], ['class' => 'form-control', 'placeholder' => __('Enter bank ifsc code')])); ?>

                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('bank_other_details', __('Other Details'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::textarea('bank_other_details', $settings['bank_other_details'], ['class' => 'form-control', 'rows' => 1, 'placeholder' => __('Enter bank other details')])); ?>

                        </div>
                    </div>

                    <hr>
                    
                    <div class="row mt-2">
                        <div class="col-auto">
                            <?php echo e(Form::label('flutterwave_payment', __('Flutterwave Payment'), ['class' => 'form-label'])); ?>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check custom-chek">
                                    <input class="form-check-input" type="checkbox" name="flutterwave_payment"
                                        id="flutterwave_payment"
                                        <?php echo e($settings['flutterwave_payment'] == 'on' ? 'checked' : ''); ?>>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('flutterwave_public_key', __('Public Key'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('flutterwave_public_key', $settings['flutterwave_public_key'], ['class' => 'form-control', 'placeholder' => __('Enter flutterwave public key')])); ?>

                        </div>
                        <div class="form-group col-md-6">
                            <?php echo e(Form::label('flutterwave_secret_key', __('Secret Key'), ['class' => 'form-label'])); ?>

                            <?php echo e(Form::text('flutterwave_secret_key', $settings['flutterwave_secret_key'], ['class' => 'form-control', 'placeholder' => __('Enter flutterwave secret key')])); ?>

                        </div>

                    </div>


                    <div class="text-right">
                        <?php echo e(Form::submit(__('Save'), ['class' => 'btn btn-primary btn-rounded'])); ?>

                    </div>
                    <?php echo e(Form::close()); ?>

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\My_Projects\Smart_Tenant_SaaS\main_file\resources\views/settings/payment.blade.php ENDPATH**/ ?>