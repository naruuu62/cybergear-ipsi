<style>
    /* ════════════════════════════════
   CYBERGEAR NAVBAR
════════════════════════════════ */
.cg-navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: rgba(11,14,20,0.85);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(0,240,255,0.08);
    z-index: 999;
}

/* INNER */
.cg-nav-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 14px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* LOGO */
.cg-logo {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: #00f0ff;
    text-decoration: none;
    letter-spacing: .05em;
}

/* MENU */
.cg-menu {
    display: flex;
    gap: 28px;
}

.cg-menu a {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: #849495;
    text-decoration: none;
    transition: all 0.2s ease;
}

.cg-menu a:hover {
    color: #00f0ff;
}

/* RIGHT SIDE */
.cg-actions {
    display: flex;
    align-items: center;
    gap: 14px;
}

/* SEARCH */
.cg-search input {
    background: #0b0e14;
    border: 1px solid rgba(255,255,255,0.08);
    padding: 6px 10px;
    color: #e1e2eb;
    font-size: 11px;
    font-family: 'Space Grotesk', sans-serif;
    outline: none;
    width: 140px;
    transition: all 0.2s ease;
}

.cg-search input:focus {
    border-color: #00f0ff;
    box-shadow: 0 0 10px rgba(0,240,255,0.3);
}

/* ICON */
.cg-icon {
    color: #849495;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}

.cg-icon:hover {
    color: #00f0ff;
}

/* USER */
.cg-user {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    letter-spacing: .15em;
    text-transform: uppercase;
    color: #00f0ff;
}

/* ════════════════════════════════
   RESPONSIVE
════════════════════════════════ */
@media (max-width: 900px) {

    .cg-menu {
        display: none;
    }

    .cg-search input {
        width: 90px;
    }
}
</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    @stack('styles')
</head>

<body>


    <header class="cg-navbar">

        <div class="cg-nav-inner">

            {{-- LOGO --}}
            <a href="{{ route('cart.index') }}" class="cg-logo">
                CYBERGEAR
            </a>

            {{-- MENU --}}
            <nav class="cg-menu">
                <a href="#">GEAR</a>
                <a href="#">COMPONENTS</a>
                <a href="#">LAPTOPS</a>
                <a href="#">DESKTOPS</a>
            </nav>

            {{-- RIGHT --}}
            <div class="cg-actions">

                <div class="cg-search">
                    <input type="text" placeholder="SEARCH SYSTEM..." />
                </div>

                <a href="{{ route('cart.index') }}" class="cg-icon">🛒</a>
                <span class="cg-icon">🔔</span>

                <div class="cg-user">
                    {{ Auth::user()->name ?? 'GUEST' }}
                </div>

            </div>

        </div>

    </header>

    <main>
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>