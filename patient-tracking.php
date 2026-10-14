<?php
$pageTitle = "Live Order Tracking & OTP";
$activeNav = "tracking";
require_once("includes/head.php");
require_once("includes/patient-navbar.php");
?>

<main class="container">
    <div class="card grid-3" style="text-align: center;">
        <div><span class="badge badge-green">✓ 1. Pharmacist Approved</span></div>
        <div><span class="badge badge-blue">● 2. Courier En Route (3 mins)</span></div>
        <div><span class="badge">○ 3. Paper Rx &amp; OTP Handover</span></div>
    </div>

    <div class="grid-2">
        <div class="map-box">
            <strong>Live Courier GPS Map</strong>
            <p>Courier: Ahmed Al-Majali (Honda Civic • 42-89101)</p>
            <span class="badge badge-blue">❄️ Smart Pouch Temp: 4.1°C</span>
        </div>

        <div class="card">
            <span class="badge badge-blue">🔒 Two-Factor Handover Protocol</span>
            <h3 style="margin-top: 10px;">Your Delivery OTP Code</h3>
            <div class="otp-box">8492</div>
            <p style="margin-bottom: 8px;"><strong>Step 1:</strong> Hand your original physical paper prescription to Ahmed.</p>
            <p><strong>Step 2:</strong> Give Ahmed this 4-digit OTP code (<strong>8492</strong>) to unlock and receive your medication.</p>
        </div>
    </div>
</main>

<?php require_once("includes/footer.php"); ?>