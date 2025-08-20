<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use App\Models\Category;
use App\Models\UserTrack;
use App\Models\SoundEffect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TrackController extends Controller
{
    public function showMoodTracks($id)
    {
        $mood = Mood::findOrFail($id);

        $tracks = SoundEffect::with('category')
            ->where('mood_id', $id)
            ->get()
            ->groupBy(function ($track) {
                return $track->category->name;
            });

        // Get user's created tracks
        $userTracks = UserTrack::where('user_id', Auth::id())->get();

        return view('select-tracks', compact('mood', 'tracks', 'userTracks'));
    }

    public function addtrackGet()
    {
        $moods = Mood::all();
        $categories = Category::all();
        return view("admin.addtrack", [
            'moods' => $moods,
            'categories' => $categories
        ]);
    }

    public function addtrackPost(Request $request)
    {
        $validated = $request->validate([
            'mood_id' => 'required|exists:moods,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'duration' => 'required|numeric|min:0',
            'track_file' => 'required|file|mimes:mp3,wav,ogg|max:10240', // max 10MB for example
        ]);

        // Handle the uploaded audio file
        if ($request->hasFile('track_file')) {
            $file = $request->file('track_file');
            // Store file in 'public/sound_effects' folder (adjust as needed)
            $path = $file->store('sound_effects', 'public');
            // Prepend 'storage/' to match public asset path
            $dbPath = 'storage/' . $path;
        } else {
            return back()->withErrors(['track_file' => 'Audio file is required']);
        }

        // Create new SoundEffect record
        SoundEffect::create([
            'mood_id' => $validated['mood_id'],
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'duration' => $validated['duration'],
            'file_path' => $dbPath,
        ]);
        // dd('Reached addtrackPost', $request->all());
        // Redirect back with success message
        return redirect()->back()->with('success', 'Track added successfully.');
    }

    public function saveUserTrack(Request $request)
    {
        $validated = $request->validate([
            'track_name' => 'required|string|max:255',
            'audio_data' => 'required|string', // Base64 encoded audio data
        ]);

        try {
            // Decode base64 audio data
            $audioData = base64_decode(
                preg_replace('#^data:audio/\w+;base64,#i', '', $validated['audio_data'])
            );

            // Generate unique filename
            $filename = 'user_track_' . time() . '_' . uniqid() . '.wav';

            // Save in storage/app/public/user_tracks
            $filePath = 'user_tracks/' . $filename;
            Storage::disk('public')->put($filePath, $audioData);

            // Create UserTrack record
            UserTrack::create([
                'user_id' => Auth::id(),
                'track_name' => $validated['track_name'],
                'file_path' => 'storage/' . $filePath, // for public access via storage:link
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Track saved successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save track: ' . $e->getMessage()
            ], 500);
        }
    }
    public function deleteUserTrack(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:user_tracks,id',
        ]);
        $userTrack = UserTrack::findOrFail($validated['id']);
        $userTrack->delete();
        return response()->json([
            'success' => true,
            'message' => 'Track deleted successfully!'
        ]);
    }

    public function tracklist()
    {
        $tracks = SoundEffect::with(['mood','category'])->get();
        return view('admin.tracklist', compact('tracks'));
    }

    public function edittrackGet($id)
    {
        $moods = Mood::all();
        $categories = Category::all();
        $track = SoundEffect::findOrFail($id);
        return view('admin.edittrack', compact('track', 'moods', 'categories'));
    }

    public function edittrackPost(Request $request, $id)
    {
        $track = SoundEffect::findOrFail($id);
        $validated = $request->validate([
            'mood_id' => 'required|exists:moods,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'duration' => 'required|numeric|min:0',
            'track_file' => 'nullable|file|mimes:mp3,wav,ogg|max:10240', // max 10MB for example
        ]);
        $track->update($validated);
        return redirect()->route('tracklist')->with('success', 'Track updated successfully.');  
    }


    public function deletetrack(Request $request, $id)
    {
        $track = SoundEffect::findOrFail($id);
        $track->delete();
        return redirect()->route('tracklist')->with('success', 'Track deleted successfully.');
    }

    
    public function destroy($id)
    {
        try {
            $track = UserTrack::findOrFail($id);

            Storage::disk('public')->delete($track->file_path);
            $track->delete();

            return redirect()->route('user.creations')->with('success', 'Track deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('user.creations')->with('error', 'Failed to delete track.');
        }
    }
}
