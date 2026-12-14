<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
  // protected $table = 'tugas';

     protected $fillable = [
        'user_id',
        'tugas',
        'tanggal_mulia',
        'tanggal_selesai',
    ];
      public function user()
    {
        return $this->belongsTo(User::class);
    }
}
    