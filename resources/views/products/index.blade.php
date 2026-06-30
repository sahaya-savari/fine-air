@php use Illuminate\Support\Facades\Storage; @endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Fan Products</h2>
            <div class="flex space-x-2">
                @auth
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl shadow-lg shadow-blue-600/20 hover:shadow-xl transition duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Add New Fan
                    </a>
                @endauth
            </div>
        </div>
    </x-slot>

    @push('styles')
    <style>
        .dt-container {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        .dt-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
        }
        .dt-search {
            flex: 1;
            min-width: 200px;
            position: relative;
        }
        .dt-search input {
            width: 100%;
            padding: 10px 12px 10px 40px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.2s;
            background: #f8fafc;
        }
        .dt-search input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); background: white; }
        .dt-search svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .dt-filter select {
            padding: 10px 32px 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13px;
            background: #f8fafc;
            cursor: pointer;
            appearance: auto;
        }
        .dt-filter select:focus { outline: none; border-color: #3b82f6; }
        .dt-table { width: 100%; border-collapse: collapse; }
        .dt-table thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }
        .dt-table thead th:hover { color: #1e293b; background: #f1f5f9; }
        .dt-table thead th .sort-icon { display: inline-block; margin-left: 4px; opacity: 0.3; }
        .dt-table thead th.sorted-asc .sort-icon,
        .dt-table thead th.sorted-desc .sort-icon { opacity: 1; color: #3b82f6; }
        .dt-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }
        .dt-table tbody tr:hover { background: #f8fafc; }
        .dt-table tbody td { padding: 14px 16px; font-size: 14px; color: #334155; vertical-align: middle; }
        .dt-table tbody tr.inactive-row { opacity: 0.6; }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-active { background: #dcfce7; color: #166534; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        .status-dot { width: 6px; height: 6px; border-radius: 50%; }
        .dt-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
            font-size: 13px;
            color: #64748b;
        }
        .dt-pagination button {
            padding: 6px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s;
            background: white;
        }
        .dt-pagination button:hover:not(:disabled) { border-color: #3b82f6; color: #3b82f6; }
        .dt-pagination button:disabled { opacity: 0.4; cursor: not-allowed; }
        .dt-pagination .page-btn.active { background: #3b82f6; color: white; border-color: #3b82f6; }
        .product-thumb {
            width: 44px; height: 44px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }
        .product-thumb-placeholder {
            width: 44px; height: 44px;
            border-radius: 10px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
        }
        @media (max-width: 768px) {
            .dt-table-wrap { overflow-x: auto; }
            .dt-toolbar { flex-direction: column; }
        }
    </style>
    @endpush

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($products->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 text-center py-16 px-6">
                    <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                    <p class="text-slate-500 text-lg">No fan products found.</p>
                    @auth
                    <a href="{{ route('products.create') }}" class="mt-4 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Add your first product
                    </a>
                    @endauth
                </div>
            @else
                <div class="dt-container" id="productsTable">
                    <!-- Toolbar -->
                    <div class="dt-toolbar">
                        <div class="dt-search">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            <input type="text" id="dtSearch" placeholder="Search products..." autocomplete="off">
                        </div>
                        <div class="dt-filter">
                            <select id="dtTypeFilter">
                                <option value="">All Types</option>
                                <option value="ceiling">Ceiling Fan</option>
                                <option value="table">Table Fan</option>
                                <option value="wall">Wall Fan</option>
                                <option value="pedestal">Pedestal Fan</option>
                                <option value="exhaust">Exhaust Fan</option>
                                <option value="tower">Tower Fan</option>
                            </select>
                        </div>
                        @auth
                        <div class="dt-filter">
                            <select id="dtStatusFilter">
                                <option value="">All Status</option>
                                <option value="0">Active</option>
                                <option value="1">Inactive</option>
                            </select>
                        </div>
                        @endauth
                        <div class="dt-filter">
                            <select id="dtPerPage">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                            </select>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="dt-table-wrap">
                        <table class="dt-table">
                            <thead>
                                <tr>
                                    <th data-sort="image" style="cursor:default">Image</th>
                                    <th data-sort="name">Name <span class="sort-icon">↕</span></th>
                                    <th data-sort="fan_type">Type <span class="sort-icon">↕</span></th>
                                    <th data-sort="price">Price <span class="sort-icon">↕</span></th>
                                    <th data-sort="stock">Stock <span class="sort-icon">↕</span></th>
                                    @auth<th data-sort="status">Status <span class="sort-icon">↕</span></th>@endauth
                                    <th data-sort="created_at">Date <span class="sort-icon">↕</span></th>
                                    <th style="cursor:default">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="dtBody">
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="dt-pagination">
                        <span id="dtInfo"></span>
                        <div class="flex items-center gap-1" id="dtPages"></div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
    (function() {
        const isAuth = {{ auth()->check() ? 'true' : 'false' }};
        const products = @json($products->map(function($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'fan_type' => $p->fan_type,
                'fan_type_label' => $p->fan_type_label,
                'price' => (float) $p->price,
                'sale_price' => $p->sale_price ? (float) $p->sale_price : null,
                'formatted_price' => $p->formatted_price,
                'formatted_sale_price' => $p->formatted_sale_price,
                'is_on_sale' => $p->is_on_sale,
                'stock' => (int) $p->stock,
                'status' => (int) $p->status,
                'image' => $p->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($p->image) ? asset('storage/' . $p->image) : null,
                'is_featured' => $p->is_featured,
                'has_remote' => $p->has_remote,
                'blade_size' => $p->blade_size,
                'wattage' => $p->wattage,
                'brand' => $p->brand,
                'created_at' => $p->created_at ? $p->created_at->toISOString() : '',
                'show_url' => route('products.show', $p),
                'edit_url' => route('products.edit', $p),
                'destroy_url' => route('products.destroy', $p),
            ];
        }));

        if (!products.length) return;

        let currentPage = 1;
        let perPage = 10;
        let sortCol = 'created_at';
        let sortDir = 'desc';

        const searchInput = document.getElementById('dtSearch');
        const typeFilter = document.getElementById('dtTypeFilter');
        const statusFilter = document.getElementById('dtStatusFilter');
        const perPageSelect = document.getElementById('dtPerPage');
        const tbody = document.getElementById('dtBody');
        const info = document.getElementById('dtInfo');
        const pagesContainer = document.getElementById('dtPages');

        function getFiltered() {
            let data = [...products];
            const q = (searchInput?.value || '').toLowerCase().trim();
            if (q) {
                data = data.filter(p =>
                    p.name.toLowerCase().includes(q) ||
                    (p.fan_type_label || '').toLowerCase().includes(q) ||
                    (p.brand || '').toLowerCase().includes(q)
                );
            }
            const typeVal = typeFilter?.value;
            if (typeVal) data = data.filter(p => p.fan_type === typeVal);
            const statusVal = statusFilter?.value;
            if (statusVal !== '' && statusVal !== undefined && statusVal !== null) {
                data = data.filter(p => p.status === parseInt(statusVal));
            }
            // Sort
            data.sort((a, b) => {
                let va = a[sortCol], vb = b[sortCol];
                if (sortCol === 'price') { va = parseFloat(va) || 0; vb = parseFloat(vb) || 0; }
                else if (sortCol === 'stock' || sortCol === 'status') { va = parseInt(va) || 0; vb = parseInt(vb) || 0; }
                else if (sortCol === 'created_at') { va = va || ''; vb = vb || ''; }
                else { va = (va || '').toString().toLowerCase(); vb = (vb || '').toString().toLowerCase(); }
                if (va < vb) return sortDir === 'asc' ? -1 : 1;
                if (va > vb) return sortDir === 'asc' ? 1 : -1;
                return 0;
            });
            return data;
        }

        function render() {
            const filtered = getFiltered();
            const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * perPage;
            const pageData = filtered.slice(start, start + perPage);

            // Build rows
            let html = '';
            if (!pageData.length) {
                const cols = isAuth ? 8 : 7;
                html = `<tr><td colspan="${cols}" class="text-center py-8 text-slate-400">No products match your filters.</td></tr>`;
            } else {
                pageData.forEach(p => {
                    const statusClass = p.status === 1 ? 'inactive-row' : '';
                    const imgHtml = p.image
                        ? `<img src="${p.image}" alt="${p.name}" class="product-thumb">`
                        : `<div class="product-thumb-placeholder"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5a1.5 1.5 0 001.5-1.5V5.25a1.5 1.5 0 00-1.5-1.5H3.75a1.5 1.5 0 00-1.5 1.5v14.25a1.5 1.5 0 001.5 1.5z"/></svg></div>`;

                    const priceHtml = p.is_on_sale
                        ? `<span class="text-slate-400 line-through text-xs">${p.formatted_price}</span> <span class="text-red-600 font-bold">${p.formatted_sale_price}</span>`
                        : `<span class="font-semibold text-slate-800">${p.formatted_price}</span>`;

                    const stockBadge = p.stock === 0
                        ? `<span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-lg">Out of stock</span>`
                        : p.stock <= 5
                            ? `<span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">${p.stock} left</span>`
                            : `<span class="text-sm text-slate-700">${p.stock}</span>`;

                    const statusHtml = isAuth
                        ? `<td><span class="status-badge ${p.status === 0 ? 'status-active' : 'status-inactive'}"><span class="status-dot" style="background:${p.status === 0 ? '#22c55e' : '#ef4444'}"></span>${p.status === 0 ? 'Active' : 'Inactive'}</span></td>`
                        : '';

                    const dateStr = p.created_at ? new Date(p.created_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';

                    let actionsHtml = `<a href="${p.show_url}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-600 hover:text-blue-600 bg-slate-100 hover:bg-blue-50 px-3 py-1.5 rounded-lg transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>View</a>`;
                    if (isAuth) {
                        actionsHtml += ` <a href="${p.edit_url}" class="inline-flex items-center gap-1 text-xs font-medium text-amber-600 hover:text-amber-700 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</a>`;
                        actionsHtml += ` <form action="${p.destroy_url}" method="POST" class="inline" onsubmit="return confirm('Delete this product? It will be hidden from customers.')"><input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}"><input type="hidden" name="_method" value="DELETE"><button type="submit" class="inline-flex items-center gap-1 text-xs font-medium text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</button></form>`;
                    }

                    html += `<tr class="${statusClass}">
                        <td>${imgHtml}</td>
                        <td><div class="font-semibold text-slate-800">${p.name}</div>${p.brand ? `<div class="text-xs text-slate-500">${p.brand}</div>` : ''}</td>
                        <td><span class="text-xs bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg font-medium">${p.fan_type_label}</span></td>
                        <td>${priceHtml}</td>
                        <td>${stockBadge}</td>
                        ${statusHtml}
                        <td class="text-sm text-slate-500">${dateStr}</td>
                        <td><div class="flex items-center gap-1.5 flex-wrap">${actionsHtml}</div></td>
                    </tr>`;
                });
            }
            tbody.innerHTML = html;

            // Info
            const from = filtered.length ? start + 1 : 0;
            const to = Math.min(start + perPage, filtered.length);
            info.textContent = `Showing ${from}–${to} of ${filtered.length} products`;

            // Pages
            let pHtml = `<button class="page-btn" ${currentPage <= 1 ? 'disabled' : ''} onclick="window.__dtGoPage(${currentPage - 1})">Prev</button>`;
            for (let i = 1; i <= totalPages; i++) {
                if (totalPages <= 7 || i <= 2 || i >= totalPages - 1 || Math.abs(i - currentPage) <= 1) {
                    pHtml += `<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="window.__dtGoPage(${i})">${i}</button>`;
                } else if (i === 3 && currentPage > 4) {
                    pHtml += `<span class="px-2">…</span>`;
                } else if (i === totalPages - 2 && currentPage < totalPages - 3) {
                    pHtml += `<span class="px-2">…</span>`;
                }
            }
            pHtml += `<button class="page-btn" ${currentPage >= totalPages ? 'disabled' : ''} onclick="window.__dtGoPage(${currentPage + 1})">Next</button>`;
            pagesContainer.innerHTML = pHtml;
        }

        window.__dtGoPage = function(p) { currentPage = p; render(); };

        // Event listeners
        searchInput?.addEventListener('input', () => { currentPage = 1; render(); });
        typeFilter?.addEventListener('change', () => { currentPage = 1; render(); });
        statusFilter?.addEventListener('change', () => { currentPage = 1; render(); });
        perPageSelect?.addEventListener('change', () => { perPage = parseInt(perPageSelect.value); currentPage = 1; render(); });

        // Sort headers
        document.querySelectorAll('.dt-table thead th[data-sort]').forEach(th => {
            if (th.dataset.sort === 'image') return;
            th.addEventListener('click', () => {
                const col = th.dataset.sort;
                if (sortCol === col) { sortDir = sortDir === 'asc' ? 'desc' : 'asc'; }
                else { sortCol = col; sortDir = 'asc'; }
                document.querySelectorAll('.dt-table thead th').forEach(h => h.classList.remove('sorted-asc', 'sorted-desc'));
                th.classList.add(sortDir === 'asc' ? 'sorted-asc' : 'sorted-desc');
                render();
            });
        });

        render();
    })();
    </script>
    @endpush
</x-app-layout>
