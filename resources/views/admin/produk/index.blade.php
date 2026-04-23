<!DOCTYPE html>
<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "outline": "#849495",
                    "secondary": "#d7ffc5",
                    "on-primary-fixed-variant": "#004f54",
                    "on-surface": "#e1e2eb",
                    "on-primary-fixed": "#002022",
                    "on-secondary-fixed": "#022100",
                    "inverse-on-surface": "#2e3037",
                    "surface-container": "#1d2026",
                    "background": "#10131a",
                    "surface-container-low": "#191c22",
                    "outline-variant": "#3b494b",
                    "tertiary": "#faf3ff",
                    "tertiary-container": "#e1d2ff",
                    "inverse-surface": "#e1e2eb",
                    "surface-container-lowest": "#0b0e14",
                    "on-secondary": "#053900",
                    "on-tertiary-fixed": "#23005b",
                    "on-background": "#e1e2eb",
                    "on-primary": "#00363a",
                    "primary-fixed": "#7df4ff",
                    "on-error-container": "#ffdad6",
                    "surface-container-high": "#272a31",
                    "surface-container-highest": "#32353c",
                    "secondary-container": "#2ff801",
                    "error": "#ffb4ab",
                    "surface-tint": "#00dbe9",
                    "on-surface-variant": "#b9cacb",
                    "on-secondary-fixed-variant": "#095300",
                    "on-tertiary": "#3c0090",
                    "primary": "#dbfcff",
                    "surface-dim": "#10131a",
                    "secondary-fixed": "#79ff5b",
                    "on-secondary-container": "#0f6d00",
                    "primary-container": "#00f0ff",
                    "inverse-primary": "#006970",
                    "surface": "#10131a",
                    "on-error": "#690005",
                    "surface-variant": "#32353c",
                    "surface-bright": "#363940",
                    "on-tertiary-container": "#7213ff",
                    "secondary-fixed-dim": "#2ae500",
                    "on-primary-container": "#006970",
                    "primary-fixed-dim": "#00dbe9",
                    "on-tertiary-fixed-variant": "#5700c9",
                    "error-container": "#93000a",
                    "tertiary-fixed-dim": "#d1bcff",
                    "tertiary-fixed": "#e9ddff"
            },
            "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
            },
            "spacing": {
                    "gutter": "24px",
                    "margin": "40px",
                    "stack-lg": "32px",
                    "container-max": "1440px",
                    "stack-sm": "8px",
                    "unit": "4px",
                    "stack-md": "16px"
            },
            "fontFamily": {
                    "headline-lg": ["Space Grotesk"],
                    "label-caps": ["Space Grotesk"],
                    "body-md": ["Inter"],
                    "body-lg": ["Inter"],
                    "headline-md": ["Space Grotesk"],
                    "price-display": ["Space Grotesk"],
                    "headline-xl": ["Space Grotesk"]
            },
            "fontSize": {
                    "headline-lg": ["32px", {"lineHeight": "1.2", "letterSpacing": "0.02em", "fontWeight": "600"}],
                    "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "price-display": ["28px", {"lineHeight": "1", "fontWeight": "700"}],
                    "headline-xl": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}]
            }
          },
        },
      }
    </script>
<style>
        .glass-panel {
            background: rgba(29, 32, 38, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .bloom-glow:hover {
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.3);
        }
        .status-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0B0E14;
        }
        ::-webkit-scrollbar-thumb {
            background: #32353c;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #00f0ff;
        }
    </style>
</head>
<body class="bg-surface-container-lowest text-on-surface font-body-md min-h-screen">
<!-- SideNavBar Shell -->
<aside class="flex flex-col h-screen fixed left-0 top-0 bg-[#0B0E14] border-r border-white/10 w-64 z-40">
<div class="p-6 border-b border-white/10">
<h1 class="text-lg font-bold text-white font-headline-md tracking-tighter">ADMIN PORTAL</h1>
<p class="text-xs text-on-surface-variant uppercase tracking-widest font-label-caps">Reliant Systems</p>
</div>
<nav class="flex-1 py-6 space-y-1">
<a class="flex items-center text-zinc-500 hover:text-zinc-200 py-3 px-6 hover:bg-white/5 transition-all font-headline-md text-sm" href="#">
<span class="material-symbols-outlined mr-3">dashboard</span>
                Dashboard
            </a>
<a class="flex items-center bg-cyan-500/10 text-[#00F0FF] border-l-4 border-[#00F0FF] py-3 px-6 transition-all font-headline-md text-sm" href="#">
<span class="material-symbols-outlined mr-3">inventory_2</span>
                Inventory
            </a>
<a class="flex items-center text-zinc-500 hover:text-zinc-200 py-3 px-6 hover:bg-white/5 transition-all font-headline-md text-sm" href="#">
<span class="material-symbols-outlined mr-3">shopping_bag</span>
                Orders
            </a>
<a class="flex items-center text-zinc-500 hover:text-zinc-200 py-3 px-6 hover:bg-white/5 transition-all font-headline-md text-sm" href="#">
<span class="material-symbols-outlined mr-3">group</span>
                Customers
            </a>
<a class="flex items-center text-zinc-500 hover:text-zinc-200 py-3 px-6 hover:bg-white/5 transition-all font-headline-md text-sm" href="#">
<span class="material-symbols-outlined mr-3">analytics</span>
                Analytics
            </a>
</nav>
<div class="p-6 border-t border-white/10 bg-surface-container-low">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded bg-primary-container/20 flex items-center justify-center text-primary-container font-bold border border-primary-container/30">
                    AU
                </div>
<div>
<p class="text-sm font-bold text-white">Admin User</p>
<p class="text-[10px] text-on-surface-variant uppercase font-label-caps">System Admin</p>
</div>
</div>
</div>
</aside>
<!-- Main Content Canvas -->
<main class="ml-64 p-margin">
<!-- Top Utility Header -->
<div class="flex justify-between items-center mb-stack-lg">
<div class="flex items-center gap-3">
<h2 class="font-headline-md text-white">Product Inventory</h2>
<span class="bg-primary/10 text-primary-container text-[10px] font-label-caps px-2 py-0.5 border border-primary-container/20 rounded">INDUSTRIAL GRADE</span>
</div>
<div class="flex gap-4 items-center">
<div class="relative w-64">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm">search</span>
<input class="w-full bg-surface-container border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-1 focus:ring-primary-container focus:border-primary-container transition-all text-white placeholder-on-surface-variant/50" placeholder="Search inventory..." type="text"/>
</div>
<a href="{{ route('admin.produk.create') }}" class="bg-primary-container text-on-primary-container px-6 py-2.5 rounded-lg font-label-caps uppercase flex items-center gap-2 bloom-glow transition-all text-xs font-bold">
<span class="material-symbols-outlined text-sm">add</span>
                    Add Product
                </a>
</div>
</div>

@if(session('success'))
    <div class="bg-green-500/20 text-green-300 p-4 rounded mb-4 border-l-4 border-green-500">
        {{ session('success') }}
    </div>
@endif

<!-- Summary Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-stack-lg">
<div class="glass-panel p-6 rounded-xl relative overflow-hidden">
<div class="flex justify-between items-start">
<div>
<p class="text-on-surface-variant font-label-caps text-xs uppercase tracking-wider">Total SKUs</p>
<h3 class="font-headline-lg text-headline-lg text-white mt-2">{{ number_format($produks->total()) }}</h3>
<div class="flex items-center gap-1 mt-1 text-secondary-fixed text-xs font-medium">
<span class="material-symbols-outlined text-xs">trending_up</span>
                            +12% from last month
                        </div>
</div>
<span class="material-symbols-outlined text-primary-container/40">inventory</span>
</div>
</div>
<div class="glass-panel p-6 rounded-xl relative overflow-hidden border-l-4 border-error">
<div class="flex justify-between items-start">
<div>
<p class="text-on-surface-variant font-label-caps text-xs uppercase tracking-wider">Items Requiring Action</p>
<h3 class="font-headline-lg text-headline-lg text-white mt-2">{{ $produks->where('stok', '<', 5)->count() }}</h3>
<p class="text-error text-xs font-medium mt-1">Requires immediate action</p>
</div>
<span class="material-symbols-outlined text-error/40">warning</span>
</div>
</div>
<div class="glass-panel p-6 rounded-xl relative overflow-hidden">
<div class="flex justify-between items-start">
<div>
<p class="text-on-surface-variant font-label-caps text-xs uppercase tracking-wider">Out of Stock</p>
<h3 class="font-headline-lg text-headline-lg text-white mt-2">{{ $produks->where('stok', 0)->count() }}</h3>
<p class="text-on-surface-variant text-xs font-medium mt-1">Auto-reorder pending</p>
</div>
<span class="material-symbols-outlined text-on-surface-variant/40">block</span>
</div>
</div>
<div class="glass-panel p-6 rounded-xl relative overflow-hidden">
<div class="flex justify-between items-start">
<div>
<p class="text-on-surface-variant font-label-caps text-xs uppercase tracking-wider">Warehouse Utilization</p>
<h3 class="font-headline-lg text-headline-lg text-white mt-2">82%</h3>
<div class="w-full h-1 bg-white/10 rounded-full mt-3 overflow-hidden">
<div class="h-full bg-primary-container w-[82%] shadow-[0_0_8px_#00f0ff]"></div>
</div>
</div>
<span class="material-symbols-outlined text-primary-container/40">precision_manufacturing</span>
</div>
</div>
</div>
<!-- Inventory Table Container -->
<div class="glass-panel rounded-xl overflow-hidden">
<!-- Table Header Actions -->
<div class="p-4 border-b border-white/5 bg-surface-container-high/20 flex justify-between items-center">
<div class="flex gap-2">
<button class="px-4 py-1.5 border border-white/10 rounded text-xs font-label-caps flex items-center gap-2 hover:bg-white/5 transition-colors text-white">
<span class="material-symbols-outlined text-sm text-on-surface-variant">filter_list</span> Filter
                    </button>
<button class="px-4 py-1.5 border border-white/10 rounded text-xs font-label-caps flex items-center gap-2 hover:bg-white/5 transition-colors text-white">
<span class="material-symbols-outlined text-sm text-on-surface-variant">file_download</span> Export
                    </button>
</div>
<p class="text-[10px] text-on-surface-variant font-label-caps">Showing {{ $produks->firstItem() ?? 0 }}-{{ $produks->lastItem() ?? 0 }} of {{ $produks->total() }} products</p>
</div>
<!-- Table -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container/30 border-b border-white/10">
<th class="p-6 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Product Info</th>
<th class="p-6 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">SKU</th>
<th class="p-6 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Category</th>
<th class="p-6 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Price (IDR)</th>
<th class="p-6 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Stock Level</th>
<th class="p-6 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Status</th>
<th class="p-6 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider text-center">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-white/5">
@forelse($produks as $produk)
<tr class="hover:bg-white/5 transition-colors group">
<td class="p-6">
<div class="flex items-center gap-4">
<div class="w-10 h-10 rounded bg-black/40 p-1 border border-white/10 overflow-hidden">
@if($produk->foto)
<img src="{{ Storage::url($produk->foto) }}" class="w-full h-full object-contain">
@else
<div class="w-full h-full bg-gray-800 flex items-center justify-center text-xs text-white">No img</div>
@endif
</div>
<div>
<p class="font-medium text-sm text-white">{{ $produk->namaproduk }}</p>
<p class="text-[10px] text-on-surface-variant font-label-caps">{{ $produk->kategori ?? 'Umum' }}</p>
</div>
</div>
</td>
<td class="p-6 text-sm text-on-surface-variant font-mono">{{ $produk->produkID }}</td>
<td class="p-6"><span class="text-xs text-on-surface uppercase">{{ $produk->kategori ?? '-' }}</span></td>
<td class="p-6"><p class="text-sm font-price-display text-white">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p></td>
<td class="p-6"><p class="text-sm text-white">{{ $produk->stok }} units</p></td>
<td class="p-6">
@if($produk->stok > 0)
<span class="bg-secondary/10 text-secondary-fixed text-[10px] font-bold px-2 py-1 rounded-sm uppercase tracking-tighter border border-secondary-fixed/20">IN STOCK</span>
@else
<span class="bg-error/10 text-error text-[10px] font-bold px-2 py-1 rounded-sm uppercase tracking-tighter border border-error/20">OUT OF STOCK</span>
@endif
</td>
<td class="p-6">
<div class="flex justify-center gap-3">
<a href="{{ route('admin.produk.edit', $produk->produkID) }}" class="text-zinc-500 hover:text-primary-container transition-colors">
<span class="material-symbols-outlined text-lg">edit</span>
</a>
<form action="{{ route('admin.produk.destroy', $produk->produkID) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus produk {{ $produk->namaproduk }}?')">
@csrf
@method('DELETE')
<button type="submit" class="text-zinc-500 hover:text-error transition-colors">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</form>
</div>
</td>
</tr>
@empty
<tr>
<td colspan="7" class="p-6 text-center text-slate-500">Belum ada produk. <a href="{{ route('admin.produk.create') }}" class="text-primary-container">Tambah produk</a></td>
</tr>
@endforelse
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="p-6 bg-surface-container-high/30 border-t border-white/5">
{{ $produks->links() }}
</div>
</div>
</main>
<!-- Footer Cluster -->
<footer class="ml-64 bg-[#0B0E14] border-t border-white/10 py-12 px-margin mt-stack-lg">
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8 max-w-7xl">
<div>
<h4 class="text-xl font-black text-[#00F0FF] mb-2 font-headline-md tracking-tighter">RELIANT COMMERCE</h4>
<div class="flex flex-wrap gap-4 mt-4">
<a class="text-[10px] uppercase tracking-wider text-zinc-600 hover:text-white transition-colors font-label-caps" href="#">Privacy Policy</a>
<a class="text-[10px] uppercase tracking-wider text-zinc-600 hover:text-white transition-colors font-label-caps" href="#">Terms of Service</a>
<a class="text-[10px] uppercase tracking-wider text-zinc-600 hover:text-white transition-colors font-label-caps" href="#">Help Center</a>
<a class="text-[10px] uppercase tracking-wider text-zinc-600 hover:text-white transition-colors font-label-caps" href="#">Contact Sales</a>
</div>
</div>
<div class="text-right">
<p class="text-[10px] text-zinc-600 font-label-caps uppercase tracking-tight">© 2024 RELIANT COMMERCE. INDUSTRIAL RELIABILITY GUARANTEED.</p>
<div class="flex items-center justify-end gap-2 mt-4">
<span class="w-2 h-2 rounded-full bg-secondary-container status-pulse shadow-[0_0_8px_#2ff801]"></span>
<span class="text-[10px] font-label-caps text-secondary-container">ALL SYSTEMS OPERATIONAL</span>
</div>
</div>
</div>
</footer>
</body></html>