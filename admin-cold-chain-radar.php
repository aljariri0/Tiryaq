<?php
$pageTitle = "Cold-Chain Radar";
$activePage = "radar";
$pageHeading = "Cold-Chain Telemetry Radar (2.0°C – 8.0°C)";
$badgeText = "❄️ All Smart-Coolers Active";
$badgeClass = "badge-blue";

require_once("includes/head.php");
?>

<div class="app-layout">
    <?php require_once("includes/admin-sidebar.php"); ?>

    <div class="main-content">
        <?php require_once("includes/admin-header.php"); ?>

        <div class="grid-2">
            <!-- Left Column: Fleet Radar Map -->
            <div class="map-box">
                <strong>Amman 5km Thermal Fleet Radar</strong>
                <span class="badge badge-green">❄️ SMART-BOX #104 (4.1°C) • Courier Ahmed</span>
                <span class="badge badge-yellow">⚠️ SMART-BOX #209 (7.3°C) • Courier Omar</span>
            </div>

            <!-- Right Column: Smart-Box Telemetry Cards -->
            <div>
                <div class="card">
                    <div style="display: flex; justify-content: space-between;">
                        <strong>SMART-BOX #104 (Order #PF-9042)</strong>
                        <span class="badge badge-green">❄️ 4.1°C Safe</span>
                    </div>
                    <p style="margin: 8px 0; font-size: 14px;">Cargo: Lantus SoloStar Insulin Pen • Courier: Ahmed M.</p>
                    <p style="font-size: 12px; color: #64748b;">Lid Seal: Locked until OTP • Battery: 94%</p>
                </div>

                <div class="card">
                    <div style="display: flex; justify-content: space-between;">
                        <strong>SMART-BOX #209 (Order #PF-9051)</strong>
                        <span class="badge badge-yellow">⚠️ 7.3°C Near Limit</span>
                    </div>
                    <p style="margin: 8px 0; font-size: 14px;">Cargo: Humira Biologic Pen • Courier: Omar K.</p>
                    <button type="button" class="btn btn-full" style="margin-top: 8px; background: #fef3c7; border-color: #fde68a; color: #92400e;" onclick="pingCourier('Omar K.', 'SMART-BOX #209')">
                        🔔 Ping Courier to Check Ice-Pack Seal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once("includes/footer.php"); ?>