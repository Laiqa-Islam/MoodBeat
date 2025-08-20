<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900 py-8">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 flex items-center justify-center">
                    <span class="mr-4">🎼</span>
                    Select Tracks for Mood: <span class="ml-2 text-blue-300">{{ $mood->name }}</span>
                </h1>
                <p class="text-gray-300 text-lg max-w-2xl mx-auto">
                    Choose your favorite tracks to add to your mix. Preview and select from system and your own tracks below.
                </p>
            </div>
            <form action="/mixer" method="POST" class="space-y-10">
                @csrf
                @foreach ($tracks as $categoryName => $categoryTracks)
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-6 border-b border-white/20 pb-2 flex items-center gap-2">
                            <span class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-1 rounded-full text-lg">{{ $categoryName }}</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                            @foreach ($categoryTracks as $track)
                                <div class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-6 flex flex-col items-center">
                                    <h5 class="text-lg font-semibold text-white mb-4 text-center">{{ $track->name }}</h5>
                                    <audio controls src="{{ asset($track->file_path) }}" class="w-full mb-4"></audio>
                                    <div class="flex items-center gap-2">
                                        <input class="h-5 w-5 text-blue-500 rounded focus:ring-blue-500" type="checkbox" name="track_ids[]" value="{{ $track->id }}">
                                        <label class="text-gray-300">Add to mix</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                @if($userTracks->count() > 0)
                    <div class="mt-16">
                        <div class="flex items-center mb-8">
                            <div class="flex-1 border-t border-gray-600"></div>
                            <h3 class="text-2xl font-bold text-white px-6">Your Tracks</h3>
                            <div class="flex-1 border-t border-gray-600"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                            @foreach ($userTracks as $userTrack)
                                <div class="bg-gradient-to-br from-blue-800 via-indigo-700 to-blue-900 shadow-xl rounded-2xl border border-blue-400/30 p-6 flex flex-col items-center">
                                    <div class="flex items-center justify-between w-full mb-4">
                                        <h5 class="text-lg font-semibold text-blue-100 mb-0">{{ $userTrack->track_name }}</h5>
                                        <span class="text-xs text-blue-200 bg-blue-900/60 px-2 py-1 rounded-full">Your Track</span>
                                    </div>
                                    <audio controls src="{{ asset($userTrack->file_path) }}" class="w-full mb-4"></audio>
                                    <div class="flex items-center gap-2">
                                        <input class="h-5 w-5 text-blue-400 rounded focus:ring-blue-400" type="checkbox" name="user_track_ids[]" value="{{ $userTrack->id }}">
                                        <label class="text-blue-100">Add to mix</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="text-center mt-12">
                    <button type="submit" class="bg-gradient-to-r from-green-500 to-blue-600 hover:from-green-600 hover:to-blue-700 text-white font-bold py-4 px-12 rounded-xl shadow-lg transition-all duration-300 transform hover:scale-105 text-lg">
                        Go to Mixer
                    </button>
                </div>
            </form>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const form = document.querySelector('form[action="/mixer"]');
                    form.addEventListener('submit', function (e) {
                        const trackCheckboxes = form.querySelectorAll('input[name="track_ids[]"]:checked');
                        const userTrackCheckboxes = form.querySelectorAll('input[name="user_track_ids[]"]:checked');
                        if (trackCheckboxes.length === 0 && userTrackCheckboxes.length === 0) {
                            e.preventDefault();
                            // Custom styled alert
                            const existingAlert = document.getElementById('track-alert');
                            if (!existingAlert) {
                                const alertDiv = document.createElement('div');
                                alertDiv.id = 'track-alert';
                                alertDiv.className = 'fixed top-8 left-1/2 transform -translate-x-1/2 bg-red-600 text-white px-6 py-4 rounded-xl shadow-2xl z-50 text-lg font-semibold flex items-center gap-3';
                                alertDiv.innerHTML = '<svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> You need to select at least one track to go to the mixer page.';
                                document.body.appendChild(alertDiv);
                                setTimeout(() => {
                                    alertDiv.classList.add('opacity-0');
                                    setTimeout(() => alertDiv.remove(), 600);
                                }, 2500);
                            }
                        }
                    });
                });
            </script>
        </div>
    </div>
</x-app-layout>
{{-- https://sounddino.com/en/effects/guitar/ --}}