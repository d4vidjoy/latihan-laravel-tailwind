@extends('layout')

@section('judul', $title)

@section('isi_halaman')
  <div class="max-w-4xl mx-auto px-4 mt-10">
    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Tentang Saya</h1>
        <p class="text-gray-600 leading-relaxed mb-4">
            Halo! Saya adalah seorang pengembang web yang bersemangat menggunakan teknologi terbaru seperti Laravel dan Tailwind CSS.
        </p>
        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
            <h3 class="font-bold text-blue-800">Kontak Cepat:</h3>
            <p class="text-blue-600">{{ $nama }} - {{ $email }}</p>
        </div>
    </div>
  </div>
@endsection