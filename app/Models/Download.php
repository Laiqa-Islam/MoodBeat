<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Download extends Model
{
    use HasFactory;

    protected $fillable=['user_id', 'mix_session_id', 'downloaded_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mixSession()
    {
        return $this->belongsTo(MixSession::class);
    }
}
