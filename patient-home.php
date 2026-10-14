<?php
$pageTitle = "Patient Home & Search";
$activeNav = "home";
require_once("includes/head.php");
require_once("includes/patient-navbar.php");
?>

<main class="container">
    <div class="card">
        <h2>Find &amp; Order Medicines Within 5km</h2>
        <p style="color: #475569; font-size: 14px;">Instant delivery for everyday OTC medicines and compliant doorstep handover for prescriptions.</p>
        <form action="patient-results.php" method="GET" class="grid-2" style="margin-top: 14px;">
            <input type="text" name="q" class="input" placeholder="Search Panadol, Augmentin 1g, Lantus Insulin...">
            <button type="submit" class="btn btn-primary">Search 5km Radar</button>
        </form>
    </div>

    <div class="card">
        <h3>Have a Doctor's Prescription?</h3>
        <div class="upload-box">
            <p>Upload a photo of your prescription for pharmacist review. You will hand the original paper to the courier at your door.</p>
            <br>
            <a href="patient-checkout.php" class="btn btn-primary">Upload Prescription Photo</a>
        </div>
    </div>

    <div class="grid-4">
        <div class="card">
            <strong>Painkillers &amp; Flu</strong><br><br>
            <span class="badge badge-green">🟢 OTC Direct</span>
        </div>
        <div class="card">
            <strong>Antibiotics &amp; Chronic</strong><br><br>
            <span class="badge badge-yellow">🟡 Rx Required</span>
        </div>
        <div class="card">
            <strong>Insulin &amp; Cold-Chain</strong><br><br>
            <span class="badge badge-blue">❄️ 2°C – 8°C Box</span>
        </div>
        <div class="card">
            <strong>Vitamins &amp; Care</strong><br><br>
            <span class="badge badge-green">🟢 OTC Direct</span>
        </div>
    </div>
</main>

<?php require_once("includes/footer.php"); ?>