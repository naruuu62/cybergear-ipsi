<!DOCTYPE html>
<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700;900&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "surface-container-low": "#191c22",
            "tertiary-fixed-dim": "#d1bcff",
            "on-background": "#e1e2eb",
            "inverse-primary": "#006970",
            "on-secondary-fixed-variant": "#095300",
            "background": "#10131a",
            "surface": "#10131a",
            "on-error": "#690005",
            "tertiary-container": "#e1d2ff",
            "secondary-container": "#2ff801",
            "surface-variant": "#32353c",
            "surface-dim": "#10131a",
            "surface-container-high": "#272a31",
            "on-tertiary-container": "#7213ff",
            "on-secondary": "#053900",
            "secondary-fixed": "#79ff5b",
            "surface-tint": "#00dbe9",
            "on-secondary-fixed": "#022100",
            "on-primary-fixed-variant": "#004f54",
            "surface-container-highest": "#32353c",
            "on-tertiary-fixed-variant": "#5700c9",
            "surface-container-lowest": "#0b0e14",
            "primary-fixed": "#7df4ff",
            "tertiary-fixed": "#e9ddff",
            "on-error-container": "#ffdad6",
            "on-tertiary-fixed": "#23005b",
            "outline-variant": "#3b494b",
            "surface-bright": "#363940",
            "on-surface": "#e1e2eb",
            "tertiary": "#faf3ff",
            "on-surface-variant": "#b9cacb",
            "on-primary": "#00363a",
            "error": "#ffb4ab",
            "secondary": "#d7ffc5",
            "primary-fixed-dim": "#00dbe9",
            "on-primary-container": "#006970",
            "on-secondary-container": "#0f6d00",
            "outline": "#849495",
            "inverse-surface": "#e1e2eb",
            "primary-container": "#00f0ff",
            "surface-container": "#1d2026",
            "inverse-on-surface": "#2e3037",
            "error-container": "#93000a",
            "on-tertiary": "#3c0090",
            "secondary-fixed-dim": "#2ae500",
            "on-primary-fixed": "#002022",
            "primary": "#dbfcff"
          },
          "borderRadius": {
            "DEFAULT": "0.125rem",
            "lg": "0.25rem",
            "xl": "0.5rem",
            "full": "0.75rem"
          },
          "spacing": {
            "stack-md": "16px",
            "stack-lg": "32px",
            "gutter": "24px",
            "container-max": "1440px",
            "stack-sm": "8px",
            "margin": "40px",
            "unit": "4px"
          },
          "fontFamily": {
            "price-display": ["Space Grotesk"],
            "body-lg": ["Inter"],
            "headline-xl": ["Space Grotesk"],
            "body-md": ["Inter"],
            "label-caps": ["Space Grotesk"],
            "headline-md": ["Space Grotesk"],
            "headline-lg": ["Space Grotesk"]
          },
          "fontSize": {
            "price-display": ["28px", {"lineHeight": "1", "fontWeight": "700"}],
            "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
            "headline-xl": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
            "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
            "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
            "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
            "headline-lg": ["32px", {"lineHeight": "1.2", "letterSpacing": "0.02em", "fontWeight": "600"}]
          }
        },
      },
    }
  </script>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen">
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 flex justify-between items-center px-6 h-16 bg-[#0B0E14]/80 backdrop-blur-md border-b border-white/10 shadow-[0_0_20px_rgba(0,240,255,0.15)]">
<div class="text-xl font-black text-[#00F0FF] tracking-[0.2em] font-['Space_Grotesk'] uppercase">CYBER_CORP_ADMIN</div>
<div class="flex items-center gap-6">
<div class="hidden md:flex items-center bg-surface-container-low border border-outline-variant px-4 py-2 rounded-lg">
<span class="material-symbols-outlined text-[#00F0FF] mr-2">search</span>
<input class="bg-transparent border-none focus:ring-0 text-sm font-label-caps text-on-surface-variant w-64" placeholder="SECURE_QUERY..." type="text"/>
</div>
<div class="flex gap-4">
<span class="material-symbols-outlined text-slate-400 hover:text-[#00F0FF] cursor-pointer transition-colors">notifications</span>
<span class="material-symbols-outlined text-slate-400 hover:text-[#00F0FF] cursor-pointer transition-colors">settings</span>
<span class="material-symbols-outlined text-[#00F0FF] cursor-pointer transition-colors">account_circle</span>
</div>
</div>
</header>
<!-- SideNavBar -->
<aside class="fixed left-0 top-0 h-full flex flex-col p-4 gap-2 bg-[#0B0E14]/90 backdrop-blur-2xl border-r border-white/10 w-64 z-40 mt-16">
<div class="mb-8 px-4"><div class="text-lg font-black text-[#00F0FF] font-['Space_Grotesk'] uppercase">OPS_MANAGER</div><div class="text-[10px] font-bold text-slate-500 font-['Space_Grotesk'] uppercase tracking-widest">Rank: Elite Admin</div></div>
<nav class="flex flex-col gap-2">
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors hover:translate-x-1 duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#"><span class="material-symbols-outlined">dashboard</span><span>Command Center</span></a>
<a class="flex items-center gap-3 bg-[#00F0FF] text-[#0B0E14] rounded-sm p-3 shadow-[0_0_15px_rgba(0,240,255,0.4)] transition-colors duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#"><span class="material-symbols-outlined">inventory_2</span><span>Inventory</span></a>
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors hover:translate-x-1 duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#"><span class="material-symbols-outlined">shopping_cart</span><span>Marketplace</span></a>
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors hover:translate-x-1 duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#"><span class="material-symbols-outlined">insights</span><span>Intelligence</span></a>
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors hover:translate-x-1 duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#"><span class="material-symbols-outlined">security</span><span>Security</span></a>
</nav>
<div class="mt-auto border-t border-white/10 pt-4">
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors font-['Space_Grotesk'] uppercase text-xs font-bold" href="#"><span class="material-symbols-outlined">terminal</span><span>System Logs</span></a>
<button class="w-full mt-4 bg-error-container text-error px-4 py-3 text-xs font-bold font-['Space_Grotesk'] uppercase rounded-sm border border-error/20 hover:bg-error/10 transition-colors">TERMINATE SESSION</button>
</div>
</aside>
<!-- Background Content (Dimmed) -->
<main class="ml-64 pt-16 p-8 filter blur-sm grayscale-[0.5] opacity-30 pointer-events-none">
<div class="max-w-container-max mx-auto">
<div class="flex justify-between items-end mb-8"><div><h1 class="font-headline-xl text-headline-xl text-on-surface">INVENTORY_LOGS</h1><p class="text-on-surface-variant font-body-md">Real-time tactical asset management system.</p></div><div class="flex gap-4"><div class="bg-surface-container-high px-6 py-4 rounded-lg border border-white/10"><div class="text-label-caps font-label-caps text-slate-500">TOTAL_VALUATION</div><div class="text-price-display font-price-display text-[#00F0FF]">Rp 4,208,500,000</div></div><div class="bg-surface-container-high px-6 py-4 rounded-lg border border-white/10"><div class="text-label-caps font-label-caps text-slate-500">ACTIVE_UNITS</div><div class="text-price-display font-price-display text-secondary-fixed">842</div></div></div></div>
<div class="grid grid-cols-12 gap-6"><div class="col-span-8 bg-surface-container/80 backdrop-blur-md rounded-xl border border-white/10 p-6"><table class="w-full text-left font-['Space_Grotesk']"><thead class="text-label-caps text-slate-500 border-b border-white/10"><tr><th class="pb-4">ASSET_IDENTIFIER</th><th class="pb-4">CLASS</th><th class="pb-4">STOCK</th><th class="pb-4">STATUS</th></tr></thead><tbody class="text-on-surface"><tr class="border-b border-white/5"><td class="py-4">TITAN-X OVERLORD</td><td class="py-4 text-[#00F0FF]">GPU_CORE</td><td class="py-4">12 UNITS</td><td class="py-4"><span class="px-2 py-1 bg-secondary-container/20 text-secondary-fixed text-[10px] rounded-sm">CRITICAL_LEVEL</span></td></tr></tbody></table></div><div class="col-span-4 bg-surface-container/80 backdrop-blur-md rounded-xl border border-white/10 p-6"><div class="aspect-square bg-surface-container-highest rounded-lg mb-4 flex items-center justify-center overflow-hidden"><img class="object-cover w-full h-full opacity-50" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGz3qrm4IDIVW24jTE7odX6q9cW12UGpm80HC_zUPKUwpjTl72qaLxNmPIW6RrrLzWsXmvLTG2HeQs5QKMoPeBM5Sn8hHVqQuc1v-fVyLtOsOSueT3RUDExcD3HW0AZKfQ2AkVS3wh5KuihGXC9gSadMo2ag8rbliC2FR2OcVnfivdKMskKiWmZx_x-wM3oZjhlAbPcw7tCxbASCv1kzWZn8hEUbERsRrB9WK-2c4LcNJk_zdnYoirW1d1Bwc39VfVQ3qe_hM75iQ"/></div><h3 class="font-headline-md text-headline-md">ASSET_PREVIEW</h3></div></div></div>
</main>
<!-- Modal Overlay (Edit Form) -->
<div class="fixed inset-0 z-[60] flex items-center justify-center p-6 bg-background/60 backdrop-blur-md">
<div class="w-full max-w-2xl bg-surface-container-lowest/90 backdrop-blur-2xl rounded-sm border border-[#00F0FF]/30 shadow-[0_0_50px_rgba(0,240,255,0.2)] flex flex-col overflow-hidden relative">
<div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-[#00F0FF]"></div><div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-[#00F0FF]"></div><div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-[#00F0FF]"></div><div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-[#00F0FF]"></div>
<div class="p-8 border-b border-white/10 flex justify-between items-center"><div><div class="flex items-center gap-2 mb-1"><span class="w-2 h-2 bg-[#00F0FF] animate-pulse"></span><span class="font-label-caps text-label-caps text-[#00F0FF] tracking-[0.3em]">MOD_IDENTIFIER_092</span></div><h2 class="font-headline-lg text-headline-lg font-black text-on-surface">UPDATE_ASSET</h2></div><button class="text-slate-500 hover:text-white transition-colors" onclick="window.location.href='{{ route('admin.produk.index') }}'"><span class="material-symbols-outlined text-3xl">close</span></button></div>
<form method="POST" action="{{ route('admin.produk.update', $produk->produkID) }}" enctype="multipart/form-data" class="p-8 space-y-gutter">
@csrf
@method('PUT')
<div class="grid grid-cols-2 gap-gutter">
<div class="col-span-2"><label class="font-label-caps text-label-caps text-slate-500 mb-2 block">ASSET_NAME</label><div class="relative"><input type="text" name="namaproduk" value="{{ old('namaproduk', $produk->namaproduk) }}" class="w-full bg-surface-container-low border-b-2 border-outline-variant focus:border-[#00F0FF] text-on-surface font-headline-md p-4 transition-all outline-none" required/><span class="material-symbols-outlined absolute right-4 top-4 text-slate-600">edit</span></div>@error('namaproduk')<div class="text-error text-[10px] mt-1">{{ $message }}</div>@enderror</div>
<div><label class="font-label-caps text-label-caps text-slate-500 mb-2 block">SKU_SERIAL</label><input type="text" class="w-full bg-surface-container-high border-b border-outline-variant focus:border-[#00F0FF] text-on-surface font-body-md p-3 outline-none" value="{{ $produk->produkID }}" disabled/></div>
<div><label class="font-label-caps text-label-caps text-slate-500 mb-2 block">CATEGORY_CLASS</label><select name="kategori" class="w-full bg-surface-container-high border-b border-outline-variant focus:border-[#00F0FF] text-on-surface font-body-md p-3 outline-none appearance-none">
<option value="">Select Category</option>
<option value="Keyboard" {{ old('kategori', $produk->kategori) == 'Keyboard' ? 'selected' : '' }}>Keyboard</option>
<option value="Mouse" {{ old('kategori', $produk->kategori) == 'Mouse' ? 'selected' : '' }}>Mouse</option>
<option value="Headset" {{ old('kategori', $produk->kategori) == 'Headset' ? 'selected' : '' }}>Headset</option>
<option value="Monitor" {{ old('kategori', $produk->kategori) == 'Monitor' ? 'selected' : '' }}>Monitor</option>
<option value="Mousepad" {{ old('kategori', $produk->kategori) == 'Mousepad' ? 'selected' : '' }}>Mousepad</option>
<option value="Chair" {{ old('kategori', $produk->kategori) == 'Chair' ? 'selected' : '' }}>Chair</option>
</select></div>
<div><label class="font-label-caps text-label-caps text-slate-500 mb-2 block">UNIT_PRICE (RP)</label><div class="flex items-center bg-surface-container-high border-b border-outline-variant focus-within:border-[#00F0FF] transition-all"><span class="pl-3 font-bold text-slate-500">Rp</span><input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" class="w-full bg-transparent text-on-surface font-price-display p-3 outline-none" required/></div>@error('harga')<div class="text-error text-[10px] mt-1">{{ $message }}</div>@enderror</div>
<div><label class="font-label-caps text-label-caps text-slate-500 mb-2 block">CURRENT_STOCK_YIELD</label><div class="flex items-center bg-surface-container-high border-b border-outline-variant focus-within:border-[#00F0FF] transition-all"><input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" class="w-full bg-transparent text-on-surface font-price-display p-3 outline-none" required/><div class="pr-3 flex flex-col"><span class="material-symbols-outlined text-sm cursor-pointer hover:text-[#00F0FF]">expand_less</span><span class="material-symbols-outlined text-sm cursor-pointer hover:text-[#00F0FF]">expand_more</span></div></div>@error('stok')<div class="text-error text-[10px] mt-1">{{ $message }}</div>@enderror</div>
</div>
@if($produk->foto)
<div class="mt-2">
    <label class="font-label-caps text-label-caps text-slate-500 mb-2 block">Current Image</label>
    <img src="{{ Storage::url($produk->foto) }}" class="w-32 h-32 object-cover rounded border border-white/10">
</div>
@endif
<div class="bg-surface-container-highest p-4 rounded-sm border-l-4 border-secondary-fixed"><div class="flex justify-between items-center mb-2"><span class="font-label-caps text-[10px] text-slate-400">STOCK_RESERVE_PERCENTAGE</span><span class="font-label-caps text-[10px] text-secondary-fixed">HEALTHY</span></div><div class="w-full h-2 bg-surface-variant overflow-hidden"><div class="h-full w-[65%] bg-gradient-to-r from-primary-fixed-dim to-secondary-fixed shadow-[0_0_10px_rgba(42,229,0,0.5)]"></div></div></div>
<div class="p-8 bg-[#0B0E14] flex gap-4"><button type="button" onclick="window.location.href='{{ route('admin.produk.index') }}'" class="flex-1 px-6 py-4 font-label-caps text-label-caps border border-outline-variant text-on-surface-variant hover:bg-white/5 transition-all">DISCARD CHANGES</button><button type="submit" class="flex-1 px-6 py-4 font-label-caps text-label-caps bg-[#00F0FF] text-[#0B0E14] font-black shadow-[0_0_20px_rgba(0,240,255,0.4)] hover:brightness-110 active:scale-[0.98] transition-all flex items-center justify-center gap-2"><span class="material-symbols-outlined text-sm">upgrade</span>COMMENCE UPDATE</button></div>
<div class="absolute inset-0 pointer-events-none opacity-[0.03] bg-[linear-gradient(rgba(18,16,16,0)_50%,rgba(0,0,0,0.25)_50%),linear-gradient(90deg,rgba(255,0,0,0.06),rgba(0,255,0,0.02),rgba(0,0,255,0.06))] bg-[length:100%_2px,3px_100%]"></div>
</form>
</div>
</div>
</body></html>