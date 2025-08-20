<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MixTrack extends Model
{
    use HasFactory;

    protected $fillable=['mix_session_id', 'sound_effect_id', 'volume', 'start_time', 'layer_order'];

    public function mixSession()
    {
        return $this->belongsTo(MixSession::class);
    }

    public function soundEffect()
    {
        return $this->belongsTo(SoundEffect::class);
    }
}
