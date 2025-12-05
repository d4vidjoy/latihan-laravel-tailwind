<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    // === HALAMAN PUBLIK ===
    public function index() {
        return view('latihan', [
            'nama' => "Syuja",
            'role' => "Full Stack Web Developer",
            'bio'  => "Data ini diambil REAL-TIME dari Database!",
            'proyek' => Project::all()
        ]);
    }

    public function about() {
        return view('about', ['title' => 'Tentang Saya', 'nama' => 'Syuja', 'email' => 'email@contoh.com']);
    }

    public function contact() {
        return view('contact', ['title' => 'Hubungi Saya']);
    }

    public function show($id) {
        $proyek = Project::findOrFail($id);
        return view('detail', ['proyek' => $proyek, 'title' => 'Detail: ' . $proyek->nama]);
    }

    // === HALAMAN ADMIN (CRUD) ===
    public function create() {
        return view('create', ['title' => 'Tambah Proyek']);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'nama' => 'required|min:3',
            'deskripsi' => 'required',
            'gambar' => 'required|image|max:2048',
        ]);

        $path = $request->file('gambar')->store('proyek', 'public');

        Project::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'gambar' => $path,
            'warna' => $request->warna ?? 'bg-white',
            'icon' => $request->icon ?? '📷',
        ]);

        return redirect()->route('home')->with('success', 'Data berhasil ditambahkan! 🎉');
    }

    public function edit($id) {
        return view('edit', ['title' => 'Edit Proyek', 'proyek' => Project::findOrFail($id)]);
    }

    public function update(Request $request, $id) {
        $proyek = Project::findOrFail($id);
        
        $data = $request->validate([
            'nama' => 'required|min:3',
            'deskripsi' => 'required',
            'warna' => 'nullable',
        ]);

        if ($request->hasFile('gambar')) {
            if($proyek->gambar) Storage::disk('public')->delete($proyek->gambar);
            $data['gambar'] = $request->file('gambar')->store('proyek', 'public');
        }

        $proyek->update($data);
        return redirect()->route('home')->with('success', 'Data berhasil diperbarui! ✅');
    }

    public function destroy($id) {
        $proyek = Project::findOrFail($id);
        if($proyek->gambar) Storage::disk('public')->delete($proyek->gambar);
        $proyek->delete();
        return redirect()->route('home')->with('success', 'Data berhasil dihapus! 🗑️');
    }

    public function kirimEmail(Request $request) {
        // 1. Validasi Input
        $validated = $request->validate([
            'email' => 'required|email',
            'pesan' => 'required|min:5'
        ]);

        $data = [
            'email' => $request->email,
            'pesan' => $request->pesan
        ];

        Mail::to('portofoliotes@gmail.com')->send(new ContactMail($data));

        // 4. Kembali dengan notifikasi
        return redirect()->route('contact')->with('success', 'Pesan berhasil dikirim! 🚀');
    }
}