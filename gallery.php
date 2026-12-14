<?php include 'includes/header.php'; ?>

<?php
// Gallery items array containing all MLC and Crescent Schools photos classified by category
// MLC items ordered first so that Page 1 (All Archives) showcases MLC initiatives & sisterhood
$gallery_items = [
    // --- USRAH & GOVERNANCE ---
    [
        'img' => 'assets/img/mlc/meeting-on-gallery-page.jpg',
        'title' => 'MLC Leadership & School Strategy Meeting',
        'subtitle' => 'Executive Planning & Administrative Deliberations',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/mlc-women-about-card.jpeg',
        'title' => 'MLC Matriarchs & Leadership',
        'subtitle' => 'Decades of Devotion to the Ummah',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/clearer-document-signed.jpeg',
        'title' => 'Trustees Deed & Registry',
        'subtitle' => 'Official NGO Charter Signing',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/women-sign-document.jpeg',
        'title' => 'Executive Governance Session',
        'subtitle' => 'Matriarchs & Succession Council',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/women-at-usrah-lecture.jpeg',
        'title' => 'Sunday Usrah Halaqah',
        'subtitle' => 'Weekly Quranic Knowledge & Recitation',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/usrah-lecture.jpeg',
        'title' => 'Spiritual Halaqah Reflections',
        'subtitle' => 'Study of Hadith & Moral Character',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/usrah-lecture-2.jpeg',
        'title' => 'Tajweed & Jurisprudence Class',
        'subtitle' => 'Weekly Knowledge Impartation',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/gallary-image-5-mlc.jpeg',
        'title' => 'MLC Executive Council',
        'subtitle' => 'Sisterhood in Community Leadership',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/gallery-1.jpeg',
        'title' => 'Sisters Fellowship & Guidance',
        'subtitle' => 'Empowering Women in Islam',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/gallery-2.jpeg',
        'title' => 'Circle Assembly & Reflection',
        'subtitle' => 'Spiritual Unity & Collaboration',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/gallery-image-4.jpeg',
        'title' => 'Trustee & Member Forum',
        'subtitle' => 'Shared Spiritual Goals',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/gallery-7-mlc.jpeg',
        'title' => 'MLC Sisterhood Assembly',
        'subtitle' => 'Decades of Continuous Impact',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/group-women-picture.jpeg',
        'title' => 'Mothers of the Ummah',
        'subtitle' => 'Fellowship & Collaboration',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/gallery-mlc-category.jpeg',
        'title' => 'Executive Circle Deliberations',
        'subtitle' => 'Strategic Dawah Planning',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/women-group-picture.jpeg',
        'title' => 'Circle Sisters Assembly',
        'subtitle' => 'Bond of Faith & Compassion',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/update-image-1.jpeg',
        'title' => 'Visitation to Old Member',
        'subtitle' => 'Bond of Faith & Compassion',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/board-meeting.jpeg',
        'title' => 'Circle Meeting',
        'subtitle' => 'Executive Circle Meeting',
        'category' => 'usrah'
    ],
    [
        'img' => 'assets/img/mlc/group-of-sisters.jpeg',
        'title' => 'Weekly Halaqah',
        'subtitle' => 'Sunday Usrah Study',
        'category' => 'usrah'
    ],

    // --- CHARITY & OUTREACH ---
    [
        'img' => 'assets/img/mlc/baytu-sakeenah-orphanage.jpeg',
        'title' => 'Baytu Sakeenah Orphanage Home',
        'subtitle' => 'Institutional Welfare & Care',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/orphanage-home-gifts.jpeg',
        'title' => 'Orphanage Gift Presentations',
        'subtitle' => 'Bedding, Supplies & Relief',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/ramadan-gift-group-picture.jpeg',
        'title' => 'Ramadan Outreach Committee',
        'subtitle' => 'Humanitarian Feeding Mission',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/ramadan-food-stuff-sadaqah.jpeg',
        'title' => 'Ramadan Food Rations',
        'subtitle' => 'Essential Grains Distribution',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/ramadan-programme-gifts.jpeg',
        'title' => 'Ramadan Welfare Supplies',
        'subtitle' => 'Community Nutrition Support',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/ramadan-sadaqah.jpeg',
        'title' => 'Community Sadaqah Drive',
        'subtitle' => 'Alleviating Hardship Across Lagos',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/ramadan-sadaqah-gift.jpeg',
        'title' => 'Sadaqah Distribution',
        'subtitle' => 'Direct Aid to Beneficiaries',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/food-stuff-sadaqah.jpeg',
        'title' => 'Dry Food Provisions',
        'subtitle' => 'Rice & Grains Sadaqah Packaging',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/other-ramadan-gift.jpeg',
        'title' => 'Ramadan Aid Packages',
        'subtitle' => 'Widows & Low-income Relief',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/gift-one-on-one-ramadan.jpeg',
        'title' => 'One-on-One Family Welfare',
        'subtitle' => 'Direct Sustenance Outreach',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/gift-in-mosque.jpeg',
        'title' => 'Mosque Community Donation',
        'subtitle' => 'Community Islamic Center Support',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/wedding-gift-empowerment.jpeg',
        'title' => 'Women Empowerment & Welfare',
        'subtitle' => 'Life Milestone & Sisterhood Gifts',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/bags-of-rice.jpeg',
        'title' => 'Ramadan Grain Provisions',
        'subtitle' => 'Outreach Distribution',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/orphanage-donation.jpeg',
        'title' => 'Orphanage Aid Drive',
        'subtitle' => 'Charity Outreach',
        'category' => 'charity'
    ],
    [
        'img' => 'assets/img/mlc/semovita-garri.jpeg',
        'title' => 'Ramadan Food Security',
        'subtitle' => 'Lagos Community Aid Drive',
        'category' => 'charity'
    ],

    // --- EID & QURBAN ---
    [
        'img' => 'assets/img/mlc/ileya-qurbaan.jpeg',
        'title' => 'Eid-ul-Adha Sacrifices',
        'subtitle' => 'Community Qurban Distribution',
        'category' => 'qurban'
    ],
    [
        'img' => 'assets/img/mlc/ileya-ram.jpeg',
        'title' => 'Eid al-Adha Rams',
        'subtitle' => 'Livestock Procurement for Ummah',
        'category' => 'qurban'
    ],
    [
        'img' => 'assets/img/mlc/qurban-cow.jpeg',
        'title' => 'Eid Cattle Provisions',
        'subtitle' => 'Shared Qurban Beneficiaries',
        'category' => 'qurban'
    ],
    [
        'img' => 'assets/img/mlc/MLC-Ileya-Qurban.jpeg',
        'title' => 'Eid Qurban Feed',
        'subtitle' => 'Eid al-Adha Distributions',
        'category' => 'qurban'
    ],
    [
        'img' => 'assets/img/mlc/ileya-cow.jpeg',
        'title' => 'Qurban Livestock',
        'subtitle' => 'Eid Cattle Provisions',
        'category' => 'qurban'
    ],

    // --- CRESCENT SCHOOLS ---
    [
        'img' => 'assets/img/mlc/cresent-school-excellence-hug.jpeg',
        'title' => 'Academic Mentorship',
        'subtitle' => 'Teacher & Student Excellence Hug',
        'category' => 'crescent'
    ],
    [
        'img' => 'assets/img/mlc/cresent-party.jpeg',
        'title' => 'Crescent Celebrations',
        'subtitle' => 'Student Annual Gathering & Events',
        'category' => 'crescent'
    ],
    [
        'img' => 'assets/img/mlc/cresent-school-compound.jpeg',
        'title' => 'Crescent Compound',
        'subtitle' => 'Victoria Island, Lagos',
        'category' => 'crescent'
    ],
    [
        'img' => 'assets/img/mlc/cresent-architecture.jpeg',
        'title' => 'Hostel & Facilities Block',
        'subtitle' => 'Boarding & Day Amenities',
        'category' => 'crescent'
    ],
    [
        'img' => 'assets/img/mlc/cresent-students.jpeg',
        'title' => 'Crescent Students',
        'subtitle' => 'Islamic Moral & Academic Learning',
        'category' => 'crescent'
    ],
    [
        'img' => 'assets/img/mlc/cresent-school-group-picture.jpeg',
        'title' => 'Prize-Giving Day Celebration',
        'subtitle' => 'School Assembly & Leadership',
        'category' => 'crescent'
    ],
    [
        'img' => 'assets/img/mlc/cresent-school.jpg',
        'title' => 'Crescent Campus Citadel',
        'subtitle' => 'Serene Learning Environment',
        'category' => 'crescent'
    ]
];

// Get current selected category
$selected_category = isset($_GET['category']) && in_array($_GET['category'], ['crescent', 'charity', 'usrah', 'qurban']) ? $_GET['category'] : 'all';

// Filter gallery items list based on selected category
$filtered_items = [];
if ($selected_category === 'all') {
    $filtered_items = $gallery_items;
} else {
    foreach ($gallery_items as $item) {
        if ($item['category'] === $selected_category) {
            $filtered_items[] = $item;
        }
    }
}

// Pagination logic based on filtered list (9 items per page for clean 3x3 layout)
$items_per_page = 9;
$total_items = count($filtered_items);
$total_pages = ceil($total_items / $items_per_page);

// Get current page safely
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) {
    $current_page = 1;
} elseif ($current_page > $total_pages && $total_pages > 0) {
    $current_page = $total_pages;
}

$offset = ($current_page - 1) * $items_per_page;
$paginated_items = array_slice($filtered_items, $offset, $items_per_page);

// URL parameter helper to keep category filter when paginating
$category_param = ($selected_category !== 'all') ? '&category=' . urlencode($selected_category) : '';
?>

<style>
/* Centered Horizontal Pagination Styles */
.pagination-wrap .pagination-list {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    list-style: none !important;
    padding: 0 !important;
    margin: 20px 0 0 0 !important;
    gap: 10px !important;
}

.pagination-wrap .pagination-list li {
    display: inline-block !important;
    margin: 0 !important;
}

.pagination-wrap .pagination-list li a,
.pagination-wrap .pagination-list li span {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 45px !important;
    height: 45px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(159, 159, 164, 0.2) !important;
    color: var(--tl-color-heading-primary) !important;
    font-size: 16px !important;
    font-weight: 500 !important;
    transition: all 0.3s ease !important;
    background: transparent !important;
}

.pagination-wrap .pagination-list li a:hover,
.pagination-wrap .pagination-list li a.active {
    background-color: var(--mlc-primary-emerald) !important;
    border-color: var(--mlc-primary-emerald) !important;
    color: #fff !important;
}

.pagination-wrap .pagination-list li.disabled a {
    opacity: 0.4 !important;
    cursor: not-allowed !important;
    pointer-events: none !important;
}

/* Category filter buttons container styling */
.portfolio-filter-buttons-wrap {
    text-align: center;
    margin-bottom: 50px;
}

.portfolio-filter-buttons {
    display: inline-flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    background: #fff;
    padding: 10px 24px;
    border-radius: 100px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.portfolio-filter-buttons .filter-btn {
    font-family: var(--tl-ff-heading);
    font-size: 15px;
    font-weight: 500;
    color: var(--tl-color-text-body) !important;
    padding: 8px 24px;
    border-radius: 100px;
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid transparent;
    display: inline-block;
}

.portfolio-filter-buttons .filter-btn:hover {
    color: var(--mlc-primary-emerald) !important;
}

.portfolio-filter-buttons .filter-btn.active {
    background-color: var(--mlc-primary-emerald) !important;
    border-color: var(--mlc-primary-emerald) !important;
    color: #fff !important;
    box-shadow: 0 4px 15px rgba(11, 83, 37, 0.2);
}

/* responsive gallery grid layout without template overlays */
.gallary-item-wrap-inner {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important; /* Perfect 3-column desktop grid for 6 items */
    gap: 30px !important;
}

.gallary-item-inner {
    position: relative !important;
    overflow: hidden !important;
    width: 100% !important;
}

.gallary-item-inner a {
    display: block !important;
    height: 350px !important;
    width: 100% !important;
    overflow: hidden !important;
    border-radius: 24px !important;
}

.gallary-item-inner a img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    transition: transform 0.3s ease !important;
}

/* Ensure no visual hover overlays appear on images */
.gallary-item-inner a::before,
.gallary-item-inner a::after {
    display: none !important;
}

/* Responsive adjustments to prevent squeezing and overlapping */
@media (max-width: 1200px) {
    .gallary-item-wrap-inner {
        grid-template-columns: repeat(3, 1fr) !important;
    }
}
@media (max-width: 992px) {
    .gallary-item-wrap-inner {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}
@media (max-width: 576px) {
    .gallary-item-wrap-inner {
        grid-template-columns: 1fr !important;
        gap: 40px !important; /* Distinct space between cards so title is clearly paired with its image above */
    }
    .gallary-item-inner a {
        height: 270px !important;
    }
    .gallary-item-inner .title {
        margin-top: 14px !important;
    }
}
</style>

        <!-- Page Header -->
        <section class="page-header">
            <div class="bg-img" data-background="assets/img/mlc/update-image-3.jpeg"></div>
            <div class="overlay" style="background: rgba(11, 83, 37, 0.85);"></div>
            <div class="container">
                <div class="page-header-content">
                    <h1 class="title" style="color: #fff;">Media & Gallery</h1>
                    <h4 class="sub-title"><a class='home' href='index.php'>Home </a><span class="icon">-</span><span class='inner-page' style="color: var(--mlc-lime-green);"> Gallery</span></h4>
                </div>
            </div>
        </section>
        <!-- ./ Page Header -->

        <!-- Gallery Section -->
        <section class="gallery-inner pt-130 pb-130">
            <div class="container container-2">
                <div class="row section-heading-wrap ml-0 mw-100">  
                    <div class="shape"><img src="assets/img/shapes/section-heading.png" alt="shape"></div>
                    <div class="col-lg-4 col-md-12">
                        <div class="section-heading mb-0">
                            <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9" data-stagger="0.03">our gallery</h4>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12">
                        <div class="section-heading section-heading-2 mb-0 pl-0">
                            <h2 class="section-title title-2">Gallery <span>of MLC & Crescent <br> Schools</span> Chronicles</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <!-- Category Sorting Buttons -->
                <div class="portfolio-filter-buttons-wrap">
                    <div class="portfolio-filter-buttons">
                        <a href="gallery.php?category=all" class="filter-btn <?php echo ($selected_category === 'all') ? 'active' : ''; ?>">All Archives</a>
                        <a href="gallery.php?category=crescent" class="filter-btn <?php echo ($selected_category === 'crescent') ? 'active' : ''; ?>">Crescent Schools</a>
                        <a href="gallery.php?category=charity" class="filter-btn <?php echo ($selected_category === 'charity') ? 'active' : ''; ?>">Charity & Outreach</a>
                        <a href="gallery.php?category=usrah" class="filter-btn <?php echo ($selected_category === 'usrah') ? 'active' : ''; ?>">Usrah & Governance</a>
                        <a href="gallery.php?category=qurban" class="filter-btn <?php echo ($selected_category === 'qurban') ? 'active' : ''; ?>">Eid & Qurban</a>
                    </div>
                </div>

                <!-- Gallery Grid -->
                <div class="gallary-item-wrap-inner">
                    <?php if (count($paginated_items) > 0): ?>
                        <?php foreach ($paginated_items as $item): ?>
                        <div class="gallary-item-inner">
                            <a href="<?php echo htmlspecialchars($item['img']); ?>" class="venobox" data-gall="gallary1">
                                <img src="<?php echo htmlspecialchars($item['img']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                            </a>
                            <h4 class="title">
                                <?php echo htmlspecialchars($item['title']); ?>
                                <span style="font-size: 13px; font-weight: normal; opacity: 0.85; display: block; margin-top: 5px; color: var(--mlc-lime-green);"><?php echo htmlspecialchars($item['subtitle']); ?></span>
                            </h4>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <p style="font-size: 18px; color: #888;">No images found in this category.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Dynamic Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination-wrap text-center mt-50">
                    <ul class="pagination-list">
                        <!-- Previous Page -->
                        <?php if ($current_page > 1): ?>
                            <li><a href="gallery.php?page=<?php echo $current_page - 1; ?><?php echo $category_param; ?>"><i class="fa-regular fa-arrow-left"></i></a></li>
                        <?php else: ?>
                            <li class="disabled" style="pointer-events: none; opacity: 0.5;">
                                <a href="javascript:void(0);"><i class="fa-regular fa-arrow-left"></i></a>
                            </li>
                        <?php endif; ?>

                        <!-- Page Numbers -->
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if ($i == $current_page): ?>
                                <li><a href="javascript:void(0);" class="active" style="pointer-events: none;"><?php echo sprintf("%02d", $i); ?></a></li>
                            <?php else: ?>
                                <li><a href="gallery.php?page=<?php echo $i; ?><?php echo $category_param; ?>"><?php echo sprintf("%02d", $i); ?></a></li>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <!-- Next Page -->
                        <?php if ($current_page < $total_pages): ?>
                            <li><a href="gallery.php?page=<?php echo $current_page + 1; ?><?php echo $category_param; ?>"><i class="fa-regular fa-arrow-right"></i></a></li>
                        <?php else: ?>
                            <li class="disabled" style="pointer-events: none; opacity: 0.5;">
                                <a href="javascript:void(0);"><i class="fa-regular fa-arrow-right"></i></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Newsletter Section -->
        <section class="newsletter-section bg-white pt-130 pb-130 overflow-hidden">
            <div class="bg-shape"><img src="assets/img/shapes/newsletter-shape.png" alt="shape"></div>
            <div class="container">
                <div class="newsletter-wrap">
                    <div class="section-heading text-center align-items-center">
                        <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9" data-stagger="0.03">Subscribe to the newsletter</h4>
                        <h2 class="section-title">Join <span>our newsletter <br> stay</span> up to date</h2>
                        <p>Join our newsletter. Learn about our updates, upcoming Usrah topics, <br> and charity progress, and stay informed with our impact.</p>
                    </div>
                    <div class="newsletter-form">
                        <input type="text" id="email" name="email" class="form-control" placeholder="Email address..">
                        <button type="submit"><i class="fa-regular fa-arrow-right-long"></i></button>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>
