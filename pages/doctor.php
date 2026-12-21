<?php

require_once '../includes/auth.php';
hospital_require_login();

require_once '../includes/db.php';

// Fetch all doctors from the database

$sql = "SELECT * FROM active_doctors ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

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
        background-color: #ffffff;
    }

    /* Hero Section */

    .doctor-hero {
        min-height: 320px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background:
            linear-gradient(
                rgba(16, 43, 63, 0.78),
                rgba(8, 126, 139, 0.68)
            ),
            url('../assets/about-hospital-team.jpg');
        background-size: cover;
        background-position: center 22%;
        padding: 75px 6%;
        text-align: center;
        color: white;
    }

    .doctor-hero h1 {
        font-size: 46px;
        color: #ffffff;
        margin-bottom: 14px;
    }

    .doctor-hero p {
        font-size: 18px;
        color: #e8f5f7;
        line-height: 1.7;
        max-width: 680px;
    }

    /* Doctors Section */

    .doctors-section {
        padding: 60px 6%;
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
        color: #526473;
        font-size: 16px;
    }

    /* Doctor Container */

    .doctor-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    /* Doctor Card */

    .doctor-card {
        background-color: white;
        border: 1px solid #D8E9EC;
        border-radius: 10px;
        overflow: hidden;
        transition: 0.3s;
    }

    .doctor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(16, 43, 63, 0.1);
    }

    .doctor-card img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        object-position: top;
        display: block;
    }

    .doctor-details {
        padding: 25px;
    }

    .doctor-details h3 {
        font-size: 24px;
        color: #102b3f;
        margin-bottom: 10px;
    }

    .specialization {
        color: #087e8b;
        font-size: 17px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .doctor-info {
        border-top: 1px solid #D8E9EC;
        padding-top: 15px;
    }

    .doctor-info p {
        color: #526473;
        font-size: 15px;
        margin-bottom: 12px;
        line-height: 1.6;
    }

    .doctor-info strong {
        color: #102b3f;
    }

    /* Appointment Button */

    .book-btn {
        display: block;
        background-color: #087e8b;
        color: white;
        text-decoration: none;
        text-align: center;
        padding: 13px;
        border-radius: 5px;
        margin-top: 20px;
        transition: 0.3s;
    }

    .book-btn:hover {
        background-color: #05616b;
    }

    /* No Doctor Message */

    .no-doctors {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px;
        background-color: #F4FAFB;
        color: #526473;
        border-radius: 8px;
    }

    /* Appointment Banner */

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
        padding: 50px 6%;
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
        display: inline-block;
        background-color: white;
        color: #087e8b;
        padding: 15px 25px;
        text-decoration: none;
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

        .doctor-container {
            grid-template-columns: repeat(2, 1fr);
        }

        .appointment-banner {
            flex-direction: column;
            text-align: center;
        }
    }

    @media (max-width: 600px) {

        .doctor-container {
            grid-template-columns: 1fr;
        }

        .doctor-hero h1 {
            font-size: 32px;
        }

        .section-heading h2 {
            font-size: 28px;
        }
    }

</style>


<!-- Hero Section -->

<section class="doctor-hero">

    <h1>Our Expert Doctors</h1>

    <p>
        Meet our experienced and qualified medical
        professionals dedicated to your health.
    </p>

    

</section>


<!-- Doctors Section -->

<section class="doctors-section">

    <div class="section-heading">

        <h2>Meet Our Medical Specialists</h2>

        <p>
            Choose the right doctor according to
            your healthcare needs.
        </p>

    </div>


    <div class="doctor-container">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($doctor = mysqli_fetch_assoc($result)) { ?>

                <div class="doctor-card">

                    <!-- Doctor Image -->

                    <img
                        src="../assets/<?php echo htmlspecialchars($doctor['image']); ?>"
                        alt="<?php echo htmlspecialchars($doctor['name']); ?>"
                        loading="lazy"
                        onerror="this.src='../assets/doctor-placeholder.svg';"
                    >

                    <div class="doctor-details">

                        <!-- Doctor Name -->

                        <h3>
                            <?php echo htmlspecialchars($doctor['name']); ?>
                        </h3>

                        <!-- Specialization -->

                        <p class="specialization">
                            <?php echo htmlspecialchars($doctor['specialization']); ?>
                        </p>

                        <div class="doctor-info">

                            <!-- Qualification -->

                            <p>
                                <strong>Qualification:</strong>
                                <?php echo htmlspecialchars($doctor['qualification']); ?>
                            </p>

                            <!-- Experience -->

                            <p>
                                <strong>Experience:</strong>
                                <?php echo (int)$doctor['experience']; ?> Years
                            </p>

                            <!-- Consultation Fees -->

                            <p>
                                <strong>Consultation Fee:</strong>
                                &#8377;<?php echo number_format($doctor['fees'], 2); ?>
                            </p>

                            <!-- Availability -->

                            <p>
                                <strong>Availability:</strong>
                                <?php echo htmlspecialchars($doctor['availability']); ?>
                            </p>

                        </div>

                        <!-- Appointment Button -->

                        <a href="/hospital/pages/appointment.php?doctor_id=<?php echo (int)$doctor['id']; ?>"
                           class="book-btn">

                            Book Appointment

                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="no-doctors">

                <h3>No Doctors Available</h3>

                <p>Please visit again later.</p>

            </div>

        <?php } ?>

    </div>

</section>


<!-- Appointment Banner -->

<section class="appointment-banner">

    <div>

        <h2>Your Health, Our Priority</h2>

        <p>
            Schedule an appointment with our medical
            specialists and receive quality healthcare.
        </p>

    </div>

    <a href="/hospital/pages/appointment.php" class="banner-btn">
        Book Appointment Now
    </a>

</section>


<?php include '../includes/footer.php'; ?>
