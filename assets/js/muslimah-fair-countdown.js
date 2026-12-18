/**
 * Muslimah Fair 2026 — Live Countdown Engine & Event Video Modal Controller
 * Schedule: Friday, Dec 18, 2026 (10:00 AM WAT) through Saturday, Dec 19, 2026 (6:00 PM WAT)
 */
(function () {
    "use strict";

    // Target Event Schedule (West Africa Time, UTC+1)
    var EVENT_START = new Date("2026-12-18T10:00:00+01:00").getTime();
    var EVENT_END = new Date("2026-12-19T18:00:00+01:00").getTime();

    // Fresh storage keys for Opening Day LIVE video modal so returning visitors see the new live announcement
    var STORAGE_KEY_SESSION = "mlc_fair_2026_live_video_session_viewed";
    var STORAGE_KEY_NEVER = "mlc_fair_2026_live_video_never_show";

    function padZero(num) {
        return num < 10 ? "0" + num : String(num);
    }

    function updateCountdownElement(container, state) {
        var daysEl = container.querySelector("[data-mf-days]");
        var hoursEl = container.querySelector("[data-mf-hours]");
        var minsEl = container.querySelector("[data-mf-minutes]");
        var secsEl = container.querySelector("[data-mf-seconds]");
        var statusEl = container.querySelector("[data-mf-status]");
        var gridEl = container.querySelector("[data-mf-grid]");

        if (state.mode === "upcoming") {
            if (daysEl) daysEl.textContent = padZero(state.days);
            if (hoursEl) hoursEl.textContent = padZero(state.hours);
            if (minsEl) minsEl.textContent = padZero(state.minutes);
            if (secsEl) {
                var newSec = padZero(state.seconds);
                if (secsEl.textContent !== newSec) {
                    secsEl.textContent = newSec;
                    secsEl.classList.remove("mf-tick");
                    void secsEl.offsetWidth;
                    secsEl.classList.add("mf-tick");
                }
            }
            if (statusEl) {
                statusEl.textContent = "Countdown to Opening Day • Dec 18, 2026 (10:00 AM WAT)";
                statusEl.classList.remove("is-live", "is-ended");
            }
            if (gridEl) gridEl.style.display = "";
        } else if (state.mode === "live") {
            if (statusEl) {
                statusEl.innerHTML = '<i class="fa-solid fa-circle-dot"></i> HAPPENING LIVE NOW — DEC 18–19 (10:00 AM – 6:00 PM) • FREE ENTRY FOR ALL!';
                statusEl.classList.add("is-live");
                statusEl.classList.remove("is-ended");
                statusEl.style.marginBottom = "0";
            }
            if (gridEl) gridEl.style.display = "none";
        } else {
            if (statusEl) {
                statusEl.innerHTML = '<i class="fa-solid fa-circle-check"></i> Muslimah Fair 2026 Successfully Held — Thank You for Attending!';
                statusEl.classList.add("is-ended");
                statusEl.classList.remove("is-live");
                statusEl.style.marginBottom = "0";
            }
            if (gridEl) gridEl.style.display = "none";
        }
    }

    function computeCountdownState() {
        var now = Date.now();
        if (now < EVENT_START) {
            var diff = EVENT_START - now;
            return {
                mode: "upcoming",
                days: Math.floor(diff / (1000 * 60 * 60 * 24)),
                hours: Math.floor((diff / (1000 * 60 * 60)) % 24),
                minutes: Math.floor((diff / (1000 * 60)) % 60),
                seconds: Math.floor((diff / 1000) % 60)
            };
        } else if (now <= EVENT_END) {
            var remaining = EVENT_END - now;
            return {
                mode: "live",
                days: Math.floor(remaining / (1000 * 60 * 60 * 24)),
                hours: Math.floor((remaining / (1000 * 60 * 60)) % 24),
                minutes: Math.floor((remaining / (1000 * 60)) % 60),
                seconds: Math.floor((remaining / 1000) % 60)
            };
        } else {
            return {
                mode: "ended",
                days: 0,
                hours: 0,
                minutes: 0,
                seconds: 0
            };
        }
    }

    function updateFloatingMiniTimer(state) {
        var miniEl = document.getElementById("mlcFairMiniTimer");
        if (!miniEl) return;
        if (state.mode === "upcoming") {
            miniEl.textContent = padZero(state.days) + "d " + padZero(state.hours) + "h " + padZero(state.minutes) + "m " + padZero(state.seconds) + "s";
        } else if (state.mode === "live") {
            miniEl.textContent = "LIVE NOW • Watch Video";
        } else {
            miniEl.textContent = "Event Highlights";
        }
    }

    function tickAllCountdowns() {
        var state = computeCountdownState();
        var containers = document.querySelectorAll("[data-mf-countdown]");
        for (var i = 0; i < containers.length; i++) {
            updateCountdownElement(containers[i], state);
        }
        updateFloatingMiniTimer(state);
    }

    // Start live countdown immediately and repeat every second
    tickAllCountdowns();
    setInterval(tickAllCountdowns, 1000);

    // ==============================================
    // Muslimah Fair 2026 Live Event Video Modal
    // ==============================================
    var overlay = document.getElementById("mlcFairModalOverlay");
    if (!overlay) return;

    var closeBtn = document.getElementById("mlcFairModalCloseBtn");
    var dismissBtn = document.getElementById("mlcFairModalDismissBtn");
    var dontShowCheckbox = document.getElementById("mlcFairDontShowCheckbox");
    var floatingTrigger = document.getElementById("mlcFloatingFairTrigger");
    var openTriggers = document.querySelectorAll(".mlc-open-fair-modal");
    var liveVideo = document.getElementById("mlcFairLiveVideo");
    var audioToggleBtn = document.getElementById("mlcFairAudioToggleBtn");
    var audioIcon = document.getElementById("mlcFairAudioIcon");
    var audioText = document.getElementById("mlcFairAudioText");

    // Guarantee modal & floating trigger live directly under <body> so GSAP ScrollSmoother transforms never break position:fixed
    if (overlay.parentElement !== document.body) {
        document.body.appendChild(overlay);
    }
    if (floatingTrigger && floatingTrigger.parentElement !== document.body) {
        document.body.appendChild(floatingTrigger);
    }

    var isFairModalOpen = false;

    function updateFairAudioUI() {
        if (!liveVideo || !audioToggleBtn) return;
        if (liveVideo.muted) {
            if (audioIcon) audioIcon.className = "fa-solid fa-volume-xmark";
            if (audioText) audioText.textContent = "Tap for Sound";
            audioToggleBtn.classList.remove("is-unmuted");
        } else {
            if (audioIcon) audioIcon.className = "fa-solid fa-volume-high";
            if (audioText) audioText.textContent = "Sound On";
            audioToggleBtn.classList.add("is-unmuted");
        }
    }

    function setSmootherPaused(paused) {
        try {
            if (typeof ScrollSmoother !== "undefined" && ScrollSmoother.get && ScrollSmoother.get()) {
                ScrollSmoother.get().paused(paused);
            }
        } catch (e) {}
    }

    function lockBodyScroll() {
        setSmootherPaused(true);
        var scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        document.body.style.overflow = "hidden";
        if (scrollbarWidth > 0) {
            document.body.style.paddingRight = scrollbarWidth + "px";
        }
    }

    function unlockBodyScroll() {
        setSmootherPaused(false);
        document.body.style.overflow = "";
        document.body.style.paddingRight = "";
    }

    function openFairModal(isAutoLaunch) {
        if (isFairModalOpen) return;
        // Failsafe: never open or lock scroll if modal stylesheet hasn't loaded
        if (window.getComputedStyle(overlay).position !== "fixed") {
            return;
        }
        // Close welcome video modal if it happens to be open
        var videoOverlay = document.getElementById("mlcVideoModalOverlay");
        if (videoOverlay && videoOverlay.classList.contains("is-open")) {
            var videoClose = document.getElementById("mlcModalCloseBtn");
            if (videoClose) videoClose.click();
        }

        isFairModalOpen = true;
        tickAllCountdowns();
        lockBodyScroll();
        overlay.classList.remove("is-closing");
        overlay.classList.add("is-open");
        overlay.setAttribute("aria-hidden", "false");

        if (liveVideo) {
            liveVideo.muted = !!isAutoLaunch;
            updateFairAudioUI();
            var playPromise = liveVideo.play();
            if (playPromise !== undefined) {
                playPromise.catch(function () {
                    // Fallback to muted autoplay if browser blocks unmuted playback
                    liveVideo.muted = true;
                    updateFairAudioUI();
                    liveVideo.play().catch(function () {});
                });
            }
        }
    }

    function closeFairModal() {
        if (!isFairModalOpen) return;
        isFairModalOpen = false;

        if (liveVideo) {
            liveVideo.pause();
        }

        try {
            sessionStorage.setItem(STORAGE_KEY_SESSION, "true");
            if (dontShowCheckbox && dontShowCheckbox.checked) {
                localStorage.setItem(STORAGE_KEY_NEVER, "true");
            }
        } catch (e) {
            // Ignore private browsing storage restriction
        }

        overlay.classList.add("is-closing");
        overlay.classList.remove("is-open");
        overlay.setAttribute("aria-hidden", "true");

        setTimeout(function () {
            overlay.classList.remove("is-closing");
            unlockBodyScroll();
        }, 320);
    }

    if (audioToggleBtn && liveVideo && !audioToggleBtn.dataset.inlineBound) {
        audioToggleBtn.dataset.inlineBound = "1";
        audioToggleBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            liveVideo.muted = !liveVideo.muted;
            if (!liveVideo.muted) {
                liveVideo.volume = 1.0;
                liveVideo.play().catch(function () {});
            }
            updateFairAudioUI();
        });
        liveVideo.addEventListener("volumechange", updateFairAudioUI);
    }

    if (closeBtn) closeBtn.addEventListener("click", closeFairModal);
    if (dismissBtn) dismissBtn.addEventListener("click", closeFairModal);

    overlay.addEventListener("click", function (e) {
        if (e.target === overlay) {
            closeFairModal();
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && isFairModalOpen) {
            closeFairModal();
        }
    });

    if (floatingTrigger) {
        floatingTrigger.addEventListener("click", function () {
            openFairModal(false);
        });
    }

    for (var j = 0; j < openTriggers.length; j++) {
        openTriggers[j].addEventListener("click", function (e) {
            e.preventDefault();
            openFairModal(false);
        });
    }

    // Expose helper globally for clean coordination with Welcome Video Modal
    window.mlcFairModalShouldAutoLaunch = function () {
        if (Date.now() > EVENT_END) return false;
        try {
            if (localStorage.getItem(STORAGE_KEY_NEVER) === "true") return false;
            if (sessionStorage.getItem(STORAGE_KEY_SESSION) === "true") return false;
        } catch (e) {}
        return true;
    };

    function checkFairAutoLaunch() {
        if (!window.mlcFairModalShouldAutoLaunch()) return;
        setTimeout(function () {
            openFairModal(true);
        }, 1200);
    }

    if (document.readyState === "complete") {
        checkFairAutoLaunch();
    } else {
        window.addEventListener("load", checkFairAutoLaunch);
    }
})();
