<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>

        <!-- Character Encoding -->
        <meta charset="utf-8">

        <!-- Responsive Mobile View -->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Security Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Dynamic Application Title -->
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- External Font Optimization -->
        <link rel="preconnect" href="https://fonts.bunny.net">

        <!-- Import Figtree Font -->
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Load CSS & JavaScript Assets using Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>

    <!-- Main Body -->
    <body class="font-sans text-gray-900 antialiased">

        <!-- Full Screen Guest Layout Container -->
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">

            <!-- Application Logo -->
            <div>

                <!-- Redirect to Homepage -->
                <a href="/">

                    <!-- Blade Component Logo -->
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />

                </a>

            </div>

            <!-- Main Guest Card Container -->
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">

                <!-- Dynamic Guest Content -->
                {{ $slot }}

            </div>

        </div>

    </body>
</html>