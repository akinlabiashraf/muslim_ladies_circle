<!-- ==============================================
     MLC Welcome Video Modal & Floating Trigger
     ============================================== -->
<div id="mlcVideoModalOverlay" class="mlc-video-modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="mlcModalTitle">
    <div class="mlc-video-modal-dialog">
        <!-- Modal Header -->
        <div class="mlc-modal-header">
            <div class="mlc-modal-brand">
                <div class="mlc-modal-logo-wrap">
                    <img src="assets/img/mlc/logo mlc.png" alt="MLC Logo" class="mlc-modal-logo">
                </div>
                <div class="mlc-modal-title-group">
                    <div class="mlc-modal-badge"><i class="fa-solid fa-moon"></i> Official Welcome</div>
                    <h3 id="mlcModalTitle" class="mlc-modal-title">Muslim Ladies Circle & Crescent Schools</h3>
                    <p class="mlc-modal-subtitle">50+ Years of Sisterhood, Education & Service to the Ummah</p>
                </div>
            </div>
            <button type="button" class="mlc-modal-close-btn" id="mlcModalCloseBtn" aria-label="Close Welcome Video Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Video Body -->
        <div class="mlc-modal-body">
            <div class="mlc-video-player-container" id="mlcVideoContainer">
                <video id="mlcWelcomeVideo" 
                       playsinline 
                       webkit-playsinline 
                       controls 
                       preload="auto" 
                       muted
                       poster="assets/img/mlc/slider-1.jpg">
                    <source src="assets/video/modal-video.mp4" type="video/mp4">
                    <source src="Modal video.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>

                <!-- Floating Tap to Unmute Badge -->
                <button type="button" id="mlcAudioToggleBtn" class="mlc-audio-toggle-btn" aria-label="Toggle Sound">
                    <span class="mlc-audio-icon-wrap">
                        <i class="fa-solid fa-volume-xmark" id="mlcAudioIcon"></i>
                    </span>
                    <span id="mlcAudioText">Tap to Unmute Sound</span>
                    <span class="mlc-audio-pulse"></span>
                </button>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="mlc-modal-footer">
            <div class="mlc-modal-footer-left">
                <label class="mlc-dont-show-label" for="mlcDontShowAgainCheckbox">
                    <input type="checkbox" id="mlcDontShowAgainCheckbox">
                    <span class="mlc-custom-check"></span>
                    <span>Don't show this again</span>
                </label>
            </div>
            <div class="mlc-modal-footer-right">
                <a href="crescent-schools.php" class="mlc-footer-btn mlc-btn-secondary">
                    <i class="fa-solid fa-graduation-cap"></i> Crescent Schools
                </a>
                <a href="donate.php" class="mlc-footer-btn mlc-btn-primary">
                    <i class="fa-solid fa-heart"></i> Support Us
                </a>
                <button type="button" class="mlc-footer-btn mlc-btn-dismiss" id="mlcModalDismissBtn">
                    Continue to Website <i class="fa-regular fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Floating Re-watch Button (allows users to re-open anytime on the home page) -->
<button type="button" id="mlcFloatingVideoTrigger" class="mlc-floating-video-trigger" aria-label="Watch Welcome Video" title="Watch MLC Welcome Video">
    <span class="mlc-floating-play-ring">
        <i class="fa-solid fa-play"></i>
    </span>
    <span class="mlc-floating-label">Watch Welcome Video</span>
</button>

<!-- Video Modal Interactive Controller -->
<script src="assets/js/video-modal.js"></script>

