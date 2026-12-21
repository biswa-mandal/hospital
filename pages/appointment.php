<?php

require_once '../includes/auth.php';
hospital_require_login();

header('Cache-Control: private, no-store');
header('Referrer-Policy: no-referrer');
date_default_timezone_set('Asia/Kolkata');

$error = "";
$user_id = (int) $_SESSION['user_id'];
$doctors = [];
$gender_options = ["Female", "Male", "Other", "Prefer not to say"];
$today = date('Y-m-d');

// Show the booking code once after the patient submits the form.

$booking_code = "";
if (isset($_SESSION['new_booking']['user_id']) && $_SESSION['new_booking']['user_id'] === $user_id) {
    $booking_code = $_SESSION['new_booking']['code'];
}
unset($_SESSION['new_booking']);

// The form token prevents another website from submitting this form.

if (empty($_SESSION['booking_token'])) {
    $_SESSION['booking_token'] = bin2hex(random_bytes(32));
}

// Read the form fields and remove extra spaces.

$form = [];

foreach ($_POST as $field => $value) {
    if (is_string($value) && !str_contains($value, "\0")) {
        $form[$field] = trim($value);
    }
}

$patient_name = $form['patient_name'] ?? "";
$age = $form['age'] ?? "";
$gender = $form['gender'] ?? "";
$phone = $form['phone'] ?? "";
$email = $form['email'] ?? "";
$appointment_date = $form['appointment_date'] ?? "";
$appointment_time = $form['appointment_time'] ?? "";

// Keep the doctor selected on the Doctors page.

$doctor_id = $_GET['doctor_id'] ?? "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $form['doctor_id'] ?? "";
}

try {

    // 1. Get doctors for the dropdown list.

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once '../includes/db.php';

    $sql = "SELECT id, name, specialization, availability
            FROM active_doctors ORDER BY name";

    $result = mysqli_query($conn, $sql);

    while ($doctor = mysqli_fetch_assoc($result)) {
        $doctors[$doctor['id']] = $doctor;
    }

    if (empty($doctors)) {
        $error = "No doctors are listed. Please contact the hospital.";
    }

    // 2. Check the form before saving the appointment.

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $token = $form['token'] ?? "";
        $date_time = $appointment_date . " " . $appointment_time;
        $visit = date_create_from_format('!Y-m-d H:i', $date_time);

        if (!hash_equals($_SESSION['booking_token'], $token)) {
            $error = "This form has expired. Check your status before submitting again.";

        } elseif (!isset($doctors[$doctor_id])) {
            $error = "Please select a doctor.";

        } elseif ($patient_name === "" || mb_strlen($patient_name) > 100) {
            $error = "Please enter a patient name of up to 100 characters.";

        } elseif (filter_var($age, FILTER_VALIDATE_INT) === false || $age < 0 || $age > 130) {
            $error = "Please enter an age between 0 and 130.";

        } elseif (!in_array($gender, $gender_options, true)) {
            $error = "Please select a gender option.";

        } elseif (!preg_match('/^\+?[0-9]{7,14}$/', $phone)) {
            $error = "Please enter a phone number with 7 to 14 digits.";

        } elseif ($email !== "" && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100)) {
            $error = "Please enter a valid email address or leave it blank.";

        } elseif (!$visit || date_format($visit, 'Y-m-d H:i') !== $date_time) {
            $error = "Please enter a valid date and time.";

        } elseif (date_timestamp_get($visit) <= time()) {
            $error = "Please choose a future date and time.";

        } else {

            // 3. Make a private booking code and save the request as Pending.

            $new_code = "LS" . strtoupper(bin2hex(random_bytes(16)));

            $sql = "INSERT INTO appointments
                    (user_id, patient_name, age, gender, phone, email, doctor_id,
                     appointment_date, appointment_time, booking_code, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";

            $stmt = mysqli_prepare($conn, $sql);

            // Each s represents text and each i represents a whole number.

            mysqli_stmt_bind_param(
                $stmt,
                "isisssisss",
                $user_id,
                $patient_name,
                $age,
                $gender,
                $phone,
                $email,
                $doctor_id,
                $appointment_date,
                $appointment_time,
                $new_code
            );

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // 4. Reload the page so refreshing it cannot repeat the booking.

            $_SESSION['new_booking'] = ['user_id' => $user_id, 'code' => $new_code];
            unset($_SESSION['booking_token']);

            header('Location: appointment.php', true, 303);
            exit;
        }
    }

} catch (mysqli_sql_exception $e) {
    $error = "Booking is temporarily unavailable. Please contact the hospital.";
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

    .form-box {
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

    .form-box input,
    .form-box select {
        width: 100%;
        min-width: 0;
        padding: 12px;
        border: 1px solid #a9c3ce;
        border-radius: 6px;
        background-color: white;
        color: #102b3f;
        font: inherit;
    }

    .form-box input:focus,
    .form-box select:focus {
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

    /* Appointment Form */

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        min-width: 0;
        margin-bottom: 18px;
    }

    .appointment-btn {
        display: block;
        margin: 10px auto 0;
    }

    .booking-success {
        text-align: center;
    }

    .booking-success input {
        text-align: center;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .booking-success label {
        margin-top: 15px;
    }

    /* Responsive Design */

    @media screen and (max-width: 700px) {

        .appointment-hero h1 {
            font-size: 32px;
        }

        .form-box {
            padding: 20px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }

</style>

<!-- Hero Section -->

<section class="appointment-hero">

    <h1>Book an Appointment</h1>

    <p>Choose a doctor and request a visit. Your doctor will review your preferred time.</p>

    <a href="../index.php">Home</a> / Book Appointment

</section>


<!-- Appointment Form -->

<section class="form-box">

    <?php if ($booking_code !== "") { ?>

        <div class="booking-success">

            <h2>Appointment Request Received</h2>

            <p>
                You can always find your booking code and slip under
                <a href="status.php#my-appointments">Status &rarr; My Appointments</a>
                when you sign in to this account.
            </p>

            <form method="POST" action="status.php">

                <label for="booking_code">Booking Code</label>

                <input
                    type="text"
                    id="booking_code"
                    name="booking_code"
                    value="<?php echo htmlspecialchars($booking_code); ?>"
                    readonly
                >

                <button type="submit" class="appointment-btn">Check Status</button>

            </form>

        </div>

    <?php } else { ?>

        <h2>Request an Appointment</h2>

        <?php if ($error !== "") { ?>

            <p class="error-message" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php } ?>

        <?php if (!empty($doctors)) { ?>

            <form method="POST" action="appointment.php">

                <input type="hidden" name="token" value="<?php echo $_SESSION['booking_token']; ?>">

                <!-- Doctor Selection -->

                <div class="form-group">

                    <label for="doctor_id">Doctor</label>

                    <select id="doctor_id" name="doctor_id" required>

                        <option value="">Select a doctor</option>

                        <?php foreach ($doctors as $doctor) { ?>

                            <option
                                value="<?php echo (int)$doctor['id']; ?>"
                                <?php if ($doctor_id === (string)$doctor['id']) { echo "selected"; } ?>
                            >
                                <?php echo htmlspecialchars($doctor['name']); ?> -
                                <?php echo htmlspecialchars($doctor['specialization'] ?? ''); ?> -
                                <?php echo htmlspecialchars($doctor['availability'] ?? ''); ?>
                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- Patient Details -->

                <div class="form-group">

                    <label for="patient_name">Patient Name</label>

                    <input
                        type="text"
                        id="patient_name"
                        name="patient_name"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($patient_name); ?>"
                        required
                    >

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label for="age">Age</label>

                        <input
                            type="number"
                            id="age"
                            name="age"
                            min="0"
                            max="130"
                            value="<?php echo htmlspecialchars($age); ?>"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="gender">Gender</label>

                        <select id="gender" name="gender" required>

                            <option value="">Select gender</option>

                            <?php foreach ($gender_options as $option) { ?>

                                <option <?php if ($gender === $option) { echo "selected"; } ?>>
                                    <?php echo $option; ?>
                                </option>

                            <?php } ?>

                        </select>

                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label for="phone">Phone Number</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            pattern="[+]?[0-9]{7,14}"
                            placeholder="7 to 14 digits"
                            value="<?php echo htmlspecialchars($phone); ?>"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="email">Email Address (optional)</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            maxlength="100"
                            value="<?php echo htmlspecialchars($email); ?>"
                        >

                    </div>

                </div>

                <!-- Appointment Date and Time -->

                <div class="form-row">

                    <div class="form-group">

                        <label for="appointment_date">Preferred Date</label>

                        <input
                            type="date"
                            id="appointment_date"
                            name="appointment_date"
                            min="<?php echo $today; ?>"
                            value="<?php echo htmlspecialchars($appointment_date); ?>"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="appointment_time">Preferred Time (IST)</label>

                        <input
                            type="time"
                            id="appointment_time"
                            name="appointment_time"
                            value="<?php echo htmlspecialchars($appointment_time); ?>"
                            required
                        >

                    </div>

                </div>

                <button type="submit" class="appointment-btn">Request Appointment</button>

            </form>

        <?php } ?>

    <?php } ?>

</section>


<!-- Help Links -->

<section class="help-links">

    <a href="status.php">Track Your Appointment</a>
    <a href="contact.php">Contact Hospital</a>

</section>

<?php include '../includes/footer.php'; ?>
