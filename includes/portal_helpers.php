<?php
if (!defined('ADMIN_PORTAL') && !defined('DOCTOR_PORTAL')) exit;

function escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Placeholders keep form values separate from the SQL instructions.
function query($sql, $values = [])
{
    global $conn;
    return mysqli_execute_query($conn, $sql, $values);
}

function oneRow($sql, $values = [])
{
    return query($sql, $values)->fetch_assoc();
}

function csrfField()
{
    echo '<input type="hidden" name="csrf_token" value="' . escape($_SESSION['login_csrf_token']) . '">';
}

function actionFields($action, $id = 0)
{
    csrfField();
    echo '<input type="hidden" name="action" value="' . escape($action) . '">';
    echo '<input type="hidden" name="id" value="' . (int) $id . '">';
}

function searchForm($placeholder)
{
    global $section, $search, $statuses;
    ?>
    <form method="get" class="toolbar no-print">
        <input type="hidden" name="section" value="<?= escape($section) ?>">
        <input type="search" name="search" placeholder="<?= escape($placeholder) ?>" aria-label="<?= escape($placeholder) ?>" value="<?= escape($search) ?>">
        <?php if ($section === 'appointments') { ?>
            <select name="status" aria-label="Filter by status">
                <option value="">All statuses</option>
                <?php foreach ($statuses as $status) { ?>
                    <option <?= ($_GET['status'] ?? '') === $status ? 'selected' : '' ?>><?= $status ?></option>
                <?php } ?>
            </select>
        <?php } ?>
        <button>Search</button>
        <a href="?section=<?= escape($section) ?>">Clear</a>
    </form>
    <?php
}

function statusBadge($status)
{
    $class = strtolower((string) $status);
    echo '<span class="badge ' . escape($class) . '">' . escape($status ?? 'Unknown') . '</span>';
}

function appointmentTime($row)
{
    return date('d M Y · g:i A', strtotime($row['appointment_date'] . ' ' . $row['appointment_time']));
}

function activeButton($type, $row)
{
    ?>
    <form method="post">
        <?php actionFields($type, $row['id']); ?>
        <button class="secondary" name="active" value="<?= $row['is_active'] ? 0 : 1 ?>">
            <?= $row['is_active'] ? 'Deactivate' : 'Activate' ?>
        </button>
    </form>
    <?php
}

function chart($title, $values)
{
    $maximum = max(1, ...array_values($values));
    ?>
    <section class="panel chart">
        <h2><?= escape($title) ?></h2>
        <?php foreach ($values as $label => $number) { ?>
            <div class="bar">
                <span><?= escape($label) ?></span>
                <div><i style="width:<?= round(100 * $number / $maximum, 2) ?>%"></i></div>
                <b><?= (int) $number ?></b>
            </div>
        <?php } ?>
    </section>
    <?php
}
