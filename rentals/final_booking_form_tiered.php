
<?php
include '../connect.php';
//$conn = new mysqli("localhost", "watson_pymesweb", "Wickedwat1977lola@", "watson_costaricacaribbean");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$items = $conn->query("SELECT * FROM items ");
$all_items = [];
while ($item = $items->fetch_assoc()) {
    $itemID = $item['ItemID'];
    $item['prices'] = [];
    $pricing = $conn->query("SELECT * FROM itempricing WHERE ItemID = $itemID");
    while ($row = $pricing->fetch_assoc()) {
        $item['prices'][] = $row;
    }
    $all_items[] = $item;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17842239931"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17842239931');
</script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <title>Book Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="../css/style.css" />
  <link href="../css/styleblog.css" rel="stylesheet" type="text/css"/>
  <style>
        body{
            font-size: 20px !important;
        }
        html{
            font-size: 20px !important;
        }
        
 
    .item-card {
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .item-card img {
      height: 140px;
      object-fit: cover;
      border-radius: 4px;
      margin-bottom: 10px;
    }

    .item-card strong {
      font-size: 1rem;
    }

    @media (max-width: 575.98px) {
      .item-card {
        padding: 10px;
      }
      .item-card select {
        font-size: 0.9rem;
      }
      .form-control, .form-select {
        font-size: 1rem;
        padding: 10px;
        margin-bottom: 10px;
      }
    }
  </style>
</head>
<body class="bg-light">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5WJG29X8"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
        <div class="gtranslate_wrapper"></div>
<script>window.gtranslateSettings = {"default_language":"en","languages":["en","fr","it","de","es"],"wrapper_selector":".gtranslate_wrapper","switcher_horizontal_position":"right","switcher_vertical_position":"top","alt_flags":{"en":"usa","es":"colombia"}}</script>
<script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer></script>

<header class="site-header">
    <?php
    include '../header.php';
    ?>

  <!-- NAV OMITTED FOR BREVITY -->
</header>

<div class="container mt-5">
  <div class="card shadow p-4">
    <h2 class="mb-4 text-primary">📆 Reserve Your Rental</h2>
    <form action="process_booking.php" method="POST">
 

      <h3>🧳 Choose Your Items</h3>
      <br>

      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 mb-4">
        <?php foreach ($all_items as $item): ?>
        <div class="col text-center border p-2 item-card">
          <img src="../caribe_vibes_rental_site/img/<?= $item['ImageURL'] ?>" style="max-width:100%;" /><br/>
          <strong><?= $item['Name'] ?></strong>
          <select class="form-select mt-2 item-qty" data-prices='<?= json_encode($item["prices"]) ?>' name="item_qty[<?= $item['ItemID'] ?>]">
            <option value="">QTY</option>
            <?php for ($i = 1; $i <= $item['QtyAvailable']; $i++): ?>
              <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
          </select>

          <select class="form-select mt-2 item-duration" data-item-id="<?= $item['ItemID'] ?>" name="item_duration[<?= $item['ItemID'] ?>]">
            <option value="">-- Duration --</option>
            <?php foreach ($item['prices'] as $price): ?>
              <option value="<?= $price['DurationHours'] ?>" data-price="<?= $price['Price'] ?>">
                <?= $price['DurationLabel'] ?> - ₡<?= number_format($price['Price']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endforeach; ?>
      </div>
      <div aligh="center">
      <h3>User Information</h3>
      </div><br>
     <div class="row mb-3">
        <div class="col-12 col-md-4">Full Name:<input class="form-control" name="FullName" placeholder="Full Name" required/></div>
        <div class="col-12 col-md-4">Email:<input class="form-control" name="email" placeholder="Email" required/></div>
        <div class="col-12 col-md-4">Phone:<input class="form-control" name="Phone" placeholder="Phone" required/></div>
      </div>
      <div class="row mb-3">
        <div class="col-12 col-md-6">ID Number<input class="form-control" name="IDPassport" placeholder="ID / Passport" required/></div>
        <div class="col-12 col-md-6">Lodging<input class="form-control" name="Lodging" placeholder="Lodging or Hotel Name" required/></div>
      </div>
         <div class="row mb-4">
        <div class="col-md-6">
          <label>Do you want it delivered?</label>
          <select class="form-select" id="deliverySelect" name="delivery">
            <option value="no">No</option>
            <option value="yes">Yes (Free Delivery)</option>
          </select>
          <small id="freeDeliveryMsg" style="color: red; display: none;">
            Delivery time will be set automatically starting at 9:00 AM. If the request is made after 4 PM, it will begin the next day at 9:00 AM.
          </small>
        </div>
        <div class="col-md-6" id="deliveryTimeField" style="display:none;">
          <label>Delivery Time (auto set from start):</label>
          <input class="form-control" id="deliveryTime" name="delivery_time" readonly type="text"/>
        </div>
      </div>
      <div class="row mb-4">
        <div class="col-md-6">
          <label>Start Time:</label>
          <input class="form-control" id="startTime" name="start" required type="datetime-local"/>
          <div id="rentalSummary" class="mt-3 mb-3"></div>
        </div>
      </div>

      <div class="mb-3">
        <label>Deposit Type:</label>
        <select class="form-select" name="deposit_type">
          <option value="passport">Passport</option>
          <option value="license">Driver License</option>
          <option value="cash">Cash</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Additional Comments:</label>
        <textarea class="form-control" name="comments" rows="3" placeholder="Any special requests or notes..."></textarea>
      </div>

      <div class="text-end">
        <h4>Total: <span id="totalPrice">₡0.00</span></h4>
        <div id="rentalSummary" class="mt-4"></div>
        <button class="btn btn-success btn-lg">✅ Confirm Booking</button>
      </div>
    </form>
  </div>
</div>

<script src="../js/jquery-3.1.1.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>

<script>
  const costaRicaNow = new Date("<?= date('Y-m-d\TH:i:s', time()) ?>");
  const crHour = costaRicaNow.getHours();

  document.getElementById("deliverySelect").addEventListener("change", function () {
    const isFree = this.value === "yes";
    const message = document.getElementById("freeDeliveryMsg");
    const deliveryInput = document.getElementById("startTime");

    if (isFree) {
      message.style.display = "block";
      let deliveryTime = new Date(costaRicaNow);

      if (crHour >= 16) {
        deliveryTime.setDate(deliveryTime.getDate() + 1);
        deliveryTime.setHours(9, 0, 0, 0);
      } else {
        deliveryTime.setHours(crHour + 1, 0, 0, 0);
        if (deliveryTime.getHours() < 9) {
          deliveryTime.setHours(9, 0, 0, 0);
        }
      }

      const yyyy = deliveryTime.getFullYear();
      const mm = String(deliveryTime.getMonth() + 1).padStart(2, '0');
      const dd = String(deliveryTime.getDate()).padStart(2, '0');
      const hh = String(deliveryTime.getHours()).padStart(2, '0');
      const mi = String(deliveryTime.getMinutes()).padStart(2, '0');
      deliveryInput.value = `${yyyy}-${mm}-${dd}T${hh}:${mi}`;
    } else {
      message.style.display = "none";
      deliveryInput.value = "";
    }
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const totalPriceDisplay = document.getElementById("totalPrice");
    function updateTotal() {
      let total = 0;
      document.querySelectorAll(".item-qty").forEach(qtySelect => {
        const itemBlock = qtySelect.closest(".col");
        const durationSelect = itemBlock.querySelector(".item-duration");

        const qty = parseInt(qtySelect.value) || 0;
        const selectedOption = durationSelect.options[durationSelect.selectedIndex];
        const price = selectedOption && selectedOption.dataset.price ? parseFloat(selectedOption.dataset.price) : 0;
        total += qty * price;
      });
      totalPriceDisplay.textContent = "₡" + total.toLocaleString("en-US", {minimumFractionDigits: 2});
    }

    document.querySelectorAll(".item-qty, .item-duration").forEach(select => {
      select.addEventListener("change", updateTotal);
    });
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const startInput = document.getElementById("startTime");
    const summaryDiv = document.getElementById("rentalSummary");

    function updateSummary() {
      const startTime = new Date(startInput.value);
      if (isNaN(startTime.getTime())) {
        summaryDiv.innerHTML = "";
        return;
      }

      let summaryHTML = "<h5>Rental Summary</h5><ul class='list-group'>";
      document.querySelectorAll(".item-qty").forEach(qtySelect => {
        const itemBlock = qtySelect.closest(".col");
        const durationSelect = itemBlock.querySelector(".item-duration");
        const nameElement = itemBlock.querySelector("strong");

        const qty = parseInt(qtySelect.value);
        const selectedOption = durationSelect.options[durationSelect.selectedIndex];
        const durationHours = selectedOption?.value ? parseInt(selectedOption.value) : 0;

        if (qty > 0 && durationHours > 0) {
          const endTime = new Date(startTime.getTime() + durationHours * 60 * 60 * 1000);
          const itemName = nameElement?.innerText || "Item";
          summaryHTML += `<li class='list-group-item'>${qty} × ${itemName} → ends at ${endTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</li>`;
        }
      });

      summaryHTML += "</ul>";
      summaryDiv.innerHTML = summaryHTML;
    }

    startInput.addEventListener("change", updateSummary);
    document.querySelectorAll(".item-qty, .item-duration").forEach(el => {
      el.addEventListener("change", updateSummary);
    });
  });
</script>

</body>
</html>
