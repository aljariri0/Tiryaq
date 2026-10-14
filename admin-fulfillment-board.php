<?php
$pageTitle = "Fulfillment Board";
$activePage = "board";
$pageHeading = "Fulfillment Board";
$badgeText = "● 5km Amman Radar Online";
$badgeClass = "badge-green";

require_once("includes/head.php");
?>

<div class="app-layout">
    <?php require_once("includes/admin-sidebar.php"); ?>

    <div class="main-content">
        <?php require_once("includes/admin-header.php"); ?>

        <div class="grid-3">
            <div class="card"><h4>Pending Rx Sign-Off</h4><h2>3</h2></div>
            <div class="card"><h4>Couriers En Route</h4><h2>8</h2></div>
            <div class="card"><h4>Completed Handovers Today</h4><h2>42</h2></div>
        </div>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h3>Incoming 5km Orders Queue</h3>
                <div class="filter-bar" style="margin-bottom: 0;">
                    <button type="button" class="btn btn-primary" onclick="filterOrders('all')">All</button>
                    <button type="button" class="btn" onclick="filterOrders('rx')">Rx Only</button>
                    <button type="button" class="btn" onclick="filterOrders('otc')">OTC Only</button>
                </div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Distance</th>
                        <th>Medication</th>
                        <th>Tier</th>
                        <th>Handover Protocol</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="order-row" data-tier="rx">
                        <td><strong>#PF-9042</strong></td>
                        <td>1.8 km (5th Circle)</td>
                        <td>Augmentin 1000mg</td>
                        <td><span class="badge badge-yellow">Rx Required</span></td>
                        <td>Paper Rx + OTP</td>
                        <td>Awaiting Pharmacist</td>
                        <td><a href="admin-rx-verification.php" class="btn btn-primary">Verify Rx →</a></td>
                    </tr>
                    <tr class="order-row" data-tier="rx">
                        <td><strong>#PF-9045</strong></td>
                        <td>1.1 km (Abdoun)</td>
                        <td>Lantus Insulin Pen</td>
                        <td><span class="badge badge-blue">Cold-Chain Rx</span></td>
                        <td>Box #104 + OTP</td>
                        <td>Packing Pouch</td>
                        <td><a href="admin-cold-chain-radar.php" class="btn">Track Box</a></td>
                    </tr>
                    <tr class="order-row" data-tier="otc">
                        <td><strong>#PF-9039</strong></td>
                        <td>2.4 km (Sweifieh)</td>
                        <td>Panadol Extra 500mg</td>
                        <td><span class="badge badge-green">OTC Direct</span></td>
                        <td>Standard Drop-Off</td>
                        <td>Courier En Route</td>
                        <td><span class="badge badge-green">OTP #8492 Active</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once("includes/footer.php"); ?>