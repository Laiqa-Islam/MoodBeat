<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900">
        <!-- Header Section -->
        <div class="container mx-auto px-4 py-8">
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold text-white mb-4 flex items-center justify-center">
                    <span class="mr-4">🎤</span>
                    Record Vocals
                    <span class="ml-4">🎵</span>
                </h1>
                <p class="text-gray-300 text-lg max-w-2xl mx-auto">
                    Add your vocals to your track. Use your microphone to record and enhance your mix.
                </p>
            </div>

            <!-- Control Panel -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 border border-white/20">
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <button id="recordBtn"
                        class="bg-gradient-to-r border-2 border-red-800 from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2"
                                fill="none" />
                            <circle cx="10" cy="10" r="4" fill="currentColor" />
                        </svg>
                        Start Recording
                    </button>
                    <button id="stopBtn" disabled
                        class="bg-gradient-to-r border-2 border-gray-700 from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <rect x="6" y="6" width="8" height="8" fill="currentColor" />
                        </svg>
                        Stop Recording
                    </button>
                    <button id="playBtn" disabled
                        class="bg-gradient-to-r border-2 border-green-800 from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <polygon points="6,4 6,16 16,10" fill="currentColor" />
                        </svg>
                        Play Recording
                    </button>
                    <button id="saveBtn" disabled
                        class="bg-gradient-to-r border-2 border-blue-800 from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17 3H3a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm-5 12h-4v-2h4v2zm6-4H2V5h16v6z" fill="currentColor" />
                        </svg>
                        Save Vocal
                    </button>
                </div>
            </div>

            <!-- Recording Status -->
            <div id="recordingStatus" class="mt-8 text-center hidden">
                <div
                    class="inline-flex items-center gap-2 bg-red-500/20 border border-red-500/50 rounded-full px-6 py-3">
                    <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                    <span class="text-red-300 font-semibold">Recording... <span id="recordingTimer" class="text-red-200">0.0s</span></span>
                </div>
            </div>

            <!-- Waveform Display -->
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 mb-8 border border-white/10">
                <div id="waveform" class="w-full h-32 bg-black/20 rounded-xl"></div>
                <div id="timer" class="text-center mt-2 text-gray-400 font-mono">0:00 / 0:00</div>
            </div>

            <!-- Effects Controls -->
            <div class="effects-panel mt-5 p-5 bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10 text-white mb-8">
                <h5 class="text-sm font-semibold mb-3 text-white">🎛️ Audio Effects</h5>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Reverb -->
                    <div class="effect-control">
                        <label class="text-xs font-medium text-gray-200">Reverb</label>
                        <input type="range" id="reverb-slider" class="accent-purple-500 w-full" min="0" max="1" step="0.01" value="0">
                        <span id="reverb-value" class="text-xs text-purple-200">0</span>
                    </div>

                    <!-- Chorus -->
                    <div class="effect-control">
                        <label class="text-xs font-medium text-gray-200">Chorus</label>
                        <input type="range" id="chorus-slider" class="accent-indigo-500 w-full" min="0" max="1" step="0.01" value="0">
                        <span id="chorus-value" class="text-xs text-indigo-200">0</span>
                    </div>

                    <!-- Low EQ -->
                    <div class="effect-control">
                        <label class="text-xs font-medium text-gray-200">Low EQ</label>
                        <input type="range" id="low-eq-slider" class="accent-emerald-500 w-full" min="-12" max="12" step="0.1" value="0">
                        <span id="low-eq-value" class="text-xs text-emerald-200">0dB</span>
                    </div>

                    <!-- Mid EQ -->
                    <div class="effect-control">
                        <label class="text-xs font-medium text-gray-200">Mid EQ</label>
                        <input type="range" id="mid-eq-slider" class="accent-yellow-500 w-full" min="-12" max="12" step="0.1" value="0">
                        <span id="mid-eq-value" class="text-xs text-yellow-200">0dB</span>
                    </div>

                    <!-- High EQ -->
                    <div class="effect-control">
                        <label class="text-xs font-medium text-gray-200">High EQ</label>
                        <input type="range" id="high-eq-slider" class="accent-pink-500 w-full" min="-12" max="12" step="0.1" value="0">
                        <span id="high-eq-value" class="text-xs text-pink-200">0dB</span>
                    </div>

                    <!-- Distortion -->
                    <div class="effect-control">
                        <label class="text-xs font-medium text-gray-200">Distortion</label>
                        <input type="range" id="distortion-slider" class="accent-rose-500 w-full" min="0" max="1" step="0.01" value="0">
                        <span id="distortion-value" class="text-xs text-rose-200">0</span>
                    </div>

                    <!-- Pitch Control -->
                    <div class="effect-control">
                        <label class="text-xs font-medium text-gray-200">Pitch</label>
                        <input type="range" id="pitch-slider" class="accent-cyan-500 w-full" min="-12" max="12" step="0.1" value="0">
                        <span id="pitch-value" class="text-xs text-cyan-200">0</span>
                    </div>
                </div>
            </div>

            <!-- Render with Track Button (Initially Disabled) -->
            <div class="flex justify-center mb-8">
                <button id="renderWithTrackBtn" disabled
                    class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 opacity-50 cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                    </svg>
                    Render Vocals with Track
                </button>
            </div>

            <!-- Save Modal -->
            <div id="saveModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden">
                <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 border border-gray-700">
                    <h2 class="text-2xl font-bold text-white mb-4">Save Your Vocal</h2>
                    <form id="saveForm">
                        @csrf
                        <div class="mb-4">
                            <label for="vocalName" class="block text-gray-300 mb-2">Vocal Name</label>
                            <input type="text" id="vocalName" name="vocalName"
                                class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="My Awesome Vocal" required>
                        </div>
                        <div class="flex justify-end gap-3 mt-6">
                            <button type="button" id="cancelSave"
                                class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-xl transition-colors">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-xl transition-colors">
                                Save Vocal
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Save Status -->
            <div id="saveStatus" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden">
                <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 border border-gray-700 flex flex-col items-center">
                    <div class="w-16 h-16 border-4 border-t-blue-500 border-r-transparent border-b-transparent border-l-transparent rounded-full animate-spin mb-4"></div>
                    <p class="text-white text-lg">Saving your vocal...</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/wavesurfer.js@6.6.3/dist/wavesurfer.js"></script>
    <script>
        let isRecording = false;
        let mediaRecorder;
        let audioChunks = [];
        let audioBlob;
        let audioUrl;
        let startTime;
        let recordingTimerInterval;
        let wavesurfer;
        
        // Audio effects object
        let effects = {
            reverb: 0,
            chorus: 0,
            lowEQ: 0,
            midEQ: 0,
            highEQ: 0,
            distortion: 0,
            pitch: 0
        };

        // Initialize WaveSurfer
        document.addEventListener('DOMContentLoaded', function() {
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

            // Update timer on play, pause, and timeupdate
            wavesurfer.on('audioprocess', () => {
                updateTimer();
            });

            wavesurfer.on('ready', () => {
                updateTimer();
                document.getElementById('playBtn').disabled = false;
                // Apply any effects that were set
                applyAllEffects();
            });

            wavesurfer.on('finish', () => {
                document.getElementById('playBtn').innerHTML = '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><polygon points="6,4 6,16 16,10" fill="currentColor" /></svg> Play Recording';
            });
            
            // Initialize effect controls
            initializeEffectControls();
        });
        
        // Initialize all effect controls
        function initializeEffectControls() {
            // Reverb control
            const reverbSlider = document.getElementById('reverb-slider');
            const reverbValue = document.getElementById('reverb-value');
            reverbSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.reverb = value;
                reverbValue.textContent = value.toFixed(2);
                applyAllEffects();
            });

            // Chorus control
            const chorusSlider = document.getElementById('chorus-slider');
            const chorusValue = document.getElementById('chorus-value');
            chorusSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.chorus = value;
                chorusValue.textContent = value.toFixed(2);
                applyAllEffects();
            });

            // EQ controls
            const lowEQSlider = document.getElementById('low-eq-slider');
            const lowEQValue = document.getElementById('low-eq-value');
            lowEQSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.lowEQ = value;
                lowEQValue.textContent = value.toFixed(1) + 'dB';
                applyAllEffects();
            });

            const midEQSlider = document.getElementById('mid-eq-slider');
            const midEQValue = document.getElementById('mid-eq-value');
            midEQSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.midEQ = value;
                midEQValue.textContent = value.toFixed(1) + 'dB';
                applyAllEffects();
            });

            const highEQSlider = document.getElementById('high-eq-slider');
            const highEQValue = document.getElementById('high-eq-value');
            highEQSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.highEQ = value;
                highEQValue.textContent = value.toFixed(1) + 'dB';
                applyAllEffects();
            });

            // Distortion control
            const distortionSlider = document.getElementById('distortion-slider');
            const distortionValue = document.getElementById('distortion-value');
            distortionSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.distortion = value;
                distortionValue.textContent = value.toFixed(2);
                applyAllEffects();
            });

            // Pitch control
            const pitchSlider = document.getElementById('pitch-slider');
            const pitchValue = document.getElementById('pitch-value');
            pitchSlider.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value);
                effects.pitch = value;
                pitchValue.textContent = value.toFixed(1) + (value === 0 ? '' : value > 0 ? '+' : '') + 'st';
                applyAllEffects();
            });
        }
        
        // Apply all audio effects
        function applyAllEffects() {
            if (!wavesurfer || !wavesurfer.isReady) return;
            
            let finalVolume = 1.0;
            let finalRate = 1.0;
            
            // Apply EQ effects (simulated by volume changes)
            const lowGain = Math.pow(10, effects.lowEQ / 20);
            const midGain = Math.pow(10, effects.midEQ / 20);
            const highGain = Math.pow(10, effects.highEQ / 20);
            const avgGain = (lowGain + midGain + highGain) / 3;
            finalVolume *= Math.max(0.1, Math.min(2, avgGain));

            // Apply reverb effect
            if (effects.reverb > 0) {
                finalVolume *= Math.max(0.05, 1 - effects.reverb * 0.8);
                finalRate = 1 + (effects.reverb * 0.15);
            }

            // Apply chorus effect
            if (effects.chorus > 0) {
                finalRate = 1 + (effects.chorus - 0.5) * 0.4;
            }

            // Apply distortion effect
            if (effects.distortion > 0) {
                finalVolume *= (1 + effects.distortion * 2.0);
                finalRate = 1 + (effects.distortion * 0.08);
            }

            // Apply pitch control
            if (effects.pitch !== 0) {
                const pitchRate = Math.pow(2, effects.pitch / 12);
                finalRate *= pitchRate;
            }

            // Apply final values
            wavesurfer.setVolume(Math.max(0.1, Math.min(3, finalVolume)));

            // Apply playback rate if it's different from 1
            if (Math.abs(finalRate - 1) > 0.001) {
                try {
                    wavesurfer.setPlaybackRate(Math.max(0.5, Math.min(1.5, finalRate)));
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
            
            // Update waveform visuals based on effects
            updateEffectVisuals();
        }
        
        // Update visual feedback for effects
        function updateEffectVisuals() {
            const waveform = document.getElementById('waveform');
            
            // Add visual effects based on active effects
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

        function updateTimer() {
            const currentTime = wavesurfer.getCurrentTime();
            const duration = wavesurfer.getDuration() || 0;
            document.getElementById('timer').textContent = `${formatTime(currentTime)} / ${formatTime(duration)}`;
        }

        function formatTime(seconds) {
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = Math.floor(seconds % 60);
            return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
        }

        // Record button click handler
        document.getElementById('recordBtn').addEventListener('click', async () => {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                
                // Specify the MIME type explicitly
                const options = { mimeType: 'audio/webm' };
                mediaRecorder = new MediaRecorder(stream, options);
                audioChunks = [];

                mediaRecorder.ondataavailable = (event) => {
                    audioChunks.push(event.data);
                };

                mediaRecorder.onstop = () => {
                    // Change the blob type to match the recorder type
                    audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    if (audioUrl) {
                        URL.revokeObjectURL(audioUrl);
                    }
                    audioUrl = URL.createObjectURL(audioBlob);
                    wavesurfer.load(audioUrl);
                    document.getElementById('playBtn').disabled = false;
                    document.getElementById('saveBtn').disabled = false;
                };

                // Start recording
                mediaRecorder.start();
                isRecording = true;
                startTime = Date.now();

                // Update UI
                document.getElementById('recordBtn').disabled = true;
                document.getElementById('stopBtn').disabled = false;
                document.getElementById('playBtn').disabled = true;
                document.getElementById('saveBtn').disabled = true;
                document.getElementById('recordingStatus').classList.remove('hidden');

                // Start the recording timer
                const recordingStartTime = Date.now();
                recordingTimerInterval = setInterval(() => {
                    const elapsedSeconds = (Date.now() - recordingStartTime) / 1000;
                    document.getElementById('recordingTimer').textContent = `${elapsedSeconds.toFixed(1)}s`;
                }, 100);
            } catch (error) {
                console.error('Error accessing microphone:', error);
                alert('Could not access microphone. Please ensure you have a microphone connected and have granted permission to use it.');
            }
        });

        // Stop button click handler
        document.getElementById('stopBtn').addEventListener('click', () => {
            if (mediaRecorder && isRecording) {
                mediaRecorder.stop();
                isRecording = false;

                // Update UI
                document.getElementById('recordBtn').disabled = false;
                document.getElementById('stopBtn').disabled = true;
                document.getElementById('recordingStatus').classList.add('hidden');

                // Stop the recording timer
                if (recordingTimerInterval) {
                    clearInterval(recordingTimerInterval);
                    recordingTimerInterval = null;
                }
            }
        });

        // Play button click handler
        document.getElementById('playBtn').addEventListener('click', () => {
            if (wavesurfer.isPlaying()) {
                wavesurfer.pause();
                document.getElementById('playBtn').innerHTML = '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><polygon points="6,4 6,16 16,10" fill="currentColor" /></svg> Play Recording';
            } else {
                wavesurfer.play();
                document.getElementById('playBtn').innerHTML = '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><rect x="6" y="6" width="3" height="8" fill="currentColor" /><rect x="11" y="6" width="3" height="8" fill="currentColor" /></svg> Pause';
            }
        });

        // Save button click handler
        document.getElementById('saveBtn').addEventListener('click', () => {
            if (!audioBlob) {
                alert('No recording to save! Please record something first.');
                return;
            }
            
            // Show the save modal
            document.getElementById('saveModal').classList.remove('hidden');
            document.getElementById('vocalName').focus();
        });

        // Cancel save button
        document.getElementById('cancelSave').addEventListener('click', () => {
            document.getElementById('saveModal').classList.add('hidden');
            document.getElementById('vocalName').value = '';
        });

        // Save form submission
        document.getElementById('saveForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const vocalName = document.getElementById('vocalName').value.trim();
            if (!vocalName) {
                alert('Please enter a vocal name.');
                return;
            }

            try {
                // Show save status
                document.getElementById('saveStatus').classList.remove('hidden');
                document.getElementById('saveModal').classList.add('hidden');
                
                // Prepare form data
                const formData = new FormData();
                formData.append('vocal_name', vocalName);
                formData.append('vocal_file', audioBlob, `${vocalName.replace(/\s+/g, '_')}.wav`);
                
                // Add CSRF token
                const csrf = document.querySelector('meta[name="csrf-token"]');
                if (csrf) {
                    formData.append('_token', csrf.getAttribute('content'));
                } else {
                    // Log the error response for debugging
                    console.error('Failed to save vocal. Please try again.');
                    document.getElementById('saveStatus').textContent = 'Failed to save vocal. Please try again.';
                    document.getElementById('saveStatus').classList.remove('text-green-500');
                    document.getElementById('saveStatus').classList.add('text-red-500');
                    document.getElementById('saveStatus').classList.remove('hidden');
                    console.error('CSRF token not found');
                    alert('CSRF token not found. Please refresh the page and try again.');
                    document.getElementById('saveStatus').classList.add('hidden');
                    return;
                }
                
                // Send POST request to save the vocal
                const response = await fetch('/vocals', {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Server error:', response.status, errorText);
                    document.getElementById('saveStatus').textContent = `Server error: ${response.status}`;
                    document.getElementById('saveStatus').classList.remove('text-green-500');
                    document.getElementById('saveStatus').classList.add('text-red-500');
                    document.getElementById('saveStatus').classList.remove('hidden');
                    throw new Error(`Server responded with ${response.status}: ${errorText}`);
                }
                
                let result;
                try {
                    result = await response.json();
                } catch (error) {
                    console.error('Save error:', error);
                    document.getElementById('saveStatus').textContent = 'Failed to parse server response. Please try again.';
                    document.getElementById('saveStatus').classList.remove('text-green-500');
                    document.getElementById('saveStatus').classList.add('text-red-500');
                    document.getElementById('saveStatus').classList.remove('hidden');
                    throw error;
                }
                document.getElementById('saveStatus').classList.add('hidden');
                
                if (result.success) {
                    alert('Vocal saved successfully!');
                    
                    // Enable the Render Vocals with Track button after successful save
                    const renderWithTrackBtn = document.getElementById('renderWithTrackBtn');
                    if (renderWithTrackBtn) {
                        renderWithTrackBtn.disabled = false;
                        renderWithTrackBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        renderWithTrackBtn.classList.add('hover:from-indigo-600', 'hover:to-blue-800');
                    }
                    
                    // Optionally redirect back to mixer
                    // window.location.href = '/mixer';
                } else {
                    alert('Failed to save vocal: ' + (result.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Save error:', error);
                document.getElementById('saveStatus').classList.add('hidden');
                alert('Failed to save vocal. Please try again.');
            }
        });
        
        // Render with Track Button Logic
        const renderWithTrackBtn = document.getElementById('renderWithTrackBtn');
        
        // Add click event to redirect to renderVocalsTracks.blade.php when button is clicked
        if (renderWithTrackBtn) {
            renderWithTrackBtn.addEventListener('click', () => {
                window.location.href = '/render-vocals-track';
            });
        }
    </script>
</x-app-layout>