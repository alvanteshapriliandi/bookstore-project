<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SeoDash Free Bootstrap Admin Template by Adminmart</title>
        <link rel="shortcut icon" type="image/png" href="{{ asset('vendor/images/logos/seodashlogo.png')}}" />
        <link rel="stylesheet" href="{{ asset('vendor/css/styles.min.css')}}" />
        <style>
            /* Make blue background fill the whole app area */
            body,
            .page-wrapper,
            .body-wrapper {
                background-color: #ecf3ff !important;
            }

            .page-wrapper {
                min-height: 100vh;
            }

            .sidebar-nav ul .sidebar-item.selected > .sidebar-link.active, .sidebar-nav ul .sidebar-item.selected > .sidebar-link, .sidebar-nav ul .sidebar-item > .sidebar-link.active {
                background-color: rgba(41, 82, 255, 0.1);
                color: #2952ff;
            }
        </style>
    </head>
    <body>
        <!--  Body Wrapper -->
        <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
            <!-- Sidebar Start -->
            @include('partials.sidebar')
            <!--  Sidebar End -->
            <!--  Main wrapper -->
            <div class="body-wrapper">
                <!--  Header Start -->
                @include('partials.header')
                <!--  Header End -->
                
                <!-- Start Content -->
                @yield('content')
                <!-- End Content -->
            </div>
        </div>
        <script src="{{ asset('vendor/libs/jquery/dist/jquery.min.js')}}"></script>
        <script src="{{ asset('vendor/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{ asset('vendor/libs/apexcharts/dist/apexcharts.min.js')}}"></script>
        <script src="{{ asset('vendor/libs/simplebar/dist/simplebar.js')}}"></script>
        <script src="{{ asset('vendor/js/sidebarmenu.js')}}"></script>
        <script src="{{ asset('vendor/js/app.min.js')}}"></script>
        <script src="{{ asset('vendor/js/dashboard.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
    </body>
</html>