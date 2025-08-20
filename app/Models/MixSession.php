<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MixSession extends Model
{
    use HasFactory;

    protected $fillable=['user_id', 'mood_id', 'title', 'file_path'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mood()
    {
        return $this->belongsTo(Mood::class);
    }

    public function mixTracks()
    {
        return $this->hasMany(MixTrack::class);
    }

    public function mixVocals()
    {
        return $this->hasMany(MixVocal::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }
}
