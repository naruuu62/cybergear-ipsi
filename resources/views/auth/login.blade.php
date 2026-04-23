<!DOCTYPE html>
<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-variant": "#32353c",
                        "on-surface": "#e1e2eb",
                        "inverse-on-surface": "#2e3037",
                        "on-surface-variant": "#b9cacb",
                        "on-error-container": "#ffdad6",
                        "error-container": "#93000a",
                        "tertiary-fixed-dim": "#d1bcff",
                        "on-error": "#690005",
                        "primary-fixed": "#7df4ff",
                        "on-secondary-fixed-variant": "#095300",
                        "surface-dim": "#10131a",
                        "tertiary": "#faf3ff",
                        "inverse-primary": "#006970",
                        "on-tertiary": "#3c0090",
                        "primary-fixed-dim": "#00dbe9",
                        "on-tertiary-container": "#7213ff",
                        "surface-container-high": "#272a31",
                        "on-secondary": "#053900",
                        "surface": "#10131a",
                        "secondary": "#d7ffc5",
                        "surface-tint": "#00dbe9",
                        "outline-variant": "#3b494b",
                        "on-primary-container": "#006970",
                        "inverse-surface": "#e1e2eb",
                        "surface-container-low": "#191c22",
                        "on-secondary-fixed": "#022100",
                        "secondary-fixed-dim": "#2ae500",
                        "on-primary-fixed-variant": "#004f54",
                        "secondary-container": "#2ff801",
                        "secondary-fixed": "#79ff5b",
                        "on-background": "#e1e2eb",
                        "on-tertiary-fixed-variant": "#5700c9",
                        "error": "#ffb4ab",
                        "tertiary-fixed": "#e9ddff",
                        "primary-container": "#00f0ff",
                        "on-tertiary-fixed": "#23005b",
                        "surface-container": "#1d2026",
                        "surface-container-lowest": "#0b0e14",
                        "background": "#10131a",
                        "on-primary-fixed": "#002022",
                        "surface-container-highest": "#32353c",
                        "primary": "#dbfcff",
                        "tertiary-container": "#e1d2ff",
                        "outline": "#849495",
                        "on-secondary-container": "#0f6d00",
                        "on-primary": "#00363a",
                        "surface-bright": "#363940"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "stack-lg": "32px",
                        "stack-sm": "8px",
                        "stack-md": "16px",
                        "margin": "40px",
                        "container-max": "1440px",
                        "unit": "4px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "label-caps": ["Space Grotesk"],
                        "headline-xl": ["Space Grotesk"],
                        "headline-md": ["Space Grotesk"],
                        "headline-lg": ["Space Grotesk"],
                        "body-lg": ["Inter"],
                        "price-display": ["Space Grotesk"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
                        "headline-xl": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "1.2", "letterSpacing": "0.02em", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "price-display": ["28px", {"lineHeight": "1", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                }
            }
        }
    </script>
<style>
        .grid-pattern {
            background-image: linear-gradient(rgba(0, 240, 255, 0.05) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(0, 240, 255, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .glow-cyan {
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.2);
        }
        .glow-cyan-strong {
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.4);
        }
    </style>
</head>
<body class="bg-background text-on-background min-h-screen flex flex-col font-body-md overflow-hidden">
<!-- Top Navigation (Shell Implementation) -->
<header class="bg-[#0B0E14]/80 backdrop-blur-xl text-[#00F0FF] font-['Space_Grotesk'] tracking-tight uppercase docked full-width top-0 border-b border-white/10 shadow-[0_4px_20px_rgba(0,0,0,0.8)] h-20 flex justify-between items-center w-full px-8 z-50">
<div class="text-xl font-black tracking-tighter text-[#00F0FF] drop-shadow-[0_0_10px_rgba(0,240,255,0.4)]">
            CYBERGEAR
        </div>
<div class="hidden md:flex gap-8 items-center h-full">
<a class="text-slate-500 hover:text-[#00F0FF] transition-all py-2" href="#">Systems</a>
<a class="text-slate-500 hover:text-[#00F0FF] transition-all py-2" href="#">Protocols</a>
<a class="text-slate-500 hover:text-[#00F0FF] transition-all py-2" href="#">Logs</a>
</div>
<div class="flex items-center gap-4">
<button class="material-symbols-outlined text-slate-500 hover:text-[#00F0FF] transition-all">security</button>
<button class="material-symbols-outlined text-slate-500 hover:text-[#00F0FF] transition-all">help_center</button>
</div>
</header>
<!-- Main Canvas -->
<main class="flex-1 relative flex items-center justify-center p-gutter overflow-hidden">
<!-- Background Elements -->
<div class="absolute inset-0 grid-pattern pointer-events-none"></div>
<div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-primary-container/5 rounded-full blur-[120px] pointer-events-none"></div>
<!-- Login Card -->
<div class="relative z-10 w-full max-w-[480px]">
<!-- Tactical Border/Frame Decoration -->
<div class="absolute -top-4 -left-4 w-12 h-12 border-t-2 border-l-2 border-primary-container"></div>
<div class="absolute -top-4 -right-4 w-12 h-12 border-t-2 border-r-2 border-primary-container"></div>
<div class="absolute -bottom-4 -left-4 w-12 h-12 border-b-2 border-l-2 border-primary-container"></div>
<div class="absolute -bottom-4 -right-4 w-12 h-12 border-b-2 border-r-2 border-primary-container"></div>
<div class="bg-surface-container-lowest/80 backdrop-blur-2xl border border-white/10 p-10 rounded shadow-2xl flex flex-col gap-8 glow-cyan">
<!-- Header -->
<div class="space-y-2">
<div class="flex items-center gap-2 mb-2">
<div class="w-2 h-2 bg-secondary-container rounded-full animate-pulse"></div>
<span class="font-label-caps text-label-caps text-secondary-fixed">ENCRYPTION: AES-256 ACTIVE</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary-container tracking-widest uppercase">OPS_CENTER_LOGIN</h1>
<p class="font-label-caps text-label-caps text-on-surface-variant/60 tracking-wider">SECURE ADMINISTRATIVE ACCESS REQUIRED</p>
</div>

@if(session('error'))
    <div class="bg-error-container/20 text-error p-3 rounded text-xs font-label-caps text-center border border-error/30">
        {{ session('error') }}
    </div>
@endif

<!-- Form -->
<form method="POST" action="{{ route('login') }}" class="flex flex-col gap-6">
    @csrf
<div class="space-y-4">
<div class="group">
<label class="font-label-caps text-label-caps text-slate-400 mb-2 block uppercase">Admin ID</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-primary-container transition-colors">person</span>
<input type="email" name="email" class="w-full bg-surface-container-highest/50 border-b border-white/20 focus:border-primary-container focus:ring-0 text-on-surface pl-12 pr-4 py-4 font-headline-md transition-all outline-none" placeholder="admin@cybergear.com" value="{{ old('email') }}" required/>
</div>
@error('email')
    <div class="text-error text-[10px] font-label-caps mt-1">{{ $message }}</div>
@enderror
</div>
<div class="group">
<label class="font-label-caps text-label-caps text-slate-400 mb-2 block uppercase">Security Key</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-primary-container transition-colors">lock</span>
<input type="password" name="password" class="w-full bg-surface-container-highest/50 border-b border-white/20 focus:border-primary-container focus:ring-0 text-on-surface pl-12 pr-4 py-4 font-headline-md transition-all outline-none" placeholder="••••••••••••" required/>
</div>
@error('password')
    <div class="text-error text-[10px] font-label-caps mt-1">{{ $message }}</div>
@enderror
</div>
</div>
<!-- Visual Indicators -->
<div class="grid grid-cols-2 gap-4">
<div class="bg-white/5 p-3 flex flex-col gap-1 border-l-2 border-primary-container">
<span class="font-label-caps text-[8px] text-slate-500 uppercase">System Integrity</span>
<span class="font-label-caps text-[10px] text-primary-container">99.9% SECURE</span>
</div>
<div class="bg-white/5 p-3 flex flex-col gap-1 border-l-2 border-secondary-fixed">
<span class="font-label-caps text-[8px] text-slate-500 uppercase">Location ID</span>
<span class="font-label-caps text-[10px] text-secondary-fixed">TERMINAL_04</span>
</div>
</div>
<button type="submit" class="bg-primary-container hover:bg-primary-fixed text-on-primary-fixed font-headline-md py-5 rounded-sm transition-all duration-300 transform active:scale-[0.98] glow-cyan-strong uppercase tracking-widest flex items-center justify-center gap-3">
<span class="material-symbols-outlined">verified_user</span>
                        INITIALIZE ACCESS
                    </button>
</form>
<div class="flex justify-between items-center text-slate-600 font-label-caps text-[10px]">
<a class="hover:text-primary-container transition-colors" href="#">FORGOT KEY?</a>
<a class="hover:text-primary-container transition-colors" href="#">IP WHITELISTING</a>
</div>
</div>
<!-- Terminal Decors -->
<div class="mt-8 px-4 flex justify-between font-label-caps text-[10px] text-slate-500 opacity-50">
<div class="flex gap-4">
<span>LAT: 40.7128° N</span>
<span>LNG: 74.0060° W</span>
</div>
<div class="animate-pulse">BOOT_SEQUENCE_OK</div>
</div>
</div>
</main>
<!-- Footer (Shell Implementation) -->
<footer class="bg-[#0B0E14] text-[#00F0FF] font-['Space_Grotesk'] text-[10px] tracking-[0.2em] uppercase py-6 border-t border-white/5 flex flex-col md:flex-row justify-between items-center px-12 gap-4 z-50">
<div class="text-xs font-bold text-slate-500">
            © 2024 NEXUS OPS CENTER. ENCRYPTION ACTIVE.
        </div>
<div class="flex gap-8">
<a class="text-slate-600 hover:text-[#00F0FF] transition-colors" href="#">Security Policy</a>
<a class="text-slate-600 hover:text-[#00F0FF] transition-colors" href="#">Terminal Access</a>
<a class="text-slate-600 hover:text-[#00F0FF] transition-colors" href="#">Support</a>
</div>
</footer>
</body></html>