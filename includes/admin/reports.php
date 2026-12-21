<?php if (!defined('ADMIN_PORTAL')) exit; ?>
<form class="toolbar no-print" method="get">
    <input type="hidden" name="section" value="reports">
    <label>Report
        <select name="report">
            <?php foreach ($reports as $key => $label) { ?>
                <option value="<?= $key ?>" <?= $report === $key ? 'selected' : '' ?>><?= escape($label) ?></option>
            <?php } ?>
        </select>
    </label>
    <label>From <input type="date" name="from" value="<?= $from ?>" required></label>
    <label>To <input type="date" name="to" value="<?= $to ?>" required></label>
    <button>Show report</button>
</form>
<?php if ($report !== 'registrations') chart('Appointment status for the selected dates', $totals); ?>
<section class="panel">
    <div class="row">
        <div>
            <h2><?= escape($reports[$report]) ?></h2>
            <?= $from ?> to <?= $to ?>
        </div>
        <div class="toolbar no-print">
            <a class="button" href="?section=reports&amp;report=<?= $report ?>&amp;from=<?= $from ?>&amp;to=<?= $to ?>&amp;csv=1">Download CSV</a>
            <button class="secondary" onclick="window.print()">Print / Save PDF</button>
        </div>
    </div>
    <?php if ($report === 'registrations') { ?><p>Accounts with unknown registration dates are excluded.</p><?php } ?>
    <div class="scroll">
        <table>
            <thead><tr><?php foreach ($headings as $heading) { ?><th><?= escape($heading) ?></th><?php } ?></tr></thead>
            <tbody>
            <?php while ($row = $rows->fetch_row()) { ?>
                <tr><?php foreach ($row as $value) { ?><td><?= escape($value) ?></td><?php } ?></tr>
            <?php } ?>
            </tbody>
        </table>
        <?php if (!$rows->num_rows) { ?><p>No records in this date range.</p><?php } ?>
    </div>
</section>
