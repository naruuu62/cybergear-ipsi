{{-- resources/views/cart/index.blade.php --}}
@extends('layouts.app')

@section('title', 'CYBERGEAR | CART')

@push('styles')
{{-- Load Google Fonts + Material Symbols — taruh ini juga di layouts/app.blade.php
     supaya icon dan font muncul di semua halaman --}}
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

<style>
/* ── Reset & Base ───────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.cart-page {
    min-height: 100vh;
    background: #10131a;
    color: #e1e2eb;
    font-family: 'Inter', sans-serif;
    padding: 120px 24px 80px;
}

/* ── Layout ─────────────────────────────────────────────── */
.cart-layout {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    gap: 24px;
    align-items: flex-start;
}
.cart-left  { flex: 1; min-width: 0; }
.cart-right { width: 380px; flex-shrink: 0; }

/* ── Page header ────────────────────────────────────────── */
.cart-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding-bottom: 16px;
    margin-bottom: 28px;
}
.cart-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(32px, 5vw, 48px);
    font-weight: 700;
    color: #00f0ff;
    letter-spacing: -0.02em;
    line-height: 1;
}
.cart-count {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #849495;
}

/* ── Flash alerts ───────────────────────────────────────── */
.alert {
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.alert-success {
    border-left: 3px solid #2ff801;
    background: rgba(47,248,1,0.07);
    color: #d7ffc5;
}
.alert-error {
    border-left: 3px solid #ffb4ab;
    background: rgba(255,180,171,0.07);
    color: #ffb4ab;
}

/* ── Glass panel ────────────────────────────────────────── */
.glass {
    background: rgba(11,14,20,0.85);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.08);
}

/* ── Cart items list ────────────────────────────────────── */
.items-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* ── Single cart item ───────────────────────────────────── */
.cart-item {
    padding: 20px;
    display: flex;
    gap: 20px;
    align-items: center;
    transition: border-color 0.25s;
}
.cart-item:hover { border-color: rgba(0,240,255,0.25); }

.item-thumb {
    width: 120px;
    height: 120px;
    background: #0b0e14;
    flex-shrink: 0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.item-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.cart-item:hover .item-thumb img { transform: scale(1.08); }
.thumb-placeholder {
    color: #3b494b;
    font-size: 36px;
    font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 48;
}

.item-body { flex: 1; min-width: 0; }

.item-sku {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: #2ff801;
    margin-bottom: 5px;
}

.item-name {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 17px;
    font-weight: 600;
    color: #e1e2eb;
    margin-bottom: 10px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.item-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 16px;
}
.tag {
    padding: 3px 8px;
    background: #272a31;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #849495;
}
.tag-warn { color: #ffb4ab; background: rgba(255,180,171,0.08); }

.item-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.item-price {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #00f0ff;
    white-space: nowrap;
    align-self: flex-start;
    flex-shrink: 0;
}

/* ── Qty stepper ────────────────────────────────────────── */
.qty-wrap {
    display: flex;
    align-items: center;
    border: 1px solid rgba(255,255,255,0.1);
    background: #10131a;
}
.qty-btn {
    width: 38px;
    height: 38px;
    background: transparent;
    border: none;
    color: #849495;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s, color 0.2s;
    font-size: 0; /* hide text fallback */
}
.qty-btn:hover { background: rgba(255,255,255,0.05); color: #e1e2eb; }
.qty-btn .material-symbols-outlined {
    font-size: 18px;
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}
.qty-value {
    width: 44px;
    text-align: center;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 600;
    color: #e1e2eb;
}

/* ── Remove button ──────────────────────────────────────── */
.btn-remove {
    background: transparent;
    border: none;
    color: #ffb4ab;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 0;
    transition: opacity 0.2s;
}
.btn-remove:hover { opacity: 0.65; }
.btn-remove .material-symbols-outlined {
    font-size: 14px;
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}

/* ── Clear all ──────────────────────────────────────────── */
.clear-row {
    margin-top: 16px;
    display: flex;
    justify-content: flex-end;
}

/* ── Tactical alert ─────────────────────────────────────── */
.tactical-alert {
    margin-top: 24px;
    border-left: 3px solid #2ff801;
    background: rgba(47,248,1,0.05);
    padding: 14px 16px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.tactical-icon {
    color: #2ff801;
    font-size: 22px;
    animation: pulse 2s infinite;
    font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    flex-shrink: 0;
    margin-top: 1px;
}
.tactical-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #2ff801;
    margin-bottom: 4px;
}
.tactical-text {
    font-size: 13px;
    color: #e1e2eb;
    opacity: .8;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50%       { opacity: .35; }
}

/* ── Empty state ────────────────────────────────────────── */
.empty-state {
    padding: 80px 24px;
    text-align: center;
}
.empty-icon {
    font-size: 64px;
    color: #3b494b;
    font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 48;
    margin-bottom: 16px;
}
.empty-text {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    color: #849495;
    margin-bottom: 28px;
}
.btn-browse {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 28px;
    border: 1px solid #00f0ff;
    color: #00f0ff;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .25em;
    text-transform: uppercase;
    text-decoration: none;
    background: transparent;
    transition: background 0.2s;
}
.btn-browse:hover { background: rgba(0,240,255,0.08); }
.btn-browse .material-symbols-outlined {
    font-size: 16px;
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}

/* ── Order summary panel ────────────────────────────────── */
.summary-panel {
    padding: 32px;
    position: sticky;
    top: 100px;
}
.summary-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 18px;
    font-weight: 600;
    color: #e1e2eb;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 28px;
}
.summary-title-line {
    flex: 1;
    height: 1px;
    background: rgba(255,255,255,0.08);
}

.summary-rows {
    display: flex;
    flex-direction: column;
    gap: 14px;
    font-size: 13px;
    margin-bottom: 20px;
}
.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.summary-label {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #849495;
}
.summary-value {
    font-weight: 500;
    color: #e1e2eb;
}
.summary-divider {
    height: 1px;
    background: rgba(255,255,255,0.08);
    margin: 6px 0;
}
.summary-total-label {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: #00dbe9;
}
.summary-total-value {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 32px;
    font-weight: 700;
    color: #00f0ff;
    line-height: 1;
}

/* ── Promo input ────────────────────────────────────────── */
.promo-wrap {
    position: relative;
    margin-bottom: 20px;
}
.promo-input {
    width: 100%;
    background: transparent;
    border: none;
    border-bottom: 1px solid rgba(255,255,255,0.18);
    color: #e1e2eb;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .2em;
    text-transform: uppercase;
    padding: 10px 60px 10px 0;
    outline: none;
    transition: border-color 0.2s;
}
.promo-input:focus { border-color: #00f0ff; }
.promo-input::placeholder { color: #3b494b; }
.promo-apply {
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #00f0ff;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .15em;
    text-transform: uppercase;
    cursor: pointer;
    transition: opacity 0.2s;
}
.promo-apply:hover { opacity: .7; }

/* ── Checkout button ────────────────────────────────────── */
.btn-checkout {
    width: 100%;
    padding: 16px;
    background: #00f0ff;
    color: #002022;
    border: none;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .3em;
    text-transform: uppercase;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: box-shadow 0.25s, transform 0.15s;
}
.btn-checkout:hover {
    box-shadow: 0 0 30px rgba(0,240,255,0.4);
    transform: scale(1.02);
}
.btn-checkout:active { transform: scale(0.98); }
.btn-checkout:disabled {
    opacity: .4;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}
.btn-checkout .material-symbols-outlined {
    font-size: 18px;
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}

/* ── Payment icons ──────────────────────────────────────── */
.payment-icons {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
    opacity: .3;
}
.payment-icons .material-symbols-outlined {
    font-size: 24px;
    font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
}

.summary-footer {
    margin-top: 24px;
    border-top: 1px solid rgba(255,255,255,0.05);
    padding-top: 16px;
    text-align: center;
}
.summary-footer p {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .15em;
    text-transform: uppercase;
    color: #3b494b;
}
</style>
@endpush

@section('content')
<div class="cart-page">
    <div class="cart-layout">

        {{-- ════════════════════════════════════════
             KIRI: Daftar Item Keranjang
        ════════════════════════════════════════ --}}
        <div class="cart-left">

            {{-- Header --}}
            <div class="cart-header">
                <h1 class="cart-title">GEAR BAG</h1>
                <span class="cart-count">{{ $items->count() }} ITEMS DETECTED</span>
            </div>

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <span class="material-symbols-outlined" style="font-size:16px;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <span class="material-symbols-outlined" style="font-size:16px;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">warning</span>
                    {{ session('error') }}
                </div>
            @endif

            @if($items->isEmpty())
                {{-- Empty state --}}
                <div class="glass empty-state">
                    <div class="material-symbols-outlined empty-icon">shopping_cart</div>
                    <p class="empty-text">Keranjangmu masih kosong.</p>
                    <a href="{{ route('cart.index') }}" class="btn-browse">
                        <span class="material-symbols-outlined">arrow_back</span>
                        JELAJAHI PRODUK
                    </a>
                </div>

            @else
                {{-- Item list --}}
                <div class="items-list">
                    @foreach($items as $item)
                    <div class="glass cart-item" id="cart-item-{{ $item->id }}">

                        {{-- Thumbnail --}}
                        <div class="item-thumb">
                            @if($item->produk?->foto)
                                <img src="{{ asset('storage/' . $item->produk->foto) }}"
                                     alt="{{ $item->nama_produk }}">
                            @else
                                <span class="material-symbols-outlined thumb-placeholder">inventory_2</span>
                            @endif
                        </div>

                        {{-- Body --}}
                        <div class="item-body">
                            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px;">
                                <div style="min-width:0; flex:1;">
                                    <p class="item-sku">PRODUK // {{ $item->produkID }}</p>
                                    <h3 class="item-name">{{ strtoupper($item->nama_produk) }}</h3>
                                    <div class="item-tags">
                                        <span class="tag">STOK: {{ $item->produk?->stok ?? 0 }}</span>
                                        @if(($item->produk?->stok ?? 0) <= 5 && ($item->produk?->stok ?? 0) > 0)
                                            <span class="tag tag-warn">HAMPIR HABIS</span>
                                        @endif
                                        @if($item->produk?->kategori)
                                            <span class="tag">{{ strtoupper($item->produk->kategori) }}</span>
                                        @endif
                                    </div>
                                </div>
                                <span class="item-price">
                                    Rp {{ number_format($item->produk?->harga ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="item-footer">
                                {{-- Qty stepper --}}
                                <div class="qty-wrap">
                                    <button class="qty-btn"
                                            onclick="updateQty({{ $item->id }}, -1, {{ $item->jumlah }})"
                                            title="Kurangi">
                                        <span class="material-symbols-outlined">remove</span>
                                    </button>
                                    <span class="qty-value" id="qty-{{ $item->id }}">
                                        {{ str_pad($item->jumlah, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <button class="qty-btn"
                                            onclick="updateQty({{ $item->id }}, 1, {{ $item->jumlah }})"
                                            title="Tambah">
                                        <span class="material-symbols-outlined">add</span>
                                    </button>
                                </div>

                                {{-- Remove --}}
                                <form method="POST"
                                      action="{{ route('cart.destroy', $item->id) }}"
                                      onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-remove">
                                        <span class="material-symbols-outlined">delete</span>
                                        REMOVE_ITEM
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Clear all --}}
                <div class="clear-row">
                    <form method="POST" action="{{ route('cart.clear') }}"
                          onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-remove" style="font-size:9px;">
                            <span class="material-symbols-outlined">delete_sweep</span>
                            CLEAR ALL ITEMS
                        </button>
                    </form>
                </div>

                {{-- Tactical alert --}}
                <div class="tactical-alert">
                    <span class="material-symbols-outlined tactical-icon">bolt</span>
                    <div>
                        <p class="tactical-title">TACTICAL PRIORITY</p>
                        <p class="tactical-text">
                            Produk ini sedang diminati banyak orang. Segera amankan pesananmu!
                        </p>
                    </div>
                </div>
            @endif
        </div>

        {{-- ════════════════════════════════════════
             KANAN: Order Summary
        ════════════════════════════════════════ --}}
        <div class="cart-right">
            <div class="glass summary-panel">

                <h2 class="summary-title">
                    PRICE TOTAL
                    <span class="summary-title-line"></span>
                </h2>

                <div class="summary-rows">
                    <div class="summary-row">
                        <span class="summary-label">SUBTOTAL</span>
                        <span class="summary-value">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">ESTIMASI ONGKIR</span>
                        <span class="summary-value">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">TAX (COORDINATE BASED)</span>
                        <span class="summary-value">Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row" style="align-items:flex-end;">
                        <span class="summary-total-label">TOTAL_CREDITS</span>
                        <span class="summary-total-value">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Promo code --}}
                <div class="promo-wrap">
                    <input type="text" class="promo-input" placeholder="PROMO_CODE">
                    <button class="promo-apply">APPLY</button>
                </div>

                {{-- Checkout --}}
                @if($items->isEmpty())
                    <button class="btn-checkout" disabled>
                        KERANJANG KOSONG
                        <span class="material-symbols-outlined">remove_shopping_cart</span>
                    </button>
                @else
                    <form method="POST" action="{{ route('cart.checkout') }}">
                        @csrf
                        <button type="submit" class="btn-checkout">
                            CHECKOUT
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </form>
                @endif

                {{-- Payment icons --}}
                <div class="payment-icons">
                    <span class="material-symbols-outlined">credit_card</span>
                    <span class="material-symbols-outlined">account_balance_wallet</span>
                    <span class="material-symbols-outlined">currency_bitcoin</span>
                </div>

                <div class="summary-footer">
                    <p>ENCRYPTED TRANSACTION // 256-BIT AES</p>
                </div>

            </div>
        </div>

    </div>
    
</div>
{{-- ════════════════════════════════════════
     FOOTER CYBERGEAR
════════════════════════════════════════ --}}
<footer style="
    margin-top: 0px;
    padding: 40px 24px;
    border-top: 1px solid rgba(255,255,255,0.05);
    background: #0b0e14;
">

    <div style="
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 40px;
    ">

        {{-- BRAND --}}
        <div>
            <h2 style="
                font-family:'Space Grotesk';
                color:#00f0ff;
                font-size:18px;
                margin-bottom:10px;
            ">
                CYBERGEAR
            </h2>
            <p style="font-size:11px; color:#3b494b;">
                © 2026 CYBERGEAR PRECISION. ALL RIGHTS RESERVED.
            </p>
        </div>

        {{-- SUPPORT --}}
        <div>
            <p style="font-size:11px; letter-spacing:.2em; color:#849495; margin-bottom:10px;">
                SUPPORT
            </p>
            <ul style="list-style:none; font-size:12px; line-height:1.8; color:#e1e2eb;">
                <li>Privacy Policy</li>
                <li>Terms of Service</li>
                <li>Warranty</li>
            </ul>
        </div>

        {{-- STATUS --}}
        <div>
            <p style="font-size:11px; letter-spacing:.2em; color:#849495; margin-bottom:10px;">
                SYSTEM STATUS
            </p>
            <p style="font-size:12px; color:#e1e2eb;">
                🟢 Inventory Servers Online
            </p>
            <p style="font-size:12px; color:#e1e2eb;">
                🟢 Payment Gateways Online
            </p>
        </div>

    </div>

</footer>

@endsection

@push('scripts')
@push('scripts')
<script>
/* ── Toast notification ─────────────────────────────────── */
(function() {
    const style = document.createElement('style');
    style.textContent = `
        #cg-toast-wrap {
            position: fixed;
            bottom: 32px;
            right: 32px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }
        .cg-toast {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            background: #0b0e14;
            border: 1px solid rgba(0,240,255,0.35);
            border-left: 3px solid #00f0ff;
            color: #e1e2eb;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            min-width: 260px;
            max-width: 360px;
            pointer-events: auto;
            opacity: 0;
            transform: translateY(16px);
            transition: opacity .28s ease, transform .28s ease;
            box-shadow: 0 0 24px rgba(0,240,255,0.12);
        }
        .cg-toast.show {
            opacity: 1;
            transform: translateY(0);
        }
        .cg-toast.hide {
            opacity: 0;
            transform: translateY(8px);
        }
        .cg-toast-icon {
            font-size: 18px;
            color: #00f0ff;
            flex-shrink: 0;
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .cg-toast-body { display: flex; flex-direction: column; gap: 2px; }
        .cg-toast-title { color: #00f0ff; font-size: 10px; letter-spacing: .2em; }
        .cg-toast-msg { color: #e1e2eb; font-size: 12px; font-weight: 500; letter-spacing: .04em; text-transform: none; }
        .cg-toast-bar {
            position: absolute;
            bottom: 0; left: 0;
            height: 2px;
            background: #00f0ff;
            width: 100%;
            transform-origin: left;
            animation: cg-bar 2.6s linear forwards;
        }
        @keyframes cg-bar { from { scaleX: 1; } to { transform: scaleX(0); } }
    `;
    document.head.appendChild(style);

    const wrap = document.createElement('div');
    wrap.id = 'cg-toast-wrap';
    document.body.appendChild(wrap);

    window.showToast = function(title, msg, type = 'success') {
        const t = document.createElement('div');
        t.className = 'cg-toast';
        t.style.position = 'relative';
        t.style.overflow = 'hidden';

        const iconName = type === 'error' ? 'warning' : 'check_circle';
        const iconColor = type === 'error' ? '#ffb4ab' : '#00f0ff';
        const borderColor = type === 'error' ? '#ffb4ab' : '#00f0ff';
        const glowColor = type === 'error' ? 'rgba(255,180,171,0.12)' : 'rgba(0,240,255,0.12)';

        if (type === 'error') {
            t.style.borderLeftColor = borderColor;
            t.style.borderColor = 'rgba(255,180,171,0.35)';
            t.style.boxShadow = `0 0 24px ${glowColor}`;
        }

        t.innerHTML = `
            <span class="material-symbols-outlined cg-toast-icon" style="color:${iconColor}">${iconName}</span>
            <div class="cg-toast-body">
                <span class="cg-toast-title">${title}</span>
                <span class="cg-toast-msg">${msg}</span>
            </div>
            <div class="cg-toast-bar" style="background:${borderColor}"></div>
        `;

        wrap.appendChild(t);
        requestAnimationFrame(() => { requestAnimationFrame(() => t.classList.add('show')); });

        setTimeout(() => {
            t.classList.add('hide');
            setTimeout(() => t.remove(), 350);
        }, 2600);
    };
})();

/* ── Update quantity ────────────────────────────────────── */
async function updateQty(itemId, delta, currentQty) {
    const newQty = currentQty + delta;
    if (newQty < 1) return;

    try {
        const res = await fetch(`/cart/${itemId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ jumlah: newQty }),
        });

        const data = await res.json();

        if (data.success) {
            document.getElementById(`qty-${itemId}`).textContent =
                String(newQty).padStart(2, '0');

            const item = document.getElementById(`cart-item-${itemId}`);
            const [minusBtn, plusBtn] = item.querySelectorAll('.qty-btn');
            minusBtn.setAttribute('onclick', `updateQty(${itemId}, -1, ${newQty})`);
            plusBtn.setAttribute('onclick',  `updateQty(${itemId},  1, ${newQty})`);

            if (delta > 0) {
                showToast('ITEM UPDATED', `Jumlah produk berhasil ditambahkan → ${newQty}`);
            } else {
                showToast('ITEM UPDATED', `Jumlah produk dikurangi → ${newQty}`);
            }

            // Reload setelah toast muncul sebentar biar total update
            setTimeout(() => window.location.reload(), 1800);
        } else {
            showToast('ERROR', data.message ?? 'Gagal update jumlah, coba lagi.', 'error');
        }
    } catch (err) {
        console.error(err);
        showToast('CONNECTION ERROR', 'Gagal terhubung ke server.', 'error');
    }
}
</script>
@endpush