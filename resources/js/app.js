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
        quickViewVariantId: null,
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
                this.quickViewOpen = false;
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
            this.quickViewVariantId = null;
            try {
                const res = await fetch(`/api/quick-view/${encodeURIComponent(slug)}`, {
                    headers: { Accept: 'application/json' },
                });
                if (res.ok) {
                    this.quickViewProduct = await res.json();
                    this.quickViewVariantId = this.quickViewProduct.default_variant_id || this.quickViewProduct.variants?.[0]?.id || null;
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

/* ==========================================================================
   KINETIC TYPOGRAPHY COMMERCE — CREATIVE AGENCY INTERACTION ENGINE
   ========================================================================== */
const initKineticAgencyEngine = () => {
    document.documentElement.classList.add('js-motion');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    /* 1. Creative Page Shutter Transition (Entry Reveal + Internal Link Curtain Wipe) */
    const shutter = document.getElementById('kinetic-page-shutter');
    const shutterLabel = document.getElementById('kinetic-shutter-label');
    if (shutter && !prefersReducedMotion) {
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                shutter.classList.remove('shutter-enter-start');
            });
        });

        window.addEventListener('pageshow', (e) => {
            if (e.persisted) {
                shutter.classList.remove('shutter-leave-active', 'shutter-enter-start');
            }
        });

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link) return;
            if (
                e.defaultPrevented ||
                e.button !== 0 ||
                e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ||
                link.target === '_blank' ||
                link.hasAttribute('download') ||
                link.hasAttribute('data-no-transition')
            ) {
                return;
            }

            const rawHref = link.getAttribute('href') || '';
            if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:') || rawHref.startsWith('javascript:')) {
                return;
            }

            let targetUrl;
            try {
                targetUrl = new URL(link.href, window.location.origin);
            } catch {
                return;
            }

            if (targetUrl.origin !== window.location.origin) return;
            if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) return;
            if (targetUrl.pathname.startsWith('/admin')) return;

            e.preventDefault();
            const labelText = (link.getAttribute('data-transition-label') || link.textContent || 'SANJAY BAG HOUSE')
                .replace(/\s+/g, ' ')
                .trim()
                .slice(0, 28);
            if (shutterLabel) {
                shutterLabel.textContent = labelText || 'SANJAY BAG HOUSE';
            }
            shutter.classList.add('shutter-leave-active');
            setTimeout(() => {
                window.location.href = targetUrl.href;
            }, 340);
        });
    } else if (shutter) {
        shutter.classList.remove('shutter-enter-start');
    }

    /* 2. Scroll-Reveal Entrance Observer */
    const revealNodes = document.querySelectorAll('.reveal-up');
    if ('IntersectionObserver' in window && revealNodes.length > 0) {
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
            el.style.transitionDelay = `${Math.min((idx % 4) * 65, 220)}ms`;
            observer.observe(el);
        });

        setTimeout(() => {
            revealNodes.forEach((el) => el.classList.add('is-visible'));
        }, 1800);
    }

    /* 3. Scroll-Velocity Kinetic Marquee Skew */
    if (!prefersReducedMotion) {
        let lastScrollY = window.scrollY;
        let currentSkew = 0;
        let tickingSkew = false;

        const decaySkew = () => {
            currentSkew *= 0.86;
            if (Math.abs(currentSkew) < 0.05) {
                currentSkew = 0;
                document.documentElement.style.setProperty('--scroll-skew', '0deg');
                tickingSkew = false;
                return;
            }
            document.documentElement.style.setProperty('--scroll-skew', `${currentSkew.toFixed(2)}deg`);
            requestAnimationFrame(decaySkew);
        };

        window.addEventListener('scroll', () => {
            const dy = window.scrollY - lastScrollY;
            lastScrollY = window.scrollY;
            currentSkew = Math.max(-7, Math.min(7, dy * -0.14));
            if (!tickingSkew) {
                tickingSkew = true;
                requestAnimationFrame(decaySkew);
            }
        }, { passive: true });
    }

    /* 4. Custom Kinetic Follower Cursor + Contextual Pill State */
    const cursorEl = document.getElementById('agency-cursor');
    const cursorTextEl = document.getElementById('agency-cursor-text');
    if (cursorEl && isFinePointer && !prefersReducedMotion) {
        let mouseX = window.innerWidth / 2;
        let mouseY = window.innerHeight / 2;
        let curX = mouseX;
        let curY = mouseY;
        let visible = false;

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            if (!visible) {
                visible = true;
                curX = mouseX;
                curY = mouseY;
                cursorEl.style.opacity = '1';
            }

            const interactive = e.target.closest('[data-cursor]');
            if (interactive) {
                const label = interactive.getAttribute('data-cursor') || 'VIEW';
                cursorEl.classList.add('is-expanded');
                if (cursorTextEl) cursorTextEl.textContent = label;
            } else {
                cursorEl.classList.remove('is-expanded');
                if (cursorTextEl) cursorTextEl.textContent = '';
            }
        }, { passive: true });

        document.addEventListener('mouseleave', () => {
            cursorEl.style.opacity = '0';
            visible = false;
        });

        const renderCursor = () => {
            curX += (mouseX - curX) * 0.22;
            curY += (mouseY - curY) * 0.22;
            cursorEl.style.transform = `translate3d(${curX.toFixed(1)}px, ${curY.toFixed(1)}px, 0)`;
            requestAnimationFrame(renderCursor);
        };
        requestAnimationFrame(renderCursor);
    }

    /* 5. Magnetic Buttons & 3D Inverse Cursor Parallax Stages */
    if (isFinePointer && !prefersReducedMotion) {
        document.querySelectorAll('[data-magnetic]').forEach((el) => {
            const strength = parseFloat(el.getAttribute('data-magnetic')) || 0.25;
            el.addEventListener('mousemove', (e) => {
                const rect = el.getBoundingClientRect();
                const dx = (e.clientX - (rect.left + rect.width / 2)) * strength;
                const dy = (e.clientY - (rect.top + rect.height / 2)) * strength;
                el.style.transform = `translate3d(${dx.toFixed(1)}px, ${dy.toFixed(1)}px, 0)`;
            });
            el.addEventListener('mouseleave', () => {
                el.style.transform = 'translate3d(0, 0, 0)';
            });
        });

        document.querySelectorAll('[data-parallax-stage]').forEach((stage) => {
            const fg = stage.querySelector('[data-parallax-fg]');
            const bg = stage.querySelector('[data-parallax-bg]');
            stage.addEventListener('mousemove', (e) => {
                const rect = stage.getBoundingClientRect();
                const nx = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                const ny = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
                if (fg) {
                    fg.style.transform = `perspective(1100px) translate3d(${(nx * -22).toFixed(1)}px, ${(ny * -16).toFixed(1)}px, 24px) rotateY(${(nx * 8).toFixed(2)}deg) rotateX(${(ny * -6).toFixed(2)}deg)`;
                }
                if (bg) {
                    bg.style.transform = `translate3d(${(nx * 26).toFixed(1)}px, ${(ny * 10).toFixed(1)}px, 0)`;
                }
            });
            stage.addEventListener('mouseleave', () => {
                if (fg) fg.style.transform = 'perspective(1100px) translate3d(0, 0, 0) rotateY(0deg) rotateX(0deg)';
                if (bg) bg.style.transform = 'translate3d(0, 0, 0)';
            });
        });
    }

    /* 6. Spotlight Cards */
    document.querySelectorAll('.spotlight-card').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });
    });

    /* 7. Horizontal Scrolling Collections: Drag-to-Scroll + Live Progress Bar */
    document.querySelectorAll('[data-horizontal-reel]').forEach((reel) => {
        let isDown = false;
        let startX = 0;
        let startScrollLeft = 0;
        let draggedDistance = 0;
        const progressEl = reel.parentElement?.querySelector('[data-reel-progress]');

        const syncProgress = () => {
            if (!progressEl) return;
            const max = Math.max(1, reel.scrollWidth - reel.clientWidth);
            const pct = Math.min(100, Math.max(14, (reel.scrollLeft / max) * 100));
            progressEl.style.width = `${pct}%`;
        };

        reel.addEventListener('scroll', syncProgress, { passive: true });
        syncProgress();

        reel.addEventListener('mousedown', (e) => {
            if (e.button !== 0 || e.target.closest('button, input')) return;
            isDown = true;
            draggedDistance = 0;
            reel.classList.add('is-dragging');
            startX = e.pageX - reel.offsetLeft;
            startScrollLeft = reel.scrollLeft;
        });

        window.addEventListener('mouseup', () => {
            if (!isDown) return;
            isDown = false;
            reel.classList.remove('is-dragging');
        });

        reel.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - reel.offsetLeft;
            const walk = (x - startX) * 1.45;
            draggedDistance = Math.abs(walk);
            reel.scrollLeft = startScrollLeft - walk;
        });

        reel.addEventListener('click', (e) => {
            if (draggedDistance > 8) {
                e.preventDefault();
                e.stopPropagation();
                draggedDistance = 0;
            }
        }, true);
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initKineticAgencyEngine);
} else {
    initKineticAgencyEngine();
}
