<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <!-- SYLESHEETS
            ============================================= -->

    <link href="{{ asset('frontend_css/aos.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend_css/style1.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend_css/swiper.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend_css/lightgallery.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend_css/plugin.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('frontned_css/sm-core-css.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('frontend_css/sm-clean.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('frontend_css/thaw-flex.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('frontend_css/font.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('frontend_css/fontawesome.min.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('frontend_css/style.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('frontend_css/responsive.css') }}" type="text/css" />
    <link rel="icon" href="{{ asset('img/fav-icon.png') }}">
    <script>
        document.documentElement.className = 'js';
    </script>
    <!-- EXTERNAL STYLES
            ============================================= -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

    <!-- DOCUMENT TITLES
            ============================================= -->
    <title>MoodBeat</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MoodBeat') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="//unpkg.com/alpinejs" defer></script>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="demo-1">




    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
   <script src="{{ asset('frontend_css/font.css')}}"></script>
     <script src="{{ asset('frontend_js/jquery.3.5.1.min.js')}}"></script>
        <script src="{{ asset('frontend_js/main.js')}}"></script>
        <script src="{{ asset('frontend_js/countdown-dugem.js')}}"></script>
        <script src="{{ asset('frontend_js/dugem-lightbox.js')}}"></script>
        <script src="{{ asset('frontend_js/dugem-carousel.js')}}"></script>
        <script type="{{ asset('frontend_js/aos.js')}}"></script>
        <script src="{{ asset('frontend_js/demo1.js')}}"></script>
        <script src="{{ asset('frontend_js/jquery.smartmenus.min.js')}}"></script>
        <script src="{{ asset('frontend_js/swiper-bundle.min.js')}}"></script>
        <script src="{{ asset('frontend_js/lightgallery.min.js')}}"></script>
        <script src="{{ asset('frontend_js/aos.js')}}"></script>


    </body>

</html>

