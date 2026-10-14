<?php
$pageTitle = "Inventory & Stock";
$activePage = "inventory";
$pageHeading = "Inventory & 5km Radar Stock";
$badgeText = "POS Synced";
$badgeClass = "badge-green";

require_once("includes/head.php");
?>

<div class="app-layout">
    <?php require_once("includes/admin-sidebar.php"); ?>

    <div class="main-content">
        <?php require_once("includes/admin-header.php"); ?>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <input type="text" id="inventory-search" class="input" placeholder="Search by medication name or JFDA SKU..." onkeyup="searchInventory()" style="max-width: 360px;">
                <button type="button" class="btn btn-primary" onclick="alert('Add Medication Modal')">+ Add Medication</button>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>JFDA SKU</th>
                        <th>Medication Name</th>
                        <th>Safety Tier</th>
                        <th>Storage</th>
                        <th>Stock Qty</th>
                        <th>JFDA Price</th>
                        <th>5km Radar Broadcast</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="inventory-row">
                        <td>JFDA-1042</td>
                        <td><strong>Panadol Extra 500mg</strong></td>
                        <td><span class="badge badge-green">OTC Direct</span></td>
                        <td>Ambient</td>
                        <td>85 Boxes</td>
                        <td>2.10 JOD</td>
                        <td><button type="button" class="btn btn-primary" onclick="toggleStockStatus(this)">Available</button></td>
                    </tr>
                    <tr class="inventory-row">
                        <td>JFDA-2091</td>
                        <td><strong>Augmentin 1000mg</strong></td>
                        <td><span class="badge badge-yellow">Rx Required</span></td>
                        <td>Ambient</td>
                        <td>19 Boxes</td>
                        <td>9.80 JOD</td>
                        <td><button type="button" class="btn btn-primary" onclick="toggleStockStatus(this)">Available</button></td>
                    </tr>
                    <tr class="inventory-row">
                        <td>JFDA-4410</td>
                        <td><strong>Lantus SoloStar Insulin</strong></td>
                        <td><span class="badge badge-blue">Cold-Chain Rx</span></td>
                        <td>2°C – 8°C</td>
                        <td>12 Pens</td>
                        <td>28.50 JOD</td>
                        <td><button type="button" class="btn btn-primary" onclick="toggleStockStatus(this)">Available</button></td>
                    </tr>
                    <tr class="inventory-row">
                        <td>JFDA-9901</td>
                        <td><strong>Lyrica 75mg (Controlled)</strong></td>
                        <td><span class="badge badge-red">Restricted</span></td>
                        <td>Locked Vault</td>
                        <td>5 Boxes</td>
                        <td>16.00 JOD</td>
                        <td><span class="badge badge-red">Courier Blocked</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once("includes/footer.php"); ?>