<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
     protected$fillable = [
        'id_admin',
        'nama',
        'no_telpon',
        'alamat',
    ];
    public function User()
    {
        return $this->belongsTo(User::class, 'name', 'id');
    }
}
