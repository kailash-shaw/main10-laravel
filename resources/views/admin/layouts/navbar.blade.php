   <nav class="main-header navbar navbar-expand navbar-white navbar-light">
       <!-- Left navbar links -->
       <ul class="navbar-nav">
           <li class="nav-item">
               <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
           </li>
           {{-- <li class="nav-item d-none d-sm-inline-block">
               <a href="{{ asset('AdminLTE') }}/index3.html" class="nav-link">Home</a>
           </li> --}}
       </ul>
       <!-- Right navbar links -->
       <ul class="navbar-nav ml-auto">
           <!-- Navbar Search -->
           {{-- <li class="nav-item">
               <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                   <i class="fas fa-search"></i>
               </a>
               <div class="navbar-search-block">
                   <form class="form-inline">
                       <div class="input-group input-group-sm">
                           <input class="form-control form-control-navbar" type="search" placeholder="Search"
                               aria-label="Search">
                           <div class="input-group-append">
                               <button class="btn btn-navbar" type="submit">
                                   <i class="fas fa-search"></i>
                               </button>
                               <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                   <i class="fas fa-times"></i>
                               </button>
                           </div>
                       </div>
                   </form>
               </div>
           </li> --}}

           <!-- Messages Dropdown Menu -->
           <li class="nav-item dropdown">
               <a class="nav-link" data-toggle="dropdown" href="{{ asset('AdminLTE') }}/#">
                   <img src="{{ asset('AdminLTE') }}/dist/img/user1-128x128.jpg" alt="User Avatar"
                       class="img-size-50 mr-3 img-circle profile-img">
               </a>
               <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                   <a href="{{ route('adminChangePassword') }}" class="dropdown-item">
                       <!-- Message Start -->
                       <div class="media">
                           <div class="media-body">
                               <h3 class="dropdown-item-title">
                                   Change Password
                                   {{-- <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span> --}}
                               </h3>
                           </div>
                       </div>
                       <!-- Message End -->
                   </a>
                   <a href="{{ url('/') }}" class="dropdown-item">
                       <!-- Message Start -->
                       <div class="media">
                           <div class="media-body">
                               <h3 class="dropdown-item-title">
                                   Setting
                                   {{-- <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span> --}}
                               </h3>
                           </div>
                       </div>
                       <!-- Message End -->
                   </a>

                   <div class="dropdown-divider"></div>
                   <a href="{{ route('logout') }}" class="dropdown-item dropdown-footer">Logout</a>
               </div>
           </li>

           <li class="nav-item">
               <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                   <i class="fas fa-expand-arrows-alt"></i>
               </a>
           </li>

       </ul>
   </nav>
