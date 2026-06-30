<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Product Details</h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-md overflow-hidden">
                <div class="flex flex-col lg:flex-row">

                    {{-- LEFT: Image Panel --}}
                    <div class="lg:w-2/5 bg-gradient-to-br from-slate-50 to-blue-50 flex flex-col items-center justify-center p-10 min-h-[420px]">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="max-h-80 max-w-full object-contain drop-shadow-md"
                                 onerror="this.replaceWith(document.getElementById('no-img').content.cloneNode(true))">
                            <template id="no-img">
                                <div class="flex flex-col items-center text-slate-300">
                                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="mt-3 text-sm">No image available</p>
                                </div>
                            </template>
                        @else
                            <div class="flex flex-col items-center text-slate-300">
                                <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="mt-3 text-sm">No image available</p>
                            </div>
                        @endif

                        {{-- Badges --}}
                        @php
                            $badges = [];
                            if($product->is_featured)    $badges[] = ['label'=>'Featured',    'bg'=>'bg-amber-100',   'text'=>'text-amber-700'];
                            if($product->is_on_sale)     $badges[] = ['label'=>'On Sale',     'bg'=>'bg-red-100',     'text'=>'text-red-700'];
                            if($product->has_remote)     $badges[] = ['label'=>'Remote',      'bg'=>'bg-blue-100',    'text'=>'text-blue-700'];
                            if($product->has_light)      $badges[] = ['label'=>'With Light',  'bg'=>'bg-purple-100',  'text'=>'text-purple-700'];
                            if($product->is_energy_star) $badges[] = ['label'=>'Energy Star', 'bg'=>'bg-green-100',   'text'=>'text-green-700'];
                        @endphp
                        @if(count($badges))
                            <div class="mt-8 flex flex-wrap justify-center gap-2">
                                @foreach($badges as $badge)
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge['bg'] }} {{ $badge['text'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- RIGHT: Info Panel --}}
                    <div class="flex-1 p-8 lg:p-10 flex flex-col justify-between">
                        <div>
                            {{-- Title + Type --}}
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-500 mb-1">{{ $product->fan_type_label }}</p>
                                    <h1 class="text-3xl font-bold text-slate-900">{{ $product->name }}</h1>
                                    @if($product->brand)
                                        <p class="mt-1 text-sm text-slate-400">by {{ $product->brand }}</p>
                                    @endif
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $product->status == 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                    {{ $product->status == 0 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            @if($product->description)
                                <p class="mt-4 text-sm text-slate-500 leading-relaxed">{{ $product->description }}</p>
                            @endif

                            {{-- Price Block --}}
                            <div class="mt-6 flex items-baseline gap-3">
                                @if($product->is_on_sale)
                                    <span class="text-lg text-slate-400 line-through">{{ $product->formatted_price }}</span>
                                    <span class="text-4xl font-extrabold text-red-600">{{ $product->formatted_sale_price }}</span>
                                    <span class="text-sm text-slate-400">/unit</span>
                                    <span class="ml-1 px-2 py-0.5 bg-red-100 text-red-600 text-xs font-bold rounded-full">
                                        {{ round((1 - $product->sale_price / $product->price) * 100) }}% OFF
                                    </span>
                                @else
                                    <span class="text-4xl font-extrabold text-blue-600">{{ $product->formatted_price }}</span>
                                    <span class="text-sm text-slate-400">/unit</span>
                                @endif
                            </div>

                            {{-- Specs Grid --}}
                            <div class="mt-8 grid grid-cols-2 gap-4">
                                @php
                                    $specs = [
                                        ['label' => 'Stock',        'value' => $product->stock . ' units',          'show' => $product->stock !== null],
                                        ['label' => 'Blade Size',   'value' => $product->blade_size . '"',          'show' => $product->blade_size],
                                        ['label' => 'RPM',          'value' => $product->rpm,                       'show' => $product->rpm],
                                        ['label' => 'Wattage',      'value' => $product->wattage . 'W',             'show' => $product->wattage],
                                        ['label' => 'Voltage',      'value' => $product->voltage . 'V',             'show' => $product->voltage],
                                        ['label' => 'Blades',       'value' => $product->number_of_blades,          'show' => $product->number_of_blades],
                                        ['label' => 'Color',        'value' => $product->color,                     'show' => $product->color],
                                        ['label' => 'Material',     'value' => $product->material,                  'show' => $product->material],
                                        ['label' => 'Warranty',     'value' => $product->warranty_years . ' yr(s)', 'show' => $product->warranty_years],
                                        ['label' => 'Model',        'value' => $product->model_number,              'show' => $product->model_number],
                                    ];
                                @endphp
                                @foreach($specs as $spec)
                                    @if($spec['show'])
                                        <div class="bg-slate-50 rounded-xl px-4 py-3">
                                            <p class="text-xs text-slate-400 font-medium uppercase tracking-wide">{{ $spec['label'] }}</p>
                                            <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $spec['value'] }}</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        {{-- Footer: date + actions --}}
                        <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                            <p class="text-xs text-slate-400">Added {{ $product->created_at->format('d M Y') }}</p>
                            <div class="flex gap-3">
                                <a href="{{ route('products.index') }}"
                                   class="px-5 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                                    ← Back
                                </a>
                                @auth
                                <a href="{{ route('products.edit', $product) }}"
                                   class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-sm">
                                    Edit Product
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>