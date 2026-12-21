<?php
require_once 'auth.php';
require_once 'db.php';
$hospital = mysqli_query($conn, "SELECT * FROM hospital_settings WHERE id = 1")->fetch_assoc();
$hospital_name = htmlspecialchars($hospital['name']);
$hospital_logo = '/hospital/assets/' . rawurlencode($hospital['logo']);
$departments = mysqli_query($conn, "SELECT * FROM departments WHERE is_active = 1 ORDER BY id")->fetch_all(MYSQLI_ASSOC);

$currentPage = basename(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : 'index.php');
if ($currentPage !== 'index.php') {
    hospital_require_login();
}

$requestedNext = isset($_GET['next']) && is_string($_GET['next'])
    ? $_GET['next']
    : (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/hospital/index.php');
$authNext = hospital_safe_next($requestedNext);
$isLoggedIn = hospital_is_logged_in();
$login_role = in_array($_GET['role'] ?? '', ['user', 'doctor', 'admin'], true) ? $_GET['role'] : 'user';
$register_role = $login_role === 'doctor' ? 'doctor' : 'user';
$registered = $_SESSION['registration_success'] ?? '';
unset($_SESSION['registration_success']);
$pending_login = $_SESSION['pending_login'] ?? null;
if (isset($_GET['otp'], $pending_login['role'])) {
    $login_role = $pending_login['role'];
}
$otp_message = $_SESSION['otp_message'] ?? '';
unset($_SESSION['otp_message']);
$useBootstrap = !in_array($currentPage, ['appointment.php', 'appoinment.php', 'status.php']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $hospital_name; ?></title>
    <?php if ($useBootstrap) { ?>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
            rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php } ?>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .btn-warning {
            --bs-btn-color: #FFFFFF;
            --bs-btn-bg: #087e8b;
            --bs-btn-border-color: #087e8b;
            --bs-btn-hover-color: #FFFFFF;
            --bs-btn-hover-bg: #05616b;
            --bs-btn-hover-border-color: #05616b;
            --bs-btn-active-color: #FFFFFF;
            --bs-btn-active-bg: #05616b;
            --bs-btn-active-border-color: #05616b;
            --bs-btn-focus-shadow-rgb: 8, 126, 139;
        }

        .bg-warning {
            background-color: #087e8b !important;
            color: #FFFFFF !important;
        }

        .main-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            background-color: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(8px);
            padding: 12px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e3eef1;
            box-shadow: 0 2px 12px rgba(16, 43, 63, 0.08);
        }

        /* Logo */

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-icon {
            display: block;
            height: 62px;
            width: auto;
            max-width: 210px;
            object-fit: contain;
        }

        /* Navigation */

        .navbar {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
        }

        .navbar-text {
            overflow-wrap: anywhere;
        }

        .navbar a {
            white-space: nowrap;
            text-decoration: none;
            color: #526473;
            font-size: 15px;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar a:hover {
            color: #087e8b;
        }

        /* Sign-in buttons */

        .role-options {
            display: flex;
            gap: 5px;
            padding: 5px;
            border-radius: 10px;
            background: #edf5f6;
        }

        .role-options label {
            flex: 1;
            padding: 9px 4px;
            text-align: center;
            color: #365263;
            font-weight: 600;
            border-radius: 7px;
            cursor: pointer;
        }

        .role-options input:checked + label {
            background: #087e8b;
            color: white;
        }

        .role-options input:focus-visible + label {
            outline: 3px solid #102b3f;
        }

        .account-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .account-buttons .btn {
            min-height: 42px;
            padding: 8px 18px;
            border-radius: 8px;
        }

        .google-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #747775;
            border-radius: 8px;
            background-color: white;
            color: #1f1f1f;
            font: 500 14px/20px "Google Sans", "DM Sans", Arial, sans-serif;
            cursor: pointer;
            transition: background-color 0.2s, box-shadow 0.2s;
        }

        .google-btn::before {
            content: "";
            width: 20px;
            height: 20px;
            background: url('/hospital/assets/google-logo.png') center / contain no-repeat;
        }

        .google-btn:hover {
            background-color: #f6fafb;
            box-shadow: 0 2px 6px rgba(16, 43, 63, 0.14);
        }

        .google-btn:focus-visible {
            outline: 3px solid #087e8b;
            outline-offset: 3px;
        }

        .modal .google-btn {
            width: 100%;
            min-height: 46px;
        }

        .sign-in-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            color: #526473;
        }

        .sign-in-divider::before,
        .sign-in-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background-color: #d8e4e8;
        }

        .email-buttons {
            display: flex;
            gap: 12px;
        }

        .email-buttons .btn {
            flex: 1;
            min-height: 42px;
        }

        .email-buttons .btn-outline-primary {
            --bs-btn-color: #087e8b;
            --bs-btn-border-color: #087e8b;
            --bs-btn-hover-bg: #087e8b;
            --bs-btn-hover-border-color: #087e8b;
        }

        .logout-btn {
            background-color: #087e8b;
            color: white;
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #05616b;
        }

        /* Appointment Button */

        .appointment-btn {
            background-color: #087e8b;
            color: white !important;
            padding: 12px 20px;
            border-radius: 5px;
        }

        .appointment-btn:hover {
            background-color: #05616b;
        }

        /* Responsive Design */

        @media (max-width: 1000px) {
            .main-header {
                position: static;
                flex-direction: column;
                gap: 16px;
                padding: 14px 5%;
            }

            .logo-icon {
                height: 54px;
            }

            .navbar {
                gap: 15px;
            }

            .account-buttons {
                width: 100%;
                justify-content: center;
            }

        }

    </style>
</head>

<body>

    <header class="main-header">

        <a href="/hospital/index.php" class="logo">
            <img src="<?php echo $hospital_logo; ?>" alt="<?php echo $hospital_name; ?>" class="logo-icon">
        </a>

        <nav class="navbar">
            <a href="/hospital/index.php">Home</a>
            <a href="/hospital/pages/doctor.php">Doctors</a>
            <a href="/hospital/pages/about.php">About</a>
            <a href="/hospital/pages/contact.php">Contact</a>
            <?php if ($isLoggedIn) { ?>
                <?php if (hospital_is_admin()) { ?>
                    <a href="/hospital/pages/admin.php">Admin Portal</a>
                <?php } elseif (hospital_is_doctor()) { ?>
                    <a href="/hospital/pages/doctor_dashboard.php">Doctor Dashboard</a>
                <?php } ?>
                <a href="/hospital/pages/appointment.php">Book Appointment</a>
                <a href="/hospital/pages/status.php">Status</a>
                <span class="navbar-text">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <form method="post" action="/hospital/pages/logout.php" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['login_csrf_token']); ?>">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            <?php } else { ?>
                <div class="account-buttons">
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                        data-bs-target="#loginModal">Login</button>
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                        data-bs-target="#registerModal">Register</button>
                </div>
            <?php } ?>
        </nav>


    </header>

    <?php if ($useBootstrap) { ?>
    <!-- Google is offered only on the registration form. -->
    <form id="googleForm" action="/hospital/pages/google_auth.php" method="get">
        <input type="hidden" name="next" value="<?php echo htmlspecialchars($authNext); ?>">
    </form>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="loginModalTitle">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="/hospital/pages/login.php" class="modal-body">
                    <?php if (isset($_GET['login_error'])) { ?>
                        <div class="alert alert-danger" role="alert">
                            <?php if ($_GET['login_error'] === 'expired') { ?>
                                This login form has expired. Please enter your details again.
                            <?php } elseif ($_GET['login_error'] === 'attempts') { ?>
                                Too many incorrect codes. Please sign in again.
                            <?php } elseif ($_GET['login_error'] === 'local') { ?>
                                This demo password works only on the hospital computer. Ask the administrator to set an individual password.
                            <?php } else { ?>
                                Check your account type, email and password, then try again.
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['login_csrf_token']); ?>">
                    <input type="hidden" name="next" value="<?php echo htmlspecialchars($authNext); ?>">
                    <fieldset class="mb-3">
                        <legend class="fs-6">Log in as</legend>
                        <div class="role-options">
                            <?php foreach (['user', 'doctor', 'admin'] as $role) { ?>
                                <input type="radio" class="visually-hidden" name="role" id="login-<?= $role ?>"
                                       value="<?= $role ?>" <?= $login_role === $role ? 'checked' : '' ?> required>
                                <label for="login-<?= $role ?>"><?= ucfirst($role) ?></label>
                            <?php } ?>
                        </div>
                    </fieldset>
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="loginEmail" name="email" placeholder="Enter your email"
                            autocomplete="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="loginPassword" name="password"
                            placeholder="Enter your password" autocomplete="current-password" required>
                    </div>
                    <p class="small text-muted" id="patientCodeHelp" <?= $login_role === 'user' ? '' : 'hidden' ?>>We'll email you a six-digit code to finish signing in.</p>
                    <button type="submit" class="btn btn-warning w-100" id="loginButton"><?= $login_role === 'user' ? 'Send login code' : 'Log in' ?></button>
                </form>
            </div>
        </div>
    </div>

    <?php if (!$isLoggedIn && $pending_login) { ?>
        <?php include 'otp_modal.php'; ?>
    <?php } ?>

    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="registerModalTitle">Create Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <?php if ($registered) { ?>
                    <div id="registerSuccess" class="modal-body text-center p-4">
                        <div class="alert alert-success" role="status">
                            <strong><?= $registered === 'doctor' ? 'Doctor' : 'User' ?> account created successfully.</strong>
                            <div>You can now log in.</div>
                        </div>
                        <?php if ($registered === 'google') { ?>
                            <button type="submit" form="googleForm" class="google-btn">Log in with Google</button>
                        <?php } else { ?>
                            <button type="button" class="btn btn-warning w-100"
                                    data-bs-toggle="modal" data-bs-target="#loginModal">Log in</button>
                        <?php } ?>
                    </div>
                <?php } ?>
                <form method="post" action="/hospital/pages/register.php" class="modal-body" id="registerForm" <?= $registered ? 'hidden' : '' ?>>
                    <?php if (isset($_GET['register_error'])) { ?>
                        <div class="alert alert-danger" role="alert">
                            <?php if ($_GET['register_error'] === 'email_exists') { ?>
                                This email is already registered. Please use another email address.
                            <?php } elseif ($_GET['register_error'] === 'database') { ?>
                                We couldn't create your account. Please try again later.
                            <?php } else { ?>
                                Please enter a name, a valid email, and a password of at least 8 characters.
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['login_csrf_token']); ?>">
                    <input type="hidden" name="next" value="<?php echo htmlspecialchars($authNext); ?>">
                    <fieldset class="mb-3">
                        <legend class="fs-6">Register as</legend>
                        <div class="role-options">
                            <?php foreach (['user', 'doctor'] as $role) { ?>
                                <input type="radio" class="visually-hidden" name="role" id="register-<?= $role ?>"
                                       value="<?= $role ?>" <?= $register_role === $role ? 'checked' : '' ?> required>
                                <label for="register-<?= $role ?>"><?= ucfirst($role) ?></label>
                            <?php } ?>
                        </div>
                    </fieldset>
                    <div class="mb-3">
                        <label for="registerName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="registerName" name="user_name" placeholder="Enter your name"
                            autocomplete="name" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="registerEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="registerEmail" name="email" placeholder="Enter your email"
                            autocomplete="email" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="registerPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="registerPassword" name="password"
                            placeholder="Create a password" autocomplete="new-password" minlength="8" required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Register</button>
                </form>
                <div class="px-3 pb-3" id="googleSignup" <?= $registered || $register_role === 'doctor' ? 'hidden' : '' ?>>
                    <div class="sign-in-divider">or</div>
                    <button type="submit" form="googleForm" class="google-btn">
                        Continue with Google
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="authPrompt" tabindex="-1" aria-labelledby="authPromptTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="authPromptTitle">Please sign in first</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="email-buttons">
                        <button type="button" class="btn btn-outline-primary"
                            data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">Log in</button>
                        <button type="button" class="btn btn-warning"
                            data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            function updateLoginButton() {
                var patient = document.getElementById('login-user').checked;
                document.getElementById('patientCodeHelp').hidden = !patient;
                document.getElementById('loginButton').textContent = patient ? 'Send login code' : 'Log in';
            }
            document.querySelectorAll('#loginModal input[name="role"]').forEach(function (option) {
                option.addEventListener('change', updateLoginButton);
            });
            updateLoginButton();
            var registerDoctor = document.getElementById('register-doctor');
            var success = document.getElementById('registerSuccess');
            if (success) {
                document.getElementById('registerModal').addEventListener('hidden.bs.modal', function () {
                    success.remove();
                    document.getElementById('registerForm').hidden = false;
                    document.getElementById('googleSignup').hidden = registerDoctor.checked;
                }, { once: true });
            }
            document.querySelectorAll('#registerModal input[name="role"]').forEach(function (option) {
                option.addEventListener('change', function () {
                    document.getElementById('googleSignup').hidden = registerDoctor.checked;
                });
            });
            var isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
            var nextInputFields = document.querySelectorAll('#googleForm input[name="next"], #loginModal input[name="next"], #registerModal input[name="next"]');

            if (!isLoggedIn) {
                document.addEventListener('click', function (event) {
                    var link = event.target.closest('a[href]');
                    if (!link || link.target || link.hasAttribute('download')) {
                        return;
                    }

                    var destination = new URL(link.href, window.location.href);
                    if (destination.origin !== window.location.origin || destination.hash && destination.pathname === window.location.pathname) {
                        return;
                    }

                    event.preventDefault();
                    var next = destination.pathname + destination.search;
                    nextInputFields.forEach(function (field) {
                        field.value = next;
                    });
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('authPrompt')).show();
                });
            }

            var params = new URLSearchParams(window.location.search);
            if (params.has('otp')) {
                var otpModal = document.getElementById('otpModal');
                if (otpModal) {
                    otpModal.addEventListener('shown.bs.modal', function () {
                        var field = document.querySelector('#loginCode:enabled') || document.getElementById('resendCode');
                        field.focus();
                    });
                    bootstrap.Modal.getOrCreateInstance(otpModal).show();
                } else if (!isLoggedIn) {
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('loginModal')).show();
                }
            } else if (params.has('auth_required')) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('authPrompt')).show();
            } else if (params.has('register') || params.has('register_error')) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('registerModal')).show();
            } else if (params.has('login') || params.has('login_error')) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('loginModal')).show();
            }
        })();
    </script>
    <?php } ?>
