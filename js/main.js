// SoleSprint Main JavaScript

// Hero Video Modal
const heroVideoModal = document.getElementById('heroVideoModal');
const heroPlayButton = document.getElementById('heroPlayButton');
const heroPreviewVideo = document.getElementById('heroPreviewVideo');

function toggleHeroModal(show) {
    if (!heroVideoModal) return;
    const videoEl = heroVideoModal.querySelector('video');
    if (show) {
        heroVideoModal.classList.add('active');
        heroVideoModal.setAttribute('aria-hidden', 'false');
        if (videoEl) {
            videoEl.muted = false;
            videoEl.currentTime = 0;
            videoEl.play().catch(() => {});
            videoEl.focus();
        }
    } else {
        heroVideoModal.classList.remove('active');
        heroVideoModal.setAttribute('aria-hidden', 'true');
        if (videoEl) {
            videoEl.pause();
            videoEl.currentTime = 0;
        }
    }
}

heroPlayButton?.addEventListener('click', () => toggleHeroModal(true));
heroVideoModal?.addEventListener('click', (event) => {
    if (event.target === heroVideoModal) {
        toggleHeroModal(false);
    }
});

document.querySelectorAll('[data-close-modal]').forEach((btn) => {
    btn.addEventListener('click', () => toggleHeroModal(false));
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        toggleHeroModal(false);
    }
});

if (heroPreviewVideo) {
    const tryPlayPreview = () => heroPreviewVideo.play().catch(() => {});
    heroPreviewVideo.defaultMuted = true;
    heroPreviewVideo.muted = true;
    heroPreviewVideo.setAttribute('autoplay', '');
    heroPreviewVideo.setAttribute('playsinline', '');
    if (heroPreviewVideo.readyState >= 2) {
        tryPlayPreview();
    } else {
        heroPreviewVideo.addEventListener('canplay', tryPlayPreview, { once: true });
    }
    heroPreviewVideo.addEventListener('loadeddata', () => {
        heroPreviewVideo.classList.add('is-ready');
    });
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            tryPlayPreview();
        }
    });
}

// Filter Toggle
document.querySelectorAll('[data-filter-toggle]').forEach((btn) => {
    const targetSelector = btn.getAttribute('data-filter-toggle');
    const target = targetSelector ? document.querySelector(targetSelector) : document.getElementById('filterSidebar');
    if (!target) return;

    const setState = (collapse) => {
        target.classList.toggle('is-collapsed', collapse);
        btn.setAttribute('aria-expanded', collapse ? 'false' : 'true');
        target.setAttribute('aria-hidden', collapse ? 'true' : 'false');
    };

    // Sync initial state
    setState(target.classList.contains('is-collapsed'));

    const mq = window.matchMedia('(max-width: 992px)');
    const handleMedia = () => {
        if (btn.dataset.manualToggle === 'true') return;
        setState(mq.matches);
    };
    if (mq.addEventListener) {
        mq.addEventListener('change', handleMedia);
    } else if (mq.addListener) {
        mq.addListener(handleMedia);
    }
    handleMedia();

    btn.addEventListener('click', () => {
        const nextState = !target.classList.contains('is-collapsed');
        btn.dataset.manualToggle = 'true';
        setState(nextState);
    });
});

// Product size selector + mini cart
const sizeRadios = document.querySelectorAll('input[name="selected_size"]');
const addToBagBtn = document.getElementById('addToBagBtn');
const sizeHelperText = document.getElementById('sizeHelperText');
const miniCartOverlay = document.getElementById('miniCartOverlay');
const miniCartClose = document.getElementById('miniCartClose');
const productPayload = window.productData || null;

sizeRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
        sizeRadios.forEach((input) => input.parentElement?.classList.remove('selected'));
        radio.parentElement?.classList.add('selected');
        if (addToBagBtn) {
            addToBagBtn.disabled = false;
        }
        if (sizeHelperText) {
            sizeHelperText.textContent = '';
            sizeHelperText.classList.remove('error');
            sizeHelperText.removeAttribute('role');
        }
    });
});

addToBagBtn?.addEventListener('click', () => {
    const selectedSize = document.querySelector('input[name="selected_size"]:checked')?.value;
    if (!selectedSize) {
        if (sizeHelperText) {
            sizeHelperText.textContent = 'Please select your shoe size before adding to bag.';
            sizeHelperText.classList.add('error');
            sizeHelperText.setAttribute('role', 'alert');
        }
        return;
    }
    if (!productPayload) {
        alert('Unable to find product details.');
        return;
    }
    toggleAddToBagState(true);
    fetch('php/cart_actions.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=add&product_id=${productPayload.id}&size=${encodeURIComponent(selectedSize)}&quantity=1`
    })
    .then((res) => res.json())
    .then((data) => {
        toggleAddToBagState(false);
        if (data.success) {
            openMiniCart(data.item ?? null, selectedSize);
            updateCartBadge(data.cart_count);
        } else {
            alert(data.message || 'Unable to add to cart.');
        }
    })
    .catch(() => {
        toggleAddToBagState(false);
        alert('Unable to add to cart. Please try again.');
    });
});

function toggleAddToBagState(isLoading) {
    if (!addToBagBtn) return;
    addToBagBtn.disabled = isLoading;
    addToBagBtn.textContent = isLoading ? 'Adding...' : 'Add to bag';
}

function openMiniCart(item, selectedSize) {
    if (!miniCartOverlay) return;
    const nameEl = document.getElementById('miniCartName');
    const metaEl = document.getElementById('miniCartMeta');
    const priceEl = document.getElementById('miniCartPrice');
    const imageEl = document.getElementById('miniCartImage');

    if (item) {
        if (nameEl) nameEl.textContent = item.name || (productPayload?.name ?? 'SoleSprint item');
        if (metaEl) metaEl.textContent = `Size ${item.size || selectedSize} · ${item.brand || productPayload?.brand || 'SoleSprint'}`;
        if (priceEl) priceEl.textContent = item.subtotal || item.formatted_price || priceEl.textContent;
        if (imageEl && item.image_url) imageEl.src = item.image_url;
    } else if (metaEl) {
        metaEl.textContent = `Size ${selectedSize} · ${productPayload?.brand || 'SoleSprint'}`;
    }

    miniCartOverlay.classList.add('active');
    miniCartOverlay.setAttribute('aria-hidden', 'false');
}

function closeMiniCart() {
    if (!miniCartOverlay) return;
    miniCartOverlay.classList.remove('active');
    miniCartOverlay.setAttribute('aria-hidden', 'true');
}

miniCartClose?.addEventListener('click', closeMiniCart);
miniCartOverlay?.addEventListener('click', (event) => {
    if (event.target === miniCartOverlay) {
        closeMiniCart();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeMiniCart();
    }
});

function updateCartBadge(count) {
    const cartBtn = document.querySelector('.cart-btn');
    if (!cartBtn) return;
    const safeCount = Number(count) || 0;
    let badge = cartBtn.querySelector('.cart-count');
    if (safeCount > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-count';
            cartBtn.appendChild(badge);
        }
        badge.textContent = safeCount;
    } else if (badge) {
        badge.remove();
    }
}

// Cart quantity controls
document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const action = this.dataset.action;
        const cartItem = this.closest('.cart-item');
        const input = cartItem.querySelector('.qty-input');
        let qty = parseInt(input.value);
        
        if (action === 'increase') qty++;
        if (action === 'decrease' && qty > 1) qty--;
        
        input.value = qty;
        
        // Update cart
        const cartKey = cartItem.dataset.key;
        updateCart(cartKey, qty);
    });
});

// Remove from cart
document.querySelectorAll('.remove-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const cartKey = this.dataset.key;
        
        fetch('php/cart_actions.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=remove&cart_key=${cartKey}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    });
});

function updateCart(cartKey, quantity) {
    fetch('php/cart_actions.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=update&cart_key=${cartKey}&quantity=${quantity}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

// --- Additional Version Enhancements Start --- //
const THEME_KEY = 'solesprint-theme';
const themeToggle = document.getElementById('themeToggle');
const themeToggleIcon = document.getElementById('themeToggleIcon');

const applyTheme = (theme) => {
    const root = document.documentElement;
    if (theme === 'dark') {
        document.body.classList.add('dark-mode');
        root.classList.add('dark');
        themeToggleIcon.textContent = '☀️';
    } else {
        document.body.classList.remove('dark-mode');
        root.classList.remove('dark');
        themeToggleIcon.textContent = '🌙';
    }
};

const savedTheme = localStorage.getItem(THEME_KEY) || 'light';
applyTheme(savedTheme);

themeToggle?.addEventListener('click', () => {
    const nextTheme = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
    localStorage.setItem(THEME_KEY, nextTheme);
    applyTheme(nextTheme);
});

const headerEl = document.querySelector('.site-header');
const scrollBtn = document.getElementById('scrollTopBtn');

const handleScroll = () => {
    if (headerEl) {
        headerEl.classList.toggle('scrolled', window.scrollY > 12);
    }
    if (scrollBtn) {
        scrollBtn.classList.toggle('visible', window.scrollY > 400);
    }
};

window.addEventListener('scroll', handleScroll);
handleScroll();

scrollBtn?.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
// --- Additional Version Enhancements End --- //
