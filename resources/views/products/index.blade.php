{{-- resources/views/products/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Semua Produk - Local Look')

@section('content')

<div class="bg-white py-20">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-4xl text-maroon mb-12 text-center">Semua Koleksi Kami</h1>

        {{-- Filter dan Urutkan (Tambahan nanti) --}}
        {{-- <div class="mb-8 flex justify-between">
            <select class="border-gray-300 rounded-md">
                <option>Kategori</option>
            </select>
            <select class="border-gray-300 rounded-md">
                <option>Urutkan: Terbaru</option>
            </select>
        </div> --}}

        {{-- 
          Kita gunakan @forelse di sini. 
          Ini akan me-looping $products JIKA ADA.
          Jika $products kosong, ia akan menjalankan bagian @empty.
          Ini akan kita isi dengan data dari database nanti.
        --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    
                    {{-- Ganti 'src' dengan gambar produk dinamis --}}
                    <img src="{{ asset('storage/' . $product->image_url) }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-72 object-cover">
                         
                    <div class="p-6 text-center flex-grow flex flex-col">
                        <h3 class="font-semibold text-lg mb-2">{{ $product->name }}</h3>
                        
                        {{-- Format harga --}}
                        <p class="font-bold text-maroon text-xl mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        
                        {{-- Arahkan ke halaman detail produk --}}
                        <a href="{{ route('products.show', $product->slug) }}" 
                           class="mt-auto bg-maroon text-white font-semibold py-2 px-6 rounded-full hover:bg-maroon-dark transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                {{-- Ini akan tampil jika tidak ada produk di database --}}
                <div class="col-span-full text-center text-gray-500 py-12">
                    <p class="text-2xl mb-4">Yah, koleksi belum tersedia.</p>
                    <p>Silakan cek kembali nanti!</p>
                </div>
            @endforelse
        </div>

        {{-- Untuk Pagination Nanti --}}
        <div class="mt-12">
            {{-- {{ $products->links() }} --}}
        </div>

    </div>
</div>

@endsection