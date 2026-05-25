<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Character encoding configuration -->
    <meta charset="UTF-8">

    <!-- Responsive viewport configuration -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Browser page title -->
    <title>Register - Minimart</title>

    <!-- Tailwind CSS CDN for responsive modern styling -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom global styles -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<!-- Main body section -->
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center p-4 antialiased">

    <!-- Registration Card Container -->
    <div class="max-w-md w-full bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/40 p-8 sm:p-10">
        
        <!-- Application Logo & Branding -->
        <div class="flex flex-col items-center justify-center mb-8">

            <!-- Shopping Cart Icon -->
            <div class="bg-orange-500 text-white p-3 rounded-2xl shadow-lg shadow-orange-500/25 mb-3">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">

                    <!-- SVG icon path -->
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"></path>
                </svg>
            </div>

            <!-- Application name -->
            <span class="text-2xl font-black tracking-tight text-slate-900">
                MINI<span class="text-orange-500">MART</span>
            </span>

            <!-- Subtitle -->
            <p class="text-xs text-slate-400 mt-1 uppercase tracking-wider font-semibold">
                Secure Registration System
            </p>
        </div>

        <!-- Validation Error Display -->
        @if ($errors->any())

            <!-- Error container -->
            <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-xl mb-6">

                <!-- Error heading -->
                <p class="text-xs font-bold text-rose-800 uppercase tracking-wider mb-2">
                    Registration Failed:
                </p>

                <!-- Loop through all validation errors -->
                <ul class="list-disc pl-5 text-xs text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Registration Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-5">

            <!-- CSRF Protection Token -->
            @csrf

            <!-- Full Name Input -->
            <div>

                <!-- Name label -->
                <label for="name" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Full Name
                </label>

                <!-- Name input field -->
                <input 
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    class="w-full rounded-xl border border-slate-200 text-sm p-3.5 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                    placeholder="John Doe"
                    required
                    autofocus
                    autocomplete="name"
                >
            </div>

            <!-- Email Address Input -->
            <div>

                <!-- Email label -->
                <label for="email" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Email Address
                </label>

                <!-- Email input field -->
                <input 
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    class="w-full rounded-xl border border-slate-200 text-sm p-3.5 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                    placeholder="john@example.com"
                    required
                    autocomplete="username"
                >
            </div>

            <!-- Password Input Section -->
            <div>

                <!-- Password label -->
                <label for="password" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Password
                </label>

                <!-- Password wrapper -->
                <div class="relative">

                    <!-- Password input -->
                    <input 
                        type="password"
                        name="password"
                        id="password"
                        class="w-full rounded-xl border border-slate-200 text-sm p-3.5 pr-11 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    >
                    
                    <!-- Password visibility toggle button -->
                    <button 
                        type="button"
                        onclick="toggleField('password', 'eye-show-1', 'eye-hide-1')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition"
                    >

                        <!-- Eye icon (show password) -->
                        <svg id="eye-show-1" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>

                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>

                        <!-- Eye slash icon (hide password) -->
                        <svg id="eye-hide-1" class="h-5 w-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Confirm Password Section -->
            <div>

                <!-- Confirm password label -->
                <label for="password_confirmation" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Confirm Password
                </label>

                <!-- Confirm password wrapper -->
                <div class="relative">

                    <!-- Confirm password input -->
                    <input 
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="w-full rounded-xl border border-slate-200 text-sm p-3.5 pr-11 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    >
                    
                    <!-- Toggle confirm password visibility -->
                    <button 
                        type="button"
                        onclick="toggleField('password_confirmation', 'eye-show-2', 'eye-hide-2')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition"
                    >

                        <!-- Eye show icon -->
                        <svg id="eye-show-2" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>

                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>

                        <!-- Eye hide icon -->
                        <svg id="eye-hide-2" class="h-5 w-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Submit Registration Button -->
            <div class="pt-2">

                <button 
                    type="submit"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 px-4 rounded-xl font-bold uppercase tracking-widest text-xs shadow-lg shadow-orange-500/10 hover:shadow-orange-500/25 transition duration-200"
                >
                    Register Account
                </button>
            </div>
        </form>

        <!-- Redirect to Login Page -->
        <div class="mt-8 pt-6 border-t border-slate-100 text-center">

            <p class="text-xs text-slate-400 font-medium">
                Already registered?

                <!-- Login page link -->
                <a href="{{ route('login') }}" class="text-orange-500 font-bold hover:underline ml-1">
                    Log in here
                </a>
            </p>
        </div>
    </div>

    <!-- JavaScript Section -->
    <script>

        /**
         * Toggle password visibility for input fields.
         *
         * @param inputId - Password field ID
         * @param showId - Eye show icon ID
         * @param hideId - Eye hide icon ID
         */
        function toggleField(inputId, showId, hideId) {

            // Get DOM elements
            const inputField = document.getElementById(inputId);
            const showSvg = document.getElementById(showId);
            const hideSvg = document.getElementById(hideId);

            // Check if field is hidden
            if (inputField.type === 'password') {

                // Show password text
                inputField.type = 'text';

                // Swap visibility icons
                showSvg.classList.add('hidden');
                hideSvg.classList.remove('hidden');

            } else {

                // Hide password text
                inputField.type = 'password';

                // Restore original icons
                showSvg.classList.remove('hidden');
                hideSvg.classList.add('hidden');
            }
        }
    </script>

</body>
</html>