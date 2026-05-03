<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;
use App\Models\Event; 
use Illuminate\Support\Facades\Storage;

class PendaftarController extends Controller
{
    public function store(Request $request) {
        // 1. Validasi Input Dasar
        $rules = [
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'event_name' => 'required',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ];

        // TAMBAHAN: Cek apakah event ini berbayar. Jika iya, bukti_pembayaran jadi 'required'
        $event = Event::where('title', $request->event_name)->first();
        if ($event && $event->price > 0) {
            $rules['bukti_pembayaran'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
        }

        $validated = $request->validate($rules);

        // 2. Cek apakah ada file bukti pembayaran yang diupload
        if ($request->hasFile('bukti_pembayaran')) {
            // Simpan file ke folder 'public/bukti_transfer'
            $path = $request->file('bukti_pembayaran')->store('bukti_transfer', 'public');
            // Pastikan path yang disimpan ke database adalah string path-nya
            $validated['bukti_pembayaran'] = $path;
        }

        // 3. Simpan ke Database
        Pendaftar::create($validated);

        return response()->json([
            'success' => true, 
            'message' => 'Pendaftaran Berhasil!'
        ]);
    }

    public function index()
    {
        $events = Event::all();

        // AMBIL PENDAFTAR YANG EVENT-NYA MASIH ACTIVE SAJA
        $activeEvents = Event::where('status', 'active')->pluck('title');
        $pendaftars = Pendaftar::whereIn('event_name', $activeEvents)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('admin', compact('events', 'pendaftars'));
    }

    public function destroy($id)
    
    {
        $pendaftar = Pendaftar::findOrFail($id);
        
        // Hapus file bukti pembayaran dari storage jika ada sebelum hapus data
        if ($pendaftar->bukti_pembayaran) {
            Storage::disk('public')->delete($pendaftar->bukti_pembayaran);
        }

        $pendaftar->delete();

        return back()->with('success', 'Data pendaftar berhasil dihapus!');
    }
}