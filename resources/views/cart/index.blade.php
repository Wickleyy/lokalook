{{-- resources/views/cart/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Keranjang Belanja - Local Look')

@section('content')

<div class="bg-nude py-20">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-4xl text-maroon mb-12 text-center">Keranjang Belanja Anda</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            {{-- Daftar Item Keranjang (Kolom Kiri/Utama) --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    
                    {{-- 
                      Kita akan gunakan @forelse lagi di sini.
                      Nanti ini akan di-loop dari data Cart (session atau database)
                    --}}
                    @forelse ($cartItems as $item) {{-- $cartItems akan kita siapkan nanti --}}
                        <div class="flex flex-col md:flex-row items-center justify-between py-4 border-b">
                            <div class="flex items-center mb-4 md:mb-0">
                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded-md mr-6">
                                <div>
                                    <h3 class="font-semibold text-lg">{{ $item->product->name }}</h3>
                                    <p class="text-gray-600">Harga: Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                {{-- Input Kuantitas --}}
                                <input type="number" value="{{ $item->quantity }}" min="1" class="w-16 text-center border-gray-300 rounded-md shadow-sm mr-4">
                                
                                {{-- Tombol Hapus --}}
                                <button class="text-red-500 hover:text-red-700" aria-label="Hapus item">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        {{-- Tampilan Keranjang Kosong --}}
                        <div class_alias="text-center py-12">
                            <p class="text-2xl text-gray-500">Keranjang Anda masih kosong.</p>
                            <a href="{{ route('products.index') }}" class="mt-6 inline-block bg-maroon text-white font-semibold py-3 px-8 rounded-full hover:bg-maroon-dark transition-all">
                                Mulai Belanja
                            </a>
                        </div>
                    @endforelse

                </div>
            </div>

            {{-- Ringkasan Belanja (Kolom Kanan/Sidebar) --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-32">
                    <h2 class="font-heading text-2xl text-maroon mb-6 border-b pb-4">Ringkasan Belanja</h2>
                    
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">Rp 0</span> {{-- Nanti dinamis --}}
                    </div>
                    <div class="flex justify-between mb-6">
                        <span class="text-gray-600">Ongkos Kirim</span>
                        <span class="font-semibold">Rp 0</span> {{-- Nanti dinamis --}}
                    </div>

                    <div class="flex justify-between font-bold text-xl mb-6 pt-4 border-t">
                        <span>Total</span>
                        <span class="text-maroon">Rp 0</span> {{-- Nanti dinamis --}}
                    </div>

                    <a href="#" class="w-full text-center bg-maroon text-white font-semibold py-3 px-8 rounded-full hover:bg-maroon-dark transition-all block">
                        Lanjut ke Checkout
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection