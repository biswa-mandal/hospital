<?php

require_once '../includes/auth.php';
hospital_require_login();

require_once '../includes/db.php';

// Fetch total doctors from database

$sql = "SELECT COUNT(*) AS total FROM active_doctors";

$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_assoc($result);

$total_doctors = $data['total'];


// Fetch total specializations from database

$sql2 = "SELECT COUNT(*) AS total FROM departments WHERE is_active = 1";

$result2 = mysqli_query($conn, $sql2);

$data2 = mysqli_fetch_assoc($result2);

$total_departments = $data2['total'];


include '../includes/header.php';

?>

<style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: white;
        color: #526473;
    }

    .about-section {
        padding: 70px 6%;
    }

    .section-heading {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-heading h2 {
        font-size: 35px;
        color: #102b3f;
        margin-bottom: 15px;
    }

    .section-heading p {
        font-size: 16px;
        color: #526473;
        line-height: 1.7;
    }

    .about-btn {
        display: inline-block;
        background-color: #087e8b;
        color: white;
        text-decoration: none;
        padding: 13px 25px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .about-btn:hover {
        background-color: #05616b;
    }


    /* 1. Hero Section */

    .about-hero {
        min-height: 360px;

        background:
            linear-gradient(
                rgba(16, 43, 63, 0.72),
                rgba(8, 126, 139, 0.58)
            ),
            url('../assets/about-hero.jpg');

        background-size: cover;
        background-position: center;

        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: white;
        padding: 50px 6%;
    }

    .about-hero h1 {
        font-size: 50px;
        margin-bottom: 20px;
    }

    .about-hero p {
        font-size: 18px;
        line-height: 1.7;
    }

    /* 2. Our Story */

    .story-container {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    .story-image {
        width: 50%;
    }

    .story-image img {
        width: 100%;
        height: 420px;
        object-fit: cover;
        border-radius: 10px;
    }

    .story-content {
        width: 50%;
    }

    .small-heading {
        color: #087e8b;
        font-size: 15px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .story-content h2 {
        font-size: 36px;
        color: #102b3f;
        margin: 15px 0 20px;
    }

    .story-content p {
        color: #526473;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .story-content ul {
        list-style: none;
        margin-bottom: 25px;
    }

    .story-content li {
        margin-bottom: 12px;
        color: #526473;
    }


    /* 3. Mission, Vision and Values */

    .mission-section {
        background-color: #F4FAFB;
    }

    .mission-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .mission-card {
        background-color: white;
        padding: 35px 25px;
        text-align: center;
        border-radius: 10px;
        border: 1px solid #D8E9EC;
        transition: 0.3s;
    }

    .mission-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(16, 43, 63, 0.1);
    }

    .mission-icon {
        width: 75px;
        height: 75px;
        background-color: #e8f5f7;
        color: #087e8b;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        margin: 0 auto 25px;
    }

    .mission-card h3 {
        color: #102b3f;
        font-size: 24px;
        margin-bottom: 15px;
    }

    .mission-card p {
        color: #526473;
        line-height: 1.8;
    }


    /* 4. Hospital Statistics */

    .statistics {
        background-color: #087e8b;
        color: white;
        padding: 50px 6%;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        text-align: center;
    }

    .stat-box h2 {
        font-size: 42px;
        margin-bottom: 12px;
    }

    .stat-box p {
        font-size: 16px;
    }


    /* 5. Medical Facilities */

    .facility-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .facility-card {
        border: 1px solid #D8E9EC;
        border-radius: 10px;
        overflow: hidden;
        background-color: white;
        transition: 0.3s;
    }

    .facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(16, 43, 63, 0.1);
    }

    .facility-card img {
        width: 100%;
        height: 230px;
        object-fit: cover;
        display: block;
    }

    .facility-content {
        padding: 25px;
    }

    .facility-content h3 {
        color: #102b3f;
        font-size: 22px;
        margin-bottom: 12px;
    }

    .facility-content p {
        color: #526473;
        line-height: 1.7;
        font-size: 15px;
    }


    /* 6. Why Choose Us */

    .why-section {
        background-color: #F4FAFB;
    }

    .why-container {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    .why-image {
        width: 50%;
    }

    .why-image img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 10px;
    }

    .why-content {
        width: 50%;
    }

    .why-content h2 {
        color: #102b3f;
        font-size: 35px;
        margin: 15px 0 25px;
    }

    .why-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 25px;
    }

    .why-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 50%;
        background-color: #087e8b;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .why-item h3 {
        color: #102b3f;
        font-size: 19px;
        margin-bottom: 8px;
    }

    .why-item p {
        color: #526473;
        font-size: 15px;
        line-height: 1.7;
    }


    /* 7. Our Commitment */

    .commitment-container {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    .commitment-content {
        width: 50%;
    }

    .commitment-content h2 {
        font-size: 35px;
        color: #102b3f;
        margin: 15px 0 20px;
    }

    .commitment-content p {
        color: #526473;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .commitment-content ul {
        list-style: none;
    }

    .commitment-content li {
        color: #526473;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .commitment-image {
        width: 50%;
    }

    .commitment-image img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        border-radius: 10px;
    }


    /* 8. Appointment Banner */

    .appointment-banner {
        background:
            linear-gradient(
                105deg,
                rgba(5, 97, 107, 0.94) 0%,
                rgba(8, 126, 139, 0.88) 55%,
                rgba(16, 43, 63, 0.86) 100%
            ),
            url('../assets/about-hero.jpg');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 55px 6%;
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
        font-size: 16px;
        line-height: 1.7;
    }

    .banner-btn {
        background-color: white;
        color: #087e8b;
        padding: 15px 25px;
        text-decoration: none;
        font-weight: bold;
        border-radius: 5px;
        white-space: nowrap;
    }

    .banner-btn:hover {
        background-color: #e8f5f7;
    }


    /* Responsive Design */

    @media (max-width: 900px) {

        .story-container,
        .why-container,
        .commitment-container {
            flex-direction: column;
        }

        .story-image,
        .story-content,
        .why-image,
        .why-content,
        .commitment-image,
        .commitment-content {
            width: 100%;
        }

        .mission-container,
        .facility-container,
        .statistics {
            grid-template-columns: repeat(2, 1fr);
        }

        .appointment-banner {
            flex-direction: column;
            text-align: center;
        }
    }

    @media (max-width: 600px) {

        .about-section {
            padding: 45px 5%;
        }

        .mission-container,
        .facility-container {
            grid-template-columns: 1fr;
        }

        .about-hero h1 {
            font-size: 34px;
        }

        .section-heading h2,
        .story-content h2,
        .why-content h2,
        .commitment-content h2 {
            font-size: 28px;
        }

        .story-image img,
        .why-image img,
        .commitment-image img {
            height: 280px;
        }

        .stat-box h2 {
            font-size: 30px;
        }

        .appointment-banner h2 {
            font-size: 26px;
        }
    }

</style>


<!-- 1. Hero Section -->

<section class="about-hero">

    <div>

        <h1>About <?php echo $hospital_name; ?></h1>

        <p>
            Compassionate Care, Advanced Treatment
            and a Healthier Tomorrow.
        </p>
 

    </div>

</section>


<!-- 2. Our Story -->

<section class="about-section">

    <div class="story-container">

        <div class="story-image">

            <img src="../assets/hospital-interior.jpg"
                 alt="<?php echo $hospital_name; ?> modern atrium and reception">

        </div>

        <div class="story-content">

            <span class="small-heading">
                WHO WE ARE
            </span>

            <h2>Dedicated to Better Healthcare</h2>

            <p>
                <?php echo $hospital_name; ?> is committed to providing
                compassionate and accessible healthcare
                services to individuals and families.
            </p>

            <p>
                With experienced medical professionals,
                modern facilities and a patient-centered
                approach, we aim to create a comfortable
                and supportive healthcare environment.
            </p>

            <p>
                Our online appointment booking system
                makes it easier for patients to connect
                with medical specialists.
            </p>

            <ul>
                <li>&#10003; Qualified Medical Professionals</li>
                <li>&#10003; Modern Healthcare Facilities</li>
                <li>&#10003; Patient-Centered Treatment</li>
                <li>&#10003; Convenient Online Appointments</li>
            </ul>

            <a href="/hospital/pages/doctor.php" class="about-btn">
                Meet Our Doctors
            </a>

        </div>

    </div>

</section>


<!-- 3. Mission, Vision and Values -->

<section class="about-section mission-section">

    <div class="section-heading">

        <h2>Our Mission, Vision & Values</h2>

        <p>
            The principles that guide our healthcare services.
        </p>

    </div>

    <div class="mission-container">

        <div class="mission-card">

            <div class="mission-icon">&#9678;</div>

            <h3>Our Mission</h3>

            <p>
                To provide accessible, affordable and
                quality healthcare services while ensuring
                patient comfort, dignity and satisfaction.
            </p>

        </div>

        <div class="mission-card">

            <div class="mission-icon">&#9673;</div>

            <h3>Our Vision</h3>

            <p>
                To become a trusted healthcare institution
                recognized for medical excellence,
                innovation and compassionate patient care.
            </p>

        </div>

        <div class="mission-card">

            <div class="mission-icon">&#9825;</div>

            <h3>Our Values</h3>

            <p>
                We believe in compassion, integrity,
                teamwork, professionalism and respect
                for every individual.
            </p>

        </div>

    </div>

</section>


<!-- 4. Hospital Statistics -->

<section class="statistics">

    <div class="stat-box">

        <h2><?php echo $total_doctors; ?></h2>

        <p>Medical Specialists</p>

    </div>

    <div class="stat-box">

        <h2><?php echo $total_departments; ?></h2>

        <p>Medical Specializations</p>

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


<!-- 5. Medical Facilities -->

<section class="about-section">

    <div class="section-heading">

        <h2>Our Medical Facilities</h2>

        <p>
            Modern facilities designed to support
            quality healthcare and patient comfort.
        </p>

    </div>

    <div class="facility-container">

        <div class="facility-card">

            <img src="https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&amp;fit=crop&amp;w=1200&amp;q=80"
                 alt="Medical Laboratory">

            <div class="facility-content">

                <h3>Advanced Laboratory</h3>

                <p>
                    Modern laboratory facilities for
                    medical testing, analysis and diagnosis.
                </p>

            </div>

        </div>


        <div class="facility-card">

            <img src="../assets/facility-ot.jpg"
                 alt="Operation Theatre"
                 loading="lazy">

            <div class="facility-content">

                <h3>Operation Theatre</h3>

                <p>
                    Equipped surgical facilities designed
                    to support safe medical procedures.
                </p>

            </div>

        </div>


        <div class="facility-card">

            <img src="https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&amp;fit=crop&amp;w=1200&amp;q=80"
                 alt="Patient Room">

            <div class="facility-content">

                <h3>Comfortable Patient Rooms</h3>

                <p>
                    Clean and comfortable patient rooms
                    designed to support rest and recovery.
                </p>

            </div>

        </div>


        <div class="facility-card">

            <img src="https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&amp;fit=crop&amp;w=1200&amp;q=80"
                 alt="Emergency Department">

            <div class="facility-content">

                <h3>Emergency Department</h3>

                <p>
                    Dedicated medical facilities for
                    patients requiring urgent attention.
                </p>

            </div>

        </div>


        <div class="facility-card">

            <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&amp;fit=crop&amp;w=1200&amp;q=80"
                 alt="Hospital Pharmacy">

            <div class="facility-content">

                <h3>Hospital Pharmacy</h3>

                <p>
                    Convenient access to prescribed
                    medicines and essential medical supplies.
                </p>

            </div>

        </div>


        <div class="facility-card">

            <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&amp;fit=crop&amp;w=1200&amp;q=80"
                 alt="Diagnostic Centre">

            <div class="facility-content">

                <h3>Diagnostic Centre</h3>

                <p>
                    Medical imaging and diagnostic
                    facilities to assist healthcare professionals.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- 6. Why Choose Us -->

<section class="about-section why-section">

    <div class="why-container">

        <div class="why-image">

            <img src="../assets/about-hospital-team.jpg"
                 alt="<?php echo $hospital_name; ?> Medical Team"
                 loading="lazy"
                 style="object-position: center top;">

        </div>

        <div class="why-content">

            <span class="small-heading">
                WHY <?php echo $hospital_name; ?>
            </span>

            <h2>Why Choose Our Hospital?</h2>


            <div class="why-item">

                <div class="why-icon">&#10003;</div>

                <div>

                    <h3>Experienced Doctors</h3>

                    <p>
                        Qualified medical specialists
                        across multiple healthcare departments.
                    </p>

                </div>

            </div>


            <div class="why-item">

                <div class="why-icon">&#9881;</div>

                <div>

                    <h3>Modern Medical Technology</h3>

                    <p>
                        Medical equipment and facilities
                        to support diagnosis and treatment.
                    </p>

                </div>

            </div>


            <div class="why-item">

                <div class="why-icon">&#8377;</div>

                <div>

                    <h3>Transparent Consultation Fees</h3>

                    <p>
                        View doctor consultation fees
                        before booking your appointment.
                    </p>

                </div>

            </div>


            <div class="why-item">

                <div class="why-icon">&#9200;</div>

                <div>

                    <h3>Easy Online Appointment</h3>

                    <p>
                        Book your preferred doctor
                        conveniently through our website.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- 7. Our Commitment -->

<section class="about-section">

    <div class="commitment-container">

        <div class="commitment-content">

            <span class="small-heading">
                OUR COMMITMENT
            </span>

            <h2>Your Health Is Our Responsibility</h2>

            <p>
                At <?php echo $hospital_name; ?>, we believe that
                every patient deserves respectful,
                compassionate and personalized medical care.
            </p>

            <p>
                Our healthcare team aims to maintain
                high standards of professionalism,
                patient safety and medical ethics.
            </p>

            <ul>

                <li>
                    &#10003; Patient Safety and Comfort
                </li>

                <li>
                    &#10003; Clean and Hygienic Environment
                </li>

                <li>
                    &#10003; Transparent Communication
                </li>

                <li>
                    &#10003; Respect for Patient Privacy
                </li>

                <li>
                    &#10003; Compassionate Healthcare Services
                </li>

            </ul>

        </div>

        <div class="commitment-image">

            <img src="../assets/appointment-hero.jpg"
                 alt="Doctor providing patient care"
                 loading="lazy"
                 style="object-position: center top;">

        </div>

    </div>

</section>


<!-- 8. Appointment Banner -->

<section class="appointment-banner">

    <div>

        <h2>Take the First Step Towards Better Health</h2>

        <p>
            Connect with our medical specialists and
            book your appointment conveniently online.
        </p>

    </div>

    <a href="/hospital/pages/appointment.php" class="banner-btn">

        Book Appointment Now

    </a>

</section>


<?php include '../includes/footer.php'; ?>
