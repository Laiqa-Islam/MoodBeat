<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-5xl font-bold text-white mb-3 flex items-center justify-center">
                    <span class="mr-4">🎚️</span>
                    Track Mixer
                    <span class="ml-4">🎧</span>
                </h1>
                <p class="text-gray-300 text-lg max-w-2xl mx-auto">Mix multiple tracks, apply effects, and export a
                    global mix.</p>
                
                <!-- Record Vocals Button (Initially Disabled) -->
                <div class="flex justify-center mt-6">
                    <button id="recordVocalsBtn" disabled
                        class="bg-gradient-to-r from-purple-600 to-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 opacity-50 cursor-not-allowed">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7 4a3 3 0 016 0v4a3 3 0 11-6 0V4zm4 10.93A7.001 7.001 0 0017 8a1 1 0 10-2 0A5 5 0 015 8a1 1 0 00-2 0 7.001 7.001 0 006 6.93V17H6a1 1 0 100 2h8a1 1 0 100-2h-3v-2.07z" clip-rule="evenodd" />
                        </svg>
                        Record Vocals
                    </button>
                </div>
            </div>

            <!-- Global Mix Controls -->
            <div id="global-mix" class="mb-8 bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                <h3 class="text-2xl font-bold text-white mb-3">Global Mix</h3>
                <div id="global-waveform" class="waveform h-24 bg-white/10 rounded-xl overflow-hidden"></div>
                <div class="controls mt-4 flex flex-wrap items-center gap-4">
                    <button id="global-play"
                        class="bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white px-6 py-2 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">▶️
                        Play</button>
                    <button id="global-download"
                        class="bg-gray-500 text-white px-6 py-2 rounded-xl font-semibold transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">⬇️
                        Download</button>
                    <button id="saveMixBtn"
                        class="bg-gradient-to-r border-2 border-blue-400 from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-6 py-2 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        💾 Save Mix
                    </button>
                    <span id="global-status" class="text-sm text-purple-200"></span>
                    <span id="global-timer" class="text-sm text-purple-100 ml-4"></span>
                </div>
            </div>
            <!-- Save Mix Modal -->
            <div id="saveMixModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Save Your Mix</h3>
                        <p class="text-gray-600">Give your mix a memorable name</p>
                    </div>
                    <form id="saveMixForm" action="{{ route('mix-sessions.save') }}" method="POST" enctype="multipart/form-data">
                        <div class="mb-6">
                            <label for="mixName" class="block text-sm font-medium text-gray-700 mb-2">Mix Name</label>
                            <input type="text" id="mixName" name="mixName"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Enter mix name..." required>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" id="cancelSaveMix"
                                class="flex-1 px-4 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-colors">
                                Cancel
                            </button>
                            <button type="submit" id="confirmSaveMix"
                                class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition-all">
                                Save Mix
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="saveMixStatus" class="mt-8 text-center hidden">
                <div class="inline-flex items-center gap-2 bg-blue-500/20 border border-blue-500/50 rounded-full px-6 py-3">
                    <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                    <span class="text-blue-300 font-semibold">Saving mix...</span>
                </div>
            </div>
            @foreach ($tracks as $track)
                <div class="track-block mb-6 bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-lg text-white"
                    style="background-color: rgba(255,255,255,0.06) !important; color: #fff !important;"
                    data-track-id="{{ $track['id'] }}" data-file="{{ $track['file_path'] }}">

                    <h4 class="text-xl font-bold text-white mb-3">{{ $track['name'] }}</h4>
                    <div id="waveform-{{ $track['id'] }}" class="waveform h-24 bg-white/10 rounded-xl overflow-hidden">
                    </div>

                    <div class="controls mt-4 flex flex-wrap items-center gap-4 text-white">
                        <button
                            class="play-button bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-5 py-2 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                            data-track-id="{{ $track['id'] }}">▶️ Play</button>

                        <label class="text-sm text-gray-200 flex items-center gap-2">
                            <span>Volume:</span>
                            <input type="range" class="volume-slider accent-blue-500"
                                data-track-id="{{ $track['id'] }}" min="0" max="1" step="0.01"
                                value="1">
                        </label>

                        <button
                            class="loop-button bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-4 py-2 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                            data-track-id="{{ $track['id'] }}">
                            🔁 Set Loop
                        </button>
                        <div class="flex items-center gap-2 mt-2">
                            <label class="text-xs text-gray-200">Insert at (seconds, comma separated):</label>
                            <input type="text"
                                class="loop-insert-times border rounded px-2 py-1 w-40 bg-white/10 text-white placeholder-gray-400"
                                placeholder="e.g. 3,6,10" data-track-id="{{ $track['id'] }}">
                        </div>

                        <button
                            class="clear-loop-button bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-4 py-2 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                            data-track-id="{{ $track['id'] }}">
                            ❌ Clear Loop
                        </button>

                        <button
                            class="reset-button bg-gradient-to-r from-slate-600 to-slate-700 hover:from-slate-700 hover:to-slate-800 text-white px-4 py-2 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                            data-track-id="{{ $track['id'] }}">
                            🔄 Reset
                        </button>

                        <span class="time-display text-gray-300" id="time-{{ $track['id'] }}">0:00</span>
                    </div>

                    <!-- Effects Controls -->
                    <div class="effects-panel mt-5 p-5 bg-white/5 rounded-2xl border border-white/10 text-white">
                        <h5 class="text-sm font-semibold mb-3 text-white">🎛️ Audio Effects</h5>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <!-- Reverb -->
                            <div class="effect-control">
                                <label class="text-xs font-medium text-gray-200">Reverb</label>
                                <input type="range" class="reverb-slider accent-purple-500 w-full"
                                    data-track-id="{{ $track['id'] }}" min="0" max="1" step="0.01"
                                    value="0">
                                <span class="reverb-value text-xs text-purple-200">0</span>
                            </div>

                            <!-- Chorus -->
                            <div class="effect-control">
                                <label class="text-xs font-medium text-gray-200">Chorus</label>
                                <input type="range" class="chorus-slider accent-indigo-500 w-full"
                                    data-track-id="{{ $track['id'] }}" min="0" max="1" step="0.01"
                                    value="0">
                                <span class="chorus-value text-xs text-indigo-200">0</span>
                            </div>

                            <!-- Low EQ -->
                            <div class="effect-control">
                                <label class="text-xs font-medium text-gray-200">Low EQ</label>
                                <input type="range" class="low-eq-slider accent-emerald-500 w-full"
                                    data-track-id="{{ $track['id'] }}" min="-12" max="12" step="0.1"
                                    value="0">
                                <span class="low-eq-value text-xs text-emerald-200">0dB</span>
                            </div>

                            <!-- Mid EQ -->
                            <div class="effect-control">
                                <label class="text-xs font-medium text-gray-200">Mid EQ</label>
                                <input type="range" class="mid-eq-slider accent-yellow-500 w-full"
                                    data-track-id="{{ $track['id'] }}" min="-12" max="12" step="0.1"
                                    value="0">
                                <span class="mid-eq-value text-xs text-yellow-200">0dB</span>
                            </div>

                            <!-- High EQ -->
                            <div class="effect-control">
                                <label class="text-xs font-medium text-gray-200">High EQ</label>
                                <input type="range" class="high-eq-slider accent-pink-500 w-full"
                                    data-track-id="{{ $track['id'] }}" min="-12" max="12"
                                    step="0.1" value="0">
                                <span class="high-eq-value text-xs text-pink-200">0dB</span>
                            </div>

                            <!-- Distortion -->
                            <div class="effect-control">
                                <label class="text-xs font-medium text-gray-200">Distortion</label>
                                <input type="range" class="distortion-slider accent-rose-500 w-full"
                                    data-track-id="{{ $track['id'] }}" min="0" max="1"
                                    step="0.01" value="0">
                                <span class="distortion-value text-xs text-rose-200">0</span>
                            </div>

                            <!-- Pitch Control -->
                            <div class="effect-control">
                                <label class="text-xs font-medium text-gray-200">Pitch</label>
                                <input type="range" class="pitch-slider accent-cyan-500 w-full"
                                    data-track-id="{{ $track['id'] }}" min="-12" max="12"
                                    step="0.1" value="0">
                                <span class="pitch-value text-xs text-cyan-200">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script type="module">
        import WaveSurfer from 'https://unpkg.com/wavesurfer.js@7.4.3/dist/wavesurfer.esm.js';
        import RegionsPlugin from 'https://unpkg.com/wavesurfer.js@7.4.3/dist/plugins/regions.esm.js';

        const waveSurfers = {};
        const isPlaying = {};
        const loopRegions = {};
        // Global mix state
        let globalWaveSurfer = null;
        let globalMixBlob = null;
        let globalMixUrl = null;
        let globalMixDirty = true;
        const GLOBAL_SAMPLE_RATE = 44100;

        document.querySelectorAll('.track-block').forEach(block => {
            const trackId = block.dataset.trackId;
            const filePath = block.dataset.file;

            const regionsPlugin = RegionsPlugin.create({
                dragSelection: {
                    slop: 2,
                    color: 'rgba(34,197,94,0.3)'
                },
                regionsMinLength: 0.1,
                regionsMaxLength: 60
            });

            // Create shared audio context for this track
            const audioContext = new(window.AudioContext || window.webkitAudioContext)();

            const wavesurfer = WaveSurfer.create({
                container: '#waveform-' + trackId,
                waveColor: '#d1d5db',
                progressColor: '#3b82f6',
                height: 80,
                responsive: true,
                plugins: [regionsPlugin],
                backend: 'WebAudio',
                audioContext: audioContext
            });

            waveSurfers[trackId] = wavesurfer;
            isPlaying[trackId] = false;

            wavesurfer.load(filePath);

            // Time display and region loop handling
            wavesurfer.on('timeupdate', () => {
                document.getElementById('time-' + trackId).innerText = formatTime(wavesurfer
                    .getCurrentTime());

                // Check if we need to loop back to region start
                if (loopRegions[trackId] && isPlaying[trackId]) {
                    const currentTime = wavesurfer.getCurrentTime();
                    const region = loopRegions[trackId];

                    if (currentTime >= region.end) {
                        console.log('Looping back to region start:', region.start);
                        wavesurfer.setTime(region.start);
                    }
                }
            });

            // Play/Pause
            block.querySelector('.play-button').addEventListener('click', () => {
                if (isPlaying[trackId]) {
                    wavesurfer.pause();
                    block.querySelector('.play-button').innerText = '▶️ Play';
                } else {
                    wavesurfer.play();
                    block.querySelector('.play-button').innerText = '⏸ Pause';
                }
                isPlaying[trackId] = !isPlaying[trackId];
            });

            // Volume control
            block.querySelector('.volume-slider').addEventListener('input', (e) => {
                wavesurfer.setVolume(parseFloat(e.target.value));
                globalMixDirty = true;
            });

            // Set loop button - creates a region around current time
            block.querySelector('.loop-button').addEventListener('click', () => {
                const currentTime = wavesurfer.getCurrentTime();
                const duration = wavesurfer.getDuration();

                // Remove existing region
                if (loopRegions[trackId]) {
                    loopRegions[trackId].remove();
                }

                // Create a 4-second region around current time
                const regionStart = Math.max(0, currentTime - 2);
                const regionEnd = Math.min(duration, currentTime + 2);

                const region = regionsPlugin.addRegion({
                    start: regionStart,
                    end: regionEnd,
                    color: 'rgba(34,197,94,0.3)',
                    loop: true,
                    drag: true,
                    resize: true
                });

                loopRegions[trackId] = region;
                // Mark global mix dirty when a loop is created
                globalMixDirty = true;

                // Jump to region start and play
                wavesurfer.setTime(regionStart);
                wavesurfer.play();
                isPlaying[trackId] = true;
                block.querySelector('.play-button').innerText = '⏸ Pause';
            });

            // Clear loop
            block.querySelector('.clear-loop-button').addEventListener('click', () => {
                if (loopRegions[trackId]) {
                    loopRegions[trackId].remove();
                    loopRegions[trackId] = null;
                }
                // Mark global mix dirty when a loop is cleared
                globalMixDirty = true;
            });

            // Reset all changes for this track
            block.querySelector('.reset-button').addEventListener('click', () => {
                // Stop and reset playback
                if (isPlaying[trackId]) {
                    wavesurfer.pause();
                    isPlaying[trackId] = false;
                }
                block.querySelector('.play-button').innerText = '▶️ Play';

                // Reset time
                try {
                    wavesurfer.setTime(0);
                } catch (e) {}
                document.getElementById('time-' + trackId).innerText = '0:00';

                // Clear regions/loops
                if (loopRegions[trackId]) {
                    loopRegions[trackId].remove();
                    loopRegions[trackId] = null;
                }
                try {
                    if (regionsPlugin && typeof regionsPlugin.getRegions === 'function') {
                        regionsPlugin.getRegions().forEach(r => r.remove());
                    }
                } catch (e) {}

                // Helper to reset sliders and trigger their input handlers
                const resetSlider = (selector, value) => {
                    const el = block.querySelector(selector);
                    if (el) {
                        el.value = value;
                        el.dispatchEvent(new Event('input', {
                            bubbles: true
                        }));
                    }
                };

                // Reset volume and all effect sliders
                resetSlider('.volume-slider', 1);
                resetSlider('.reverb-slider', 0);
                resetSlider('.chorus-slider', 0);
                resetSlider('.low-eq-slider', 0);
                resetSlider('.mid-eq-slider', 0);
                resetSlider('.high-eq-slider', 0);
                resetSlider('.distortion-slider', 0);
                resetSlider('.pitch-slider', 0);

                // Ensure playback rate is normal
                try {
                    wavesurfer.setPlaybackRate(1);
                } catch (e) {}

                // Clear any visual filters
                const waveform = block.querySelector('.waveform');
                if (waveform) {
                    waveform.style.filter = 'none';
                    waveform.style.transform = 'scale(1)';
                }
                // Mark global mix as dirty
                globalMixDirty = true;
            });

            // Automatically loop created region
            wavesurfer.on('region-created', (region) => {
                console.log('Region created:', region);

                // Remove previous loop region if exists
                if (loopRegions[trackId]) loopRegions[trackId].remove();

                region.update({
                    loop: true,
                    drag: true,
                    resize: true,
                    color: 'rgba(34,197,94,0.3)'
                });
                loopRegions[trackId] = region;
                // Mark global mix dirty when region is created/updated
                globalMixDirty = true;

                // Jump to region start and play
                console.log('Setting time to region start:', region.start);
                wavesurfer.setTime(region.start);
                wavesurfer.play();
                isPlaying[trackId] = true;
                block.querySelector('.play-button').innerText = '⏸ Pause';
            });

            // Handle region loop events
            wavesurfer.on('region-outside', (region) => {
                if (region.loop) {
                    wavesurfer.setTime(region.start);
                }
            });

            // Handle region click to play/pause
            wavesurfer.on('region-clicked', (region, e) => {
                if (isPlaying[trackId]) {
                    wavesurfer.pause();
                    block.querySelector('.play-button').innerText = '▶️ Play';
                } else {
                    wavesurfer.play();
                    block.querySelector('.play-button').innerText = '⏸ Pause';
                }
                isPlaying[trackId] = !isPlaying[trackId];
            });

            // Mark global mix dirty when region is updated or removed
            wavesurfer.on('region-updated', () => {
                globalMixDirty = true;
            });
            wavesurfer.on('region-removed', () => {
                globalMixDirty = true;
            });
        });

        function formatTime(seconds) {
            const minutes = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
        }

        // Audio Effects Implementation
        const effectNodes = {};
        const audioContexts = {};

        // Initialize effects for each track after WaveSurfer is ready
        document.querySelectorAll('.track-block').forEach(block => {
            const trackId = block.dataset.trackId;
            const wavesurfer = waveSurfers[trackId];

            // Wait for WaveSurfer to be ready before setting up effects
            wavesurfer.on('ready', () => {
                effectNodes[trackId] = {};

                // Create audio context for advanced effects
                try {
                    audioContexts[trackId] = new(window.AudioContext || window.webkitAudioContext)();
                    console.log('Audio context created for track:', trackId);
                } catch (e) {
                    console.log('Could not create audio context for track:', trackId);
                }

                setupEffectControls(trackId);
            });
        });

        function setupEffectControls(trackId) {
            const block = document.querySelector(`[data-track-id="${trackId}"]`);
            const wavesurfer = waveSurfers[trackId];

            // Store effect values
            const effects = {
                reverb: 0,
                chorus: 0,
                lowEQ: 0,
                midEQ: 0,
                highEQ: 0,
                distortion: 0,
                pitch: 0
            };

            // Store original volume for reference
            let originalVolume = 1;

            // Store base volume for reference
            let baseVolume = 1;

            // Function to apply all effects
            function applyAllEffects() {
                let finalVolume = baseVolume;
                let finalRate = 1;

                // Apply EQ effect (this works well)
                const lowGain = Math.pow(10, effects.lowEQ / 20);
                const midGain = Math.pow(10, effects.midEQ / 20);
                const highGain = Math.pow(10, effects.highEQ / 20);
                const avgGain = (lowGain + midGain + highGain) / 3;
                finalVolume *= Math.max(0.1, Math.min(2, avgGain));

                // Apply reverb effect (much more dramatic - creates echo-like effect)
                if (effects.reverb > 0) {
                    finalVolume *= Math.max(0.05, 1 - effects.reverb * 0.8); // Much more volume reduction
                    // Add dramatic pitch shift to simulate reverb
                    finalRate = 1 + (effects.reverb * 0.15); // Much more pitch shift
                }

                // Apply chorus effect (dramatic pitch modulation for thick sound)
                if (effects.chorus > 0) {
                    finalRate = 1 + (effects.chorus - 0.5) * 0.4; // Much more dramatic pitch change
                }

                // Apply distortion effect (more pronounced volume increase)
                if (effects.distortion > 0) {
                    finalVolume *= (1 + effects.distortion * 2.0); // Much more volume
                    // Add more noticeable pitch shift for distortion effect
                    finalRate = 1 + (effects.distortion * 0.08);
                }

                // Apply pitch control (direct pitch shifting)
                if (effects.pitch !== 0) {
                    // Convert semitones to playback rate (12 semitones = octave = 2x speed)
                    const pitchRate = Math.pow(2, effects.pitch / 12);
                    finalRate *= pitchRate;
                }

                // Apply final values
                wavesurfer.setVolume(Math.max(0.1, Math.min(3, finalVolume))); // Allow higher volume

                // Apply playback rate if it's different from 1
                if (Math.abs(finalRate - 1) > 0.001) {
                    try {
                        wavesurfer.setPlaybackRate(Math.max(0.5, Math.min(1.5,
                            finalRate))); // Much wider range for dramatic effects
                    } catch (e) {
                        console.log('Playback rate not available for this WaveSurfer instance');
                    }
                } else {
                    try {
                        wavesurfer.setPlaybackRate(1);
                    } catch (e) {
                        console.log('Playback rate not available for this WaveSurfer instance');
                    }
                }

                console.log('Effects applied - Volume:', finalVolume.toFixed(2), 'Rate:', finalRate.toFixed(3));

                // Add visual feedback for effects
                updateEffectVisuals(trackId, effects);
            }

            // Function to reapply effects from stored values
            function reapplyEffects(trackId) {
                const storedEffects = effectNodes[trackId];
                if (storedEffects) {
                    console.log('Reapplying effects for track:', trackId, storedEffects);
                    // Update the local effects object with stored values
                    Object.assign(effects, storedEffects);
                    applyAllEffects();
                }
            }

            // Function to update visual feedback for effects
            function updateEffectVisuals(trackId, effects) {
                const block = document.querySelector(`[data-track-id="${trackId}"]`);
                const waveform = block.querySelector('.waveform');

                // Add dramatic visual effects based on active effects
                if (effects.pitch !== 0) {
                    // Pitch effect gets priority visual
                    const pitchIntensity = Math.abs(effects.pitch) / 12; // Normalize to 0-1
                    const hue = effects.pitch > 0 ? 120 : 240; // Green for up, blue for down
                    waveform.style.filter = `hue-rotate(${hue}deg) saturate(${1 + pitchIntensity})`;
                    waveform.style.transform = `scale(${1 + pitchIntensity * 0.1})`;
                } else if (effects.reverb > 0.3) {
                    waveform.style.filter = 'blur(2px) sepia(0.3)';
                    waveform.style.transform = 'scale(1.02)';
                } else if (effects.chorus > 0.3) {
                    waveform.style.filter = 'hue-rotate(60deg) saturate(1.5)';
                    waveform.style.transform = 'scale(1.05)';
                } else if (effects.distortion > 0.3) {
                    waveform.style.filter = 'contrast(1.4) brightness(1.2) saturate(1.3)';
                    waveform.style.transform = 'scale(1.03)';
                } else {
                    waveform.style.filter = 'none';
                    waveform.style.transform = 'scale(1)';
                }
            }

            // Reverb control
            const reverbSlider = block.querySelector('.reverb-slider');
            const reverbValue = block.querySelector('.reverb-value');
            reverbSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.reverb = value;
                reverbValue.textContent = value.toFixed(2);
                console.log('Reverb effect applied:', value);
                applyAllEffects();
                globalMixDirty = true;
            });

            // Chorus control
            const chorusSlider = block.querySelector('.chorus-slider');
            const chorusValue = block.querySelector('.chorus-value');
            chorusSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.chorus = value;
                chorusValue.textContent = value.toFixed(2);
                console.log('Chorus effect applied:', value);
                applyAllEffects();
                globalMixDirty = true;
            });

            // EQ controls
            const lowEQSlider = block.querySelector('.low-eq-slider');
            const lowEQValue = block.querySelector('.low-eq-value');
            lowEQSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.lowEQ = value;
                lowEQValue.textContent = value.toFixed(1) + 'dB';
                applyAllEffects();
                globalMixDirty = true;
            });

            const midEQSlider = block.querySelector('.mid-eq-slider');
            const midEQValue = block.querySelector('.mid-eq-value');
            midEQSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.midEQ = value;
                midEQValue.textContent = value.toFixed(1) + 'dB';
                applyAllEffects();
                globalMixDirty = true;
            });

            const highEQSlider = block.querySelector('.high-eq-slider');
            const highEQValue = block.querySelector('.high-eq-value');
            highEQSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.highEQ = value;
                highEQValue.textContent = value.toFixed(1) + 'dB';
                applyAllEffects();
                globalMixDirty = true;
            });

            // Distortion control
            const distortionSlider = block.querySelector('.distortion-slider');
            const distortionValue = block.querySelector('.distortion-value');
            distortionSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.distortion = value;
                distortionValue.textContent = value.toFixed(2);
                console.log('Distortion effect applied:', value);
                applyAllEffects();
                globalMixDirty = true;
            });

            // Pitch control
            const pitchSlider = block.querySelector('.pitch-slider');
            const pitchValue = block.querySelector('.pitch-value');
            pitchSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.pitch = value;
                pitchValue.textContent = value.toFixed(1) + (value === 0 ? '' : value > 0 ? '+' : '') + 'st';
                console.log('Pitch effect applied:', value);
                applyAllEffects();
                globalMixDirty = true;
            });

            // Store effects for this track
            effectNodes[trackId] = effects;

            // Reapply effects when audio restarts or loops
            wavesurfer.on('play', () => {
                // Small delay to ensure audio is ready
                setTimeout(() => {
                    reapplyEffects(trackId);
                }, 100);
            });

            // Reapply effects when region loops
            wavesurfer.on('region-outside', () => {
                setTimeout(() => {
                    reapplyEffects(trackId);
                }, 50);
            });

            // Reapply effects when time is set (for region looping)
            wavesurfer.on('seek', () => {
                setTimeout(() => {
                    reapplyEffects(trackId);
                }, 50);
            });

            // Reapply effects when audio is ready
            wavesurfer.on('ready', () => {
                setTimeout(() => {
                    reapplyEffects(trackId);
                }, 100);
            });
        }



        // Initialize effects for existing tracks
        document.querySelectorAll('.track-block').forEach(block => {
            const trackId = block.dataset.trackId;
            // Effects are already set up in setupEffectControls
        });

        // ------- Global Mix (Offline Rendering) -------
        function computeFinalFromEffects(effects) {
            let finalVolume = 1;
            let finalRate = 1;

            // EQ
            const lowGain = Math.pow(10, (effects?.lowEQ || 0) / 20);
            const midGain = Math.pow(10, (effects?.midEQ || 0) / 20);
            const highGain = Math.pow(10, (effects?.highEQ || 0) / 20);
            const avgGain = (lowGain + midGain + highGain) / 3;
            finalVolume *= Math.max(0.1, Math.min(2, avgGain));

            // Reverb (simulate by volume + rate)
            if ((effects?.reverb || 0) > 0) {
                finalVolume *= Math.max(0.05, 1 - effects.reverb * 0.8);
                finalRate = 1 + (effects.reverb * 0.15);
            }

            // Chorus (simulate by rate)
            if ((effects?.chorus || 0) > 0) {
                finalRate = 1 + (effects.chorus - 0.5) * 0.4;
            }

            // Distortion (simulate by volume + rate)
            if ((effects?.distortion || 0) > 0) {
                finalVolume *= (1 + effects.distortion * 2.0);
                finalRate = 1 + (effects.distortion * 0.08);
            }

            // Pitch (semitones)
            const pitch = effects?.pitch || 0;
            if (pitch !== 0) {
                const pitchRate = Math.pow(2, pitch / 12);
                finalRate *= pitchRate;
            }

            // Clamp similar to realtime
            finalVolume = Math.max(0.1, Math.min(3, finalVolume));
            finalRate = Math.max(0.5, Math.min(1.5, finalRate));
            return {
                finalVolume,
                finalRate
            };
        }

        function audioBufferToWav(audioBuffer) {
            const numChannels = audioBuffer.numberOfChannels;
            const sampleRate = audioBuffer.sampleRate;
            const format = 1; // PCM
            const bitDepth = 16;

            const samples = audioBuffer.length;
            const blockAlign = numChannels * bitDepth / 8;
            const byteRate = sampleRate * blockAlign;
            const dataSize = samples * blockAlign;
            const buffer = new ArrayBuffer(44 + dataSize);
            const view = new DataView(buffer);

            function writeString(view, offset, string) {
                for (let i = 0; i < string.length; i++) {
                    view.setUint8(offset + i, string.charCodeAt(i));
                }
            }

            let offset = 0;
            writeString(view, offset, 'RIFF');
            offset += 4;
            view.setUint32(offset, 36 + dataSize, true);
            offset += 4;
            writeString(view, offset, 'WAVE');
            offset += 4;
            writeString(view, offset, 'fmt ');
            offset += 4;
            view.setUint32(offset, 16, true);
            offset += 4; // PCM header size
            view.setUint16(offset, format, true);
            offset += 2;
            view.setUint16(offset, numChannels, true);
            offset += 2;
            view.setUint32(offset, sampleRate, true);
            offset += 4;
            view.setUint32(offset, byteRate, true);
            offset += 4;
            view.setUint16(offset, blockAlign, true);
            offset += 2;
            view.setUint16(offset, bitDepth, true);
            offset += 2;
            writeString(view, offset, 'data');
            offset += 4;
            view.setUint32(offset, dataSize, true);
            offset += 4;

            // Interleave and write PCM
            const channelData = [];
            for (let ch = 0; ch < numChannels; ch++) {
                channelData.push(audioBuffer.getChannelData(ch));
            }
            let sampleIndex = 0;
            while (sampleIndex < samples) {
                for (let ch = 0; ch < numChannels; ch++) {
                    let s = channelData[ch][sampleIndex];
                    s = Math.max(-1, Math.min(1, s));
                    view.setInt16(offset, s < 0 ? s * 0x8000 : s * 0x7FFF, true);
                    offset += 2;
                }
                sampleIndex++;
            }
            return new Blob([buffer], {
                type: 'audio/wav'
            });
        }

        async function renderGlobalMix() {
            const statusEl = document.getElementById('global-status');
            const downloadBtn = document.getElementById('global-download');
            const playBtn = document.getElementById('global-play');
            try {
                statusEl.textContent = 'Rendering mix…';
                playBtn.disabled = true;
                downloadBtn.disabled = true;

                // Gather track info
                const tracks = Array.from(document.querySelectorAll('.track-block')).map(block => {
                    const trackId = block.dataset.trackId;
                    const file = block.dataset.file;
                    const effects = effectNodes[trackId] || {
                        reverb: 0,
                        chorus: 0,
                        lowEQ: 0,
                        midEQ: 0,
                        highEQ: 0,
                        distortion: 0,
                        pitch: 0
                    };
                    const {
                        finalVolume,
                        finalRate
                    } = computeFinalFromEffects(effects);
                    const volumeSlider = block.querySelector('.volume-slider');
                    const userVolume = volumeSlider ? parseFloat(volumeSlider.value) : 1;
                    const loop = loopRegions[trackId] ? {
                        start: loopRegions[trackId].start,
                        end: loopRegions[trackId].end
                    } : null;
                    const repeatInput = block.querySelector('.loop-repeat-count');
                    const insertInput = block.querySelector('.loop-insert-times');
                    let insertTimes = [];
                    if (insertInput && insertInput.value.trim() !== "") {
                        insertTimes = insertInput.value.split(',').map(v => parseFloat(v.trim())).filter(v => !
                            isNaN(v));
                    }
                    const repeatCount = repeatInput ? parseInt(repeatInput.value) : 1;
                    const insertTime = insertInput ? parseFloat(insertInput.value) : 0;
                    return {
                        trackId,
                        file,
                        finalVolume: finalVolume * userVolume,
                        finalRate,
                        loop,
                        repeatCount,
                        insertTime,
                        insertTimes
                    };
                });

                // Decode all buffers
                const decodeCtx = new(window.AudioContext || window.webkitAudioContext)();
                const decoded = await Promise.all(tracks.map(async t => {
                    const resp = await fetch(t.file);
                    const arr = await resp.arrayBuffer();
                    const audioBuffer = await decodeCtx.decodeAudioData(arr);
                    return {
                        ...t,
                        audioBuffer
                    };
                }));

                // Determine total length based on max adjusted duration (respect loops)
                const maxDuration = decoded.reduce((max, t) => {
                    const baseDuration = t.loop ? Math.max(0, (t.loop.end - t.loop.start)) : t.audioBuffer
                        .duration;
                    const adjusted = baseDuration / t.finalRate;
                    return Math.max(max, adjusted);
                }, 0);
                const length = Math.ceil(maxDuration * GLOBAL_SAMPLE_RATE);
                const offline = new OfflineAudioContext(2, length, GLOBAL_SAMPLE_RATE);

                // Mix all sources
                decoded.forEach(t => {
                    if (t.loop && t.loop.end > t.loop.start && t.insertTimes && t.insertTimes.length > 0) {
                        const offset = Math.max(0, t.loop.start);
                        const duration = Math.max(0, t.loop.end - t.loop.start);
                        t.insertTimes.forEach(time => {
                            const src = offline.createBufferSource();
                            src.buffer = t.audioBuffer;
                            src.playbackRate.value = t.finalRate;
                            const gain = offline.createGain();
                            gain.gain.value = t.finalVolume;
                            src.connect(gain).connect(offline.destination);
                            src.start(time, offset, duration);
                        });
                    } else {
                        const src = offline.createBufferSource();
                        src.buffer = t.audioBuffer;
                        src.playbackRate.value = t.finalRate;
                        const gain = offline.createGain();
                        gain.gain.value = t.finalVolume;
                        src.connect(gain).connect(offline.destination);
                        src.start(0);
                    }
                });

                const rendered = await offline.startRendering();
                const blob = audioBufferToWav(rendered);

                if (globalMixUrl) URL.revokeObjectURL(globalMixUrl);
                globalMixBlob = blob;
                globalMixUrl = URL.createObjectURL(blob);

                // Setup or reload global WaveSurfer
                if (globalWaveSurfer) {
                    try {
                        globalWaveSurfer.destroy();
                    } catch (e) {}
                    globalWaveSurfer = null;
                }
                globalWaveSurfer = WaveSurfer.create({
                    container: '#global-waveform',
                    waveColor: '#e9d5ff',
                    progressColor: '#7c3aed',
                    height: 80,
                    responsive: true
                });
                await globalWaveSurfer.load(globalMixUrl);
                // Set initial timer
                const globalTimer = document.getElementById('global-timer');
                if (globalTimer && globalWaveSurfer) {
                    const duration = globalWaveSurfer.getDuration();
                    globalTimer.textContent = `0:00 / ${formatTime(duration)}`;
                }
                // Update timer on play, pause, and timeupdate
                if (globalWaveSurfer) {
                    globalWaveSurfer.on('timeupdate', () => {
                        const current = globalWaveSurfer.getCurrentTime();
                        const duration = globalWaveSurfer.getDuration();
                        if (globalTimer) {
                            globalTimer.textContent = `${formatTime(current)} / ${formatTime(duration)}`;
                        }
                    });
                    globalWaveSurfer.on('ready', () => {
                        const duration = globalWaveSurfer.getDuration();
                        if (globalTimer) {
                            globalTimer.textContent = `0:00 / ${formatTime(duration)}`;
                        }
                    });
                }

                // Update buttons
                downloadBtn.disabled = false;
                downloadBtn.classList.remove('bg-gray-500');
                downloadBtn.classList.add('bg-green-600');

                playBtn.disabled = false;
                statusEl.textContent = '';
                globalMixDirty = false;

                // Sync play button label with state
                globalWaveSurfer.on('play', () => {
                    playBtn.textContent = '⏸ Pause';
                });
                globalWaveSurfer.on('pause', () => {
                    playBtn.textContent = '▶️ Play';
                });
                globalWaveSurfer.on('finish', () => {
                    playBtn.textContent = '▶️ Play';
                });
            } catch (err) {
                console.error('Global mix render failed', err);
                document.getElementById('global-status').textContent = 'Render failed';
            } finally {
                document.getElementById('global-play').disabled = false;
            }
        }

        // Global controls
        const globalPlayBtn = document.getElementById('global-play');
        const globalDownloadBtn = document.getElementById('global-download');
        if (globalPlayBtn) {
            globalPlayBtn.addEventListener('click', async () => {
                if (!globalWaveSurfer || globalMixDirty || !globalMixUrl) {
                    await renderGlobalMix();
                    try {
                        globalWaveSurfer.play();
                    } catch (e) {}
                } else {
                    if (globalWaveSurfer.isPlaying()) {
                        globalWaveSurfer.pause();
                    } else {
                        globalWaveSurfer.play();
                    }
                }
            });
        }
        if (globalDownloadBtn) {
            globalDownloadBtn.addEventListener('click', () => {
                if (!globalMixBlob) return;
                const a = document.createElement('a');
                a.href = globalMixUrl;
                a.download = 'global-mix.wav';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            });
        }

        // --- Save Mix Modal Logic ---
        const saveMixBtn = document.getElementById('saveMixBtn');
        const saveMixModal = document.getElementById('saveMixModal');
        const cancelSaveMix = document.getElementById('cancelSaveMix');
        const saveMixForm = document.getElementById('saveMixForm');
        const saveMixStatus = document.getElementById('saveMixStatus');
        const mixNameInput = document.getElementById('mixName');

        if (saveMixBtn && saveMixModal && cancelSaveMix && saveMixForm) {
            saveMixBtn.addEventListener('click', () => {
                saveMixModal.classList.remove('hidden');
                mixNameInput.value = '';
                mixNameInput.focus();
            });
            cancelSaveMix.addEventListener('click', () => {
                saveMixModal.classList.add('hidden');
                mixNameInput.value = '';
            });
            saveMixModal.addEventListener('click', (e) => {
                if (e.target === saveMixModal) {
                    saveMixModal.classList.add('hidden');
                    mixNameInput.value = '';
                }
            });
          saveMixForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const mixName = mixNameInput.value.trim();
    if (!mixName) {
        alert('Please enter a mix name.');
        return;
    }
    if (!globalMixBlob) {
        alert('Please render and export the mix first!');
        return;
    }

    saveMixStatus.classList.remove('hidden');
    saveMixModal.classList.add('hidden');

    try {
        // Prepare form data
        const formData = new FormData();
        formData.append('mix_name', mixName);
        formData.append(
            'mix_file',
            globalMixBlob,
            `${mixName.replace(/\s+/g, '_')}.wav`
        );

        // Add CSRF token if needed
        const csrf = document.querySelector('meta[name="csrf-token"]');
        if (csrf) {
            formData.append('_token', csrf.getAttribute('content'));
        }

        // Send POST request
        const response = await fetch('/mix-sessions', {
            method: 'POST',
            body: formData,
        });

        const result = await response.json();
        saveMixStatus.classList.add('hidden');

        if (result.success) {
            alert('Mix saved successfully!');

            const mixId = result.id; // 👈 grab the id from backend

            // Option 1: Redirect immediately
            // window.location.href = `/record-vocals/${mixId}`;

            // Option 2: Enable button and redirect when clicked
            const recordVocalsBtn = document.getElementById('recordVocalsBtn');
            if (recordVocalsBtn) {
                recordVocalsBtn.disabled = false;
                recordVocalsBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                recordVocalsBtn.classList.add('hover:from-purple-600', 'hover:to-indigo-800');

                // attach redirect
                recordVocalsBtn.addEventListener('click', () => {
                    window.location.href = `/record-vocals/${mixId}`;
                }, { once: true }); // once:true so it doesn’t stack multiple listeners
            }
        } else {
            alert('Failed to save mix: ' + (result.message || 'Unknown error'));
        }
    } catch (error) {
        saveMixStatus.classList.add('hidden');
        alert('Failed to save mix. Please try again.');
    }
});

        }

        // Record Vocals Button Logic
        const recordVocalsBtn = document.getElementById('recordVocalsBtn');
        
        // Add click event to redirect to recordVocals.blade.php when button is clicked
        if (recordVocalsBtn) {
            recordVocalsBtn.addEventListener('click', () => {
                window.location.href = '/record-vocals';
            });
        }
    </script>


</x-app-layout>
