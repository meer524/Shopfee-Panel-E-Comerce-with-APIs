<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Shopfee Panel | @yield('title') </title>
        <!-- Google Font: Source Sans Pro -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{asset('admin-assets/plugins/fontawesome-free/css/all.min.css')}}">

        {{-- Bootstrap 5.3 --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        
        {{-- Dropzone link --}}
        <link rel="stylesheet" href="{{asset('admin-assets/plugins/dropzone/min/dropzone.min.css')}}">

        <link rel="stylesheet" href="{{asset('admin-assets/plugins/summernote/summernote.min.css')}}">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{asset('admin-assets/css/adminlte.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin-assets/css/custom.css')}}">

        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

        <meta name="csrf-token" content="{{ csrf_token() }}">      {{--csrf-token for every page--}} 
    </head>
    <body class="hold-transition sidebar-mini layout-fixed">
        <!-- Site wrapper -->
        <div class="wrapper">
            <!-- Navbar -->
            <nav class="main-header navbar navbar-expand navbar-white navbar-light">
                <!-- Right navbar links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                    </li>                   
                </ul>
                {{-- <div class="navbar-nav pl-2">
                    <ol class="breadcrumb p-0 m-0 bg-white">
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div> --}}
                
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link p-0 pr-3" data-toggle="dropdown" href="#">
                            <img src="{{asset('admin-assets/img/avatar5.png')}}" class='img-circle elevation-2' width="40" height="40" alt="">
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-3">
                            <h4 class="h4 mb-0"><strong>{{ Auth::user()->name }}</strong></h4>
                            <div class="mb-3">{{ Auth::user()->email }}</div>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('setting.index') }}" class="dropdown-item">
                                <i class="fas fa-user-cog mr-2"></i> Settings                               
                            </a>
                            
                            <div class="dropdown-divider"></div>
                            <a href="{{route('admin.logout')}}" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout                         
                            </a>                            
                        </div>
                    </li>
                </ul>
            </nav>
            <!-- /.navbar -->
            
            <!-- Main Sidebar Container -->
              @include('admin.layouts.sidebar') 

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                
                @yield('content')

            </div>
            <!-- /.content-wrapper -->
            <footer class="main-footer" style="margin-top: auto;">
                
                <strong>Copyright &copy; 2026 Shopfee E-Commerce Shop All rights reserved.
            </footer>
            
        </div>
        <!-- ./wrapper -->
        <!-- jQuery -->
        <script src="{{asset('admin-assets/plugins/jquery/jquery.min.js')}}"></script>
        <!-- Bootstrap 4 -->
        <script src="{{asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <!-- AdminLTE App -->
        <script src="{{asset('admin-assets/js/adminlte.min.js')}}"></script>
        {{-- dropzone js --}}
        <script src="{{asset('admin-assets/plugins/dropzone/min/dropzone.min.js')}}"></script>

        <script src="{{asset('admin-assets/plugins/summernote/summernote.min.js')}}"></script>

        <!-- AdminLTE for demo purposes -->
        <script src="{{asset('admin-assets/js/demo.js')}}"></script>

        {{-- Bootstrap 5.3 --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

        {{-- This is CSRF Token this will used on every page, for this we add meta tag in <head> --}}
        <script type="text/javascript">
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(".summernote").summernote();

        </script>

        <script>
            $(document).ready(function() {
                // Target alerts that start with 'alert-s'
                setTimeout(function() {
                    $('.alert-success, [class*="alert-s"]').fadeOut('slow', function() {
                        $(this).remove();
                    });
                }, 2800); // 2800 milliseconds = 2.8 seconds
            });
        </script>

        @yield('customJs')
    </body>
</html>