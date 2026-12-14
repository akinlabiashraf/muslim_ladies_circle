<?php include 'includes/header.php'; ?>
<style>
/* Refined Hero Slider: Prevent text/watermark overlap */
.slider-2 .slider-item .slider-text {
    display: none !important; /* Removes the 390px giant word that overlaps the headline, button, and description */
}
.slider-2 .slider-item .slider-content-wrap {
    padding-top: 180px;
    padding-bottom: 70px;
}
.slider-2 .slider-item .slider-content-wrap .section-heading .section-title {
    position: relative;
    z-index: 3;
}
.slider-2 .slider-item .slider-content-wrap .section-heading .slider-btn {
    position: relative;
    z-index: 3;
    margin-top: 35px;
}
.slider-2 .slider-item .bottom-content {
    position: relative;
    z-index: 3;
}
/* Year counter: hide thousand-separator comma (show 1981 instead of 1,981) */
.no-comma .odometer-formatting-mark {
    display: none !important;
}
</style>


        <!-- 1. Hero Slider Section (styled like index-3.html slider-section) -->
        <section class="slider-section overflow-hidden">
            <div class="antra-slider slider-2 swiper-container">
                <div class="swiper-wrapper">
                    <!-- Slide 1: General Inception -->
                    <div class="swiper-slide">
                        <div class="slider-item">
                            <div class="bg-img" data-background="assets/img/mlc/cresent-school.jpg"></div>
                            <div class="slider-text"><span>Crescent</span></div>
                            <div class="container slider-container">
                                <div class="slider-content-wrap">
                                    <div class="slider-content">
                                        <div class="section-heading white-content text-center align-items-center">
                                            <h4 class="sub-heading" data-animation="antra-fadeInDown" data-delay="1000ms" data-duration="1400ms">ESTABLISHED IN 1981</h4>
                                            <h2 class="section-title cursor-effect" data-animation="antra-fadeInDown" data-delay="1200ms" data-duration="1400ms">Crescent Schools:<br>Faith, Knowledge, <span>& Excellence</span></h2>
                                            <div class="slider-btn mt-50" data-animation="antra-fadeInUp" data-delay="1000ms" data-duration="1400ms">
                                                <a href="#admissions">Enrol <br> Today</a>
                                            </div>
                                        </div>
                                        <div class="bottom-content">
                                            <div class="antra-desc" data-animation="antra-fadeInUp" data-delay="1000ms" data-duration="1400ms">
                                                <div class="desc-img"><img src="assets/img/mlc/cresent-students.jpeg" alt="thumb" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 2px solid var(--mlc-lime-green);"></div>
                                                <p>Nurturing stellar academics alongside strong Islamic morals in a serene, secure VI compound. Day and boarding admissions are ongoing.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 2: Secondary College -->
                    <div class="swiper-slide">
                        <div class="slider-item">
                            <div class="bg-img" data-background="assets/img/mlc/cresent-school-group-picture.jpeg"></div>
                            <div class="slider-text"><span>College</span></div>
                            <div class="container slider-container">
                                <div class="slider-content-wrap">
                                    <div class="slider-content">
                                        <div class="section-heading white-content text-center align-items-center">
                                            <h4 class="sub-heading" data-animation="antra-fadeInDown" data-delay="1000ms" data-duration="1400ms">JSS1 - SS3 ADMISSIONS</h4>
                                            <h2 class="section-title cursor-effect" data-animation="antra-fadeInDown" data-delay="1200ms" data-duration="1400ms">Crescent Secondary:<br>Serene & <span>Faith-Driven</span></h2>
                                            <div class="slider-btn mt-50" data-animation="antra-fadeInUp" data-delay="1000ms" data-duration="1400ms">
                                                <a href="#admissions">Enrol <br> Today</a>
                                            </div>
                                        </div>
                                        <div class="bottom-content">
                                            <div class="antra-desc" data-animation="antra-fadeInUp" data-delay="1000ms" data-duration="1400ms">
                                                <div class="desc-img"><img src="assets/img/mlc/outstanding-student-2.jpeg" alt="thumb" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 2px solid var(--mlc-lime-green);"></div>
                                                <p>Standard science & computer labs, qualified faculty, WAEC success, and state-of-the-art boarding hostels in Victoria Island.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider-navigation">
                    <div class="swiper-nav swiper-prev"><i class="fa-regular fa-arrow-left"></i></div>
                    <div class="swiper-nav swiper-next"><i class="fa-regular fa-arrow-right"></i></div>
                </div>
            </div>
        </section>
        <!-- ./ Hero Slider Section -->

        <!-- 2. School Overview Section (styled like index-3.html about-section) -->
        <section class="about-section pt-150 pb-150 overflow-hidden" id="about">
            <div class="container container-2">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12">
                        <div class="about-img-wrap" style="display: flex; gap: 15px; align-items: center;">
                            <div class="about-img-1" style="flex: 1; border-radius: 15px; overflow: hidden; border: 4px solid var(--mlc-primary-emerald);"><img src="assets/img/mlc/cresent-students.jpeg" alt="about" style="width:100%; height: 260px; object-fit: cover;"></div>
                            <div class="about-img-2" style="flex: 1; border-radius: 15px; overflow: hidden; border: 4px solid var(--mlc-lime-green); margin-top: 30px;"><img src="assets/img/mlc/Cresent school compond.jpeg" alt="about" style="width:100%; height: 320px; object-fit: cover;"></div>
                            <div class="about-img-3" style="flex: 1; border-radius: 15px; overflow: hidden; border: 4px solid var(--mlc-primary-emerald);"><img src="assets/img/mlc/cresent-school-group-picture.jpeg" alt="about" style="width:100%; height: 260px; object-fit: cover;"></div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mt-5 mt-lg-0" style="padding-left: 40px;">
                        <div class="about-content">
                            <div class="section-heading mb-30">
                                <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9" data-stagger="0.03">ACADEMIC & ISLAMIC LEADERSHIP</h4>
                                <h2 class="section-title title-2">Grooming Morally Grounded <span>Intellectuals & Righteous</span> Leaders.</h2>
                            </div>
                            <p style="font-size: 16px; line-height: 28px; margin-bottom: 20px;">
                                Crescent Schools was established by the Muslim Ladies Circle (MLC) to provide a premier learning institution that merges stellar academic education with solid Islamic morals. Located within the secure and serene environment of 1004 Estate, Victoria Island, Lagos, the school serves as a beacon of character and intelligence.
                            </p>
                            <ul class="about-list" style="list-style: none; padding: 0; margin-bottom: 30px;">
                                <li style="margin-bottom: 12px; font-size: 15px; color: var(--mlc-text-dark);"><img src="assets/img/icon/about-1.png" alt="about" style="margin-right: 10px;">Academic Excellence Standards</li>
                                <li style="margin-bottom: 12px; font-size: 15px; color: var(--mlc-text-dark);"><img src="assets/img/icon/about-1.png" alt="about" style="margin-right: 10px;">Intensive Quran Memorization & Tajweed</li>
                                <li style="margin-bottom: 12px; font-size: 15px; color: var(--mlc-text-dark);"><img src="assets/img/icon/about-1.png" alt="about" style="margin-right: 10px;">Qualified and Dedicated Muslim Faculty</li>
                                <li style="margin-bottom: 12px; font-size: 15px; color: var(--mlc-text-dark);"><img src="assets/img/icon/about-1.png" alt="about" style="margin-right: 10px;">Secure Victoria Island Compound & Serene Hostels</li>
                            </ul>
                            <div class="about-btn">
                                <a href="contact.php" class="tl-primary-btn">Contact Admissions <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ./ School Overview Section -->

        <!-- 3. Our Sections / Offerings (styled like index-3.html service-section) -->
        <section class="service-section pt-150 pb-110 overflow-hidden tl-bg-color" id="offerings">
            <div class="bg-shape" data-background="assets/img/shapes/school-shape-academic.png" style="opacity: 0.18;"></div>
            <div class="container container-2">
                <div class="heading-space align-items-end mb-50">
                    <div class="section-heading mb-0">
                        <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9" data-stagger="0.03">OUR SECTIONS</h4>
                        <h2 class="section-title title-2">Nursery, Primary <span>& Secondary College</span> Curriculums.</h2>
                    </div>
                    <div class="service-desc">
                        <p class="mb-0">Give your children a solid academic foundation combined with a rich Islamic lifestyle, starting from early childhood stimulation to senior secondary prep.</p>
                    </div>
                </div>
                <div class="row gy-xl-0 gy-4">
                    <!-- EYFS / Nursery -->
                    <div class="col-xl-3 col-lg-6 col-md-12">
                        <div class="service-item-2 text-center" style="height: 100%;">
                            <div class="shape"><img src="assets/img/shapes/shape-nursery.png" alt="shape"></div>
                            <div class="service-icon">
                                <i class="fa fa-child" style="font-size: 45px; color: var(--mlc-primary-emerald);"></i>
                            </div>
                            <div class="service-content">
                                <h3 class="title"><a href="contact.php">Nursery & EYFS</a></h3>
                                <p>Aged 2–5. Focusing on early child stimulation, language acquisition, motor development, and basic moral training in a playful, nurturing environment.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Elementary / Primary -->
                    <div class="col-xl-3 col-lg-6 col-md-12">
                        <div class="service-item-2 text-center" style="height: 100%;">
                            <div class="shape"><img src="assets/img/shapes/shape-primary.png" alt="shape"></div>
                            <div class="service-icon">
                                <i class="fa fa-book-open" style="font-size: 45px; color: var(--mlc-lime-green);"></i>
                            </div>
                            <div class="service-content">
                                <h3 class="title"><a href="contact.php">Primary School</a></h3>
                                <p>Ages 6–10. Emphasizes core primary education (literacy, mathematics, science, technology) alongside intensive Arabic lessons and Quranic studies.</p>
                            </div>
                        </div>
                    </div>
                    <!-- College / Secondary -->
                    <div class="col-xl-3 col-lg-6 col-md-12">
                        <div class="service-item-2 text-center" style="height: 100%;">
                            <div class="shape"><img src="assets/img/shapes/shape-college.png" alt="shape"></div>
                            <div class="service-icon">
                                <i class="fa fa-graduation-cap" style="font-size: 45px; color: var(--mlc-accent-red);"></i>
                            </div>
                            <div class="service-content">
                                <h3 class="title"><a href="contact.php">College (JSS1 - SS3)</a></h3>
                                <p>Secondary school preparing youth for WAEC, NECO, and UTME. Offers standard science/computer labs and day and boarding options under strict guidance.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Creche Extension -->
                    <div class="col-xl-3 col-lg-6 col-md-12">
                        <div class="service-item-2 text-center" style="height: 100%;">
                            <div class="shape"><img src="assets/img/shapes/shape-creche.png" alt="shape"></div>
                            <div class="service-icon">
                                <i class="fa fa-baby" style="font-size: 45px; color: var(--mlc-primary-emerald);"></i>
                            </div>
                            <div class="service-content">
                                <h3 class="title"><a href="contact.php">Creche Holiday Care</a></h3>
                                <p>Special holiday crèche support program running from July 27th to September 11th, 2026. A safe, nurturing, and fun environment for toddlers of working mothers.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ./ Our Sections / Offerings -->

        <!-- 4. Learning Pillars / Pedagogy (styled like index-3.html process-section) -->
        <section class="process-section overflow-hidden bg-white" id="pedagogy">
            <div class="bg-shape" data-background="assets/img/shapes/process-shape-1.png"></div>
            <div class="container container-2">
                <div class="heading-space align-items-end">
                    <div class="section-heading mb-0">
                        <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9" data-stagger="0.03">OUR PEDAGOGY</h4>
                        <h2 class="section-title title-2">Blended Curriculum <span>& Spiritual Growth</span> for exceptional results.</h2>
                    </div>
                    <div class="process-desc">
                        <p class="mb-0">Our methodology combines standard Western academic curricula with robust Islamic dawah values to foster character, academic excellence, and devotion.</p>
                    </div>
                </div>
                <div class="row gy-xl-0 gy-4 process-wrap">
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="process-item">
                            <div class="process-thumb" style="border-radius: 12px; overflow: hidden; height: 180px;"><img src="assets/img/mlc/outstanding-student-2.jpeg" alt="process" style="width:100%; height:100%; object-fit: cover;"></div>
                            <div class="process-content">
                                <h3 class="title"><span>01</span>. Academic Rigor</h3>
                                <p>Rigorous preparation for WAEC & NECO, led by experienced faculty in modern laboratories.</p>
                            </div>
                            <span class="number">01</span>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="process-item">
                            <div class="process-thumb" style="border-radius: 12px; overflow: hidden; height: 180px;"><img src="assets/img/mlc/outstanding-student-3.jpeg" alt="process" style="width:100%; height:100%; object-fit: cover;"></div>
                            <div class="process-content">
                                <h3 class="title"><span>02</span>. Islamic Values</h3>
                                <p>Integration of Quran memorization, Tajweed, Arabic language, and daily congregational prayers.</p>
                            </div>
                            <span class="number">02</span>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="process-item">
                            <div class="process-thumb" style="border-radius: 12px; overflow: hidden; height: 180px;"><img src="assets/img/mlc/cresent-school.jpg" alt="process" style="width:100%; height:100%; object-fit: cover;"></div>
                            <div class="process-content">
                                <h3 class="title"><span>03</span>. Modern Compound</h3>
                                <p>Secure compound inside the serene 1004 Estate, VI, equipped with interactive classrooms.</p>
                            </div>
                            <span class="number">03</span>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="process-item">
                            <div class="process-thumb" style="border-radius: 12px; overflow: hidden; height: 180px;"><img src="assets/img/mlc/cresent-school-group-picture.jpeg" alt="process" style="width:100%; height:100%; object-fit: cover;"></div>
                            <div class="process-content">
                                <h3 class="title"><span>04</span>. Boarding Facilities</h3>
                                <p>Spacious and separated day & boarding options under strict guidance and moral supervision.</p>
                            </div>
                            <span class="number">04</span>
                        </div>
                    </div>
                </div>
                <div class="process-text">
                    <h5 class="bottom-text">Enroll your child today to build their faith and future. <a href="contact.php">Start Admission Inquiry</a></h5>
                </div>
            </div>
        </section>
        <!-- ./ Learning Pillars Section -->

        <!-- 5. Odometer Statistics Section (styled like index-3.html counter-section-2) -->
        <section class="counter-section-2 pt-120 pb-120 tl-bg-color">
            <div class="container container-2">
                <div class="row fade-wrapper align-items-center">
                    <div class="col-lg-3 col-md-6 fade-top">
                        <div class="counter-item-2 text-center" style="background:#fff; padding: 30px; border-radius: 15px; box-shadow:0 8px 24px rgba(0,0,0,0.03);">
                            <h3 class="title" style="font-size: 56px; color: var(--mlc-primary-emerald);"><span class="odometer" data-count="100">0</span><span class="icon">%</span></h3>
                            <p style="margin-bottom: 0; font-weight: 500; font-size: 15px; color: var(--mlc-primary-forest);">WAEC & NECO Pass Rate</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 fade-top">
                        <div class="counter-item-2 text-center" style="background:#fff; padding: 30px; border-radius: 15px; box-shadow:0 8px 24px rgba(0,0,0,0.03);">
                            <h3 class="title no-comma" style="font-size: 56px; color: var(--mlc-lime-green);"><span class="odometer no-comma" data-count="1981">0</span></h3>
                            <p style="margin-bottom: 0; font-weight: 500; font-size: 15px; color: var(--mlc-primary-forest);">Founded In VI</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 fade-top">
                        <div class="counter-item-2 text-center" style="background:#fff; padding: 30px; border-radius: 15px; box-shadow:0 8px 24px rgba(0,0,0,0.03);">
                            <h3 class="title" style="font-size: 56px; color: var(--mlc-accent-red);"><span class="odometer" data-count="50">0</span><span class="icon">+</span></h3>
                            <p style="margin-bottom: 0; font-weight: 500; font-size: 15px; color: var(--mlc-primary-forest);">Teachers & Caretakers</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 fade-top">
                        <div class="counter-item-2 text-center" style="background:#fff; padding: 30px; border-radius: 15px; box-shadow:0 8px 24px rgba(0,0,0,0.03);">
                            <h3 class="title" style="font-size: 56px; color: var(--mlc-primary-emerald);"><span class="odometer" data-count="1200">0</span><span class="icon">+</span></h3>
                            <p style="margin-bottom: 0; font-weight: 500; font-size: 15px; color: var(--mlc-primary-forest);">Distinguished Alumni</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ./ Statistics Section -->

        <!-- 6. Student Showcase / Portfolio Tabs Section (styled like index-3.html project-section-2) -->
        <section class="project-section-2 pt-150 pb-150 overflow-hidden bg-white" id="achievements">
            <div class="container container-2">
                <div class="row align-items-center heading-space-2 mb-50">
                    <div class="col-lg-6 col-md-12">
                        <div class="section-heading mb-0">
                            <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9" data-stagger="0.03">OUTSTANDING RECORDS</h4>
                            <h2 class="section-title title-2">Celebrating Student <span>Academic & Quranic</span> Achievements.</h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mt-4 mt-lg-0">
                        <div class="project-tab-list">
                            <ul class="nav" id="myTab" role="tablist" style="justify-content: flex-end; gap: 10px;">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab" aria-controls="all" aria-selected="true">All Records</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="academics-tab" data-bs-toggle="tab" data-bs-target="#academics" type="button" role="tab" aria-controls="academics" aria-selected="false">Academic Honor</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="quran-tab" data-bs-toggle="tab" data-bs-target="#quran" type="button" role="tab" aria-controls="quran" aria-selected="false">Quran Memorization</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="tab-content" id="myTabContent">
                    <!-- Tab: All Records -->
                    <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                        <div class="row gy-4">
                            <div class="col-lg-4 col-md-6">
                                <div class="project-item-2" style="border-radius: 15px; overflow: hidden; border: 1px solid #eee; box-shadow:0 5px 15px rgba(0,0,0,0.02); height:100%;">
                                    <div class="project-img" style="height: 250px; overflow: hidden;"><img src="assets/img/mlc/cresent-school-excellence-hug.jpeg" alt="Academic Mentorship" style="width:100%; height:100%; object-fit: cover;"></div>
                                    <div class="project-content" style="padding: 20px;">
                                        <h3 class="title" style="font-size: 18px;"><a href="crescent-schools.php">Academic Mentorship & Excellence</a></h3>
                                        <span style="font-size: 13px; color: var(--mlc-primary-emerald);">Faculty & Student Mentorship</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="project-item-2" style="border-radius: 15px; overflow: hidden; border: 1px solid #eee; box-shadow:0 5px 15px rgba(0,0,0,0.02); height:100%;">
                                    <div class="project-img" style="height: 250px; overflow: hidden;"><img src="assets/img/mlc/outstanding-student-2.jpeg" alt="project" style="width:100%; height:100%; object-fit: cover;"></div>
                                    <div class="project-content" style="padding: 20px;">
                                        <h3 class="title" style="font-size: 18px;"><a href="crescent-schools.php">Maths & Science Olympiad Winners</a></h3>
                                        <span style="font-size: 13px; color: var(--mlc-primary-emerald);">Inter-School Competition Winners</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="project-item-2" style="border-radius: 15px; overflow: hidden; border: 1px solid #eee; box-shadow:0 5px 15px rgba(0,0,0,0.02); height:100%;">
                                    <div class="project-img" style="height: 250px; overflow: hidden;"><img src="assets/img/mlc/cresent-party.jpeg" alt="Annual Celebrations" style="width:100%; height:100%; object-fit: cover;"></div>
                                    <div class="project-content" style="padding: 20px;">
                                        <h3 class="title" style="font-size: 18px;"><a href="crescent-schools.php">Annual Crescent Celebrations</a></h3>
                                        <span style="font-size: 13px; color: var(--mlc-primary-emerald);">School Gathering & Events</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Tab: Academic Honor -->
                    <div class="tab-pane fade" id="academics" role="tabpanel" aria-labelledby="academics-tab">
                        <div class="row gy-4">
                            <div class="col-lg-4 col-md-6">
                                <div class="project-item-2" style="border-radius: 15px; overflow: hidden; border: 1px solid #eee; box-shadow:0 5px 15px rgba(0,0,0,0.02); height:100%;">
                                    <div class="project-img" style="height: 250px; overflow: hidden;"><img src="assets/img/mlc/outstanding-students.jpeg" alt="project" style="width:100%; height:100%; object-fit: cover;"></div>
                                    <div class="project-content" style="padding: 20px;">
                                        <h3 class="title" style="font-size: 18px;"><a href="crescent-schools.php">Academic Honor Roll</a></h3>
                                        <span style="font-size: 13px; color: var(--mlc-primary-emerald);">Annual Prize Giving Day</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="project-item-2" style="border-radius: 15px; overflow: hidden; border: 1px solid #eee; box-shadow:0 5px 15px rgba(0,0,0,0.02); height:100%;">
                                    <div class="project-img" style="height: 250px; overflow: hidden;"><img src="assets/img/mlc/outstanding-student-2.jpeg" alt="project" style="width:100%; height:100%; object-fit: cover;"></div>
                                    <div class="project-content" style="padding: 20px;">
                                        <h3 class="title" style="font-size: 18px;"><a href="crescent-schools.php">Maths & Science Olympiad Winners</a></h3>
                                        <span style="font-size: 13px; color: var(--mlc-primary-emerald);">Lagos Quiz Contest</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Tab: Quran Memorization -->
                    <div class="tab-pane fade" id="quran" role="tabpanel" aria-labelledby="quran-tab">
                        <div class="row gy-4">
                            <div class="col-lg-4 col-md-6">
                                <div class="project-item-2" style="border-radius: 15px; overflow: hidden; border: 1px solid #eee; box-shadow:0 5px 15px rgba(0,0,0,0.02); height:100%;">
                                    <div class="project-img" style="height: 250px; overflow: hidden;"><img src="assets/img/mlc/outstanding-student-3.jpeg" alt="project" style="width:100%; height:100%; object-fit: cover;"></div>
                                    <div class="project-content" style="padding: 20px;">
                                        <h3 class="title" style="font-size: 18px;"><a href="crescent-schools.php">Tajweed Recitation Laurels</a></h3>
                                        <span style="font-size: 13px; color: var(--mlc-primary-emerald);">Lagos Quranic Competition</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ./ Student Showcase Section -->

        <!-- 7. Admission Call to Action -->
        <section class="cta-one" id="admissions" style="background-color: var(--mlc-primary-forest); padding: 80px 0; position: relative;">
            <div class="container text-center" style="position: relative; z-index: 2;">
                <h2 style="color: #fff; font-size: 36px; font-weight: 500; margin-bottom: 20px;">Admissions into the 2026/2027 Session is Ongoing</h2>
                <p style="color: #eee; font-size: 16px; max-width: 800px; margin: 0 auto 40px auto; line-height: 28px;">
                    Give your children the spiritual, moral, and academic foundation they deserve. Reach out to our admission board today to schedule a tour of our secure Victoria Island compound and coordinate an entrance exam.
                </p>
                <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="tel:+2348100486627" class="btn-cta-crimson" style="padding: 15px 40px; font-size: 18px; text-decoration: none;">Call Admission Office <span class="icon"><i class="fa-solid fa-phone"></i></span></a>
                    <a href="contact.php" class="tl-primary-btn white-btn" style="padding: 15px 40px; border-radius: 100px; text-decoration: none;">Send Admission Query <span class="icon"><i class="fa-regular fa-paper-plane"></i></span></a>
                </div>
            </div>
        </section>
        <!-- ./ Admission Call to Action -->

<?php include 'includes/footer.php'; ?>

