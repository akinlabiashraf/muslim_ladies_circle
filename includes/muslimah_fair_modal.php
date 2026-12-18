<!-- ==========================================================
     Muslimah Fair 2026 — LIVE Event Video Modal & Trigger
     ========================================================== -->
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
                           playsinline
                           webkit-playsinline
                           muted
                           loop
                           controls
                           preload="metadata"
                           poster="assets/img/mlc/muslimah-fair-2026-flyer.jpg?v=2">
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

            <!-- Right Panel: Live Event Announcement, Countdown & Details -->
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
