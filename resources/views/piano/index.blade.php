<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900">
        <!-- Header Section -->
    <div class="container mx-auto px-4 py-8">
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold text-white mb-4 flex items-center justify-center">
                    <span class="mr-4">🎹</span>
                    Piano Recorder
                    <span class="ml-4">🎵</span>
                </h1>
                <p class="text-gray-300 text-lg max-w-2xl mx-auto">
                    Create beautiful melodies with our virtual piano. Use your keyboard or click the keys to play
                    notes.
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
                        </svg>
                        Record
                    </button>

                    <button id="stopBtn"
                        class="bg-gradient-to-r border-2 border-yellow-500  dark:border-yellow-800 from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <rect x="6" y="6" width="8" height="8" />
                        </svg>
                        Stop
                    </button>

                    <button id="playBtn"
                        class="bg-gradient-to-r border-2 border-green-400 from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <polygon points="6,4 16,10 6,16" />
                        </svg>
                        Play
                    </button>
                    
                    <button id="exportBtn"
                        class="bg-gradient-to-r border-2 border-purple-400 from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 7a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"/>
                            <path d="M9 13a1 1 0 011-1h6a1 1 0 110 2h-6a1 1 0 01-1-1z"/>
                        </svg>
                        Export WAV
                    </button>
                    
                    <button id="saveBtn"
                        class="bg-gradient-to-r border-2 border-blue-400 from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V6h-1v5.586l-2.293-2.293z"/>
                        </svg>
                        Save Track
                    </button> 
                </div>

                <div class="mt-4 text-center">
                    <p class="text-gray-300 text-sm mb-2">
                        💡 Tip: Use your keyboard keys to play notes quickly!
                    </p>
                    <div class="text-gray-400 text-xs">
                        <p><strong>White Keys:</strong> Numbers (1-7), Letters (Q-U, A-J, Z-M)</p>
                        <p><strong>Black Keys:</strong> Function Keys (F1-F12), Symbols (`-=[\]';)</p>
                    </div>
                </div>
            </div>

            <!-- Piano Keys Section -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-20 border border-white/20">
                <h2 class="text-2xl font-bold text-white mb-6 text-center">Piano Keys</h2>

                @php
                    $whiteKeys = [
                        // Octave 3 (Lower)
                        ['note' => 'c3', 'key' => '1'],
                        ['note' => 'd3', 'key' => '2'],
                        ['note' => 'e3', 'key' => '3'],
                        ['note' => 'f3', 'key' => '4'],
                        ['note' => 'g3', 'key' => '5'],
                        ['note' => 'a3', 'key' => '6'],
                        ['note' => 'b3', 'key' => '7'],
                        
                        // Octave 4 (Middle)
                        ['note' => 'c4', 'key' => 'q'],
                        ['note' => 'd4', 'key' => 'w'],
                        ['note' => 'e4', 'key' => 'e'],
                        ['note' => 'f4', 'key' => 'r'],
                        ['note' => 'g4', 'key' => 't'],
                        ['note' => 'a4', 'key' => 'y'],
                        ['note' => 'b4', 'key' => 'u'],
                        
                        // Octave 5 (Higher)
                        ['note' => 'c5', 'key' => 'a'],
                        ['note' => 'd5', 'key' => 's'],
                        ['note' => 'e5', 'key' => 'd'],
                        ['note' => 'f5', 'key' => 'f'],
                        ['note' => 'g5', 'key' => 'g'],
                        ['note' => 'a5', 'key' => 'h'],
                        ['note' => 'b5', 'key' => 'j'],
                        
                        // Octave 6 (Highest)
                        ['note' => 'c6', 'key' => 'z'],
                        ['note' => 'd6', 'key' => 'x'],
                        ['note' => 'e6', 'key' => 'c'],
                        ['note' => 'f6', 'key' => 'v'],
                        ['note' => 'g6', 'key' => 'b'],
                        ['note' => 'a6', 'key' => 'n'],
                        ['note' => 'b6', 'key' => 'm'],
                    ];

                    $blackKeys = [
                        // Octave 3 (Lower)
                        ['note' => 'c#3', 'key' => 'f1'],
                        ['note' => 'd#3', 'key' => 'f2'],
                        ['note' => 'f#3', 'key' => 'f3'],
                        ['note' => 'g#3', 'key' => 'f4'],
                        ['note' => 'a#3', 'key' => 'f5'],
                        
                        // Octave 4 (Middle)
                        ['note' => 'c#4', 'key' => 'f6'],
                        ['note' => 'd#4', 'key' => 'f7'],
                        ['note' => 'f#4', 'key' => 'f8'],
                        ['note' => 'g#4', 'key' => 'f9'],
                        ['note' => 'a#4', 'key' => 'f10'],
                        
                        // Octave 5 (Higher)
                        ['note' => 'c#5', 'key' => 'f11'],
                        ['note' => 'd#5', 'key' => 'f12'],
                        ['note' => 'f#5', 'key' => '`'],
                        ['note' => 'g#5', 'key' => '-'],
                        ['note' => 'a#5', 'key' => '='],
                        
                        // Octave 6 (Highest)
                        ['note' => 'c#6', 'key' => '['],
                        ['note' => 'd#6', 'key' => ']'],
                        ['note' => 'f#6', 'key' => '\\'],
                        ['note' => 'g#6', 'key' => ';'],
                        ['note' => 'a#6', 'key' => '\''],
                    ];
                @endphp

                <!-- Black Keys Row -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-white mb-4 text-center">Black Keys (Sharps/Flats)</h3>
                    <div class="flex flex-wrap justify-center gap-2">
                        @foreach ($blackKeys as $k)
                            <button
                                class="note-btn group bg-gradient-to-br from-gray-800 to-black hover:from-gray-700 hover:to-gray-800 text-white border border-gray-600/50 rounded-xl px-3 py-3 text-center shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105 active:scale-95"
                                style="width: 70px;" data-note="{{ $k['note'] }}" data-key="{{ $k['key'] }}">
                                <div class="font-bold text-sm mb-1">{{ strtoupper($k['note']) }}</div>
                                <div class="text-xs text-gray-400 bg-gray-700/50 rounded-full px-2 py-1 inline-block">
                                    {{ $k['key'] }}
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- White Keys Row -->
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4 text-center">White Keys (Natural Notes)</h3>
                    <div class="flex flex-wrap justify-center gap-3">
                        @foreach ($whiteKeys as $k)
                            <button
                                class="note-btn group bg-gradient-to-br from-slate-700 to-slate-800 hover:from-slate-600 hover:to-slate-700 text-white border border-slate-500/50 rounded-xl px-4 py-4 text-center shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105 active:scale-95"
                                style="width: 80px;" data-note="{{ $k['note'] }}" data-key="{{ $k['key'] }}">
                                <div class="font-bold text-lg mb-1">{{ strtoupper($k['note']) }}</div>
                                <div class="text-xs text-slate-300 bg-slate-600/50 rounded-full px-2 py-1 inline-block">
                                    {{ strtoupper($k['key']) }}
                                </div>
                            </button>
                        @endforeach
                    </div>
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

            <!-- Playing Status -->
            <div id="playingStatus" class="mt-8 text-center hidden">
                <div
                    class="inline-flex items-center gap-2 bg-green-500/20 border border-green-500/50 rounded-full px-6 py-3">
                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-green-300 font-semibold">Playing...</span>
                </div>
            </div>

            <!-- Save Track Modal -->
            <div id="saveModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Save Your Track</h3>
                        <p class="text-gray-600">Give your track a memorable name</p>
                    </div>
                    
                    <form id="saveTrackForm">
                        <div class="mb-6">
                            <label for="trackName" class="block text-sm font-medium text-gray-700 mb-2">Track Name</label>
                            <input type="text" id="trackName" name="trackName" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Enter track name..." required>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="button" id="cancelSave" 
                                class="flex-1 px-4 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-colors">
                                Cancel
                            </button>
                            <button type="submit" id="confirmSave"
                                class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition-all">
                                Save Track
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Save Status -->
            <div id="saveStatus" class="mt-8 text-center hidden">
                <div
                    class="inline-flex items-center gap-2 bg-blue-500/20 border border-blue-500/50 rounded-full px-6 py-3">
                    <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                    <span class="text-blue-300 font-semibold">Saving track...</span>
                </div>
            </div>
            
        </div>
    </div>

    <script src="https://unpkg.com/wavesurfer.js"></script>
    <script src="https://unpkg.com/wavesurfer.js/dist/plugin/wavesurfer.timeline.min.js"></script>

    <script src="https://unpkg.com/tone@14.8.39/build/Tone.js"></script>
    <script>
        let isRecording = false;
        let startTime;
        let sequence = [];
        let recordingTimerInterval;
        let audioContext;
        let blackKeySamples = {};

        // Function to create black key sounds by pitch-shifting white keys
        async function createBlackKeySound(blackKeyNote, whiteKeyNote) {
            if (blackKeySamples[blackKeyNote]) {
                return blackKeySamples[blackKeyNote];
            }

            try {
                // Create audio context if not exists
                if (!audioContext) {
                    audioContext = new (window.AudioContext || window.webkitAudioContext)();
                }

                // Fetch the white key sound
                const response = await fetch(`/sounds/piano/${whiteKeyNote}.ogg`);
                const arrayBuffer = await response.arrayBuffer();
                const whiteKeyBuffer = await audioContext.decodeAudioData(arrayBuffer);

                // Calculate pitch shift ratio (black keys are half step higher)
                const pitchRatio = Math.pow(2, 1/12); // Half step up

                // Create pitch-shifted buffer
                const blackKeyBuffer = await pitchShiftAudioBuffer(whiteKeyBuffer, pitchRatio);
                
                blackKeySamples[blackKeyNote] = blackKeyBuffer;
                return blackKeyBuffer;
            } catch (error) {
                console.error(`Failed to create black key sound for ${blackKeyNote}:`, error);
                return null;
            }
        }

        // Function to pitch shift an audio buffer
        async function pitchShiftAudioBuffer(audioBuffer, pitchRatio) {
            const sampleRate = audioBuffer.sampleRate;
            const length = audioBuffer.length;
            const newLength = Math.round(length / pitchRatio);
            
            const newBuffer = audioContext.createBuffer(
                audioBuffer.numberOfChannels,
                newLength,
                sampleRate
            );

            for (let channel = 0; channel < audioBuffer.numberOfChannels; channel++) {
                const inputData = audioBuffer.getChannelData(channel);
                const outputData = newBuffer.getChannelData(channel);

                for (let i = 0; i < newLength; i++) {
                    const inputIndex = i * pitchRatio;
                    const inputIndexFloor = Math.floor(inputIndex);
                    const inputIndexCeil = Math.min(inputIndexFloor + 1, length - 1);
                    const fraction = inputIndex - inputIndexFloor;

                    outputData[i] = inputData[inputIndexFloor] * (1 - fraction) + 
                                   inputData[inputIndexCeil] * fraction;
                }
            }

            return newBuffer;
        }

        // Create a custom sampler that handles both white and black keys
        const whiteKeyNotes = [
            @foreach ($whiteKeys as $k)
                "{{ $k['note'] }}",
            @endforeach
        ];

        const blackKeyNotes = [
            @foreach ($blackKeys as $k)
                "{{ $k['note'] }}",
            @endforeach
        ];

        // Map black keys to their corresponding white keys for pitch shifting
        const blackToWhiteKeyMap = {
            'c#3': 'c3', 'd#3': 'd3', 'f#3': 'f3', 'g#3': 'g3', 'a#3': 'a3',
            'c#4': 'c4', 'd#4': 'd4', 'f#4': 'f4', 'g#4': 'g4', 'a#4': 'a4',
            'c#5': 'c5', 'd#5': 'd5', 'f#5': 'f5', 'g#5': 'g5', 'a#5': 'a5',
            'c#6': 'c6', 'd#6': 'd6', 'f#6': 'f6', 'g#6': 'g6', 'a#6': 'a6',
        };

        const synth = new Tone.Sampler({
            urls: {
                @foreach ($whiteKeys as $k)
                    "{{ $k['note'] }}": "{{ strtolower($k['note']) }}.ogg",
                @endforeach
            },
            baseUrl: "/sounds/piano/",
            onload: () => console.log("Sampler loaded")
        }).toDestination();

        async function playNote(note, key = null) {
            // Check if it's a black key
            if (blackKeyNotes.includes(note)) {
                const whiteKeyNote = blackToWhiteKeyMap[note];
                if (whiteKeyNote) {
                    const blackKeyBuffer = await createBlackKeySound(note, whiteKeyNote);
                    if (blackKeyBuffer) {
                        // Create a temporary audio source for the black key
                        const source = audioContext.createBufferSource();
                        source.buffer = blackKeyBuffer;
                        source.connect(audioContext.destination);
                        source.start();
                    }
                }
            } else {
                // Play white key normally
                synth.triggerAttackRelease(note, "8n");
            }

            const button = [...document.querySelectorAll('.note-btn')].find(btn => btn.dataset.note === note);
            if (button) {
                // Add visual feedback with multiple effects
                button.classList.add('bg-gradient-to-br', 'from-yellow-400', 'to-orange-500', 'scale-110', 'shadow-2xl');
                button.style.transform = 'scale(1.1)';
                button.style.boxShadow = '0 0 20px rgba(251, 191, 36, 0.8)';

                setTimeout(() => {
                    button.classList.remove('bg-gradient-to-br', 'from-yellow-400', 'to-orange-500', 'scale-110',
                        'shadow-2xl');
                    button.style.transform = '';
                    button.style.boxShadow = '';
                }, 200);
            }

            if (isRecording) {
                sequence.push({
                    note,
                    time: Tone.now() - startTime
                });
            }
        }

        // Click handling
        document.querySelectorAll('.note-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                playNote(btn.dataset.note);
            });
        });

        // Keyboard input
        document.addEventListener('keydown', (e) => {
            // Check if modal is open and user is typing in input field
            const modal = document.getElementById('saveModal');
            const isModalOpen = !modal.classList.contains('hidden');
            const activeElement = document.activeElement;
            const isTypingInModal = isModalOpen && (activeElement.tagName === 'INPUT' || activeElement.tagName === 'TEXTAREA');
            
            // If user is typing in modal, don't interfere with keyboard input
            if (isTypingInModal) {
                return;
            }
            
            const key = e.key.toLowerCase();
            const button = [...document.querySelectorAll('.note-btn')].find(btn => btn.dataset.key === key);
            if (button) {
                // Prevent default browser behavior for function keys and other piano keys
                e.preventDefault();
                playNote(button.dataset.note, key);
            }
            
            // Also prevent default for specific keys that might have browser shortcuts
            const pianoKeys = ['f1', 'f2', 'f3', 'f4', 'f5', 'f6', 'f7', 'f8', 'f9', 'f10', 'f11', 'f12'];
            if (pianoKeys.includes(key)) {
                e.preventDefault();
            }
        });

        document.getElementById('recordBtn').addEventListener('click', () => {
            isRecording = true;
            startTime = Tone.now();
            sequence = [];

            document.getElementById('recordBtn').disabled = true;
            document.getElementById('stopBtn').disabled = false;
            document.getElementById('playBtn').disabled = true;
            document.getElementById('recordingStatus').classList.remove('hidden');
            
            // Start the recording timer
            const recordingStartTime = Date.now();
            recordingTimerInterval = setInterval(() => {
                const elapsedSeconds = (Date.now() - recordingStartTime) / 1000;
                document.getElementById('recordingTimer').textContent = `${elapsedSeconds.toFixed(1)}s`;
            }, 100); // Update every 100ms for smooth display
        });

        document.getElementById('stopBtn').addEventListener('click', () => {
            isRecording = false;

            document.getElementById('recordBtn').disabled = false;
            document.getElementById('stopBtn').disabled = true;
            document.getElementById('playBtn').disabled = false;
            document.getElementById('exportBtn').disabled = false;
            document.getElementById('saveBtn').disabled = false;
            document.getElementById('recordingStatus').classList.add('hidden');
            
            // Stop the recording timer
            if (recordingTimerInterval) {
                clearInterval(recordingTimerInterval);
                recordingTimerInterval = null;
            }
        });

        document.getElementById('playBtn').addEventListener('click', async () => {
            await Tone.start();

            if (!sequence || sequence.length === 0) {
                console.log('No recording found, showing notification');
                showNotification('No recording to play! Please record something first.', 'error');
                return;
            }


            // Show playing status
            document.getElementById('playingStatus').classList.remove('hidden');
            document.getElementById('playBtn').disabled = true;
            document.getElementById('recordBtn').disabled = true;

            // Play each note with visual feedback
            sequence.forEach(({
                note,
                time
            }) => {
                // Play the sound
                synth.triggerAttackRelease(note, "8n", Tone.now() + time);

                // Add visual feedback for the key being played
                setTimeout(() => {
                    const button = [...document.querySelectorAll('.note-btn')].find(btn => btn
                        .dataset.note === note);
                    if (button) {
                        button.classList.add('bg-gradient-to-br', 'from-green-400',
                            'to-green-500', 'scale-110', 'shadow-2xl');
                        button.style.transform = 'scale(1.1)';
                        button.style.boxShadow = '0 0 20px rgba(34, 197, 94, 0.8)';

                        setTimeout(() => {
                            button.classList.remove('bg-gradient-to-br',
                                'from-green-400', 'to-green-500', 'scale-110',
                                'shadow-2xl');
                            button.style.transform = '';
                            button.style.boxShadow = '';
                        }, 200);
                    }
                }, time * 1000); // Convert to milliseconds
            });

            // Hide playing status after playback is complete
            const totalDuration = Math.max(...sequence.map(s => s.time)) + 0.5; // Add 0.5s buffer
            setTimeout(() => {
                document.getElementById('playingStatus').classList.add('hidden');
                document.getElementById('playBtn').disabled = false;
                document.getElementById('recordBtn').disabled = false;
            }, totalDuration * 1000);
        });

        // Export functionality
        document.getElementById('exportBtn').addEventListener('click', async () => {
            if (sequence.length === 0) {
                alert('No recording to export! Please record something first.');
                return;
            }

            try {
                // Show export status
                const exportStatus = document.createElement('div');
                exportStatus.className = 'mt-8 text-center';
                exportStatus.innerHTML = `
                    <div class="inline-flex items-center gap-2 bg-blue-500/20 border border-blue-500/50 rounded-full px-6 py-3">
                        <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                        <span class="text-blue-300 font-semibold">Exporting...</span>
                    </div>
                `;
                document.querySelector('.container').appendChild(exportStatus);

                // Start Tone.js audio context
                await Tone.start();
                
                // Create a new audio context for recording
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const sampleRate = audioContext.sampleRate;
                
                // Calculate total duration
                const totalDuration = Math.max(...sequence.map(s => s.time)) + 1;
                const bufferLength = Math.ceil(totalDuration * sampleRate);
                const audioBuffer = audioContext.createBuffer(1, bufferLength, sampleRate);
                const channelData = audioBuffer.getChannelData(0);
                
                // Create a buffer to store all the piano samples
                const pianoSamples = {};
                
                // Pre-load all piano samples (white keys and generate black keys)
                const samplePromises = sequence.map(async ({ note }) => {
                    if (!pianoSamples[note]) {
                        try {
                            if (blackKeyNotes.includes(note)) {
                                // Generate black key sound from white key
                                const whiteKeyNote = blackToWhiteKeyMap[note];
                                if (whiteKeyNote) {
                                    const blackKeyBuffer = await createBlackKeySound(note, whiteKeyNote);
                                    if (blackKeyBuffer) {
                                        pianoSamples[note] = blackKeyBuffer;
                                    }
                                }
                            } else {
                                // Load white key normally
                                const response = await fetch(`/sounds/piano/${note}.ogg`);
                                const arrayBuffer = await response.arrayBuffer();
                                const audioBuffer = await audioContext.decodeAudioData(arrayBuffer);
                                pianoSamples[note] = audioBuffer;
                            }
                        } catch (error) {
                            console.error(`Failed to load sample for ${note}:`, error);
                        }
                    }
                });
                
                await Promise.all(samplePromises);
                
                // Generate audio by placing the actual piano samples at the correct times
                sequence.forEach(({ note, time }) => {
                    if (pianoSamples[note]) {
                        const startSample = Math.floor(time * sampleRate);
                        const sampleBuffer = pianoSamples[note];
                        const sampleData = sampleBuffer.getChannelData(0);
                        
                        // Copy the sample data to the output buffer
                        for (let i = 0; i < sampleData.length && startSample + i < bufferLength; i++) {
                            channelData[startSample + i] += sampleData[i] * 0.5; // Mix with existing audio
                        }
                    }
                });

                // Convert to WAV format
                const wavBlob = audioBufferToWav(audioBuffer);
                
                // Create download link
                const url = URL.createObjectURL(wavBlob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `piano-recording-${new Date().toISOString().slice(0, 19).replace(/:/g, '-')}.wav`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
                
                // Remove export status
                exportStatus.remove();
                
                alert('Recording exported successfully!');
                
            } catch (error) {
                console.error('Export error:', error);
                alert('Failed to export recording. Please try again.');
            }
        });



        // Helper function to convert AudioBuffer to WAV
        function audioBufferToWav(buffer) {
            const length = buffer.length;
            const numberOfChannels = buffer.numberOfChannels;
            const sampleRate = buffer.sampleRate;
            const arrayBuffer = new ArrayBuffer(44 + length * numberOfChannels * 2);
            const view = new DataView(arrayBuffer);
            
            // WAV header
            const writeString = (offset, string) => {
                for (let i = 0; i < string.length; i++) {
                    view.setUint8(offset + i, string.charCodeAt(i));
                }
            };
            
            writeString(0, 'RIFF');
            view.setUint32(4, 36 + length * numberOfChannels * 2, true);
            writeString(8, 'WAVE');
            writeString(12, 'fmt ');
            view.setUint32(16, 16, true);
            view.setUint16(20, 1, true);
            view.setUint16(22, numberOfChannels, true);
            view.setUint32(24, sampleRate, true);
            view.setUint32(28, sampleRate * numberOfChannels * 2, true);
            view.setUint16(32, numberOfChannels * 2, true);
            view.setUint16(34, 16, true);
            writeString(36, 'data');
            view.setUint32(40, length * numberOfChannels * 2, true);
            
            // Audio data
            let offset = 44;
            for (let i = 0; i < length; i++) {
                for (let channel = 0; channel < numberOfChannels; channel++) {
                    const sample = Math.max(-1, Math.min(1, buffer.getChannelData(channel)[i]));
                    view.setInt16(offset, sample < 0 ? sample * 0x8000 : sample * 0x7FFF, true);
                    offset += 2;
                }
            }
            
            return new Blob([arrayBuffer], { type: 'audio/wav' });
        }

        // Save button functionality
        document.getElementById('saveBtn').addEventListener('click', () => {
            if (sequence.length === 0) {
                alert('No recording to save! Please record something first.');
                return;
            }
            
            // Show the save modal
            document.getElementById('saveModal').classList.remove('hidden');
            document.getElementById('trackName').focus();
        });

        // Cancel save button
        document.getElementById('cancelSave').addEventListener('click', () => {
            document.getElementById('saveModal').classList.add('hidden');
            document.getElementById('trackName').value = '';
        });

        // Save track form submission
        document.getElementById('saveTrackForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const trackName = document.getElementById('trackName').value.trim();
            if (!trackName) {
                alert('Please enter a track name.');
                return;
            }

            try {
                // Show save status
                document.getElementById('saveStatus').classList.remove('hidden');
                document.getElementById('saveModal').classList.add('hidden');
                
                // Start Tone.js audio context
                await Tone.start();
                
                // Create a new audio context for recording
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const sampleRate = audioContext.sampleRate;
                
                // Calculate total duration
                const totalDuration = Math.max(...sequence.map(s => s.time)) + 1;
                const bufferLength = Math.ceil(totalDuration * sampleRate);
                const audioBuffer = audioContext.createBuffer(1, bufferLength, sampleRate);
                const channelData = audioBuffer.getChannelData(0);
                
                // Create a buffer to store all the piano samples
                const pianoSamples = {};
                
                // Pre-load all piano samples (white keys and generate black keys)
                const samplePromises = sequence.map(async ({ note }) => {
                    if (!pianoSamples[note]) {
                        try {
                            if (blackKeyNotes.includes(note)) {
                                // Generate black key sound from white key
                                const whiteKeyNote = blackToWhiteKeyMap[note];
                                if (whiteKeyNote) {
                                    const blackKeyBuffer = await createBlackKeySound(note, whiteKeyNote);
                                    if (blackKeyBuffer) {
                                        pianoSamples[note] = blackKeyBuffer;
                                    }
                                }
                            } else {
                                // Load white key normally
                                const response = await fetch(`/sounds/piano/${note}.ogg`);
                                const arrayBuffer = await response.arrayBuffer();
                                const audioBuffer = await audioContext.decodeAudioData(arrayBuffer);
                                pianoSamples[note] = audioBuffer;
                            }
                        } catch (error) {
                            console.error(`Failed to load sample for ${note}:`, error);
                        }
                    }
                });
                
                await Promise.all(samplePromises);
                
                // Generate audio by placing the actual piano samples at the correct times
                sequence.forEach(({ note, time }) => {
                    if (pianoSamples[note]) {
                        const startSample = Math.floor(time * sampleRate);
                        const sampleBuffer = pianoSamples[note];
                        const sampleData = sampleBuffer.getChannelData(0);
                        
                        // Copy the sample data to the output buffer
                        for (let i = 0; i < sampleData.length && startSample + i < bufferLength; i++) {
                            channelData[startSample + i] += sampleData[i] * 0.5; // Mix with existing audio
                        }
                    }
                });

                // Convert to WAV format
                const wavBlob = audioBufferToWav(audioBuffer);
                
                // Convert blob to base64
                const reader = new FileReader();
                reader.onload = async () => {
                    const base64Data = reader.result;
                    
                    // Send to server
                    const response = await fetch('/mix-tracks', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            track_name: trackName,
                            audio_data: base64Data
                        })
                    });
                    
                    const result = await response.json();
                    
                    // Hide save status
                    document.getElementById('saveStatus').classList.add('hidden');
                    
                    if (result.success) {
                        alert('Track saved successfully!');
                        document.getElementById('trackName').value = '';
                    } else {
                        alert('Failed to save track: ' + result.message);
                    }
                };
                
                reader.readAsDataURL(wavBlob);
                
            } catch (error) {
                console.error('Save error:', error);
                document.getElementById('saveStatus').classList.add('hidden');
                alert('Failed to save track. Please try again.');
            }
        });

        // Close modal when clicking outside
        document.getElementById('saveModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('saveModal')) {
                document.getElementById('saveModal').classList.add('hidden');
                document.getElementById('trackName').value = '';
            }
        });

    </script>
</x-app-layout>