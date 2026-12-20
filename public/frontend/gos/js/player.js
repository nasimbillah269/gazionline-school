/*
 * Gazi Online School class player.
 * Plays the class's YouTube video with our own controls, so students cannot reach YouTube's
 * title link, share button, "Watch on YouTube" logo or the suggested videos:
 * - the YouTube frame never receives clicks (a transparent shield sits on top of it);
 * - while paused, before the start and at the end a cover hides YouTube's own screens;
 * - the student's mobile number floats over the video as a watermark;
 * - right click is turned off on the player.
 *
 * Markup: <div class="gplayer" data-gplayer data-gp-video="ID" data-watermark="017..."> (see learn.blade.php)
 */
(function () {
  "use strict";

  var root = document.querySelector("[data-gplayer]");
  if (!root) return;

  var $ = function (selector) { return root.querySelector(selector); };
  var playButton = $("[data-gp-play]");
  var cover      = $("[data-gp-cover]");
  var coverText  = $("[data-gp-cover-text]");
  var shield     = $("[data-gp-shield]");
  var topMask    = $("[data-gp-topmask]");
  var seek       = $("[data-gp-seek]");
  var timeLabel  = $("[data-gp-time]");
  var muteButton = $("[data-gp-mute]");
  var volume     = $("[data-gp-volume]");
  var speed      = $("[data-gp-speed]");
  var fullButton = $("[data-gp-full]");
  var mark       = $("[data-gp-mark]");
  var player = null;
  var ready = false;
  var seeking = false;
  var maskTimer = null;

  function clock(seconds) {
    seconds = Math.max(0, Math.floor(seconds || 0));
    var h = Math.floor(seconds / 3600);
    var m = Math.floor((seconds % 3600) / 60);
    var s = seconds % 60;
    var two = function (n) { return (n < 10 ? "0" : "") + n; };
    return (h ? h + ":" + two(m) : m) + ":" + two(s);
  }

  function setIcon(button, icon) {
    var i = button.querySelector("i");
    if (i) i.className = "fa-solid " + icon;
  }

  /* ---- No right click, no dragging, no text selection on the player ---- */
  root.addEventListener("contextmenu", function (e) { e.preventDefault(); });
  root.addEventListener("dragstart", function (e) { e.preventDefault(); });

  /* ---- Watermark: moves to a new spot every few seconds ---- */
  if (mark) {
    var spots = [[6, 8], [62, 10], [34, 44], [8, 74], [60, 70], [40, 18]];
    var spot = 0;
    setInterval(function () {
      spot = (spot + 1) % spots.length;
      mark.style.left = spots[spot][0] + "%";
      mark.style.top = spots[spot][1] + "%";
    }, 7000);
  }

  /* ---- YouTube IFrame API ---- */
  function create() {
    player = new YT.Player(root.querySelector("[data-gp-frame]"), {
      host: "https://www.youtube-nocookie.com",
      videoId: root.dataset.gpVideo,
      playerVars: {
        controls: 0,
        disablekb: 1,
        fs: 0,
        rel: 0,
        modestbranding: 1,
        iv_load_policy: 3,
        playsinline: 1,
        cc_load_policy: 0,
        origin: window.location.origin
      },
      events: {
        onReady: function () {
          ready = true;
          root.classList.add("is-ready");
          volume.value = player.getVolume();
          tick();
        },
        onStateChange: onState,
        onError: function () {
          root.classList.add("is-error");
          coverText.textContent = coverText.dataset.error;
        }
      }
    });
    // The frame must never take keyboard focus or clicks
    var frame = player.getIframe && player.getIframe();
    if (frame) {
      frame.setAttribute("tabindex", "-1");
      frame.setAttribute("title", root.dataset.title || "Class video");
    }
  }

  if (window.YT && window.YT.Player) {
    create();
  } else {
    var previous = window.onYouTubeIframeAPIReady;
    window.onYouTubeIframeAPIReady = function () {
      if (typeof previous === "function") previous();
      create();
    };
    var script = document.createElement("script");
    script.src = "https://www.youtube.com/iframe_api";
    document.head.appendChild(script);
  }

  function onState(event) {
    var state = event.data;
    var playing = state === YT.PlayerState.PLAYING || state === YT.PlayerState.BUFFERING;
    root.classList.toggle("is-playing", playing);
    setIcon(playButton, playing ? "fa-pause" : "fa-play");
    playButton.setAttribute("aria-label", playing ? "Pause" : "Play");

    if (state === YT.PlayerState.PLAYING) {
      // YouTube shows the video title for a few seconds after playback starts: keep it covered
      root.classList.add("is-masked");
      clearTimeout(maskTimer);
      maskTimer = setTimeout(function () { root.classList.remove("is-masked"); }, 4000);
    }
    if (state === YT.PlayerState.PAUSED) {
      coverText.textContent = coverText.dataset.paused;
    }
    if (state === YT.PlayerState.ENDED) {
      coverText.textContent = coverText.dataset.ended;
      root.classList.remove("is-playing");
    }
  }

  function toggle() {
    if (!ready) return;
    var state = player.getPlayerState();
    if (state === YT.PlayerState.PLAYING || state === YT.PlayerState.BUFFERING) {
      player.pauseVideo();
    } else {
      if (state === YT.PlayerState.ENDED) player.seekTo(0, true);
      player.playVideo();
    }
  }

  /* ---- Progress ---- */
  function tick() {
    if (ready) {
      var duration = player.getDuration() || 0;
      var now = player.getCurrentTime() || 0;
      if (!seeking && duration) {
        seek.max = Math.floor(duration);
        seek.value = Math.floor(now);
        seek.style.setProperty("--gp-progress", (now / duration * 100) + "%");
      }
      timeLabel.textContent = clock(now) + " / " + clock(duration);
    }
    setTimeout(tick, 250);
  }

  seek.addEventListener("input", function () {
    seeking = true;
    var duration = player ? player.getDuration() : 0;
    if (duration) seek.style.setProperty("--gp-progress", (seek.value / duration * 100) + "%");
  });
  seek.addEventListener("change", function () {
    if (ready) player.seekTo(Number(seek.value), true);
    seeking = false;
  });

  /* ---- Buttons ---- */
  playButton.addEventListener("click", toggle);
  cover.addEventListener("click", toggle);
  shield.addEventListener("click", toggle);
  shield.addEventListener("dblclick", function () { fullscreen(); });

  muteButton.addEventListener("click", function () {
    if (!ready) return;
    if (player.isMuted()) { player.unMute(); } else { player.mute(); }
    setTimeout(function () { setIcon(muteButton, player.isMuted() ? "fa-volume-xmark" : "fa-volume-high"); }, 50);
  });

  volume.addEventListener("input", function () {
    if (!ready) return;
    player.setVolume(Number(volume.value));
    if (Number(volume.value) > 0 && player.isMuted()) player.unMute();
    setIcon(muteButton, Number(volume.value) === 0 ? "fa-volume-xmark" : "fa-volume-high");
  });

  speed.addEventListener("change", function () {
    if (ready) player.setPlaybackRate(Number(speed.value));
  });

  /* ---- Fullscreen: the whole player goes fullscreen so the shield and watermark stay on top ---- */
  var canFull = root.requestFullscreen || root.webkitRequestFullscreen;
  if (!canFull) fullButton.hidden = true;

  function fullscreen() {
    var current = document.fullscreenElement || document.webkitFullscreenElement;
    if (current) {
      (document.exitFullscreen || document.webkitExitFullscreen).call(document);
    } else if (canFull) {
      canFull.call(root);
    }
  }

  fullButton.addEventListener("click", fullscreen);
  ["fullscreenchange", "webkitfullscreenchange"].forEach(function (name) {
    document.addEventListener(name, function () {
      var on = (document.fullscreenElement || document.webkitFullscreenElement) === root;
      setIcon(fullButton, on ? "fa-compress" : "fa-expand");
    });
  });

  /* ---- Keyboard (when the player has focus): space / k play, arrows seek, f fullscreen, m mute ---- */
  root.addEventListener("keydown", function (e) {
    if (!ready || e.target === speed || e.target === volume) return;
    var key = e.key.toLowerCase();
    if (key === " " || key === "k") { e.preventDefault(); toggle(); }
    else if (key === "arrowright") { e.preventDefault(); player.seekTo(player.getCurrentTime() + 10, true); }
    else if (key === "arrowleft") { e.preventDefault(); player.seekTo(Math.max(0, player.getCurrentTime() - 10), true); }
    else if (key === "f") { fullscreen(); }
    else if (key === "m") { muteButton.click(); }
  });
})();
