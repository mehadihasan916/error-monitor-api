<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="shortcut icon" href="{{ asset('admin') }}/assets/images/favicon.ico">

        <!-- Bootstrap Css -->
        <link href="{{ asset('admin') }}/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet"
            type="text/css" />
        <!-- Icons Css -->
        <link href="{{ asset('admin') }}/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{ asset('admin') }}/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ asset('admin') }}/assets/css/custom.css">

    </head>
    <body >
    <div id="layout-wrapper">

        @include('admin.layouts.topbar')

        @include('admin.layouts.leftside_menu')



        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        {{-- @yield('page_content') --}}
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    {{ $slot }}
                </div>
            </div>
        </div>
        <!-- End content-page -->

    </div>

    <script>
        var resizefunc = [];
    </script>

    <script src="{{ asset('admin') }}/assets/libs/jquery/jquery.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/node-waves/waves.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/apexcharts/apexcharts.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/pages/dashboard.init.js"></script>
    <script src="{{ asset('admin') }}/assets/js/app.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/pages/form-validation.init.js"></script>
    <script src="{{ asset('admin/assets/js/apexcharts-light.js') }}"></script>
    <script src="{{ asset('admin/assets/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/dashboard.js') }}"></script>
    </body>
</html>
