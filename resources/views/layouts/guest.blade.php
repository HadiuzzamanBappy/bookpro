<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('home.basic.css')
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">

        <div class="hero_area">
            <!-- header section strats -->
            @include('home.basic.header')
            <!-- end header section -->
        </div>
        <section class="auth-section">
            <div class="min-h-full flex flex-col sm:justify-center items-center py-32 bg-gray-100">
                <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                    {{ $slot }}
                </div>
            </div>
        </section>
        @include('home.basic.footer')
        <!-- script section -->
        @include('home.basic.js')

    </body>
</html>
