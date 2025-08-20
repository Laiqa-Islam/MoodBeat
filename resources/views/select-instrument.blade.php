<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-8 text-center">Select Your Instrument</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Guitar Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-gray-700">
                <div class="bg-gradient-to-br from-orange-400 to-red-500 p-6">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto mb-4 bg-white bg-opacity-20 rounded-full flex items-center justify-center overflow-hidden">
                            <img src="/img/guitar.jpg" alt="Guitar" class="w-full h-full object-cover rounded-full">
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Guitar</h3>
                        <p class="text-white text-opacity-90">Create beautiful melodies with strings</p>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-6 text-center">
                        Express yourself with acoustic and electric guitar sounds. Perfect for creating emotional melodies and powerful riffs.
                    </p>
                    <a href="/guitar" 
                       class="block w-full bg-gradient-to-r from-orange-500 to-red-500 text-white text-center font-semibold py-3 px-6 rounded-xl hover:from-orange-600 hover:to-red-600 transition-all duration-200 transform hover:scale-105">
                        Start Playing Guitar
                    </a>
                </div>
            </div>

            <!-- Piano Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-gray-700">
                <div class="bg-gradient-to-br from-blue-400 to-purple-500 p-6">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto mb-4 bg-white bg-opacity-20 rounded-full flex items-center justify-center overflow-hidden">
                            <img src="/img/piano.jpg" alt="Piano" class="w-full h-full object-cover rounded-full">
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Piano</h3>
                        <p class="text-white text-opacity-90">Compose with classical elegance</p>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-6 text-center">
                        Discover the timeless beauty of piano music. From classical to contemporary, create stunning compositions.
                    </p>
                    <a href="/piano" 
                       class="block w-full bg-gradient-to-r from-blue-500 to-purple-500 text-white text-center font-semibold py-3 px-6 rounded-xl hover:from-blue-600 hover:to-purple-600 transition-all duration-200 transform hover:scale-105">
                        Start Playing Piano
                    </a>
                </div>
            </div>
        </div>

        <!-- Back to Mood Selection -->
        <div class="text-center mt-12">
            <a href="/select-mood" 
               class="inline-flex items-center text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Mood Selection
            </a>
        </div>
    </div>
</x-app-layout>