document.addEventListener("DOMContentLoaded", function () {
    // 1. Navigasi Hamburger & Menu
    const viewMenuBtn = document.getElementById('view-all-menu-btn');
    const extendedMenu = document.getElementById('extended-menu');
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    // 2. Floating Cart
    const floatingCart = document.getElementById('floating-cart');
    const cartCountBadge = document.getElementById('cart-count-badge');
    const cartTotalPreview = document.getElementById('cart-total-preview');
    const btnViewCart = document.getElementById('btn-view-cart');

    // 3. Langkah 1: Box Data Customer
    const orderButtons = document.querySelectorAll('.btn-order');
    const customerDataBox = document.getElementById('customer-data-box');
    const orderTypeSelect = document.getElementById('order-type');
    const dynamicAddressArea = document.getElementById('dynamic-address-area');
    const btnNextToBilling = document.getElementById('btn-next-to-billing');
    const btnBackToMenu = document.getElementById('btn-back-to-menu');

    // Input Fields
    const inputName = document.getElementById('delivery-name');
    const inputPhone = document.getElementById('delivery-phone');

    // 4. Langkah 2: Box Struk Pembayaran (Billing)
    const billingBox = document.getElementById('billing-box');
    const invoiceCustomerInfo = document.getElementById('invoice-customer-info');
    const billingItemsContainer = document.getElementById('billing-items');
    const billSubtotal = document.getElementById('bill-subtotal');
    const billShipping = document.getElementById('bill-shipping');
    const billTax = document.getElementById('bill-tax');
    const billTotal = document.getElementById('bill-total');
    const paymentOption = document.getElementById('payment-option');
    const btnCheckout = document.getElementById('btn-checkout');

    // 5. Screen Sukses
    const successScreen = document.getElementById('success-screen');
    const btnCloseSuccess = document.getElementById('btn-close-success');
    const invIdDisplay = document.getElementById('inv-id');

    let cart = [];
    const baseShippingFee = 12000;

    // --- TOGGLE MENU ---
    if (viewMenuBtn && extendedMenu) {
        viewMenuBtn.addEventListener('click', function () {
            extendedMenu.classList.toggle('hidden-menu');
            viewMenuBtn.innerText = extendedMenu.classList.contains('hidden-menu') ? "Discover Full Menu" : "Collapse Menu Collection";
        });
    }
    
    // HAMBURGER LOGIC
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function () {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        const navLinks = document.querySelectorAll('.nav-menu a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }

    // --- DINAMIS INPUT MEJA / ALAMAT ---
    if (orderTypeSelect && dynamicAddressArea) {
        orderTypeSelect.addEventListener('change', function() {
            if (this.value === "Makan Di Sini") {
                dynamicAddressArea.innerHTML = `
                    <label class="block text-xs md:text-sm mb-1 font-bold text-gray-800">Nomor Meja:</label>
                    <input type="number" id="delivery-address" placeholder="Contoh: 05" class="w-full p-2 md:p-2.5 border border-gray-300 rounded focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition text-sm md:text-base">
                `;
            } else {
                dynamicAddressArea.innerHTML = `
                    <label class="block text-xs md:text-sm mb-1 font-bold text-gray-800">Alamat Lengkap Rumah:</label>
                    <textarea id="delivery-address" placeholder="Tulis alamat lengkap & patokan rumah..." rows="3" class="w-full p-2 md:p-2.5 border border-gray-300 rounded focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition text-sm md:text-base resize-none font-sans"></textarea>
                `;
            }
            if (!billingBox.classList.contains('hidden-section')) {
                updateBillingDisplay();
            }
        });
    }

    // --- KLIK ORDER MENU ---
    orderButtons.forEach(button => {
        button.addEventListener('click', function () {
            const name = this.getAttribute('data-name');
            const price = parseInt(this.getAttribute('data-price'));

            const existingItem = cart.find(item => item.name === name);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ name: name, price: price, quantity: 1 });
            }

            let totalItems = 0;
            let tempSubtotal = 0;
            cart.forEach(item => {
                totalItems += item.quantity;
                tempSubtotal += (item.price * item.quantity);
            });

            cartCountBadge.innerText = `${totalItems} Item`;
            cartTotalPreview.innerText = `Rp ${tempSubtotal.toLocaleString('id-ID')}`;
            floatingCart.classList.remove('hidden-section');
        });
    });

    // --- KLIK GAMBAR/TOMBOL KERANJANG -> CUMA MUNCULIN FORM DATA ---
    if (btnViewCart) {
        btnViewCart.addEventListener('click', function () {
            floatingCart.classList.add('hidden-section');
            billingBox.classList.add('hidden-section');
            if (customerDataBox) customerDataBox.classList.remove('hidden-section');
            
            customerDataBox.scrollIntoView({ behavior: 'smooth' });
        });
    }

    // Kembali ke menu
    if (btnBackToMenu) {
        btnBackToMenu.addEventListener('click', function () {
            if (customerDataBox) customerDataBox.classList.add('hidden-section');
            if (billingBox) billingBox.classList.add('hidden-section');
            floatingCart.classList.remove('hidden-section');
        });
    }

    // --- KLIK LANJUT KE PEMBAYARAN -> BARU STRUK NYA MUNCUL ---
    if (btnNextToBilling) {
        btnNextToBilling.addEventListener('click', function() {
            const type = orderTypeSelect ? orderTypeSelect.value : "Makan Di Sini";
            const name = inputName ? inputName.value.trim() : "";
            const phone = inputPhone ? inputPhone.value.trim() : "";
            const currentAddressInput = document.getElementById('delivery-address');
            const addressValue = currentAddressInput ? currentAddressInput.value.trim() : "";

            if (!name || !phone || !addressValue) {
                if (type === "Makan Di Sini") {
                    alert("⚠️ Mohon lengkapi Nama, Nomor HP, dan Nomor Meja Anda!");
                } else {
                    alert("⚠️ Mohon lengkapi Nama, Nomor HP, dan Alamat Rumah Anda!");
                }
                return;
            }

            if (invoiceCustomerInfo) {
                invoiceCustomerInfo.innerHTML = `
                    <strong>Pelanggan:</strong> ${name} (${phone})<br>
                    <strong>Tipe Order:</strong> ${type}<br>
                    <strong>${type === "Makan Di Sini" ? "No. Meja" : "Alamat"}:</strong> ${addressValue}
                `;
            }

            updateBillingDisplay();
            
            if (billingBox) billingBox.classList.remove('hidden-section');
            billingBox.scrollIntoView({ behavior: 'smooth' });
        });
    }

    function updateBillingDisplay() {
        billingItemsContainer.innerHTML = '';
        let subtotal = 0;

        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;

            const itemLine = document.createElement('div');
            itemLine.className = "flex justify-between mb-2 text-sm md:text-base";
            itemLine.innerHTML = `
                <span>${item.name} <strong class="text-green-800">(x${item.quantity})</strong></span>
                <span>Rp ${itemTotal.toLocaleString('id-ID')}</span>
            `;
            billingItemsContainer.appendChild(itemLine);
        });

        const currentShipping = (orderTypeSelect && orderTypeSelect.value === "Makan Di Sini") ? 0 : baseShippingFee;
        const tax = subtotal * 0.1;
        const total = subtotal + currentShipping + tax;

        billSubtotal.innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
        if (billShipping) billShipping.innerText = `Rp ${currentShipping.toLocaleString('id-ID')}`;
        billTax.innerText = `Rp ${tax.toLocaleString('id-ID')}`;
        billTotal.innerText = `Rp ${total.toLocaleString('id-ID')}`;
    }

    // --- PROSES KLIK KONFIRMASI & BAYAR SELESAI (KIRIM KE DATABASE LARAVEL) ---
    if (btnCheckout) {
        btnCheckout.addEventListener('click', async function () {
            const type = orderTypeSelect ? orderTypeSelect.value : "Makan Di Sini";
            const name = inputName ? inputName.value.trim() : "";
            const phone = inputPhone ? inputPhone.value.trim() : "";
            const currentAddressInput = document.getElementById('delivery-address');
            const addressValue = currentAddressInput ? currentAddressInput.value.trim() : "";
            const payment = paymentOption ? paymentOption.value : "Cash";

            // Validasi akhir
            if (!name || !phone || !addressValue) {
                alert("⚠️ Mohon lengkapi semua data!");
                return;
            }
            if (cart.length === 0) {
                alert("⚠️ Keranjang kosong!");
                return;
            }

            // Susun data yang akan dikirim ke Laravel
            const payload = {
                customer_name: name,
                customer_phone: phone,
                order_type: type,
                table_number: type === "Makan Di Sini" ? addressValue : null,
                address: type === "Dibawa Pulang" ? addressValue : null,
                payment_method: payment,
                cart: cart.map(item => ({
                    name: item.name,
                    price: item.price,
                    qty: item.quantity
                }))
            };

            // Ubah tampilan tombol jadi loading
            btnCheckout.disabled = true;
            btnCheckout.innerText = "Memproses Pesanan...";

            try {
                // Kirim data ke URL /checkout menggunakan Fetch API
                const response = await fetch('/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (result.success) {
                    // Jika sukses, sembunyikan form struk
                    if (customerDataBox) customerDataBox.classList.add('hidden-section');
                    if (billingBox) billingBox.classList.add('hidden-section');

                    // Tampilkan nomor invoice ASLI dari database Laravel
                    if (invIdDisplay) invIdDisplay.innerText = result.data.invoice_number;
                    
                    // Munculkan layar sukses
                    if (successScreen) successScreen.classList.remove('hidden-section');
                } else {
                    alert("❌ " + (result.message || "Terjadi kesalahan saat memesan!"));
                }
            } catch (error) {
                alert("❌ Gagal menghubungi server. Coba lagi nanti.");
                console.error("Checkout Error:", error);
            } finally {
                // Kembalikan tombol ke awal walaupun gagal/berhasil
                btnCheckout.disabled = false;
                btnCheckout.innerText = "Konfirmasi & Bayar Selesai";
            }
        });
    }

    // Tombol Selesai Tutup Modal Sukses
    if (btnCloseSuccess) {
        btnCloseSuccess.addEventListener('click', function () {
            // Reset keranjang
            cart = [];
            if (inputName) inputName.value = '';
            if (inputPhone) inputPhone.value = '';
            
            // Reset form alamat/meja
            if (orderTypeSelect) {
                orderTypeSelect.value = "Makan Di Sini";
                if (dynamicAddressArea) {
                    dynamicAddressArea.innerHTML = `
                        <label class="block text-xs md:text-sm mb-1 font-bold text-gray-800">Nomor Meja:</label>
                        <input type="number" id="delivery-address" placeholder="Contoh: 05" class="w-full p-2 md:p-2.5 border border-gray-300 rounded focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition text-sm md:text-base">
                    `;
                }
            }

            // Reset UI keranjang di layar
            if(cartCountBadge) cartCountBadge.innerText = "0 Item";
            if(cartTotalPreview) cartTotalPreview.innerText = "Rp 0";
            if(floatingCart) floatingCart.classList.add('hidden-section'); // Sembunyikan keranjang lagi
            
            // Tutup modal sukses
            if (successScreen) successScreen.classList.add('hidden-section');
        });
    }
    
});