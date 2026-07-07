<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{asset('Admin/img/user2-160x160.jpg')}}" class="img-circle" alt=" Image">
            </div>
            <div class="pull-left info">
                <p></p>
                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MAIN NAVIGATION</li>
            <li class="{{Route::currentRouteName()== 'admin-dashboard' ? 'active' : ''}}"><a href="{{route('admin-dashboard')}}"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
            <li class="{{Route::currentRouteName()== 'admin-setting' ? 'active' : ''}}"><a href="{{route('admin-setting')}}"><i class="fa fa-wrench"></i> <span>Setting</span></a></li>
            <li class="{{Route::currentRouteName()== 'admin-questions.index' ? 'active' : ''}}"><a href="{{route('admin-questions.index')}}"><i class="fa fa-wrench"></i> <span>Questions</span></a></li>
           <li class="{{Route::currentRouteName()== 'admin-tests.index' ? 'active' : ''}}"><a href="{{route('admin-tests.index')}}"><i class="fa fa-wrench"></i> <span>Tests</span></a></li>
           <li class="{{Route::currentRouteName()== 'admin-users.index' ? 'active' : ''}}"><a href="{{route('admin-users.index')}}"><i class="fa fa-dashboard"></i> <span>Users</span></a></li>
           <li class="{{Route::currentRouteName()== 'admin-users-played.index' ? 'active' : ''}}"><a href="{{route('admin-users-played.index')}}"><i class="fa fa-dashboard"></i> <span>Users Played</span></a></li>
           <li class="{{Route::currentRouteName()== 'admin-leaderboard.index' ? 'active' : ''}}"><a href="{{route('admin-leaderboard.index')}}"><i class="fa fa-dashboard"></i> <span>Leaderboard</span></a></li>
           <li class="{{Route::currentRouteName()== 'admin-leaderboard-final.index' ? 'active' : ''}}"><a href="{{route('admin-leaderboard-final.index')}}"><i class="fa fa-dashboard"></i> <span>Final Leaderboard</span></a></li>          

        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
