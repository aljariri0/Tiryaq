<?php
$pageTitle = "Conditional Rx Checkout";
$activeNav = "results";
require_once("includes/head.php");
require_once("includes/patient-navbar.php");
?>

<main class="container">
    <form action="patient-tracking.php" method="GET" onsubmit="submitCheckoutForm(event)" class="grid-2">
        <!-- Left Column: Rx Upload & Address -->
        <div class="card">
            <h3>1. Upload Doctor's Prescription</h3>
            <div class="upload-box">
                <input type="file" id="rx-file" accept="image/*" onchange="previewPrescription(this)">
                <br><br>
                <span id="rx-upload-status" class="badge badge-green">Default Scan: rx_amman_clinic.jpg (Uploaded ✓)</span>
            </div>

            <div class="badge badge-yellow" style="display: block; padding: 12px; margin-bottom: 20px;">
                Legal Notice: The pharmacist will verify this photo now. Upon delivery, you MUST hand the original paper prescription to the courier.
            </div>

            <h3>2. Amman Delivery Address</h3>
            <div class="form-group" style="margin-top: 12px;">
                <label>Neighborhood &amp; Street</label>
                <input type="text" class="input" value="Abdoun, Princess Basma St., Building 14" required>
            </div>
            <div class="form-group">
                <label>Phone Number (Receives OTP)</label>
                <input type="text" class="input" value="+962 79 000 0000" required>
            </div>
        </div>

        <!-- Right Column: Summary -->
        <div class="card" style="height: fit-content;">
            <h3>Order Summary (Pharmacy One)</h3>
            <br>
            <p>Augmentin 1000mg (Rx): <strong>9.80 JOD</strong></p>
            <p>Verified Medical Courier Fee: <strong>1.50 JOD</strong></p>
            <hr style="margin: 12px 0; border: 0; border-top: 1px solid #e2e8f0;">
            <p style="font-size: 18px;"><strong>Total: 11.30 JOD</strong></p>
            <br>
            <label style="font-size: 13px; display: block; margin-bottom: 16px;">
                <input type="checkbox" id="confirm-paper-rx" checked>
                I confirm I have the original paper prescription ready to hand over to the courier.
            </label>
            <button type="submit" class="btn btn-primary btn-full">Submit to Pharmacist for Approval →</button>
        </div>
    </form>
</main>

<?php require_once("includes/footer.php"); ?>