<?php
$pageTitle = "Audit & Compliance";
$activePage = "audit";
$pageHeading = "MOH Audit & Chain-of-Custody Ledger";
$badgeText = "100% Inspection Ready";
$badgeClass = "badge-green";

require_once("includes/head.php");
?>

<div class="app-layout">
    <?php require_once("includes/admin-sidebar.php"); ?>

    <div class="main-content">
        <?php require_once("includes/admin-header.php"); ?>

        <div class="grid-3">
            <div class="card"><h4>Two-Factor Handover Match</h4><h2>99.9%</h2></div>
            <div class="card"><h4>Paper Scripts Archived</h4><h2>318</h2></div>
            <div class="card"><h4>Rejected / Flagged Scripts</h4><h2>6</h2></div>
        </div>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <h3>3-Stage Prescription Custody Log</h3>
                <button type="button" class="btn btn-primary" onclick="window.print()">📥 Export MOH Audit PDF</button>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Audit ID</th>
                        <th>Order &amp; Medication</th>
                        <th>Signing Pharmacist</th>
                        <th>Stage 1: Digital Scan</th>
                        <th>Stage 2: Doorstep OTP</th>
                        <th>Stage 3: Physical Paper Script</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#AUD-8821</td>
                        <td><strong>#PF-9038</strong> • Augmentin 1g</td>
                        <td>Dr. Tariq (#JO-8841)</td>
                        <td><a href="admin-rx-verification.php">View Scan.jpg</a></td>
                        <td><span class="badge badge-green">OTP #4912 Verified</span></td>
                        <td><span class="badge badge-green">✓ Archived in Binder #B4</span></td>
                    </tr>
                    <tr>
                        <td>#AUD-8822</td>
                        <td><strong>#PF-9042</strong> • Lantus Insulin</td>
                        <td>Dr. Tariq (#JO-8841)</td>
                        <td><a href="admin-rx-verification.php">View Scan.jpg</a></td>
                        <td><span class="badge badge-green">OTP #8492 Verified</span></td>
                        <td><span class="badge badge-yellow">⏳ In Courier Return Pouch</span></td>
                    </tr>
                    <tr>
                        <td>#AUD-8819</td>
                        <td><strong>#PF-9031</strong> • Amoclan 625mg</td>
                        <td>Dr. Sara (#JO-5512)</td>
                        <td><a href="admin-rx-verification.php">View Scan.jpg</a></td>
                        <td><span class="badge badge-red">Blocked</span></td>
                        <td><span class="badge badge-red">✕ Rejected: Missing Stamp</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once("includes/footer.php"); ?>