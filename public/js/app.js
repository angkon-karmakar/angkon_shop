(() => {
    const STORAGE_KEY = 'angkon_shop_cart_v1';

    const drawer = document.getElementById('cart-drawer');
    const backdrop = document.getElementById('cart-backdrop');
    const cartItemsEl = document.getElementById('cart-items');
    const cartTotalEl = document.getElementById('cart-total');
    const cartCountEl = document.getElementById('cart-count');
    const toastEl = document.getElementById('toast');
    const menuBtn = document.getElementById('menu-toggle');
    const navLinks = document.getElementById('nav-links');

    function getCart() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch {
            return [];
        }
    }

    function saveCart(cart) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
        renderCart();
    }

    function showToast(message) {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.classList.add('show');
        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(() => toastEl.classList.remove('show'), 2200);
    }

    function openCart() {
        drawer?.classList.add('open');
        backdrop?.classList.add('open');
    }

    function closeCart() {
        drawer?.classList.remove('open');
        backdrop?.classList.remove('open');
    }

    function formatMoney(amount) {
        return '$' + Number(amount).toFixed(2);
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderCart() {
        const cart = getCart();
        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        const totalAmount = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

        if (cartCountEl) {
            cartCountEl.textContent = String(totalQty);
        }

        if (cartTotalEl) {
            cartTotalEl.textContent = formatMoney(totalAmount);
        }

        if (!cartItemsEl) return;

        if (cart.length === 0) {
            cartItemsEl.innerHTML =
                '<p style="color: var(--text-muted); text-align:center; margin: 2rem 0;">Your cart is empty. Click <strong>Add to Cart</strong> on any listing to test it.</p>';
            return;
        }

        cartItemsEl.innerHTML = cart
            .map(
                (item, index) => `
                <div class="cart-item">
                    <div>
                        <div style="font-weight:700; font-size:0.94rem;">${escapeHtml(item.title)}</div>
                        <div style="color:var(--text-muted); font-size:0.84rem;">${formatMoney(item.price)} each</div>
                    </div>
                    <div class="qty-controls">
                        <button class="qty-btn" type="button" data-cart-action="dec" data-index="${index}">-</button>
                        <span style="min-width:20px; text-align:center; font-weight:700;">${item.qty}</span>
                        <button class="qty-btn" type="button" data-cart-action="inc" data-index="${index}">+</button>
                        <button class="qty-btn" type="button" data-cart-action="remove" data-index="${index}" title="Remove">&times;</button>
                    </div>
                </div>
            `
            )
            .join('');
    }

    document.addEventListener('click', (e) => {
        const addBtn = e.target.closest('[data-add-to-cart]');
        if (addBtn) {
            const slug = addBtn.dataset.slug;
            const title = addBtn.dataset.title;
            const price = parseFloat(addBtn.dataset.price || '0');
            const qtyInput = document.getElementById('detail-qty');
            const addQty = qtyInput && addBtn.dataset.useDetailQty ? Math.max(1, parseInt(qtyInput.value || '1', 10)) : 1;

            const cart = getCart();
            const existing = cart.find((item) => item.slug === slug);
            if (existing) {
                existing.qty += addQty;
            } else {
                cart.push({ slug, title, price, qty: addQty });
            }

            saveCart(cart);
            showToast(`Added "${title}" to cart`);
            openCart();
            return;
        }

        const actionBtn = e.target.closest('[data-cart-action]');
        if (actionBtn) {
            const idx = parseInt(actionBtn.dataset.index, 10);
            const action = actionBtn.dataset.cartAction;
            const cart = getCart();
            if (!cart[idx]) return;

            if (action === 'inc') cart[idx].qty += 1;
            if (action === 'dec') {
                cart[idx].qty -= 1;
                if (cart[idx].qty <= 0) cart.splice(idx, 1);
            }
            if (action === 'remove') cart.splice(idx, 1);

            saveCart(cart);
            return;
        }

        if (e.target.closest('[data-open-cart]')) {
            openCart();
        } else if (e.target.closest('[data-close-cart]') || e.target === backdrop) {
            closeCart();
        } else if (e.target.closest('[data-clear-cart]')) {
            saveCart([]);
            showToast('Cart cleared');
        }
    });

    menuBtn?.addEventListener('click', () => {
        navLinks?.classList.toggle('open');
    });

    renderCart();
})();


/* Scrollspy for 3-dot left navigation & lightweight scroll reveal */
(() => {
    const dotLinks = Array.from(document.querySelectorAll('[data-dot-target]'));
    const sections = Array.from(document.querySelectorAll('[data-scroll-section]'));
    const revealEls = Array.from(document.querySelectorAll('.reveal-on-scroll'));

    if ('IntersectionObserver' in window) {
        if (dotLinks.length > 0 && sections.length > 0) {
            const sectionObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const id = entry.target.id;
                        dotLinks.forEach((dot) => {
                            dot.classList.toggle('active', dot.dataset.dotTarget === id);
                        });
                    });
                },
                { threshold: 0.45 }
            );
            sections.forEach((sec) => sectionObserver.observe(sec));
        }

        if (revealEls.length > 0) {
            const revealObserver = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.12 }
            );
            revealEls.forEach((el) => revealObserver.observe(el));
        }
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
})();
