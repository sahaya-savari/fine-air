<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    protected $fanTypes;

    public function __construct()
    {
        $this->fanTypes = [
            'ceiling'  => 'Ceiling Fan',
            'table'    => 'Table Fan',
            'wall'     => 'Wall Fan',
            'pedestal' => 'Pedestal Fan',
            'exhaust'  => 'Exhaust Fan',
            'tower'    => 'Tower Fan',
        ];
    }

    public function index()
    {
        // Authenticated users see ALL products (active + inactive) for management
        // Guests only see active products
        if (auth()->check()) {
            $products = Products::latest()->get();
        } else {
            $products = Products::where('status', 0)->latest()->get();
        }
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create', ['fanTypes' => $this->fanTypes]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'sale_price'       => 'nullable|numeric|min:0|lt:price',
            'stock'            => 'required|integer|min:0',
            'fan_type'         => 'required|in:ceiling,table,wall,pedestal,exhaust,tower',
            'brand'            => 'nullable|string|max:100',
            'model_number'     => 'nullable|string|max:100',
            'blade_size'       => 'nullable|integer|min:0',
            'rpm'              => 'nullable|integer|min:0',
            'wattage'          => 'nullable|integer|min:0',
            'voltage'          => 'nullable|integer|min:0',
            'number_of_blades' => 'nullable|integer|min:2|max:6',
            'color'            => 'nullable|string|max:50',
            'material'         => 'nullable|string|max:100',
            'warranty_years'   => 'nullable|integer|min:0|max:10',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('products/gallery', 'public');
            }
            $validated['gallery_images'] = $galleryPaths;
        }

        $validated['has_remote']     = $request->boolean('has_remote');
        $validated['has_light']      = $request->boolean('has_light');
        $validated['is_energy_star'] = $request->boolean('is_energy_star');
        $validated['is_featured']    = $request->boolean('is_featured');
        $validated['slug']           = Str::slug($request->name);
        $validated['status']         = 0; // Active by default

        Products::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Fan product created successfully!');
    }

    public function show(Products $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Products $product)
    {
        return view('products.edit', ['fanTypes' => $this->fanTypes, 'product' => $product]);
    }

    public function update(Request $request, Products $product)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'sale_price'       => 'nullable|numeric|min:0|lt:price',
            'stock'            => 'required|integer|min:0',
            'fan_type'         => 'required|in:ceiling,table,wall,pedestal,exhaust,tower',
            'brand'            => 'nullable|string|max:100',
            'model_number'     => 'nullable|string|max:100',
            'blade_size'       => 'nullable|integer|min:0',
            'rpm'              => 'nullable|integer|min:0',
            'wattage'          => 'nullable|integer|min:0',
            'voltage'          => 'nullable|integer|min:0',
            'number_of_blades' => 'nullable|integer|min:2|max:6',
            'color'            => 'nullable|string|max:50',
            'material'         => 'nullable|string|max:100',
            'warranty_years'   => 'nullable|integer|min:0|max:10',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('products/gallery', 'public');
            }
            $existingGallery = $product->gallery_images ?? [];
            $validated['gallery_images'] = array_merge($existingGallery, $galleryPaths);
        }

        $validated['has_remote']     = $request->boolean('has_remote');
        $validated['has_light']      = $request->boolean('has_light');
        $validated['is_energy_star'] = $request->boolean('is_energy_star');
        $validated['is_featured']    = $request->boolean('is_featured');

        if ($request->name !== $product->name) {
            $validated['slug'] = Str::slug($request->name);
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Fan product updated successfully!');
    }

    /**
     * SOFT DELETE — sets status = 1.
     */
    public function destroy(Products $product)
    {
        $product->update(['status' => 1]);

        return redirect()->route('products.index')
            ->with('success', 'Product deleted. It is hidden from customers but kept in the database.');
    }

    /**
     * ADMIN TRASH — shows all soft-deleted products (status = 1).
     */
    public function trash()
    {
        $products = Products::where('status', 1)->latest()->paginate(12);
        return view('products.trash', compact('products'));
    }

    /**
     * RESTORE — sets status = 0, making the product visible again.
     */
    public function restore(Products $product)
    {
        $product->update(['status' => 0]);

        return redirect()->route('products.trash')
            ->with('success', 'Product restored and is now visible on the frontend.');
    }

    /**
     * PERMANENT DELETE — removes the row from the database forever.
     */
    public function forceDelete(Products $product)
    {
        $product->delete();

        return redirect()->route('products.trash')
            ->with('success', 'Product permanently deleted from database.');
    }
}