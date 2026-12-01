import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Sortable = Sortable;

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

// Global Toast Notification Dispatcher
window.notify = function (message, type = 'success') {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message, type, id: Date.now() + Math.random() } }));
};

// Storefront Commerce Reactive Store (AJAX Cart Drawer, Quick View, Predictive Search, Wishlist)
document.addEventListener('alpine:init', () => {
    Alpine.store('commerce', {
        cartOpen: false,
        searchOpen: false,
        mobileMenuOpen: false,
        quickViewOpen: false,
        quickViewLoading: false,
        quickViewProduct: null,
        cartLoading: false,
        cart: window.__INITIAL_CART__ || {
            items: [],
            count: 0,
            subtotal: 0,
            discount_total: 0,
            grand_total: 0,
            coupon_code: null,
            free_shipping_threshold: 4999,
            free_shipping_progress: 0,
            free_shipping_remaining: 4999,
            formatted_subtotal: '₹0',
            formatted_discount: '₹0',
            formatted_total: '₹0',
        },
        wishlistCount: window.__INITIAL_WISHLIST_COUNT__ || 0,

        async refreshCart() {
            try {
                const res = await fetch('/cart/json', { headers: { Accept: 'application/json' } });
                if (res.ok) {
                    this.cart = await res.json();
                }
            } catch (e) {
                console.error(e);
            }
        },

        async addToCart(productId, quantity = 1, variantId = null, openDrawer = true) {
            this.cartLoading = true;
            try {
                const res = await fetch('/cart/items', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        product_variant_id: variantId,
                        quantity: Number(quantity) || 1,
                    }),
                });
                const data = await res.json();
                if (!res.ok) {
                    window.notify(data.message || 'Unable to add item to bag.', 'error');
                    return false;
                }
                this.cart = data.cart;
                window.notify(data.message || 'Added to your shopping bag.', 'success');
                if (openDrawer) {
                    this.cartOpen = true;
                }
                return true;
            } catch (e) {
                window.notify('Network error while updating bag.', 'error');
                return false;
            } finally {
                this.cartLoading = false;
            }
        },

        async updateItem(itemId, quantity) {
            this.cartLoading = true;
            try {
                const res = await fetch(`/cart/items/${itemId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: JSON.stringify({ quantity: Number(quantity) }),
                });
                const data = await res.json();
                if (!res.ok) {
                    window.notify(data.message || 'Could not update quantity.', 'error');
                    return;
                }
                this.cart = data.cart;
            } finally {
                this.cartLoading = false;
            }
        },

        async removeItem(itemId) {
            this.cartLoading = true;
            try {
                const res = await fetch(`/cart/items/${itemId}`, {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                });
                const data = await res.json();
                if (res.ok) {
                    this.cart = data.cart;
                    window.notify('Removed item from bag.', 'info');
                }
            } finally {
                this.cartLoading = false;
            }
        },

        async applyCoupon(code) {
            if (!code) return;
            this.cartLoading = true;
            try {
                const res = await fetch('/cart/coupon', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: JSON.stringify({ code }),
                });
                const data = await res.json();
                if (!res.ok) {
                    window.notify(data.message || 'Invalid coupon code.', 'error');
                    return;
                }
                this.cart = data.cart;
                window.notify(data.message || 'Privilege code applied.', 'success');
            } finally {
                this.cartLoading = false;
            }
        },

        async removeCoupon() {
            this.cartLoading = true;
            try {
                const res = await fetch('/cart/coupon', {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                });
                const data = await res.json();
                if (res.ok) {
                    this.cart = data.cart;
                    window.notify('Coupon removed.', 'info');
                }
            } finally {
                this.cartLoading = false;
            }
        },

        async toggleWishlist(productId) {
            try {
                const res = await fetch('/wishlist/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: JSON.stringify({ product_id: productId }),
                });
                const data = await res.json();
                if (res.ok) {
                    this.wishlistCount = data.count;
                    window.notify(data.message, 'success');
                    return data.in_wishlist;
                }
            } catch (e) {
                window.notify('Could not update wishlist.', 'error');
            }
            return false;
        },

        async openQuickView(slug) {
            this.quickViewOpen = true;
            this.quickViewLoading = true;
            this.quickViewProduct = null;
            try {
                const res = await fetch(`/api/quick-view/${encodeURIComponent(slug)}`, {
                    headers: { Accept: 'application/json' },
                });
                if (res.ok) {
                    this.quickViewProduct = await res.json();
                } else {
                    this.quickViewOpen = false;
                }
            } finally {
                this.quickViewLoading = false;
            }
        },
    });
});

Alpine.start();

// Scroll-Reveal Entrance Observer & Interactive Spotlight Cards
const initVibrantEffects = () => {
    const revealNodes = document.querySelectorAll('.reveal-up');
    if ('IntersectionObserver' in window && revealNodes.length > 0) {
        document.documentElement.classList.add('js-motion');
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
        );

        revealNodes.forEach((el, idx) => {
            el.style.transitionDelay = `${Math.min((idx % 4) * 70, 240)}ms`;
            observer.observe(el);
        });

        // Safety fallback so elements are guaranteed visible even in background tabs
        setTimeout(() => {
            revealNodes.forEach((el) => el.classList.add('is-visible'));
        }, 1800);
    }

    document.querySelectorAll('.spotlight-card').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initVibrantEffects);
} else {
    initVibrantEffects();
}

