@extends('layout')

@section('judul', 'Edit Proyek')

@section('isi_halaman')
<div class="max-w-xl mx-auto px-4 mt-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Proyek</h1>

    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        
        <form action="{{ route('proyek.update', $proyek->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Proyek</label>
                <input type="text" name="nama" value="{{ old('nama', $proyek->nama) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border border-gray-300 rounded-lg px-4 py-2 h-24 outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Ganti Gambar (Opsional)</label>
                
                @if($proyek->gambar)
                    <div class="mb-2">
                        <p class="text-xs text-gray-500 mb-1">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $proyek->gambar) }}" alt="Gambar Lama" class="h-20 w-auto rounded-md border">
                    </div>
                @endif

                <input type="file" name="gambar" class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-white focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Warna Tema</label>
                <select name="warna" class="w-full border border-gray-300 rounded-lg px-4 py-2 outline-none bg-white">
                    <option value="bg-blue-100 text-blue-500" {{ $proyek->warna == 'bg-blue-100 text-blue-500' ? 'selected' : '' }}>Biru</option>
                    <option value="bg-green-100 text-green-500" {{ $proyek->warna == 'bg-green-100 text-green-500' ? 'selected' : '' }}>Hijau</option>
                    <option value="bg-red-100 text-red-500" {{ $proyek->warna == 'bg-red-100 text-red-500' ? 'selected' : '' }}>Merah</option>
                    <option value="bg-yellow-100 text-yellow-500" {{ $proyek->warna == 'bg-yellow-100 text-yellow-500' ? 'selected' : '' }}>Kuning</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition shadow-lg cursor-pointer">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection