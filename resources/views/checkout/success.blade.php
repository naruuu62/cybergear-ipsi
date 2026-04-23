{{-- resources/views/checkout/success.blade.php --}}
@extends('layouts.app')

@section('title', 'CYBERGEAR | ORDER CONFIRMED')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.success-page {
    min-height: 100vh;
    background: #10131a;
    color: #e1e2eb;
    font-family: 'Inter', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 24px;
}

.success-card {
    background: rgba(11,14,20,0.9);
    backdrop-filter: blur(16px);
    border: 1px solid rgba(47,248,1,0.2);
    box-shadow: 0 0 60px rgba(0,240,255,0.08), inset 0 0 60px rgba(47,248,1,0.02);
    max-width: 560px;
    width: 100%;
    padding: 52px 44px;
    text-align: center;
    animation: fadeUp 0.5s ease both;
}
@keyframes fadeUp {
    from { opacity:0; transform:translateY(24px); }
    to   { opacity:1; transform:translateY(0); }
}

.success-icon-wrap {
    width: 88px; height: 88px;
    border-radius: 50%;
    border: 1px solid rgba(47,248,1,0.4);
    background: rgba(47,248,1,0.07);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 28px;
    animation: pulse-ring 2s ease infinite;
}
@keyframes pulse-ring {
    0%,100% { box-shadow: 0 0 0 0 rgba(47,248,1,0.3); }
    50%      { box-shadow: 0 0 0 14px rgba(47,248,1,0); }
}
.success-icon {
    font-size: 44px;
    color: #2ff801;
    font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 48;
}

.success-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 30px;
    font-weight: 700;
    letter-spacing: -.01em;
    text-transform: uppercase;
    color: #e1e2eb;
    margin-bottom: 10px;
}
.success-subtitle {
    font-size: 14px;
    color: #849495;
    line-height: 1.6;
    margin-bottom: 32px;
}

/* Order ID box */
.order-id-box {
    background: #0b0e14;
    border: 1px solid rgba(255,255,255,0.08);
    padding: 20px 24px;
    margin-bottom: 28px;
}
.order-id-label {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: #3b494b;
    display: block;
    margin-bottom: 8px;
}
.order-id-value {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: .4em;
    color: #00f0ff;
}

/* Items summary */
.items-summary {
    border: 1px solid rgba(255,255,255,0.06);
    margin-bottom: 28px;
    text-align: left;
}
.items-summary-header {
    padding: 10px 16px;
    background: rgba(255,255,255,0.03);
    border-bottom: 1px solid rgba(255,255,255,0.06);
    font-family: 'Space Grotesk', sans-serif;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: #849495;
}
.item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 16px;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    font-size: 12px;
}
.item-row:last-child { border-bottom: none; }
.item-row-name {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: #e1e2eb;
    flex: 1;
    margin-right: 12px;
}
.item-row-qty {
    color: #849495;
    font-size: 11px;
    margin-right: 16px;
}
.item-row-price {
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 700;
    color: #00f0ff;
    font-size: 13px;
}
.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    background: rgba(0,240,255,0.04);
    border-top: 1px solid rgba(0,240,255,0.15);
}
.total-row-label {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #e1e2eb;
}
.total-row-value {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: #00f0ff;
}

/* Buttons */
.btn-group {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    justify-content: center;
}
.btn-primary {
    padding: 14px 28px;
    background: #00f0ff;
    color: #002022;
    border: none;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .2em;
    text-transform: uppercase;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: filter 0.2s, box-shadow 0.2s;
    box-shadow: 0 0 20px rgba(0,240,255,0.3);
}
.btn-primary:hover { filter: brightness(1.1); box-shadow: 0 0 32px rgba(0,240,255,0.5); }
.btn-secondary {
    padding: 14px 28px;
    background: transparent;
    border: 1px solid rgba(255,255,255,0.12);
    color: #e1e2eb;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .2em;
    text-transform: uppercase;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.2s, border-color 0.2s;
}
.btn-secondary:hover { background: rgba(255,255,255,0.04); border-color: rgba(255,255,255,0.2); }
.btn-primary .material-symbols-outlined,
.btn-secondary .material-symbols-outlined {
    font-size: 16px;
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}
</style>
@endpush

@section('content')
<div class="success-page">
    <div class="success-card">

        {{-- Icon --}}
        <div class="success-icon-wrap">
            <span class="material-symbols-outlined success-icon">check_circle</span>
        </div>

        {{-- Judul --}}
        <h1 class="success-title">Transmission Successful</h1>
        <p class="success-subtitle">
            Pesananmu sedang disiapkan untuk deployment segera.<br>
            Kami akan menghubungimu melalui telepon yang terdaftar.
        </p>

        {{-- Order ID --}}
        <div class="order-id-box">
            <span class="order-id-label">OPERATIONAL ORDER ID</span>
            <div class="order-id-value">{{ $pesanan->IDpesanan }}</div>
        </div>

        {{-- Ringkasan item --}}
        <div class="items-summary">
            <div class="items-summary-header">ITEM YANG DIPESAN</div>
            @foreach($pesanan->items as $item)
            <div class="item-row">
                <span class="item-row-name">{{ strtoupper($item->nama_produk) }}</span>
                <span class="item-row-qty">×{{ $item->jumlah }}</span>
                <span class="item-row-price">
                    Rp {{ number_format($item->subtotal_item, 0, ',', '.') }}
                </span>
            </div>
            @endforeach
            <div class="total-row">
                <span class="total-row-label">TOTAL</span>
                <span class="total-row-value">
                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- CTA Buttons --}}
        <div class="btn-group">
            <a href="{{ route('cart.index') }}" class="btn-primary">
                <span class="material-symbols-outlined">local_shipping</span>
                TRACK DEPLOYMENT
            </a>
            <a href="{{ route('cart.index') }}" class="btn-secondary">
                <span class="material-symbols-outlined">storefront</span>
                BACK TO HANGAR
            </a>
        </div>

    </div>
</div>
@endsection