window.Tone?.start();

// Keep this global
const trackPlayers = {};
const effectsMap = {};

function initializeTrack(trackId, url) {
  const player = new Tone.Player({ url, autostart: false }).toDestination();
  trackPlayers[trackId] = player;
  const reverb = new Tone.Reverb({ decay: 2, wet: 0 }).toDestination();
  const chorus = new Tone.Chorus(1.5, 3.5, 0.4).start().toDestination();
  const eq = new Tone.EQ3(0,0,0).toDestination();
  effectsMap[trackId] = { reverb, chorus, eq };
  player.connect(eq);
}

window.playMix = function() {
  Object.values(trackPlayers).forEach(p => p.start());
};
window.stopMix = function() {
  Object.values(trackPlayers).forEach(p => p.stop());
};
window.restartMix = function() {
  window.stopMix();
  setTimeout(window.playMix, 100);
};

window.toggleReverb = function(trackId, checkbox) {
  const player = trackPlayers[trackId];
  const { reverb, eq } = effectsMap[trackId];
  player.disconnect();
  if (checkbox.checked) {
    player.connect(reverb);
    reverb.connect(eq);
  } else {
    player.connect(eq);
  }
};

window.toggleChorus = function(trackId, checkbox) {
  const player = trackPlayers[trackId];
  const { chorus, eq } = effectsMap[trackId];
  player.disconnect();
  if (checkbox.checked) {
    player.connect(chorus);
    chorus.connect(eq);
  } else {
    player.connect(eq);
  }
};

window.updateEQ = function(trackId, band, value) {
  effectsMap[trackId].eq[band].value = parseFloat(value);
};

window.handlePresetClick = function(trackId, preset) {
  // Preset logic here...
};

// Initialize all tracks once DOM loads
window.addEventListener('DOMContentLoaded', () => {
  tracks.forEach(t => initializeTrack(t.id, t.file_path || t.audio_url));
});
    