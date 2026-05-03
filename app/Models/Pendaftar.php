<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    use HasFactory;

    protected $table = 'pendaftars';

    protected $fillable = [
        'nama',
        'email',
        'event_name',
        'bukti_pembayaran', // TAMBAHAN: Agar file bukti bisa disimpan
    ];

    protected $dates = ['created_at', 'updated_at'];

    // TAMBAHKAN INI: Relasi ke model Event berdasarkan nama event
    public function event()
    {
        // Kita hubungkan kolom 'event_name' di pendaftars ke kolom 'title' di events
        return $this->belongsTo(Event::class, 'event_name', 'title');
    }
}