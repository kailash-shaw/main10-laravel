 <aside class="main-sidebar sidebar-dark-primary elevation-4">
     <!-- Brand Logo -->
     <a href="{{ route('adminDashboard') }}" class="brand-link">
         <img src="{{ asset('AdminLTE') }}/dist/img/AdminLTELogo.png" alt="AdminLTE Logo"
             class="brand-image img-circle elevation-3" style="opacity: .8">
         <span class="brand-text font-weight-light">Main10</span>
     </a>

     <!-- Sidebar -->
     <div class="sidebar">
         <!-- Sidebar user panel (optional) -->
         <!--div class="user-panel mt-3 pb-3 mb-3 d-flex">
             <div class="image">
                 <img src="{{ asset('AdminLTE') }}/dist/img/user2-160x160.jpg" class="img-circle elevation-2"
                     alt="User Image">
             </div>
             <div class="info">
                 <a href="{{ asset('AdminLTE') }}/#" class="d-block">Alexander Pierce</a>
             </div>
         </div-->

         <!-- SidebarSearch Form -->
         <!--div class="form-inline">
             <div class="input-group" data-widget="sidebar-search">
                 <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                     aria-label="Search">
                 <div class="input-group-append">
                     <button class="btn btn-sidebar">
                         <i class="fas fa-search fa-fw"></i>
                     </button>
                 </div>
             </div>
         </div-->

         <!-- Sidebar Menu -->
         <nav class="mt-2">
             <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                 data-accordion="false">

                 <!---:-sub menu sample-:--->
                 {{-- <li class="nav-item menu-open">
                     <a href="#" class="nav-link active ">
                         <i class="nav-icon fas fa-tachometer-alt"></i>
                         <p>
                             Dashboard
                             <i class="right fas fa-angle-left"></i>
                         </p>
                     </a>
                     <ul class="nav nav-treeview">
                         <li class="nav-item">
                             <a href="{{ asset('AdminLTE') }}/./index.html" class="nav-link active">
                 <i class="far fa-circle nav-icon"></i>
                 <p>Dashboard v1</p>
                 </a>
                 </li>
                 <li class="nav-item">
                     <a href="{{ asset('AdminLTE') }}/./index2.html" class="nav-link">
                         <i class="far fa-circle nav-icon"></i>
                         <p>Dashboard v2</p>
                     </a>
                 </li>
                 <li class="nav-item">
                     <a href="{{ asset('AdminLTE') }}/./index3.html" class="nav-link">
                         <i class="far fa-circle nav-icon"></i>
                         <p>Dashboard v3</p>
                     </a>
                 </li>
             </ul>
             </li> --}}

             <li class="nav-item">
                 <a href="{{ route('adminDashboard') }}" class="nav-link @if (request()->is('admin/dashboard'))
                        active
                 @endif ">
                     <i class="nav-icon fas fa-th"></i>
                     <p>
                         Dashboard
                         {{-- <span class="right badge badge-danger">New</span> --}}
                     </p>
                 </a>
             </li>

             {{-- <li class="nav-header">Agent</li> --}}
             <li class="nav-item">
                 <a href="{{ route('agent.index')}}" class="nav-link @if (request()->is('admin/agent')||request()->is('admin/agent/*'))
                        active
                 @endif ">
                     <i class="nav-icon fas fa-ellipsis-h"></i>
                     <p>Agent List</p>
                 </a>
             </li>
             <li class="nav-item">
                 <a href="{{ route('serviceList')}}" class="nav-link @if (request()->is('admin/service-list')||request()->is('admin/service-detail/*'))
                        active
                 @endif ">
                     <i class="nav-icon fas fa-ellipsis-h"></i>
                     <p>Service List</p>
                 </a>
             </li>
             <li class="nav-item">
                 <a href="{{ route('about-us.index')}}" class="nav-link @if (request()->is('admin/about-us')||request()->is('admin/about-us/*'))
                        active
                 @endif ">
                     <i class="nav-icon fas fa-ellipsis-h"></i>
                     <p>About Us</p>
                 </a>
             </li>
             <li class="nav-item">
                 <a href="{{ route('help-center.index')}}" class="nav-link @if (request()->is('admin/help-center')||request()->is('admin/help-center/*'))
                        active
                 @endif ">
                     <i class="nav-icon fas fa-ellipsis-h"></i>
                     <p>Help Center</p>
                 </a>
             </li>
             <li class="nav-item">
                 <a href="{{ route('adminChangePassword')}}" class="nav-link @if (request()->is('admin/change-password'))
                        active
                 @endif ">
                     <i class="nav-icon fas fa-ellipsis-h"></i>
                     <p>Change Password</p>
                 </a>
             </li>



             </ul>
         </nav>
         <!-- /.sidebar-menu -->
     </div>
     <!-- /.sidebar -->
 </aside>
