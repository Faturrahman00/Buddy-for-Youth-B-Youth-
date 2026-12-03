<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Konsultasi extends Model
{
    use HasFactory;

    protected $table = 'konsultasi';
    protected $primaryKey = 'id_konsultasi';

    protected $fillable = [
        'id_psikolog',
        'id_siswa',
        'tanggal_pengajuan',
        'tanggal_konsultasi',
        'waktu_mulai',
        'waktu_selesai',
        'status_booking',
        'link_zoom',
        'topik_pembahasan',
        'catatan_evaluasi',
        'alasan_tolak',
    ];

    // Fallback accessor untuk kompatibilitas jika ada komponen yang memanggil ->catatan
    public function getCatatanAttribute(): ?string
    {
        return $this->catatan_evaluasi ?: $this->topik_pembahasan;
    }

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_konsultasi' => 'date:Y-m-d',
    ];

    public function psikolog(): BelongsTo
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog', 'id_psikolog');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}
