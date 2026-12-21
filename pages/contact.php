<?php

require_once '../includes/auth.php';
hospital_require_login();

require_once '../includes/db.php';
require_once '../includes/department_icons.php';

$success = "";
$error = "";

$name = "";
$email = "";
$subject = "";
$message = "";

// Contact form submission

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['send_message'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Form validation

    if ($name === "" || $email === "" ||
        $subject === "" || $message === "") {

        $error = "Please fill in all the fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($name) > 100 ||
              strlen($email) > 100 ||
              strlen($subject) > 200 ||
              strlen($message) > 5000) {

        $error = "Please enter information within the allowed limits.";

    } else {

        try {

            // Insert contact data into database

            $sql = "INSERT INTO contacts
                    (name, email, subject, message)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $name,
                $email,
                $subject,
                $message
            );

            if (mysqli_stmt_execute($stmt)) {

                $success = "Your message has been sent successfully!";

                $name = "";
                $email = "";
                $subject = "";
                $message = "";

            } else {

                $error = "Something went wrong. Please try again.";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            error_log($e->getMessage());

            $error = "Unable to send your message. Please try again.";

        }

    }

}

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

    .contact-section {
        padding: 70px 6%;
    }

    .section-heading {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-heading h2 {
        color: #102b3f;
        font-size: 35px;
        margin-bottom: 15px;
    }

    .section-heading p {
        color: #526473;
        font-size: 16px;
        line-height: 1.7;
    }


    /* 1. Hero Section */

    .contact-hero {
        min-height: 360px;

        background:
            linear-gradient(
                90deg,
                rgba(16, 43, 63, 0.82) 0%,
                rgba(16, 43, 63, 0.68) 52%,
                rgba(8, 126, 139, 0.56) 100%
            ),
            url('../assets/hospital-interior.jpg');

        background-size: cover;
        background-position: center;

        display: flex;
        align-items: center;
        justify-content: center;

        text-align: center;
        color: white;
        padding: 50px 6%;
    }

    .contact-hero h1 {
        font-size: 50px;
        margin-bottom: 20px;
    }

    .contact-hero p {
        font-size: 18px;
        line-height: 1.7;
    }

    /* 2. Contact Information */

    .contact-info-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
    }

    .contact-info-card {
        background-color: #F4FAFB;
        border: 1px solid #D8E9EC;
        border-radius: 10px;
        padding: 30px 20px;
        text-align: center;
        transition: 0.3s;
    }

    .contact-info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(16, 43, 63, 0.08);
    }

    .contact-icon {
        width: 65px;
        height: 65px;
        background-color: #087e8b;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin: 0 auto 20px;
    }

    .contact-info-card h3 {
        color: #102b3f;
        font-size: 21px;
        margin-bottom: 15px;
    }

    .contact-info-card p {
        color: #526473;
        font-size: 15px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }


    /* 3. Contact Form */

    .form-section {
        background-color: #F4FAFB;
    }

    .contact-container {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    .contact-content {
        width: 45%;
    }

    .contact-content span {
        color: #087e8b;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .contact-content h2 {
        color: #102b3f;
        font-size: 36px;
        margin: 15px 0 20px;
    }

    .contact-content p {
        color: #526473;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .contact-content img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 10px;
    }

    .contact-form {
        width: 55%;
        background-color: white;
        padding: 35px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(16, 43, 63, 0.06);
    }

    .contact-form h2 {
        color: #102b3f;
        font-size: 28px;
        margin-bottom: 12px;
    }

    .contact-form > p {
        color: #526473;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #102b3f;
        font-weight: bold;
        font-size: 15px;
        margin-bottom: 10px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 14px;
        border: 1px solid #D8E9EC;
        border-radius: 5px;
        font-size: 15px;
        font-family: Arial, sans-serif;
        outline: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #087e8b;
    }

    .form-group textarea {
        height: 140px;
        resize: vertical;
    }

    .send-btn {
        width: 100%;
        background-color: #087e8b;
        color: white;
        border: none;
        padding: 15px;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    .send-btn:hover {
        background-color: #05616b;
    }

    .success-message {
        background-color: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .error-message {
        background-color: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }


    /* 4. Google Maps */

    .map-container {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #D8E9EC;
    }

    .map-container iframe {
        width: 100%;
        height: 450px;
        border: none;
        display: block;
    }


    /* 5. Department Enquiries */

    .department-section {
        background-color: #F4FAFB;
    }

    .department-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .department-card {
        background-color: white;
        padding: 30px;
        border-radius: 8px;
        border: 1px solid #D8E9EC;
        transition: 0.3s;
    }

    .department-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(16, 43, 63, 0.08);
    }

    .department-card:hover .department-icon {
        background-color: #087e8b;
        color: #ffffff;
        border-color: #087e8b;
        transform: scale(1.05);
    }

    .department-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background-color: #e8f5f7;
        border: 1px solid #cbe5e9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #087e8b;
        margin-bottom: 18px;
        transition: background-color 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
    }

    .department-card h3 {
        color: #102b3f;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .department-card p {
        color: #526473;
        line-height: 1.7;
        margin-bottom: 15px;
    }

    .department-card a {
        color: #087e8b;
        text-decoration: none;
        font-weight: bold;
    }


    /* 6. Emergency Support */

    .emergency-container {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    .emergency-image {
        width: 50%;
    }

    .emergency-image img {
        width: 100%;
        height: 350px;
        object-fit: cover;
        border-radius: 10px;
    }

    .emergency-content {
        width: 50%;
    }

    .emergency-content span {
        color: #087e8b;
        font-weight: bold;
    }

    .emergency-content h2 {
        font-size: 35px;
        color: #102b3f;
        margin: 15px 0;
    }

    .emergency-content p {
        color: #526473;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .emergency-content ul {
        list-style: none;
        margin-bottom: 25px;
    }

    .emergency-content li {
        color: #526473;
        margin-bottom: 12px;
    }

    .emergency-btn {
        display: inline-block;
        background-color: #087e8b;
        color: white;
        padding: 15px 25px;
        text-decoration: none;
        border-radius: 5px;
    }


    /* 7. Frequently Asked Questions */

    .faq-section {
        background-color: #F4FAFB;
    }

    .faq-container {
        max-width: 900px;
        margin: auto;
    }

    .faq-container details {
        background-color: white;
        border: 1px solid #D8E9EC;
        border-radius: 6px;
        margin-bottom: 15px;
        padding: 20px;
    }

    .faq-container summary {
        color: #102b3f;
        font-size: 17px;
        font-weight: bold;
        cursor: pointer;
    }

    .faq-container details p {
        color: #526473;
        font-size: 15px;
        line-height: 1.8;
        margin-top: 15px;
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
        text-decoration: none;
        padding: 15px 25px;
        border-radius: 5px;
        font-weight: bold;
        white-space: nowrap;
    }


    /* Responsive Design */

    @media (max-width: 900px) {

        .contact-info-container,
        .department-container {
            grid-template-columns: repeat(2, 1fr);
        }

        .contact-container,
        .emergency-container {
            flex-direction: column;
        }

        .contact-content,
        .contact-form,
        .emergency-image,
        .emergency-content {
            width: 100%;
        }

        .appointment-banner {
            flex-direction: column;
            text-align: center;
        }

    }

    @media (max-width: 600px) {

        .contact-section {
            padding: 45px 5%;
        }

        .contact-info-container,
        .department-container {
            grid-template-columns: 1fr;
        }

        .contact-hero h1 {
            font-size: 34px;
        }

        .section-heading h2,
        .contact-content h2,
        .emergency-content h2 {
            font-size: 28px;
        }

        .contact-form {
            padding: 20px;
        }

        .map-container iframe {
            height: 350px;
        }

        .appointment-banner h2 {
            font-size: 26px;
        }

    }

</style>


<!-- 1. Hero Section -->

<section class="contact-hero">

    <div>

        <h1>Contact <?php echo $hospital_name; ?></h1>

        <p>
            We are here to help you with your healthcare
            needs, questions and appointment enquiries.
        </p>
 

    </div>

</section>


<!-- 2. Contact Information -->

<section class="contact-section">

    <div class="section-heading">

        <h2>Get in Touch With Us</h2>

        <p>
            Connect with our healthcare team through
            your preferred communication method.
        </p>

    </div>

    <div class="contact-info-container">

        <div class="contact-info-card">

            <div class="contact-icon">&#9906;</div>

            <h3>Our Location</h3>

            <p>
                <?php echo htmlspecialchars($hospital['address']); ?>
            </p>

        </div>


        <div class="contact-info-card">

            <div class="contact-icon">&#9742;</div>

            <h3>Phone Number</h3>

            <p>
                <?php echo htmlspecialchars($hospital['phone']); ?>
            </p>

        </div>


        <div class="contact-info-card">

            <div class="contact-icon">&#9993;</div>

            <h3>Email Address</h3>

            <p>
                <?php echo htmlspecialchars($hospital['email']); ?>
            </p>

        </div>


        <div class="contact-info-card">

            <div class="contact-icon">&#9200;</div>

            <h3>Opening Hours</h3>

            <p>
                <?php echo htmlspecialchars($hospital['opening_hours']); ?>
            </p>

        </div>

    </div>

</section>


<!-- 3. Contact Form -->

<section class="contact-section form-section" id="contact-form">

    <div class="contact-container">

        <div class="contact-content">

            <span>CONTACT OUR TEAM</span>

            <h2>We Are Always Here to Help You</h2>

            <p>
                Have a question about our medical services,
                doctors or appointment booking process?
                Feel free to contact our team.
            </p>

            <p>
                Fill out the contact form with your enquiry,
                and our support team will assist you.
            </p>

            <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&amp;fit=crop&amp;w=1200&amp;q=80"
                 alt="Hospital customer support team">

        </div>


        <div class="contact-form">

            <h2>Send Us a Message</h2>

            <p>
                Please complete the form below.
                Do not include sensitive medical information.
            </p>


            <!-- Success Message -->

            <?php if ($success !== "") { ?>

                <div class="success-message" role="status">

                    <?php echo htmlspecialchars($success); ?>

                </div>

            <?php } ?>


            <!-- Error Message -->

            <?php if ($error !== "") { ?>

                <div class="error-message" role="alert">

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php } ?>


            <form method="POST" action="contact.php#contact-form">

                <div class="form-group">

                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($name); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="subject">Subject</label>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        placeholder="Enter your subject"
                        maxlength="200"
                        value="<?php echo htmlspecialchars($subject); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="message">Your Message</label>

                    <textarea
                        id="message"
                        name="message"
                        placeholder="Write your message here..."
                        maxlength="5000"
                        required
                    ><?php echo htmlspecialchars($message); ?></textarea>

                </div>


                <button
                    type="submit"
                    name="send_message"
                    class="send-btn"
                >

                    Send Message

                </button>

            </form>

        </div>

    </div>

</section>


<!-- 4. Real Google Maps -->

<section class="contact-section">

    <div class="section-heading">

        <h2>Find Our Location</h2>

        <p>
            Explore our hospital location
            using the interactive Google Map.
        </p>

    </div>

    <div class="map-container">

        <iframe
            src="https://maps.google.com/maps?q=<?php echo rawurlencode($hospital['address']); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed"
            title="Hospital location"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>

    </div>

</section>


<!-- 5. Department Enquiries -->

<section class="contact-section department-section">

    <div class="section-heading">

        <h2>Department Enquiries</h2>

        <p>
            Find the right department for your healthcare needs.
        </p>

    </div>

    <div class="department-container">

        <?php foreach ($departments as $department) { ?>
            <div class="department-card">
                <div class="department-icon"><?php echo hospital_department_icon($department['name']); ?></div>
                <h3><?php echo htmlspecialchars($department['name']); ?></h3>
                <p><?php echo htmlspecialchars($department['description']); ?></p>
                <a href="/hospital/pages/doctor.php">Find a Doctor &rarr;</a>
            </div>
        <?php } ?>

    </div>

</section>


<!-- 6. Emergency Support -->

<section class="contact-section">

    <div class="emergency-container">

        <div class="emergency-image">

            <img src="https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&amp;fit=crop&amp;w=1200&amp;q=80"
                 alt="Hospital emergency department">

        </div>


        <div class="emergency-content">

            <span>EMERGENCY SUPPORT</span>

            <h2>Immediate Help When You Need It</h2>

            <p>
                Medical emergencies require immediate
                attention. Do not wait for a response
                through our online contact form.
            </p>

            <ul>

                <li>&#10003; Emergency Medical Assistance</li>

                <li>&#10003; Ambulance Support</li>

                <li>&#10003; Urgent Medical Attention</li>

                <li>&#10003; Emergency Helpline</li>

            </ul>

            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $hospital['emergency_phone']); ?>" class="emergency-btn">

                &#9742; Emergency Helpline: <?php echo htmlspecialchars($hospital['emergency_phone']); ?>

            </a>

        </div>

    </div>

</section>


<!-- 7. Frequently Asked Questions -->

<section class="contact-section faq-section">

    <div class="section-heading">

        <h2>Frequently Asked Questions</h2>

        <p>
            Find answers to common questions about our services.
        </p>

    </div>

    <div class="faq-container">

        <details>

            <summary>
                How can I book an appointment online?
            </summary>

            <p>
                Visit the Book Appointment page, select
                your preferred doctor, choose a date and
                time, and submit your appointment request.
            </p>

        </details>


        <details>

            <summary>
                How can I find a specialist doctor?
            </summary>

            <p>
                Visit our Doctors page to view doctor
                names, specializations, qualifications,
                experience and consultation fees.
            </p>

        </details>


        <details>

            <summary>
                How can I check my appointment status?
            </summary>

            <p>
                Visit the Status page and enter your
                appointment booking code to check
                your appointment status.
            </p>

        </details>


        <details>

            <summary>
                Can I contact the hospital online?
            </summary>

            <p>
                Yes. You can submit your general enquiry
                using the contact form available on this page.
            </p>

        </details>


        <details>

            <summary>
                Can I view consultation fees before booking?
            </summary>

            <p>
                Yes. Consultation fees are displayed
                on each doctor's profile on the Doctors page.
            </p>

        </details>


        <details>

            <summary>
                What should I do during a medical emergency?
            </summary>

            <p>
                Contact emergency services immediately
                or visit the nearest emergency department.
                Do not use the contact form for emergencies.
            </p>

        </details>

    </div>

</section>


<!-- 8. Appointment Banner -->

<section class="appointment-banner">

    <div>

        <h2>Need a Consultation With Our Doctors?</h2>

        <p>
            Book your appointment online and connect
            with our medical specialists.
        </p>

    </div>

    <a href="/hospital/pages/appointment.php" class="banner-btn">

        Book Appointment Now

    </a>

</section>


<?php include '../includes/footer.php'; ?>
