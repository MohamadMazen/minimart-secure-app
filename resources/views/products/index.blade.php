<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Character encoding configuration -->
    <meta charset="UTF-8">

    <!-- Responsive viewport configuration for mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Browser tab title -->
    <title>Minimart - Secure Digital Catalog</title>

    <!-- Tailwind CSS CDN for premium layouts and responsive design -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom global font styling -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<!-- Main page body -->
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col antialiased">

    <!-- Premium Glassmorphism Navigation Bar -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">

        <!-- Navigation container -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Navigation content wrapper -->
            <div class="flex justify-between h-16">

                <!-- Brand Logo Section -->
                <div class="flex items-center">

                    <!-- Dashboard redirect logo -->
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">

                        <!-- Shopping cart logo icon -->
                        <div class="bg-orange-500 text-white p-2 rounded-xl shadow-md shadow-orange-500/20 group-hover:scale-105 transition duration-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"></path>
                            </svg>
                        </div>

                        <!-- Brand title -->
                        <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                            MINI<span class="text-orange-500">MART</span>
                        </span>
                    </a>
                </div>
                
                <!-- Role-Based Navigation Actions -->
                <div class="flex items-center space-x-3">

                    <!-- Check if user is authenticated -->
                    @auth

                        <!-- Active user session display -->
                        <div class="hidden lg:flex items-center space-x-2 mr-2">

                            <!-- Session label -->
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Active Session:
                            </span>

                            <!-- Logged in username -->
                            <span class="text-sm font-bold text-slate-800">
                                {{ Auth::user()->name }}
                            </span>

                            <!-- User role badge -->
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-orange-100 text-orange-700">
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                        
                        <!-- Back to Dashboard Button -->
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition duration-200 shadow-sm border border-slate-200/50">
                            &larr; Back to Dashboard
                        </a>

                        <!-- Admin-only controls -->
                        @if(Auth::user()->role === 'admin')

                            <!-- Add product button -->
                            <a href="{{ route('products.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-lg shadow-orange-500/10 transition duration-200">
                                Add Product
                            </a>

                            <!-- Audit logs access -->
                            <a href="{{ route('admin.audit-logs') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-bold transition duration-200">
                                View Audit Logs
                            </a>

                        @endif

                        <!-- Logout form -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">

                            <!-- CSRF protection token -->
                            @csrf

                            <!-- Logout submit button -->
                            <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-700 px-3 py-2 rounded-xl border border-red-100 hover:bg-red-50/50 transition duration-200">
                                Logout
                            </button>
                        </form>

                    <!-- Guest user navigation -->
                    @else

                        <!-- Login link -->
                        <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 px-4 py-2 transition duration-200">
                            Log In
                        </a>

                        <!-- Registration link -->
                        <a href="{{ route('register') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-lg shadow-orange-500/15 transition duration-200">
                            Get Started
                        </a>

                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Wrapper -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 w-full flex-grow">

        <!-- Success message alert -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl flex items-center space-x-3 shadow-sm mb-6" role="alert">
                <span class="text-emerald-500 text-lg">✓</span>
                <span class="text-sm font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Error message alert -->
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-xl flex items-center space-x-3 shadow-sm mb-6" role="alert">
                <span class="text-rose-500 text-lg">⚠️</span>
                <span class="text-sm font-semibold">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Welcome Section -->
        <div class="text-center my-12">

            <!-- Platform label -->
            <span class="px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest bg-orange-100 text-orange-700 rounded-full">
                eCommerce Platform
            </span>

            <!-- Main heading -->
            <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mt-4">
                Welcome to Minimart
            </h1>

            <!-- Subtitle -->
            <p class="mt-4 max-w-xl mx-auto text-base sm:text-lg text-slate-500 font-medium">
                Shop your favorite groceries online with us
            </p>
        </div>

        <!-- Product Catalog Grid Layout -->
        <div class="grid grid-cols-1 gap-y-8 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 pb-20">

            <!-- Loop through all products -->
            @forelse($products as $product)

                <!-- Product Card -->
                <div class="group bg-white border border-slate-100 rounded-2xl flex flex-col overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

                    <!-- Product image section -->
                    <div class="aspect-w-3 aspect-h-4 bg-slate-50 group-hover:opacity-95 relative h-56 overflow-hidden">

                        <!-- Check if product image exists -->
                        @if($product->image)

                            <!-- Product image display -->
                            <img 
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-center object-cover transition duration-500 group-hover:scale-105"
                            >

                        @else

                            <!-- Placeholder if no image available -->
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 py-12">
                                <span class="text-3xl">📦</span>
                                <span class="text-xs font-bold uppercase tracking-wider mt-2">
                                    No Image Preview
                                </span>
                            </div>

                        @endif
                    </div>

                    <!-- Product information section -->
                    <div class="flex-1 p-5 flex flex-col justify-between">

                        <!-- Product details -->
                        <div>

                            <!-- Product name -->
                            <h3 class="text-base font-bold text-slate-900 truncate">
                                {{ $product->name }}
                            </h3>

                            <!-- Product description -->
                            <p class="mt-2 text-xs text-slate-500 line-clamp-2 font-medium">
                                {{ $product->description }}
                            </p>
                        </div>

                        <!-- Product pricing and actions -->
                        <div class="mt-5">

                            <!-- Price and stock display -->
                            <div class="flex justify-between items-baseline mb-3">

                                <!-- Product price -->
                                <p class="text-xl font-black text-orange-500">
                                    RM{{ number_format($product->price, 2) }}
                                </p>

                                <!-- Product stock -->
                                <p class="text-xs text-slate-500 font-medium">
                                    Stock:
                                    <span class="text-slate-900 font-bold">
                                        {{ $product->stock }}
                                    </span>
                                </p>
                            </div>

                            <!-- Authenticated user actions -->
                            @auth

                                <!-- Checkout form -->
                                <form action="{{ route('products.checkout') }}" method="POST" class="mt-4">

                                    <!-- CSRF security token -->
                                    @csrf

                                    <!-- Hidden product ID -->
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <!-- Quantity input and checkout button -->
                                    <div class="flex items-center space-x-2">

                                        <!-- Quantity selector -->
                                        <input 
                                            type="number"
                                            name="quantity"
                                            value="1"
                                            min="1"
                                            max="{{ $product->stock }}"
                                            class="w-16 rounded-xl border border-slate-200 text-sm font-bold text-center py-2 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                                            required
                                        >

                                        <!-- Checkout button -->
                                        <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2.5 px-3 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md shadow-orange-500/10 transition duration-200">
                                            Checkout
                                        </button>
                                    </div>
                                </form>

                                <!-- Admin controls -->
                                @if(Auth::user()->role === 'admin')

                                    <!-- Admin management section -->
                                    <div class="mt-4 pt-4 border-t border-slate-100 flex justify-between space-x-2">

                                        <!-- Edit product button -->
                                        <a href="{{ route('products.edit', $product->id) }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-bold transition">
                                            Edit Details
                                        </a>
                                        
                                        <!-- Delete product form -->
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Do you want to permanently delete this product?');">

                                            <!-- CSRF token -->
                                            @csrf

                                            <!-- DELETE request method -->
                                            @method('DELETE')

                                            <!-- Delete button -->
                                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-bold transition">
                                                Remove Item
                                            </button>
                                        </form>
                                    </div>

                                @endif

                            <!-- Guest message -->
                            @else

                                <!-- Login reminder -->
                                <p class="mt-4 text-xs text-center text-slate-400 font-medium italic">
                                    Please 
                                    <a href="{{ route('login') }}" class="text-orange-500 font-bold hover:underline">
                                        Log In
                                    </a> 
                                    to purchase.
                                </p>

                            @endauth
                        </div>
                    </div>
                </div>

            <!-- Empty catalog fallback -->
            @empty

                <!-- Empty state display -->
                <div class="col-span-full text-center py-16 bg-white rounded-3xl border border-dashed border-slate-200 max-w-md mx-auto w-full px-6 shadow-sm">

                    <!-- Empty icon -->
                    <div class="text-5xl mb-4">🛒</div>

                    <!-- Empty state title -->
                    <p class="text-slate-800 text-lg font-bold">
                        Catalog is Empty
                    </p>
                </div>

            @endforelse
        </div>
    </div>
</body>
</html>