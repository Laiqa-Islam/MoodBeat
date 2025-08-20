<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vocal extends Model
{
     use HasFactory;

     protected $fillable=['user_id', 'name', 'file_path', 'duration'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mixVocals()
    {
        return $this->hasMany(MixVocal::class);
    }
}
