@php use Illuminate\Support\Facades\Storage; @endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <svg class=\"w-16 h-16 mx-auto text-emerald-400 mb-4\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"1.5\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"></path>
                            </svg>
            </h2>
            <a href="{{ route('products.index') }}"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                ← Back to Products
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            {{-- Info banner --}}
            <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 px-4 py-3 rounded mb-6">
                <strong>These products have status = 1.</strong>
                They are hidden from customers but still exist in the database.
                You can <strong>Restore</strong> (sets status back to 0, visible again) or
                <strong>Permanently Delete</strong> (removes row from database forever).
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($products->isEmpty())
                    <div class="text-center py-12">
                        vg class=\"w-16 h-16 mx-auto text-emerald-400 mb-4\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <svg class=\"w-16 h-16 mx-auto text-emerald-400 mb-4\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"1.5\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"></path>
                        </svg>
                        <p class="text-gray-500 text-lg">Trash is empty. No soft-deleted products.</p>
                    </div>
                    @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($products as $product)
                        <div class="border border-dashed border-red-300 rounded-lg p-4 bg-red-50 opacity-80">

                            @if($product->image && Storage::disk('public')->exists($product->image))
                            <img src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-48 object-cover rounded mb-4 grayscale">
                            @else
                            <div class="w-full h-48 flex items-center justify-center rounded mb-4 bg-gray-100 text-gray-400 text-sm">
                                No image
                            </div>
                            @endif

                            <h3 class="text-lg font-semibold truncate text-gray-700">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $product->fan_type_label }}</p>

                            <div class="mt-2">
                                <span class="text-xl font-bold text-gray-500">{{ $product->formatted_price }}</span>
                            </div>

                            {{-- Status badge --}}
                            <div class="mt-2">
                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">
                                    Deleted (status: {{ $product->status }})
                                </span>
                            </div>

                            {{-- Restore & Permanent Delete --}}
                            <div class="mt-4 flex flex-col gap-2">
                                {{-- RESTORE: status → 0, visible on frontend again --}}
                                <form action="{{ route('products.restore', $product) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="w-full bg-green-500 hover:bg-green-700 text-white px-3 py-2 rounded text-sm">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Restore (set status = 0)
                                    </button>
                                </form>

                                {{-- PERMANENT DELETE: removes row from database completely --}}
                                <form action="{{ route('products.forceDelete', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full bg-gray-800 hover:bg-black text-white px-3 py-2 rounded text-sm"
                                        onclick="return confirm('PERMANENTLY delete this product? This CANNOT be undone. The row will be removed from the database forever.')">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Permanent Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-6">{{ $products->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>