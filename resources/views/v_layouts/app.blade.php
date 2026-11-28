<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('image/simora-icon.svg') }}">
    <title>{{ $judul ?? 'SIMORA' }} — Marketplace Motor Bekas Terpercaya</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Vendor Styles -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/nouislider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

    <!-- SIMORA Theme Styles -->
    <link rel="stylesheet" href="{{ asset('frontend/css/custom-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/simora-marketplace.css') }}?v={{ file_exists(public_path('frontend/css/simora-marketplace.css')) ? filemtime(public_path('frontend/css/simora-marketplace.css')) : 1 }}">

    @stack('styles')
</head>

<body class="simora-marketplace">

    @include('v_layouts.partials.topbar')
    @include('v_layouts.partials.header')

    <main class="section" style="padding-top:18px;padding-bottom:36px;">
        <div class="container">
            <div class="row">
                <div id="main" class="col-md-12">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    @include('v_layouts.partials.footer')

    <!-- Vendor Scripts -->
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/slick.min.js') }}"></script>
    <script src="{{ asset('frontend/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.zoom.min.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
    <script src="{{ asset('frontend/js/custom-theme.js') }}"></script>

    @stack('scripts')
</body>
</html>
