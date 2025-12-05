@extends('layout')

@section('judul', $title)

@section('isi_halaman')
<div class="max-w-4xl mx-auto px-4 mt-10 mb-20">
    
    <a href="{{ route('home') }}" class="inline-block mb-6 text-gray-500 hover:text-blue-600 transition font-medium">
        ← Kembali ke Profil
    </a>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        
        <div class="h-64 w-full bg-gray-100 flex items-center justify-center overflow-hidden">
            @if($proyek->gambar)
                <img src="{{ asset('storage/' . $proyek->gambar) }}" alt="{{ $proyek->nama }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full {{ $proyek->warna }} flex items-center justify-center">
                    <span class="text-8xl">{{ $proyek->icon }}</span>
                </div>
            @endif
        </div>

        <div class="p-8 md:p-12">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">
                {{ $proyek->nama }}
            </h1>

            <div class="flex items-center text-sm text-gray-500 mb-8">
                <span class="bg-gray-100 px-3 py-1 rounded-full font-medium">
                    Dibuat: {{ $proyek->created_at->format('d M Y') }}
                </span>
            </div>

            <div class="prose max-w-none text-gray-600 leading-loose text-lg whitespace-pre-line">
                {{ $proyek->deskripsi }}
            </div>

            @auth
            <div class="mt-10 pt-8 border-t border-gray-100 flex gap-4">
                <a href="{{ route('proyek.edit', $proyek->id) }}" class="bg-yellow-400 text-white px-6 py-3 rounded-xl font-bold hover:bg-yellow-500 transition shadow">
                    Edit Proyek
                </a>
                
                <form action="{{ route('proyek.destroy', $proyek->id) }}" method="POST" onsubmit="return confirm('Yakin hapus proyek ini?');">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-red-600 transition shadow">
                        Hapus Proyek
                    </button>
                </form>
            </div>
            @endauth
            </div>
    </div>
</div>
@endsection