<x-app-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="container mx-auto px-4 py-8 max-w-6xl">
        <h2 class="text-3xl font-extrabold text-gray-900 mb-10">🎧 Multi-Track Mixer</h2>

        <form id="trackControls" class="space-y-8">
            <div class="mb-10">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Global Mix (Pre-Mixed Version)</h3>
                <div id="globalWaveform" class="w-full h-24 bg-gray-200 rounded-xl mb-2 cursor-pointer"></div>
                <div id="globalTimeline" class="text-xs text-gray-500"></div>
                <div class="mt-4 flex justify-center space-x-6">
                    <div>
                        <button
                            class="bg-purple-600 hover:bg-purple-700 text-white text-lg font-bold py-3 px-8 rounded-full shadow-lg transition duration-300"
                            id="playGlobalMix" type="button">
                            ▶ Play Global Mix
                        </button>
                        <button
                            class="bg-red-600 hover:bg-red-700 text-white text-lg font-bold py-3 px-8 rounded-full shadow-lg transition duration-300"
                            type="button" onclick="stopGlobalMix()">
                            ⏹ Stop Global Mix
                        </button>
                    </div>
                </div>
            </div>

            @foreach ($tracks as $track)
                <div class="bg-gradient-to-r from-gray-50 to-white shadow-xl rounded-2xl p-6 border border-gray-300 relative group track-block"
                    data-track-id="{{ $track['id'] }}">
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
                            <button type="button" class="text-sm font-medium text-red-600 underline"
                                onclick="removeTrack('{{ $track['id'] }}')">Remove</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-9">
                            <div id="waveform_{{ $track['id'] }}" class="w-full h-24 bg-gray-100 rounded-xl mb-2">
                            </div>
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
                                <div class="flex items-center gap-2">
                                    <input type="range" min="-60" max="0" value="-10" step="1"
                                        id="volume_{{ $track['id'] }}"
                                        class="flex-1 h-2 bg-gray-300 rounded-lg cursor-pointer accent-blue-500">
                                    <span id="volume_label_{{ $track['id'] }}" class="text-xs text-gray-600 w-12 text-right">-10dB</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-1">Delay</label>
                                <div class="flex items-center gap-2">
                                    @php
                                        $systemTracks = $tracks->filter(function($track) { return isset($track['type']) && $track['type'] === 'system'; });
                                        $maxTrackDuration = $systemTracks->max('duration') ?? 30;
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
                                        <span id="reverb_status_{{ $track['id'] }}" class="text-xs text-gray-500">(off)</span>
                                    </label>
                                    <label class="inline-flex items-center gap-2">
                                        <input type="checkbox" onchange="toggleChorus('{{ $track['id'] }}', this)" />
                                        <span class="text-sm text-gray-700">Chorus</span>
                                        <span id="chorus_status_{{ $track['id'] }}" class="text-xs text-gray-500">(off)</span>
                                    </label>
                                    <div>
                                        <span class="text-sm text-gray-700">EQ</span>
                                        <div class="flex flex-col gap-1 text-xs text-gray-600 mt-1">
                                            <label>Low</label>
                                            <input type="range" min="-12" max="12" value="0"
                                                step="1"
                                                onchange="updateEQ('{{ $track['id'] }}', 'low', this.value)">
                                            <label>Mid</label>
                                            <input type="range" min="-12" max="12" value="0"
                                                step="1"
                                                onchange="updateEQ('{{ $track['id'] }}', 'mid', this.value)">
                                            <label>High</label>
                                            <input type="range" min="-12" max="12" value="0"
                                                step="1"
                                                onchange="updateEQ('{{ $track['id'] }}', 'high', this.value)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </form>

        <div class="mt-10 flex justify-center space-x-6">
            <button
                class="bg-green-600 hover:bg-green-700 text-white text-lg font-bold py-3 px-8 rounded-full shadow-lg transition duration-300"
                onclick="playMix()">
                ▶ Play Individual Mix
            </button>
            <button
                class="bg-red-600 hover:bg-red-700 text-white text-lg font-bold py-3 px-8 rounded-full shadow-lg transition duration-300"
                onclick="stopMix()">
                ⏹ Stop Individual Mix
            </button>
            <button
                class="bg-yellow-600 hover:bg-yellow-700 text-white text-lg font-bold py-3 px-8 rounded-full shadow-lg transition duration-300"
                onclick="restartMix()">
                🔁 Restart Individual Mix
            </button>
        </div>

        @if (count($additionalTracks))
            <div class="mt-12 border-t pt-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 dark:text-white">Add More Tracks ({{ $moodName }})</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($additionalTracks as $track)
                        <div class="p-4 bg-white rounded shadow text-center">
                            <p class="text-gray-800 font-medium">{{ $track['name'] }}</p>
                            @if (in_array($track['id'], $alreadyAddedTrackIds))
                                <p class="text-xs text-red-500 mb-2">Already in mix</p>
                            @endif
                            <button class="mt-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1 text-sm rounded"
                                onclick="addTrackToMixer({{ $track['id'] }}); return false;">
                                ➕ Add Track
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script src="https://unpkg.com/tone@14.7.77/build/Tone.js"></script>
    
    <script type="module">
        import WaveSurfer from 'https://unpkg.com/wavesurfer.js@7/dist/wavesurfer.js';
        import TimelinePlugin from 'https://unpkg.com/wavesurfer.js@7/dist/plugins/timeline.js';
        import RegionsPlugin from 'https://unpkg.com/wavesurfer.js@7/dist/plugins/regions.js';

        let players = {},
            volumes = {},
            muted = {},
            wavesurfers = {},
            soloedTrackId = null,
            isSetupDone = false,
            globalPlayer = null,
            globalWave, mixDuration = 0,
            isSeeking = false,
            reverbs = {},
            choruses = {},
            eqs = {},
            activePresets = {},
            loops = {};

        let mixTimeouts = [];

        function toneBufferToWav(audioBuffer) {
            const numChannels = audioBuffer.numberOfChannels;
            const sampleRate = audioBuffer.sampleRate;
            const format = 1;
            const bitDepth = 16;

            const samples = audioBuffer.length;
            const blockAlign = numChannels * bitDepth / 8;
            const byteRate = sampleRate * blockAlign;
            const dataSize = samples * blockAlign;

            const buffer = new ArrayBuffer(44 + dataSize);
            const view = new DataView(buffer);

            function writeString(view, offset, str) {
                for (let i = 0; i < str.length; i++) {
                    view.setUint8(offset + i, str.charCodeAt(i));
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
            offset += 4;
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

            const channels = [];
            for (let i = 0; i < numChannels; i++) {
                channels.push(audioBuffer.getChannelData(i));
            }

            let sampleIndex = 0;
            while (sampleIndex < samples) {
                for (let i = 0; i < numChannels; i++) {
                    let sample = channels[i][sampleIndex];
                    sample = Math.max(-1, Math.min(1, sample));
                    view.setInt16(offset, sample < 0 ? sample * 0x8000 : sample * 0x7FFF, true);
                    offset += 2;
                }
                sampleIndex++;
            }

            return new Blob([view], {
                type: 'audio/wav'
            });
        }

        async function renderGlobalMix() {
            const playerDurations = Object.values(players)
                .map(p => p.buffer && p.buffer.duration)
                .filter(d => typeof d === 'number' && d > 0);

            if (playerDurations.length === 0) {
                console.warn("No valid tracks to render global mix.");
                return;
            }

            mixDuration = Math.max(...playerDurations);
            if (loops && Object.keys(loops).length > 0) {
                Object.values(loops).forEach(trackLoops => {
                    trackLoops.forEach(loop => {
                        const loopEnd = loop.insertAt + (loop.endTimeInTrack - loop.startTimeInTrack) * loop.loopCount;
                        mixDuration = Math.max(mixDuration, loopEnd);
                    });
                });
            }
            if (!mixDuration || isNaN(mixDuration) || mixDuration <= 0) {
                console.warn("Invalid mixDuration; aborting renderGlobalMix.");
                return;
            }

            if (globalWave) {
                globalWave.destroy();
                globalWave = null;
            }
            document.getElementById("globalWaveform").innerHTML = "";
            document.getElementById("globalTimeline").innerHTML = "";

            await Tone.Offline(() => {
                const offlineGain = new Tone.Gain(1).toDestination();
                for (const id in players) {
                    const delay = parseFloat(document.getElementById(`start_${id}`).value || 0);
                    const offlinePlayer = new Tone.Player({
                        url: players[id].buffer.get(),
                        loop: false
                    }).connect(offlineGain);
                    offlinePlayer.start(`+${delay}`);
                }
                for (const id in loops) {
                    loops[id].forEach(loop => {
                        const offlinePlayer = new Tone.Player({
                            url: players[id].buffer.get(),
                            loop: false
                        }).connect(offlineGain);
                        for (let i = 0; i < loop.loopCount; i++) {
                            const scheduleTime = loop.insertAt + (i * (loop.endTimeInTrack - loop.startTimeInTrack));
                            offlinePlayer.start(`+${scheduleTime}`, loop.startTimeInTrack, loop.endTimeInTrack - loop.startTimeInTrack);
                        }
                    });
                }
            }, mixDuration + 1).then(buffer => {
                if (globalWave) globalWave.destroy();
                globalWave = WaveSurfer.create({
                    container: "#globalWaveform",
                    waveColor: '#cbd5e1',
                    progressColor: '#0ea5e9',
                    height: 80,
                    cursorWidth: 2,
                    responsive: true,
                    plugins: [
                        TimelinePlugin.create({
                            container: "#globalTimeline"
                        })
                    ]
                });

                const wavBlob = toneBufferToWav(buffer);
                globalWave.loadBlob(wavBlob);

                function formatTime(seconds) {
                    const mins = Math.floor(seconds / 60);
                    const secs = Math.floor(seconds % 60).toString().padStart(2, '0');
                    return `${mins}:${secs}`;
                }
                const durationText = document.querySelector("#globalTimeline div");
                if (durationText) durationText.remove();
                const newDurationText = document.createElement('div');
                newDurationText.className = "text-sm text-gray-600 text-right mt-1";
                newDurationText.innerText = `Total Length: ${formatTime(mixDuration)}`;
                document.getElementById("globalTimeline").appendChild(newDurationText);

                if (!mixDuration || isNaN(mixDuration)) {
                    console.warn("Invalid mixDuration; seek disabled.");
                    return;
                }

                globalWave.on('seek', (progress) => {
                    if (isSeeking) return;
                    isSeeking = true;
                    const seekTime = progress * mixDuration;
                    console.log("Seeking global to:", seekTime);
                    isSeeking = false;
                });
            }).catch(error => {
                console.error("Tone.Offline failed:", error);
            });
        }

        async function setupTracks(tracks) {
            console.log("setupTracks called with tracks:", tracks);
            await Tone.start();

            if (!isSetupDone) {
                for (let id in players) {
                    if (players[id]) players[id].disconnect();
                    delete players[id];
                }
                if (globalPlayer) {
                    globalPlayer.disconnect();
                    globalPlayer = null;
                }
                loops = {};
            }

            for (let track of tracks) {
                if (!players[track.id]) {
                    await setupSingleTrack(track);
                }
            }

            const playerDurations = Object.values(players)
                .map(p => p.buffer && p.buffer.duration)
                .filter(d => typeof d === 'number' && d > 0);
            mixDuration = playerDurations.length > 0 ? Math.max(...playerDurations) : 0;
            console.log("mixDuration calculated:", mixDuration);

            await renderGlobalMix();
        }

        async function setupSingleTrack(track) {
            const id = track.id;
            const file = track.file_path;

            if (!file || !file.match(/\.(mp3|wav|ogg)$/i)) {
                console.error(`Invalid or missing file_path for track ${id}`);
                return;
            }

            if (wavesurfers[id]) {
                wavesurfers[id].destroy();
                delete wavesurfers[id];
            }

            try {
                const volumeNode = new Tone.Volume(-10);
                const eq = new Tone.EQ3();
                const reverb = new Tone.Reverb(2.5);
                const chorus = new Tone.Chorus(1.5, 0.7, 90);
                chorus.start();

                const player = new Tone.Player({
                    loop: true
                });
                player.sync();
                // Connect the full audio chain: player -> volume -> EQ -> chorus -> reverb -> destination
                player.chain(volumeNode, eq, chorus, reverb, Tone.Destination);
                
                // Ensure volume node is properly initialized
                volumeNode.volume.value = -10;

                await player.load(file);

                players[id] = player;
                volumes[id] = volumeNode;
                muted[id] = false;
                reverbs[id] = reverb;
                choruses[id] = chorus;
                eqs[id] = eq;

                // Set initial volume
                const initialVolume = parseInt(document.getElementById(`volume_${id}`).value || -10);
                volumeNode.volume.value = initialVolume;
                
                // Update volume label
                const volumeLabel = document.getElementById(`volume_label_${id}`);
                if (volumeLabel) {
                    volumeLabel.textContent = `${initialVolume}dB`;
                }
                
                document.getElementById(`volume_${id}`).oninput = (e) => {
                    const val = parseInt(e.target.value);
                    // Convert dB to gain for more direct control
                    const gainValue = Math.pow(10, val / 20);
                    volumeNode.volume.value = val;
                    // Also try setting the gain directly
                    if (volumeNode.gain) {
                        volumeNode.gain.value = gainValue;
                    }
                    if (volumeLabel) {
                        volumeLabel.textContent = `${val}dB`;
                    }
                    console.log(`Track ${id} volume set to ${val} dB, gain: ${gainValue}, mute: ${volumeNode.mute}, actual volume value: ${volumeNode.volume.value}`);
                };
                
                // Also handle the change event for better responsiveness
                document.getElementById(`volume_${id}`).onchange = (e) => {
                    const val = parseInt(e.target.value);
                    volumeNode.volume.value = val;
                    if (volumeLabel) {
                        volumeLabel.textContent = `${val}dB`;
                    }
                    console.log(`Track ${id} volume changed to ${val} dB`);
                    
                    // Force a small audio context update to ensure changes take effect
                    if (Tone.context.state === 'running') {
                        Tone.context.resume();
                    }
                };

                const wave = WaveSurfer.create({
                    container: `#waveform_${id}`,
                    waveColor: '#93c5fd',
                    progressColor: '#3b82f6',
                    height: 80,
                    responsive: true,
                    plugins: [
                        TimelinePlugin.create({
                            container: `#timeline_${id}`
                        }),
                        RegionsPlugin.create({
                            drag: true,
                            resize: true,
                            initialRegion: null
                        })
                    ]
                });

                wave.load(file);
                wavesurfers[id] = wave;

                // Schedule waveform reset when track loops
                const trackDuration = player.buffer.duration;
                Tone.Transport.scheduleRepeat((time) => {
                    if (wavesurfers[id] && !muted[id] && (!soloedTrackId || soloedTrackId === id)) {
                        wavesurfers[id].seekTo(0);
                        console.log(`Track ${id} waveform reset at ${time}s`);
                    }
                    // Reset global waveform when any track loops
                    if (globalWave && !isSeeking) {
                        const currentTime = Tone.Transport.seconds;
                        const progress = (currentTime % mixDuration) / mixDuration;
                        globalWave.seekTo(progress);
                        console.log(`Global waveform reset to progress: ${progress}`);
                    }
                }, trackDuration);
              
                wave.on('seek', (progress) => {
                    const duration = player.buffer.duration;
                    const seekTime = progress * duration;
                    Tone.Transport.seconds = seekTime;
                    for (const pid in players) {
                        players[pid].unsync().sync().start(0, seekTime);
                        wavesurfers[pid].seekTo(progress);
                    }
                });
            } catch (error) {
                console.error(`Failed to setup track ${id}:`, error);
                delete players[id];
                delete volumes[id];
                delete muted[id];
                delete wavesurfers[id];
                throw error;
            }
        }

        async function playMix() {
            await Tone.start();
            console.log("playMix called, isSetupDone:", isSetupDone);

            if (!isSetupDone) {
                await setupTracks(trackData);
                isSetupDone = true;
                console.log("Setup completed, globalPlayer:", globalPlayer);
            }

            Tone.Transport.stop();
            Tone.Transport.cancel();

            mixTimeouts.forEach(timeoutId => clearTimeout(timeoutId));
            mixTimeouts = [];

            for (const id in players) {
                const startOffset = parseFloat(document.getElementById(`start_${id}`).value || 0);
                const player = players[id];
                const volume = volumes[id];

                if (soloedTrackId && soloedTrackId !== id) {
                    volume.mute = true;
                } else {
                    volume.mute = muted[id];
                    player.sync().start(`+${startOffset}`);

                    const timeoutId = setTimeout(() => {
                        if (!muted[id] && (!soloedTrackId || soloedTrackId === id)) {
                            wavesurfers[id].seekTo(0);
                            wavesurfers[id].play();
                        }
                    }, startOffset * 1000);
                    mixTimeouts.push(timeoutId);

                    // Schedule waveform reset when track loops
                    const trackDuration = player.buffer.duration;
                    Tone.Transport.scheduleRepeat((time) => {
                        if (wavesurfers[id] && !muted[id] && (!soloedTrackId || soloedTrackId === id)) {
                            wavesurfers[id].seekTo(0);
                            console.log(`Track ${id} waveform reset at ${time}s`);
                        }
                        // Reset global waveform when any track loops
                        if (globalWave && !isSeeking) {
                            const currentTime = Tone.Transport.seconds;
                            const progress = (currentTime % mixDuration) / mixDuration;
                            globalWave.seekTo(progress);
                            console.log(`Global waveform reset to progress: ${progress}`);
                        }
                    }, trackDuration);
                }
            }

            for (const id in loops) {
                loops[id].forEach(loop => {
                    const player = players[id];
                    const volume = volumes[id];
                    if (!player || !volume) return;

                    if (soloedTrackId && soloedTrackId !== id) {
                        volume.mute = true;
                    } else {
                        volume.mute = muted[id];
                        for (let i = 0; i < loop.loopCount; i++) {
                            const scheduleTime = loop.insertAt + (i * (loop.endTimeInTrack - loop.startTimeInTrack));
                            Tone.Transport.schedule((time) => {
                                player.start(time, loop.startTimeInTrack, loop.endTimeInTrack - loop.startTimeInTrack);
                            }, `+${scheduleTime}`);
                        }
                    }
                });
            }

            Tone.Transport.start();

            Tone.Transport.scheduleRepeat((time) => {
                const now = Tone.Transport.seconds;
                const prog = now / mixDuration;
                if (globalWave && !isSeeking) globalWave.seekTo(prog);
            }, 0.1);
        }

        function stopMix() {
            Tone.Transport.stop();
            Tone.Transport.cancel();
            for (const id in wavesurfers) {
                wavesurfers[id].pause();
            }
            mixTimeouts.forEach(timeoutId => clearTimeout(timeoutId));
            mixTimeouts = [];
            
            // Clear all scheduled repeats for waveform resets
            Tone.Transport.clear();
        }

        function playGlobalMix() {
            if (globalWave && !globalWave.isPlaying()) {
                globalWave.play().catch((e) => {
                    if (e.name === 'AbortError') {
                        return;
                    }
                    console.error("Global mix play error:", e);
                });
                console.log("Global mix playing via WaveSurfer");
            }
        }

        function stopGlobalMix() {
            if (globalWave) {
                globalWave.pause();
            }
        }

        function restartMix() {
            Tone.Transport.stop();
            Tone.Transport.cancel();

            mixTimeouts.forEach(timeoutId => clearTimeout(timeoutId));
            mixTimeouts = [];

            for (const id in wavesurfers) {
                wavesurfers[id].seekTo(0);
            }

            for (const id in players) {
                const player = players[id];
                const volume = volumes[id];
                const startOffset = parseFloat(document.getElementById(`start_${id}`).value || 0);

                player.unsync();
                player.sync().start(`+${startOffset}`);
                volume.mute = soloedTrackId && soloedTrackId !== id ? true : muted[id];

                const timeoutId = setTimeout(() => {
                    if (!muted[id] && (!soloedTrackId || soloedTrackId === id)) {
                        wavesurfers[id].seekTo(0);
                        wavesurfers[id].play();
                    }
                }, startOffset * 1000);
                mixTimeouts.push(timeoutId);

                // Schedule waveform reset when track loops
                const trackDuration = player.buffer.duration;
                Tone.Transport.scheduleRepeat((time) => {
                    if (wavesurfers[id] && !muted[id] && (!soloedTrackId || soloedTrackId === id)) {
                        wavesurfers[id].seekTo(0);
                        console.log(`Track ${id} waveform reset at ${time}s`);
                    }
                    // Reset global waveform when any track loops
                    if (globalWave && !isSeeking) {
                        const currentTime = Tone.Transport.seconds;
                        const progress = (currentTime % mixDuration) / mixDuration;
                        globalWave.seekTo(progress);
                        console.log(`Global waveform reset to progress: ${progress}`);
                    }
                }, trackDuration);
            }

            for (const id in loops) {
                loops[id].forEach(loop => {
                    const player = players[id];
                    const volume = volumes[id];
                    if (!player || !volume) return;

                    if (soloedTrackId && soloedTrackId !== id) {
                        volume.mute = true;
                    } else {
                        volume.mute = muted[id];
                        for (let i = 0; i < loop.loopCount; i++) {
                            const scheduleTime = loop.insertAt + (i * (loop.endTimeInTrack - loop.startTimeInTrack));
                            Tone.Transport.schedule((time) => {
                                player.start(time, loop.startTimeInTrack, loop.endTimeInTrack - loop.startTimeInTrack);
                            }, `+${scheduleTime}`);
                        }
                    }
                });
            }

            Tone.Transport.start('+0.1');

            Tone.Transport.scheduleRepeat((time) => {
                const now = Tone.Transport.seconds;
                const prog = now / mixDuration;
                if (globalWave) globalWave.seekTo(prog);
            }, 0.1);
        }

        function resetMixToZero() {
            Tone.Transport.stop();
            Tone.Transport.cancel();

            for (const id in players) {
                const startOffset = parseFloat(document.getElementById(`start_${id}`).value || 0);
                players[id].unsync();
                players[id].sync().start(`+${startOffset}`);
                volumes[id].mute = soloedTrackId && soloedTrackId !== id ? true : muted[id];
            }

            for (const id in wavesurfers) {
                wavesurfers[id].seekTo(0);
            }
            if (globalPlayer) {
                globalPlayer.stop();
                globalWave.seekTo(0);
            }
            
            // Clear all scheduled repeats for waveform resets
            Tone.Transport.clear();
        }

        function toggleMute(id) {
            muted[id] = !muted[id];
            if (volumes[id]) volumes[id].mute = muted[id];

            const muteBtn = document.querySelector(`.mute-btn[data-track-id='${id}']`);
            if (muteBtn) muteBtn.textContent = muted[id] ? 'Unmute' : 'Mute';

            if (muted[id] || (soloedTrackId && soloedTrackId !== id)) {
                wavesurfers[id].pause();
            } else if (Tone.Transport.state === 'started') {
                wavesurfers[id].play();
            }
        }

        function delayChanged(id) {
            const delayVal = parseFloat(document.getElementById(`start_${id}`).value || 0);
            document.getElementById(`delay_label_${id}`).innerText = `${delayVal}s`;

            stopMix();
            for (const tid in wavesurfers) {
                wavesurfers[tid].pause();
                wavesurfers[tid].seekTo(0);
            }
            updateGlobalMix();
        }

        async function updateGlobalMix() {
            await renderGlobalMix();
        }

        function soloTrack(id) {
            const soloBtn = document.querySelector(`.solo-btn[data-track-id='${id}']`);
            if (soloedTrackId === id) {
                soloedTrackId = null;
                document.querySelectorAll('.solo-btn').forEach(btn => btn.textContent = 'Solo');
                for (const trackId in volumes) {
                    volumes[trackId].mute = muted[trackId];
                    if (!muted[trackId] && Tone.Transport.state === 'started') {
                        wavesurfers[trackId].play();
                    } else {
                        wavesurfers[trackId].pause();
                    }
                }
            } else {
                soloedTrackId = id;
                document.querySelectorAll('.solo-btn').forEach(btn => btn.textContent = 'Solo');
                if (soloBtn) soloBtn.textContent = 'Unsolo';
                for (const trackId in volumes) {
                    if (trackId === id) {
                        volumes[trackId].mute = muted[trackId];
                        if (!muted[trackId] && Tone.Transport.state === 'started') {
                            wavesurfers[trackId].play();
                        }
                    } else {
                        volumes[trackId].mute = true;
                        wavesurfers[trackId].pause();
                    }
                }
            }
        }

        function removeTrack(id) {
            const el = document.querySelector(`.track-block[data-track-id="${id}"]`);
            if (el) el.remove();

            if (players[id]) players[id].disconnect();
            delete players[id];
            delete volumes[id];
            delete muted[id];
            delete wavesurfers[id];
            delete reverbs[id];
            delete choruses[id];
            delete eqs[id];
            delete loops[id];
            trackData.splice(trackData.findIndex(t => String(t.id) === String(id)), 1);
            setupTracks(trackData);
        }

        async function addTrackToMixer(trackId, trackType = 'system') {
            try {
                const res = await fetch("{{ route('mixer.addTrack') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        track_id: trackId,
                        track_type: trackType
                    })
                });

                if (!res.ok) {
                    throw new Error(`Server error: ${res.status} ${res.statusText}`);
                }

                const data = await res.json();
                if (!data.track || !data.track.file_path || !data.html) {
                    throw new Error("Invalid track data returned from server");
                }

                const filePath = data.track.file_path;
                if (!filePath.match(/\.(mp3|wav|ogg)$/i)) {
                    throw new Error(`Invalid audio file format for track ${data.track.id}`);
                }

                const existingTrack = trackData.find(t => String(t.id) === String(data.track.id));
                if (existingTrack) {
                    console.warn(`Track ${data.track.id} already exists, skipping addition.`);
                    return;
                }

                data.track.html = data.html;
                trackData.push(data.track);

                const form = document.getElementById("trackControls");
                form.insertAdjacentHTML("beforeend", data.html);

                await setupSingleTrack(data.track);

                await updateGlobalMix();

                resetMixToZero();
                playMix();
            } catch (error) {
                console.error("Error adding track:", error);
                alert(`Failed to add track: ${error.message}`);
            }
        }

        function toggleReverb(id, el) {
            if (reverbs[id]) {
                if (el.checked) {
                    reverbs[id].decay = 2.5;
                    reverbs[id].preDelay = 0.1;
                    reverbs[id].wet.value = 0.3;
                    console.log(`Reverb ENABLED for track ${id} (decay=2.5, preDelay=0.1, wet=0.3)`);
                    const statusEl = document.getElementById(`reverb_status_${id}`);
                    if (statusEl) statusEl.textContent = '(on)';
                } else {
                    reverbs[id].wet.value = 0;
                    console.log(`Reverb disabled for track ${id}`);
                    const statusEl = document.getElementById(`reverb_status_${id}`);
                    if (statusEl) statusEl.textContent = '(off)';
                }
            }
        }

        function toggleChorus(id, el) {
            if (choruses[id]) {
                if (el.checked) {
                    choruses[id].frequency.value = 1.5;
                    choruses[id].depth = 0.7;
                    choruses[id].spread = 90;
                    choruses[id].wet.value = 0.4;
                    console.log(`Chorus ENABLED for track ${id} (freq=1.5Hz, depth=0.7, spread=90, wet=0.4)`);
                    const statusEl = document.getElementById(`chorus_status_${id}`);
                    if (statusEl) statusEl.textContent = '(on)';
                } else {
                    choruses[id].wet.value = 0;
                    console.log(`Chorus disabled for track ${id}`);
                    const statusEl = document.getElementById(`chorus_status_${id}`);
                    if (statusEl) statusEl.textContent = '(off)';
                }
            }
        }

        function updateEQ(id, band, value) {
            if (!eqs[id]) return;
            value = parseFloat(value);
            switch (band) {
                case 'low':
                    eqs[id].low.value = value;
                    break;
                case 'mid':
                    eqs[id].mid.value = value;
                    break;
                case 'high':
                    eqs[id].high.value = value;
                    break;
            }
        }

        function applyPreset(id, preset) {
            if (!eqs[id] || !reverbs[id] || !choruses[id]) return;

            eqs[id].low.value = 0;
            eqs[id].mid.value = 0;
            eqs[id].high.value = 0;
            reverbs[id].wet.value = 0;
            choruses[id].wet.value = 0;

            switch (preset.toLowerCase()) {
                case 'lofi':
                    eqs[id].low.value = 4;
                    eqs[id].mid.value = -3;
                    eqs[id].high.value = -4;
                    reverbs[id].wet.value = 0.15;
                    choruses[id].wet.value = 0.05;
                    break;
                case 'bright':
                    eqs[id].low.value = -2;
                    eqs[id].mid.value = 1;
                    eqs[id].high.value = 4;
                    reverbs[id].wet.value = 0.1;
                    choruses[id].wet.value = 0;
                    break;
                case 'dreamy':
                    eqs[id].low.value = -1;
                    eqs[id].mid.value = -2;
                    eqs[id].high.value = 3;
                    reverbs[id].wet.value = 0.4;
                    choruses[id].wet.value = 0.3;
                    break;
                case 'reset':
                    eqs[id].low.value = 0;
                    eqs[id].mid.value = 0;
                    eqs[id].high.value = 0;
                    reverbs[id].wet.value = 0;
                    choruses[id].wet.value = 0;
                    break;
            }

            console.log(`Preset "${preset}" applied to track ${id}`);
            
            // Update status indicators for effects
            const reverbStatus = document.getElementById(`reverb_status_${id}`);
            const chorusStatus = document.getElementById(`chorus_status_${id}`);
            
            if (reverbStatus) {
                reverbStatus.textContent = reverbs[id].wet.value > 0 ? '(on)' : '(off)';
            }
            if (chorusStatus) {
                chorusStatus.textContent = choruses[id].wet.value > 0 ? '(on)' : '(off)';
            }
        }

        function handlePresetClick(id, preset, btn) {
            if (activePresets[id] === preset) {
                applyPreset(id, 'reset');
                activePresets[id] = null;
                document.querySelectorAll(`.preset-btn[data-track-id='${id}']`).forEach(b => b.classList.remove('bg-gray-700', 'text-white', 'active'));
                return;
            }
            applyPreset(id, preset);
            activePresets[id] = preset;
            document.querySelectorAll(`.preset-btn[data-track-id='${id}']`).forEach(b => b.classList.remove('bg-gray-700', 'text-white', 'active'));
            btn.classList.add('bg-gray-700', 'text-white', 'active');
        }

       

        const trackData = @json($tracks);
        window.trackData = trackData;

        document.querySelectorAll('.track-block').forEach(el => {
            const id = el.getAttribute('data-track-id');
            const track = trackData.find(t => String(t.id) === String(id));
            if (track) {
                track.html = el.outerHTML;
            }
        });

        window.playMix = playMix;
        window.stopMix = stopMix;
        window.playGlobalMix = playGlobalMix;
        window.stopGlobalMix = stopGlobalMix;
        window.restartMix = restartMix;
        window.toggleMute = toggleMute;
        window.soloTrack = soloTrack;
        window.removeTrack = removeTrack;
        window.addTrackToMixer = addTrackToMixer;
        window.delayChanged = delayChanged;
        window.toggleReverb = toggleReverb;
        window.toggleChorus = toggleChorus;
        window.updateEQ = updateEQ;
        window.applyPreset = applyPreset;
        window.handlePresetClick = handlePresetClick;

        // Debug function to test effects
        window.testEffects = function(trackId) {
            console.log(`Testing effects for track ${trackId}:`);
            console.log('Reverb:', reverbs[trackId]);
            console.log('Chorus:', choruses[trackId]);
            console.log('EQ:', eqs[trackId]);
            if (reverbs[trackId]) {
                console.log('Reverb wet value:', reverbs[trackId].wet.value);
                console.log('Reverb decay:', reverbs[trackId].decay);
            }
            if (choruses[trackId]) {
                console.log('Chorus wet value:', choruses[trackId].wet.value);
                console.log('Chorus frequency:', choruses[trackId].frequency.value);
            }
        };

        const playGlobalMixBtn = document.getElementById('playGlobalMix');
        playGlobalMixBtn.addEventListener('click', (e) => {
            e.preventDefault();
            playGlobalMix();
        });

        window.addEventListener('error', (e) => {
            console.error('Error occurred:', e.message, e.filename, e.lineno);
        });
    </script>
    <style>
        .preset-btn.bg-gray-700, .preset-btn.active {
            background: linear-gradient(to right, #6366f1, #a21caf) !important;
            color: #fff !important;
            border-color: #7c3aed !important;
            box-shadow: 0 2px 8px 0 rgba(124,58,237,0.15);
        }
        .add-loop-btn.bg-green-500 {
            background-color: #10b981 !important;
        }
        .add-loop-btn.bg-green-500:hover {
            background-color: #059669 !important;
        }
    </style>
</x-app-layout>