<?php if (!defined('ADMIN_PORTAL')) exit; ?>
<section class="panel">
    <div class="person">
        <img src="../assets/<?= rawurlencode($hospital['logo']) ?>" alt="Hospital logo">
        <h2>Public hospital information</h2>
    </div>
    <form method="post" class="fields" enctype="multipart/form-data">
        <?php actionFields('save_settings'); ?>
        <label>Hospital name
            <input name="name" value="<?= escape($hospital['name']) ?>" required maxlength="120">
        </label>
        <label>Replace logo (optional, maximum 2 MB)
            <input type="file" name="photo" accept="image/png,image/jpeg,image/webp">
        </label>
        <label class="full">Address
            <input name="address" value="<?= escape($hospital['address']) ?>" required maxlength="255">
        </label>
        <label>Contact number
            <input name="phone" type="tel" value="<?= escape($hospital['phone']) ?>" required maxlength="30">
        </label>
        <label>Email address
            <input name="email" type="email" value="<?= escape($hospital['email']) ?>" required maxlength="100">
        </label>
        <label>Opening hours
            <input name="opening_hours" value="<?= escape($hospital['opening_hours']) ?>" required maxlength="120">
        </label>
        <label>Emergency phone
            <input name="emergency_phone" type="tel" value="<?= escape($hospital['emergency_phone']) ?>" required maxlength="30">
        </label>
        <div class="toolbar full">
            <button>Save settings</button>
            <a href="?section=profile">Change admin password</a>
        </div>
    </form>
</section>
