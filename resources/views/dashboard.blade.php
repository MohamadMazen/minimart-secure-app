<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Character encoding configuration -->
    <meta charset="UTF-8">

    <!-- Responsive viewport settings for mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Browser page title -->
    <title>Dashboard - Minimart</title>

    <!-- Tailwind CSS framework for responsive modern UI -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google font import -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Global custom styling -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<!-- Main body section -->
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col antialiased">

    <!-- ================= NAVIGATION BAR ================= -->
    <nav class="bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Navbar content wrapper -->
            <div class="flex justify-between h-16">

                <!-- Website logo and branding -->
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">

                        <!-- Logo icon -->
                        <div class="bg-orange-500 text-white p-2 rounded-xl shadow-md shadow-orange-500/20 group-hover:scale-105 transition duration-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">

                                <!-- Shopping cart icon path -->
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z">
                                </path>
                            </svg>
                        </div>

                        <!-- Brand text -->
                        <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                            MINI<span class="text-orange-500">MART</span>
                        </span>
                    </a>
                </div>

                <!-- User session information and logout -->
                <div class="flex items-center space-x-4">

                    <!-- Signed in user details -->
                    <span class="text-sm text-slate-600 hidden sm:inline-flex items-center space-x-2">

                        <!-- Session label -->
                        <span>Signed in as:</span>

                        <!-- Username -->
                        <strong class="text-slate-900 font-bold">
                            {{ Auth::user()->name }}
                        </strong>

                        <!-- Dynamic role badge -->
                        <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase 
                            {{ Auth::user()->role === 'admin' ? 'bg-orange-100 text-orange-700' : 'bg-emerald-100 text-emerald-700' }} tracking-wide">

                            {{ Auth::user()->role }}
                        </span>
                    </span>

                    <!-- Logout form -->
                    <form method="POST" action="{{ route('logout') }}" class="inline border-l border-slate-200 pl-4">

                        <!-- CSRF protection token -->
                        @csrf

                        <!-- Logout button -->
                        <button type="submit"
                            class="text-sm text-red-600 hover:text-red-700 font-bold transition duration-200">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- ================= MAIN DASHBOARD CONTENT ================= -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">

        <!-- Check if logged-in user is admin -->
        @if(Auth::user()->role === 'admin')

            <!-- ================= ADMIN DASHBOARD SECTION ================= -->
            <div class="space-y-8">

                <!-- Welcome banner -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 sm:p-10 relative overflow-hidden">

                    <!-- Banner text content -->
                    <div class="relative z-10 max-w-2xl">

                        <!-- Admin badge -->
                        <span class="inline-flex items-center px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-widest bg-orange-100 text-orange-700 rounded-md">
                            RBAC Active Session Guard
                        </span>

                        <!-- Welcome title -->
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                            Welcome Back, {{ Auth::user()->name }}! 👋
                        </h1>

                        <!-- Description -->
                        <p class="mt-3 text-slate-500 font-medium leading-relaxed">
                            Access control filters are fully operational.
                            Your centralized admin dashboard provides real-time security tracking
                            and product inventory manipulation tools.
                        </p>
                    </div>

                    <!-- Decorative gradient -->
                    <div class="absolute right-0 top-0 bottom-0 w-1/3 bg-gradient-to-l from-orange-500/5 to-transparent pointer-events-none hidden md:block"></div>
                </div>

                <!-- Admin dashboard cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <!-- ===== Product Catalog Card ===== -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between">

                        <!-- Card content -->
                        <div>

                            <!-- Icon -->
                            <div class="h-12 w-12 rounded-xl bg-orange-500/10 text-orange-600 flex items-center justify-center text-2xl mb-5 shadow-inner">
                                🛒
                            </div>

                            <!-- Title -->
                            <h3 class="text-lg font-bold text-slate-900">
                                Product Catalog
                            </h3>

                            <!-- Description -->
                            <p class="mt-2 text-sm text-slate-500 leading-relaxed font-medium">
                                Access catalog management tools and inventory systems.
                            </p>
                        </div>

                        <!-- Navigation button -->
                        <div class="mt-6">
                            <a href="{{ route('products.index') }}"
                                class="w-full inline-flex justify-center items-center px-4 py-3 text-sm font-bold rounded-xl text-white bg-orange-500 hover:bg-orange-600 shadow-md transition duration-200">

                                Manage Catalog &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- ===== User Profile Card ===== -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between">

                        <div>

                            <!-- Profile icon -->
                            <div class="h-12 w-12 rounded-xl bg-indigo-500/10 text-indigo-600 flex items-center justify-center text-2xl mb-5 shadow-inner">
                                👤
                            </div>

                            <!-- Card title -->
                            <h3 class="text-lg font-bold text-slate-900">
                                User Profile
                            </h3>

                            <!-- Card description -->
                            <p class="mt-2 text-sm text-slate-500 leading-relaxed font-medium">
                                Configure user credentials and secure account settings.
                            </p>
                        </div>

                        <!-- Profile button -->
                        <div class="mt-6">
                            <a href="{{ route('profile.edit') }}"
                                class="w-full inline-flex justify-center items-center px-4 py-3 text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-md transition duration-200">

                                Update Credentials &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- ===== Audit Logs Card ===== -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-rose-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between">

                        <div>

                            <!-- Security icon -->
                            <div class="h-12 w-12 rounded-xl bg-rose-500/10 text-rose-600 flex items-center justify-center text-2xl mb-5 shadow-inner">
                                🛡️
                            </div>

                            <!-- Security title -->
                            <h3 class="text-lg font-bold text-rose-600">
                                Audit Logs Centre
                            </h3>

                            <!-- Security description -->
                            <p class="mt-2 text-sm text-slate-500 leading-relaxed font-medium">
                                Monitor system logs, failed logins, and user activities.
                            </p>
                        </div>

                        <!-- Audit log button -->
                        <div class="mt-6">
                            <a href="{{ route('admin.audit-logs') }}"
                                class="w-full inline-flex justify-center items-center px-4 py-3 text-sm font-bold rounded-xl text-white bg-slate-950 hover:bg-slate-800 shadow-md transition duration-200">

                                Monitor Security Logs &rarr;
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        @else

            <!-- ================= NORMAL USER DASHBOARD ================= -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- User profile summary -->
                <div class="lg:col-span-1">

                    <!-- User information card -->
                    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">

                        <!-- User identity section -->
                        <div class="flex items-center space-x-3.5 mb-6">

                            <!-- Avatar initials -->
                            <div class="h-12 w-12 rounded-full bg-orange-500/10 text-orange-600 flex items-center justify-center text-sm font-extrabold shadow-inner">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>

                            <!-- User details -->
                            <div>
                                <h2 class="text-sm font-bold text-slate-900 leading-none">
                                    {{ Auth::user()->name }}
                                </h2>

                                <p class="text-[11px] text-slate-400 mt-1.5 font-medium">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>
                        </div>

                        <!-- Role information -->
                        <div class="space-y-3.5 pt-5 border-t border-slate-100">

                            <div class="flex justify-between items-center text-xs">

                                <span class="text-slate-400 font-medium">
                                    Account Access:
                                </span>

                                <!-- User role badge -->
                                <span class="px-2.5 py-0.5 rounded text-[9px] font-extrabold uppercase tracking-wide bg-emerald-50 text-emerald-700 border border-emerald-100">

                                    {{ Auth::user()->role }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main user actions -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Dashboard heading -->
                    <div>
                        <h1 class="text-xl font-bold text-slate-950">
                            Welcome to Your Dashboard
                        </h1>
                    </div>

                    <!-- Action buttons container -->
                    <div class="space-y-4">

                        <!-- Catalog action card -->
                        <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-3xl p-5 shadow-sm transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <!-- Catalog information -->
                            <div class="max-w-md">
                                <h3 class="text-sm font-bold text-slate-950">
                                    Digital Store Catalog
                                </h3>

                                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                                    Browse available products in the secure grocery catalog.
                                </p>
                            </div>

                            <!-- Open catalog button -->
                            <div>
                                <a href="{{ route('products.index') }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-3 text-xs font-bold text-white bg-orange-500 hover:bg-orange-600 rounded-2xl shadow-lg transition duration-150 uppercase tracking-wider">

                                    Open Catalog
                                </a>
                            </div>
                        </div>

                        <!-- Profile configuration card -->
                        <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-3xl p-5 shadow-sm transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <!-- Profile description -->
                            <div class="max-w-md">
                                <h3 class="text-sm font-bold text-slate-950">
                                    Account Configurations
                                </h3>

                                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                                    Update your personal information and password settings.
                                </p>
                            </div>

                            <!-- Edit profile button -->
                            <div>
                                <a href="{{ route('profile.edit') }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-3 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-2xl transition duration-150 uppercase tracking-wider">

                                    Edit Profile
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        @endif

    </main>

    <!-- ================= FOOTER SECTION ================= -->
    <footer class="bg-white border-t border-slate-100 py-6 mt-12">

        <!-- Footer content -->
        <div class="max-w-7xl mx-auto px-4 text-center text-[10px] text-slate-400 font-mono tracking-widest">

            <!-- Copyright -->
            MINIMART SECURE DIGITAL INTERFACE &copy; {{ date('Y') }}
        </div>
    </footer>

</body>
</html>