<x-app-layout>
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition
            class="fixed top-5 right-5 bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg z-50">
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition
            class="fixed top-5 right-5 bg-red-500 text-white px-4 py-3 rounded-lg shadow-lg z-50">
            <span class="font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900 py-8">
        <div class="container mx-auto px-4">

            <!-- Page Title -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 flex items-center justify-center">
                    <span class="mr-4">🎵</span>
                    Your Mixes, Tracks & Vocals
                </h1>
                <p class="text-gray-300 text-lg max-w-2xl mx-auto">
                    Manage your saved mixes, tracks and recorded vocals. Add or render vocals with your tracks.
                </p>
            </div>

            <!-- Mix Sessions -->
            <h2 class="text-2xl font-bold text-white mb-6">🎶 Mix Sessions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @forelse ($mixSessions as $mix)
                    <div
                        class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-6 hover:shadow-blue-500/20 hover:border-blue-400/30 transition-all duration-300">
                        <h3 class="text-xl font-semibold text-white mb-4">{{ $mix->title }}</h3>
                        <div class="mb-4">
                            <audio controls src="{{ asset($mix->file_path) }}" class="w-full mb-4"></audio>
                        </div>
                        <div class="flex justify-between items-center space-x-2">
                            <span class="text-sm text-gray-400">Created: {{ $mix->created_at->format('M d, Y') }}</span>
                            <div class="flex space-x-2">
                                <a href="{{ route('record-vocals', ['mix_id' => $mix->id]) }}"
                                    class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all duration-200">
                                    Add Vocals
                                </a>
                                <form method="POST" action="{{ route('delete-mix', $mix->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-200">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <div
                            class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-8 max-w-2xl mx-auto">
                            <h3 class="text-xl font-semibold text-white mb-4">No Mix Tracks Found</h3>
                            <p class="text-gray-300 mb-6">You haven't created any mix tracks yet. Start by selecting a
                                mood and creating your first mix!</p>
                            <a href="{{ route('select-mood') }}"
                                class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition transform duration-200 inline-block">
                                Create Your First Mix
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- User Vocals -->
            <h2 class="text-2xl font-bold text-white mb-6">🎤 Your Vocals</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @forelse ($vocals as $vocal)
                    <div
                        class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-6 hover:shadow-green-500/20 hover:border-green-400/30 transition-all duration-300">
                        <h3 class="text-xl font-semibold text-white mb-4">{{ $vocal->name ?? 'Untitled Vocal' }}</h3>
                        <div class="mb-4">
                            <audio controls src="{{ asset($vocal->file_path) }}" class="w-full mb-4"></audio>
                        </div>
                        <div class="flex justify-between items-center space-x-2">
                            <span class="text-sm text-gray-400">Created:
                                {{ $vocal->created_at->format('M d, Y') }}</span>
                            <div class="flex space-x-2">
                                <a href="{{ route('render-vocals-track', ['vocal_id' => $vocal->id]) }}"
                                    class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200">
                                    Render with Tracks
                                </a>
                                <form method="POST" action="{{ route('delete-vocal', $vocal->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-200">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <div
                            class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-8 max-w-2xl mx-auto">
                            <h3 class="text-xl font-semibold text-white mb-4">No Vocals Found</h3>
                            <p class="text-gray-300 mb-6">You haven't recorded any vocals yet. Try adding vocals to one
                                of your mixes.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- User Tracks -->
            <h2 class="text-2xl font-bold text-white mb-6">🎤 Your Tracks</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($userTracks as $track)
                    <div
                        class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-6 hover:shadow-green-500/20 hover:border-green-400/30 transition-all duration-300">
                        <h3 class="text-xl font-semibold text-white mb-4">{{ $track->track_name ?? 'Untitled Track' }}
                        </h3>
                        <div class="mb-4">
                            <audio controls src="{{ asset($track->file_path) }}" class="w-full mb-4"></audio>
                        </div>
                        <div class="flex justify-between items-center space-x-2">
                            <span class="text-sm text-gray-400">Created:
                                {{ $track->created_at->format('M d, Y') }}</span>
                            <div class="flex space-x-2">
                                <form method="POST" action="{{ route('delete-track', $track->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-200">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <div
                            class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-8 max-w-2xl mx-auto">
                            <h3 class="text-xl font-semibold text-white mb-4">No Tracks Found</h3>
                            <p class="text-gray-300 mb-6">You haven't created any tracks yet. Start by selecting an
                                instrument and creating your first track!</p>
                            <a href="{{ route('select-instrument') }}"
                                class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition transform duration-200 inline-block">
                                Create Your First Track
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
