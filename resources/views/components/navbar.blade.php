{{-- navbar.blade.php --}}

{{-- Tambahkan x-data pada elemen <nav> untuk mengelola state 'open' --}}
<nav class="bg-nude shadow-md sticky top-0 z-50 py-4" aria-label="Main navigation" x-data="{ open: false }">
    <div class="container mx-auto px-4 flex justify-between items-center">

        <a href="{{ route('home') }}" class="font-heading text-3xl font-bold text-maroon">
             <img src="{{ asset('lokalook-logo.png') }}" alt="Local Look Logo" class="h-24">
        </a>

        {{-- Tambahkan @click untuk mengubah state 'open' dan :aria-expanded dinamis --}}
        <button class="lg:hidden text-maroon text-2xl"
                @click="open = !open"
                :aria-expanded="open"
                aria-controls="navbarNav"
                aria-label="Toggle navigation">
            {{-- Tampilkan ikon close (X) atau bars berdasarkan state 'open' --}}
            <i class"fas" :class="open ? 'fa-times' : 'fa-bars'"></i>
        </button>

        {{--
          Ganti 'hidden' dengan 'x-show' untuk mobile.
          Gunakan 'lg:!flex' untuk memastikan ia terlihat di desktop (mengabaikan x-show).
          Tambahkan 'flex-col' dan 'w-full' untuk tampilan mobile-nya.
        --}}
        <div class="absolute lg:relative top-full left-0 w-full lg:w-auto
                    bg-nude lg:bg-transparent shadow-md lg:shadow-none
                    lg:flex flex-col lg:flex-row"
             id="navbarNav"
             x-show="open"
             @click.away="open = false"
             lg:!flex> {{-- !flex penting untuk override x-show di layar large --}}

            <ul class="flex flex-col lg:flex-row lg:items-center lg:ms-auto gap-6 p-4 lg:p-0" role="menu">
                <li role="none">
                    <a class="font-medium text-maroon hover:text-maroon-dark transition-colors" href="{{ route('home') }}" role="menuitem">Beranda</a>
                </li>
                <li role="none">
                    <a class="font-medium text-maroon hover:text-maroon-dark transition-colors" href="{{ route('products.index') }}" role="menuitem">Produk</a>
                </li>
                <li role="none" class="relative">
                    <a class="font-medium text-maroon hover:text-maroon-dark transition-colors" href="{{ route('cart.index') }}" role="menuitem" aria-label="Keranjang Belanja">
                        Keranjang
                        <span id="cart-badge" class="absolute -top-2 -right-4 bg-maroon text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center hidden" aria-live="polite">0</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
