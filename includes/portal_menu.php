<?php
if (!defined('ADMIN_PORTAL') && !defined('DOCTOR_PORTAL')) exit;
$portal = defined('DOCTOR_PORTAL') ? 'doctor_dashboard.php' : 'admin.php';
$icons = [
    'requests' => 'M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18 M12 7v5l3 2',
    'schedule' => 'M4 5h16v16H4z M4 10h16 M8 3v4 M16 3v4 M8 15h8',
    'dashboard' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
    'appointments' => 'M4 5h16v16H4z M4 10h16 M8 3v4 M16 3v4 M9 15l2 2 4-4',
    'doctors' => 'M4 3v6a5 5 0 0 0 10 0V3 M3 3h3 M12 3h3 M9 14v2a5 5 0 0 0 10 0v-3 M19 9a2 2 0 1 0 0 4a2 2 0 1 0 0-4',
    'patients' => 'M9 4a4 4 0 1 0 0 8a4 4 0 1 0 0-8 M2 20a7 6 0 0 1 14 0 M16 5a3 3 0 0 1 0 6 M17 14q5 1 5 6',
    'departments' => 'M4 21V3h16v18 M2 21h20 M12 6v6 M9 9h6 M10 21v-5h4v5',
    'messages' => 'M3 5h18v14H3z M3 6l9 7 9-7',
    'reports' => 'M3 3v18h18 M8 16v-5 M13 16V5 M18 16V9',
    'settings' => 'M3 6h7 M14 6h7 M3 12h2 M9 12h12 M3 18h12 M19 18h2 M10 4h4v4h-4z M5 10h4v4H5z M15 16h4v4h-4z',
    'profile' => 'M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18 M12 6a3 3 0 1 0 0 6a3 3 0 1 0 0-6 M6 18a6 4 0 0 1 12 0'
];

?>
<aside>
    <a class="brand" href="<?= $portal ?>">
        <img src="../assets/<?= rawurlencode($hospital['logo']) ?>" alt="">
        <span><?= escape($hospital['name']) ?><small>A Healthier Tomorrow</small></span>
    </a>
    <button class="menu-button" type="button" aria-expanded="false" aria-controls="portal-menu"
            onclick="this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') !== 'true')">Menu &#9662;</button>
    <nav aria-label="Portal navigation" id="portal-menu">
        <?php foreach ($menu as $page => $label) { ?>
            <a href="<?= $portal ?>?section=<?= $page ?>" <?= $section === $page ? 'aria-current="page"' : '' ?>>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
                    <path d="<?= $icons[$page] ?>"/>
                </svg>
                <?= escape($label) ?>
            </a>
        <?php } ?>
    </nav>
    <div class="side-links">
        <a href="../index.php">View Website &#8599;</a>
        <form action="logout.php" method="post">
            <?php csrfField(); ?>
            <button>Logout</button>
        </form>
    </div>
</aside>
