<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pekerja extends Model
{


    protected $table = 'form_data';

      // tambahkan kolom yang boleh di-mass-assignment
    protected $fillable = [
        'nama',
        'email',
        'hp',
        'posisi',
    ];

    

}
