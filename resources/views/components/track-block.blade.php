<div class="bg-gradient-to-r from-gray-50 to-white shadow-xl rounded-2xl p-6 border border-gray-300 relative group track-block" data-track-id="{{ $track['id'] }}">
    <div class="flex justify-between items-center mb-4">
        <div class="flex items-center gap-3">
            <strong class="text-xl font-semibold text-gray-800">{{ $track['name'] }}</strong>
            @if(isset($track['type']) && $track['type'] === 'user')
                <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Your Track</span>
            @endif
        </div>
        <div class="space-x-4">
            <button type="button" class="text-sm font-medium text-blue-600 underline mute-btn" onclick="toggleMute('{{ $track['id'] }}')" data-track-id="{{ $track['id'] }}">Mute</button>
            <button type="button" class="text-sm font-medium text-green-600 underline solo-btn" onclick="soloTrack('{{ $track['id'] }}')" data-track-id="{{ $track['id'] }}">Solo</button>
            <button type="button" class="text-sm font-medium text-red-600 underline" onclick="removeTrack('{{ $track['id'] }}')">Remove</button>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-9">
            <div id="waveform_{{ $track['id'] }}" class="w-full h-24 bg-gray-100 rounded-xl mb-2"></div>
            <div id="timeline_{{ $track['id'] }}" class="text-xs text-gray-500 mb-4"></div>
            <!-- Presets Section -->
            <div class="mt-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">Presets</label>
                <div class="flex flex-wrap gap-3">
                    <button type="button" class="preset-btn transition-all duration-150 text-xs font-semibold px-4 py-2 rounded-full shadow-sm bg-gradient-to-r from-gray-100 to-gray-200 hover:from-blue-200 hover:to-blue-300 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2"
                        onclick="handlePresetClick('{{ $track['id'] }}', 'lofi', this)" data-track-id="{{ $track['id'] }}">Lo-Fi</button>
                    <button type="button" class="preset-btn transition-all duration-150 text-xs font-semibold px-4 py-2 rounded-full shadow-sm bg-gradient-to-r from-gray-100 to-gray-200 hover:from-yellow-200 hover:to-yellow-300 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2"
                        onclick="handlePresetClick('{{ $track['id'] }}', 'bright', this)" data-track-id="{{ $track['id'] }}">Bright</button>
                    <button type="button" class="preset-btn transition-all duration-150 text-xs font-semibold px-4 py-2 rounded-full shadow-sm bg-gradient-to-r from-gray-100 to-gray-200 hover:from-purple-200 hover:to-purple-300 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:ring-offset-2"
                        onclick="handlePresetClick('{{ $track['id'] }}', 'dreamy', this)" data-track-id="{{ $track['id'] }}">Dreamy</button>
                </div>
            </div>
        </div>

        <div class="col-span-3 space-y-3">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Volume</label>
                <input type="range" min="-60" max="0" value="-10" step="1" id="volume_{{ $track['id'] }}" class="w-full h-2 bg-gray-300 rounded-lg cursor-pointer accent-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Delay</label>
                <div class="flex items-center gap-2">
                    @php
                        $maxTrackDuration = isset($track['duration']) && $track['duration'] !== null ? $track['duration'] : 30;
                        $delayLimit = max(0, floor($maxTrackDuration - 10));
                        // For user tracks, use a fixed delay limit
                        if(isset($track['type']) && $track['type'] === 'user') {
                            $delayLimit = 20; // 20 seconds for user tracks
                        }
                    @endphp

                    <input type="range" min="0" max="{{ $delayLimit }}" step="1"
                        value="0" id="start_{{ $track['id'] }}"
                        class="w-full h-2 bg-purple-300 rounded-lg cursor-ew-resize accent-purple-600"
                        oninput="delayChanged('{{ $track['id'] }}')">

                    <span id="delay_label_{{ $track['id'] }}" class="text-xs text-gray-600">0s</span>
                    <p class="text-xs text-gray-400 mt-1">Max delay: {{ $delayLimit }}s</p>
                </div>
                <p class="text-xs text-gray-500 text-right">Drag to delay start</p>
            </div>

            <!-- Effects Section -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Effects</label>
                <div class="flex flex-col gap-2">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" onchange="toggleReverb('{{ $track['id'] }}', this)" />
                        <span class="text-sm text-gray-700">Reverb</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" onchange="toggleChorus('{{ $track['id'] }}', this)" />
                        <span class="text-sm text-gray-700">Chorus</span>
                    </label>
                    <div>
                        <span class="text-sm text-gray-700">EQ</span>
                        <div class="flex flex-col gap-1 text-xs text-gray-600 mt-1">
                            <label>Low</label>
                            <input type="range" min="-12" max="12" value="0" step="1" onchange="updateEQ('{{ $track['id'] }}', 'low', this.value)">
                            <label>Mid</label>
                            <input type="range" min="-12" max="12" value="0" step="1" onchange="updateEQ('{{ $track['id'] }}', 'mid', this.value)">
                            <label>High</label>
                            <input type="range" min="-12" max="12" value="0" step="1" onchange="updateEQ('{{ $track['id'] }}', 'high', this.value)">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
