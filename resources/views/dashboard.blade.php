<x-app-layout>
    {{-- Hide default nav header for dashboard --}}
    @push('styles')
    <style>
        /* Hide default navigation and header on dashboard */
        .dashboard-layout nav.bg-white.border-b,
        .dashboard-layout header.bg-white.shadow { display: none; }
        .dashboard-layout .min-h-screen.bg-gray-100 { background: #f1f5f9; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 40;
            transition: transform 0.3s cubic-bezier(.4,0,.2,1), width 0.3s cubic-bezier(.4,0,.2,1);
            display: flex;
            flex-direction: column;
        }
        .sidebar.collapsed { width: 72px; }
        .sidebar.collapsed .sidebar-label,
        .sidebar.collapsed .sidebar-logo-text,
        .sidebar.collapsed .sidebar-section-title { display: none; }
        .sidebar.collapsed .sidebar-nav-item { justify-content: center; padding-left: 0; padding-right: 0; }
        .sidebar.collapsed .sidebar-icon { margin-right: 0; }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            padding: 10px 16px;
            margin: 2px 10px;
            border-radius: 10px;
            color: #94a3b8;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            text-decoration: none;
        }
        .sidebar-nav-item:hover { background: rgba(255,255,255,0.08); color: #e2e8f0; }
        .sidebar-nav-item.active { background: rgba(59,130,246,0.15); color: #60a5fa; }
        .sidebar-icon { width: 20px; height: 20px; margin-right: 12px; flex-shrink: 0; }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(.4,0,.2,1);
        }
        .main-content.expanded { margin-left: 72px; }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
            border: 1px solid #e2e8f0;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 12px 40px rgba(0,0,0,0.08); }
        .stat-card .stat-accent {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .quick-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .quick-card:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,0,0,0.06); border-color: #93c5fd; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); }
            .main-content, .main-content.expanded { margin-left: 0; }
        }
    </style>
    @endpush

    <div class="dashboard-layout" x-data="{ sidebarCollapsed: false, mobileOpen: false }">

        <!-- Mobile Overlay -->
        <div x-show="mobileOpen" @click="mobileOpen = false"
             class="fixed inset-0 bg-black/50 z-30 md:hidden" x-transition.opacity></div>

        <!-- SIDEBAR -->
        <aside class="sidebar"
               :class="{ 'collapsed': sidebarCollapsed, 'mobile-open': mobileOpen }">

            <!-- Logo -->
            <div class="flex items-center px-5 py-5 border-b border-white/10">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-600 text-white font-bold text-sm flex-shrink-0">
                    FA
                </div>
                <span class="sidebar-logo-text ml-3 text-white font-bold text-lg tracking-tight">Fine <span class="text-blue-400">Air</span></span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 py-4 overflow-y-auto">
                <p class="sidebar-section-title px-5 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Main</p>

                <a href="{{ route('dashboard') }}" class="sidebar-nav-item active">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zm-10 9a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2zm10-2a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1h-4a1 1 0 01-1-1v-5z"/></svg>
                    <span class="sidebar-label">Dashboard</span>
                </a>

                <a href="{{ route('products.index') }}" class="sidebar-nav-item">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span class="sidebar-label">Products</span>
                </a>

                <a href="{{ route('blog.index') }}" class="sidebar-nav-item">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span class="sidebar-label">Blog</span>
                </a>

                <p class="sidebar-section-title px-5 mt-5 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Admin</p>

                <a href="{{ route('admin.blogs.index') }}" class="sidebar-nav-item">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span class="sidebar-label">Manage Blogs</span>
                </a>

                <a href="{{ route('admin.blogs.create') }}" class="sidebar-nav-item">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span class="sidebar-label">New Blog Post</span>
                </a>

                <a href="{{ route('products.create') }}" class="sidebar-nav-item">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="sidebar-label">New Product</span>
                </a>

                <p class="sidebar-section-title px-5 mt-5 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Account</p>

                <a href="{{ route('profile.edit') }}" class="sidebar-nav-item">
                    <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span class="sidebar-label">Profile</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="sidebar-nav-item w-full text-left">
                        <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span class="sidebar-label">Log Out</span>
                    </button>
                </form>
            </nav>

            <!-- Collapse Toggle -->
            <div class="border-t border-white/10 p-3 hidden md:block">
                <button @click="sidebarCollapsed = !sidebarCollapsed"
                        class="sidebar-nav-item w-full justify-center">
                    <svg class="w-5 h-5 transition-transform" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                    <span class="sidebar-label">Collapse</span>
                </button>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="main-content" :class="{ 'expanded': sidebarCollapsed }">

            <!-- Top bar -->
            <div class="sticky top-0 z-20 bg-white/80 backdrop-blur-xl border-b border-slate-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <button @click="mobileOpen = !mobileOpen" class="md:hidden text-slate-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div>
                            <h1 class="text-xl font-bold text-slate-800">Dashboard</h1>
                            <p class="text-sm text-slate-500">Welcome back, {{ Auth::user()->name }}!</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('products.create') }}"
                           class="hidden sm:inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl shadow-lg shadow-blue-600/20 hover:shadow-xl transition duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Add Product
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-6 lg:p-8">

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                    <div class="stat-card">
                        <div class="stat-accent bg-gradient-to-r from-blue-500 to-blue-600"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-500 font-medium">Total Products</p>
                                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $stats['total_products'] ?? 0 }}</p>
                                <p class="text-xs text-emerald-600 mt-2 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                    {{ $stats['new_products'] ?? 0 }} this month
                                </p>
                            </div>
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-blue-50 text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-accent bg-gradient-to-r from-purple-500 to-purple-600"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-500 font-medium">Blog Posts</p>
                                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $stats['total_blogs'] ?? 0 }}</p>
                                <p class="text-xs text-emerald-600 mt-2 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                    {{ $stats['published_blogs'] ?? 0 }} published
                                </p>
                            </div>
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-purple-50 text-purple-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-accent bg-gradient-to-r from-emerald-500 to-emerald-600"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-500 font-medium">Total Users</p>
                                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $stats['total_users'] ?? 0 }}</p>
                                <p class="text-xs text-emerald-600 mt-2 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                    {{ $stats['new_users'] ?? 0 }} new this month
                                </p>
                            </div>
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-accent bg-gradient-to-r from-rose-500 to-rose-600"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-500 font-medium">Low Stock Alert</p>
                                <p class="text-3xl font-bold text-rose-600 mt-1">{{ $stats['low_stock'] ?? 0 }}</p>
                                <p class="text-xs text-rose-500 mt-2 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    {{ $stats['out_of_stock'] ?? 0 }} out of stock
                                </p>
                            </div>
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-rose-50 text-rose-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <a href="{{ route('products.create') }}" class="quick-card">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">Add New Fan</p>
                            <p class="text-xs text-slate-500">Create product</p>
                        </div>
                    </a>
                    <a href="{{ route('products.index') }}" class="quick-card">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">Manage Products</p>
                            <p class="text-xs text-slate-500">View all products</p>
                        </div>
                    </a>
                    <a href="{{ route('blog.index') }}" class="quick-card">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100 text-purple-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">View Blog</p>
                            <p class="text-xs text-slate-500">Read posts</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.blogs.create') }}" class="quick-card">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">Write Blog</p>
                            <p class="text-xs text-slate-500">New blog post</p>
                        </div>
                    </a>
                </div>

                <!-- Low Stock + Welcome -->
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

                    <!-- Low Stock Items (3 cols) -->
                    @if(isset($lowStockItems) && $lowStockItems->count() > 0)
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                Low Stock Items
                            </h3>
                            <a href="{{ route('products.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">View All</a>
                        </div>
                        <div class="space-y-3">
                            @foreach($lowStockItems as $item)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition">
                                <div>
                                    <p class="font-medium text-sm text-slate-800">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->fan_type_label ?? 'Fan' }}</p>
                                </div>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-lg {{ $item->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                    Stock: {{ $item->stock }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Welcome Banner -->
                    <div class="{{ isset($lowStockItems) && $lowStockItems->count() > 0 ? 'lg:col-span-3' : 'lg:col-span-5' }} relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 via-slate-900 to-slate-800 p-8 text-white">
                        <!-- Glass circles -->
                        <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-blue-500/10 blur-2xl"></div>
                        <div class="absolute -bottom-10 -left-10 w-32 h-32 rounded-full bg-purple-500/10 blur-2xl"></div>

                        <div class="relative z-10">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="p-2 rounded-xl bg-white/10 backdrop-blur-sm">
                                    <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <h3 class="text-2xl font-bold tracking-tight">Welcome to Fine Air!</h3>
                            </div>
                            <p class="text-blue-100/80 max-w-lg">
                                Manage your fan products, blog posts, and grow your business with ease. Everything you need is right here in your dashboard.
                            </p>
                            <div class="flex flex-wrap gap-4 mt-5">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                    <span class="text-xs text-blue-100/70">All systems operational</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-blue-300/70" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                                    <span class="text-xs text-blue-100/70">Last updated: Today</span>
                                </div>
                            </div>
                            <div class="flex gap-3 mt-6">
                                <a href="{{ route('products.create') }}"
                                   class="inline-flex items-center gap-2 bg-white text-slate-800 px-5 py-2.5 rounded-xl font-semibold text-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    Add New Fan
                                </a>
                                <a href="{{ route('admin.blogs.create') }}"
                                   class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-white hover:text-slate-800 transition-all duration-300 hover:-translate-y-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Write Blog
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>