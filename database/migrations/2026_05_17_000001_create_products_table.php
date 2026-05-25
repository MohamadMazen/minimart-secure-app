<?php

// Import Laravel migration class
use Illuminate\Database\Migrations\Migration;

// Import Blueprint class for table structure definition
use Illuminate\Database\Schema\Blueprint;

// Import Schema facade for database schema operations
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Products Table Migration
|--------------------------------------------------------------------------
|
| This migration creates the "products" table.
|
| The table stores product information such as:
| - Product name
| - Description
| - Price
| - Stock quantity
| - Product image
|
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the products table.
     *
     * @return void
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create Products Table
        |--------------------------------------------------------------------------
        |
        | Defines the structure of the products table.
        |
        */

        Schema::create('products', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Primary Key
            |--------------------------------------------------------------------------
            |
            | Auto-incrementing product ID.
            |
            */

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Product Name
            |--------------------------------------------------------------------------
            |
            | Stores the name of the product.
            |
            */

            $table->string('name');

            /*
            |--------------------------------------------------------------------------
            | Product Description
            |--------------------------------------------------------------------------
            |
            | Stores detailed information about the product.
            |
            */

            $table->text('description');

            /*
            |--------------------------------------------------------------------------
            | Product Price
            |--------------------------------------------------------------------------
            |
            | Stores the product price.
            |
            | Format:
            | decimal(8,2)
            |
            | Example:
            | 999999.99 maximum value
            |
            */

            $table->decimal('price', 8, 2);

            /*
            |--------------------------------------------------------------------------
            | Product Stock Quantity
            |--------------------------------------------------------------------------
            |
            | Stores the available quantity of the product.
            |
            */

            $table->integer('stock');

            /*
            |--------------------------------------------------------------------------
            | Product Image
            |--------------------------------------------------------------------------
            |
            | Stores the product image filename or path.
            |
            | nullable() allows products without images.
            |
            */

            $table->string('image')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Created & Updated Timestamps
            |--------------------------------------------------------------------------
            |
            | Automatically adds:
            | - created_at
            | - updated_at
            |
            */

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes the products table.
     *
     * @return void
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Drop Products Table
        |--------------------------------------------------------------------------
        |
        | Deletes the products table if it exists.
        |
        */

        Schema::dropIfExists('products');
    }
};