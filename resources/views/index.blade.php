<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Amor de Koffie - Classic European Bistro</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Konfigurasi Warna & Font Kustom Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#052214',
                        secondary: '#C5A059',
                        light: '#FAF6F0',
                        dark: '#111A15',
                        linen: '#FAF8F4',
                        goldBorder: 'rgba(214, 175, 55, 0.3)'
                    },
                    fontFamily: {
                        serif: ['Georgia', 'serif'],
                        sans: ['sans-serif']
                    }
                }
            }
        }
    </script>

    <!-- Panggil CSS Kustom -->
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-light text-dark font-serif leading-relaxed">

    <!-- NAVBAR -->
    <header class="bg-primary fixed w-full top-0 left-0 z-[1000] shadow-lg">
        <nav class="flex justify-between items-center max-w-full mx-auto px-5 md:px-10 py-3 md:py-4">
            <a href="#home" class="flex items-center gap-2 text-secondary text-xl md:text-3xl font-bold tracking-wider no-underline">
                <img src="{{ asset('img/logo.png') }}" alt="Amor de Koffie" class="w-9 h-9 md:w-11 md:h-11 object-cover rounded-full border-2 border-secondary transition-transform hover:scale-105">
                <span>Amor de Koffie</span>
            </a>
            
            <button class="hamburger md:hidden flex flex-col gap-1.5 cursor-pointer bg-transparent border-none z-[1001]" aria-label="Main Menu">
                <span class="block w-6 h-0.5 bg-light transition-all"></span>
                <span class="block w-6 h-0.5 bg-light transition-all"></span>
                <span class="block w-6 h-0.5 bg-light transition-all"></span>
            </button>

            <ul class="nav-menu md:flex list-none gap-8 m-0 p-0 items-center">
                <li><a href="#home" class="text-light no-underline text-lg transition-colors hover:text-secondary">Home</a></li>
                <li><a href="#about" class="text-light no-underline text-lg transition-colors hover:text-secondary">About</a></li>
                <li><a href="#services" class="text-light no-underline text-lg transition-colors hover:text-secondary">Services</a></li>
                <li><a href="#menu" class="text-light no-underline text-lg transition-colors hover:text-secondary">Menu</a></li>
                <li><a href="#contact" class="text-light no-underline text-lg transition-colors hover:text-secondary">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- HOME -->
<section id="home" class="relative bg-primary overflow-hidden w-full max-w-full min-h-screen flex flex-col justify-center items-center text-center py-20 px-5">
    
    <!-- LAYER 1: Background Image & Gradient Overlay -->
    <div class="absolute inset-0 z-0">
        <!-- Gambar Latar -->
        <img 
            src="{{ asset('img/latar.png') }}"
            onerror="this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'" 
            alt="Background" 
            class="w-full h-full object-cover"
        >
        <!-- Gradient Gelap di atas gambar agar teks terbaca -->
        <div class="absolute inset-0 bg-[linear-gradient(rgba(11,60,38,0.8),rgba(11,60,38,0.9))]"></div>
    </div>

    <!-- LAYER 2: Konten Teks (Mengapung di depan) -->
    <div class="relative z-10">
        <h1 class="text-4xl sm:text-5xl md:text-6xl mb-3 text-secondary">Amor de Koffie</h1>
        <p class="text-lg sm:text-xl md:text-2xl max-w-lg italic text-light">"Di mana rasa cinta klasik berpadu dalam kehangatan secangkir kopi pilihan."</p>
    </div>

</section>

    <!-- ABOUT -->
    <section id="about" class="bg-light w-full py-20 md:py-36 px-5 relative flex flex-col justify-center items-center text-center">
        <div class="max-w-3xl mx-auto py-10 md:py-16 px-5 sm:px-8 md:px-12 border border-goldBorder outline-frame-about shadow-frame-about bg-linen text-center">
            <span class="font-sans text-[0.65rem] md:text-xs text-secondary tracking-[3px] md:tracking-[4px] font-semibold block mb-3">NOTRE HISTOIRE</span>
            <h2 class="text-3xl md:text-5xl text-primary">Our Story</h2>
            
            <div class="max-w-2xl mx-auto mt-8 md:mt-10 text-left md:text-justify">
                <p class="text-base md:text-lg text-gray-800 leading-relaxed mb-6">
                    <span class="text-4xl md:text-5xl float-left leading-none pt-1 pr-2 pl-1 text-primary font-bold">T</span>erinspirasi dari keanggunan kedai kopi Eropa klasik tempo dulu, Amor de Koffie hadir bukan sekadar sebagai tempat melepas dahaga, melainkan sebuah ruang kontemplasi yang intim. Kami percaya bahwa kopi adalah bahasa universal tentang kenyamanan dan romansa yang tak lekang oleh waktu.
                </p>
                <p class="text-base md:text-lg text-gray-800 leading-relaxed mb-6">
                    Every coffee bean we select is treated with immense love (<span class="text-secondary italic font-bold">Amor</span>). Melalui proses sangrai yang presisi tinggi dan teknik seduh manual yang penuh takzim, kami menghidupkan kembali cerita, kehangatan, dan kenangan manis di setiap cangkir yang Anda nikmati.
                </p>
            </div>

            <blockquote class="italic text-base md:text-lg text-primary mt-8 md:mt-11 pt-5 md:pt-6 border-t border-dashed border-secondary/40 inline-block tracking-wider">
                "Pour l'amour du café — Demi rasa cinta pada secangkir kopi."
            </blockquote>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="py-16 md:py-24 px-5 max-w-screen-xl mx-auto min-h-[80vh] flex flex-col justify-center items-center text-center">
        <h2 class="text-3xl md:text-5xl text-primary">Our Services</h2>
        <p class="italic text-gray-500 mb-8 md:mb-10 text-base md:text-lg">Fasilitas dan kenyamanan yang kami hadirkan untuk Anda</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 w-full">
            <div class="bg-white p-6 md:p-10 shadow-sm border-t-4 border-primary text-center hover:-translate-y-2 transition-all duration-300">
                <h3 class="mb-3 md:mb-4 text-primary text-xl md:text-2xl">Specialty Coffee</h3>
                <p class="text-gray-500 text-sm md:text-base">Seduhan manual (Manual Brew) dan Espresso berbasis biji kopi lokal kualitas terbaik.</p>
            </div>
            <div class="bg-white p-6 md:p-10 shadow-sm border-t-4 border-primary text-center hover:-translate-y-2 transition-all duration-300">
                <h3 class="mb-3 md:mb-4 text-primary text-xl md:text-2xl">Classic Pastry</h3>
                <p class="text-gray-500 text-sm md:text-base">Pendamping sempurna berupa roti panggang, croissant, dan kudapan klasik buatan rumah.</p>
            </div>
            <div class="bg-white p-6 md:p-10 shadow-sm border-t-4 border-primary text-center hover:-translate-y-2 transition-all duration-300">
                <h3 class="mb-3 md:mb-4 text-primary text-xl md:text-2xl">Warm Ambience</h3>
                <p class="text-gray-500 text-sm md:text-base">Ruang santai yang tenang dengan alunan musik jazz klasik, ramah untuk bekerja maupun bercengkerama.</p>
            </div>
        </div>
    </section>

    <!-- MENU -->
    <section id="menu" class="py-16 md:py-24 px-5 max-w-screen-xl mx-auto flex flex-col justify-center items-center text-center">
        <div class="text-center mb-10 md:mb-12">
            <span class="font-sans text-[0.65rem] md:text-xs text-secondary tracking-[3px] md:tracking-[4px] font-semibold block mb-3">CARTE DU JOUR</span>
            <h2 class="text-3xl md:text-5xl text-primary">Our Masterpieces</h2>
            <p class="italic text-gray-500 mb-3 md:mb-4 text-base md:text-lg mt-3 md:mt-4">Pilihan rasa autentik yang dikurasi dengan penuh takzim</p>
            <div class="text-secondary text-xl my-3 md:my-4 opacity-70">❦ <span>✦</span> ❦</div>
        </div>
        
                        <!-- Signature Menu -->
        <div class="menu-grid signature-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 md:gap-8 w-full max-w-5xl mb-10 md:mb-12">
            
            @foreach($menus->where('is_signature', 1) as $menu)
            <div class="menu-card favorite-item relative bg-linen border border-secondary shadow-sm hover:-translate-y-2 hover:border-secondary hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col text-left">
                <div class="absolute top-3 left-3 md:top-4 md:left-4 bg-primary text-secondary border border-secondary text-[0.55rem] md:text-[0.65rem] font-semibold tracking-[1.5px] md:tracking-[2px] px-2 py-1 md:px-3 md:py-1.5 uppercase z-10">Chef's Signature</div>
                <div class="w-full h-40 sm:h-48 overflow-hidden bg-gray-200">
                    <img src="{{ asset('img/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
                <div class="p-4 md:p-6 text-center flex flex-col flex-grow">
                    <h3 class="font-serif text-lg md:text-xl italic text-primary mb-1 md:mb-2">{{ $menu->name }}</h3>
                    <p class="text-secondary font-bold text-base md:text-lg mb-2 md:mb-3 font-sans">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                    <p class="text-gray-500 text-xs md:text-sm mb-4 flex-grow">{{ $menu->description }}</p>
                    <button class="btn-order w-full mt-auto bg-primary text-light border border-secondary italic font-serif text-xs md:text-sm py-2 px-4 cursor-pointer hover:bg-secondary hover:text-primary hover:border-primary transition-all" data-name="{{ $menu->name }}" data-price="{{ $menu->price }}">Order</button>
                </div>
            </div>
            @endforeach
        </div>

        <div class="flex justify-center mt-4 md:mt-8 mb-10 md:mb-16">
            <button id="view-all-menu-btn" class="font-serif italic text-sm md:text-lg bg-transparent text-primary border border-primary py-2.5 px-8 md:py-3 md:px-12 cursor-pointer tracking-wider hover:bg-primary hover:text-light transition-all">Discover Full Menu</button>
        </div>

        <!-- Extended Menu (Hidden by default) -->
        <div id="extended-menu" class="menu-grid hidden-menu grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 w-full">
            
            @foreach($menus->where('is_signature', 0) as $menu)
            <div class="menu-card relative bg-linen border border-secondary/15 shadow-sm hover:-translate-y-2 hover:border-secondary hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col text-left">
                <div class="w-full h-40 sm:h-48 overflow-hidden bg-gray-200">
                    <img src="{{ asset('img/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
                <div class="p-4 md:p-6 text-center flex flex-col flex-grow">
                    <h3 class="font-serif text-lg md:text-xl italic text-primary mb-1 md:mb-2">{{ $menu->name }}</h3>
                    <p class="text-secondary font-bold text-base md:text-lg mb-2 md:mb-3 font-sans">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                    <p class="text-gray-500 text-xs md:text-sm mb-4 flex-grow">{{ $menu->description }}</p>
                    <button class="btn-order w-full mt-auto bg-primary text-light border border-secondary italic font-serif text-xs md:text-sm py-2 px-4 cursor-pointer hover:bg-secondary hover:text-primary hover:border-primary transition-all" data-name="{{ $menu->name }}" data-price="{{ $menu->price }}">Order</button>
                </div>
            </div>
            @endforeach
            
        </div>
            </div>
        </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="bg-light w-full max-w-full py-16 md:py-28 px-5 flex flex-col justify-center items-center text-center">
        <div class="max-w-screen-xl mx-auto w-full">
            
            <div class="text-center mb-10 md:mb-16">
                <span class="font-serif text-[0.65rem] md:text-xs text-secondary tracking-[3px] md:tracking-[5px] font-semibold block mb-3">NOUS TROUVER</span>
                <h2 class="luxury-title text-3xl md:text-5xl text-primary tracking-wider mb-3 md:mb-4">The Rendezvous</h2>
                <p class="text-base md:text-xl italic text-gray-500 max-w-lg mx-auto mb-4 md:mb-5">Immerse yourself in the timeless elegance of our classic European sanctuary.</p>
                <div class="text-secondary text-sm tracking-[3px] md:tracking-[5px]">⏤ ✦ ⏤</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 p-0 md:p-5 mt-0 md:mt-5 w-full">
                
                <div class="contact-box bg-linen border border-goldBorder outline-frame-about shadow-frame-about py-8 px-5 md:py-12 md:px-8 text-left relative transition-all hover:border-secondary hover:bg-[#FFFDFC] hover:shadow-lg hover:-translate-y-1">
                    <span class="text-[0.65rem] md:text-xs text-secondary block tracking-[2px] mb-1 font-bold">I.</span>
                    <h3 class="text-lg md:text-xl font-normal text-primary tracking-wider m-0">Hours of Elegance</h3>
                    <div class="w-full h-px bg-gradient-to-r from-secondary/40 to-transparent my-3 md:my-4"></div>
                    <div class="flex justify-between mb-3 md:mb-4 text-sm md:text-lg border-b border-dashed border-secondary/20 pb-2">
                        <span class="text-gray-800 italic pr-2">Monday — Thursday</span>
                        <span class="text-primary font-bold whitespace-nowrap">09:00 – 22:00</span>
                    </div>
                    <div class="flex justify-between text-sm md:text-lg border-b border-dashed border-secondary/20 pb-2">
                        <span class="text-gray-800 italic pr-2">Friday — Sunday</span>
                        <span class="text-primary font-bold whitespace-nowrap">08:00 – 23:00</span>
                    </div>
                </div>

                <div class="contact-box bg-linen border border-goldBorder outline-frame-about shadow-frame-about py-8 px-5 md:py-12 md:px-8 text-left relative transition-all hover:border-secondary hover:bg-[#FFFDFC] hover:shadow-lg hover:-translate-y-1">
                    <span class="text-[0.65rem] md:text-xs text-secondary block tracking-[2px] mb-1 font-bold">II.</span>
                    <h3 class="text-lg md:text-xl font-normal text-primary tracking-wider m-0">The Residence</h3>
                    <div class="w-full h-px bg-gradient-to-r from-secondary/40 to-transparent my-3 md:my-4"></div>
                    <p class="text-base md:text-lg leading-loose text-gray-800 italic m-0">
                        Amor de Koffie Bistro<br>
                        18 Boulevard Renaissance,<br>
                        Grand District, Indonesia
                    </p>
                </div>

                <div class="contact-box bg-linen border border-goldBorder outline-frame-about shadow-frame-about py-8 px-5 md:py-12 md:px-8 text-left relative transition-all hover:border-secondary hover:bg-[#FFFDFC] hover:shadow-lg hover:-translate-y-1">
                    <span class="text-[0.65rem] md:text-xs text-secondary block tracking-[2px] mb-1 font-bold">III.</span>
                    <h3 class="text-lg md:text-xl font-normal text-primary tracking-wider m-0">Concierge</h3>
                    <div class="w-full h-px bg-gradient-to-r from-secondary/40 to-transparent my-3 md:my-4"></div>
                    <p class="text-sm md:text-lg mb-3 md:mb-4 text-gray-800 italic">
                        <span class="text-gray-400 block text-[0.65rem] md:text-[0.75rem] tracking-[1.5px] md:tracking-[2px] mb-1 font-bold font-sans uppercase">Direct Line:</span> 
                        +62 812 3456 7890
                    </p>
                    <p class="text-sm md:text-lg mb-0 text-gray-800 italic">
                        <span class="text-gray-400 block text-[0.65rem] md:text-[0.75rem] tracking-[1.5px] md:tracking-[2px] mb-1 font-bold font-sans uppercase">Electronic Mail:</span> 
                        amore@amordekoffie.com
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- FLOATING CART -->
    <div id="floating-cart" class="cart-floating hidden-section fixed bottom-4 right-4 md:bottom-6 md:right-6 bg-green-800 text-white py-2 px-3 md:py-3 md:px-5 rounded-full flex items-center gap-2 md:gap-4 shadow-2xl z-[9999] animate-luxury">
        <div class="flex items-center gap-1 md:gap-2 text-xs md:text-base font-bold">
            <span>🛒</span>
            <span id="cart-count-badge">0 Item</span>
            <span class="opacity-50">|</span>
            <span id="cart-total-preview">Rp 0</span>
        </div>
        <button id="btn-view-cart" class="bg-white text-green-800 border-none py-1 px-3 md:py-1.5 md:px-4 rounded-full text-xs md:text-base font-bold cursor-pointer hover:bg-gray-100 transition">Lihat</button>
    </div>

    <!-- CUSTOMER DATA BOX -->
    <div id="customer-data-box" class="hidden-section flex justify-center mt-10 md:mt-16 animate-luxury mb-6 md:mb-8 px-4">
        <div class="bg-white rounded-xl shadow-lg text-left p-5 md:p-8 w-full max-w-lg border border-gray-200">
            <button id="btn-back-to-menu" class="bg-transparent border-none text-green-800 cursor-pointer font-bold mb-4 p-0 text-sm md:text-base hover:text-green-600 transition">⬅️ Back</button>
            
            <h3 class="text-green-800 font-sans font-bold mt-0 text-center text-xl md:text-2xl">Data Pemesan</h3>
            <div class="text-center mb-4 text-secondary tracking-widest text-sm">✦ ✦ ✦</div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <label class="block text-xs md:text-sm mb-1 font-bold text-gray-800">Jenis Pesanan:</label>
                <select id="order-type" class="w-full p-2 md:p-2.5 mb-3 border border-gray-300 rounded cursor-pointer focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition text-sm md:text-base">
                    <option value="Makan Di Sini">Dine In</option>
                    <option value="Dibawa Pulang">Take Away</option>
                </select>

                <label class="block text-xs md:text-sm mb-1 font-bold text-gray-800">Nama Pemesan:</label>
                <input type="text" id="delivery-name" placeholder="Masukkan nama Anda" class="w-full p-2 md:p-2.5 mb-3 border border-gray-300 rounded focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition text-sm md:text-base">
                
                <label class="block text-xs md:text-sm mb-1 font-bold text-gray-800">Nomor HP:</label>
                <input type="tel" id="delivery-phone" placeholder="Contoh: 081234567xx" class="w-full p-2 md:p-2.5 mb-3 border border-gray-300 rounded focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition text-sm md:text-base">
                
                <div id="dynamic-address-area">
                    <label class="block text-xs md:text-sm mb-1 font-bold text-gray-800">Nomor Meja:</label>
                    <input type="number" id="delivery-address" placeholder="Contoh: 05" class="w-full p-2 md:p-2.5 border border-gray-300 rounded focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition text-sm md:text-base">
                </div>
            </div>

            <button id="btn-next-to-billing" class="w-full mt-5 bg-green-800 text-white border-none py-3 rounded-md font-bold text-base md:text-lg cursor-pointer hover:bg-green-700 transition shadow-md">
                Next
            </button>
        </div>
    </div>

    <!-- BILLING BOX -->
    <div id="billing-box" class="hidden-section flex justify-center animate-luxury px-4">
        <div class="bg-white rounded-xl shadow-lg text-left p-5 md:p-8 w-full max-w-lg border-2 border-gray-200">
            
            <h3 class="text-green-800 font-sans font-bold mt-0 text-center text-xl md:text-2xl">Struk Rincian Pesanan</h3>
            <div class="text-center mb-4 text-gray-400 tracking-widest text-xs">- - - - - - - - - - - - - - - - -</div>
            
            <div id="invoice-customer-info" class="text-xs md:text-sm text-gray-500 mb-4 leading-relaxed"></div>
            
            <div class="border-t border-dashed border-gray-300 mb-4"></div>

            <div id="billing-items"></div>
            
            <div class="border-t-2 border-dashed border-gray-300 pt-4 mt-4">
                <div class="flex justify-between mb-2 text-sm md:text-base">
                    <span>Subtotal Menu:</span>
                    <span id="bill-subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between mb-2 text-sm md:text-base">
                    <span>Ongkos Kirim:</span>
                    <span id="bill-shipping">Rp 0</span>
                </div>
                <div class="flex justify-between mb-2 text-sm md:text-base text-secondary italic">
                    <span>Pajak Resto (10%):</span>
                    <span id="bill-tax">Rp 0</span>
                </div>
                <div class="flex justify-between text-lg md:text-2xl text-green-800 border-t-2 border-green-800 pt-3 mt-3 font-bold">
                    <span>Total:</span>
                    <span id="bill-total">Rp 0</span>
                </div>
            </div>

            <div class="mt-6">
                <label for="payment-option" class="font-bold block mb-2 text-gray-800 text-sm md:text-base">
                    Pilih Metode Pembayaran:
                </label>
                <select id="payment-option" class="w-full p-2 md:p-2.5 border-2 border-green-800 rounded bg-white cursor-pointer focus:ring-1 focus:ring-green-800 outline-none transition text-sm md:text-base">
                    <option value="Cash">Tunai (Cash di Kasir)</option>
                    <option value="QRIS">QRIS (DANA/OVO/Gopay)</option>
                    <option value="E-Wallet">E-Wallet</option>
                </select>
            </div>
            
            <button id="btn-checkout" class="w-full mt-6 bg-green-800 text-white border-none py-3 rounded-md font-bold text-base md:text-lg cursor-pointer hover:bg-green-700 transition shadow-md">
                Konfirmasi & Bayar Selesai
            </button>
        </div>
    </div>

    <!-- SUCCESS SCREEN -->
    <div id="success-screen" class="success-modal hidden-section fixed inset-0 bg-black/60 flex justify-center items-center z-[10000] p-4">
        <div class="bg-white p-6 md:p-10 rounded-2xl text-center max-w-sm w-full shadow-2xl animate-luxury">
            <div class="text-5xl md:text-6xl mb-4">✔️</div>
            <h2 class="text-2xl md:text-3xl text-primary m-0 mb-2">Pembayaran Berhasil!</h2>
            <p class="text-sm md:text-base text-gray-500 mb-5">Pesanan Anda telah diterima restoran dan sedang diproses.</p>
            <div class="bg-green-50 border border-dashed border-green-800 p-4 rounded-lg text-left mb-6">
                <p class="my-1 text-xs md:text-sm"><strong>No. Pesanan:</strong> <span id="inv-id">AMR-982138</span></p>
                <p class="my-1 text-xs md:text-sm"><strong>Estimasi Waktu:</strong> 20 - 30 Menit</p>
            </div>
            <button id="btn-close-success" class="bg-green-800 text-white border-none w-full py-3 rounded-lg font-bold text-sm md:text-base cursor-pointer hover:bg-green-700 transition">Selesai</button>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-primary text-light text-center py-4 md:py-5 text-xs md:text-sm">
        <p>&copy; 2026 Amor de Koffie. All Rights Reserved.</p>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>