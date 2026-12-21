<?php

require_once '../includes/auth.php';
require_once '../includes/login_code.php';

checkLoginRequest();
require_once '../includes/db.php';

// Resend only to the account that passed the first sign-in step.
sendLoginCode();
