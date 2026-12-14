<?php
$msg_success = "";
$msg_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($fullname) || empty($phone) || empty($email) || empty($message)) {
        $msg_error = "Please fill in all required fields marked with *.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg_error = "Please enter a valid email address.";
    } else {
        $msg_success = "Thank you, " . htmlspecialchars($fullname) . "! Your message has been received. We will contact you shortly.";
        // Clear input values
        $fullname = $phone = $email = $subject = $message = "";
    }
}
?>
<?php include 'includes/header.php'; ?>

        <!-- Page Header -->
        <section class="page-header">
            <div class="bg-img" data-background="assets/img/mlc/update-image-3.jpeg"></div>
            <div class="overlay" style="background: rgba(11, 83, 37, 0.85);"></div>
            <div class="container">
                <div class="page-header-content">
                    <h1 class="title" style="color: #fff;">Contact Us</h1>
                    <h4 class="sub-title"><a class='home' href='index.php'>Home </a><span class="icon">-</span><span class='inner-page' style="color: var(--mlc-lime-green);"> Contact</span></h4>
                </div>
            </div>
        </section>
        <!-- ./ Page Header -->

        <!-- Contact Section -->
        <section class="contact-section pt-150 pb-150">
            <div class="container container-2">
                <div class="row section-heading-wrap w-100 ml-0" style="margin-bottom: 50px;">  
                    <div class="shape"><img src="assets/img/shapes/section-heading.png" alt="shape"></div>
                    <div class="col-lg-4 col-md-12">
                        <div class="section-heading mb-0">
                            <h4 class="sub-heading">GET IN TOUCH</h4>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12">
                        <div class="section-heading section-heading-2 mb-0">
                            <h2 class="section-title title-2" style="color: var(--mlc-primary-forest);">Reach Out to <span>MLC & Crescent</span> Schools</h2>
                        </div>
                    </div>
                </div>
                <div class="row request-wrap contact-page-area">
                    <!-- Left Side Contact Details -->
                    <div class="col-lg-6">
                        <div class="request-content">
                            <div class="request-item-wrap">
                                <div class="request-item white-content" style="background-color: var(--mlc-primary-emerald); padding: 30px; border-radius: 12px; margin-bottom: 20px;">
                                    <span style="font-size: 13px; color: var(--mlc-lime-green); text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 5px;">Campus Address</span>
                                    <p class="mb-0" style="color: #fff; font-size: 16px; line-height: 26px;">Crescent Schools, 1004 Estate,<br>Victoria Island, Lagos, Nigeria.</p>
                                </div>
                                <div class="request-item white-content" style="background-color: var(--mlc-primary-emerald); padding: 30px; border-radius: 12px; margin-bottom: 20px;">
                                    <span style="font-size: 13px; color: var(--mlc-lime-green); text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 5px;">Direct Channels</span>
                                    <a href="tel:+2348100486627" style="color: #fff; font-size: 18px; font-weight: 600; display: block; margin-bottom: 5px;"><i class="fa-solid fa-phone" style="margin-right: 8px;"></i> +234 810 048 6627</a>
                                    <a href="mailto:muslimladiescircle@gmail.com" style="color: #fff; font-size: 16px; display: block;"><i class="fa-solid fa-envelope" style="margin-right: 8px;"></i> muslimladiescircle@gmail.com</a>
                                </div>
                            </div>
                            <div class="contact-img" style="border-radius: 15px; overflow: hidden; margin-top: 30px;">
                                <img src="assets/img/mlc/Cresent school compond.jpeg" alt="Crescent Compound VI">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Side Interactive Form -->
                    <div class="col-lg-6">
                        <div class="request-form-wrap" style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 15px 30px rgba(0,0,0,0.05);">
                            
                            <?php if (!empty($msg_success)): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: rgba(130, 195, 65, 0.2); border-color: var(--mlc-lime-green); color: var(--mlc-primary-forest);">
                                    <strong>Success!</strong> <?php echo $msg_success; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($msg_error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: rgba(160, 0, 0, 0.1); border-color: var(--mlc-accent-red); color: var(--mlc-accent-red);">
                                    <strong>Error!</strong> <?php echo $msg_error; ?>
                                </div>
                            <?php endif; ?>

                            <form action="contact.php" method="post" id="ajax_contact" class="form-horizontal">
                                <div class="form-group row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <h4 class="form-title" style="font-size: 14px; text-transform: uppercase; color: var(--mlc-primary-forest); margin-bottom: 8px;">Full Name *</h4>
                                            <input type="text" id="fullname" name="fullname" class="form-control" placeholder="Aisha Bello" value="<?php echo htmlspecialchars($fullname ?? ''); ?>" required style="height: 50px; border-radius: 6px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <h4 class="form-title" style="font-size: 14px; text-transform: uppercase; color: var(--mlc-primary-forest); margin-bottom: 8px;">Phone *</h4>
                                            <input type="text" id="phone" name="phone" class="form-control" placeholder="+234 810 048 6627" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required style="height: 50px; border-radius: 6px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <h4 class="form-title" style="font-size: 14px; text-transform: uppercase; color: var(--mlc-primary-forest); margin-bottom: 8px;">Email Address *</h4>
                                            <input type="email" id="email" name="email" class="form-control" placeholder="aisha@example.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required style="height: 50px; border-radius: 6px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <h4 class="form-title" style="font-size: 14px; text-transform: uppercase; color: var(--mlc-primary-forest); margin-bottom: 8px;">Subject</h4>
                                            <input type="text" id="subject" name="subject" class="form-control" placeholder="Admission Inquiry" value="<?php echo htmlspecialchars($subject ?? ''); ?>" style="height: 50px; border-radius: 6px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-4">
                                    <div class="col-md-12">
                                        <div class="form-item message-item">
                                            <h4 class="form-title" style="font-size: 14px; text-transform: uppercase; color: var(--mlc-primary-forest); margin-bottom: 8px;">Write Message *</h4>
                                            <textarea id="message" name="message" cols="30" rows="5" class="form-control address" placeholder="Hello, I would like to inquire about admissions..." required style="border-radius: 6px;"><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="submit-btn text-start">
                                    <button id="submit" class="btn-cta-crimson" type="submit" style="padding: 14px 40px; font-size: 16px;">Send Message <span class="icon" style="background-color: #fff; color: var(--mlc-accent-red);"><i class="fa-regular fa-paper-plane"></i></span></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ./ contact-section -->
        
        <!-- Google Map Section -->
        <div class="map-wrapper pb-150">
            <div class="container">
                <div class="map-container">
                    <!-- Targeted Google Map Embed of 1004 Estate, Victoria Island, Lagos -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.724657159751!2d3.4147368!3d6.4357771!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8b2e59178a87%3A0xe54f67c3b9b46e3!2s1004%20Estate%20VI!5e0!3m2!1sen!2sng!4v1700000000000" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>

<?php include 'includes/footer.php'; ?>
