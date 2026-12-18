<!-- ==========================================================
     Muslimah Fair 2026 — LIVE Event Video Modal & Trigger
     ========================================================== -->
<style>
/* Critical self-contained styles so server CSS caching can never break the live video modal */
#mlcFairModalOverlay .mf-modal-grid-video {
    grid-template-columns: 350px 1fr;
}
#mlcFairModalOverlay .mf-modal-video-col {
    padding: 20px;
    background: radial-gradient(circle at top, #2a0d40 0%, #072814 100%);
    overflow: hidden;
    min-width: 0;
}
#mlcFairModalOverlay .mf-modal-video-frame {
    position: relative;
    width: 100%;
    max-width: 310px;
    aspect-ratio: 9 / 16;
    max-height: 540px;
    margin: 0 auto;
    border-radius: 18px;
    overflow: hidden;
    border: 2.5px solid rgba(243, 214, 120, 0.72);
    background: #000000;
    box-shadow: 0 20px 44px rgba(0, 0, 0, 0.55);
}
#mlcFairModalOverlay .mf-modal-video-player {
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    object-fit: cover;
    display: block;
    background: #000000;
}
#mlcFairModalOverlay .mf-ribbon-live {
    background: linear-gradient(135deg, #b80000, #e11d48);
    border: 1px solid rgba(255, 255, 255, 0.35);
}
#mlcFairModalOverlay .mf-ribbon-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #ffffff;
    display: inline-block;
    animation: mfLiveBlink 1.1s infinite;
}
@keyframes mfLiveBlink {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.35; transform: scale(0.85); }
}
#mlcFairModalOverlay .mf-video-audio-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 6;
    background: rgba(6, 47, 21, 0.88);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1.5px solid #f3d678;
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.45);
    transition: all 0.22s ease;
}
#mlcFairModalOverlay .mf-video-audio-btn.is-unmuted {
    background: rgba(212, 175, 55, 0.94);
    color: #180726;
    border-color: #ffffff;
}
#mlcFairModalOverlay .mf-live-pill-now {
    background: rgba(160, 0, 0, 0.1);
    border-color: rgba(160, 0, 0, 0.28);
    color: #a00000;
}
#mlcFairModalOverlay .mf-modal-live-lead {
    margin: -4px 0 0;
    padding: 10px 14px;
    background: linear-gradient(135deg, #f3faf5 0%, #faf5fc 100%);
    border-left: 3.5px solid #0B5325;
    border-radius: 10px;
    font-size: 13.8px;
    line-height: 1.55;
    color: #163020;
}
#mlcFairModalOverlay .mf-modal-live-lead i {
    color: #A00000;
    margin-right: 6px;
}
#mlcFairModalOverlay .mf-modal-info-col {
    min-width: 0;
}
@media (max-width: 991px) {
    #mlcFairModalOverlay .mf-modal-grid-video {
        grid-template-columns: 1fr;
    }
    #mlcFairModalOverlay .mf-modal-video-frame {
        max-width: 280px;
        max-height: 460px;
    }
}
@media (max-width: 576px) {
    #mlcFairModalOverlay .mf-modal-video-col {
        padding: 16px 16px 10px;
    }
    #mlcFairModalOverlay .mf-modal-video-frame {
        max-width: 240px;
        max-height: 400px;
    }
}
</style>

<div id="mlcFairModalOverlay" class="mf-modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="mlcFairModalTitle">
    <div class="mf-modal-dialog mf-modal-dialog-video">
        <!-- Decorative Top Brand Strip -->
        <div class="mf-modal-top-accent"></div>

        <!-- Close Button -->
        <button type="button" class="mf-modal-close-btn" id="mlcFairModalCloseBtn" aria-label="Close Muslimah Fair 2026 Modal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="mf-modal-grid mf-modal-grid-video">
            <!-- Left Panel: LIVE Opening Day Vertical Reel Video -->
            <div class="mf-modal-flyer-col mf-modal-video-col">
                <div class="mf-modal-video-frame">
                    <span class="mf-flyer-ribbon mf-ribbon-live">
                        <span class="mf-ribbon-live-dot"></span> LIVE NOW • 60 Vendors
                    </span>

                    <video id="mlcFairLiveVideo"
                           class="mf-modal-video-player"
                           autoplay
                           playsinline
                           webkit-playsinline
                           muted
                           loop
                           controls
                           preload="auto">
                        <source src="assets/video/muslimah-fair-live.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>

                    <!-- Floating Tap-for-Sound Control -->
                    <button type="button" id="mlcFairAudioToggleBtn" class="mf-video-audio-btn" aria-label="Toggle Video Sound">
                        <i class="fa-solid fa-volume-xmark" id="mlcFairAudioIcon"></i>
                        <span id="mlcFairAudioText">Tap for Sound</span>
                    </button>
                </div>
            </div>

            <!-- Right Panel: Live Event Announcement & Details -->
            <div class="mf-modal-info-col">
                <div class="mf-live-pill mf-live-pill-now">
                    <span class="mf-pulse-dot"></span>
                    <span>Happening Live Today • Dec 18–19, 2026</span>
                </div>

                <h2 id="mlcFairModalTitle" class="mf-modal-heading">
                    The Wait Is Over — <span>Muslimah Fair 2026</span> Is Live Now!
                </h2>

                <p class="mf-modal-live-lead">
                    <i class="fa-solid fa-location-dot"></i>
                    Happening live at <strong>Crescent Schools, 1004 Estate, Victoria Island, Lagos</strong> (10:00 AM – 6:00 PM) — <strong>Free Entry for the Whole Family!</strong>
                </p>

                <!-- Event Live Description -->
                <p class="mf-modal-excerpt">
                    Doors are officially open! Step in today and tomorrow to shop from <strong>60 curated vendors under one roof</strong> — modest fashion, abayas, beauty &amp; skincare, perfumes, Islamic books, handmade crafts, delicious halal food &amp; lifestyle — plus networking and exclusive fair discounts.
                </p>

                <!-- Key Event Meta Grid -->
                <div class="mf-meta-grid">
                    <div class="mf-meta-item">
                        <span class="mf-meta-icon"><i class="fa-regular fa-calendar-days"></i></span>
                        <div>
                            <small>Dates</small>
                            <strong>Today (Fri 18th) &amp; Sat 19th Dec</strong>
                        </div>
                    </div>
                    <div class="mf-meta-item">
                        <span class="mf-meta-icon"><i class="fa-regular fa-clock"></i></span>
                        <div>
                            <small>Hours</small>
                            <strong>10:00 AM – 6:00 PM Daily</strong>
                        </div>
                    </div>
                    <div class="mf-meta-item">
                        <span class="mf-meta-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <small>Venue</small>
                            <strong>Crescent Schools, 1004 Estate, VI</strong>
                        </div>
                    </div>
                    <div class="mf-meta-item">
                        <span class="mf-meta-icon"><i class="fa-solid fa-ticket"></i></span>
                        <div>
                            <small>Admission</small>
                            <strong>Free Entry • Family Event</strong>
                        </div>
                    </div>
                </div>

                <!-- Featured Exhibitor Mini Spotlight inside Modal -->
                <div class="mf-modal-vendor-strip">
                    <div class="mf-modal-vendor-label">
                        <i class="fa-solid fa-star"></i> Featured Exhibitor: <strong>Bailey Thomas Lagos</strong> <span>(Modest Fashion &amp; Lifestyle)</span>
                    </div>
                    <div class="mf-modal-vendor-links">
                        <a href="tel:+2348174721406"><i class="fa-solid fa-phone"></i> 08174721406</a>
                        <a href="https://www.instagram.com/baileythomaslagos/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i> @baileythomaslagos</a>
                        <a href="mailto:baileythomaslagos@gmail.com"><i class="fa-regular fa-envelope"></i> baileythomaslagos@gmail.com</a>
                    </div>
                </div>

                <!-- Action CTAs -->
                <div class="mf-modal-actions">
                    <a href="vendors.php" class="mf-btn mf-btn-emerald">
                        <i class="fa-solid fa-shop"></i> Explore 35+ Vendors
                    </a>
                    <a href="https://muslimnews.com.ng/2026/12/12/muslim-ladies-circle-to-bring-60-vendors-under-one-roof-at-muslimah-fair-2026/" target="_blank" rel="noopener noreferrer" class="mf-btn mf-btn-crimson">
                        <i class="fa-regular fa-newspaper"></i> Muslim News Report <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                    <a href="blog-details.php" class="mf-btn mf-btn-outline">
                        <i class="fa-solid fa-circle-info"></i> Event Guide
                    </a>
                </div>

                <!-- Powered By Credit + Modal Footer Controls -->
                <div class="mf-modal-footer-bar">
                    <div class="mf-modal-footer-left">
                        <label class="mf-dont-show-label" for="mlcFairDontShowCheckbox">
                            <input type="checkbox" id="mlcFairDontShowCheckbox">
                            <span>Don't show again</span>
                        </label>
                        <span class="mf-pr-credit">
                            <i class="fa-solid fa-bullhorn"></i> Powered by <strong>Rawshield PR Media</strong>
                        </span>
                    </div>
                    <button type="button" class="mf-dismiss-link" id="mlcFairModalDismissBtn">
                        Continue to Website <i class="fa-regular fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Muslimah Fair 2026 Live Pill -->
<button type="button" id="mlcFloatingFairTrigger" class="mf-floating-trigger" aria-label="Watch Muslimah Fair 2026 Live Event Video" title="Muslimah Fair 2026 — Happening Live Now!">
    <span class="mf-floating-badge-icon">
        <i class="fa-solid fa-play"></i>
    </span>
    <span class="mf-floating-text">
        <span class="mf-floating-title">Muslimah Fair 2026</span>
        <span class="mf-floating-timer" id="mlcFairMiniTimer">LIVE NOW • Watch Video</span>
    </span>
</button>

<script>
// Self-contained video sound & playback guard (works even if external JS is server-cached)
(function () {
    var vid = document.getElementById("mlcFairLiveVideo");
    var btn = document.getElementById("mlcFairAudioToggleBtn");
    var icon = document.getElementById("mlcFairAudioIcon");
    var txt = document.getElementById("mlcFairAudioText");
    var overlay = document.getElementById("mlcFairModalOverlay");
    if (!vid || !btn || btn.dataset.inlineBound) return;
    btn.dataset.inlineBound = "1";

    function syncUI() {
        if (vid.muted) {
            if (icon) icon.className = "fa-solid fa-volume-xmark";
            if (txt) txt.textContent = "Tap for Sound";
            btn.classList.remove("is-unmuted");
        } else {
            if (icon) icon.className = "fa-solid fa-volume-high";
            if (txt) txt.textContent = "Sound On";
            btn.classList.add("is-unmuted");
        }
    }

    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        vid.muted = !vid.muted;
        if (!vid.muted) {
            vid.volume = 1.0;
            vid.play().catch(function () {});
        }
        syncUI();
    });
    vid.addEventListener("volumechange", syncUI);

    if (overlay && typeof MutationObserver !== "undefined") {
        new MutationObserver(function () {
            if (overlay.classList.contains("is-open")) {
                vid.play().catch(function () {});
            } else {
                vid.pause();
            }
        }).observe(overlay, { attributes: true, attributeFilter: ["class"] });
    }
})();
</script>
