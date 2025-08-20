<?php

namespace App\Http\Controllers;

use App\Models\UserTrack;
use App\Models\MixSession;
use App\Models\SoundEffect;
use App\Models\Vocal;
use Illuminate\Http\Request;
use function Pest\Laravel\get;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MixerController extends Controller
{
    public function index(Request $request)
    {
        $trackIds = $request->input('track_ids', []);
        $userTrackIds = $request->input('user_track_ids', []);

        // System tracks already selected
        $initialTracks = SoundEffect::with('mood')->whereIn('id', $trackIds)->get();

        // User tracks already selected
        $initialUserTracks = UserTrack::whereIn('id', $userTrackIds)->get();

        $mood = null;
        if ($initialTracks->isNotEmpty() && $initialTracks->first()->mood) {
            $mood = $initialTracks->first()->mood->name;
        }

        // All tracks with the same mood (based on related mood name)
        $allMoodTracks = SoundEffect::whereHas('mood', function ($query) use ($mood) {
            $query->where('name', $mood);
        })->get();

        // Prepare system tracks data
        $tracks = $initialTracks->map(function ($track) {
            return [
                'id' => $track->id,
                'name' => $track->name,
                'file_path' => asset($track->file_path),
                'duration' => $track->duration,
                'type' => 'system'
            ];
        });

        // Prepare user tracks data
        $userTracks = $initialUserTracks->map(function ($track) {
            return [
                'id' => $track->id,
                'name' => $track->track_name,
                'file_path' => asset($track->file_path),
                'duration' => null, // User tracks don't have duration stored
                'type' => 'user'
            ];
        });

        // Combine all selected tracks
        $allSelectedTracks = $tracks->concat($userTracks);

        $additionalTracks = $allMoodTracks->filter(fn($track) => !in_array($track->id, $trackIds))->map(function ($track) {
            return [
                'id' => $track->id,
                'name' => $track->name,
                'file_path' => asset($track->file_path),
                'duration' => $track->duration,
            ];
        });

        // dd($additionalTracks);

        return view('mixer', [
            'tracks' => $allSelectedTracks,
            'moodName' => ucfirst($mood),
            'alreadyAddedTrackIds' => $trackIds,
            'additionalTracks' => $additionalTracks,
        ]);
    }


    public function addTrack(Request $request)
    {
        $trackId = $request->input('track_id');
        $trackType = $request->input('track_type', 'system');

        if ($trackType === 'user') {
            $track = UserTrack::findOrFail($trackId);
            $trackData = [
                'id' => $track->id,
                'name' => $track->track_name,
                'file_path' => asset($track->file_path),
                'duration' => null,
                'type' => 'user'
            ];
        } else {
            $track = SoundEffect::findOrFail($trackId);
            $trackData = [
                'id' => $track->id,
                'name' => $track->name,
                'file_path' => asset($track->file_path),
                'duration' => $track->duration,
                'type' => 'system'
            ];
        }

        $html = view('components.track-block', ['track' => $trackData])->render();

        return response()->json([
            'html' => $html,
            'track' => $trackData,
        ]);
    }

    public function saveMixSession(Request $request)
    {
        $request->validate([
            'mix_name' => 'required|string|max:255',
            'mix_file' => 'required|file|mimes:wav,mp3,ogg',
        ]);

        $user = $request->user();
        $mixName = $request->input('mix_name');
        $file = $request->file('mix_file');

        // Store file in storage/app/public/mix-sessions
        $filePath = $file->store('mix-sessions', 'public');

        // Create MixSession entry
        $mixSession = \App\Models\MixSession::create([
            'user_id' => $user->id,
            'title' => $mixName,
            'file_path' => 'storage/' . $filePath,
        ]);

        if ($mixSession) {
            return response()->json(['success' => true, 'id' => $mixSession->id]);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to save mix session.'], 500);
        }
    }

    public function deleteMixSession(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);
        $id = $request->input('id');
        $mixSession = MixSession::findOrFail($id);
        if ($mixSession) {
            Storage::disk('public')->delete($mixSession->file_path);
            $mixSession->delete();
            return response()->json(['success' => true, 'message' => 'Mix session deleted successfully.']);
        }
    }

    /**
     * Display user's mix sessions.
     *
     * @return \Illuminate\View\View
     */
    public function userCreations()
    {
        $mixSessions = MixSession::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $vocals = Vocal::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $userTracks = UserTrack::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('userMixTracks', compact('mixSessions', 'vocals', 'userTracks'));
    }

   public function destroy($id)
{
    try {
        $vocal = MixSession::findOrFail($id);

        Storage::disk('public')->delete($vocal->file_path);
        $vocal->delete();

        return redirect()->route('user.creations')->with('success', 'Mix deleted successfully.');
    } catch (\Exception $e) {
         return redirect()->route('user.creations')->with('error', 'Failed to delete Mix.');
    }
}

}
