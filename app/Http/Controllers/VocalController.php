<?php

namespace App\Http\Controllers;

use App\Models\Vocal;
use App\Models\MixSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VocalController extends Controller
{
    /**
     * Show the vocal recording interface.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('recordVocals');
    }

    /**
     * Store a newly recorded vocal.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        Log::debug('Vocal store request received', [
            'input' => $request->all(),
            'files' => $request->file('vocal_file') ? [
                'name' => $request->file('vocal_file')->getClientOriginalName(),
                'mime' => $request->file('vocal_file')->getClientMimeType(),
                'extension' => $request->file('vocal_file')->getClientOriginalExtension(),
                'size' => $request->file('vocal_file')->getSize()
            ] : null,
            'user_id' => Auth::id(),
            'headers' => $request->headers->all(),
        ]);

        try {
            $request->validate([
                'vocal_name' => 'required|string|max:255',
                'vocal_file' => 'required|file|mimes:wav,mp3,ogg,webm'
            ]);


            if (!Auth::check()) {
                throw new \Exception('User not authenticated');
            }

            $file = $request->file('vocal_file');
            $fileName = time() . '_' . str_replace(' ', '_', $request->vocal_name) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('vocals', $fileName, 'public');

            $vocal = \App\Models\Vocal::create([
                'user_id' => Auth::id(),
                'name' => $request->vocal_name,
                'file_path' => 'storage/' . $filePath,
                'duration' => 0
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vocal saved successfully',
                'vocal' => $vocal
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to save vocal', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save vocal: ' . $e->getMessage(),
                'exception' => get_class($e),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null,
            ], 500);
        }
    }

    /**
     * Show the render vocals with track interface.
     *
     * @return \Illuminate\View\View
     */
    public function renderWithTrack()
    {
        return view('renderVocalsTracks');
    }

    /**
     * Get user's saved vocals.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserVocals()
    {
        try {
            $vocals = Vocal::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($vocal) {
                    return [
                        'id' => $vocal->id,
                        'name' => $vocal->name,
                        'url' => asset($vocal->file_path),
                        'created_at' => $vocal->created_at
                    ];
                });

            return response()->json([
                'success' => true,
                'vocals' => $vocals
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load vocals: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's saved tracks (mix sessions).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserTracks()
    {
        try {
            $tracks = MixSession::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($track) {
                    return [
                        'id' => $track->id,
                        'name' => $track->title,
                        'url' => asset($track->file_path),
                        'created_at' => $track->created_at
                    ];
                });

            return response()->json([
                'success' => true,
                'tracks' => $tracks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load tracks: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the vocal recording interface for a specific mix.
     *
     * @param int $mix_id
     * @return \Illuminate\View\View
     */
    public function recordForMix($mix_id)
    {
        $mixSession = MixSession::findOrFail($mix_id);

        // Ensure the mix belongs to the authenticated user
        if ($mixSession->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('recordVocals', compact('mixSession'));
    }

    public function destroy($id)
    {
        try {
            $vocal = Vocal::findOrFail($id);

            Storage::disk('public')->delete($vocal->file_path);
            $vocal->delete();

            return redirect()->route('user.creations')->with('success', 'Vocal deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('user.creations')->with('error', 'Failed to delete vocal.');
        }
    }

}
