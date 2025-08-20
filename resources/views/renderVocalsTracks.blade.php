<x-app-layout>
    <div class="py-12 bg-gradient-to-b from-purple-900 to-indigo-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 bg-opacity-70 overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h1 class="text-3xl font-bold text-white mb-6 flex items-center">
                    <svg class="w-8 h-8 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                    </svg>
                    Render Vocals with Track
                </h1>

                <!-- Main Content Area -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Left Column: Track Selection -->
                    <div class="bg-gray-900 p-4 rounded-lg">
                        <h2 class="text-xl font-semibold text-white mb-4">Select Track</h2>
                        <div id="track-list" class="space-y-4 max-h-96 overflow-y-auto pr-2">
                            <!-- Track list will be populated dynamically -->
                            <div class="text-white text-center py-8" id="loading-tracks">
                                <svg class="animate-spin h-8 w-8 mx-auto mb-2 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Loading your tracks...
                            </div>
                            <div class="hidden text-white text-center py-8" id="no-tracks">
                                <svg class="h-8 w-8 mx-auto mb-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                No saved tracks found. Please save a mix first.
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Vocal Selection -->
                    <div class="bg-gray-900 p-4 rounded-lg">
                        <h2 class="text-xl font-semibold text-white mb-4">Select Vocal</h2>
                        <div id="vocal-list" class="space-y-4 max-h-96 overflow-y-auto pr-2">
                            <!-- Vocal list will be populated dynamically -->
                            <div class="text-white text-center py-8" id="loading-vocals">
                                <svg class="animate-spin h-8 w-8 mx-auto mb-2 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Loading your vocals...
                            </div>
                            <div class="hidden text-white text-center py-8" id="no-vocals">
                                <svg class="h-8 w-8 mx-auto mb-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                No saved vocals found. Please record and save a vocal first.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Waveform Display -->
                <div class="mt-8 bg-gray-900 p-4 rounded-lg">
                    <h2 class="text-xl font-semibold text-white mb-4">Preview</h2>
                    <div id="waveform" class="w-full h-32 bg-gray-800 rounded-lg"></div>
                    <div class="flex justify-between text-sm text-gray-400 mt-1">
                        <span id="current-time">0:00</span>
                        <span id="total-time">0:00</span>
                    </div>
                    
                    <!-- Playback Controls -->
                    <div class="flex justify-center space-x-4 mt-4">
                        <button id="playBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-full flex items-center disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <polygon points="6,4 6,16 16,10" fill="currentColor" />
                            </svg>
                            Play
                        </button>
                        <button id="stopBtn" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-full flex items-center disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <rect x="6" y="6" width="8" height="8" fill="currentColor" />
                            </svg>
                            Stop
                        </button>
                    </div>
                </div>

                <!-- Volume Controls -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-900 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-white mb-2">Track Volume</h3>
                        <input type="range" id="track-volume" min="0" max="100" value="80" class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer">
                        <div class="flex justify-between text-xs text-gray-400 mt-1">
                            <span>0%</span>
                            <span id="track-volume-value">80%</span>
                            <span>100%</span>
                        </div>
                    </div>
                    
                    <div class="bg-gray-900 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-white mb-2">Vocal Volume</h3>
                        <input type="range" id="vocal-volume" min="0" max="100" value="80" class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer">
                        <div class="flex justify-between text-xs text-gray-400 mt-1">
                            <span>0%</span>
                            <span id="vocal-volume-value">80%</span>
                            <span>100%</span>
                        </div>
                    </div>
                </div>

                <!-- Render and Download Buttons -->
                <div class="mt-8 flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <button id="renderBtn" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-lg flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        Render Mix
                    </button>
                    <button id="downloadBtn" class="bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white font-bold py-3 px-6 rounded-lg flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Download Mix
                    </button>
                </div>

                <!-- Back to Mixer Button -->
                <div class="mt-8 text-center">
                    <a href="/mixer" class="inline-block bg-gray-700 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg">
                        <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path>
                        </svg>
                        Back to Mixer
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Modal -->
    <div id="loading-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-md w-full">
            <div class="text-center">
                <svg class="animate-spin h-12 w-12 mx-auto mb-4 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <h3 class="text-xl font-bold text-white mb-2" id="loading-modal-title">Rendering Mix</h3>
                <p class="text-gray-300" id="loading-modal-message">Please wait while we process your audio...</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/wavesurfer.js@6.6.3/dist/wavesurfer.js"></script>
    <script>
        // Global variables
        let wavesurfer;
        let selectedTrackId = null;
        let selectedVocalId = null;
        let trackBuffer = null;
        let vocalBuffer = null;
        let mixedAudioUrl = null;
        let previewUrl = null;
        let isPlaying = false;
        let currentPosition = 0;
        let wasPlaying = false;
        let audioCtx = new AudioContext();

        // Debounce function
        const debounce = (func, delay) => {
            let timeout;
            return (...args) => {
                clearTimeout(timeout);
                timeout = setTimeout(() => func(...args), delay);
            };
        };

        // Initialize WaveSurfer
        document.addEventListener('DOMContentLoaded', function() {
            // Create WaveSurfer instance
            wavesurfer = WaveSurfer.create({
                container: '#waveform',
                waveColor: '#e9d5ff',
                progressColor: '#7c3aed',
                height: 128,
                responsive: true,
                cursorWidth: 2,
                cursorColor: '#ffffff',
                barWidth: 2,
                barGap: 1
            });

            // WaveSurfer event listeners
            wavesurfer.on('audioprocess', () => {
                currentPosition = wavesurfer.getCurrentTime();
                updateTimer();
            });
            wavesurfer.on('ready', function() {
                document.getElementById('playBtn').disabled = false;
                document.getElementById('stopBtn').disabled = false;
                wavesurfer.seekTo(currentPosition / wavesurfer.getDuration() || 0);
                if (wasPlaying) {
                    wavesurfer.play();
                    isPlaying = true;
                    document.getElementById('playBtn').innerHTML = '<svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><rect x="6" y="6" width="3" height="8" fill="currentColor" /><rect x="11" y="6" width="3" height="8" fill="currentColor" /></svg> Pause';
                    wasPlaying = false;
                }
                updateTimer();
            });
            wavesurfer.on('finish', function() {
                isPlaying = false;
                currentPosition = 0;
                document.getElementById('playBtn').innerHTML = '<svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><polygon points="6,4 6,16 16,10" fill="currentColor" /></svg> Play';
            });
            wavesurfer.on('pause', () => {
                currentPosition = wavesurfer.getCurrentTime();
            });

            // Load user's tracks and vocals
            loadUserTracks();
            loadUserVocals();

            // Set up event listeners for buttons
            setupEventListeners();
        });

        // Load user's saved tracks
        function loadUserTracks() {
            fetch('/api/user-tracks')
                .then(response => response.json())
                .then(data => {
                    const trackList = document.getElementById('track-list');
                    document.getElementById('loading-tracks').classList.add('hidden');
                    
                    if (data.tracks && data.tracks.length > 0) {
                        data.tracks.forEach(track => {
                            const trackItem = createTrackItem(track);
                            trackList.appendChild(trackItem);
                        });
                    } else {
                        document.getElementById('no-tracks').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error loading tracks:', error);
                    document.getElementById('loading-tracks').classList.add('hidden');
                    document.getElementById('no-tracks').classList.remove('hidden');
                });
        }

        // Load user's saved vocals
        function loadUserVocals() {
            fetch('/api/user-vocals')
                .then(response => response.json())
                .then(data => {
                    const vocalList = document.getElementById('vocal-list');
                    document.getElementById('loading-vocals').classList.add('hidden');
                    
                    if (data.vocals && data.vocals.length > 0) {
                        data.vocals.forEach(vocal => {
                            const vocalItem = createVocalItem(vocal);
                            vocalList.appendChild(vocalItem);
                        });
                    } else {
                        document.getElementById('no-vocals').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error loading vocals:', error);
                    document.getElementById('loading-vocals').classList.add('hidden');
                    document.getElementById('no-vocals').classList.remove('hidden');
                });
        }

        // Create a track item element
        function createTrackItem(track) {
            const div = document.createElement('div');
            div.className = 'bg-gray-800 p-3 rounded-lg cursor-pointer hover:bg-gray-700 transition-colors';
            div.dataset.id = track.id;
            div.dataset.url = track.url;
            div.innerHTML = `
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-white font-medium">${track.name}</h3>
                        <p class="text-gray-400 text-sm">${new Date(track.created_at).toLocaleDateString()}</p>
                    </div>
                    <button class="preview-track-btn bg-indigo-600 hover:bg-indigo-700 text-white text-xs py-1 px-2 rounded">
                        Preview
                    </button>
                </div>
            `;
            
            div.addEventListener('click', function() {
                // Remove selection from all tracks
                document.querySelectorAll('#track-list > div').forEach(el => {
                    el.classList.remove('ring-2', 'ring-indigo-500');
                });
                
                // Add selection to this track
                div.classList.add('ring-2', 'ring-indigo-500');
                
                // Set selected track
                selectedTrackId = track.id;
                loadTrackAudio(track.url);
                
                // Enable render button if both track and vocal are selected
                checkRenderButtonState();
            });
            
            // Preview button
            div.querySelector('.preview-track-btn').addEventListener('click', function(e) {
                e.stopPropagation();
                previewAudio(track.url);
            });
            
            return div;
        }

        // Create a vocal item element
        function createVocalItem(vocal) {
            const div = document.createElement('div');
            div.className = 'bg-gray-800 p-3 rounded-lg cursor-pointer hover:bg-gray-700 transition-colors';
            div.dataset.id = vocal.id;
            div.dataset.url = vocal.url;
            div.innerHTML = `
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-white font-medium">${vocal.name}</h3>
                        <p class="text-gray-400 text-sm">${new Date(vocal.created_at).toLocaleDateString()}</p>
                    </div>
                    <button class="preview-vocal-btn bg-indigo-600 hover:bg-indigo-700 text-white text-xs py-1 px-2 rounded">
                        Preview
                    </button>
                </div>
            `;
            
            div.addEventListener('click', function() {
                // Remove selection from all vocals
                document.querySelectorAll('#vocal-list > div').forEach(el => {
                    el.classList.remove('ring-2', 'ring-indigo-500');
                });
                
                // Add selection to this vocal
                div.classList.add('ring-2', 'ring-indigo-500');
                
                // Set selected vocal
                selectedVocalId = vocal.id;
                loadVocalAudio(vocal.url);
                
                // Enable render button if both track and vocal are selected
                checkRenderButtonState();
            });
            
            // Preview button
            div.querySelector('.preview-vocal-btn').addEventListener('click', function(e) {
                e.stopPropagation();
                previewAudio(vocal.url);
            });
            
            return div;
        }

        // Load track audio as buffer
        async function loadTrackAudio(url) {
            try {
                const response = await fetch(url);
                const arrayBuffer = await response.arrayBuffer();
                trackBuffer = await audioCtx.decodeAudioData(arrayBuffer);
                checkReady();
            } catch (error) {
                console.error('Error loading track audio:', error);
            }
        }

        // Load vocal audio as buffer
        async function loadVocalAudio(url) {
            try {
                const response = await fetch(url);
                const arrayBuffer = await response.arrayBuffer();
                vocalBuffer = await audioCtx.decodeAudioData(arrayBuffer);
                checkReady();
            } catch (error) {
                console.error('Error loading vocal audio:', error);
            }
        }

        // Check if both buffers are ready
        function checkReady() {
            if (trackBuffer && vocalBuffer) {
                updateMix();
            }
        }

        // Preview single audio file
        function previewAudio(url) {
            wavesurfer.load(url);
            wavesurfer.on('ready', () => {
                wavesurfer.play();
                isPlaying = true;
                document.getElementById('playBtn').innerHTML = '<svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><rect x="6" y="6" width="3" height="8" fill="currentColor" /><rect x="11" y="6" width="3" height="8" fill="currentColor" /></svg> Pause';
            });
        }

        // Render mixed audio buffer
        async function renderMixedAudio(trackBuf, vocalBuf, trackVol, vocalVol) {
            const length = Math.max(trackBuf.length, vocalBuf.length);
            const offlineCtx = new OfflineAudioContext(2, length, trackBuf.sampleRate); // Assume same sample rate

            const trackSource = offlineCtx.createBufferSource();
            trackSource.buffer = trackBuf;
            const trackGain = offlineCtx.createGain();
            trackGain.gain.value = trackVol;
            trackSource.connect(trackGain);
            trackGain.connect(offlineCtx.destination);

            const vocalSource = offlineCtx.createBufferSource();
            vocalSource.buffer = vocalBuf;
            const vocalGain = offlineCtx.createGain();
            vocalGain.gain.value = vocalVol;
            vocalSource.connect(vocalGain);
            vocalGain.connect(offlineCtx.destination);

            trackSource.start(0);
            vocalSource.start(0);

            return await offlineCtx.startRendering();
        }

        // Convert AudioBuffer to WAV Blob
        function audioBufferToWav(buffer) {
            const numOfChan = buffer.numberOfChannels;
            const length = buffer.length * numOfChan * 2 + 44;
            const out = new ArrayBuffer(length);
            const view = new DataView(out);

            // Write WAV header
            const writeString = (view, offset, string) => {
                for (let i = 0; i < string.length; i++) {
                    view.setUint8(offset + i, string.charCodeAt(i));
                }
            };

            writeString(view, 0, 'RIFF');
            view.setUint32(4, 36 + buffer.length * 2 * numOfChan, true);
            writeString(view, 8, 'WAVE');
            writeString(view, 12, 'fmt ');
            view.setUint32(16, 16, true);
            view.setUint16(20, 1, true);
            view.setUint16(22, numOfChan, true);
            view.setUint32(24, buffer.sampleRate, true);
            view.setUint32(28, buffer.sampleRate * 4, true); // byte rate
            view.setUint16(32, numOfChan * 2, true);
            view.setUint16(34, 16, true);
            writeString(view, 36, 'data');
            view.setUint32(40, buffer.length * 2 * numOfChan, true);

            // Write PCM samples
            let offset = 44;
            const channels = [];
            for (let i = 0; i < numOfChan; i++) {
                channels.push(buffer.getChannelData(i));
            }
            for (let i = 0; i < buffer.length; i++) {
                for (let channel = 0; channel < numOfChan; channel++) {
                    const sample = Math.max(-1, Math.min(1, channels[channel][i] || 0));
                    view.setInt16(offset, sample < 0 ? sample * 0x8000 : sample * 0x7FFF, true);
                    offset += 2;
                }
            }

            return new Blob([out], { type: 'audio/wav' });
        }

        // Update mix for preview
        const updateMix = debounce(async () => {
            if (!trackBuffer || !vocalBuffer) return;

            if (isPlaying) {
                wasPlaying = true;
                wavesurfer.pause();
            }

            const trackVol = parseInt(document.getElementById('track-volume').value) / 100;
            const vocalVol = parseInt(document.getElementById('vocal-volume').value) / 100;

            const mixedBuffer = await renderMixedAudio(trackBuffer, vocalBuffer, trackVol, vocalVol);

            const wavBlob = audioBufferToWav(mixedBuffer);

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }
            previewUrl = URL.createObjectURL(wavBlob);

            wavesurfer.load(previewUrl);
        }, 300);

        // Set up event listeners
        function setupEventListeners() {
            // Play/Pause button
            document.getElementById('playBtn').addEventListener('click', function() {
                if (!wavesurfer.isReady) return;
                
                if (isPlaying) {
                    wavesurfer.pause();
                    this.innerHTML = '<svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><polygon points="6,4 6,16 16,10" fill="currentColor" /></svg> Play';
                } else {
                    wavesurfer.play();
                    this.innerHTML = '<svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><rect x="6" y="6" width="3" height="8" fill="currentColor" /><rect x="11" y="6" width="3" height="8" fill="currentColor" /></svg> Pause';
                }
                
                isPlaying = !isPlaying;
            });
            
            // Stop button
            document.getElementById('stopBtn').addEventListener('click', function() {
                if (!wavesurfer.isReady) return;
                
                wavesurfer.stop();
                currentPosition = 0;
                isPlaying = false;
                document.getElementById('playBtn').innerHTML = '<svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><polygon points="6,4 6,16 16,10" fill="currentColor" /></svg> Play';
            });
            
            // Track volume slider
            document.getElementById('track-volume').addEventListener('input', function() {
                const value = this.value;
                document.getElementById('track-volume-value').textContent = value + '%';
                updateMix();
            });
            
            // Vocal volume slider
            document.getElementById('vocal-volume').addEventListener('input', function() {
                const value = this.value;
                document.getElementById('vocal-volume-value').textContent = value + '%';
                updateMix();
            });
            
            // Render button
            document.getElementById('renderBtn').addEventListener('click', async function() {
                if (!selectedTrackId || !selectedVocalId) return;
                
                // Show loading modal
                document.getElementById('loading-modal-title').textContent = 'Rendering Mix';
                document.getElementById('loading-modal-message').textContent = 'Please wait while we process your audio...';
                document.getElementById('loading-modal').classList.remove('hidden');
                
                // Simulate server delay while rendering mix
                setTimeout(async () => {
                    const trackVol = parseInt(document.getElementById('track-volume').value) / 100;
                    const vocalVol = parseInt(document.getElementById('vocal-volume').value) / 100;

                    const mixedBuffer = await renderMixedAudio(trackBuffer, vocalBuffer, trackVol, vocalVol);

                    const wavBlob = audioBufferToWav(mixedBuffer);

                    if (mixedAudioUrl) {
                        URL.revokeObjectURL(mixedAudioUrl);
                    }
                    mixedAudioUrl = URL.createObjectURL(wavBlob);
                    
                    // Hide loading modal
                    document.getElementById('loading-modal').classList.add('hidden');
                    
                    // Enable download button
                    document.getElementById('downloadBtn').disabled = false;
                    
                    // Add listen to mix button
                    addListenToMixButton();
                    
                    // Alert user
                    alert('Mix rendered successfully! You can now listen to or download it.');
                }, 3000);
            });
            
            // Download button
            document.getElementById('downloadBtn').addEventListener('click', function() {
                if (mixedAudioUrl) {
                    const a = document.createElement('a');
                    a.href = mixedAudioUrl;
                    a.download = 'vocal-track-mix.wav';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                } else {
                    alert('No mixed audio available. Please render the mix first.');
                }
            });
        }

        // Add a button to listen to the mixed track
        function addListenToMixButton() {
            // Check if the button already exists
            if (document.getElementById('listenToMixBtn')) {
                return;
            }
            
            // Create a new button
            const listenBtn = document.createElement('button');
            listenBtn.id = 'listenToMixBtn';
            listenBtn.className = 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-lg flex items-center justify-center';
            listenBtn.innerHTML = `
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Listen to Mix
            `;
            
            // Add event listener
            listenBtn.addEventListener('click', function() {
                if (mixedAudioUrl) {
                    currentPosition = 0; // Reset position for listening to mix
                    wavesurfer.load(mixedAudioUrl);
                    wavesurfer.on('ready', () => {
                        wavesurfer.play();
                        isPlaying = true;
                        document.getElementById('playBtn').innerHTML = '<svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><rect x="6" y="6" width="3" height="8" fill="currentColor" /><rect x="11" y="6" width="3" height="8" fill="currentColor" /></svg> Pause';
                    });
                }
            });
            
            // Add the button to the DOM
            const buttonContainer = document.querySelector('.mt-8.flex.flex-col.sm\\:flex-row.justify-center');
            buttonContainer.appendChild(listenBtn);
        }
        
        // Check if render button should be enabled
        function checkRenderButtonState() {
            const renderBtn = document.getElementById('renderBtn');
            renderBtn.disabled = !(selectedTrackId && selectedVocalId);
        }

        // Update timer display
        function updateTimer() {
            if (!wavesurfer.isReady) return;
            
            const currentTime = wavesurfer.getCurrentTime();
            const duration = wavesurfer.getDuration();
            
            document.getElementById('current-time').textContent = formatTime(currentTime);
            document.getElementById('total-time').textContent = formatTime(duration);
        }

        // Format time in MM:SS
        function formatTime(seconds) {
            seconds = Math.floor(seconds);
            const minutes = Math.floor(seconds / 60);
            seconds = seconds % 60;
            return minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
        }
    </script>
</x-app-layout>