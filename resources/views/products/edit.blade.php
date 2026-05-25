<!-- Tailwind CSS CDN for styling and responsive layout -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Main page body with light gray background and padding -->
<body class="bg-gray-100 p-10">

    <!-- Main container card for edit product form -->
    <div class="max-w-lg mx-auto bg-white p-8 rounded shadow">

        <!-- Page heading -->
        <h2 class="text-2xl font-bold mb-5">Edit Produk</h2>

        <!-- Product update form -->
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">

            <!-- CSRF token for Laravel form security -->
            @csrf

            <!-- Specify PUT request method for updating data -->
            @method('PUT')

            <!-- Product Name Input Field -->
            <input 
                type="text" 
                name="name" 
                value="{{ $product->name }}" 
                class="w-full border p-2 mb-4" 
                required
            >

            <!-- Product Description Textarea -->
            <textarea 
                name="description" 
                class="w-full border p-2 mb-4" 
                required
            >{{ $product->description }}</textarea>

            <!-- Product Price Input -->
            <input 
                type="number" 
                step="0.01" 
                name="price" 
                value="{{ $product->price }}" 
                class="w-full border p-2 mb-4" 
                required
            >

            <!-- Product Stock Quantity Input -->
            <input 
                type="number" 
                name="stock" 
                value="{{ $product->stock }}" 
                class="w-full border p-2 mb-4" 
                required
            >

            <!-- Submit button to update product -->
            <button class="w-full bg-blue-600 text-white py-2 rounded">
                Kemas Kini
            </button>

        </form>
    </div>

</body>