<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Pendaftar; // TAMBAHAN: Import Model Pendaftar
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    // LANGSUNG KE FUNGSI-FUNGSI KAMU (TANPA __CONSTRUCT)
    public function index() {
        $events = Event::where('status', 'active')
                        ->latest() // Mengurutkan dari yang paling baru diinput
                        ->take(3)   // Hanya ambil 3 data
                        ->get();

        return view('welcome', compact('events'));
    }

    // Halaman Admin
    public function adminIndex() {
        $events = Event::latest()->get();
        
        // AMBIL JUDUL EVENT YANG AKTIF SAJA
        $activeEvents = Event::where('status', 'active')->pluck('title');

        // FILTER PENDAFTAR: Hanya ambil yang event_name-nya ada di daftar event aktif
        $pendaftars = Pendaftar::whereIn('event_name', $activeEvents)
                               ->latest()
                               ->get(); 
        
        return view('admin', compact('events', 'pendaftars'));
    }

    // Simpan Event Baru
    public function store(Request $request) {
    $request->validate([
        'title' => 'required',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'price' => 'required|numeric|min:0', // Tambahkan validasi harga
    ]);

    $path = $request->file('image')->store('events', 'public');

    Event::create([
        'title' => $request->title,
        'date' => $request->date,
        'time' => $request->time,
        'location' => $request->location,
        'price' => $request->price, // SIMPAN HARGA KE DATABASE
        'image' => $path,
    ]);

    return back()->with('success', 'Event berhasil ditambahkan!');
}

    // Ubah Status Event
    public function toggleStatus($id) {
        $event = Event::findOrFail($id);
        $event->status = ($event->status == 'active') ? 'inactive' : 'active';
        $event->save();
        return back();
    }

    // Menampilkan semua event untuk pengunjung (Aktif & Tidak Aktif)
    public function allEvents(Request $request) {
    $query = Event::query();

    // Filter berdasarkan kategori jika ada di URL (contoh: ?category=Lomba)
    if ($request->has('category')) {
        $query->where('category', $request->category);
    }

    $events = $query->orderBy('date', 'desc')->get(); // Tetap diurutkan dari yang paling baru
    return view('events', compact('events'));
}

    public function destroyPendaftar($id)
{
    // Cari data berdasarkan ID, kalau tidak ada langsung error 404
    $pendaftar = \App\Models\Pendaftar::findOrFail($id); 
    
    $pendaftar->delete();

    // Balik lagi ke halaman admin dengan pesan sukses
    return back()->with('success', 'Data pendaftar berhasil dihapus!');
}

    // --- TAMBAHAN BARU: UPDATE EVENT ---
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        $request->validate([
            'title' => 'required',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'date' => $request->date,
            'time' => $request->time,
            'location' => $request->location,
            'price' => $request->price,
        ];

        if ($request->hasFile('image')) {
            // Hapus foto lama jika ada
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($data);

        return back()->with('success', 'Event berhasil diperbarui!');
    }

    // --- TAMBAHAN BARU: HAPUS EVENT ---
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        
        // Hapus file gambar dari storage
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }
        
        $event->delete();

        return back()->with('success', 'Event berhasil dihapus secara permanen!');
    }
}