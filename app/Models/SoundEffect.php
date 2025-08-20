<?php

namespace App\Models;

use App\Models\MixTrack;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SoundEffect extends Model
{
    use HasFactory;

    protected $fillable=['mood_id', 'category_id', 'name', 'file_path', 'duration'];

    public function mood()
    {
        return $this->belongsTo(Mood::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function mixTracks()
    {
        return $this->hasMany(MixTrack::class);
    }
}
