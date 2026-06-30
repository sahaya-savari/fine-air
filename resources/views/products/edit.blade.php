@php
use Illuminate\Support\Facades\Storage;
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('products.update', $product) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Product Name *</label>
                            <input type="text" name="name" id="name"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                value="{{ old('name', $product->name) }}" required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price fields with INR label -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="mb-4">
                                <label for="price" class="block text-sm font-medium text-gray-700">Price (₹) *</label>
                                <input type="number" name="price" id="price" step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('price', $product->price) }}" required>
                                @error('price')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            </div>

                            <div class="mb-4">
                                <label for="sale_price" class="block text-sm font-medium text-gray-700">Sale Price
                                    (₹)</label>
                                <input type="number" name="sale_price" id="sale_price" step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('sale_price', $product->sale_price) }}">
                                @error('sale_price')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            </div>

                            <div class="mb-4">
                                <label for="stock" class="block text-sm font-medium text-gray-700">Stock *</label>
                                <input type="number" name="stock" id="stock"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('stock', $product->stock) }}" required>
                                @error('stock')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            </div>
                        </div>

                        <!-- Fan Specifications -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label for="fan_type" class="block text-sm font-medium text-gray-700">Fan Type *</label>
                                <select name="fan_type" id="fan_type"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    required>
                                    <option value="">Select Fan Type</option>
                                    @foreach($fanTypes as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ old('fan_type', $product->fan_type) == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('fan_type')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="brand" class="block text-sm font-medium text-gray-700">Brand</label>
                                <input type="text" name="brand" id="brand"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('brand', $product->brand) }}">
                                @error('brand')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="model_number" class="block text-sm font-medium text-gray-700">Model Number</label>
                                <input type="text" name="model_number" id="model_number"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('model_number', $product->model_number) }}">
                                @error('model_number')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="color" class="block text-sm font-medium text-gray-700">Color</label>
                                <input type="text" name="color" id="color"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('color', $product->color) }}">
                                @error('color')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="material" class="block text-sm font-medium text-gray-700">Material</label>
                                <input type="text" name="material" id="material"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('material', $product->material) }}">
                                @error('material')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="number_of_blades" class="block text-sm font-medium text-gray-700">Number of Blades</label>
                                <select name="number_of_blades" id="number_of_blades"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                                    <option value="">Select</option>
                                    @for($i = 2; $i <= 6; $i++)
                                        <option value="{{ $i }}"
                                            {{ old('number_of_blades', $product->number_of_blades) == $i ? 'selected' : '' }}>
                                            {{ $i }} Blades
                                        </option>
                                    @endfor
                                </select>
                                @error('number_of_blades')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="mb-4">
                                <label for="blade_size" class="block text-sm font-medium text-gray-700">Blade Size (inches)</label>
                                <input type="number" name="blade_size" id="blade_size"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('blade_size', $product->blade_size) }}">
                                @error('blade_size')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="rpm" class="block text-sm font-medium text-gray-700">RPM</label>
                                <input type="number" name="rpm" id="rpm"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('rpm', $product->rpm) }}">
                                @error('rpm')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="wattage" class="block text-sm font-medium text-gray-700">Wattage (Watts)</label>
                                <input type="number" name="wattage" id="wattage"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('wattage', $product->wattage) }}">
                                @error('wattage')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="voltage" class="block text-sm font-medium text-gray-700">Voltage</label>
                                <input type="number" name="voltage" id="voltage"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('voltage', $product->voltage) }}">
                                @error('voltage')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="warranty_years" class="block text-sm font-medium text-gray-700">Warranty (Years)</label>
                                <input type="number" name="warranty_years" id="warranty_years"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    value="{{ old('warranty_years', $product->warranty_years) }}" min="0" max="10">
                                @error('warranty_years')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Feature checkboxes -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="mb-4 flex items-center">
                                <input type="checkbox" name="has_remote" value="1"
                                    {{ old('has_remote', $product->has_remote) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                                <label class="ml-2 text-sm text-gray-700">Has Remote Control</label>
                            </div>

                            <div class="mb-4 flex items-center">
                                <input type="checkbox" name="has_light" value="1"
                                    {{ old('has_light', $product->has_light) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                                <label class="ml-2 text-sm text-gray-700">Has Light</label>
                            </div>

                            <div class="mb-4 flex items-center">
                                <input type="checkbox" name="is_energy_star" value="1"
                                    {{ old('is_energy_star', $product->is_energy_star) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                                <label class="ml-2 text-sm text-gray-700">Energy Star Certified</label>
                            </div>
                        </div>

                        @if($product->image)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Current Image</label>
                                <img src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded mt-1">
                            </div>
                        @endif

                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700">Update Image
                                (optional)</label>
                            <input type="file" name="image" id="image" class="mt-1 block w-full" accept="image/*">
                            @error('image')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="gallery_images" class="block text-sm font-medium text-gray-700">Add Gallery Images</label>
                            <input type="file" name="gallery_images[]" id="gallery_images" class="mt-1 block w-full"
                                accept="image/*" multiple>
                            <p class="text-xs text-gray-500 mt-1">New images are added to the existing gallery.</p>
                            @error('gallery_images')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="border-t pt-4 mb-4">
                            <h3 class="text-lg font-semibold mb-4">Status</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="mb-4 flex items-center">
                                    <input type="checkbox" name="is_featured" value="1"
                                        {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                                    <label class="ml-2 text-sm text-gray-700">Featured Product</label>
                                </div>

                                <div class="mb-4 flex items-center">
                                    <input type="checkbox" name="is_active" value="1"
                                        {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                                    <label class="ml-2 text-sm text-gray-700">Active (visible on the site)</label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('products.index') }}"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
