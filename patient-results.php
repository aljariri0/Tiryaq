<?php
$pageTitle = "5km Radar Results";
$activeNav = "results";
$searchQuery = isset($_GET['q']) && $_GET['q'] !== '' ? $_GET['q'] : 'Augmentin 1g / Painkillers';

require_once("includes/head.php");
require_once("includes/patient-navbar.php");
?>

<main class="container">
    <div style="margin-bottom: 16px;">
        <h2>Results for: "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
        <p style="font-size: 14px; color: #475569;">Showing stocked pharmacies within 5km of 5th Circle, Amman.</p>
    </div>

    <div class="grid-2">
        <!-- Left Column: Pharmacy Cards -->
        <div>
            <div class="card">
                <strong>Rawhi Pharmacy (1.2 km • 8 mins)</strong>
                <p style="margin: 6px 0;">Panadol Extra 500mg — <strong>2.10 JOD</strong></p>
                <span class="badge badge-green">🟢 OTC - Direct Doorstep Delivery</span>
                <br><br>
                <a href="patient-checkout.php?type=otc" class="btn btn-primary">Order Instant Delivery</a>
            </div>

            <div class="card">
                <strong>Pharmacy One - Abdoun (2.4 km • 12 mins)</strong>
                <p style="margin: 6px 0;">Augmentin 1000mg (14 Tabs) — <strong>9.80 JOD</strong></p>
                <span class="badge badge-yellow">🟡 Rx - Prescription Required</span>
                <p style="font-size: 12px; color: #475569; margin-top: 6px;">Requires photo upload now + physical paper handover to courier.</p>
                <br>
                <a href="patient-checkout.php?type=rx" class="btn btn-primary">Upload Rx &amp; Reserve</a>
            </div>

            <div class="card">
                <strong>Lyrica 75mg (Controlled Medication)</strong>
                <p style="font-size: 12px; color: #be123c; margin: 6px 0;">Cannot be delivered by courier under MOH rules.</p>
                <span class="badge badge-red">🔴 Restricted - Hospital Dispensation Only</span>
            </div>
        </div>

        <!-- Right Column: Map Box -->
        <div class="map-box">
            <strong>5km Amman Radar Map</strong>
            <span class="badge badge-blue">📍 You: Amman, 5th Circle</span>
            <span class="badge badge-green">Pin 1: Rawhi Pharmacy (1.2 km)</span>
            <span class="badge badge-yellow">Pin 2: Pharmacy One - Abdoun (2.4 km)</span>
        </div>
    </div>
</main>

<?php require_once("includes/footer.php"); ?>