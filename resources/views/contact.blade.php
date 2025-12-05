@extends('layout')

@section('judul', $title)

@section('isi_halaman')
  <div class="max-w-xl mx-auto px-4 mt-10">
    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 text-center">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
            📧
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Hubungi Saya</h1>
        
        <form action="{{ route('contact.send') }}" method="POST" class="space-y-4 text-left mt-6">
            @csrf  {{-- Wajib ada untuk keamanan --}}

            <div>
                <label class="block text-gray-700 font-medium mb-1">Email Pengirim</label>
                {{-- Tambahkan name="email" --}}
                <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-2 outline-none focus:border-blue-500" placeholder="tamu@contoh.com" required>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Pesan</label>
                {{-- Tambahkan name="pesan" --}}
                <textarea name="pesan" class="w-full border border-gray-300 rounded-lg px-4 py-2 h-32 outline-none focus:border-blue-500" placeholder="Halo, saya ingin kerjasama..." required></textarea>
            </div>
    
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                Kirim Pesan 🚀
            </button>
        </form>
    </div>
  </div>
@endsection