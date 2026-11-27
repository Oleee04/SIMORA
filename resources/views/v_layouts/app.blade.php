<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('image/mm2.png') }}">
    <title>SIMORA - Showroom Motor Bekas Berkualitas</title>

    <!-- Google Fonts with Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- Vendor Styles -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/nouislider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

    <!-- SIMORA Custom Theme Style -->
    <link rel="stylesheet" href="{{ asset('frontend/css/custom-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/ui-mode.css') }}?v={{ filemtime(public_path('frontend/css/ui-mode.css')) }}">

    @stack('styles')
</head>

@php
    $isBeranda = (request()->segment(1) == '' || request()->segment(1) == 'beranda');
    $isSimple = ($isSimpleMode ?? false);
    $isBeranda3D = $isBeranda && !$isSimple;
@endphp
<body class="{{ $isBeranda3D ? 'is-3d-home' : '' }} {{ $isSimple ? 'ui-mode-simple' : 'ui-mode-modern' }}" data-ui-mode="{{ $uiMode ?? 'modern' }}">

    @if (!$isBeranda3D)
        @include('v_layouts.partials.topbar')
    @endif

    @include('v_layouts.partials.header')

    @if ($isBeranda3D)
        @include('v_layouts.partials.hero-search')
    @else
        @if ($isBeranda && $isSimple)
            @include('v_layouts.partials.hero-simple')
        @endif

        <main class="section">
            <div class="container">
                <div class="row">
                    <div id="main" class="col-md-12">
                        @yield('content')
                    </div>
                </div>
            </div>
        </main>

        @if ($isBeranda && $isSimple)
            @include('v_layouts.partials.stats')
            @include('v_layouts.partials.benefits')
            @include('v_layouts.partials.reviews')
        @endif

        @include('v_layouts.partials.footer')
    @endif

    @include('v_layouts.partials.ui-mode-modals')

    <!-- Vendor Scripts -->
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/slick.min.js') }}"></script>
    <script src="{{ asset('frontend/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.zoom.min.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>

    <!-- SIMORA Custom Theme Script -->
    <script src="{{ asset('frontend/js/custom-theme.js') }}"></script>
    <script src="{{ asset('frontend/js/ui-mode.js') }}"></script>

    @stack('scripts')
</body>
</html>
