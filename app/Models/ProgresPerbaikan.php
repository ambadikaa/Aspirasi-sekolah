<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresPerbaikan extends Model
{
    protected $table = 'progres_perbaikan';
    protected $primaryKey = 'id_progres';

    protected $fillable = [
        'id_aspirasi',
        'keterangan_progres',
        'persentase',
    ];

    // Relasi ke aspirasi
    public function aspirasi()
    {
        return $this->belongsTo(Aspirasi::class, 'id_aspirasi', 'id_aspirasi');
    }
}
