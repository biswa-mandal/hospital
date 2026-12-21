<?php if (!defined('ADMIN_PORTAL')) exit; ?>
<section class="panel">
    <h2><?= escape($_SESSION['user_name']) ?></h2>
    <p>Administrator · Account #<?= $admin_id ?></p>
    <form method="post" class="fields">
        <?php actionFields('save_profile'); ?>
        <label>Email address
            <input type="email" name="email" autocomplete="username" required maxlength="100" value="<?= escape($_SESSION['user_email']) ?>">
        </label>
        <label>Current password
            <input type="password" name="current_password" autocomplete="current-password" required>
        </label>
        <label>New password
            <input type="password" name="new_password" minlength="8" maxlength="72" autocomplete="new-password">
        </label>
        <label>Confirm new password
            <input type="password" name="confirm_password" minlength="8" maxlength="72" autocomplete="new-password">
        </label>
        <small class="full">Leave both new password fields blank to change only your email. Saving signs you out of other sessions.</small>
        <div><button>Update profile</button></div>
    </form>
</section>
