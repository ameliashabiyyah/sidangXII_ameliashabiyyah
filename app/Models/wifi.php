<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class wifi extends Model
{
  protected$fillable = [
        'id_pelanggan',
        'nama_wifi',
        'password',
        'id_m_b_p_s',
        'waktu_tenggang',
    ];
    public function M_b_p_s()
    {
        return $this->belongsTo(m_b_p_s::class, 'id_m_b_p_s', 'id');
    }
    public function Pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id');
    }
}
