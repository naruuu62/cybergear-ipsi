<!DOCTYPE html>
<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700;900&amp;family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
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
<style>
        .glass-panel {
            background: rgba(11, 14, 20, 0.8);
            backdrop-filter: blur(20px) saturate(150%);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .neon-glow-cyan {
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.3);
        }
        .neon-border-cyan {
            border: 1px solid #00f0ff;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen overflow-hidden">
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 flex justify-between items-center px-6 h-16 bg-[#0B0E14]/80 backdrop-blur-md border-b border-white/10 shadow-[0_0_20px_rgba(0,240,255,0.15)]">
<div class="flex items-center gap-4">
<span class="text-xl font-black text-[#00F0FF] tracking-[0.2em] font-['Space_Grotesk'] uppercase">CYBER_CORP_ADMIN</span>
</div>
<div class="flex items-center gap-6">
<div class="relative hidden md:block">
<input class="bg-surface-container-highest border-none text-xs font-label-caps text-[#00F0FF] px-4 py-2 w-64 rounded-sm focus:ring-1 focus:ring-[#00F0FF]" placeholder="SEARCH ASSETS..." type="text"/>
</div>
<div class="flex items-center gap-4">
<button class="text-slate-400 hover:text-[#00F0FF] transition-all duration-300">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="text-slate-400 hover:text-[#00F0FF] transition-all duration-300">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
</button>
<div class="h-8 w-8 rounded-full border border-[#00F0FF]/30 overflow-hidden">
<img alt="Admin" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHP1cPWkf0TeUQDHHeESpt6IbhLEabiLgSqCSyh-PvKK-1sU0Wc6S882V10miVQCybUhDdLnNNuj_clZHhUO-erXCOFLLr3aKrl9f0qVSROs4EmIwDNrztW6mhOuobIBgRr6dXGEdNikeCVDSxOv7ppgis_fm6HetyJGKuxlB3GMnOqHxCyNENSlQgYaLreB_xGAqrTfZeiRtsDLOxBMrmxXGLZ_hD5RQj5JEcnvQvBy5DqdP1x4BtflHvyqWoRZRWDBJ_PEFPaPk"/>
</div>
</div>
</div>
</header>
<!-- SideNavBar -->
<aside class="fixed left-0 top-0 h-full flex flex-col p-4 gap-2 bg-[#0B0E14]/90 backdrop-blur-2xl border-r border-white/10 w-64 z-40 pt-20">
<div class="mb-8 px-3">
<p class="text-lg font-black text-[#00F0FF] font-['Space_Grotesk'] uppercase">OPS_MANAGER</p>
<p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Rank: Elite Admin</p>
</div>
<nav class="flex-1 space-y-2">
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors hover:translate-x-1 duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span>Command Center</span>
</a>
<a class="flex items-center gap-3 bg-[#00F0FF] text-[#0B0E14] rounded-sm p-3 shadow-[0_0_15px_rgba(0,240,255,0.4)] font-['Space_Grotesk'] uppercase text-xs font-bold" href="#">
<span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
<span>Inventory</span>
</a>
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors hover:translate-x-1 duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#">
<span class="material-symbols-outlined" data-icon="shopping_cart">shopping_cart</span>
<span>Marketplace</span>
</a>
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors hover:translate-x-1 duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#">
<span class="material-symbols-outlined" data-icon="insights">insights</span>
<span>Intelligence</span>
</a>
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors hover:translate-x-1 duration-200 font-['Space_Grotesk'] uppercase text-xs font-bold" href="#">
<span class="material-symbols-outlined" data-icon="security">security</span>
<span>Security</span>
</a>
</nav>
<div class="mt-auto border-t border-white/10 pt-4">
<a class="flex items-center gap-3 text-slate-500 p-3 hover:bg-white/5 hover:text-[#00F0FF] transition-colors font-['Space_Grotesk'] uppercase text-xs font-bold" href="#">
<span class="material-symbols-outlined" data-icon="terminal">terminal</span>
<span>System Logs</span>
</a>
<button class="w-full mt-4 bg-error-container text-error px-4 py-3 text-[10px] font-black tracking-widest border border-error/20 hover:bg-error hover:text-white transition-all uppercase">
                TERMINATE SESSION
            </button>
</div>
</aside>
<!-- Main Content (Dimmed Dashboard) -->
<main class="ml-64 pt-16 p-8 opacity-20 pointer-events-none">
<header class="flex justify-between items-end mb-10">
<div>
<h1 class="font-headline-xl text-primary-fixed-dim uppercase">Active Inventory</h1>
<p class="text-on-surface-variant font-body-md mt-2">Real-time status of high-performance components and neural hardware.</p>
</div>
<button class="bg-[#00F0FF] text-[#0B0E14] px-8 py-3 font-label-caps font-bold neon-glow-cyan">
                + NEW ASSET
            </button>
</header>
<div class="grid grid-cols-12 gap-gutter">
<div class="col-span-8 glass-panel p-6 rounded-lg">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-md text-on-surface uppercase">Unit Statistics</h3>
<div class="flex gap-2">
<span class="px-2 py-1 bg-surface-container-highest text-primary-fixed text-[10px] font-bold">LIVE_FEED</span>
</div>
</div>
<div class="h-64 bg-surface-container-low rounded-sm relative overflow-hidden">
<div class="absolute inset-0 bg-gradient-to-t from-[#00F0FF]/10 to-transparent"></div>
<div class="p-4 flex items-end gap-2 h-full">
<div class="bg-[#00F0FF] w-full" style="height: 40%"></div>
<div class="bg-[#00F0FF] w-full" style="height: 65%"></div>
<div class="bg-[#00F0FF] w-full" style="height: 50%"></div>
<div class="bg-[#00F0FF] w-full" style="height: 90%"></div>
<div class="bg-[#00F0FF] w-full" style="height: 30%"></div>
<div class="bg-[#00F0FF] w-full" style="height: 75%"></div>
</div>
</div>
</div>
<div class="col-span-4 glass-panel p-6 rounded-lg flex flex-col justify-between">
<div>
<h3 class="font-headline-md text-on-surface uppercase">System Health</h3>
<div class="mt-6 space-y-4">
<div class="flex justify-between text-xs font-bold uppercase">
<span>Processor Temp</span>
<span class="text-secondary-fixed">OPTIMAL</span>
</div>
<div class="w-full h-1 bg-surface-container-highest"><div class="h-full bg-secondary-fixed w-[45%]"></div></div>
<div class="flex justify-between text-xs font-bold uppercase"><span>Network Latency</span><span class="text-secondary-fixed">0.4ms</span></div>
<div class="w-full h-1 bg-surface-container-highest"><div class="h-full bg-secondary-fixed w-[12%] shadow-[0_0_10px_#2ae500]"></div></div>
</div>
</div>
<div class="pt-6 border-t border-white/5"><p class="text-[10px] text-slate-500 uppercase tracking-tighter">Last Synchronization: 2023.09.12 // 04:22:11</p></div>
</div>
</div>
</main>
<!-- Modal Overlay -->
<div class="fixed inset-0 z-[60] flex items-center justify-center p-6 bg-[#0B0E14]/70 backdrop-blur-sm">
<div class="glass-panel w-full max-w-2xl overflow-hidden relative border border-[#00F0FF]/50 shadow-[0_0_50px_rgba(0,240,255,0.2)]">
<div class="absolute inset-0 pointer-events-none opacity-5 bg-[linear-gradient(rgba(0,240,255,0.1)_1px,transparent_1px),linear-gradient(90deg,rgba(0,240,255,0.1)_1px,transparent_1px)] bg-[size:20px_20px]"></div>
<div class="px-8 py-6 border-b border-white/10 flex justify-between items-center relative">
<div>
<h2 class="font-headline-lg text-[#00F0FF] uppercase tracking-wider flex items-center gap-3">
<span class="material-symbols-outlined">add_box</span>
                        Deploy New Asset
                    </h2>
<p class="font-label-caps text-[10px] text-slate-400 mt-1 uppercase">Initialize secure hardware protocol // Version 4.0.2</p>
</div>
<div class="text-[#00F0FF] flex items-center gap-1">
<div class="w-1.5 h-1.5 rounded-full bg-[#00F0FF] animate-pulse"></div>
<span class="text-[10px] font-black tracking-widest uppercase">Encryption Active</span>
</div>
</div>
<form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data" class="p-8 space-y-6 relative">
@csrf
<div class="grid grid-cols-2 gap-6">
<div class="col-span-2">
<label class="block font-label-caps text-[10px] text-[#00F0FF] uppercase mb-2">Product Name</label>
<input type="text" name="namaproduk" value="{{ old('namaproduk') }}" class="w-full bg-[#10131a] border-b border-white/20 text-on-surface px-0 py-2 focus:border-[#00F0FF] focus:ring-0 transition-all font-body-md placeholder:text-slate-600" placeholder="e.g., QUANTUM_LINK_BRIDGE_X" required/>
@error('namaproduk') <div class="text-error text-[10px] mt-1">{{ $message }}</div> @enderror
</div>
<div>
<label class="block font-label-caps text-[10px] text-[#00F0FF] uppercase mb-2">Category</label>
<select name="kategori" class="w-full bg-[#10131a] border-b border-white/20 text-on-surface px-0 py-2 focus:border-[#00F0FF] focus:ring-0 transition-all font-body-md appearance-none">
<option value="">Select Category</option>
<option value="Keyboard" {{ old('kategori') == 'Keyboard' ? 'selected' : '' }}>Keyboard</option>
<option value="Mouse" {{ old('kategori') == 'Mouse' ? 'selected' : '' }}>Mouse</option>
<option value="Headset" {{ old('kategori') == 'Headset' ? 'selected' : '' }}>Headset</option>
<option value="Monitor" {{ old('kategori') == 'Monitor' ? 'selected' : '' }}>Monitor</option>
<option value="Mousepad" {{ old('kategori') == 'Mousepad' ? 'selected' : '' }}>Mousepad</option>
<option value="Chair" {{ old('kategori') == 'Chair' ? 'selected' : '' }}>Chair</option>
</select>
</div>
<div>
<label class="block font-label-caps text-[10px] text-[#00F0FF] uppercase mb-2">SKU Tag</label>
<div class="relative">
<span class="absolute left-0 top-2 text-slate-500 font-mono text-sm uppercase">SKU-</span>
<input type="text" class="w-full bg-[#10131a] border-b border-white/20 text-on-surface pl-10 py-2 focus:border-[#00F0FF] focus:ring-0 transition-all font-mono uppercase tracking-widest" placeholder="AUTO GENERATED" disabled/>
</div>
</div>
<div>
<label class="block font-label-caps text-[10px] text-[#00F0FF] uppercase mb-2">Price (IDR)</label>
<div class="relative">
<span class="absolute left-0 top-2 text-[#00F0FF] font-bold text-sm">Rp.</span>
<input type="number" name="harga" value="{{ old('harga') }}" class="w-full bg-[#10131a] border-b border-white/20 text-on-surface pl-10 py-2 focus:border-[#00F0FF] focus:ring-0 transition-all font-price-display text-xl" placeholder="0" required/>
</div>
@error('harga') <div class="text-error text-[10px] mt-1">{{ $message }}</div> @enderror
</div>
<div>
<label class="block font-label-caps text-[10px] text-[#00F0FF] uppercase mb-2">Initial Stock</label>
<div class="relative">
<input type="number" name="stok" value="{{ old('stok') }}" class="w-full bg-[#10131a] border-b border-white/20 text-on-surface px-0 py-2 focus:border-[#00F0FF] focus:ring-0 transition-all font-price-display text-xl" placeholder="100" required/>
<span class="absolute right-0 top-3 text-[10px] text-slate-500 uppercase font-bold">Units</span>
</div>
@error('stok') <div class="text-error text-[10px] mt-1">{{ $message }}</div> @enderror
</div>
<!-- Optional: Description (tidak ada di desain asli, tapi bisa ditambahkan tanpa merusak layout? Saya lewati) -->
</div>
<div class="pt-8 flex gap-4">
<button type="button" onclick="window.history.back()" class="flex-1 px-6 py-4 font-label-caps text-xs font-bold text-slate-400 border border-white/10 hover:bg-white/5 hover:text-white transition-all uppercase">CANCEL</button>
<button type="submit" class="flex-[2] bg-[#00F0FF] text-[#0B0E14] px-6 py-4 font-label-caps text-xs font-black tracking-[0.15em] neon-glow-cyan hover:scale-[1.02] active:scale-[0.98] transition-all uppercase">EXECUTE DEPLOYMENT</button>
</div>
</form>
<div class="absolute top-0 left-0 w-4 h-4 border-t-2 border-l-2 border-[#00F0FF]"></div>
<div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-[#00F0FF]"></div>
<div class="absolute bottom-0 left-0 w-4 h-4 border-b-2 border-l-2 border-[#00F0FF]"></div>
<div class="absolute bottom-0 right-0 w-4 h-4 border-b-2 border-r-2 border-[#00F0FF]"></div>
</div>
</div>
</body></html>