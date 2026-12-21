<?php
if (!defined('ADMIN_PORTAL')) exit;

$doctor = $selected ? oneRow("SELECT id, name, specialization, qualification, experience, fees,
                                     availability, image, account_id, email FROM doctors WHERE id = ?", [$selected]) : null;
if ($selected && !$doctor) {
    echo '<p>Doctor not found.</p>';
    return;
}

if (isset($_GET['edit'])) {
    $departments = query("SELECT * FROM departments WHERE is_active = 1 OR name = ? ORDER BY name", [$doctor['specialization'] ?? '']);
    $linked = !empty($doctor['account_id']);
    $email = $doctor['email'] ?? '';
    if ($error && ($_POST['action'] ?? '') === 'save_doctor') {
        foreach (['name', 'qualification', 'experience', 'fees', 'availability'] as $key) {
            if (is_string($_POST[$key] ?? null)) $doctor[$key] = $_POST[$key];
        }
        if (is_string($_POST['email'] ?? null)) $email = $_POST['email'];
        $department = oneRow("SELECT name FROM departments WHERE id = ?", [(int) ($_POST['department'] ?? 0)]);
        $doctor['specialization'] = $department['name'] ?? '';
    }
    ?>
    <section class="panel">
        <h2><?= $selected ? 'Edit doctor' : 'Add doctor' ?></h2>
        <form method="post" enctype="multipart/form-data" class="fields">
            <?php actionFields('save_doctor', $selected); ?>
            <input type="hidden" name="previous_account" value="<?= (int) ($doctor['account_id'] ?? 0) ?>">
            <?php include '../includes/doctor_form.php'; ?>
            <div class="full" id="doctor-login">
                <h2>Doctor login</h2>
                <small>The doctor signs in with this email and password to manage their assigned appointments.</small>
            </div>
            <label>Email
                <input type="email" name="email" maxlength="100" autocomplete="off"
                       value="<?= escape($email) ?>" <?= !$selected || $linked ? 'required' : '' ?>>
            </label>
            <label><?= $linked ? 'New password' : 'Password' ?>
                <input type="password" name="password" autocomplete="new-password" minlength="8"
                       maxlength="72" <?= !$selected ? 'required' : '' ?>>
                <small><?= $linked ? 'Leave blank to keep the current password.' : 'Use at least 8 characters.' ?></small>
            </label>
            <?php if ($selected && !$linked) { ?>
                <small class="full">Fill in both fields to create a login. If the doctor already registered, use Link doctor account on the listing.</small>
            <?php } ?>
            <div class="toolbar full"><button>Save doctor</button><a href="?section=doctors">Cancel</a></div>
        </form>
    </section>
    <?php
    return;
}

$doctors = query("SELECT d.id, d.name, d.image, d.specialization, d.qualification, d.experience, d.fees,
                         d.availability, d.is_active, d.account_id, d.email, departments.is_active AS department_active
                  FROM doctors d LEFT JOIN departments ON d.specialization = departments.name
                  WHERE (d.name LIKE ? OR d.specialization LIKE ?) AND (? = 0 OR d.id = ?)
                  ORDER BY d.name", [$like, $like, $selected, $selected]);
?>
<div class="row">
    <?php searchForm('Doctor or department'); ?>
    <a class="button" href="?section=doctors&amp;edit=1">+ Add doctor</a>
</div>
<div class="columns">
    <?php foreach ($doctors as $item) { ?>
        <article class="panel">
            <div class="person">
                <img src="../assets/<?= rawurlencode($item['image'] ?: 'doctor-placeholder.svg') ?>" alt="">
                <div>
                    <h2><a href="?section=doctors&amp;id=<?= $item['id'] ?>"><?= escape($item['name']) ?></a></h2>
                    <?= escape($item['specialization']) ?>
                    <small><?= escape($item['qualification']) ?></small>
                    <small>Doctor ID <?= (int) $item['id'] ?><?= $item['account_id'] ? ' · Account ID ' . (int) $item['account_id'] : '' ?></small>
                </div>
            </div>
            <p><?= (int) $item['experience'] ?> years of experience · ₹<?= number_format((float) $item['fees'], 2) ?></p>
            <p><?= escape($item['availability']) ?></p>
            <div class="toolbar">
                <?php statusBadge(!$item['is_active'] ? 'Inactive' : ($item['department_active'] ? 'Active' : 'Department inactive')); ?>
                <a href="?section=doctors&amp;id=<?= $item['id'] ?>&amp;edit=1">Edit</a>
                <?php activeButton('doctor_active', $item); ?>
            </div>
            <?php if ($item['account_id']) { ?>
                <small>Doctor login · <?= escape($item['email']) ?></small>
            <?php } else { ?>
                <p><a class="button secondary" href="?section=doctors&amp;id=<?= $item['id'] ?>&amp;edit=1#doctor-login">Set up login</a></p>
                <details>
                    <summary>Link doctor account</summary>
                    <p>Verify the doctor's identity first. This grants access to this listing's bookings.</p>
                    <form method="post">
                        <?php actionFields('link_doctor', $item['id']); ?>
                        <label>Registered doctor email
                            <input type="email" name="email" required maxlength="100">
                        </label>
                        <div class="toolbar"><button>Link account</button></div>
                    </form>
                </details>
            <?php } ?>
        </article>
    <?php } ?>
</div>
<?php if (!$doctors->num_rows) { ?><p>No doctors found.</p><?php } ?>
