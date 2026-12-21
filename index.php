<?php

include 'includes/db.php';
require_once 'includes/department_icons.php';

// Fetch doctors from database

$sql = "SELECT * FROM active_doctors ORDER BY id ASC LIMIT 6";

$result = mysqli_query($conn, $sql);

// Count total doctors

$count_query = "SELECT COUNT(*) AS total FROM active_doctors";

$count_result = mysqli_query($conn, $count_query);

$count_data = mysqli_fetch_assoc($count_result);

$total_doctors = $count_data['total'];

// Count departments

$department_query = "SELECT COUNT(*) AS total FROM departments WHERE is_active = 1";

$department_result = mysqli_query($conn, $department_query);

$department_data = mysqli_fetch_assoc($department_result);

$total_departments = $department_data['total'];

include 'includes/header.php';

?>

<style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #ffffff;
        color: #526473;
    }

    .home-section {
        padding: 70px 6%;
    }

    .section-heading {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-heading h2 {
        font-size: 34px;
        color: #102b3f;
        margin-bottom: 12px;
    }

    .section-heading p {
        color: #526473;
        font-size: 16px;
        line-height: 1.7;
    }

    .home-btn {
        display: inline-block;
        background-color: #087e8b;
        color: white;
        text-decoration: none;
        padding: 13px 24px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .home-btn:hover {
        background-color: #05616b;
    }


    /* 1. Hero Section */

    .hero {
        min-height: clamp(540px, 46vw, 660px);
        display: flex;
        align-items: center;
        padding: 64px 6%;

        background:
            linear-gradient(
                to right,
                rgba(244, 250, 251, 0.97) 0%,
                rgba(232, 245, 247, 0.93) 40%,
                rgba(232, 245, 247, 0.25) 66%,
                rgba(16, 43, 63, 0.08) 100%
            ),
            url('assets/hero-hospital.jpg');

        background-size: cover;
        background-position: center, 72% 20%;
        background-repeat: no-repeat;
    }

    .hero-content {
        max-width: 600px;
    }

    .hero-brand-badge {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid #d2e6ea;
        border-radius: 12px;
        padding: 8px 16px 8px 10px;
        margin-bottom: 22px;
        box-shadow: 0 8px 24px rgba(16, 43, 63, 0.08);
    }

    .hero-brand-badge img {
        display: block;
        height: 46px;
        width: auto;
        object-fit: contain;
    }

    .hero-brand-divider {
        width: 1px;
        height: 30px;
        background-color: #d2e6ea;
    }

    .hero-brand-meta {
        display: flex;
        flex-direction: column;
        line-height: 1.3;
    }

    .hero-brand-meta strong {
        color: #102b3f;
        font-size: 13px;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .hero-brand-meta small {
        color: #087e8b;
        font-size: 12px;
        font-weight: 600;
    }

    .hero-content span.hero-eyebrow {
        display: block;
        color: #087e8b;
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .hero-content h1 {
        font-size: clamp(38px, 4.2vw, 56px);
        color: #102b3f;
        line-height: 1.15;
        margin: 12px 0 18px;
    }

    .hero-content p {
        font-size: 17px;
        color: #415666;
        line-height: 1.75;
        margin-bottom: 28px;
    }

    .hero-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    .hero-highlights {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid rgba(8, 126, 139, 0.18);
    }

    .hero-highlight {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #102b3f;
        font-size: 13px;
        font-weight: 600;
    }

    .hero-highlight-dot {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background-color: #087e8b;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .outline-btn {
        display: inline-block;
        border: 2px solid #087e8b;
        background: rgba(255, 255, 255, 0.72);
        color: #087e8b;
        padding: 11px 24px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 600;
        transition: 0.3s;
    }

    .outline-btn:hover {
        background-color: #087e8b;
        color: white;
    }


    /* 2. Hospital Statistics */

    .statistics {
        background-color: #087e8b;
        color: white;
        padding: 40px 6%;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        text-align: center;
    }

    .stat-box h2 {
        font-size: 36px;
        margin-bottom: 10px;
    }

    .stat-box p {
        font-size: 16px;
    }


    /* 3. About Section */

    .home-about {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    .about-image {
        position: relative;
        width: 50%;
    }

    .about-image img.about-main-photo {
        display: block;
        width: 100%;
        height: clamp(320px, 34vw, 450px);
        object-fit: cover;
        object-position: center top;
        border-radius: 16px;
        box-shadow: 0 16px 38px rgba(16, 43, 63, 0.14);
    }

    .about-logo-card {
        position: absolute;
        left: 18px;
        bottom: 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid #d8e9ec;
        border-radius: 12px;
        padding: 10px 14px;
        box-shadow: 0 10px 26px rgba(16, 43, 63, 0.18);
    }

    .about-logo-card img {
        display: block;
        height: 40px;
        width: auto;
        object-fit: contain;
    }

    .about-logo-card div {
        line-height: 1.3;
    }

    .about-logo-card strong {
        display: block;
        color: #102b3f;
        font-size: 13px;
    }

    .about-logo-card small {
        color: #087e8b;
        font-size: 12px;
        font-weight: 600;
    }

    .about-content {
        width: 50%;
    }

    .about-content span {
        color: #087e8b;
        font-weight: bold;
    }

    .about-content h2 {
        font-size: 36px;
        color: #102b3f;
        margin: 15px 0;
    }

    .about-content p {
        color: #526473;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .about-content ul {
        list-style: none;
        margin-bottom: 25px;
    }

    .about-content li {
        margin-bottom: 12px;
        color: #526473;
    }


    /* 4. Medical Services */

    .services {
        background-color: #F4FAFB;
    }

    .service-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .service-card {
        background-color: white;
        padding: 30px;
        border-radius: 8px;
        border: 1px solid #D8E9EC;
        transition: 0.3s;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(16, 43, 63, 0.08);
    }

    .service-card:hover .service-icon {
        background-color: #087e8b;
        color: #ffffff;
        border-color: #087e8b;
        transform: scale(1.05);
    }

    .service-icon {
        width: 58px;
        height: 58px;
        border-radius: 14px;
        background: #e8f5f7;
        border: 1px solid #cbe5e9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #087e8b;
        margin-bottom: 18px;
        transition: background-color 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
    }

    .service-card h3 {
        color: #102b3f;
        margin-bottom: 12px;
    }

    .service-card p {
        color: #526473;
        line-height: 1.7;
    }

    /* 4b. Hospital Facilities Showcase */

    .facilities-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .facility-tile {
        background-color: #ffffff;
        border: 1px solid #d8e9ec;
        border-radius: 12px;
        overflow: hidden;
        transition: 0.3s;
    }

    .facility-tile:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 24px rgba(16, 43, 63, 0.12);
    }

    .facility-tile img {
        display: block;
        width: 100%;
        height: 205px;
        object-fit: cover;
    }

    .facility-tile-body {
        padding: 18px 20px;
    }

    .facility-tile-body h3 {
        color: #102b3f;
        font-size: 18px;
        margin-bottom: 8px;
    }

    .facility-tile-body p {
        color: #526473;
        font-size: 14px;
        line-height: 1.65;
    }


    /* 5. Doctors Section */

    .doctor-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .doctor-card {
        border: 1px solid #D8E9EC;
        border-radius: 10px;
        overflow: hidden;
        background-color: white;
        transition: 0.3s;
    }

    .doctor-card:hover {
        box-shadow: 0 5px 20px rgba(16, 43, 63, 0.1);
        transform: translateY(-5px);
    }

    .doctor-card img {
        width: 100%;
        height: 280px;
        object-fit: cover;
        object-position: top;
    }

    .doctor-details {
        padding: 25px;
    }

    .doctor-details h3 {
        color: #102b3f;
        font-size: 23px;
        margin-bottom: 8px;
    }

    .doctor-specialization {
        color: #087e8b;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .doctor-details p {
        line-height: 1.7;
        margin-bottom: 8px;
    }

    .doctor-details .home-btn {
        display: block;
        text-align: center;
        margin-top: 20px;
    }

    .view-doctors {
        text-align: center;
        margin-top: 35px;
    }


    /* 6. Why Choose Us */

    .why-choose {
        background-color: #F4FAFB;
    }

    .choose-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
    }

    .choose-card {
        background-color: white;
        padding: 30px 20px;
        text-align: center;
        border-radius: 8px;
        border: 1px solid #d8e9ec;
    }

    .choose-card span {
        display: block;
        font-size: 38px;
        color: #087e8b;
        margin-bottom: 20px;
    }

    .choose-card h3 {
        color: #102b3f;
        margin-bottom: 15px;
    }

    .choose-card p {
        color: #526473;
        line-height: 1.7;
    }


    /* 7. Appointment Process */

    .process-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .process-card {
        text-align: center;
        padding: 25px;
    }

    .step-number {
        width: 65px;
        height: 65px;
        background-color: #087e8b;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        margin: 0 auto 20px;
    }

    .process-card h3 {
        color: #102b3f;
        margin-bottom: 12px;
    }

    .process-card p {
        color: #526473;
        line-height: 1.7;
    }


    /* 8. Testimonials */

    .testimonials {
        background-color: #F4FAFB;
    }

    .testimonial-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .testimonial-card {
        background-color: white;
        padding: 30px;
        border-radius: 8px;
        border: 1px solid #D8E9EC;
    }

    .stars {
        color: #f4b400;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .testimonial-card p {
        color: #526473;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .testimonial-card h3 {
        color: #102b3f;
        margin-bottom: 5px;
    }

    .testimonial-card small {
        color: #087e8b;
    }


    /* 9. Appointment Banner */

    .appointment-banner {
        background:
            linear-gradient(
                105deg,
                rgba(5, 97, 107, 0.94) 0%,
                rgba(8, 126, 139, 0.88) 55%,
                rgba(16, 43, 63, 0.86) 100%
            ),
            url('assets/about-hero.jpg');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 60px 6%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 30px;
    }

    .appointment-banner h2 {
        font-size: 32px;
        margin-bottom: 15px;
    }

    .appointment-banner p {
        line-height: 1.7;
    }

    .banner-btn {
        display: inline-block;
        background-color: white;
        color: #087e8b;
        text-decoration: none;
        padding: 15px 25px;
        border-radius: 5px;
        font-weight: bold;
        white-space: nowrap;
        transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease;
    }

    .banner-btn:hover {
        background-color: #05616b;
        color: white;
        transform: translateY(-2px);
    }


    /* Responsive Design */

    @media (max-width: 900px) {

        .service-container,
        .facilities-grid,
        .doctor-container,
        .choose-container,
        .testimonial-container,
        .statistics {
            grid-template-columns: repeat(2, 1fr);
        }

        .home-about {
            flex-direction: column;
        }

        .about-image,
        .about-content {
            width: 100%;
        }

        .hero-content h1 {
            font-size: 40px;
        }

        .hero {
            min-height: 520px;
            background-position: center, 76% 20%;
        }
    }

    @media (max-width: 600px) {

        .home-section {
            padding: 45px 5%;
        }

        .service-container,
        .facilities-grid,
        .doctor-container,
        .choose-container,
        .process-container,
        .testimonial-container {
            grid-template-columns: 1fr;
        }

        .hero-content h1 {
            font-size: 32px;
        }

        .hero {
            min-height: 620px;
            align-items: flex-start;
            padding: 44px 5%;
            background-image:
                linear-gradient(
                    to bottom,
                    rgba(244, 250, 251, 0.98) 0%,
                    rgba(232, 245, 247, 0.94) 56%,
                    rgba(232, 245, 247, 0.18) 100%
                ),
                url('assets/hero-hospital.jpg');
            background-size: cover, cover;
            background-position: center, 72% bottom;
            background-repeat: no-repeat;
        }

        .hero-content {
            max-width: 100%;
        }

        .hero-brand-badge {
            flex-wrap: wrap;
            gap: 10px;
        }

        .hero-brand-divider {
            display: none;
        }

        .about-image img.about-main-photo {
            height: clamp(260px, 75vw, 360px);
        }

        .about-logo-card {
            left: 12px;
            bottom: 12px;
            padding: 8px 10px;
        }

        .section-heading h2 {
            font-size: 28px;
        }

        .appointment-banner {
            flex-direction: column;
            text-align: center;
        }

    }

</style>


<!-- 1. Hero Section -->

<section class="hero">

    <div class="hero-content">

        <div class="hero-brand-badge">
            <img src="<?php echo $hospital_logo; ?>" alt="<?php echo $hospital_name; ?>">
            <span class="hero-brand-divider" aria-hidden="true"></span>
            <div class="hero-brand-meta">
                <strong>Hospital Management System</strong>
                <small><?php echo htmlspecialchars($hospital['opening_hours']); ?> &middot; Emergency <?php echo htmlspecialchars($hospital['emergency_phone']); ?></small>
            </div>
        </div>

        <span class="hero-eyebrow">WELCOME TO <?php echo $hospital_name; ?></span>

        <h1>Quality Healthcare for a Better Life</h1>

        <p>
            Experience compassionate healthcare with
            experienced doctors, modern medical facilities
            and convenient online appointment booking.
        </p>

        <div class="hero-buttons">

            <a href="/hospital/pages/appointment.php" class="home-btn">
                Book Appointment
            </a>

            <a href="/hospital/pages/doctor.php" class="outline-btn">
                Find a Doctor
            </a>

        </div>

        <div class="hero-highlights">
            <div class="hero-highlight">
                <span class="hero-highlight-dot">&#10003;</span>
                Verified Specialists
            </div>
            <div class="hero-highlight">
                <span class="hero-highlight-dot">&#10003;</span>
                Digital Appointment Slips
            </div>
            <div class="hero-highlight">
                <span class="hero-highlight-dot">&#10003;</span>
                Live Status Tracking
            </div>
        </div>

    </div>

</section>


<!-- 2. Hospital Statistics -->

<section class="statistics">

    <div class="stat-box">
        <h2><?php echo $total_doctors; ?></h2>
        <p>Expert Doctors</p>
    </div>

    <div class="stat-box">
        <h2><?php echo $total_departments; ?></h2>
        <p>Medical Departments</p>
    </div>

    <div class="stat-box">
        <h2>24/7</h2>
        <p>Healthcare Support</p>
    </div>

    <div class="stat-box">
        <h2>Online</h2>
        <p>Appointment Booking</p>
    </div>

</section>


<!-- 3. About Hospital -->

<section class="home-section home-about">

    <div class="about-image">

        <img src="assets/about-hospital-team.jpg"
             class="about-main-photo"
             alt="Experienced <?php echo $hospital_name; ?> medical team">

        <div class="about-logo-card">
            <img src="<?php echo $hospital_logo; ?>" alt="">
            <div>
                <strong><?php echo $hospital_name; ?></strong>
                <small><?php echo htmlspecialchars($hospital['opening_hours']); ?></small>
            </div>
        </div>

    </div>

    <div class="about-content">

        <span>ABOUT OUR HOSPITAL</span>

        <h2>Committed to Your Health and Well-being</h2>

        <p>
            <?php echo $hospital_name; ?> is dedicated to providing
            quality medical care through experienced
            healthcare professionals and modern
            medical technology.
        </p>

        <p>
            Our mission is to make healthcare accessible,
            affordable and convenient for every patient.
        </p>

        <ul>
            <li>&#10003; Experienced Medical Professionals</li>
            <li>&#10003; Modern Medical Equipment</li>
            <li>&#10003; Patient-Centered Healthcare</li>
            <li>&#10003; Easy Online Appointment Booking</li>
        </ul>

        <a href="/hospital/pages/about.php" class="home-btn">
            Know More
        </a>

    </div>

</section>


<!-- 4. Medical Services -->

<section class="home-section services">

    <div class="section-heading">

        <h2>Our Medical Services</h2>

        <p>
            Comprehensive healthcare services for
            you and your family.
        </p>

    </div>

    <div class="service-container">

        <?php foreach ($departments as $department) { ?>
            <div class="service-card">
                <div class="service-icon"><?php echo hospital_department_icon($department['name']); ?></div>
                <h3><?php echo htmlspecialchars($department['name']); ?></h3>
                <p><?php echo htmlspecialchars($department['description']); ?></p>
                
            </div>
        <?php } ?>

    </div>

</section>


<!-- 4b. Inside Our Hospital -->

<section class="home-section">

    <div class="section-heading">

        <h2>Inside <?php echo $hospital_name; ?></h2>

        <p>
            Modern infrastructure designed for safe treatment and patient comfort.
        </p>

    </div>

    <div class="facilities-grid">

        <div class="facility-tile">
            <img src="assets/about-hero.jpg" alt="<?php echo $hospital_name; ?> campus exterior" loading="lazy">
            <div class="facility-tile-body">
                <h3>Modern Campus</h3>
                <p>Accessible multispecialty hospital facility with emergency entrance and parking.</p>
            </div>
        </div>

        <div class="facility-tile">
            <img src="assets/hospital-interior.jpg" alt="Hospital reception and patient lounge" loading="lazy">
            <div class="facility-tile-body">
                <h3>Reception &amp; Lounge</h3>
                <p>Welcoming front desk and calm waiting atrium for patients and families.</p>
            </div>
        </div>

        <div class="facility-tile">
            <img src="assets/facility-ot.jpg" alt="Modern surgical operation theatre" loading="lazy">
            <div class="facility-tile-body">
                <h3>Operation Theatres</h3>
                <p>Sterile, modern surgical suites equipped with digital monitoring systems.</p>
            </div>
        </div>

        <div class="facility-tile">
            <img src="assets/appointment-hero.jpg" alt="Doctor consulting with patient using a tablet" loading="lazy">
            <div class="facility-tile-body">
                <h3>Digital Consultations</h3>
                <p>Streamlined doctor scheduling, online requests and printable visit slips.</p>
            </div>
        </div>

    </div>

</section>


<!-- 5. Doctors Section - Dynamic Database Data -->

<section class="home-section services">

    <div class="section-heading">

        <h2>Meet Our Expert Doctors</h2>

        <p>
            Consult our experienced and qualified
            medical professionals.
        </p>

    </div>

    <div class="doctor-container">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($doctor = mysqli_fetch_assoc($result)) { ?>

                <div class="doctor-card">

                    <img
                        src="assets/<?php echo htmlspecialchars($doctor['image']); ?>"
                        alt="<?php echo htmlspecialchars($doctor['name']); ?>"
                        loading="lazy"
                        onerror="this.src='assets/doctor-placeholder.svg';"
                    >

                    <div class="doctor-details">

                        <h3>
                            <?php echo htmlspecialchars($doctor['name']); ?>
                        </h3>

                        <p class="doctor-specialization">

                            <?php echo htmlspecialchars($doctor['specialization']); ?>

                        </p>

                        <p>
                            <strong>Qualification:</strong>

                            <?php echo htmlspecialchars($doctor['qualification']); ?>
                        </p>

                        <p>
                            <strong>Experience:</strong>

                            <?php echo $doctor['experience']; ?> Years
                        </p>

                        <p>
                            <strong>Consultation Fee:</strong>

                            &#8377;<?php echo number_format($doctor['fees'], 0); ?>
                        </p>

                        <p>
                            <strong>Available:</strong>

                            <?php echo htmlspecialchars($doctor['availability']); ?>
                        </p>

                        <a
                            href="/hospital/pages/appointment.php?doctor_id=<?php echo (int) $doctor['id']; ?>"
                            class="home-btn"
                        >
                            Book Appointment
                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No doctors available at the moment.</p>

        <?php } ?>

    </div>

    <div class="view-doctors">

        <a href="/hospital/pages/doctor.php" class="home-btn">
            View All Doctors
        </a>

    </div>

</section>


<!-- 6. Why Choose Us -->

<section class="home-section">

    <div class="section-heading">

        <h2>Why Choose <?php echo $hospital_name; ?>?</h2>

        <p>
            Your health and comfort are our highest priorities.
        </p>

    </div>

    <div class="choose-container">

        <div class="choose-card">

            <span>&#10003;</span>

            <h3>Expert Doctors</h3>

            <p>
                Qualified and experienced doctors
                across multiple medical departments.
            </p>

        </div>

        <div class="choose-card">

            <span>&#9881;</span>

            <h3>Modern Technology</h3>

            <p>
                Advanced medical equipment for
                diagnosis and treatment.
            </p>

        </div>

        <div class="choose-card">

            <span>&#8377;</span>

            <h3>Affordable Care</h3>

            <p>
                Quality healthcare services with
                transparent consultation fees.
            </p>

        </div>

        <div class="choose-card">

            <span>&#9200;</span>

            <h3>Easy Appointments</h3>

            <p>
                Convenient online appointment booking
                without unnecessary waiting.
            </p>

        </div>

    </div>

</section>
  

<!-- 7. Appointment Process -->

<section class="home-section services">

    <div class="section-heading">

        <h2>How to Book an Appointment</h2>

        <p>
            Book your doctor appointment in three simple steps.
        </p>

    </div>

    <div class="process-container">

        <div class="process-card">

            <div class="step-number">01</div>

            <h3>Choose a Doctor</h3>

            <p>
                Browse available doctors and select
                the specialist you need.
            </p>

        </div>

        <div class="process-card">

            <div class="step-number">02</div>

            <h3>Select Date and Time</h3>

            <p>
                Choose your preferred appointment
                date and available time.
            </p>

        </div>

        <div class="process-card">

            <div class="step-number">03</div>

            <h3>Submit Appointment</h3>

            <p>
                Enter your details, submit your request
                and check the confirmation status online.
            </p>

        </div>

    </div>

</section>


<!-- 8. Patient Testimonials -->

<section class="home-section">

    <div class="section-heading">

        <h2>What Our Patients Say</h2>

        <p>Sample patient testimonials for demonstration.</p>

    </div>

    <div class="testimonial-container">

        <div class="testimonial-card">

            <div class="stars">
                &#9733;&#9733;&#9733;&#9733;&#9733;
            </div>

            <p>
                "The appointment booking process was very
                simple. The doctor explained everything
                clearly and the staff were helpful."
            </p>

            <h3>Rahul Das</h3>

            <small>Sample Patient</small>

        </div>

        <div class="testimonial-card">

            <div class="stars">
                &#9733;&#9733;&#9733;&#9733;&#9733;
            </div>

            <p>
                "A clean hospital with professional doctors
                and excellent medical facilities.
                I had a very positive experience."
            </p>

            <h3>Priya Sharma</h3>

            <small>Sample Patient</small>

        </div>

        <div class="testimonial-card">

            <div class="stars">
                &#9733;&#9733;&#9733;&#9733;&#9733;
            </div>

            <p>
                "Booking an appointment online saved
                my time. The consultation process
                was smooth and convenient."
            </p>

            <h3>Arjun Roy</h3>

            <small>Sample Patient</small>

        </div>

    </div>

</section>


<!-- 9. Appointment Banner -->

<section class="appointment-banner">

    <div>

        <h2>Take the First Step Towards Better Health</h2>

        <p>
            Book an appointment with our medical specialists
            and receive the care you deserve.
        </p>

    </div>

    <a href="/hospital/pages/appointment.php" class="banner-btn">
        Book Appointment Now
    </a>

</section>


<?php

include 'includes/footer.php';

?>
