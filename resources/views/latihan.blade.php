@extends('layout')

@section('judul', 'Portofolio ' . $nama)

@section('isi_halaman')

    {{-- 1. HERO SECTION (Bagian Atas) --}}
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 py-16 text-center">
            {{-- Foto Profil Inisial --}}
            <div class="mx-auto h-24 w-24 bg-blue-600 rounded-full flex items-center justify-center text-white text-4xl font-bold mb-4 shadow-lg">
                {{ substr($nama, 0, 1) }}
            </div>
            
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">{{ $nama }}</h1>
            <p class="text-xl text-blue-600 font-medium mt-2">{{ $role }}</p>
            <p class="mt-4 text-gray-500 max-w-2xl mx-auto">{{ $bio }}</p>

            <div class="mt-8 flex justify-center gap-4">
                <a href="#portfolio" class="bg-blue-600 text-white px-6 py-2 rounded-full font-semibold hover:bg-blue-700 transition shadow-md">
                    Lihat Karya
                </a>
            </div>
        </div>
    </div>

    {{-- 2. PORTFOLIO GRID (Daftar Proyek) --}}
    <div id="portfolio" class="max-w-6xl mx-auto px-4 py-16 mb-20">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Proyek Terbaru</h2>
                <p class="text-gray-500 mt-1">Koleksi hasil karya terbaik saya</p>
            </div>
            {{-- Tombol Tambah (Hanya muncul jika Login) --}}
            @auth
                <a href="{{ route('proyek.create') }}" class="text-blue-600 font-bold hover:underline">
                    + Kelola Proyek
                </a>
            @endauth
        </div>

        @if($proyek->isEmpty())
            <div class="text-center py-20 bg-white rounded-lg border border-dashed border-gray-300">
                <p class="text-gray-400 text-lg">Belum ada proyek yang ditambahkan.</p>
                @guest
                    <a href="{{ route('login') }}" class="text-blue-500 mt-2 inline-block hover:underline">Login sebagai Admin</a>
                @endguest
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($proyek as $item)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1 border border-gray-100">
                    
                    {{-- Gambar --}}
                    <div class="h-48 overflow-hidden bg-gray-100 relative group">
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                    </div>

                    {{-- Text --}}
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $item->nama }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                            {{ Str::limit($item->deskripsi, 100) }}
                        </p>
                        
                        <a href="{{ route('detail.proyek', $item->id) }}" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-800 text-sm">
                            Lihat Detail 
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

@endsection