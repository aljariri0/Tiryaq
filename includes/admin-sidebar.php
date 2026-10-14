<?php
if (!isset($activePage)) {
    $activePage = "board";
}
?>
<aside class="sidebar">
    <div>
        <a href="admin-fulfillment-board.php" class="brand-box">
            <span class="brand-icon">+</span>
            <span>Pharma<span style="color: #0f766e;">Find</span></span>
        </a>

        <div class="sidebar-title">FULFILLMENT OPERATIONS</div>

        <ul class="sidebar-menu">
            <li>
                <a href="admin-fulfillment-board.php" class="<?php echo $activePage === 'board' ? 'active' : ''; ?>">
                    🚚 Fulfillment Board
                </a>
            </li>
            <li>
                <a href="admin-rx-verification.php" class="<?php echo $activePage === 'rx' ? 'active' : ''; ?>">
                    ☑️ Rx Verification
                </a>
            </li>
            <li>
                <a href="admin-inventory-stock.php" class="<?php echo $activePage === 'inventory' ? 'active' : ''; ?>">
                    📦 Inventory &amp; Stock
                </a>
            </li>
            <li>
                <a href="admin-audit-compliance.php" class="<?php echo $activePage === 'audit' ? 'active' : ''; ?>">
                    ⚖️ Audit &amp; Compliance
                </a>
            </li>
            <li>
                <a href="admin-cold-chain-radar.php" class="<?php echo $activePage === 'radar' ? 'active' : ''; ?>">
                    🧭 Cold-Chain Radar
                </a>
            </li>
        </ul>
    </div>

    <div class="card" style="margin-bottom: 0; padding: 12px; background-color: #f8fafc;">
        <strong>Dr. Tariq Al-Khatib</strong>
        <p style="font-size: 12px; color: #64748b;">Pharmacy One • License #JO-8841</p>
        <a href="login.php" style="font-size: 12px; display: inline-block; margin-top: 6px;">Sign Out →</a>
    </div>
</aside>