<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MixVocal extends Model
{
    use HasFactory;

    protected $fillable =['mix_session_id', 'vocal_id', 'volume', 'start_time'];

    public function mixSession()
    {
        return $this->belongsTo(MixSession::class);
    }

    public function vocal()
    {
        return $this->belongsTo(Vocal::class);
    }
}
