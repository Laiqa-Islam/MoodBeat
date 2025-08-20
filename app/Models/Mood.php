<?php

namespace App\Models;

use App\Models\SoundEffect;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mood extends Model
{
     use HasFactory;

     protected $fillable=['name'];

    public function soundEffects()
    {
        return $this->hasMany(SoundEffect::class);
    }

    public function mixSessions()
    {
        return $this->hasMany(MixSession::class);
    }
}
