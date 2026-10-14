<?php
$pageTitle = "Login";
require_once("includes/head.php");
?>

<main class="container" style="margin-top: 40px;">
    <div style="text-align: center; margin-bottom: 24px;">
        <h1><span class="brand-icon">+</span> PharmaFind</h1>
        <p>Smart Medicine Delivery &amp; Conditional Prescription Handover (Amman)</p>
    </div>

    <div class="grid-2">
        <!-- Patient Login Card -->
        <div class="card">
            <span class="badge badge-green">Patient Portal (B2C)</span>
            <h2 style="margin: 10px 0;">Patient Sign In</h2>
            <p style="margin-bottom: 16px; font-size: 14px; color: #475569;">Search nearby pharmacies for OTC delivery or upload a doctor's prescription.</p>

            <form action="patient-home.php" method="GET">
                <div class="form-group">
                    <label>Email or Jordan Phone Number</label>
                    <input type="text" class="input" placeholder="issa@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="input" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Login as Patient →</button>
            </form>
        </div>

        <!-- Pharmacy Owner Login Card -->
        <div class="card">
            <span class="badge badge-blue">Pharmacy Partner &amp; Admin (B2B)</span>
            <h2 style="margin: 10px 0;">Pharmacy Owner Sign In</h2>
            <p style="margin-bottom: 16px; font-size: 14px; color: #475569;">Access your Fulfillment Board, verify prescriptions, and manage 5km stock.</p>

            <form action="admin-fulfillment-board.php" method="GET">
                <div class="form-group">
                    <label>Work Email or MOH License ID</label>
                    <input type="text" class="input" placeholder="#JO-8841" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="input" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Access Fulfillment Dashboard →</button>
            </form>
        </div>
    </div>
</main>

<?php require_once("includes/footer.php"); ?>