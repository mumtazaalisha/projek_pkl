<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPekerjaan extends Model
{
    protected $table = 'user_pekerjaan';

    protected $fillable = [
        'user_id',
        'pekerjaan_id'
    ];
}
