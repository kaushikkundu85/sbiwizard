<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>SBI | @yield('title')</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="The theme of the contest is Positivity and through SBI wizards we hope to bring forward the spirit of Positivity, team work and healthy competition. The contest is unique in its approach because it will not only engage SBI employees but will also reach their family members.">
        <meta name="title" content="Welcome to SBI Wizards Family Quiz-2021. A Pan-India Quiz Event for Families and Staff Members of SBI">
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        @stack('meta')
        <link rel="icon" href="{{asset('Front/img/favicon.png')}}" type="image/gif" sizes="16x16">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
		<link href="{{asset('Front/css/hover.css')}}" rel="stylesheet" type="text/css">
		<link href="{{asset('Front/css/slick.css')}}" rel="stylesheet" type="text/css"/>
        <link href="{{asset('Front/css/slick-theme.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('Front/css/all.min.css')}}" rel="stylesheet" type="text/css">
		<link href="{{asset('Front/css/style.css')}}" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.1.0-6/css/all.css">
		
        @stack('css')
        
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-CNSDQTGFNG"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());
        
          gtag('config', 'G-CNSDQTGFNG');
        </script>
    </head>
    
	<body class="inner_login">
	@include('front.template.header')
    @include('elements.admin.admin-notification-bar')	
    @yield('content')
    @include('front.template.footer')
    @stack('javascript')	
    
    <script src="{{asset('Front/js/script.js')}}"></script>
</body>
</html> 