<?php
if (!defined('ADMIN_PORTAL')) exit;

$reports = [
    'daily' => 'Daily appointments',
    'monthly' => 'Monthly appointments',
    'doctor' => 'Appointments by doctor',
    'department' => 'Appointments by department',
    'registrations' => 'Patient registrations',
    'cancelled' => 'Cancelled appointments'
];
$report = $_GET['report'] ?? 'monthly';
$from = $_GET['from'] ?? date('Y-01-01');
$to = $_GET['to'] ?? date('Y-12-31');

function validDate($date)
{
    if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) return false;
    $parts = explode('-', $date);
    return checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);
}

if (!is_string($report) || !isset($reports[$report]) || !validDate($from) || !validDate($to) || $from > $to) {
    $error = 'Choose a valid date range and report.';
    $report = 'monthly';
    $from = date('Y-01-01');
    $to = date('Y-12-31');
}

$groups = [
    'daily' => 'a.appointment_date',
    'monthly' => "DATE_FORMAT(a.appointment_date, '%Y-%m')",
    'doctor' => "CONCAT(d.name, ' (#', d.id, ')')",
    'department' => 'd.specialization'
];

if ($report === 'registrations') {
    $headings = ['Registration date', 'New patients'];
    $rows = query("SELECT DATE(registered_at), COUNT(*) FROM register
                   WHERE role = 'user' AND DATE(registered_at) BETWEEN ? AND ?
                   GROUP BY DATE(registered_at) ORDER BY 1", [$from, $to]);
} elseif ($report === 'cancelled') {
    $headings = ['Visit date', 'Time (IST)', 'Doctor', 'Department', 'Patient'];
    $rows = query("SELECT a.appointment_date, a.appointment_time, d.name, d.specialization, a.patient_name
                   FROM appointments a JOIN doctors d ON d.id = a.doctor_id
                   WHERE a.status = 'Cancelled' AND a.appointment_date BETWEEN ? AND ?
                   ORDER BY 1, 2", [$from, $to]);
} else {
    $headings = ['Group', 'Total', 'Pending', 'Confirmed', 'Cancelled', 'Completed'];
    $group = $groups[$report];
    $rows = query("SELECT $group, COUNT(*), SUM(a.status = 'Pending'), SUM(a.status = 'Confirmed'),
                          SUM(a.status = 'Cancelled'), SUM(a.status = 'Completed')
                   FROM appointments a JOIN doctors d ON a.doctor_id = d.id
                   WHERE a.appointment_date BETWEEN ? AND ?
                   GROUP BY 1 ORDER BY 1", [$from, $to]);
}

if (isset($_GET['csv']) && !$error) {
    header('Content-Type: text/csv; charset=UTF-8');
    header("Content-Disposition: attachment; filename=appointments-$report-$from-$to.csv");
    $file = fopen('php://output', 'w');
    fputcsv($file, $headings, ',', '"', '');
    while ($row = $rows->fetch_row()) {
        // Keep spreadsheet programs from interpreting names as formulas.
        foreach ($row as $key => $value) {
            if (preg_match('/^\s*[=+@-]/', (string) $value)) {
                $row[$key] = "'" . $value;
            }
        }
        fputcsv($file, $row, ',', '"', '');
    }
    fclose($file);
    exit;
}

$totals = array_fill_keys($statuses, 0);
foreach (query("SELECT status, COUNT(*) AS total FROM appointments WHERE appointment_date BETWEEN ? AND ?
                GROUP BY status", [$from, $to]) as $row) {
    if (isset($totals[$row['status']])) $totals[$row['status']] = $row['total'];
}
