<!DOCTYPE html>
<!--[if lt IE 7]><html class="no-js lt-ie10 lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]><html class="no-js lt-ie10 lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]><html class="no-js lt-ie10 lt-ie9"> <![endif]-->
<!--[if IE 9]><html class="no-js lt-ie10"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js">
<!--<![endif]-->

<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <title>SBI | @yield('title')</title>
    <meta name="description" content="The theme of the contest is Positivity and through SBI wizards we hope to bring forward the spirit of Positivity, team work and healthy competition. The contest is unique in its approach because it will not only engage SBI employees but will also reach their family members.">
    <meta name="title" content="Welcome to SBI Wizards Family Quiz-2025. A Pan-India Quiz Event for Families and Staff Members of SBI">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Favicons -->
     <link rel="icon" href="{{asset('Front/img/favicon.png')}}" type="image/gif" sizes="16x16">
    <!-- FONTS -->
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Inter:100,200,300,400,400italic,500,600,700,700italic,900'>
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Montserrat:100,200,300,400,400italic,500,600,700,700italic,900'>
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,400italic,500,600,700,700italic,900'>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Bootstrap core CSS -->
    <link href="{{asset('Front/css/bootstrap.min.css')}}" rel="stylesheet">
    <!--CSS -->
    <link href="{{asset('Front/css/style.css')}}" rel="stylesheet" type="text/css">
    <link rel='stylesheet' href="{{asset('Front/content/agency7/css/structure.css')}}">
    <link rel='stylesheet' href="{{asset('Front/content/agency7/css/agency7.css')}}">
   
    @stack('css')
</head>

<body class="{{(request()->segment(1) == '')?'home':''}} page theme-betheme woocommerce-no-js template-slider content-brightness-light input-brightness-light button-custom layout-full-width if-zoom hide-love no-shadows header-transparent header-fw sticky-header sticky-tb-color ab-hide subheader-both-center menu-line-below menuo-right menuo-no-borders mobile-tb-center mobile-side-slide mobile-mini-mr-ll tablet-sticky mobile-sticky mobile-icon-user-ss mobile-icon-wishlist-ss mobile-icon-cart-ss mobile-icon-search-ss mobile-icon-wpml-ss mobile-icon-action-ss be-page-8 be-reg-2518 mobile-row-2-products mfn-variable-swatches product-zoom-disabled shop-sidecart-active mfn-ajax-add-to-cart">
    <div id="Wrapper">
        @include('front.template.header')
       	
        
        <div id="Content">
             @include('elements.admin.admin-notification-bar')
            @yield('content')
        </div>
        @include('front.template.footer')
        
    </div>
    <div id="body_overlay"></div>
    <div id="Side_slide" class="right light" data-width="250">
        <div class="close-wrapper"> <a href="#" class="close"><i class="icon-cancel-fine"></i></a> </div>

        <div class="menu_wrapper"></div>
    </div>
    
</body>
</html>