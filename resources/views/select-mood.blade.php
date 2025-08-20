<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900 py-8">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 flex items-center justify-center">
                    <span class="mr-4">🎵</span>
                    Select Your Mood
                </h1>
                <p class="text-gray-300 text-lg max-w-2xl mx-auto">
                    Choose a mood that matches how you're feeling, or create your own custom track below.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 mb-16">
                @foreach ($moods as $mood)
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-6 hover:shadow-blue-500/20 hover:border-blue-400/30 transition-all duration-300">
                        <form action="/mood/{{ $mood->id }}/tracks" method="GET" class="w-full">
                            <button 
                                type="submit" 
                                class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-xl font-semibold py-5 px-6 rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition transform duration-200 flex items-center justify-center"
                            >
                                <span class="mr-2">🎼</span> {{ $mood->name }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <!-- Create your own track section -->
            <div class="mt-16">
                <div class="flex items-center mb-8">
                    <div class="flex-1 border-t border-gray-600"></div>
                    <h3 class="text-2xl font-bold text-white px-6">Create Your Own</h3>
                    <div class="flex-1 border-t border-gray-600"></div>
                </div>
                <div class="text-center">
                    <p class="text-gray-300 text-lg max-w-2xl mx-auto mb-8">
                        Want to make something unique? Create your own custom track with our instruments.
                    </p>
                    <a href="/select-instrument" 
                       class="inline-block bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white text-lg font-bold py-4 px-12 rounded-xl shadow-lg transition-all duration-300 transform hover:scale-105">
                        Create Your Own Track
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
