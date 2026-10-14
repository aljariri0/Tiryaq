<?php
$pageTitle = "Rx Verification";
$activePage = "rx";
$pageHeading = "Rx Verification — Order #PF-9042";
$badgeText = "Pending Pharmacist Sign-Off";
$badgeClass = "badge-yellow";

require_once("includes/head.php");
?>

<div class="app-layout">
    <?php require_once("includes/admin-sidebar.php"); ?>

    <div class="main-content">
        <?php require_once("includes/admin-header.php"); ?>

        <div class="grid-2">
            <!-- Left Column: Uploaded Prescription Photo -->
            <div class="card">
                <h3>Uploaded Doctor Prescription</h3>
                <div class="map-box" style="margin-top: 12px;">
                    <strong>[Scanned Prescription Image: rx_amman_clinic.jpg]</strong>
                    <span class="badge badge-green">AI OCR Match: Augmentin 1000mg (14 Tabs)</span>
                    <span class="badge badge-blue">Prescriber: Dr. Rami Al-Khatib (Stamp Verified ✓)</span>
                </div>
            </div>

            <!-- Right Column: Clinical Checklist -->
            <div class="card">
                <h3>Pharmacist Clinical Sign-Off</h3>
                <p style="font-size: 14px; color: #475569; margin: 8px 0 16px;">
                    Patient: Issa Mohammad A. (1.8 km away) • Stock: Aisle 4 (9.80 JOD)
                </p>

                <div class="form-group">
                    <label><input type="checkbox" class="rx-check" checked> Official JMA doctor stamp and signature are clear</label>
                </div>
                <div class="form-group">
                    <label><input type="checkbox" class="rx-check" checked> Dosage strength (1000mg) matches dispensed box</label>
                </div>
                <div class="form-group">
                    <label><input type="checkbox" class="rx-check" checked> Require courier to collect physical paper script at door</label>
                </div>

                <div class="badge badge-yellow" style="display: block; padding: 10px; margin: 16px 0;">
                    Approving generates a 4-digit doorstep OTP and logs your license (#JO-8841).
                </div>

                <button type="button" class="btn btn-primary btn-full" onclick="approvePrescription()">
                    ✓ Approve Rx &amp; Generate OTP
                </button>
                <br><br>
                <button type="button" class="btn btn-danger btn-full" onclick="rejectPrescription()">
                    ✕ Reject Prescription
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once("includes/footer.php"); ?>