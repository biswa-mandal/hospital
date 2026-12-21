<?php
if (!defined('ADMIN_PORTAL')) exit;
$department = $selected ? oneRow("SELECT * FROM departments WHERE id = ?", [$selected]) : null;
$departments = query("SELECT * FROM departments ORDER BY name");
$doctors = query("SELECT id, name, specialization FROM doctors ORDER BY name");
$members = [];
foreach ($doctors as $doctor) {
    $members[$doctor['specialization']][] = $doctor;
}
?>
<section class="panel">
    <h2><?= $department ? 'Edit department' : 'Add department' ?></h2>
    <form method="post" class="fields">
        <?php actionFields('save_department', $department['id'] ?? 0); ?>
        <label>Name
            <input name="name" maxlength="100" required value="<?= escape($department['name'] ?? '') ?>">
        </label>
        <label>Description
            <textarea name="description" maxlength="500" rows="2"><?= escape($department['description'] ?? '') ?></textarea>
        </label>
        <div class="toolbar full">
            <button>Save department</button>
            <?php if ($department) { ?><a href="?section=departments">Cancel</a><?php } ?>
        </div>
    </form>
</section>
<p>To assign or move a doctor, select their name and change the department. Deactivation hides the department and its doctors from new bookings.</p>
<div class="columns">
    <?php foreach ($departments as $item) { ?>
        <section class="panel">
            <div class="row">
                <h2><?= escape($item['name']) ?></h2>
                <?php statusBadge($item['is_active'] ? 'Active' : 'Inactive'); ?>
            </div>
            <p><?= escape($item['description']) ?></p>
            <div class="toolbar">
                <?php foreach ($members[$item['name']] ?? [] as $doctor) { ?>
                    <a href="?section=doctors&amp;id=<?= $doctor['id'] ?>&amp;edit=1"><?= escape($doctor['name']) ?></a>
                <?php } ?>
            </div>
            <div class="toolbar">
                <a href="?section=departments&amp;id=<?= $item['id'] ?>">Edit department</a>
                <?php activeButton('department_active', $item); ?>
            </div>
        </section>
    <?php } ?>
</div>
