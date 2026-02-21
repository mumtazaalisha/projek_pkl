<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pekerjaan extends Model
{
    

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_pekerjaan');
    }

    protected $fillable = [
    'nama_pekerjaan',
    'deskripsi',
];

}
