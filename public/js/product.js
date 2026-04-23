document.addEventListener('DOMContentLoaded', function () {

    // Thumbnail gallery switcher
    const mainImg = document.getElementById('main-product-image');
    const thumbs  = document.querySelectorAll('.thumbnail-item[data-src]');

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function () {
            if (this.dataset.src) {
                mainImg.src = this.dataset.src;
                thumbs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });

    // Stock progress bar animation on load
    const fill = document.getElementById('stock-fill');
    if (fill) {
        const pct = fill.dataset.pct || '14';
        setTimeout(() => { fill.style.width = pct + '%'; }, 400);
    }

    // Add to cart feedback
    const cartBtn = document.getElementById('btn-cart');
    if (cartBtn) {
        cartBtn.addEventListener('click', function () {
            const orig = this.innerHTML;
            this.innerHTML = '✓ ADDED TO CART';
            this.style.borderColor = '#39ff14';
            this.style.color = '#39ff14';
            setTimeout(() => {
                this.innerHTML = orig;
                this.style.borderColor = '';
                this.style.color = '';
            }, 2000);
        });
    }

    // Buy now pulse
    const buyBtn = document.getElementById('btn-buy');
    if (buyBtn) {
        buyBtn.addEventListener('mouseenter', function () {
            this.style.boxShadow = '0 0 20px rgba(0,229,255,0.4)';
        });
        buyBtn.addEventListener('mouseleave', function () {
            this.style.boxShadow = '';
        });
    }
});