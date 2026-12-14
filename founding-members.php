<?php 
include 'includes/header.php'; 
include 'includes/team_data.php'; 
?>

        <!-- 2. Page Header -->
        <section class="page-header">
            <div class="bg-img" data-background="assets/img/mlc/board meeting.jpeg"></div>
            <div class="overlay" style="background: rgba(11, 83, 37, 0.88);"></div>
            <div class="container">
                <div class="page-header-content">
                    <h1 class="title" style="color: #fff;">Our Founding Members</h1>
                    <h4 class="sub-title">
                        <a class='home' href='index.php'>Home </a>
                        <span class="icon">-</span>
                        <a class='inner-page' href='about.php'> About Us</a>
                        <span class="icon">-</span>
                        <span style="color: var(--mlc-lime-green);"> Founding Members</span>
                    </h4>
                </div>
            </div>
        </section>
        <!-- ./ page-header -->

        <!-- 3. Introduction Area -->
        <section class="intro-section pt-100 pb-50 bg-white">
            <div class="container container-2">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="section-heading mb-30">
                            <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9" data-stagger="0.03">ESTABLISHED 1974</h4>
                            <h2 class="section-title title-2">Honoring Our <span>Pioneering Founding</span> Mothers</h2>
                        </div>
                        <div style="background: #fdfefd; border: 2px dashed var(--mlc-lime-green); padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(11,83,37,0.03); margin-top: 20px;">
                            <p style="font-size: 16px; line-height: 28px; color: #444; font-style: italic; margin-bottom: 0;">
                                "In 1974, these 32 visionary and dedicated ladies laid the foundation of the Muslim Ladies Circle Sunday study gatherings. Through their prayers, weekly contributions, and unwavering devotion, they built a lasting legacy of Islamic education and charity in Nigeria. May Almighty Allah be merciful to them all, forgive those who have passed on, and reward their pioneering contributions abundantly. Ameen."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Grid Area -->
        <section class="founding-grid-section pb-140 bg-white">
            <div class="container container-2">
                <div class="row gy-4 justify-content-center">
                    <?php 
                    $count = 1;
                    foreach ($founding_members as $founder): 
                    ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="founder-card text-center" style="background: #fdfdfd; padding: 30px 20px; border-radius: 15px; border: 1px solid #f0f0f0; box-shadow: 0 5px 15px rgba(0,0,0,0.02); transition: all 0.3s ease; height: 100%;">
                                <div class="founder-avatar" style="width: 100px; height: 100px; border-radius: 50%; overflow: hidden; margin: 0 auto 15px; border: 3px solid var(--mlc-lime-green); box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                                    <img src="assets/img/mlc/muslimah_avatar.jpg" alt="Founding Member Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <h4 class="founder-name" style="font-family: var(--title-font); font-size: 15px; font-weight: 700; color: #222; margin-bottom: 5px; min-height: 44px; display: flex; align-items: center; justify-content: center; line-height: 22px;">
                                    <?php echo $founder; ?>
                                </h4>
                                <span class="founder-badge" style="background: rgba(11, 83, 37, 0.08); color: var(--mlc-primary-emerald); font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 12px; border-radius: 20px; letter-spacing: 0.5px; display: inline-block;">
                                    Founding Mother
                                </span>
                            </div>
                        </div>
                    <?php 
                    endforeach; 
                    ?>
                </div>

                <!-- Back Button -->
                <div class="row mt-60">
                    <div class="col-12 text-center">
                        <a href="about.php" class="tl-primary-btn" style="background: var(--mlc-primary-emerald); color: #fff; border-color: var(--mlc-primary-emerald); padding: 12px 35px; border-radius: 30px;">
                            <i class="fa-regular fa-arrow-left" style="margin-right: 8px;"></i> Back to About Us
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- CSS for hover effect on founder card -->
        <style>
            .founder-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(11,83,37,0.1) !important;
                border-color: var(--mlc-lime-green) !important;
            }
        </style>

<?php include 'includes/footer.php'; ?>
