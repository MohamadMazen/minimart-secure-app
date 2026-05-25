<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Defines character encoding -->
    <meta charset="UTF-8">

    <!-- Makes the page responsive on mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page title shown in browser tab -->
    <title>Manage Profile - Minimart</title>

    <!-- Tailwind CSS CDN for responsive styling -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts import -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom font styling -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<!-- Main body container -->
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col antialiased">

    <!-- Navigation bar section -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">

                <!-- Website logo and branding -->
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">

                        <!-- Logo icon -->
                        <div class="bg-orange-500 text-white p-2 rounded-xl shadow-md shadow-orange-500/20 group-hover:scale-105 transition duration-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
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

                <!-- Navigation action buttons -->
                <div class="flex items-center space-x-2">

                    <!-- Dashboard button -->
                    <a href="{{ route('dashboard') }}"
                        class="text-xs font-bold text-slate-500 hover:text-slate-800 px-3.5 py-2 rounded-xl border border-slate-100 hover:bg-slate-50 transition duration-200">
                        &larr; Back to Dashboard
                    </a>

                    <!-- Catalog button -->
                    <a href="{{ route('products.index') }}"
                        class="text-xs font-bold text-white bg-orange-500 hover:bg-orange-600 px-3.5 py-2 rounded-xl shadow-md shadow-orange-500/10 transition duration-200">
                        Back to Catalog
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main content wrapper -->
    <main class="flex-grow max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">

        <!-- Page heading section -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                Account Security & Profile
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Keep your profile details up to date and verify your secure cryptographic parameters.
            </p>
        </div>

        <!-- Success message notification -->
        @if (session('status') === 'profile-updated' || session('status') === 'password-updated')
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl flex items-center space-x-3 shadow-sm mb-8">

                <!-- Success icon -->
                <span class="text-emerald-500 text-lg">✓</span>

                <!-- Success text -->
                <span class="text-sm font-semibold">
                    Your changes have been saved successfully!
                </span>
            </div>
        @endif

        <!-- Validation error section -->
        @if ($errors->any())
            <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-xl mb-8">

                <!-- Error title -->
                <p class="text-xs font-bold text-rose-800 uppercase tracking-wider mb-2">
                    Errors identified:
                </p>

                <!-- Error list -->
                <ul class="list-disc pl-5 text-xs text-rose-700 space-y-1">

                    <!-- Loop through all validation errors -->
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>
            </div>
        @endif

        <!-- Profile cards container -->
        <div class="space-y-8 pb-16">

            <!-- ================= PROFILE INFORMATION CARD ================= -->
            <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">

                <!-- Card header -->
                <div class="border-b border-slate-100 pb-5 mb-6">
                    <h3 class="text-lg font-bold text-slate-900">Profile Information</h3>

                    <p class="text-xs text-slate-400 mt-1 font-medium">
                        Update your account's profile information and primary email address.
                    </p>
                </div>

                <!-- Profile update form -->
                <form method="post" action="{{ route('profile.update') }}" class="space-y-6">

                    <!-- Laravel CSRF token -->
                    @csrf

                    <!-- HTTP PATCH method -->
                    @method('patch')

                    <!-- Name input -->
                    <div>
                        <label for="name"
                            class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            Full Name
                        </label>

                        <input type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $user->name) }}"
                            class="w-full rounded-xl border border-slate-200 text-sm p-3.5 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                            required
                            autocomplete="name">
                    </div>

                    <!-- Email input -->
                    <div>
                        <label for="email"
                            class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            Email Address
                        </label>

                        <input type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $user->email) }}"
                            class="w-full rounded-xl border border-slate-200 text-sm p-3.5 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                            required
                            autocomplete="username">
                    </div>

                    <!-- Submit button -->
                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider transition duration-200">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- ================= PASSWORD UPDATE CARD ================= -->
            <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">

                <!-- Password section heading -->
                <div class="border-b border-slate-100 pb-5 mb-6">
                    <h3 class="text-lg font-bold text-slate-900">Update Password</h3>

                    <p class="text-xs text-slate-400 mt-1 font-medium">
                        Ensure your account is using a long, random password to stay secure.
                    </p>
                </div>

                <!-- Password update form -->
                <form method="post" action="{{ route('password.update') }}" class="space-y-6">

                    @csrf
                    @method('put')

                    <!-- Current password field -->
                    <div>
                        <label for="current_password"
                            class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            Current Password
                        </label>

                        <input type="password"
                            name="current_password"
                            id="current_password"
                            class="w-full rounded-xl border border-slate-200 text-sm p-3.5">
                    </div>

                    <!-- New password field -->
                    <div>
                        <label for="password"
                            class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            New Password
                        </label>

                        <input type="password"
                            name="password"
                            id="password"
                            class="w-full rounded-xl border border-slate-200 text-sm p-3.5">
                    </div>

                    <!-- Password confirmation -->
                    <div>
                        <label for="password_confirmation"
                            class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            Confirm Password
                        </label>

                        <input type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="w-full rounded-xl border border-slate-200 text-sm p-3.5">
                    </div>

                    <!-- Submit password button -->
                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider transition duration-200">
                            Save Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- ================= DELETE ACCOUNT CARD ================= -->
            <div class="bg-rose-50/50 border border-rose-100 rounded-3xl p-8 shadow-sm">

                <!-- Danger section heading -->
                <div class="border-b border-rose-100 pb-5 mb-6">
                    <h3 class="text-lg font-bold text-rose-800">Delete Account</h3>

                    <p class="text-xs text-rose-600 mt-1 font-medium">
                        This action is permanent and cannot be undone.
                    </p>
                </div>

                <!-- Delete account form -->
                <form method="post"
                    action="{{ route('profile.destroy') }}"
                    class="space-y-6"
                    onsubmit="return confirm('WARNING: Are you sure you want to permanently delete your account?');">

                    @csrf
                    @method('delete')

                    <!-- Password confirmation input -->
                    <div>
                        <label for="delete_password"
                            class="block text-xs font-extrabold text-rose-800 uppercase tracking-wider mb-2">
                            Confirm with your Password
                        </label>

                        <input type="password"
                            name="password"
                            id="delete_password"
                            class="w-full rounded-xl border border-rose-200 text-sm p-3.5"
                            required>
                    </div>

                    <!-- Delete button -->
                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider">
                            Delete Account Permanently
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>

</body>
</html>