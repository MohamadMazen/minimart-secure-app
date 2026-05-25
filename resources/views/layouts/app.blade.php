<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>

        <!-- Character Encoding -->
        <meta charset="utf-8">

        <!-- Responsive Design Viewport -->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token for Security Protection -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Dynamic Application Title -->
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- External Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">

        <!-- Import Figtree Font -->
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Load CSS & JavaScript using Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>

    <!-- Main Body -->
    <body class="font-sans antialiased">

        <!-- Main Wrapper -->
        <div class="min-h-screen bg-gray-100">

            <!-- Include Navigation Bar Layout -->
            @include('layouts.navigation')

            <!-- Optional Page Header -->
            @if (isset($header))

                <header class="bg-white shadow">

                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

                        <!-- Display Header Content -->
                        {{ $header }}

                    </div>

                </header>

            @endif

            <!-- Main Page Content -->
            <main>

                <!-- Dynamic Page Content Slot -->
                {{ $slot }}

            </main>

        </div>

    </body>
</html>