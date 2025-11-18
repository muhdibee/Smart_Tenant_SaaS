<?php
    $settings=settings();
     $user=\App\Models\User::find(1);
    \App::setLocale($user->lang);
?>
<!DOCTYPE html>
<html lang="en"  style="<?php echo e(($settings['color_type']=='custom')?$settings['own_color']:''); ?>">
<head>
    <!-- Required meta tags-->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(env('APP_NAME')); ?></title>

    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>

    <meta name="author" content="<?php echo e(!empty($settings['app_name'])?$settings['app_name']:env('APP_NAME')); ?>">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(!empty($settings['app_name'])?$settings['app_name']:env('APP_NAME')); ?> - <?php echo $__env->yieldContent('page-title'); ?> </title>

    <meta name="title" content="<?php echo e($settings['meta_seo_title']); ?>">
    <meta name="keywords" content="<?php echo e($settings['meta_seo_keyword']); ?>">
    <meta name="description" content="<?php echo e($settings['meta_seo_description']); ?>">


    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(env('APP_URL')); ?>">
    <meta property="og:title" content="<?php echo e($settings['meta_seo_title']); ?>">
    <meta property="og:description" content="<?php echo e($settings['meta_seo_description']); ?>">
    <?php if(!empty($settings['meta_seo_image'])): ?>
    <meta property="og:image" content="<?php echo e(asset(Storage::url('upload/seo')).'/'.$settings['meta_seo_image']); ?>">
    <?php endif; ?>

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo e(env('APP_URL')); ?>">
    <meta property="twitter:title" content="<?php echo e($settings['meta_seo_title']); ?>">
    <meta property="twitter:description" content="<?php echo e($settings['meta_seo_description']); ?>">
    <meta property="twitter:image" content="<?php echo e(asset(Storage::url('upload/seo')).'/'.$settings['meta_seo_image']); ?>">

    <!-- shortcut icon-->
    <?php if(!empty($settings['company_favicon'])): ?>
    <link rel="icon" href="<?php echo e(asset(Storage::url('upload/logo')).'/'.$settings['company_favicon']); ?>" type="image/x-icon">
    <link rel="shortcut icon" href="<?php echo e(asset(Storage::url('upload/logo')).'/'.$settings['company_favicon']); ?>" type="image/x-icon">
    <?php endif; ?>

    <!-- shortcut icon-->
    <!-- <link rel="shortcut icon" href="<?php echo e(asset(Storage::url('upload/logo')).'/favicon.png'); ?>" type="image/x-icon"> -->
    <!-- Fonts css-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <!-- Font awesome -->
    <link href="<?php echo e(asset('assets/css/vendor/font-awesome.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/vendor/icoicon/icoicon.css')); ?>" rel="stylesheet">

    <link href="<?php echo e(asset('assets/css/vendor/slider/slick-slider/slick.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/vendor/slider/slick-slider/slick-theme.css')); ?>" rel="stylesheet">
    <!-- animat css-->
    <link href="<?php echo e(asset('assets/css/vendor/animate.css')); ?>" rel="stylesheet">
    <!-- Bootstrap css-->
    <link href="<?php echo e(asset('assets/css/vendor/bootstrap.css')); ?>" rel="stylesheet">
    <!-- Custom css-->

    <?php
        $style=$settings['theme_color']=='color1'?'style.css':$settings['theme_color'].'.css';
        if($settings['color_type']=='custom'){
            $style='style.css';
        }
    ?>
    <link href="<?php echo e(asset('assets/css/'.$style)); ?>" id="customstyle" rel="stylesheet">
    <link href="<?php echo e(asset('css/custom.css')); ?>" rel="stylesheet">
</head>

<body class="<?php echo e($settings['layout_direction']); ?> <?php echo e($settings['layout_mode']); ?>">
<!-- header start-->
<header class="land-header fixed">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="header-contain position-relative">
                    <div class="codex-brand">
                        <a href="javascript:void(0);">
                            
                            <?php if(!empty($settings['logo'])): ?>
                                <img class="img-fluid default-logo landing-logo"
                                     src="<?php echo e(asset(Storage::url('upload/logo')).'/'.$settings['logo']); ?>"
                                     alt="<?php echo e(!empty($settings['app_name'])?$settings['app_name']:env('APP_NAME')); ?>">
                            <?php endif; ?>

                            
                            <?php if(!empty($settings['landing_logo'])): ?>
                                <img class="img-fluid sticky-logo landing-logo <?php if(!empty($settings['logo'])): ?> d-none <?php endif; ?>"
                                     src="<?php echo e(asset(Storage::url('upload/logo')).'/'.$settings['landing_logo']); ?>"
                                     alt="<?php echo e(!empty($settings['app_name'])?$settings['app_name']:env('APP_NAME')); ?>">
                            <?php endif; ?>

                            
                            <?php if(empty($settings['logo']) && empty($settings['landing_logo'])): ?>
                                <span class="h3 m-0 text-white"><?php echo e(!empty($settings['app_name'])?$settings['app_name']:env('APP_NAME')); ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="menu-block">
                            <ul class="menu-list">
                                <li class="d-xl-none">
                                    <a class="close-menu" href="javascript:void(0);">
                                        <div class="menu-brand">
                                            <i data-feather="x"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="menu-item"><a href="#demos"><?php echo e(__('Home')); ?></a></li>
                                <li class="menu-item"><a href="#pricing"><?php echo e(__('Pricing')); ?></a></li>
                                <li class="menu-item"><a href="#features"><?php echo e(__('Features')); ?></a></li>
                                <li class="menu-item"><a href="#faq"><?php echo e(__('FAQs')); ?></a></li>

                                <li class="menu-item">
                                    <a class="btn btn-primary me-2" href="<?php echo e(route('login')); ?>"><?php echo e(__('Login')); ?> </a>
                                    <?php if($settings['register_page']=='on'): ?>
                                        <a class="btn btn-primary" href="<?php echo e(route('register')); ?>"><?php echo e(__('Register')); ?> </a>
                                    <?php endif; ?>

                                </li>

                            </ul>
                            <a class="menu-action d-xl-none" href="javascript:void(0);"><i class="fa fa-bars"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header end-->

<!-- intro start-->
<section class="intro" id="demos">
    <div class="container">
        <div class="row">
            <div class>
                <div class="intro-contain">
                    <div class="col-xl-6 col-lg-7">
                        <h1 class="wow fadeInLeft"
                            data-wow-duration="1s"><?php echo e(__('Smart Tenant - Property Management System')); ?></h1>
                        <p class="wow fadeInLeft"
                           data-wow-duration="1.5s"><?php echo e(__('Property management refers to the administration, operation, and oversight of real estate properties on behalf of property owners. It involves various tasks such as marketing rental properties, finding tenants, collecting rent and ensuring legal compliance.')); ?></p>
                        <a class="btn btn-primary" href="<?php echo e(route('login')); ?>" data-wow-duration="1.8s"><i
                                class="fa fa-television" aria-hidden="true"></i><?php echo e(__('Get Started')); ?> </a>
                    </div>

                    <div class="landing_dash col-xl-6 col-lg-7">
                        <img class="" src="<?php echo e(asset('assets/images/landing/1.png')); ?>" alt="">
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- intro end-->
<!-- demo start-->
<section class="space-py-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1">
                <div class="land-title">
                    <h2 class="wow fadeInLeft"><?php echo e(__('Our Benefits')); ?></h2>
                    <h1 class="wow fadeInRight"><?php echo e(__('Reason to Choose US')); ?></h1>
                </div>
            </div>
        </div>
        <div class="row cdx-row justify-content-center">
            <div class="ecompro-slide arrow-style1">
                <div>
                    <div class="card ecom-product">
                        <div class="card-body p-10">
                            <div class="product-imgwrap"><img class="img-fluid"
                                                              src="<?php echo e(asset('assets/images/landing/1.png')); ?>"
                                                              alt="1.jpg"></div>
                            <div class="detail-wrap">
                                <a href="#">
                                    <h5><?php echo e(__('Dashboard')); ?></h5>
                                    <p><?php echo e(__('Property management refers to the administration, operation, and oversight of real estate properties on behalf of property owners.')); ?></p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="card ecom-product">
                        <div class="card-body p-10">
                            <div class="product-imgwrap"><img class="img-fluid"
                                                              src="<?php echo e(asset('assets/images/landing/2.png')); ?>"
                                                              alt="1.jpg"></div>
                            <div class="detail-wrap">
                                <a href="#">
                                    <h5><?php echo e(__('Property')); ?></h5>
                                    <p><?php echo e(__('Property management refers to the administration, operation, and oversight of real estate properties on behalf of property owners.')); ?></p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="card ecom-product">
                        <div class="card-body p-10">
                            <div class="product-imgwrap"><img class="img-fluid"
                                                              src="<?php echo e(asset('assets/images/landing/3.png')); ?>"
                                                              alt="1.jpg"></div>
                            <div class="detail-wrap">
                                <a href="#">
                                    <h5><?php echo e(__('Property Detail')); ?></h5>
                                    <p><?php echo e(__('Property management refers to the administration, operation, and oversight of real estate properties on behalf of property owners.')); ?></p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="card ecom-product">
                        <div class="card-body p-10">
                            <div class="product-imgwrap"><img class="img-fluid"
                                                              src="<?php echo e(asset('assets/images/landing/4.png')); ?>"
                                                              alt="1.jpg"></div>
                            <div class="detail-wrap">
                                <a href="#">
                                    <h5><?php echo e(__('Tenant')); ?></h5>
                                    <p><?php echo e(__('Property management refers to the administration, operation, and oversight of real estate properties on behalf of property owners.')); ?></p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="card ecom-product">
                        <div class="card-body p-10">
                            <div class="product-imgwrap"><img class="img-fluid"
                                                              src="<?php echo e(asset('assets/images/landing/5.png')); ?>"
                                                              alt="1.jpg"></div>
                            <div class="detail-wrap">
                                <a href="#">
                                    <h5><?php echo e(__('Invoice')); ?></h5>
                                    <p><?php echo e(__('Property management refers to the administration, operation, and oversight of real estate properties on behalf of property owners.')); ?></p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- demo end-->
<!-- header otpion start-->
<section class="landheader-comp space-py-100 overflow-visible" id="pricing">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1">
                <div class="land-title">
                    <h2 class="wow fadeInLeft"><?php echo e(__('Affordable Pricing Based On Your Needs')); ?></h2>
                </div>
            </div>
        </div>
        <div class="row pricing-grid">
            <?php $__currentLoopData = $subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subscription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-xxl-3 cdx-xl-50 col-sm-6">
                    <div class="codex-pricingtbl">
                        <div class="price-header">
                            <h2><?php echo e($subscription->title); ?></h2>
                            <div class="price-value"><?php echo e(subscriptionPaymentSettings()['CURRENCY_SYMBOL'].$subscription->package_amount); ?><span>/ <?php echo e($subscription->interval); ?></span></div>
                        </div>
                        <ul class="cdxprice-list">
                            <li><span> <i class="text-success mr-4" data-feather="check-circle"></i><?php echo e($subscription->user_limit); ?></span><?php echo e(__('User Limit')); ?></li>
                            <li><span> <i class="text-success mr-4" data-feather="check-circle"></i><?php echo e($subscription->property_limit); ?></span><?php echo e(__('Property Limit')); ?></li>
                            <li><span> <i class="text-success mr-4" data-feather="check-circle"></i><?php echo e($subscription->tenant_limit); ?></span><?php echo e(__('Tenant Limit')); ?></li>
                            <li>
                                <?php if($subscription->couponCheck()>0): ?>
                                    <i class="text-success mr-4" data-feather="check-circle"></i>
                                <?php else: ?>
                                    <i class="text-danger mr-4" data-feather="x-circle"></i>
                                <?php endif; ?>
                                <?php echo e(__('Coupon Applicable')); ?>

                            </li>
                            <li>
                                <?php if($subscription->enabled_logged_history==1): ?>
                                    <i class="text-success mr-4" data-feather="check-circle"></i>
                                <?php else: ?>
                                    <i class="text-danger mr-4" data-feather="x-circle"></i>
                                <?php endif; ?>
                                <?php echo e(__('User Logged History')); ?>

                            </li>
                        </ul>
                        <a class="btn btn-primary" href="<?php echo e(route('register')); ?>"><?php echo e(__('Purchase Now')); ?> </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<!-- header otpion End-->
<!-- innderpages start-->
<section class="space-py-100" id="features">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1">
                <div class="land-title">
                    <h2 class="wow fadeInUp" data-wow-duration="1s"><?php echo e(__('Features')); ?> </h2>
                </div>
            </div>
        </div>
        <div class="row cdx-row">
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="demo-grid">
                    <div class="img-wrap"><img class="img-fluid"
                                               src="<?php echo e(asset('assets/images/landing/1.png')); ?>"
                                               alt="">
                        <div class="group-link"><a class="hover-link"
                                                   href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/bootstrap.png')); ?>"
                                    alt=""></a><a class="hover-link"
                                                  href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/tailwind.png')); ?>"
                                    alt=""></a></div>
                    </div>
                    <div class="demo-detail">
                        <h3><?php echo e(__('Dashboard')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="demo-grid">
                    <div class="img-wrap"><img class="img-fluid"
                                               src="<?php echo e(asset('assets/images/landing/2.png')); ?>"
                                               alt="">
                        <div class="group-link"><a class="hover-link"
                                                   href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/bootstrap.png')); ?>"
                                    alt=""></a><a class="hover-link"
                                                  href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/tailwind.png')); ?>"
                                    alt=""></a></div>
                    </div>
                    <div class="demo-detail">
                        <h3><?php echo e(__('Property')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="demo-grid">
                    <div class="img-wrap"><img class="img-fluid"
                                               src="<?php echo e(asset('assets/images/landing/4.png')); ?>"
                                               alt="">
                        <div class="group-link"><a class="hover-link"
                                                   href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/bootstrap.png')); ?>"
                                    alt=""></a><a class="hover-link"
                                                  href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/tailwind.png')); ?>"
                                    alt=""></a></div>
                    </div>
                    <div class="demo-detail">
                        <h3><?php echo e(__('Tenant')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="demo-grid">
                    <div class="img-wrap"><img class="img-fluid"
                                               src="<?php echo e(asset('assets/images/landing/5.png')); ?>"
                                               alt="">
                        <div class="group-link"><a class="hover-link"
                                                   href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/bootstrap.png')); ?>"
                                    alt=""></a><a class="hover-link"
                                                  href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/tailwind.png')); ?>"
                                    alt=""></a></div>
                    </div>
                    <div class="demo-detail">
                        <h3><?php echo e(__('Invoice detail')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="demo-grid">
                    <div class="img-wrap"><img class="img-fluid"
                                               src="<?php echo e(asset('assets/images/landing/7.png')); ?>"
                                               alt="">
                        <div class="group-link"><a class="hover-link"
                                                   href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/bootstrap.png')); ?>"
                                    alt=""></a><a class="hover-link"
                                                  href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/tailwind.png')); ?>"
                                    alt=""></a></div>
                    </div>
                    <div class="demo-detail">
                        <h3><?php echo e(__('Expenses')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="demo-grid">
                    <div class="img-wrap"><img class="img-fluid"
                                               src="<?php echo e(asset('assets/images/landing/6.png')); ?>"
                                               alt="">
                        <div class="group-link"><a class="hover-link"
                                                   href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/bootstrap.png')); ?>"
                                    alt=""></a><a class="hover-link"
                                                  href="javascript:void(0);"><img
                                    class="img-fluid"
                                    src="<?php echo e(asset('assets/images/landing/feathure/tailwind.png')); ?>"
                                    alt=""></a></div>
                    </div>
                    <div class="demo-detail">
                        <h3><?php echo e(__('User Roles & Permissions')); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- innderpages end-->

<section class="landheader-comp space-py-100 overflow-visible" id="faq">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1">
        <div class="land-title">
          <h2 class="wow fadeInLeft"><?php echo e(__('Frequently Asked Questions')); ?></h2>
        </div>
      </div>
    </div>
    <div class="row pricing-grid">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h4><?php echo e(__('General System Questions')); ?></h4>
          </div>
          <div class="card-body">
            <div class="codex-accordion accordion accordion-flush" id="general-que">
              
                                          <div class="accordion-item">
                                <a class="cdx-collapse" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#que-1"><?php echo e(__('What is the Smart Tenant System?')); ?></a>
                <div class="collapse show" id="que-1" data-bs-parent="#general-que">
                  <div class="accordion-body">
                    <p class="text-light"><?php echo e(__('It is a comprehensive Property Management SaaS solution designed to streamline all rental operations, including tenant screening, rent collection, maintenance request handling, and financial reporting for property owners and managers.')); ?></p>
                  </div>
                </div>
              </div>
                            
                                          <div class="accordion-item">
                                <a class="cdx-collapse collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#que-2"><?php echo e(__('How long does it take to set up my properties?')); ?></a>
                <div class="collapse" id="que-2" data-bs-parent="#general-que">
                  <div class="accordion-body">
                    <p class="text-light"><?php echo e(__('Onboarding is fast and user-friendly. You can manually enter properties and units for update. Most users can have their portfolio fully active within 30 minutes to an hour.')); ?></p>
                  </div>
                </div>
              </div>
                            
                                          <div class="accordion-item">
                                <a class="cdx-collapse collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#que-3"><?php echo e(__('Is my financial and tenant data secure?')); ?></a>
                <div class="collapse" id="que-3" data-bs-parent="#general-que">
                  <div class="accordion-body">
                    <p class="text-light"><?php echo e(__('Yes. We use industry-standard encryption protocols (SSL/TLS) and secure servers to protect all user and tenant data. Regular backups are performed, and user access is governed by strict role-based permissions.')); ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
                
                <div class="card mt-4">
          <div class="card-header">
            <h4><?php echo e(__('Tenant & Maintenance Support')); ?></h4>
          </div>
          <div class="card-body">
            <div class="codex-accordion accordion accordion-flush" id="tenant-que">
                            
                                          <div class="accordion-item">
                                <a class="cdx-collapse collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#que-4"><?php echo e(__('How do tenants submit maintenance requests?')); ?></a>
                <div class="collapse" id="que-4" data-bs-parent="#tenant-que">
                  <div class="accordion-body">
                    <p class="text-light"><?php echo e(__('Tenants can submit requests directly through their dedicated portal. They can describe the issue, upload photos, and track the status of the repair request in real-time, eliminating the need for phone calls and emails.')); ?></p>
                  </div>
                </div>
              </div>
                            
                                          <div class="accordion-item">
                                <a class="cdx-collapse collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#que-5"><?php echo e(__('Does the system support online rent payments?')); ?></a>
                <div class="collapse" id="que-5" data-bs-parent="#tenant-que">
                  <div class="accordion-body">
                    <p class="text-light"><?php echo e(__('Yes, the system integrates with various payment gateways (e.g., Stripe, PayPal) to facilitate secure, instant, and automated rent payments directly from the tenant portal. This greatly reduces late payments and manual reconciliation.')); ?></p>
                  </div>
                </div>
              </div>
                            
                                          <div class="accordion-item">
                                <a class="cdx-collapse collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#que-6"><?php echo e(__('Can property owners access reports and financial statements?')); ?></a>
                <div class="collapse" id="que-6" data-bs-parent="#tenant-que">
                  <div class="accordion-body">
                    <p class="text-light"><?php echo e(__('Absolutely. Property owners have a dedicated dashboard to view key metrics, profit & loss statements, rental income reports, and maintenance history for all their properties managed within the system.')); ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- footer start-->
<footer class="lan-footer space-py-10">
    <div class="container">
        <div class="row">
            <div class="col text-center">
                <div class="support-contain">
                    <div class="codex-brand">
                        <p class="mt-20 mb-20"><?php echo e(__('Copyright')); ?> <?php echo e(date('Y')); ?> <?php echo e(env('APP_NAME')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer end-->
<!-- tap to top start-->
<div class="scroll-top"><i class="fa fa-angle-double-up"></i></div>
<!-- tap to top end-->
<!-- main jquery-->
<script src="<?php echo e(asset('assets/js/jquery.js')); ?>"></script>
<!-- Feather iocns js-->
<script src="<?php echo e(asset('assets/js/icons/feather-icon/feather.js')); ?>"></script>
<!-- Wow js-->
<script src="<?php echo e(asset('assets/js/vendors/wow.min.js')); ?>"></script>

<script src="<?php echo e(asset('assets/js/vendors/slider/slick-sldier/slick.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/vendors/slider/slick-sldier/slick-custom.js')); ?>"></script>

<!-- Bootstrap js-->
<script src="<?php echo e(asset('assets/js/bootstrap.bundle.js')); ?>"></script>
<script>
    //*** Header Js ***//
    $(window).scroll(function () {
        if ($(window).scrollTop() > 100) {
            $('header').addClass('sticky');
        } else {
            $('header').removeClass('sticky');
        }
    });

    //*** Menu Js ***//
    $(document).on("click", '.menu-action', function () {
        $('.menu-list').toggleClass('open');
    });
    $(document).on("click", '.close-menu', function () {
        $('.menu-list').removeClass('open');
    });

    //*** BACK TO TOP START ***//
    $(window).scroll(function () {
        if ($(window).scrollTop() > 450) {
            $('.scroll-top').addClass('show');
        } else {
            $('.scroll-top').removeClass('show');
        }
    });
    $(document).ready(function () {
        $(document).on("click", '.scroll-top', function () {
            $('html, body').animate({scrollTop: 0}, '450');
        });
    });

    //*** WOW Js ***//
    new WOW().init();
</script>
</body>
</html><?php /**PATH C:\xampp\htdocs\My_Projects\Smart_Tenant_SaaS - Copy\main_file\resources\views/layouts/landing.blade.php ENDPATH**/ ?>