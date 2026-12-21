<?php if (!defined('ADMIN_PORTAL') && !defined('DOCTOR_PORTAL')) exit; ?>
<label>Doctor name
    <input name="name" required maxlength="100" value="<?= escape($doctor['name'] ?? '') ?>">
</label>
<label>Department / specialization
    <select name="department" required>
        <option value="">Select department</option>
        <?php foreach ($departments as $department) { ?>
            <option value="<?= $department['id'] ?>" <?= ($doctor['specialization'] ?? '') === $department['name'] ? 'selected' : '' ?>>
                <?= escape($department['name']) ?><?= $department['is_active'] ? '' : ' (inactive)' ?>
            </option>
        <?php } ?>
    </select>
</label>
<label>Qualification
    <input name="qualification" maxlength="100" required value="<?= escape($doctor['qualification'] ?? '') ?>">
</label>
<label>Experience in years
    <input type="number" name="experience" required min="0" max="100" value="<?= escape($doctor['experience'] ?? '') ?>">
</label>
<label>Consultation fee (₹)
    <input type="number" name="fees" required min="0" step="0.01" max="99999999.99" value="<?= escape($doctor['fees'] ?? '') ?>">
</label>
<label>Available days and hours
    <input name="availability" maxlength="100" required placeholder="Monday – Friday, 9 am to 4 pm" value="<?= escape($doctor['availability'] ?? '') ?>">
</label>
<label class="full">Photograph (optional, maximum 2 MB)
    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
</label>
