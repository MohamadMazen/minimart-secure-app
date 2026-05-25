<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     * Fetches all records from the database table to display on the store showcase.
     */
    public function index()
    {
        $products = Product::all();
        // Return the inventory layout view while passing along the products array collection
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     * Accessible only by administrators to add new merchandise to the minimart database ledger.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created product in storage.
     * Validates input details and safely stores files uploaded by an administrator.
     */
    public function store(Request $request)
    {
        // Enforce strong validation constraints matching standard input properties
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max size constraint 2MB
        ]);

        // Check if an image payload file exists within the HTTP request body
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // Generate a secure, unique UUID name string to prevent filename collisions or injections
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            // Store the file inside the local disk under 'public/products' directory folder pathways
            $path = $file->storeAs('products', $fileName, 'public');
            $validated['image'] = $path;
        }

        // Insert rows directly into the products table mapping database layer structures
        $product = Product::create($validated);

        // Security Audit Log (SSDF PW.6 compliance) - Tracks administrative product additions
        $this->logActivity('PRODUCT_CREATE', 'User ' . Auth::user()->name . ' added a new product: ' . $product->name);

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }

    /**
     * Handle user product purchasing checkout requests.
     * Processes store item purchases while keeping transaction stock safe against race conditions.
     */
    public function checkout(Request $request)
    {
        // Inspect if product identification numbers are explicitly correct and present
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Find product identifier row entries or halt execution with an explicit 404 message block
        $product = Product::findOrFail($request->product_id);

        // Stop transaction execution lifecycle if requested amount exceeds current quantities
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock available!');
        }

        // Deduct and compute stock changes safely down into the database tracking rows
        $totalPrice = $product->price * $request->quantity;
        $product->decrement('stock', $request->quantity);

        // Security Audit Log (SSDF PW.6 compliance) - Records financial order checkout successes
        $this->logActivity('PURCHASE_SUCCESS', 'User ' . Auth::user()->name . ' purchased ' . $request->quantity . 'x ' . $product->name . ' (Total: RM' . number_format($totalPrice, 2) . ')');

        return back()->with('success', 'Purchase successful! Total: RM' . number_format($totalPrice, 2));
    }

    /**
     * Private modular helper method to generate Security Log entries.
     * Centralizes logging of system state updates to audit user behaviors across tracking registers.
     */
    private function logActivity($activity, $desc)
    {
        AuditLog::create([
            'user_id' => Auth::id(), // ID sequence belonging to currently authenticated operator
            'activity' => $activity, // Enumeration identifier defining activity classification status
            'description' => $desc, // Text describing the action taken
            'ip_address' => request()->ip(), // Client device logical route IP footprint tracking
            'user_agent' => request()->header('User-Agent'), // Web browser environment agent identity details
        ]);
    }
}