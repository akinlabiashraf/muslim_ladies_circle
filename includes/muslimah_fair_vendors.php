<?php
/**
 * Muslimah Fair 2026 — Featured Exhibitors & Vendor Directory Preview
 * Included on Home (index.php), News (blog.php), and Event Details (blog-details.php).
 * Pulls live counts & featured spotlight brands from includes/muslimah_fair_vendors_data.php
 * and links shoppers straight to the full 35+ vendor directory at vendors.php.
 */
include_once __DIR__ . '/muslimah_fair_vendors_data.php';

$mf_total_confirmed = count($mf_vendors);
$mf_featured_list = array_values(array_filter($mf_vendors, function ($v) {
    return !empty($v['featured']);
}));
?>
<div class="mf-vendors-section">
    <div class="mf-vendors-header">
        <div>
            <span class="mf-vendors-eyebrow">
                <i class="fa-solid fa-store"></i> Official Exhibitor Directory • <?php echo $mf_total_confirmed; ?>+ Confirmed Brands (Growing to 60)
            </span>
            <h3 class="mf-vendors-title">Featured Exhibitor &amp; Confirmed Vendors</h3>
        </div>
        <a href="vendors.php" class="mf-btn mf-btn-emerald mf-btn-sm">
            Explore All <?php echo $mf_total_confirmed; ?> Vendors <i class="fa-regular fa-arrow-right"></i>
        </a>
    </div>

    <div class="row g-3 mt-1">
        <?php foreach ($mf_featured_list as $vendor):
            $v_cat = $mf_vendor_categories[$vendor['category']];
            $v_initials = mf_get_initials($vendor['name'], isset($vendor['monogram']) ? $vendor['monogram'] : '');
        ?>
        <div class="col-lg-7 col-md-12">
            <div class="mf-vendor-card">
                <div class="mf-vendor-card-top">
                    <div class="mf-vendor-badge-crest" aria-hidden="true">
                        <span><?php echo htmlspecialchars($v_initials); ?></span>
                    </div>
                    <div class="mf-vendor-identity">
                        <div class="mf-vendor-tags">
                            <span class="mf-vendor-featured-pill"><i class="fa-solid fa-star"></i> Featured Exhibitor</span>
                            <?php if (!empty($vendor['tag_no'])): ?>
                            <span class="mf-vendor-cat-pill">Tag #<?php echo htmlspecialchars($vendor['tag_no']); ?></span>
                            <?php endif; ?>
                            <span class="mf-vendor-cat-pill"><?php echo htmlspecialchars($v_cat['label']); ?></span>
                        </div>
                        <h4 class="mf-vendor-name"><?php echo htmlspecialchars($vendor['name']); ?></h4>
                        <?php if (!empty($vendor['tagline'])): ?>
                        <p class="mf-vendor-tagline"><?php echo htmlspecialchars($vendor['tagline']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <p class="mf-vendor-offerings">
                    <i class="fa-solid fa-sparkles"></i> Showcasing <?php echo htmlspecialchars($vendor['offerings']); ?>
                </p>

                <div class="mf-vendor-contacts">
                    <?php if (!empty($vendor['phone'])): ?>
                    <a href="tel:<?php echo htmlspecialchars($vendor['phone_link']); ?>" class="mf-vendor-contact-chip">
                        <i class="fa-solid fa-phone"></i>
                        <span><?php echo htmlspecialchars($vendor['phone']); ?></span>
                    </a>
                    <?php endif; ?>

                    <?php if (!empty($vendor['instagram'])): ?>
                    <a href="<?php echo htmlspecialchars($vendor['ig_url']); ?>" target="_blank" rel="noopener noreferrer" class="mf-vendor-contact-chip mf-chip-ig">
                        <i class="fa-brands fa-instagram"></i>
                        <span><?php echo htmlspecialchars($vendor['instagram']); ?></span>
                    </a>
                    <?php endif; ?>

                    <?php if (!empty($vendor['email'])): ?>
                    <a href="mailto:<?php echo htmlspecialchars($vendor['email']); ?>" class="mf-vendor-contact-chip mf-chip-mail">
                        <i class="fa-regular fa-envelope"></i>
                        <span><?php echo htmlspecialchars($vendor['email']); ?></span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- Directory Gateway Card (Links to All 35+ Confirmed Vendors on vendors.php) -->
        <div class="col-lg-5 col-md-12">
            <div class="mf-vendor-cta-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="mf-vendor-cta-icon">
                        <i class="fa-solid fa-shop"></i>
                    </div>
                    <span class="mf-dir-live-badge"><?php echo $mf_total_confirmed; ?> Confirmed • 60 Target</span>
                </div>
                <h4 class="mf-vendor-cta-title">Browse All <?php echo $mf_total_confirmed; ?>+ Confirmed Exhibitors</h4>
                <p class="mf-vendor-cta-text">
                    Search vendors by brand, product, or stall tag number across Modest Fashion, Food &amp; Bakery, Perfumes &amp; Bakhoor, Islamic Books, Jewelry, Crafts &amp; Lifestyle.
                </p>

                <!-- Quick Category Deep-Links -->
                <div class="mf-quick-cat-links mb-2">
                    <?php foreach ($mf_vendor_categories as $slug => $meta): ?>
                    <a href="vendors.php?category=<?php echo urlencode($slug); ?>" class="mf-quick-cat-pill">
                        <i class="<?php echo htmlspecialchars($meta['icon']); ?>"></i> <?php echo htmlspecialchars($meta['short']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-auto">
                    <a href="vendors.php" class="mf-btn mf-btn-crimson mf-btn-sm">
                        View Full Vendor Directory <i class="fa-regular fa-arrow-right"></i>
                    </a>
                    <a href="https://forms.gle/DiFZ2gF7gbGg7DkQ9" target="_blank" rel="noopener noreferrer" class="mf-btn mf-btn-outline mf-btn-sm">
                        Book Stand <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
