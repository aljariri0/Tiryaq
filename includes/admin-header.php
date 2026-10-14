<?php
if (!isset($pageHeading)) {
    $pageHeading = "Fulfillment Operations";
}
if (!isset($badgeText)) {
    $badgeText = "5km Amman Radar Online";
}
if (!isset($badgeClass)) {
    $badgeClass = "badge-green";
}
?>
<header class="admin-header">
    <h2><?php echo htmlspecialchars($pageHeading); ?></h2>
    <div>
        <span class="badge <?php echo htmlspecialchars($badgeClass); ?>">
            <?php echo htmlspecialchars($badgeText); ?>
        </span>
    </div>
</header>