<?php
if (empty($pending_login)) exit;

$email_parts = explode('@', $pending_login['email'], 2);
$masked_email = substr($email_parts[0], 0, 1) . '***@' . $email_parts[1];
$code_ready = isset($pending_login['code_hash']) && $pending_login['expires_at'] > time();
$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);

$otp_errors = [
    'unavailable' => 'No code was sent. The hospital needs to set up its email sender.',
    'send' => 'We could not send a new code. Try again or contact the hospital.',
    'invalid' => 'Incorrect code. Please enter the latest six-digit code.',
    'expired' => 'This code has expired. Request a new code below.',
    'wait' => 'Please wait one minute between requests. You can still use your latest code.'
];
$seconds = $code_ready ? max(0, $pending_login['expires_at'] - time()) : 0;
$wait = $code_ready ? max(0, $pending_login['sent_at'] + 60 - time()) : 0;
?>

<style>
    #otpModal .modal-dialog { max-width: 460px; }
    #otpModal .modal-content {
        background: white;
        border: none;
        border-radius: 22px;
        padding: 34px 28px 22px;
        color: #103448;
        text-align: center;
        font-family: "DM Sans", Arial, sans-serif;
        box-shadow: 0 24px 60px #05243838;
    }
    #otpModal .btn-close { position: absolute; right: 18px; top: 18px; font-size: 14px; }
    #otpModal .mail-icon {
        display: grid;
        place-items: center;
        margin: 5px auto 22px;
        background: #dcf5f1;
        color: #007a7d;
        border-radius: 50%;
        width: 68px;
        height: 68px;
        box-shadow: 0 0 0 8px #f2fbfa;
    }
    #otpTitle { font: 700 26px/1.25 "DM Sans", Arial, sans-serif; letter-spacing: -0.6px; margin: 0; }
    #otpModal p { color: #526c79; font-size: 15px; line-height: 1.5; margin: 10px 0 0; }
    #otpModal strong { color: #103448; overflow-wrap: anywhere; }
    #otpModal .alert { font-size: 14px; padding: 12px; margin: 18px 0 0; }
    #otpModal .digits {
        --space: clamp(34px, 12vw, 62px);
        display: flex;
        position: relative;
        width: calc(6 * var(--space));
        margin: 22px auto 0;
        overflow: hidden;
    }
    #otpModal .digits span {
        width: calc(var(--space) - 8px);
        height: clamp(46px, 14vw, 60px);
        margin: 3px 4px;
        border-radius: 11px;
        border: 1px solid #c9d9e0;
        background: #f8fbfc;
    }
    #otpModal .digits:focus-within .current {
        background: white;
        border-color: #008388;
        box-shadow: 0 0 0 3px #dbf4f2;
    }
    /* One native input lets phones autofill the entire code. */
    #loginCode {
        position: absolute;
        inset: 0;
        height: 100%;
        width: calc(100% + var(--space) / 2);
        padding: 0 0 0 calc((var(--space) - 1ch) / 2);
        letter-spacing: calc(var(--space) - 1ch);
        font: bold 26px/1 monospace;
        color: #123548;
        caret-color: #008388;
        background: transparent;
        border: 0;
        outline: none;
    }
    #otpModal .timer { font-size: 14px; font-variant-numeric: tabular-nums; margin-bottom: 22px; }
    #otpModal .primary {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: #077d83;
        color: white;
        padding: 13px;
        border-radius: 11px;
        border: 0;
        font-weight: 600;
    }
    #otpModal .primary:hover { background: #05646e; }
    #otpModal .resend, #otpModal .back {
        font-size: 14px;
        background: none;
        border: none;
        padding: 10px;
        color: #006e76;
        font-weight: 600;
    }
    #otpModal .resend { margin: 8px auto; }
    #otpModal button:disabled { color: #586f7d; cursor: default; }
    #otpModal button:focus-visible { outline: 3px solid #54bbbd; }
    #otpModal .back { color: #526c79; border-top: 1px solid #e0e9ec; padding: 16px 0 0; margin-top: 6px; }
    #otpModal .back:hover, #otpModal .resend:enabled:hover { text-decoration: underline; }
    #otpModal [hidden] { display: none; }
    @media (max-width: 575px) {
        #otpModal .modal-dialog { margin: 12px auto; width: calc(100% - 24px); }
        #otpModal .modal-content { padding: 26px 16px 18px; }
        #otpTitle { font-size: 24px; }
    }
</style>

<div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpTitle" aria-describedby="otpHelp" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="mail-icon" aria-hidden="true">
                <svg width="38" height="38" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="7" width="33" height="25" rx="5"/>
                    <path d="m5 10 14.5 11L34 10"/>
                    <circle cx="30" cy="29" r="9" fill="#007a7d" stroke="#dcf5f1"/>
                    <path d="m26.5 29 2.4 2.5 4.8-5" stroke="white"/>
                </svg>
            </div>
            <h2 id="otpTitle">Verify your email</h2>
            <p id="otpHelp">
                <?= $code_ready ? 'Enter the code sent to your registered email' : 'Request a sign-in code for' ?><br>
                <strong><?= htmlspecialchars($masked_email) ?></strong>
            </p>

            <?php if (isset($otp_errors[$otp_message])) { ?>
                <div class="alert <?= $otp_message === 'wait' ? 'alert-info' : 'alert-danger' ?>" role="alert">
                    <?= $otp_errors[$otp_message] ?>
                    <?php if ($local && $otp_message === 'unavailable') { ?>
                        <div class="mt-2">Check the Gmail sender settings in <code>config.local.php</code>, then choose Send code.</div>
                    <?php } ?>
                </div>
            <?php } ?>

            <form action="/hospital/pages/verify_otp.php" method="post" id="verifyCode">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['login_csrf_token']) ?>">
                <label for="loginCode" class="visually-hidden">Six-digit verification code</label>
                <div class="digits">
                    <?php for ($i = 0; $i < 6; $i++) { ?><span aria-hidden="true"></span><?php } ?>
                    <input type="text" id="loginCode" name="otp" inputmode="numeric" autocomplete="one-time-code"
                           aria-describedby="otpHelp codeTime" pattern="[0-9]{6}" maxlength="6" required <?= $code_ready ? '' : 'disabled' ?>>
                </div>
                <p class="timer" id="codeTime"><?= $code_ready ? 'Code expires in ' . gmdate('i:s', $seconds) : 'Enter all six digits after receiving the email.' ?></p>
                <button class="primary" id="verifyButton" <?= $code_ready ? '' : 'hidden disabled' ?>>
                    Verify and sign in
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 12h17m-7-7 7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <form action="/hospital/pages/send_otp.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['login_csrf_token']) ?>">
                <button id="resendCode" class="<?= $code_ready ? 'resend' : 'primary' ?>"><?= $code_ready ? 'Resend code' : 'Send code' ?></button>
            </form>
            <button type="button" class="back" data-bs-toggle="modal" data-bs-target="#loginModal">&larr; Back to login</button>
        </div>
    </div>
</div>

<?php if ($code_ready) { ?>
<script>
(function () {
    const input = document.getElementById('loginCode');
    const boxes = document.querySelectorAll('#otpModal .digits span');
    const resend = document.getElementById('resendCode');
    const verify = document.getElementById('verifyButton');
    const timer = document.getElementById('codeTime');

    function highlightDigit() {
        const position = Math.min(input.selectionStart, 5);
        boxes.forEach((box, index) => box.classList.toggle('current', index === position));
    }
    input.addEventListener('input', function () {
        if (/\D/.test(input.value)) input.value = input.value.replace(/\D/g, '');
        highlightDigit();
    });
    input.addEventListener('paste', function (event) {
        const code = event.clipboardData.getData('text').replace(/\D/g, '');
        if (code.length === 6) {
            event.preventDefault();
            input.value = code;
            highlightDigit();
        }
    });
    input.addEventListener('keyup', highlightDigit);
    input.addEventListener('click', highlightDigit);
    highlightDigit();

    // PHP still checks the expiry and resend limit on the server.
    const start = Date.now();
    function updateTimer() {
        const elapsed = Math.floor((Date.now() - start) / 1000);
        const left = <?= $seconds ?> - elapsed;
        const wait = <?= $wait ?> - elapsed;
        if (left <= 0) {
            input.disabled = true;
            verify.hidden = verify.disabled = true;
            timer.textContent = 'Code expired. Request a new code.';
            resend.disabled = false;
            resend.className = 'primary';
            resend.textContent = 'Send code';
            clearInterval(clock);
            return;
        }
        timer.textContent = 'Code expires in ' + Math.floor(left / 60) + ':' + String(left % 60).padStart(2, '0');
        resend.disabled = wait > 0;
        resend.textContent = wait > 0 ? 'Resend code in ' + wait + 's' : 'Resend code';
    }
    const clock = setInterval(updateTimer, 1000);
    updateTimer();
})();
</script>
<?php } ?>
