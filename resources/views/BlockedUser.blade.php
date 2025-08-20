<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-red-900 to-gray-900 py-8 flex items-center justify-center">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-10 text-center">
                
                <div class="mb-6">
                    <span class="text-6xl">🚫</span>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    Account Disabled
                </h1>

                <p class="text-gray-300 text-lg mb-8">
                    Your account has been <span class="text-red-400 font-semibold">disabled</span> due to misuse of the platform or violation of our terms of service.
                </p>

                <p class="text-gray-400 text-base mb-10">
                    If you believe this is a mistake, please contact our support team for further assistance.
                </p>

                <a href="{{ route('contact') ?? '#' }}" 
                   class="inline-block bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white text-lg font-bold py-4 px-10 rounded-xl shadow-lg transition-all duration-300 transform hover:scale-105">
                    Contact Support
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
