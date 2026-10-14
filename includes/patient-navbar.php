<?php
if (!isset($activeNav)) {
    $activeNav = "";
}
?>
<header class="navbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="patient-home.php" style="font-size: 20px; font-weight: bold; color: #0f766e;">
            <span class="brand-icon">+</span> PharmaFind
        </a>
        <span class="badge badge-green">📍 Amman, 5th Circle (5km Radar)</span>
    </div>

    <nav class="nav-links">
        <a href="patient-home.php" class="<?php echo $activeNav === 'home' ? 'active' : ''; ?>">Search</a>
        <a href="patient-results.php" class="<?php echo $activeNav === 'results' ? 'active' : ''; ?>">Nearby Stock</a>
        <a href="patient-tracking.php" class="<?php echo $activeNav === 'tracking' ? 'active' : ''; ?>">Track Order (#PF-9042)</a>
        <a href="login.php" class="btn">Logout</a>
    </nav>
</header>