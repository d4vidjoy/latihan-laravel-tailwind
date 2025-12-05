@extends('layout')

@section('judul', $title)

@section('isi_halaman')
<div class="max-w-xl mx-auto px-4 mt-10">
    
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Tambah Proyek Baru</h1>

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r shadow-sm">
            <p class="font-bold">Oops! Ada kesalahan:</p>
            <ul class="list-disc ml-5 mt-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        
        <form action="{{ route('proyek.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            
            @csrf

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Proyek</label>
                <input type="text" name="nama" 
                    class="w-full border rounded-lg px-4 py-2 outline-none focus:ring-2 
                            @error('nama') border-red-500 focus:ring-red-200 @else border-gray-300 focus:ring-blue-500 @enderror"
                    placeholder="Contoh: Toko Bunga" 
                    value="{{ old('nama') }}"  >
                @error('nama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="w-full border border-gray-300 rounded-lg px-4 py-2 h-24 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Penjelasan singkat proyek..." required></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Upload Screenshot Proyek</label>
                <input type="file" name="gambar" class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-white focus:ring-2 focus:ring-blue-500">
                @error('gambar')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Warna Tema</label>
                <select name="warna" class="w-full border border-gray-300 rounded-lg px-4 py-2 outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="bg-blue-100 text-blue-500">Biru</option>
                    <option value="bg-green-100 text-green-500">Hijau</option>
                    <option value="bg-red-100 text-red-500">Merah</option>
                    <option value="bg-purple-100 text-purple-500">Ungu</option>
                    <option value="bg-yellow-100 text-yellow-500">Kuning</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition shadow-lg cursor-pointer mt-4">
                Simpan Proyek
            </button>

        </form>
    </div>
</div>
@endsection