// 1. Prescription File Upload Preview (patient-checkout.php)
function previewPrescription(input) {
  var statusText = document.getElementById("rx-upload-status");
  if (input.files && input.files[0] && statusText) {
    statusText.innerHTML =
      "Selected File: <strong>" +
      input.files[0].name +
      "</strong> (Uploaded ✓)";
    statusText.className = "badge badge-green";
  }
}

// 2. Checkout Validation (patient-checkout.php)
function submitCheckoutForm(event) {
  var confirmPaper = document.getElementById("confirm-paper-rx");
  if (confirmPaper && !confirmPaper.checked) {
    event.preventDefault();
    alert(
      "Legal Requirement: Please confirm that you have the original paper prescription ready for the courier.",
    );
  }
}

// 3. Filter Orders Table by Tier (admin-fulfillment-board.php)
function filterOrders(tier) {
  var rows = document.querySelectorAll(".order-row");
  for (var i = 0; i < rows.length; i++) {
    var rowTier = rows[i].getAttribute("data-tier");
    if (tier === "all" || rowTier === tier) {
      rows[i].style.display = "";
    } else {
      rows[i].style.display = "none";
    }
  }
}

// 4. Pharmacist Rx Approval & OTP Generator (admin-rx-verification.php)
function approvePrescription() {
  var checks = document.querySelectorAll(".rx-check");
  for (var i = 0; i < checks.length; i++) {
    if (!checks[i].checked) {
      alert(
        "Please verify and check all clinical safety boxes before approving.",
      );
      return;
    }
  }
  var otp = Math.floor(1000 + Math.random() * 9000);
  alert(
    "Prescription Approved! Generated Handover OTP: #" +
      otp +
      "\nOrder dispatched to courier.",
  );
  window.location.href = "admin-audit-compliance.php";
}

function rejectPrescription() {
  var reason = prompt(
    "Enter rejection reason for the patient (e.g., Missing doctor stamp):",
  );
  if (reason) {
    alert("Prescription Rejected. Reason logged: " + reason);
    window.location.href = "admin-audit-compliance.php";
  }
}

// 5. Inventory Search & Availability Toggle (admin-inventory-stock.php)
function searchInventory() {
  var query = document.getElementById("inventory-search").value.toLowerCase();
  var rows = document.querySelectorAll(".inventory-row");
  for (var i = 0; i < rows.length; i++) {
    var text = rows[i].innerText.toLowerCase();
    rows[i].style.display = text.indexOf(query) > -1 ? "" : "none";
  }
}

function toggleStockStatus(button) {
  if (button.innerText === "Available") {
    button.innerText = "Hidden";
    button.className = "btn";
  } else {
    button.innerText = "Available";
    button.className = "btn btn-primary";
  }
}

// 6. Cold-Chain Courier Ping (admin-cold-chain-radar.php)
function pingCourier(courierName, boxId) {
  alert(
    "Alert sent to Courier " +
      courierName +
      ": Please check the ice-pack seal on " +
      boxId +
      " immediately.",
  );
}
