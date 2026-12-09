@extends('layouts.app')
@section('title', 'Sales (Billing)')

@section('content')
<div class="pos-container">
    <!-- Left: Product Catalog & Search -->
    <div class="pos-catalog">
        <div class="pos-toolbar">
            <div style="flex:1; position:relative;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#64748B;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input id="q" placeholder="Scan barcode or search product name..." style="padding-left:36px;" autofocus>
            </div>
            <select id="cust" style="width: 220px;">
                <option value="">Walk-in Customer</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                @endforeach
            </select>
            <button class="btn btn-ghost btn-sm" onclick="openModal('quick-customer-modal')" title="Quick Add Customer">+ New</button>
        </div>

        <div class="cat-tabs" id="cat-tabs">
            <button class="cat-btn active" data-c="">All</button>
            @foreach($categories as $c)
                <button class="cat-btn" data-c="{{ $c->id }}">{{ $c->name }}</button>
            @endforeach
        </div>

        <div class="products-grid" id="prods-grid">
            <!-- Rendered by JS -->
        </div>
    </div>

    <!-- Right: Current Sale Cart -->
    <div class="pos-cart">
        <div class="cart-header">
            <div class="cart-title">
                <span>Current Sale</span>
                <span class="cart-order-badge" id="order-ref">#POS-{{ rand(100000, 999999) }}</span>
            </div>
            <button class="btn btn-ghost btn-sm" onclick="clearCart()" style="color:var(--danger)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                Clear
            </button>
        </div>

        <div class="cart-items">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="text-align:center;">Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="cart-lines">
                    <!-- Lines rendered by JS -->
                </tbody>
            </table>
        </div>

        <div class="cart-totals">
            <div style="display:flex; gap:8px; margin-bottom:6px;">
                <div style="flex:1;">
                    <label style="font-size:11px; color:#64748B;">Discount</label>
                    <div style="display:flex; gap:4px;">
                        <input id="disc" type="number" min="0" value="0" style="padding:4px 8px; font-size:12px;">
                        <select id="dtype" style="width:60px; padding:4px; font-size:12px;">
                            <option value="amount">Rs.</option>
                            <option value="percent">%</option>
                        </select>
                    </div>
                </div>
                <div style="width:90px;">
                    <label style="font-size:11px; color:#64748B;">Tax %</label>
                    <input id="tax" type="number" min="0" value="{{ $taxPct }}" style="padding:4px 8px; font-size:12px;">
                </div>
            </div>

            <div class="cart-row">
                <span>Subtotal</span>
                <b id="sub">Rs. 0.00</b>
            </div>
            <div class="cart-row">
                <span>Discount</span>
                <span id="dv" style="color:var(--danger)">Rs. 0.00</span>
            </div>
            <div class="cart-row">
                <span>Tax</span>
                <span id="tv">Rs. 0.00</span>
            </div>

            <div class="grand-total-box">
                <span>Grand Total</span>
                <span id="grand">Rs. 0.00</span>
            </div>

            <label style="font-size:11px; color:#64748B; margin-top:4px;">Payment Method</label>
            <div class="payment-methods" id="pay-methods">
                <button type="button" class="pay-btn active" data-m="cash">💵 Cash</button>
                <button type="button" class="pay-btn" data-m="card">💳 Card</button>
                <button type="button" class="pay-btn" data-m="qr">📱 QR</button>
                <button type="button" class="pay-btn" data-m="bank">🏦 Bank</button>
            </div>

            <button class="btn btn-gold" id="btn-complete" onclick="completeSale()" style="width:100%; padding:12px; font-size:15px; font-weight:700;">
                Complete Sale (F5)
            </button>
        </div>
    </div>
</div>

<!-- Quick Customer Modal -->

<div class="modal" id="quick-customer-modal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Quick Add Customer</h3>
            <button class="close-btn" onclick="closeModal('quick-customer-modal')">&times;</button>
        </div>

        <form id="quick-customer-form" onsubmit="saveQuickCustomer(event)">
            @csrf

            <div class="f-group">
                <label>Customer Name *</label>
                <input name="name" required placeholder="Full Name">
            </div>

            <div class="two-col">
                <div class="f-group">
                    <label>Phone Number *</label>
                    <input name="phone" required placeholder="07X XXXXXXX">
                </div>

                <div class="f-group">
                    <label>NIC Number</label>
                    <input name="nic" placeholder="e.g. 199012345678">
                </div>
            </div>

            <div class="f-group">
                <label>Address</label>
                <input name="address" placeholder="City or Street">
            </div>

            <div class="f-group">
                <label>Status *</label>
                <select name="status" required>
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="row" style="margin-top:16px;">
                <button type="submit" class="btn btn-gold">Save & Select</button>
                <button type="button" class="btn btn-ghost"
                    onclick="closeModal('quick-customer-modal')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const P = @json($products);
const cart = {};
let activeCategory = '';
let activePaymentMethod = 'cash';

const $ = id => document.getElementById(id);
const formatMoney = n => Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

// function renderGrid() {
//     const query = $('q').value.toLowerCase().trim();
//     const container = $('prods-grid');

//     const filtered = P.filter(p => {
//         const matchCat = !activeCategory || p.cat == activeCategory;
//         const matchQuery = !query || p.name.toLowerCase().includes(query) || p.code.toLowerCase().includes(query);
//         return matchCat && matchQuery;
//     });

//     if (filtered.length === 0) {
//         container.innerHTML = '<div style="grid-column:1/-1; text-align:center; padding:40px; color:#94A3B8;">No products found matching your search.</div>';
//         return;
//     }

//     container.innerHTML = filtered.map(p => `
//         <div class="prod-card ${p.stock <= 0 ? 'out-stock' : ''}" onclick="addToCart(${p.id})">
//             <div class="prod-icon">${p.emoji || '🛍️'}</div>
//             <div class="prod-name" title="${p.name}">${p.name}</div>
//             <div class="prod-code">${p.code}</div>
//             <div class="prod-price">Rs. ${formatMoney(p.price)}</div>
//             <div class="prod-stock">${p.stock <= 0 ? '<span style="color:var(--danger)">Out of Stock</span>' : 'Stock: ' + p.stock}</div>
//         </div>
//     `).join('');
// }


function renderGrid() {
    const query = $('q').value.toLowerCase().trim();
    const container = $('prods-grid');

    const filtered = P.filter(p => {
        const matchCat = !activeCategory || p.cat == activeCategory;

        const matchQuery = !query ||
            p.name.toLowerCase().includes(query) ||
            p.code.toLowerCase().includes(query);

        return matchCat && matchQuery;
    });

    if (filtered.length === 0) {
        container.innerHTML = `
            <div style="
                grid-column: 1 / -1;
                text-align: center;
                padding: 40px;
                color: #94A3B8;
            ">
                No products found matching your search.
            </div>
        `;
        return;
    }

    container.innerHTML = filtered.map(p => {

        // Database image path
        let imageUrl = '';

        if (p.image) {
            imageUrl = String(p.image).trim();

            if (
                !imageUrl.startsWith('http://') &&
                !imageUrl.startsWith('https://') &&
                !imageUrl.startsWith('/')
            ) {
                imageUrl = imageUrl.startsWith('storage/')
                    ? '/' + imageUrl
                    : '/storage/' + imageUrl;
            }
        }

        return `
            <div class="prod-card ${p.stock <= 0 ? 'out-stock' : ''}"
                 onclick="addToCart(${p.id})">

                <div class="prod-image-box">
                    ${
                        imageUrl
                        ? `<img
                                src="${imageUrl}"
                                class="prod-image"
                                alt="${p.name}"
                                onerror="this.style.display='none'; console.error('Image not found:', this.src);"
                           >`
                        : ''
                    }
                </div>

                <div class="prod-name" title="${p.name}">
                    ${p.name}
                </div>

                <div class="prod-code">
                    ${p.code}
                </div>

                <div class="prod-price">
                    Rs. ${formatMoney(p.price)}
                </div>

                <div class="prod-stock">
                    ${
                        p.stock <= 0
                        ? '<span style="color:var(--danger)">Out of Stock</span>'
                        : 'Stock: ' + p.stock
                    }
                </div>

            </div>
        `;
    }).join('');
}




function addToCart(id) {
    const p = P.find(x => x.id == id);
    if (!p) return;
    const currentQty = (cart[id] || 0) + 1;
    if (currentQty > p.stock) {
        alert('Stock limit reached! Only ' + p.stock + ' units available for ' + p.name);
        return;
    }
    cart[id] = currentQty;
    drawCart();
}

function updateQty(id, delta) {
    const p = P.find(x => x.id == id);
    if (!p) return;
    const nextQty = (cart[id] || 0) + delta;
    if (nextQty <= 0) {
        delete cart[id];
    } else if (nextQty > p.stock) {
        alert('Stock limit reached! Only ' + p.stock + ' units available');
    } else {
        cart[id] = nextQty;
    }
    drawCart();
}

function removeFromCart(id) {
    delete cart[id];
    drawCart();
}

function clearCart() {
    for (const key in cart) delete cart[key];
    drawCart();
}

function calculateTotals() {
    let subtotal = 0;
    for (const id in cart) {
        const p = P.find(x => x.id == id);
        if (p) subtotal += p.price * cart[id];
    }

    let discount = Number($('disc').value) || 0;
    if ($('dtype').value === 'percent') {
        discount = subtotal * (discount / 100);
    }
    discount = Math.min(discount, subtotal);

    const taxPct = Number($('tax').value) || 0;
    const taxableAmount = subtotal - discount;
    const tax = taxableAmount * (taxPct / 100);
    const grandTotal = taxableAmount + tax;

    return { subtotal, discount, tax, grandTotal };
}

function drawCart() {
    const tbody = $('cart-lines');
    const ids = Object.keys(cart);

    if (ids.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:30px; color:#94A3B8;">Cart is empty.<br>Scan or click items to add.</td></tr>';
    } else {
        tbody.innerHTML = ids.map(id => {
            const p = P.find(x => x.id == id);
            const qty = cart[id];
            const lineTotal = p.price * qty;
            return `
                <tr>
                    <td><b>${p.name}</b><br><small style="color:#94A3B8">${p.code}</small></td>
                    <td style="text-align:center;">
                        <div class="qty-control">
                            <button class="qty-btn" onclick="updateQty(${id}, -1)">−</button>
                            <b>${qty}</b>
                            <button class="qty-btn" onclick="updateQty(${id}, 1)">+</button>
                        </div>
                    </td>
                    <td>${formatMoney(p.price)}</td>
                    <td><b>${formatMoney(lineTotal)}</b></td>
                    <td><button onclick="removeFromCart(${id})" style="background:none; border:none; color:var(--danger); cursor:pointer; font-size:14px;">✕</button></td>
                </tr>
            `;
        }).join('');
    }

    const totals = calculateTotals();
    $('sub').textContent = 'Rs. ' + formatMoney(totals.subtotal);
    $('dv').textContent = 'Rs. ' + formatMoney(totals.discount);
    $('tv').textContent = 'Rs. ' + formatMoney(totals.tax);
    $('grand').textContent = 'Rs. ' + formatMoney(totals.grandTotal);
}

async function completeSale() {
    const itemIds = Object.keys(cart);
    if (itemIds.length === 0) {
        alert('Cart is empty. Please add items before completing sale.');
        return;
    }

    const btn = $('btn-complete');
    btn.disabled = true;
    btn.textContent = 'Processing...';

    const payload = {
        items: itemIds.map(id => ({ id: Number(id), qty: cart[id] })),
        customer_id: $('cust').value || null,
        discount: Number($('disc').value) || 0,
        discount_type: $('dtype').value,
        tax_pct: Number($('tax').value) || 0,
        payment_method: activePaymentMethod
    };

    try {
        const response = await fetch('{{ route('pos.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        });

        const data = await response.json();
        btn.disabled = false;
        btn.textContent = 'Complete Sale (F5)';

        if (!response.ok) {
            alert(data.message || 'Error processing transaction.');
            return;
        }

        // Deduct local stocks
        itemIds.forEach(id => {
            const p = P.find(x => x.id == id);
            if (p) p.stock -= cart[id];
        });

        clearCart();
        $('cust').value = '';
        $('disc').value = 0;
        $('order-ref').textContent = '#POS-' + Math.floor(100000 + Math.random() * 900000);
        renderGrid();

        if (data.receipt) {
            window.open(data.receipt, '_blank', 'width=420,height=650');
        }
    } catch (err) {
        btn.disabled = false;
        btn.textContent = 'Complete Sale (F5)';
        alert('Server connection error. Please verify network and try again.');
    }
}


async function saveQuickCustomer(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    try {
        const res = await fetch('{{ route('customers.store') }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        const result = await res.json();

        if (res.ok && result.success) {

            // Get newly added customer
            const customer = result.customer;

            // Get customer combo box
            const customerSelect = $('cust');

            // Create new option
            const option = new Option(
                customer.name + ' (' + (customer.phone || '') + ')',
                customer.id
            );

            // Add to combo box
            customerSelect.add(option);

            // Automatically select newly added customer
            customerSelect.value = customer.id;

            // Close modal
            closeModal('quick-customer-modal');

            // Reset form
            form.reset();

            alert('Customer added and selected successfully!');

        } else {

            let message = result.message || 'Failed to save customer.';

            if (result.errors) {
                message = Object.values(result.errors)
                    .flat()
                    .join('\n');
            }

            alert(message);
        }

    } catch (err) {
        console.error(err);
        alert('Connection error while creating customer.');
    }
}


// Event Listeners
$('q').addEventListener('input', renderGrid);
$('q').addEventListener('keydown', e => {
    if (e.key === 'Enter') {
        const val = $('q').value.trim().toLowerCase();
        const found = P.find(p => p.code.toLowerCase() === val || p.name.toLowerCase() === val);
        if (found) {
            addToCart(found.id);
            $('q').value = '';
            renderGrid();
        }
    }
});

['disc', 'dtype', 'tax'].forEach(id => $(id).addEventListener('input', drawCart));

$('cat-tabs').addEventListener('click', e => {
    if (e.target.dataset.c === undefined) return;
    activeCategory = e.target.dataset.c;
    [...$('cat-tabs').children].forEach(btn => btn.classList.toggle('active', btn === e.target));
    renderGrid();
});

$('pay-methods').addEventListener('click', e => {
    const btn = e.target.closest('.pay-btn');
    if (!btn) return;
    activePaymentMethod = btn.dataset.m;
    [...$('pay-methods').children].forEach(b => b.classList.toggle('active', b === btn));
});

document.addEventListener('keydown', e => {
    if (e.key === 'F5') {
        e.preventDefault();
        completeSale();
    }
});

// Initialize
renderGrid();
drawCart();
</script>
@endsection
