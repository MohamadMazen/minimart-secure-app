<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Character encoding setup -->
    <meta charset="UTF-8">

    <!-- Responsive viewport for mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Browser page title -->
    <title>Security Audit Logs - Minimart Admin</title>

    <!-- Tailwind CSS CDN for responsive UI styling -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /*
        |--------------------------------------------------------------------------
        | Global Font Styling
        |--------------------------------------------------------------------------
        |
        | Applies Plus Jakarta Sans font across the whole application.
        |
        */

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col antialiased">

    <!--
    |--------------------------------------------------------------------------
    | Premium Navigation Bar
    |--------------------------------------------------------------------------
    |
    | Sticky top navigation with:
    | - Logo branding
    | - Dashboard button
    | - Product catalog shortcut
    |
    -->

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex justify-between h-16">

                <!-- Brand Logo Section -->
                <div class="flex items-center">

                    <!-- Dashboard Link -->
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center space-x-2.5 group">

                        <!-- Logo Icon -->
                        <div class="bg-orange-500 text-white p-2 rounded-xl shadow-md shadow-orange-500/20 group-hover:scale-105 transition duration-200">

                            <!-- SVG Cart Icon -->
                            <svg class="h-5 w-5"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2.5"
                                 viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z">
                                </path>
                            </svg>
                        </div>

                        <!-- Brand Name -->
                        <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                            MINI<span class="text-orange-500">MART</span>
                        </span>
                    </a>

                    <!-- Optional Security Label -->
                    <span class="ml-4 pl-4 border-l border-slate-200 text-[10px] font-mono text-red-600 uppercase tracking-widest hidden lg:inline">
                        <!-- Reserved for security status text -->
                    </span>
                </div>

                <!-- Navigation Action Buttons -->
                <div class="flex items-center space-x-3">

                    <!-- Back to Dashboard Button -->
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition duration-200">

                        &larr; Back to Dashboard
                    </a>

                    <!-- Product Catalog Button -->
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-white bg-orange-500 hover:bg-orange-600 rounded-xl shadow-md shadow-orange-500/10 transition duration-200">

                        Back to Catalog
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <!--
    |--------------------------------------------------------------------------
    | Main Page Content
    |--------------------------------------------------------------------------
    -->

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">

        <!-- Page Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <!-- Main Title -->
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                    Security Audit Logs
                </h1>
            </div>

            <!-- Monitoring Status -->
            <div>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200/50 animate-pulse">

                    Monitoring Active
                </span>
            </div>
        </div>

        <!--
        |--------------------------------------------------------------------------
        | Backend Security Metrics Calculation
        |--------------------------------------------------------------------------
        |
        | Calculates:
        | - Total logs
        | - Failed logins
        | - Critical delete actions
        |
        -->

        @php

            // Total logs count
            $totalCount = $logs->count();

            // Count logs containing FAILED
            $failedLogins = $logs->filter(
                fn($log) => Str::contains($log->activity, 'FAILED')
            )->count();

            // Count logs containing DELETE
            $criticalActions = $logs->filter(
                fn($log) => Str::contains($log->activity, 'DELETE')
            )->count();

        @endphp

        <!--
        |--------------------------------------------------------------------------
        | Security Metrics Cards
        |--------------------------------------------------------------------------
        -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <!-- Total Events Card -->
            <div class="bg-white border border-slate-100 p-6 rounded-2xl shadow-sm flex items-center space-x-4">

                <div class="p-3.5 bg-blue-50 text-blue-600 rounded-xl text-xl">
                    📄
                </div>

                <div>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Total Recorded Events
                    </p>

                    <h3 class="text-2xl font-black text-slate-900 mt-1">
                        {{ $totalCount }}
                    </h3>
                </div>
            </div>

            <!-- Failed Login Attempts Card -->
            <div class="bg-white border border-slate-100 p-6 rounded-2xl shadow-sm flex items-center space-x-4">

                <div class="p-3.5 bg-rose-50 text-rose-600 rounded-xl text-xl">
                    🚨
                </div>

                <div>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Failed Login Attempts
                    </p>

                    <h3 class="text-2xl font-black text-rose-600 mt-1">
                        {{ $failedLogins }}
                    </h3>
                </div>
            </div>

            <!-- Critical Delete Actions -->
            <div class="bg-white border border-slate-100 p-6 rounded-2xl shadow-sm flex items-center space-x-4">

                <div class="p-3.5 bg-red-50 text-red-600 rounded-xl text-xl">
                    ⚠️
                </div>

                <div>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Critical Deletions
                    </p>

                    <h3 class="text-2xl font-black text-red-600 mt-1">
                        {{ $criticalActions }}
                    </h3>
                </div>
            </div>
        </div>

        <!--
        |--------------------------------------------------------------------------
        | Audit Logs Table
        |--------------------------------------------------------------------------
        -->

        <div class="bg-white shadow-sm border border-slate-200 rounded-2xl overflow-hidden">

            <!-- Responsive Table Wrapper -->
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-200">

                    <!-- Table Header -->
                    <thead class="bg-slate-900 text-slate-200 text-xs font-extrabold uppercase tracking-wider">

                        <tr>
                            <th class="px-6 py-4 text-left">Timestamp</th>
                            <th class="px-6 py-4 text-left">Security Event</th>
                            <th class="px-6 py-4 text-left">Audit Description</th>
                            <th class="px-6 py-4 text-left">Authorized Subject</th>
                            <th class="px-6 py-4 text-left">IP Address</th>
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="bg-white divide-y divide-slate-100 text-sm">

                        <!-- Loop Through Logs -->
                        @forelse($logs as $log)

                            <tr class="hover:bg-slate-50/80 transition duration-150">

                                <!-- Timestamp -->
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500 font-mono">

                                    {{ $log->created_at->format('Y-m-d H:i:s') }}
                                </td>

                                <!-- Activity Badge -->
                                <td class="px-6 py-4 whitespace-nowrap">

                                    @if(Str::contains($log->activity, 'DELETE'))

                                        <!-- Delete Badge -->
                                        <span class="px-3 py-1 inline-flex text-[10px] font-extrabold uppercase rounded-full bg-red-100 text-red-800 border border-red-200">

                                            {{ $log->activity }}
                                        </span>

                                    @elseif(Str::contains($log->activity, 'CREATE') || Str::contains($log->activity, 'UPDATE'))

                                        <!-- Create/Update Badge -->
                                        <span class="px-3 py-1 inline-flex text-[10px] font-extrabold uppercase rounded-full bg-amber-100 text-amber-800 border border-amber-200">

                                            {{ $log->activity }}
                                        </span>

                                    @elseif(Str::contains($log->activity, 'FAILED'))

                                        <!-- Failed Badge -->
                                        <span class="px-3 py-1 inline-flex text-[10px] font-extrabold uppercase rounded-full bg-rose-100 text-rose-800 border border-rose-200 animate-pulse">

                                            {{ $log->activity }}
                                        </span>

                                    @else

                                        <!-- Default Badge -->
                                        <span class="px-3 py-1 inline-flex text-[10px] font-extrabold uppercase rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">

                                            {{ $log->activity }}
                                        </span>

                                    @endif
                                </td>

                                <!-- Log Description -->
                                <td class="px-6 py-4 text-slate-700 font-medium">

                                    {{ $log->description }}
                                </td>

                                <!-- User Information -->
                                <td class="px-6 py-4 whitespace-nowrap text-slate-600 font-bold">

                                    <!-- User Name -->
                                    {{ $log->user ? $log->user->name : 'Anonymous Client' }}

                                    <!-- User Email -->
                                    <span class="block text-[10px] text-slate-400 font-normal mt-0.5">

                                        {{ $log->user ? $log->user->email : 'System Access' }}
                                    </span>
                                </td>

                                <!-- IP Address -->
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500 font-mono">

                                    {{ $log->ip_address }}
                                </td>
                            </tr>

                        @empty

                            <!-- Empty State -->
                            <tr>
                                <td colspan="5"
                                    class="px-6 py-16 text-center text-slate-400 italic font-medium">

                                    No system activities recorded in the database yet.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!--
    |--------------------------------------------------------------------------
    | Footer
    |--------------------------------------------------------------------------
    -->

    <footer class="bg-white border-t border-slate-100 py-6 mt-12">

        <div class="max-w-7xl mx-auto px-4 text-center text-[10px] text-slate-400 font-mono tracking-widest">

            Minimart Logging Engine &copy; {{ date('Y') }}
        </div>
    </footer>

</body>
</html>