<?php
include 'includes/header.php';
include 'includes/muslimah_fair_vendors_data.php';

// Compute dynamic counts per category
$total_confirmed = count($mf_vendors);
$category_counts = [];
foreach ($mf_vendor_categories as $slug => $meta) {
    $category_counts[$slug] = 0;
}
$featured_vendors = [];
foreach ($mf_vendors as $v) {
    if (isset($category_counts[$v['category']])) {
        $category_counts[$v['category']]++;
    }
    if (!empty($v['featured'])) {
        $featured_vendors[] = $v;
    }
}
?>

        <!-- 1. Page Header -->
        <section class="page-header">
            <div class="bg-img" data-background="assets/img/mlc/slider-1.jpg"></div>
            <div class="overlay" style="background: linear-gradient(135deg, rgba(6, 47, 21, 0.94) 0%, rgba(11, 83, 37, 0.88) 55%, rgba(75, 15, 102, 0.86) 100%);"></div>
            <div class="container">
                <div class="page-header-content text-center">
                    <div class="usrah-live-indicator mb-20" style="background: rgba(243, 214, 120, 0.16); border-color: rgba(243, 214, 120, 0.5); color: #ffe382;">
                        <span class="mf-pulse-dot" style="background: #ffe382;"></span>
                        Muslimah Fair 2026 • Fri. 18th &amp; Sat. 19th Dec • 10:00 AM – 6:00 PM
                    </div>
                    <h1 class="title" style="color: #fff; font-size: 44px; font-weight: 700; margin-bottom: 14px;">
                        Exhibitor &amp; Vendor Directory
                    </h1>
                    <p style="color: #e4f2e7; font-size: 17px; max-width: 760px; margin: 0 auto 20px; line-height: 1.65;">
                        Explore <strong><?php echo $total_confirmed; ?>+ confirmed brands</strong> (growing to 60 vendors under one roof) at <strong>Crescent Schools, 1004 Estate, Victoria Island, Lagos</strong>. Free entry for the whole family!
                    </p>
                    <h4 class="sub-title">
                        <a class="home" href="index.php">Home </a>
                        <span class="icon">-</span>
                        <a class="inner-page" href="blog-details.php"> Muslimah Fair 2026</a>
                        <span class="icon">-</span>
                        <span style="color: var(--mlc-lime-green);"> Vendors Directory</span>
                    </h4>
                </div>
            </div>
        </section>
        <!-- ./ Page Header -->

        <!-- 2. Live Countdown & Event Summary Bar -->
        <section class="pt-60 pb-40" style="background-color: #f5faf6; border-bottom: 1px solid #e3efe5;">
            <div class="container container-2">
                <div class="mf-dir-hero-card">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6">
                            <div class="mf-countdown-box" data-mf-countdown>
                                <div class="mf-countdown-status" data-mf-status>
                                    Countdown to Opening Day • Dec 18, 2026 (10:00 AM WAT)
                                </div>
                                <div class="mf-countdown-grid" data-mf-grid>
                                    <div class="mf-time-unit">
                                        <span class="mf-time-value" data-mf-days>00</span>
                                        <span class="mf-time-label">Days</span>
                                    </div>
                                    <div class="mf-time-sep" aria-hidden="true">:</div>
                                    <div class="mf-time-unit">
                                        <span class="mf-time-value" data-mf-hours>00</span>
                                        <span class="mf-time-label">Hours</span>
                                    </div>
                                    <div class="mf-time-sep" aria-hidden="true">:</div>
                                    <div class="mf-time-unit">
                                        <span class="mf-time-value" data-mf-minutes>00</span>
                                        <span class="mf-time-label">Minutes</span>
                                    </div>
                                    <div class="mf-time-sep" aria-hidden="true">:</div>
                                    <div class="mf-time-unit mf-time-unit-sec">
                                        <span class="mf-time-value" data-mf-seconds>00</span>
                                        <span class="mf-time-label">Seconds</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="mf-dir-stats-grid mb-20">
                                <div class="mf-dir-stat-box">
                                    <strong><?php echo $total_confirmed; ?>+</strong>
                                    <span>Confirmed Brands</span>
                                </div>
                                <div class="mf-dir-stat-box">
                                    <strong>60</strong>
                                    <span>Vendor Target</span>
                                </div>
                                <div class="mf-dir-stat-box">
                                    <strong><?php echo count($mf_vendor_categories); ?></strong>
                                    <span>Categories</span>
                                </div>
                                <div class="mf-dir-stat-box">
                                    <strong>FREE</strong>
                                    <span>Family Entry</span>
                                </div>
                            </div>
                            <div class="mf-modal-actions">
                                <a href="https://forms.gle/DiFZ2gF7gbGg7DkQ9" target="_blank" rel="noopener noreferrer" class="mf-btn mf-btn-crimson">
                                    <i class="fa-solid fa-store"></i> Book a Vendor Stand <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <a href="https://wa.me/2348100486627?text=Assalamu%20Alaikum!%20I%20am%20a%20confirmed%20vendor%20for%20Muslimah%20Fair%202026%20and%20would%20like%20to%20submit%20my%20brand%20flyer%20and%20contact%20details%20for%20the%20website%20directory." target="_blank" rel="noopener noreferrer" class="mf-btn mf-btn-emerald">
                                    <i class="fa-brands fa-whatsapp"></i> Submit Flyer / Contacts
                                </a>
                                <a href="blog-details.php" class="mf-btn mf-btn-outline">
                                    <i class="fa-solid fa-circle-info"></i> Event Guide
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Featured Spotlight Exhibitors (Tier 1 Luxury Cards) -->
        <?php if (count($featured_vendors) > 0): ?>
        <section class="pt-70 pb-60 bg-white" id="featured-exhibitors">
            <div class="container container-2">
                <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-30">
                    <div>
                        <span class="mf-vendors-eyebrow">
                            <i class="fa-solid fa-star"></i> Verified Profile &amp; Official Flyer
                        </span>
                        <h2 style="color: #0b2d18; font-size: 30px; font-weight: 700; margin: 4px 0 0;">
                            Featured <span style="color: #5b1478;">Spotlight Exhibitors</span>
                        </h2>
                    </div>
                    <span class="mf-pr-credit">
                        <i class="fa-solid fa-bullhorn"></i> Powered by <strong>Rawshield PR Media</strong>
                    </span>
                </div>

                <div class="row g-4">
                    <?php foreach ($featured_vendors as $fv):
                        $cat_meta = $mf_vendor_categories[$fv['category']];
                        $initials = mf_get_initials($fv['name'], isset($fv['monogram']) ? $fv['monogram'] : '');
                    ?>
                    <div class="col-lg-7">
                        <div class="mf-vendor-card mf-vendor-card-xl">
                            <div class="row align-items-center g-3">
                                <?php if (!empty($fv['flyer'])): ?>
                                <div class="col-sm-4">
                                    <div class="mf-spotlight-thumb">
                                        <a href="<?php echo htmlspecialchars($fv['flyer']); ?>" class="venobox" data-gall="vendor-spotlight" title="<?php echo htmlspecialchars($fv['name']); ?> — Muslimah Fair 2026">
                                            <img src="<?php echo htmlspecialchars($fv['flyer']); ?>" alt="<?php echo htmlspecialchars($fv['name']); ?> Exhibitor Flyer">
                                        </a>
                                        <span class="mf-spotlight-zoom"><i class="fa-regular fa-magnifying-glass-plus"></i> View Flyer</span>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="<?php echo !empty($fv['flyer']) ? 'col-sm-8' : 'col-12'; ?> d-flex flex-column gap-3">
                                    <div class="mf-vendor-card-top">
                                        <div class="mf-vendor-badge-crest" aria-hidden="true">
                                            <span><?php echo htmlspecialchars($initials); ?></span>
                                        </div>
                                        <div class="mf-vendor-identity">
                                            <div class="mf-vendor-tags">
                                                <span class="mf-vendor-featured-pill"><i class="fa-solid fa-star"></i> Featured Exhibitor</span>
                                                <?php if (!empty($fv['tag_no'])): ?>
                                                <span class="mf-vendor-cat-pill"><i class="fa-solid fa-hashtag"></i> Tag <?php echo htmlspecialchars($fv['tag_no']); ?></span>
                                                <?php endif; ?>
                                                <span class="mf-vendor-cat-pill"><?php echo htmlspecialchars($cat_meta['label']); ?></span>
                                            </div>
                                            <h3 class="mf-vendor-name"><?php echo htmlspecialchars($fv['name']); ?></h3>
                                            <?php if (!empty($fv['tagline'])): ?>
                                            <p class="mf-vendor-tagline"><?php echo htmlspecialchars($fv['tagline']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <p class="mf-vendor-offerings">
                                        <i class="fa-solid fa-sparkles"></i> Showcasing <?php echo htmlspecialchars($fv['offerings']); ?>
                                    </p>

                                    <div class="mf-vendor-contacts">
                                        <?php if (!empty($fv['phone'])): ?>
                                        <a href="tel:<?php echo htmlspecialchars($fv['phone_link']); ?>" class="mf-vendor-contact-chip">
                                            <i class="fa-solid fa-phone"></i>
                                            <span><?php echo htmlspecialchars($fv['phone']); ?></span>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (!empty($fv['instagram'])): ?>
                                        <a href="<?php echo htmlspecialchars($fv['ig_url']); ?>" target="_blank" rel="noopener noreferrer" class="mf-vendor-contact-chip">
                                            <i class="fa-brands fa-instagram"></i>
                                            <span><?php echo htmlspecialchars($fv['instagram']); ?></span>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (!empty($fv['email'])): ?>
                                        <a href="mailto:<?php echo htmlspecialchars($fv['email']); ?>" class="mf-vendor-contact-chip">
                                            <i class="fa-regular fa-envelope"></i>
                                            <span><?php echo htmlspecialchars($fv['email']); ?></span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <!-- Upgrade / Get Featured Card -->
                    <div class="col-lg-5">
                        <div class="mf-vendor-cta-card">
                            <div class="mf-vendor-cta-icon">
                                <i class="fa-solid fa-award"></i>
                            </div>
                            <h3 class="mf-vendor-cta-title">Want Your Brand in the Featured Spotlight?</h3>
                            <p class="mf-vendor-cta-text">
                                Already registered as one of our confirmed vendors? Send your <strong>brand flyer, phone number, Instagram handle, and email</strong> to our coordinator so shoppers can preview your products and reach you directly before the fair!
                            </p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="https://wa.me/2348100486627?text=Assalamu%20Alaikum!%20I%20would%20like%20to%20upgrade%20my%20Muslimah%20Fair%202026%20vendor%20listing%20with%20my%20flyer%20and%20contact%20details." target="_blank" rel="noopener noreferrer" class="mf-btn mf-btn-emerald mf-btn-sm">
                                    <i class="fa-brands fa-whatsapp"></i> Send Brand Profile
                                </a>
                                <a href="https://forms.gle/DiFZ2gF7gbGg7DkQ9" target="_blank" rel="noopener noreferrer" class="mf-btn mf-btn-crimson mf-btn-sm">
                                    Book New Stand <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- 4. Complete Searchable & Filterable Vendor Directory (All 35 Confirmed Vendors) -->
        <section class="pt-80 pb-110" style="background-color: #f4f8f5;" id="all-vendors">
            <div class="container container-2">
                <!-- Header + Live Search -->
                <div class="row align-items-end justify-content-between mb-30 g-3">
                    <div class="col-lg-7">
                        <span class="mf-vendors-eyebrow">
                            <i class="fa-solid fa-list-check"></i> Official Exhibitor List • Continuously Updated
                        </span>
                        <h2 style="color: #0b2d18; font-size: 32px; font-weight: 700; margin: 4px 0 8px;">
                            All Confirmed Vendors <span style="color: var(--mlc-primary-emerald);">(<?php echo $total_confirmed; ?> Brands)</span>
                        </h2>
                        <p style="color: #55645b; font-size: 15px; margin-bottom: 0;">
                            Filter by shopping category or search by brand name, product (e.g. <em>abaya, perfume, jollof, honey, books</em>), or stall tag number.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="mf-dir-search-wrap ms-lg-auto">
                            <i class="fa-regular fa-magnifying-glass mf-dir-search-icon"></i>
                            <input type="text" id="mf-vendor-search" class="mf-dir-search-input" placeholder="Search brand, product, or tag #..." aria-label="Search Muslimah Fair vendors">
                            <button type="button" id="mf-vendor-search-clear" class="mf-dir-search-clear d-none" aria-label="Clear search">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Category Filter Pills -->
                <div class="mf-dir-filters mb-30" role="tablist" aria-label="Vendor categories">
                    <button type="button" class="mf-dir-filter-btn active" data-vendor-cat="all">
                        <i class="fa-solid fa-grid-2"></i> All Exhibitors <span class="mf-dir-count"><?php echo $total_confirmed; ?></span>
                    </button>
                    <?php foreach ($mf_vendor_categories as $slug => $meta): ?>
                    <button type="button" class="mf-dir-filter-btn" data-vendor-cat="<?php echo htmlspecialchars($slug); ?>">
                        <i class="<?php echo htmlspecialchars($meta['icon']); ?>"></i>
                        <?php echo htmlspecialchars($meta['short']); ?>
                        <span class="mf-dir-count"><?php echo $category_counts[$slug]; ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>

                <!-- Result Summary Line -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-20" style="font-size: 13.5px; color: #56665c;">
                    <span id="mf-vendor-results-count">Showing <strong><?php echo $total_confirmed; ?></strong> of <strong><?php echo $total_confirmed; ?></strong> confirmed exhibitors</span>
                    <span><i class="fa-solid fa-location-dot" style="color: var(--mlc-primary-emerald); margin-right: 4px;"></i> Venue: Crescent Schools, 1004 Estate, Victoria Island, Lagos</span>
                </div>

                <!-- Vendors Grid -->
                <div class="row g-4" id="mf-vendor-grid">
                    <?php foreach ($mf_vendors as $vendor):
                        $cat_slug = $vendor['category'];
                        $cat_meta = $mf_vendor_categories[$cat_slug];
                        $initials = mf_get_initials($vendor['name'], isset($vendor['monogram']) ? $vendor['monogram'] : '');
                        $has_contacts = !empty($vendor['phone']) || !empty($vendor['instagram']) || !empty($vendor['email']);
                        $tag_text = !empty($vendor['tag_no']) ? 'Tag #' . $vendor['tag_no'] : 'Confirmed Stand';
                        $search_blob = strtolower(trim(
                            $vendor['name'] . ' ' .
                            $vendor['offerings'] . ' ' .
                            $cat_meta['label'] . ' ' .
                            (!empty($vendor['tag_no']) ? 'tag ' . $vendor['tag_no'] . ' #' . $vendor['tag_no'] : '')
                        ));
                    ?>
                    <div class="col-xl-4 col-lg-4 col-md-6 mf-vendor-col"
                         data-cat="<?php echo htmlspecialchars($cat_slug); ?>"
                         data-search="<?php echo htmlspecialchars($search_blob); ?>">
                        <article class="mf-dir-card <?php echo !empty($vendor['featured']) ? 'is-featured' : ''; ?>">
                            <!-- Card Top Row: Monogram + Category & Tag -->
                            <div class="mf-dir-card-head">
                                <div class="mf-dir-avatar mf-avatar-<?php echo htmlspecialchars($cat_meta['color']); ?>" aria-hidden="true">
                                    <?php echo htmlspecialchars($initials); ?>
                                </div>
                                <div class="mf-dir-head-meta">
                                    <div class="mf-dir-badges">
                                        <span class="mf-dir-cat-badge mf-cat-<?php echo htmlspecialchars($cat_meta['color']); ?>">
                                            <i class="<?php echo htmlspecialchars($cat_meta['icon']); ?>"></i>
                                            <?php echo htmlspecialchars($cat_meta['short']); ?>
                                        </span>
                                        <span class="mf-dir-tag-badge <?php echo !empty($vendor['tag_no']) ? 'has-tag' : ''; ?>">
                                            <?php echo htmlspecialchars($tag_text); ?>
                                        </span>
                                    </div>
                                    <h3 class="mf-dir-brand-name">
                                        <?php echo htmlspecialchars($vendor['name']); ?>
                                        <?php if (!empty($vendor['featured'])): ?>
                                        <i class="fa-solid fa-badge-check" title="Featured Spotlight Exhibitor" style="color: #d4af37; font-size: 14px; margin-left: 4px;"></i>
                                        <?php endif; ?>
                                    </h3>
                                </div>
                            </div>

                            <!-- Products / Offerings -->
                            <div class="mf-dir-card-body">
                                <div class="mf-dir-product-label">Products &amp; Services</div>
                                <p class="mf-dir-product-text"><?php echo htmlspecialchars($vendor['offerings']); ?></p>
                            </div>

                            <!-- Card Footer: Contacts (if available) OR Claim/Upgrade Link -->
                            <div class="mf-dir-card-footer">
                                <?php if ($has_contacts): ?>
                                    <div class="mf-dir-contact-links">
                                        <?php if (!empty($vendor['phone'])): ?>
                                        <a href="tel:<?php echo htmlspecialchars($vendor['phone_link']); ?>" class="mf-dir-mini-link" title="Call <?php echo htmlspecialchars($vendor['name']); ?>">
                                            <i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($vendor['phone']); ?>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (!empty($vendor['instagram'])): ?>
                                        <a href="<?php echo htmlspecialchars($vendor['ig_url']); ?>" target="_blank" rel="noopener noreferrer" class="mf-dir-mini-link" title="Instagram">
                                            <i class="fa-brands fa-instagram"></i> <?php echo htmlspecialchars($vendor['instagram']); ?>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (!empty($vendor['flyer'])): ?>
                                        <a href="<?php echo htmlspecialchars($vendor['flyer']); ?>" class="venobox mf-dir-mini-link mf-dir-flyer-link" data-gall="dir-flyers" title="<?php echo htmlspecialchars($vendor['name']); ?> Flyer">
                                            <i class="fa-regular fa-image"></i> Flyer
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="mf-dir-fair-note">
                                        <i class="fa-regular fa-calendar-check"></i> Dec 18–19 • VI, Lagos
                                    </span>
                                    <a href="https://wa.me/2348100486627?text=<?php echo rawurlencode('Assalamu Alaikum! I represent "' . $vendor['name'] . '" (' . $tag_text . ') at Muslimah Fair 2026 and would like to add our brand flyer, phone number & Instagram handle to the website directory.'); ?>" target="_blank" rel="noopener noreferrer" class="mf-dir-claim-link">
                                        <i class="fa-brands fa-whatsapp"></i> Add Flyer / Contact
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Empty Search State -->
                <div id="mf-vendor-empty" class="text-center py-5 d-none">
                    <i class="fa-regular fa-store mb-3" style="font-size: 46px; color: #9eb3a5;"></i>
                    <h4 style="color: var(--mlc-primary-forest); font-weight: 700;">No vendors matched your search</h4>
                    <p style="color: #666; font-size: 14.5px;">Try searching a different product keyword (like <em>fashion</em>, <em>perfume</em>, <em>pastries</em>) or reset filters.</p>
                    <button type="button" id="mf-vendor-reset-btn" class="mf-btn mf-btn-emerald mt-2">
                        <i class="fa-solid fa-rotate-left"></i> Show All <?php echo $total_confirmed; ?> Vendors
                    </button>
                </div>

                <!-- Bottom Exhibitor Recruitment Banner -->
                <div class="mf-dir-bottom-cta mt-60">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                            <span style="background: rgba(243, 214, 120, 0.18); color: #ffe382; font-size: 11.5px; font-weight: 700; padding: 4px 12px; border-radius: 999px; text-transform: uppercase; letter-spacing: 0.7px;">
                                Limited Spots Left Out of 60 Vendors
                            </span>
                            <h3 style="color: #fff; font-size: 26px; font-weight: 700; margin: 12px 0 8px;">
                                Join Muslimah Fair 2026 &amp; Showcase Your Brand in Victoria Island
                            </h3>
                            <p style="color: #d7e9db; font-size: 15px; line-height: 1.6; margin-bottom: 0;">
                                Connect with hundreds of families, access business mentorship, and enjoy nationwide press visibility powered by <strong>Rawshield PR Media</strong> &amp; featured on <strong>Muslim News Nigeria</strong>.
                            </p>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                                <a href="https://forms.gle/DiFZ2gF7gbGg7DkQ9" target="_blank" rel="noopener noreferrer" class="mf-btn mf-btn-crimson">
                                    Book Stand Now <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <a href="https://muslimnews.com.ng/2026/12/12/muslim-ladies-circle-to-bring-60-vendors-under-one-roof-at-muslimah-fair-2026/" target="_blank" rel="noopener noreferrer" class="mf-btn mf-btn-emerald" style="border-color: rgba(255,255,255,0.35);">
                                    <i class="fa-regular fa-newspaper"></i> Muslim News
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
        (function () {
            "use strict";
            var activeCat = "all";
            var searchInput = document.getElementById("mf-vendor-search");
            var clearBtn = document.getElementById("mf-vendor-search-clear");
            var filterBtns = document.querySelectorAll(".mf-dir-filter-btn");
            var vendorCols = document.querySelectorAll(".mf-vendor-col");
            var resultsCount = document.getElementById("mf-vendor-results-count");
            var emptyState = document.getElementById("mf-vendor-empty");
            var resetBtn = document.getElementById("mf-vendor-reset-btn");
            var totalVendors = vendorCols.length;

            function applyVendorFilters() {
                var query = searchInput ? searchInput.value.toLowerCase().trim() : "";
                if (clearBtn) {
                    clearBtn.classList.toggle("d-none", query.length === 0);
                }

                var visible = 0;
                for (var i = 0; i < vendorCols.length; i++) {
                    var col = vendorCols[i];
                    var cat = col.getAttribute("data-cat");
                    var blob = col.getAttribute("data-search") || "";
                    var matchCat = (activeCat === "all" || cat === activeCat);
                    var matchQuery = (!query || blob.indexOf(query) !== -1);

                    if (matchCat && matchQuery) {
                        col.style.display = "";
                        visible++;
                    } else {
                        col.style.display = "none";
                    }
                }

                if (resultsCount) {
                    resultsCount.innerHTML = "Showing <strong>" + visible + "</strong> of <strong>" + totalVendors + "</strong> confirmed exhibitors";
                }
                if (emptyState) {
                    emptyState.classList.toggle("d-none", visible > 0);
                }
            }

            for (var b = 0; b < filterBtns.length; b++) {
                filterBtns[b].addEventListener("click", function () {
                    for (var k = 0; k < filterBtns.length; k++) {
                        filterBtns[k].classList.remove("active");
                    }
                    this.classList.add("active");
                    activeCat = this.getAttribute("data-vendor-cat") || "all";
                    applyVendorFilters();
                });
            }

            if (searchInput) {
                searchInput.addEventListener("input", applyVendorFilters);
            }

            if (clearBtn) {
                clearBtn.addEventListener("click", function () {
                    searchInput.value = "";
                    searchInput.focus();
                    applyVendorFilters();
                });
            }

            if (resetBtn) {
                resetBtn.addEventListener("click", function () {
                    if (searchInput) searchInput.value = "";
                    activeCat = "all";
                    for (var k = 0; k < filterBtns.length; k++) {
                        filterBtns[k].classList.toggle("active", filterBtns[k].getAttribute("data-vendor-cat") === "all");
                    }
                    applyVendorFilters();
                });
            }

            // Support deep link category via ?category=fashion etc.
            try {
                var params = new URLSearchParams(window.location.search);
                var preCat = params.get("category");
                if (preCat) {
                    var targetBtn = document.querySelector('.mf-dir-filter-btn[data-vendor-cat="' + preCat + '"]');
                    if (targetBtn) targetBtn.click();
                }
            } catch (e) {}
        })();
        </script>

<?php include 'includes/footer.php'; ?>
