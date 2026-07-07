<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Admin Dashboard | {{config('app.name')}} </title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <!-- Bootstrap 3.3.7 -->
        <link rel="stylesheet" href="{{asset('Admin/bower_components/bootstrap/dist/css/bootstrap.min.css')}}">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{asset('Admin/bower_components/font-awesome/css/font-awesome.min.css')}}">
        <!-- Ionicons -->
        <link rel="stylesheet" href="{{asset('Admin/bower_components/Ionicons/css/ionicons.min.css')}}">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{asset('Admin/css/AdminLTE.min.css')}}">
        <!-- AdminLTE Skins. Choose a skin from the css/skins
             folder instead of downloading all of them to reduce the load. -->
        <link rel="stylesheet" href="{{asset('Admin/css/skins/skin-red.min.css')}}">
        <!-- Morris chart -->
        <!-- <link rel="stylesheet" href="{{asset('Admin/bower_components/morris.js/morris.css')}}"> -->
        <!-- jvectormap -->
        <link rel="stylesheet" href="{{asset('Admin/bower_components/jvectormap/jquery-jvectormap.css')}}">
        <!-- iCheck for checkboxes and radio inputs -->
        <link rel="stylesheet" href="{{asset('Admin/plugins/iCheck/all.css')}}">
        <!-- Date Picker -->
        <link rel="stylesheet" href="{{asset('Admin/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css')}}">
        <!-- Daterange picker -->
        <link rel="stylesheet" href="{{asset('Admin/bower_components/bootstrap-daterangepicker/daterangepicker.css')}}">
        <!-- bootstrap wysihtml5 - text editor -->
        <link rel="stylesheet" href="{{asset('Admin/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css')}}">

        <link type="text/css" rel="stylesheet" href="{{asset('Admin/css/lightgallery.css')}}" /> 
        <link type="text/css" rel="stylesheet" href="{{asset('Admin/css/select2.min.css')}}" /> 
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
        <link rel="stylesheet" href="{{asset('Admin/css/custom-print.css')}}">
        <link rel="stylesheet" href="{{asset('Admin/css/bootstrap-tagsinput.css')}}">
        <!-- Google Font -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <!-- custom css -->
        <link rel="stylesheet" href="{{asset('Admin/css/style.css')}}">

    </head>
    <body class="hold-transition skin-red sidebar-mini">
        <div class="wrapper">

            <header class="main-header">
                <!-- Logo -->
                <a href="{{route('admin-dashboard')}}" class="logo">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <span class="logo-mini"><b>S</b>B</b>I</b></span>
                    <!-- logo for regular state and mobile devices -->
                    <span class="logo-lg"><b> {{config('app.name')}} Admin</b></span>
                </a>
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                        <span class="sr-only">Toggle navigation</span>
                    </a>
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">

                            <li class="dropdown user user-menu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">

                                    <img src="{{asset('Admin/img/user2-160x160.jpg')}}" class="user-image" alt=" Image">
                                    <span class="hidden-xs">Admin</span>


                                </a>
                                <ul class="dropdown-menu">
                                    <!-- User image -->
                                    <li class="user-header">

                                        <img src="{{asset('Admin/img/user2-160x160.jpg')}}" class="img-circle" alt="Image">
                                        <p>

                                            
                                             <!-- <small>Member since Nov. 2012</small> -->
                                        </p>


                                    </li>
                                    <!-- Menu Footer-->
                                    <li class="user-footer">
                                      
                                        <div class="pull-right">
                                            <form action="{{route('admin-logout')}}" >
                                                
                                                <button type="submit" class="btn btn-default btn-flat">Sign out</button>
                                            </form>

                                        </div>
                                    </li>
                                </ul>
                            </li>
                            <!-- Control Sidebar Toggle Button -->
                            <!--
                            <li>
                                <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                            </li>
                            -->
                        </ul>
                    </div>
                </nav>
            </header>
            @include('elements.admin.admin-main-sidebar')
            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                @include('elements.admin.admin-notification-bar')
                @yield('content')
            </div>
            <!-- /.content-wrapper -->
            <footer class="main-footer">
                <div class="pull-right hidden-xs">
                    <!-- <b>Version</b> 2.4.0 -->
                    <!--Gourav Sarkar -->
                </div>
                <strong>Copyright &copy; 2020-{{date('Y')}} All rights
                    reserved.
                </strong>
            </footer>
            <div class="control-sidebar-bg"></div>
        </div>
        <!-- ./wrapper -->

        <!-- jQuery 3 -->
        <script src="{{asset('Admin/bower_components/jquery/dist/jquery.js')}}"></script>
        <!-- jQuery UI 1.11.4 -->
        <script src="{{asset('Admin/bower_components/jquery-ui/jquery-ui.min.js')}}"></script>
        <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
        <script>
        $.widget.bridge('uibutton', $.ui.button);
        </script>
        <!-- Bootstrap 3.3.7 -->
        <script src="{{asset('Admin/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>
        <!-- Morris.js charts -->
        <script src="{{asset('Admin/bower_components/raphael/raphael.min.js')}}"></script>
        <script src="{{asset('Admin/bower_components/morris.js/morris.min.js')}}"></script>
        <!-- Sparkline -->
        <script src="{{asset('Admin/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js')}}"></script>
        <!-- jvectormap -->
        <script src="{{asset('Admin/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js')}}"></script>
        <script src="{{asset('Admin/plugins/jvectormap/jquery-jvectormap-world-mill-en.js')}}"></script>
        <!-- jQuery Knob Chart -->
        <script src="{{asset('Admin/bower_components/jquery-knob/dist/jquery.knob.min.js')}}"></script>
        <!-- daterangepicker -->
        <script src="{{asset('Admin/bower_components/moment/min/moment.min.js')}}"></script>
        <script src="{{asset('Admin/bower_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
        <!-- datepicker -->
        <script src="{{asset('Admin/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"></script>
        <!-- Bootstrap WYSIHTML5 -->
        <script src="{{asset('Admin/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js')}}"></script>
        <!-- Slimscroll -->
        <script src="{{asset('Admin/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')}}"></script>
        <!-- FastClick -->
        <script src="{{asset('Admin/bower_components/fastclick/lib/fastclick.js')}}"></script>
        <!-- iCheck 1.0.1 -->
        <script src="{{asset('Admin/plugins/iCheck/icheck.min.js')}}"></script>
        <!-- AdminLTE App -->
        <script src="{{asset('Admin/js/adminlte.min.js')}}"></script>
        <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
        <script src="{{asset('Admin/js/pages/dashboard.js')}}"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="{{asset('Admin/js/demo.js')}}"></script>

        <script src="{{asset('Admin/bower_components/ckeditor/ckeditor.js')}}"></script>
        <!-- <script src="http://maps.googleapis.com/maps/api/js?libraries=places&amp;key={{config('tipsy.google_map_api_key')}}"></script> -->
        <script src="{{asset('Admin/js/jquery.placepicker.js')}}"></script>


        <script src="{{asset('Admin/js/lightgallery.min.js')}}"></script>

        <!-- lightgallery plugins -->
        <script src="{{asset('Admin/js/lg-thumbnail.min.js')}}"></script>
        <script src="{{asset('Admin/js/lg-fullscreen.min.js')}}"></script>

        <!-- tag input -->
        <script src="{{asset('Admin/js/bootstrap-tagsinput.min.js')}}"></script>
        <script src="{{asset('Admin/js/bootstrap-tagsinput-angular.min.js')}}"></script>
        <!-- type ahead -->
        <script src="{{asset('Admin/js/typeahead.bundle.js')}}"></script>
        <script src="{{asset('Admin/js/selecr2.full.min.js')}}"></script>

        <script>
            $(function() {
        $('.daterange-picker').daterangepicker({
            timePicker: true,
            timePicker24Hour: true,
            timePickerIncrement: 30,
            // startDate: moment().startOf('hour'),
            // endDate: moment().startOf('hour').add(32, 'hour'),
            minDate:moment().startOf('hour'),
            locale: {
                format: 'YYYY-MM-DD H:mm:s'
            }
        });
        });
        //Date picker
        $('#datepicker').datepicker({
            autoclose: true
        })
        $(function () {
        //Initialize Select2 Elements
            $('.select2').select2()
        });
        $(function () {
            CKEDITOR.replace('description');
        });
        </script>
        <script>
            $(document).ready(function () {
                //tooltip
                $('[data-toggle="tooltip"]').tooltip();
                
            });
        </script>
        @stack('js')
    </body>
</html>
