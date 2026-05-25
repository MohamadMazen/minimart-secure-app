<!-- 
|--------------------------------------------------------------------------
| Add Product Page - Minimart Admin Panel
|--------------------------------------------------------------------------
|
| This Blade view allows administrators to add new products into
| the Minimart inventory system.
|
| Features included:
| - Responsive admin interface using Tailwind CSS
| - Product information form
| - Secure image upload support
| - Validation error handling
| - Dynamic upload preview using JavaScript
| - CSRF protection for secure form submission
|
-->

<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Character Encoding -->
    <meta charset="UTF-8">

    <!-- Responsive Mobile Scaling -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Browser Page Title -->
    <title>Add Product - Minimart Admin</title>

    <!-- Tailwind CSS Framework -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font Import -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom Font Styling -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>

</head>

<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col antialiased">

    <!-- 
    |--------------------------------------------------------------------------
    | Premium Header Navigation Bar
    |--------------------------------------------------------------------------
    |
    | Sticky navigation bar with:
    | - Minimart branding
    | - Dashboard link
    | - Back to catalog action button
    |
    -->

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex justify-between h-16">

                <!-- Brand Logo Section -->
                <div class="flex items-center">

                    <!-- Dashboard Redirect Link -->
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">

                        <!-- Shopping Cart Logo -->
                        <div class="bg-orange-500 text-white p-2 rounded-xl shadow-md shadow-orange-500/20 group-hover:scale-105 transition duration-200">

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
                </div>

                <!-- Back Button Section -->
                <div class="flex items-center">

                    <!-- Redirect Back to Product Catalog -->
                    <a href="{{ route('products.index') }}"
                       class="text-xs font-bold text-slate-500 hover:text-slate-800 px-3.5 py-2 rounded-xl border border-slate-100 hover:bg-slate-50 transition duration-200">

                        &larr; Back to Catalog

                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 
    |--------------------------------------------------------------------------
    | Main Content Area
    |--------------------------------------------------------------------------
    |
    | Contains:
    | - Page header
    | - Validation error display
    | - Product creation form
    |
    -->

    <main class="flex-grow max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">

        <!-- Main Form Card -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-100/40 border border-slate-100 p-8 sm:p-10">

            <!-- Page Introduction -->
            <div class="mb-8">

                <!-- Page Title -->
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                    Add New Product
                </h1>

                <!-- Description -->
                <p class="text-sm text-slate-500 mt-1">
                    Fill in the form details below. Uploaded images are sanitized and randomized dynamically to prevent RCE payload execution.
                </p>

            </div>

            <!-- 
            |--------------------------------------------------------------------------
            | Validation Error Section
            |--------------------------------------------------------------------------
            |
            | Display validation errors returned by Laravel backend.
            |
            -->

            @if ($errors->any())

                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-xl mb-6">

                    <p class="text-xs font-bold text-rose-800 uppercase tracking-wider mb-2">
                        Input Failures Identified:
                    </p>

                    <!-- Error List -->
                    <ul class="list-disc pl-5 text-xs text-rose-700 space-y-1">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <!-- 
            |--------------------------------------------------------------------------
            | Product Submission Form
            |--------------------------------------------------------------------------
            |
            | POST form used to store product data into database.
            | enctype is required for image uploads.
            |
            -->

            <form action="{{ route('products.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">

                <!-- CSRF Protection -->
                @csrf

                <!-- Product Name Field -->
                <div>

                    <label for="name"
                           class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">

                        Product Name

                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           class="w-full rounded-xl border border-slate-200 text-sm p-3.5 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                           placeholder="e.g., Premium Basmati Rice"
                           required>

                </div>

                <!-- Product Description -->
                <div>

                    <label for="description"
                           class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">

                        Description

                    </label>

                    <textarea name="description"
                              id="description"
                              rows="3"
                              class="w-full rounded-xl border border-slate-200 text-sm p-3.5 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                              placeholder="Describe key highlights or retail details of this item..."
                              required>{{ old('description') }}</textarea>

                </div>

                <!-- Price and Stock Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    <!-- Product Price -->
                    <div>

                        <label for="price"
                               class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">

                            Selling Price (RM)

                        </label>

                        <input type="number"
                               step="0.01"
                               min="0.01"
                               name="price"
                               id="price"
                               value="{{ old('price') }}"
                               class="w-full rounded-xl border border-slate-200 text-sm p-3.5 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                               placeholder="0.00"
                               required>

                    </div>

                    <!-- Product Stock Quantity -->
                    <div>

                        <label for="stock"
                               class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">

                            Total Stock Quantity

                        </label>

                        <input type="number"
                               min="0"
                               name="stock"
                               id="stock"
                               value="{{ old('stock', 0) }}"
                               class="w-full rounded-xl border border-slate-200 text-sm p-3.5 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition"
                               required>

                    </div>
                </div>

                <!-- Product Image Upload -->
                <div>

                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">

                        Product Image (Max 2MB - JPEG/PNG)

                    </label>

                    <!-- Upload Drag Area -->
                    <div class="mt-1 flex justify-center px-6 pt-6 pb-7 border-2 border-slate-200 border-dashed rounded-2xl hover:border-orange-400 transition cursor-pointer relative"
                         id="drop-zone">

                        <div class="space-y-1 text-center">

                            <!-- Upload SVG Icon -->
                            <svg class="mx-auto h-12 w-12 text-slate-400"
                                 stroke="currentColor"
                                 fill="none"
                                 viewBox="0 0 48 48"
                                 aria-hidden="true">

                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                      stroke-width="2"
                                      stroke-linecap="round"
                                      stroke-linejoin="round" />

                            </svg>

                            <!-- File Input -->
                            <div class="flex text-sm text-slate-600 justify-center">

                                <label for="image"
                                       class="relative cursor-pointer rounded-md font-bold text-orange-500 hover:text-orange-600 focus-within:outline-none">

                                    <span>Upload a product photo</span>

                                    <input id="image"
                                           name="image"
                                           type="file"
                                           class="sr-only"
                                           accept="image/jpeg,image/png,image/jpg">

                                </label>
                            </div>

                            <!-- Upload Guidelines -->
                            <p class="text-xs text-slate-400 font-medium">
                                PNG, JPG, JPEG up to 2MB allowed
                            </p>

                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">

                    <button type="submit"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 px-4 rounded-xl font-bold uppercase tracking-widest text-xs shadow-lg shadow-orange-500/15 hover:shadow-orange-500/25 transition duration-200">

                        Save Product Record

                    </button>

                </div>
            </form>
        </div>
    </main>

    <!-- 
    |--------------------------------------------------------------------------
    | JavaScript Upload Preview Handler
    |--------------------------------------------------------------------------
    |
    | Dynamically updates upload area after user selects image file.
    |
    -->

    <script>

        // File input reference
        const fileInput = document.getElementById('image');

        // Drop zone container
        const dropZone = document.getElementById('drop-zone');

        // Listen for image file selection
        fileInput.addEventListener('change', (e) => {

            // Ensure file exists
            if (e.target.files.length > 0) {

                // Get uploaded file name
                const fileName = e.target.files[0].name;

                // Convert bytes to MB
                const fileSize = (e.target.files[0].size / 1024 / 1024).toFixed(2);

                // Replace upload area content dynamically
                dropZone.innerHTML = `
                    <div class="space-y-1 text-center py-4">
                        <span class="text-4xl">🖼️</span>
                        <p class="text-sm font-bold text-slate-800 mt-2">${fileName}</p>
                        <p class="text-xs text-slate-400 font-medium">Size: ${fileSize} MB</p>
                        <p class="text-xs text-emerald-500 font-bold uppercase tracking-wider mt-1">
                            ✓ File Prepared for Secure Upload
                        </p>
                    </div>
                `;
            }
        });

    </script>

</body>
</html>