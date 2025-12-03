const { useState, useMemo, useEffect } = React;
const html = htm.bind(React.createElement);

defineGlobalStyles();

const currencyFormatter = new Intl.NumberFormat('en-SG', {
    style: 'currency',
    currency: 'SGD',
});

const priceOptions = [
    { id: 'all', label: 'Any price' },
    { id: 'low', label: 'Under $200', min: 0, max: 200 },
    { id: 'mid', label: '$200 – $300', min: 200, max: 300 },
    { id: 'high', label: 'Over $300', min: 300, max: Infinity },
];

function ProductCard({ product }) {
    return html`
        <a
            href=${`product.php?id=${product.id}`}
            className="block bg-white/90 dark:bg-slate-900/70 border border-slate-100 dark:border-slate-700 rounded-3xl p-5 shadow-lg shadow-black/5 hover:-translate-y-1 transition"
        >
            <div className="flex items-center justify-between text-xs uppercase tracking-[0.4em] text-slate-400 mb-3">
                <span>${product.brand}</span>
                ${product.isPopular ? html`<span className="text-emerald-500">Popular</span>` : ''}
            </div>
            <div className="aspect-[4/3] rounded-2xl overflow-hidden bg-slate-100 mb-4">
                <img src=${product.image} alt=${product.name} className="w-full h-full object-contain" loading="lazy" />
            </div>
            <p className="text-xs uppercase tracking-[0.3em] text-slate-400 mb-2">${product.category || 'Running'}</p>
            <h3 className="text-lg font-semibold text-slate-900 dark:text-white mb-1">${product.name}</h3>
            <p className="text-sm text-slate-500 dark:text-slate-300 mb-3 line-clamp-2">${product.description}</p>
            <div className="flex items-center justify-between">
                <span className="text-xl font-semibold text-slate-900 dark:text-white">${product.priceFormatted}</span>
                <span className="text-xs text-slate-500">EU sizes: ${product.sizes.length ? product.sizes.join(', ') : 'All'}</span>
            </div>
        </a>
    `;
}

function ProductFilterApp({ initialProducts, brands, sizes, pageTitle, pageDescription }) {
    const [search, setSearch] = useState('');
    const [brandFilter, setBrandFilter] = useState('all');
    const [sizeFilter, setSizeFilter] = useState('all');
    const [priceFilter, setPriceFilter] = useState('all');
    const [sort, setSort] = useState('featured');

    const filteredProducts = useMemo(() => {
        let list = [...initialProducts];
        if (search.trim()) {
            const term = search.toLowerCase();
            list = list.filter((item) => item.name.toLowerCase().includes(term));
        }
        if (brandFilter !== 'all') {
            list = list.filter((item) => item.brand === brandFilter);
        }
        if (sizeFilter !== 'all') {
            list = list.filter((item) => item.sizes.includes(sizeFilter));
        }
        const option = priceOptions.find((p) => p.id === priceFilter);
        if (option && option.min !== undefined) {
            list = list.filter((item) => item.price >= option.min && item.price < option.max);
        }
        if (sort === 'price_asc') {
            list.sort((a, b) => a.price - b.price);
        } else if (sort === 'price_desc') {
            list.sort((a, b) => b.price - a.price);
        } else if (sort === 'popular') {
            list.sort((a, b) => Number(b.isPopular) - Number(a.isPopular));
        }
        return list;
    }, [initialProducts, search, brandFilter, sizeFilter, priceFilter, sort]);

    return html`
        <section className="react-product-app bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-3xl shadow-elevation p-6 lg:p-10">
            <div className="flex flex-col gap-2 mb-8">
                <p className="text-xs tracking-[0.4em] uppercase text-slate-400">SoleSprint catalog</p>
                <h2 className="text-3xl font-semibold text-slate-900 dark:text-white">${pageTitle}</h2>
                ${pageDescription ? html`<p className="text-slate-500 dark:text-slate-300">${pageDescription}</p>` : ''}
            </div>
            <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4 mb-8">
                ${renderFilterInputs({ search, setSearch, brands, brandFilter, setBrandFilter, sizes, sizeFilter, setSizeFilter, priceFilter, setPriceFilter })}
            </div>
            ${renderSortControls(sort, setSort)}
            <p className="text-sm text-slate-500 mb-6">Showing ${filteredProducts.length} of ${initialProducts.length} products</p>
            <div className="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                ${filteredProducts.map((product) => html`<${ProductCard} key=${product.id} product=${product} />`)}
            </div>
        </section>
    `;
}

function renderFilterInputs({ search, setSearch, brands, brandFilter, setBrandFilter, sizes, sizeFilter, setSizeFilter, priceFilter, setPriceFilter }) {
    return html`<>
        <div className="flex flex-col gap-2">
            <label className="text-xs font-semibold uppercase text-slate-500">Search</label>
            <input
                type="text"
                value=${search}
                onInput=${(e) => setSearch(e.target.value)}
                placeholder="Cloudmonster 2"
                className="rounded-full border border-slate-200 px-4 py-2 focus:ring-2 focus:ring-accent focus:outline-none"
            />
        </div>
        <div className="flex flex-col gap-2">
            <label className="text-xs font-semibold uppercase text-slate-500">Brand</label>
            <select value=${brandFilter} onChange=${(e) => setBrandFilter(e.target.value)} className="rounded-full border border-slate-200 px-4 py-2">
                <option value="all">All brands</option>
                ${brands.map((brand) => html`<option key=${brand} value=${brand}>${brand}</option>`)}
            </select>
        </div>
        <div className="flex flex-col gap-2">
            <label className="text-xs font-semibold uppercase text-slate-500">EU Size</label>
            <select value=${sizeFilter} onChange=${(e) => setSizeFilter(e.target.value)} className="rounded-full border border-slate-200 px-4 py-2">
                <option value="all">All sizes</option>
                ${sizes.map((size) => html`<option key=${size} value=${size}>${size}</option>`)}
            </select>
        </div>
        <div className="flex flex-col gap-2">
            <label className="text-xs font-semibold uppercase text-slate-500">Price</label>
            <select value=${priceFilter} onChange=${(e) => setPriceFilter(e.target.value)} className="rounded-full border border-slate-200 px-4 py-2">
                ${priceOptions.map((option) => html`<option key=${option.id} value=${option.id}>${option.label}</option>`)}
            </select>
        </div>
    </>`;
}

function renderSortControls(sort, setSort) {
    const buttonClass = (value) =>
        `px-4 py-1 rounded-full border ${sort === value ? 'bg-black text-white border-black' : 'border-slate-200 text-slate-600'}`;

    return html`
        <div className="flex items-center flex-wrap gap-3 mb-8">
            <span className="text-xs font-semibold uppercase text-slate-500">Sort</span>
            <button onClick=${() => setSort('featured')} className=${buttonClass('featured')}>Featured</button>
            <button onClick=${() => setSort('popular')} className=${buttonClass('popular')}>Popular</button>
            <button onClick=${() => setSort('price_asc')} className=${buttonClass('price_asc')}>$ Low → High</button>
            <button onClick=${() => setSort('price_desc')} className=${buttonClass('price_desc')}>$ High → Low</button>
        </div>
    `;
}

function CartItem({ item, onQuantityChange, onRemove }) {
    return html`
        <div className="flex flex-col md:flex-row gap-5 p-4 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow">
            <div className="w-full md:w-32 h-32 rounded-2xl bg-slate-100 flex items-center justify-center overflow-hidden">
                <img src=${item.image} alt=${item.name} className="object-contain w-full h-full" loading="lazy" />
            </div>
            <div className="flex-1">
                <div className="flex items-center justify-between mb-2">
                    <div>
                        <p className="text-xs uppercase tracking-[0.3em] text-slate-400">${item.brand}</p>
                        <h3 className="text-lg font-semibold text-slate-900 dark:text-white">${item.name}</h3>
                    </div>
                    <p className="text-lg font-semibold text-slate-900 dark:text-white">${currencyFormatter.format(item.price * item.quantity)}</p>
                </div>
                <p className="text-sm text-slate-500 mb-4">Size: ${item.size}</p>
                <div className="flex items-center gap-4">
                    <div className="flex items-center border border-slate-200 dark:border-slate-700 rounded-full overflow-hidden">
                        <button onClick=${() => onQuantityChange(item.key, Math.max(1, item.quantity - 1))} className="w-10 h-10 text-lg">-</button>
                        <span className="w-12 text-center font-semibold">${item.quantity}</span>
                        <button onClick=${() => onQuantityChange(item.key, item.quantity + 1)} className="w-10 h-10 text-lg">+</button>
                    </div>
                    <button onClick=${() => onRemove(item.key)} className="text-sm text-rose-600 font-semibold">Remove</button>
                </div>
            </div>
        </div>
    `;
}

function CartApp({ initialItems }) {
    const [items, setItems] = useState(initialItems);
    const [updating, setUpdating] = useState(false);
    const subtotal = useMemo(() => items.reduce((sum, item) => sum + item.price * item.quantity, 0), [items]);

    const syncBadge = (count) => {
        if (typeof window.updateCartBadge === 'function') {
            window.updateCartBadge(count);
        }
    };

    const updateQuantity = (key, quantity) => {
        setItems((prev) => prev.map((item) => (item.key === key ? { ...item, quantity } : item)));
        setUpdating(true);
        fetch('php/cart_actions.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=update&cart_key=${encodeURIComponent(key)}&quantity=${quantity}`
        })
            .then((res) => res.json())
            .then((data) => {
                syncBadge(data.cart_count);
                setUpdating(false);
            });
    };

    const removeItem = (key) => {
        setItems((prev) => prev.filter((item) => item.key !== key));
        setUpdating(true);
        fetch('php/cart_actions.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=remove&cart_key=${encodeURIComponent(key)}`
        })
            .then((res) => res.json())
            .then((data) => {
                syncBadge(data.cart_count);
                setUpdating(false);
            });
    };

    if (items.length === 0) {
        return html`
            <div className="bg-white rounded-3xl p-10 text-center shadow">
                <p className="text-lg">Your cart is empty</p>
                <a href="index.php" className="inline-block mt-6 px-6 py-3 bg-black text-white rounded-full">Continue shopping</a>
            </div>
        `;
    }

    return html`
        <div className="grid lg:grid-cols-3 gap-8">
            <div className="lg:col-span-2 flex flex-col gap-5">
                ${items.map((item) => html`<${CartItem} key=${item.key} item=${item} onQuantityChange=${updateQuantity} onRemove=${removeItem} />`)}
            </div>
            <aside className="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-3xl p-6 shadow">
                <h2 className="text-2xl font-semibold mb-4">Order Summary</h2>
                <div className="flex justify-between text-sm text-slate-500 mb-2">
                    <span>Subtotal (${items.length} items)</span>
                    <span>${currencyFormatter.format(subtotal)}</span>
                </div>
                <div className="flex justify-between text-sm text-slate-500 mb-6">
                    <span>Shipping</span>
                    <span>Calculated at checkout</span>
                </div>
                <div className="flex justify-between text-xl font-semibold mb-6">
                    <span>Total</span>
                    <span>${currencyFormatter.format(subtotal)}</span>
                </div>
                <a href="checkout.php" className="block text-center bg-black text-white rounded-full py-3 font-semibold hover:bg-gray-900">Proceed to Checkout</a>
                <a href="index.php" className="block text-center mt-3 border border-slate-200 rounded-full py-3 font-semibold">Continue Shopping</a>
                ${updating ? html`<p className="text-xs text-slate-400 mt-4">Updating cart…</p>` : ''}
            </aside>
        </div>
    `;
}

function mountProductApp() {
    const root = document.getElementById('productFilterApp');
    if (!root) return;
    try {
        const props = {
            initialProducts: JSON.parse(root.dataset.products || '[]'),
            brands: JSON.parse(root.dataset.brands || '[]'),
            sizes: JSON.parse(root.dataset.sizes || '[]'),
            pageTitle: root.dataset.pageTitle || 'Collection',
            pageDescription: root.dataset.pageDescription || '',
        };
        const container = ReactDOM.createRoot(root);
        container.render(html`<${ProductFilterApp} ...${props} />`);
    } catch (error) {
        reportReactError('product', error);
    }
}

function mountCartApp() {
    const root = document.getElementById('cartApp');
    if (!root) return;
    try {
        const props = {
            initialItems: JSON.parse(root.dataset.items || '[]'),
        };
        const container = ReactDOM.createRoot(root);
        container.render(html`<${CartApp} ...${props} />`);
    } catch (error) {
        reportReactError('cart', error);
    }
}

function bootstrapReact() {
    mountProductApp();
    mountCartApp();
}

if (document.readyState === 'loading') {
    window.addEventListener('DOMContentLoaded', bootstrapReact);
} else {
    bootstrapReact();
}

function reportReactError(area, error) {
    console.error(`Unable to mount ${area}`, error);
    const panelId = 'react-debug-panel';
    let panel = document.getElementById(panelId);
    if (!panel) {
        panel = document.createElement('pre');
        panel.id = panelId;
        panel.style.position = 'fixed';
        panel.style.bottom = '10px';
        panel.style.right = '10px';
        panel.style.background = 'rgba(0,0,0,0.8)';
        panel.style.color = '#fff';
        panel.style.padding = '12px';
        panel.style.borderRadius = '12px';
        panel.style.zIndex = 1000;
        panel.style.maxWidth = '320px';
        panel.style.fontSize = '12px';
        document.body.appendChild(panel);
    }
    panel.textContent = `React error (${area}): ${error.message}`;
}

function defineGlobalStyles() {
    if (document.getElementById('react-inline-styles')) return;
    const style = document.createElement('style');
    style.id = 'react-inline-styles';
    style.textContent = `
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    `;
    document.head.appendChild(style);
}
