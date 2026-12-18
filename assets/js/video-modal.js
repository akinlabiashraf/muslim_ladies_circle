/**
 * MLC Welcome Video Modal
 * Handles first-launch auto popup, smooth animations, audio controls,
 * sessionStorage/localStorage persistence, and full mobile responsiveness.
 */
(function () {
    "use strict";

    const STORAGE_KEY_SESSION = "mlc_home_video_session_viewed";
    const STORAGE_KEY_NEVER = "mlc_home_video_never_show";

    // DOM Elements
    const overlay = document.getElementById("mlcVideoModalOverlay");
    if (!overlay) return;

    const dialog = overlay.querySelector(".mlc-video-modal-dialog");
    const video = document.getElementById("mlcWelcomeVideo");
    const closeBtn = document.getElementById("mlcModalCloseBtn");
    const dismissBtn = document.getElementById("mlcModalDismissBtn");
    const audioBtn = document.getElementById("mlcAudioToggleBtn");
    const audioIcon = document.getElementById("mlcAudioIcon");
    const audioText = document.getElementById("mlcAudioText");
    const dontShowCheckbox = document.getElementById("mlcDontShowAgainCheckbox");
    const floatingTrigger = document.getElementById("mlcFloatingVideoTrigger");
    const heroOpenBtns = document.querySelectorAll(".mlc-open-video-btn");

    // Ensure modal & trigger sit directly under <body> (outside GSAP ScrollSmoother transform)
    if (overlay.parentElement !== document.body) {
        document.body.appendChild(overlay);
    }
    if (floatingTrigger && floatingTrigger.parentElement !== document.body) {
        document.body.appendChild(floatingTrigger);
    }

    let isModalOpen = false;
    let scrollPosition = 0;

    /**
     * Disable body scroll cleanly without horizontal layout shifts
     */
    function lockScroll() {
        scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        document.body.style.overflow = "hidden";
        if (scrollbarWidth > 0) {
            document.body.style.paddingRight = scrollbarWidth + "px";
        }
    }

    /**
     * Re-enable body scroll
     */
    function unlockScroll() {
        document.body.style.overflow = "";
        document.body.style.paddingRight = "";
    }

    /**
     * Update audio toggle button UI according to video mute state
     */
    function updateAudioUI() {
        if (!video || !audioBtn) return;
        if (video.muted) {
            audioIcon.className = "fa-solid fa-volume-xmark";
            audioText.textContent = "Tap to Unmute Sound";
            audioBtn.classList.remove("is-unmuted");
        } else {
            audioIcon.className = "fa-solid fa-volume-high";
            audioText.textContent = "Sound On";
            audioBtn.classList.add("is-unmuted");
            // Auto fade button after 3 seconds of sound being on
            setTimeout(function () {
                if (!video.muted && isModalOpen) {
                    audioBtn.style.opacity = "0.35";
                }
            }, 3000);
        }
    }

    if (audioBtn) {
        audioBtn.addEventListener("mouseenter", function () {
            audioBtn.style.opacity = "1";
        });
        audioBtn.addEventListener("mouseleave", function () {
            if (video && !video.muted) {
                audioBtn.style.opacity = "0.35";
            }
        });
    }

    /**
     * Open the video modal
     * @param {boolean} isAutoLaunch - Whether launched automatically on first visit
     */
    function openModal(isAutoLaunch) {
        if (isModalOpen) return;
        isModalOpen = true;

        lockScroll();
        overlay.classList.remove("is-closing");
        overlay.classList.add("is-open");
        overlay.setAttribute("aria-hidden", "false");

        if (video) {
            if (isAutoLaunch) {
                // Ensure video is muted for compliant browser autoplay
                video.muted = true;
            } else {
                // User explicitly clicked "Watch Video" - unmute for better experience
                video.muted = false;
            }
            updateAudioUI();

            // Attempt playback smoothly
            const playPromise = video.play();
            if (playPromise !== undefined) {
                playPromise.catch(function (error) {
                    // Browser policy blocked playback, keep muted and wait for user tap
                    console.log("Autoplay policy: tap to start playback", error);
                    video.muted = true;
                    video.play().catch(function () {});
                    updateAudioUI();
                });
            }
        }
    }

    /**
     * Close the video modal
     */
    function closeModal() {
        if (!isModalOpen) return;
        isModalOpen = false;

        // Save session dismissal
        try {
            sessionStorage.setItem(STORAGE_KEY_SESSION, "true");
            if (dontShowCheckbox && dontShowCheckbox.checked) {
                localStorage.setItem(STORAGE_KEY_NEVER, "true");
            }
        } catch (e) {
            console.warn("Storage not available:", e);
        }

        // Pause video immediately so audio ceases
        if (video) {
            video.pause();
        }

        // Smooth closing animation
        overlay.classList.add("is-closing");
        overlay.classList.remove("is-open");
        overlay.setAttribute("aria-hidden", "true");

        setTimeout(function () {
            overlay.classList.remove("is-closing");
            unlockScroll();
        }, 350);
    }

    // Unmute / Mute audio toggle
    if (audioBtn && video) {
        audioBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            video.muted = !video.muted;
            if (!video.muted) {
                video.volume = 1.0;
                video.play().catch(function () {});
            }
            audioBtn.style.opacity = "1";
            updateAudioUI();
        });
    }

    // Close buttons
    if (closeBtn) closeBtn.addEventListener("click", closeModal);
    if (dismissBtn) dismissBtn.addEventListener("click", closeModal);

    // Click outside dialog to close
    overlay.addEventListener("click", function (e) {
        if (e.target === overlay) {
            closeModal();
        }
    });

    // Close on ESC key
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && isModalOpen) {
            closeModal();
        }
    });

    // Replay floating trigger
    if (floatingTrigger) {
        floatingTrigger.addEventListener("click", function () {
            openModal(false);
        });
    }

    // Hero buttons trigger
    heroOpenBtns.forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            openModal(false);
        });
    });

    /**
     * Check if modal should auto pop-up on first visit
     */
    function checkAutoLaunch() {
        // Yield automatic popup spotlight if the Muslimah Fair 2026 event modal is active on this page
        if (typeof window.mlcFairModalShouldAutoLaunch === "function" && window.mlcFairModalShouldAutoLaunch()) {
            return;
        }
        var fairOverlay = document.getElementById("mlcFairModalOverlay");
        if (fairOverlay) {
            try {
                if (localStorage.getItem("mlc_fair_2026_live_video_never_show") !== "true" &&
                    sessionStorage.getItem("mlc_fair_2026_live_video_session_viewed") !== "true" &&
                    Date.now() <= new Date("2026-12-19T18:00:00+01:00").getTime()) {
                    return;
                }
            } catch (e) {
                return;
            }
        }
        try {
            // If user checked "Don't show again" in the past
            if (localStorage.getItem(STORAGE_KEY_NEVER) === "true") {
                return;
            }
            // If already shown in this browsing session
            if (sessionStorage.getItem(STORAGE_KEY_SESSION) === "true") {
                return;
            }
        } catch (e) {
            // Storage access blocked/private mode
        }

        // Sensible, professional launch timing:
        // Wait until page is smoothly revealed (1.5 seconds)
        setTimeout(function () {
            openModal(true);
        }, 1500);
    }

    // Initialize once page is ready
    if (document.readyState === "complete") {
        checkAutoLaunch();
    } else {
        window.addEventListener("load", checkAutoLaunch);
    }
})();
