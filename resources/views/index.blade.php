@extends('layouts.app')

@section('title', 'Local Look - Gaya Khas Nusantara')

@section('content')

    <header class="relative h-[90vh] bg-cover bg-center" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://asset.kompas.com/crops/ZEjGPUpWPCY1VOlHr-b8TVu95NQ=/0x0:1000x667/1200x800/data/photo/2024/01/21/65abfedd4b4c7.jpg');" role="banner">
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center text-white p-4">
            <h1 class="font-heading font-bold text-5xl md:text-7xl mb-4">Temukan Gaya, Dukung Lokal</h1>
            <p class="text-lg md:text-xl mb-8 max-w-2xl">Temukan koleksi eksklusif yang memadukan tren fashion terkini dengan keindahan budaya lokal.</p>

            <a href="{{ route('products.index') }}"
               class="bg-maroon text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-maroon-dark transition-all duration-300 transform hover:scale-105"
               role="button">
               Lihat Koleksi
            </a>
        </div>
    </header>

    <section id="about" class="py-20" aria-labelledby="about-title">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 id="about-title" class="font-heading text-4xl text-maroon mb-6 text-left">Tentang Local Look</h2>
                    <p class="mb-4"><strong>Local Look</strong> adalah platform digital...</p>
                    <p>Dengan menggabungkan kekuatan teknologi...</p>
                </div>
                <div class="text-center">
                    <img src="{{ asset('tentang.jpg') }}" class="w-full rounded-lg shadow-xl" alt="Tim Local Look" loading="lazy">
                </div>
            </div>
        </div>
    </section>

        {{-- BAGIAN BARU YANG DINAMIS --}}
    <section id="featured-products" class="py-20 bg-white" aria-labelledby="featured-products-title">
        <div class="container mx-auto px-4">
            <h2 id="featured-products-title" class="font-heading text-4xl text-maroon mb-12 text-center">Koleksi Unggulan Kami</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                
                {{-- 
                Kita gunakan @forelse untuk me-looping variabel $featuredProducts
                yang dikirim dari HomeController.
                --}}
                @forelse ($featuredProducts as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                        
                        {{-- Ganti 'src' dengan path gambar dari database --}}
                        <img src="{{ asset('storage/' . $product->image_url) }}" 
                            alt="{{ $product->name }}" 
                            class="w-full h-72 object-cover">
                            
                        <div class="p-6 text-center flex-grow flex flex-col">
                            {{-- Tampilkan nama produk --}}
                            <h3 class="font-semibold text-lg mb-2">{{ $product->name }}</h3>
                            
                            {{-- Tampilkan harga (gunakan number_format untuk format Rupiah) --}}
                            <p class="font-bold text-maroon text-xl mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            
                            {{-- Arahkan ke halaman detail produk menggunakan route() --}}
                            <a href="{{ route('products.show', $product->slug) }}" 
                            class="mt-auto bg-maroon text-white font-semibold py-2 px-6 rounded-full hover:bg-maroon-dark transition-colors">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                
                @empty
                    {{-- Ini akan tampil jika $featuredProducts kosong --}}
                    <div class="col-span-full text-center text-gray-500">
                        <p>Produk unggulan akan segera hadir!</p>
                    </div>
                @endforelse
                
            </div>
        </div>
    </section>

    @endsection

@push('scripts')
    @endpush
