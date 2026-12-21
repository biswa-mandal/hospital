<?php

// Only return to a page in this hospital website after sign-in.
function hospital_safe_next($next)
{
    $allowedPages = [
        '/hospital/index.php',
        '/hospital/pages/about.php',
        '/hospital/pages/contact.php',
        '/hospital/pages/doctor.php',
        '/hospital/pages/status.php',
    ];

    if (is_string($next) && in_array($next, $allowedPages, true)) {
        return $next;
    }

    if (is_string($next)
        && preg_match('~^/hospital/pages/(appointment|appoinment)\.php(?:\?doctor_id=[0-9]+)?\z~', $next)) {
        return $next;
    }

    return '/hospital/index.php';
}

// Show the confirmation once. Registration does not start a login or send an OTP.
function registrationComplete($role, $next, $google = false)
{
    unset($_SESSION['pending_login'], $_SESSION['otp_message']);
    $_SESSION['registration_success'] = $google ? 'google' : $role;
    header('Location: /hospital/index.php?register=1&role=' . $role . '&next=' . rawurlencode($next), true, 303);
    exit;
}
