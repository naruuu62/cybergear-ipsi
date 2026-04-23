{{-- resources/views/checkout/index.blade.php --}}
@extends('layouts.app')

@section('title', 'CYBERGEAR | CHECKOUT')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.checkout-page {
    min-height: 100vh;
    background: #10131a;
    color: #e1e2eb;
    font-family: 'Inter', sans-serif;
    padding: 100px 24px 80px;
}

/* ── Layout grid ─────────────────────────────────────── */
.checkout-grid {
    max-width: 1280px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 24px;
    align-items: start;
}
@media (max-width: 960px) {
    .checkout-grid { grid-template-columns: 1fr; }
    .sidebar { position: static !important; }
}

/* ── Breadcrumb ─────────────────────────────────────── */
.breadcrumb {
    max-width: 1280px;
    margin: 0 auto 36px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #849495;
}
.breadcrumb .active { color: #00f0ff; }
.breadcrumb .material-symbols-outlined {
    font-size: 14px;
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}

/* ── Glass panel ─────────────────────────────────────── */
.glass {
    background: rgba(11,14,20,0.85);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.08);
    box-shadow: 0 0 20px rgba(0,240,255,0.06);
}

/* ── Section card ────────────────────────────────────── */
.section-card {
    padding: 32px;
    margin-bottom: 20px;
}
.section-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 28px;
}
.section-accent {
    width: 3px;
    height: 36px;
    background: #00f0ff;
    flex-shrink: 0;
}
.section-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: .05em;
    text-transform: uppercase;
    color: #e1e2eb;
}

/* ── Form grid ──────────────────────────────────────── */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.form-grid .full { grid-column: 1 / -1; }
.form-grid .half-pair {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-grid .half-pair { grid-template-columns: 1fr 1fr; }
}

.form-group { display: flex; flex-direction: column; gap: 8px; }

.form-label {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: #3b494b;
}

.form-input {
    width: 100%;
    background: #0b0e14;
    border: none;
    border-bottom: 2px solid rgba(255,255,255,0.06);
    color: #e1e2eb;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 15px;
    font-weight: 500;
    padding: 12px 14px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.form-input::placeholder { color: #3b494b; font-weight: 400; font-size: 13px; }
.form-input:focus {
    border-bottom-color: #00f0ff;
    box-shadow: 0 4px 16px -4px rgba(0,240,255,0.25);
}
.form-input.error { border-bottom-color: #ffb4ab; }

.field-error {
    font-size: 11px;
    color: #ffb4ab;
    font-family: 'Space Grotesk', sans-serif;
    letter-spacing: .05em;
}

/* ── Payment method cards ────────────────────────────── */
.payment-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 28px;
}
.payment-card {
    position: relative;
    padding: 20px 12px;
    border: 1px solid rgba(255,255,255,0.08);
    background: rgba(11,14,20,0.6);
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    transition: border-color 0.2s, background 0.2s;
}
.payment-card:hover { border-color: rgba(0,240,255,0.3); }
.payment-card input[type="radio"] { display: none; }
.payment-card.selected {
    border-color: #00f0ff;
    background: rgba(0,240,255,0.05);
}
.payment-card.selected .payment-dot { display: flex; }
.payment-dot {
    display: none;
    position: absolute;
    top: 8px; right: 8px;
    width: 16px; height: 16px;
    border-radius: 50%;
    border: 1px solid #00f0ff;
    align-items: center;
    justify-content: center;
}
.payment-dot::after {
    content: '';
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #00f0ff;
}
.payment-icon {
    font-size: 32px;
    color: #849495;
    font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 48;
    transition: color 0.2s;
}
.payment-card.selected .payment-icon,
.payment-card:hover .payment-icon { color: #00f0ff; }
.payment-label {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #849495;
    transition: color 0.2s;
}
.payment-card.selected .payment-label,
.payment-card:hover .payment-label { color: #e1e2eb; }

/* Card number input with icon */
.input-icon-wrap { position: relative; }
.input-icon-wrap .form-input { padding-right: 48px; }
.input-icon {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #3b494b;
    font-size: 20px;
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    pointer-events: none;
}

/* ── Sidebar ─────────────────────────────────────────── */
.sidebar {
    position: sticky;
    top: 90px;
}
.summary-panel {
    padding: 28px;
    margin-bottom: 14px;
}
.summary-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: #e1e2eb;
    margin-bottom: 24px;
}

/* Order item in sidebar */
.order-item {
    display: flex;
    gap: 14px;
    margin-bottom: 20px;
}
.order-thumb {
    width: 72px;
    height: 72px;
    background: #1d2026;
    border: 1px solid rgba(255,255,255,0.06);
    overflow: hidden;
    flex-shrink: 0;
}
.order-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: grayscale(1);
    transition: filter 0.4s;
}
.order-thumb img:hover { filter: grayscale(0); }
.order-thumb .no-img {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #272a31;
    font-size: 24px;
    font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
}
.order-info { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
.order-name {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: #e1e2eb;
    line-height: 1.4;
}
.order-meta {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
}
.order-qty {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #849495;
}
.order-price {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #00f0ff;
}

.summary-divider {
    height: 1px;
    background: rgba(255,255,255,0.08);
    margin: 16px 0;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    font-size: 12px;
}
.summary-row-label {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #849495;
}
.summary-row-value { color: #e1e2eb; font-weight: 500; }
.summary-row-free  { color: #2ff801; font-weight: 700; }

.summary-total {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-top: 4px;
}
.summary-total-label {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: #e1e2eb;
}
.summary-total-value {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 28px;
    font-weight: 700;
    color: #00f0ff;
    line-height: 1;
}

/* ── Promo input ─────────────────────────────────────── */
.promo-wrap {
    display: flex;
    gap: 0;
    border: 1px solid rgba(255,255,255,0.08);
    margin-bottom: 16px;
}
.promo-input {
    flex: 1;
    background: #0b0e14;
    border: none;
    color: #e1e2eb;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .2em;
    text-transform: uppercase;
    padding: 12px 14px;
    outline: none;
}
.promo-input::placeholder { color: #3b494b; }
.promo-btn {
    background: #272a31;
    border: none;
    color: #849495;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    padding: 12px 16px;
    cursor: pointer;
    transition: color 0.2s, background 0.2s;
    white-space: nowrap;
}
.promo-btn:hover { color: #00f0ff; background: #1d2026; }

/* ── Execute button ──────────────────────────────────── */
.btn-execute {
    width: 100%;
    padding: 16px;
    background: #00f0ff;
    color: #002022;
    border: none;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .25em;
    text-transform: uppercase;
    cursor: pointer;
    transition: box-shadow 0.25s, transform 0.15s, filter 0.2s;
    box-shadow: 0 0 20px rgba(0,240,255,0.3);
}
.btn-execute:hover {
    filter: brightness(1.1);
    box-shadow: 0 0 35px rgba(0,240,255,0.5);
    transform: scale(1.01);
}
.btn-execute:active { transform: scale(0.98); }

.agree-text {
    margin-top: 10px;
    text-align: center;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 9px;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #3b494b;
}

/* ── Flash ───────────────────────────────────────────── */
.alert {
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 10px;
    max-width: 1280px;
    margin-left: auto;
    margin-right: auto;
}
.alert-error {
    border-left: 3px solid #ffb4ab;
    background: rgba(255,180,171,0.07);
    color: #ffb4ab;
}
.alert .material-symbols-outlined {
    font-size: 16px;
    font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    flex-shrink: 0;
}
</style>
@endpush

@section('content')
<div class="checkout-page">

    @if(session('error'))
        <div class="alert alert-error">
            <span class="material-symbols-outlined">warning</span>
            {{ session('error') }}
        </div>
    @endif

    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('cart.index') }}" style="color:#849495;text-decoration:none;">Cart</a>
        <span class="material-symbols-outlined">chevron_right</span>
        <span class="active">Checkout</span>
        <span class="material-symbols-outlined">chevron_right</span>
        <span>Review</span>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
    @csrf

    <div class="checkout-grid">

        {{-- ══════════════════════════════════════════
             KIRI: Form
        ══════════════════════════════════════════ --}}
        <div>

            {{-- Section 1: Shipping ──────────────── --}}
            <div class="glass section-card">
                <div class="section-header">
                    <div class="section-accent"></div>
                    <h2 class="section-title">01. Shipping Information</h2>
                </div>

                <div class="form-grid">
                    {{-- Nama --}}
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="shipping_nama" class="form-input {{ $errors->has('shipping_nama') ? 'error' : '' }}"
                               placeholder="NAMA LENGKAP"
                               value="{{ old('shipping_nama', $user->name ?? '') }}">
                        @error('shipping_nama')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="shipping_telepon" class="form-input {{ $errors->has('shipping_telepon') ? 'error' : '' }}"
                               placeholder="08XXXXXXXXXX"
                               value="{{ old('shipping_telepon', $user->notelepon ?? '') }}">
                        @error('shipping_telepon')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group full">
                        <label class="form-label">Alamat Pengiriman</label>
                        <input type="text" name="shipping_alamat" class="form-input {{ $errors->has('shipping_alamat') ? 'error' : '' }}"
                               placeholder="JL. NEON BOULEVARD NO. 77, RT/RW"
                               value="{{ old('shipping_alamat') }}">
                        @error('shipping_alamat')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Kota --}}
                    <div class="form-group">
                        <label class="form-label">Kota</label>
                        <input type="text" name="shipping_kota" class="form-input {{ $errors->has('shipping_kota') ? 'error' : '' }}"
                               placeholder="SURABAYA"
                               value="{{ old('shipping_kota') }}">
                        @error('shipping_kota')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Provinsi + Kodepos --}}
                    <div class="half-pair">
                        <div class="form-group">
                            <label class="form-label">Provinsi</label>
                            <input type="text" name="shipping_provinsi" class="form-input {{ $errors->has('shipping_provinsi') ? 'error' : '' }}"
                                   placeholder="JAWA TIMUR"
                                   value="{{ old('shipping_provinsi') }}">
                            @error('shipping_provinsi')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="shipping_kodepos" class="form-input {{ $errors->has('shipping_kodepos') ? 'error' : '' }}"
                                   placeholder="60132"
                                   value="{{ old('shipping_kodepos') }}">
                            @error('shipping_kodepos')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 2: Payment ──────────────── --}}
            <div class="glass section-card">
                <div class="section-header">
                    <div class="section-accent"></div>
                    <h2 class="section-title">02. Payment Protocol</h2>
                </div>

                {{-- Payment method cards --}}
                <div class="payment-cards">
                    <label class="payment-card {{ old('payment_method', 'credit_card') === 'credit_card' ? 'selected' : '' }}"
                           onclick="selectPayment(this, 'credit_card')">
                        <input type="radio" name="payment_method" value="credit_card"
                               {{ old('payment_method', 'credit_card') === 'credit_card' ? 'checked' : '' }}>
                        <div class="payment-dot"></div>
                        <span class="material-symbols-outlined payment-icon">credit_card</span>
                        <span class="payment-label">CREDIT CARD</span>
                    </label>

                    <label class="payment-card {{ old('payment_method') === 'crypto' ? 'selected' : '' }}"
                           onclick="selectPayment(this, 'crypto')">
                        <input type="radio" name="payment_method" value="crypto"
                               {{ old('payment_method') === 'crypto' ? 'checked' : '' }}>
                        <div class="payment-dot"></div>
                        <span class="material-symbols-outlined payment-icon">currency_bitcoin</span>
                        <span class="payment-label">CRYPTO</span>
                    </label>

                    <label class="payment-card {{ old('payment_method') === 'wallet' ? 'selected' : '' }}"
                           onclick="selectPayment(this, 'wallet')">
                        <input type="radio" name="payment_method" value="wallet"
                               {{ old('payment_method') === 'wallet' ? 'checked' : '' }}>
                        <div class="payment-dot"></div>
                        <span class="material-symbols-outlined payment-icon">account_balance_wallet</span>
                        <span class="payment-label">WALLET</span>
                    </label>
                </div>

                {{-- Card detail fields --}}
                <div id="card-fields" style="{{ old('payment_method', 'credit_card') !== 'credit_card' ? 'display:none' : '' }}">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Card Number</label>
                            <div class="input-icon-wrap">
                                <input type="text" class="form-input" placeholder="**** **** **** 8842"
                                       maxlength="19" oninput="formatCard(this)">
                                <span class="material-symbols-outlined input-icon">lock</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Expiry Date</label>
                            <input type="text" class="form-input" placeholder="MM/YY"
                                   maxlength="5" oninput="formatExpiry(this)">
                        </div>
                        <div class="form-group">
                            <label class="form-label">CVV / CVC</label>
                            <input type="password" class="form-input" placeholder="•••" maxlength="4">
                        </div>
                    </div>
                </div>

                <div id="crypto-info" style="display:none; padding:16px; background:rgba(0,240,255,0.04); border:1px solid rgba(0,240,255,0.15);">
                    <p style="font-family:'Space Grotesk',sans-serif;font-size:12px;color:#849495;letter-spacing:.05em;">
                        Wallet address akan ditampilkan setelah order dikonfirmasi. Kami mendukung BTC, ETH, dan USDT.
                    </p>
                </div>

                <div id="wallet-info" style="display:none; padding:16px; background:rgba(47,248,1,0.04); border:1px solid rgba(47,248,1,0.15);">
                    <p style="font-family:'Space Grotesk',sans-serif;font-size:12px;color:#849495;letter-spacing:.05em;">
                        Anda akan diarahkan ke aplikasi e-wallet setelah order dikonfirmasi.
                    </p>
                </div>
            </div>

        </div>

        {{-- ══════════════════════════════════════════
             KANAN: Sidebar order summary
        ══════════════════════════════════════════ --}}
        <div class="sidebar">

            {{-- Order summary --}}
            <div class="glass summary-panel">
                <h2 class="summary-title">Order Summary</h2>

                {{-- Item list --}}
                @foreach($items as $item)
                <div class="order-item">
                    <div class="order-thumb">
                        @if($item->produk?->foto)
                            <img src="{{ asset('storage/' . $item->produk->foto) }}"
                                 alt="{{ $item->nama_produk }}">
                        @else
                            <div class="no-img">
                                <span class="material-symbols-outlined">inventory_2</span>
                            </div>
                        @endif
                    </div>
                    <div class="order-info">
                        <p class="order-name">{{ strtoupper($item->nama_produk) }}</p>
                        <div class="order-meta">
                            <span class="order-qty">QTY: {{ $item->jumlah }}</span>
                            <span class="order-price">
                                Rp {{ number_format(($item->produk?->harga ?? 0) * $item->jumlah, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach

                <div class="summary-divider"></div>

                <div class="summary-row">
                    <span class="summary-row-label">Subtotal</span>
                    <span class="summary-row-value">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-row-label">Ongkos Kirim</span>
                    <span class="summary-row-value">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-row-label">Pajak (7%)</span>
                    <span class="summary-row-value">Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                    <span class="summary-total-label">Total</span>
                    <span class="summary-total-value">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Promo code --}}
            <div class="promo-wrap glass">
                <input type="text" name="promo_code" class="promo-input"
                       placeholder="PROMO CODE"
                       value="{{ old('promo_code') }}">
                <button type="button" class="promo-btn">APPLY</button>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-execute">
                EXECUTE ORDER
            </button>
            <p class="agree-text">
                With this order you agree to the tactical engagement terms.
            </p>

        </div>
    </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Payment method toggle
function selectPayment(el, method) {
    document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type="radio"]').checked = true;

    document.getElementById('card-fields').style.display   = method === 'credit_card' ? '' : 'none';
    document.getElementById('crypto-info').style.display   = method === 'crypto'      ? '' : 'none';
    document.getElementById('wallet-info').style.display   = method === 'wallet'      ? '' : 'none';
}

// Format card number: 1234 5678 9012 3456
function formatCard(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = v.replace(/(.{4})/g, '$1 ').trim();
}

// Format expiry: MM/YY
function formatExpiry(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 4);
    if (v.length >= 2) v = v.substring(0, 2) + '/' + v.substring(2);
    input.value = v;
}
</script>
@endpush