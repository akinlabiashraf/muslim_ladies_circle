<?php 
include 'includes/header.php'; 
include 'includes/team_data.php';

// Get member ID from query string
$member_id = isset($_GET['id']) ? trim($_GET['id']) : '';

// Validate member ID and fetch data
if (empty($member_id) || !isset($team_members[$member_id])) {
    // Redirect to about page if member not found
    echo "<script>window.location.href = 'about.php';</script>";
    exit;
}

$member = $team_members[$member_id];
?>

        <!-- 2. Page Header -->
        <section class="page-header">
            <div class="bg-img" data-background="assets/img/mlc/board meeting.jpeg"></div>
            <div class="overlay" style="background: rgba(11, 83, 37, 0.88);"></div>
            <div class="container">
                <div class="page-header-content">
                    <h1 class="title" style="color: #fff;"><?php echo $member['name']; ?></h1>
                    <h4 class="sub-title">
                        <a class='home' href='index.php'>Home </a>
                        <span class="icon">-</span>
                        <a class='inner-page' href='about.php'> About Us</a>
                        <span class="icon">-</span>
                        <span style="color: var(--mlc-lime-green);"> Profile</span>
                    </h4>
                </div>
            </div>
        </section>
        <!-- ./ page-header -->

        <!-- 3. Team Details Section -->
        <section class="team-details pt-140 pb-140 pin-section">
            <div class="container container-2">
                <div class="row pin-inner">
                    <!-- Member Picture Column -->
                    <div class="col-lg-6">
                        <div class="team-details-img pin-box" style="border-radius: 15px; overflow: hidden; border: 4px solid var(--mlc-primary-emerald); box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                            <img src="<?php echo $member['image']; ?>" alt="<?php echo $member['name']; ?>" style="width: 100%; object-fit: cover;">
                        </div>
                    </div>
                    
                    <!-- Member Content Column -->
                    <div class="col-lg-6">
                        <div class="team-details-content scroll-content">
                            <h2 class="name" style="font-family: var(--title-font); font-weight: 700; color: #111; margin-bottom: 5px;"><?php echo $member['name']; ?></h2>
                            <span class="prof" style="color: var(--mlc-lime-green); font-weight: 600; font-size: 16px; margin-bottom: 20px; display: block;"><?php echo $member['role']; ?></span>
                            
                            <h3 class="details-title" style="font-size: 20px; font-weight: 700; margin-bottom: 15px; color: var(--mlc-primary-emerald);">Biography</h3>
                            <p class="desc" style="font-size: 15px; line-height: 28px; color: #555; text-align: justify; margin-bottom: 30px;"><?php echo $member['bio']; ?></p>
                            
                            <!-- Contact Details -->
                            <div class="team-details-contact" style="background: #f8faf9; padding: 25px; border-radius: 15px; border-left: 4px solid var(--mlc-primary-emerald); margin-bottom: 40px;">
                                <div class="mb-15">
                                    <span style="font-weight: 700; color: #222; display: block; margin-bottom: 5px; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Email Address</span>
                                    <a class="mail" href="mailto:<?php echo $member['email']; ?>" style="color: var(--mlc-primary-emerald); font-weight: 600; font-size: 16px; transition: color 0.3s ease;"><?php echo $member['email']; ?></a>
                                </div>
                                <div>
                                    <span style="font-weight: 700; color: #222; display: block; margin-bottom: 5px; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Office Phone / Inquiry</span>
                                    <a class="number" href="tel:<?php echo $member['phone']; ?>" style="color: #222; font-weight: 600; font-size: 16px; transition: color 0.3s ease;"><?php echo $member['phone']; ?></a>
                                </div>
                            </div>
                            
                            <!-- Professional Info -->
                            <?php if (!empty($member['professional_info'])): ?>
                            <div class="team-details-info mb-40">
                                <h3 class="details-title" style="font-size: 20px; font-weight: 700; margin-bottom: 15px; color: var(--mlc-primary-emerald);">Professional Background</h3>
                                <p style="font-size: 15px; line-height: 26px; color: #555;"><?php echo $member['professional_info']; ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Focus & Expertise -->
                            <?php if (!empty($member['skills'])): ?>
                            <div class="team-details-info mb-0">
                                <h3 class="details-title" style="font-size: 20px; font-weight: 700; margin-bottom: 15px; color: var(--mlc-primary-emerald);">Key Areas of Focus & Skills</h3>
                                <ul class="team-details-list" style="list-style: none; padding-left: 0; margin-top: 15px;">
                                    <?php foreach ($member['skills'] as $skill): ?>
                                        <li style="font-size: 15px; color: #555; margin-bottom: 12px; display: flex; align-items: center;">
                                            <i class="fa-sharp fa-solid fa-circle-check" style="color: var(--mlc-lime-green); margin-right: 12px; font-size: 16px;"></i>
                                            <?php echo $skill; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Back to About Us Link -->
                            <div style="margin-top: 40px; border-top: 1px solid #eee; padding-top: 30px;">
                                <a href="about.php" class="tl-primary-btn" style="background: var(--mlc-primary-emerald); color: #fff; border-color: var(--mlc-primary-emerald); padding: 10px 25px; border-radius: 30px;">
                                    <i class="fa-regular fa-arrow-left" style="margin-right: 8px;"></i> Back to Leadership
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ./ team-details section -->

<?php include 'includes/footer.php'; ?>
