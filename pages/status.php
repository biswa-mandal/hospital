<?php

require_once '../includes/auth.php';
hospital_require_login();

header('Cache-Control: private, no-store');
header('Referrer-Policy: no-referrer');

$error = "";
$user_id = (int) $_SESSION['user_id'];
$appointment = null;
$my_appointments = [];

// 1. Show bookings made from this account or look up a booking code.

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once '../includes/db.php';

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        // The account ID comes from the login session, not the booking form.
        $sql = "SELECT appointments.booking_code, appointments.appointment_date,
                       appointments.appointment_time, appointments.status,
                       doctors.name AS doctor_name
                FROM appointments
                INNER JOIN doctors ON appointments.doctor_id = doctors.id
                WHERE appointments.user_id = ?
                ORDER BY appointments.id DESC";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $my_appointments = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $booking_code = "";
        if (isset($_POST['booking_code']) && is_string($_POST['booking_code'])) {
            $booking_code = trim($_POST['booking_code']);
        }

        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $booking_code)) {
            $error = "Please enter a valid appointment booking code.";

        } else {
            // Older bookings have no user_id and still require their original code.

            $sql = "SELECT appointments.booking_code, appointments.patient_name,
                           appointments.age, appointments.gender, appointments.phone,
                           appointments.email, appointments.appointment_date,
                           appointments.appointment_time, appointments.status,
                           doctors.name AS doctor_name, doctors.specialization,
                           doctors.qualification, doctors.fees, doctors.image
                    FROM appointments
                    INNER JOIN doctors ON appointments.doctor_id = doctors.id
                    WHERE appointments.booking_code = ?
                    AND (appointments.user_id = ? OR appointments.user_id IS NULL)";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "si", $booking_code, $user_id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $appointment = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);

            if (!$appointment) {
                $error = "No appointment found. Check the code and try again.";
            }

        }
    }
} catch (mysqli_sql_exception $e) {
    $error = "Unable to load your appointments. Please try again later.";
}

// 2. Choose the slip title and message for the current status.

if ($appointment) {

    $status = strtolower(trim($appointment['status'] ?? ""));

    if ($status === "pending") {

        $title = "Appointment Request Slip";
        $message = "Your request is waiting for your doctor's approval. Check again before visiting.";

    } elseif ($status === "confirmed") {

        $title = "Appointment Confirmation Slip";
        $message = "Your appointment is confirmed. Show this slip or your booking code at reception.";

    } elseif ($status === "cancelled") {

        $title = "Cancelled Appointment";
        $message = "This appointment was cancelled. Book another appointment if you still need a visit.";

    } elseif ($status === "completed") {

        $title = "Completed Appointment";
        $message = "Your consultation is complete. Contact the hospital if you need a follow-up.";

    } else {

        $appointment = null;
        $error = "Please contact the hospital to verify this appointment.";
    }
}

// 3. Hide private contact details before displaying the slip.

if ($appointment) {

    $phone = preg_replace('/\D/', '', $appointment['phone'] ?? "");
    $email = $appointment['email'] ?? "";

    $masked_phone = "Unavailable";
    $masked_email = "Unavailable";

    if (strlen($phone) > 4) {
        $masked_phone = "********" . substr($phone, -2);
    }

    if ($email !== "") {
        $masked_email = mb_substr($email, 0, 1) . "***@***";
    }

    $appointment_date = date('d M Y', strtotime($appointment['appointment_date']));
    $appointment_time = date('g:i A', strtotime($appointment['appointment_time']));
}

include '../includes/header.php';

?>

<style>

    body {
        background-color: #f4fafb;
        color: #102b3f;
        line-height: 1.5;
    }

    /* Hero Section */

    .appointment-hero {
        background:
            linear-gradient(90deg, rgba(0, 46, 67, 0.95) 0%, rgba(0, 62, 83, 0.78) 46%, rgba(0, 103, 117, 0.28) 100%),
            url('../assets/appointment-hero.jpg');
        background-size: cover;
        background-position: center 25%;
        color: white;
        padding: 60px 8% 92px;
    }

    .appointment-hero h1 {
        font-size: 45px;
        line-height: 1.2;
        margin-bottom: 12px;
    }

    .appointment-hero p {
        font-size: 18px;
        margin-bottom: 20px;
    }

    .appointment-hero a {
        color: #64f1df;
        text-decoration: none;
    }

    /* Form Section */

    .form-box,
    .my-appointments,
    .appointment-slip {
        width: 92%;
        max-width: 740px;
        margin: -40px auto 30px;
        padding: 30px;
        background-color: white;
        border: 1px solid #d8e9ec;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(16, 43, 63, 0.08);
    }

    .form-box h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .form-box label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
    }

    .form-box input {
        width: 100%;
        min-width: 0;
        padding: 12px;
        border: 1px solid #a9c3ce;
        border-radius: 6px;
        background-color: white;
        color: #102b3f;
        font: inherit;
    }

    .form-box input:focus {
        outline: 3px solid #75d7d7;
    }

    .error-message {
        color: #a02138;
        margin: 15px 0;
    }

    /* Buttons and Help Links */

    .appointment-btn,
    .help-links a {
        display: inline-block;
        padding: 12px 22px;
        border: 1px solid #087e8b;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
    }

    .help-links {
        text-align: center;
        padding: 0 4% 40px;
    }

    .help-links a {
        background-color: white;
        color: #087e8b;
        text-decoration: none;
        margin: 6px;
    }

    .help-links a:hover {
        color: white;
        background-color: #05616b;
    }

    /* Search Form */

    .search-form {
        display: flex;
        gap: 12px;
    }

    .search-form button {
        white-space: nowrap;
    }

    /* Bookings saved to the signed-in account */

    .my-appointments {
        margin: 30px auto;
    }

    .my-appointments p {
        color: #526473;
        margin-top: 8px;
    }

    .my-appointments a,
    .back-to-bookings {
        color: #05616b;
    }

    .back-to-bookings {
        display: inline-block;
        margin-top: 15px;
    }

    .booking-row {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #d8e9ec;
    }

    .booking-row div {
        flex: 1;
        overflow-wrap: anywhere;
    }

    .booking-row span {
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 14px;
        font-weight: bold;
    }

    .booking-row button {
        padding: 9px 16px;
    }

    /* Appointment Slip */

    .appointment-slip {
        max-width: 980px;
        margin: 30px auto;
        overflow-wrap: anywhere;
    }

    .hospital-logo {
        display: none;
    }

    .slip-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 14px;
        background-color: #def4f9;
        border-radius: 8px;
    }

    .slip-heading strong {
        padding: 5px 16px;
        border-radius: 20px;
    }

    /* Doctor Details */

    .doctor-details {
        display: flex;
        align-items: center;
        gap: 20px;
        margin: 20px 0;
        padding-bottom: 20px;
        border-bottom: 1px solid #d8e9ec;
    }

    .doctor-details img {
        width: 90px;
        height: 100px;
        object-fit: cover;
        object-position: top;
        border-radius: 8px;
    }

    .doctor-details strong,
    .appointment-details h3 {
        color: #087e8b;
    }

    /* Patient and Appointment Details */

    .appointment-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .appointment-details p {
        display: grid;
        grid-template-columns: 42% 1fr;
        gap: 8px;
        margin-top: 12px;
    }

    .appointment-details span {
        color: #526473;
    }

    /* Appointment Status */

    .pending {
        color: #805000;
        background-color: #fff5d6;
    }

    .confirmed {
        color: #086333;
        background-color: #e0f8e8;
    }

    .cancelled {
        color: #962039;
        background-color: #ffe9ed;
    }

    .completed {
        color: #164d8a;
        background-color: #e4f0ff;
    }

    .status-message {
        margin: 22px 0;
        padding: 16px;
        border-radius: 8px;
    }

    .print-btn {
        display: block;
        margin: auto;
    }

    .help-links h2 {
        font-size: 18px;
        margin-bottom: 12px;
    }

    /* Responsive Design */

    @media screen and (max-width: 700px) {

        .appointment-hero h1 {
            font-size: 32px;
        }

        .form-box,
        .my-appointments,
        .appointment-slip {
            padding: 20px;
        }

        .appointment-details {
            grid-template-columns: 1fr;
        }

        .search-form {
            flex-direction: column;
        }

        .booking-row {
            flex-wrap: wrap;
        }

        .booking-row div {
            flex-basis: 100%;
        }

        .booking-row button {
            margin-left: auto;
        }
    }

    /* Print only the appointment slip. */

    @media print {

        .main-header,
        .appointment-hero,
        .form-box,
        .my-appointments,
        .help-links,
        .print-btn,
        .site-footer {
            display: none;
        }

        body {
            background-color: white;
            font-size: 10pt;
        }

        .appointment-slip {
            width: 100%;
            margin: 0;
            padding: 0;
            border: none;
            box-shadow: none;
        }

        .hospital-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 18pt;
        }
    }

</style>

<!-- Hero Section -->

<section class="appointment-hero">

    <h1>Track Your Appointment</h1>

    <p>Check your appointment status anytime, anywhere.</p>

    <a href="../index.php">Home</a> / Appointment Status

</section>


<!-- Appointment Search -->

<section class="form-box">

    <h2>Find Your Appointment</h2>

    <form method="POST" action="status.php" autocomplete="off">

        <label for="booking_code">Appointment Booking Code</label>

        <div class="search-form">

            <input
                type="text"
                id="booking_code"
                name="booking_code"
                placeholder="Enter your booking code"
                maxlength="64"
                spellcheck="false"
                required
            >

            <button type="submit" class="appointment-btn">Check Status</button>

        </div>

    </form>

    <?php if ($error !== "") { ?>

        <p class="error-message" role="alert">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php } ?>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') { ?>
        <a class="back-to-bookings" href="status.php#my-appointments">View My Appointments</a>
    <?php } ?>

</section>


<!-- My Appointments -->

<?php if ($_SERVER['REQUEST_METHOD'] === 'GET' && $error === "") { ?>

    <section class="my-appointments" id="my-appointments">

        <h2>My Appointments</h2>

        <?php if (empty($my_appointments)) { ?>
            <p>No appointments are linked to this account yet.</p>
        <?php } else { ?>
            <p>Forgot your booking code? Select <strong>View Slip</strong> to see it again.</p>
        <?php } ?>

        <?php foreach ($my_appointments as $booking) { ?>

            <?php
                $booking_status = strtolower(trim($booking['status'] ?? ''));
                if (!in_array($booking_status, ['pending', 'confirmed', 'cancelled', 'completed'], true)) {
                    $booking_status = 'unknown';
                }
            ?>

            <form method="POST" action="status.php" class="booking-row">
                <div>
                    <strong><?php echo htmlspecialchars($booking['doctor_name']); ?></strong><br>
                    <?php echo date('d M Y', strtotime($booking['appointment_date'])); ?>
                    &middot; <?php echo date('g:i A', strtotime($booking['appointment_time'])); ?> IST
                </div>

                <span class="<?php echo $booking_status; ?>">
                    <?php echo ucfirst($booking_status); ?>
                </span>

                <button type="submit" class="appointment-btn" name="booking_code"
                        value="<?php echo htmlspecialchars($booking['booking_code']); ?>">
                    View Slip
                </button>
            </form>

        <?php } ?>

        <p>
            Missing an older booking? Enter its code above or
            <a href="contact.php">contact the hospital</a> for help.
        </p>

    </section>

<?php } ?>


<!-- Appointment Slip -->

<?php if ($appointment) { ?>

    <section class="appointment-slip">

        <div class="hospital-logo">
            <img src="<?php echo $hospital_logo; ?>" width="110" alt="">
            <strong><?php echo $hospital_name; ?></strong>
        </div>

        <div class="slip-heading">

            <h2><?php echo $title; ?></h2>

            <strong class="<?php echo $status; ?>">
                <?php echo ucfirst($status); ?>
            </strong>

        </div>

        <!-- Doctor Details -->

        <div class="doctor-details">

            <?php if (!empty($appointment['image'])) { ?>

                <img
                    src="../assets/<?php echo rawurlencode(basename($appointment['image'])); ?>"
                    alt="<?php echo htmlspecialchars($appointment['doctor_name']); ?>"
                >

            <?php } ?>

            <div>

                <h3><?php echo htmlspecialchars($appointment['doctor_name']); ?></h3>

                <strong><?php echo htmlspecialchars($appointment['specialization'] ?? ''); ?></strong>

                <p><?php echo htmlspecialchars($appointment['qualification'] ?? ''); ?></p>

            </div>

        </div>

        <div class="appointment-details">

            <!-- Patient Details -->

            <div>

                <h3>Patient Details</h3>

                <p>
                    <span>Patient Name</span>
                    <strong><?php echo htmlspecialchars($appointment['patient_name']); ?></strong>
                </p>

                <p>
                    <span>Age</span>
                    <strong><?php echo htmlspecialchars($appointment['age'] ?? 'Unavailable'); ?></strong>
                </p>

                <p>
                    <span>Gender</span>
                    <strong><?php echo htmlspecialchars($appointment['gender'] ?? 'Unavailable'); ?></strong>
                </p>

                <p>
                    <span>Phone</span>
                    <strong><?php echo htmlspecialchars($masked_phone); ?></strong>
                </p>

                <p>
                    <span>Email</span>
                    <strong><?php echo htmlspecialchars($masked_email); ?></strong>
                </p>

            </div>

            <!-- Appointment Details -->

            <div>

                <h3>Appointment Details</h3>

                <p>
                    <span>Booking Code</span>
                    <strong><?php echo htmlspecialchars($appointment['booking_code']); ?></strong>
                </p>

                <p>
                    <span>Appointment Date</span>
                    <strong><?php echo $appointment_date; ?></strong>
                </p>

                <p>
                    <span>Appointment Time</span>
                    <strong><?php echo $appointment_time; ?> IST</strong>
                </p>

                <p>
                    <span>Consultation Fee</span>

                    <strong>
                        <?php if ($appointment['fees'] === null) { ?>
                            Unavailable
                        <?php } else { ?>
                            &#8377;<?php echo number_format($appointment['fees'], 2); ?>
                        <?php } ?>
                    </strong>
                </p>

            </div>

        </div>

        <!-- Status Message and Print Button -->

        <p class="status-message <?php echo $status; ?>">
            <?php echo $message; ?>
        </p>

        <button type="button" class="appointment-btn print-btn" onclick="window.print()">
            Print / Save as PDF
        </button>

    </section>

<?php } ?>


<!-- Help Links -->

<section class="help-links">

    <h2>Need help with your appointment?</h2>

    <a href="contact.php">Contact Hospital</a>
    <a href="appointment.php">Book Another Appointment</a>

</section>

<?php include '../includes/footer.php'; ?>
