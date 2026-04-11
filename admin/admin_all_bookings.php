<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

$all = [];
$sum_total   = 0;
$sum_tax13   = 0;
$sum_comm20  = 0;
$sum_net     = 0;
/* 1) ACTIVITY BOOKINGS */
$q1 = "
    SELECT 
        ab.id,
        'Activity' AS source,
        ao.title AS activity_title,
        ab.customer_name  AS name,
        ab.customer_phone AS phone,
        ab.whatsapp       AS whatsapp,
        ab.customer_email AS email,
        ab.date,
        ab.time,
        ab.num_people,
        ab.total          AS total_price,
        ab.status,
        ab.created_at,
        ao.operator_name,
        ao.operator_phone,
        ao.operator_whatsapp
    FROM activity_bookings ab
    LEFT JOIN activity_options ao ON ab.activity_option_id = ao.id
    ORDER BY ab.id DESC
";




if ($r1 = $conn->query($q1)) {
    while ($row = $r1->fetch_assoc()) {
        $all[] = [
            'source'            => $row['source'],
            'id'                => $row['id'],
            'title'             => $row['activity_title'] ?: '—',
            'name'              => $row['name'] ?? '',
            'phone'             => $row['phone'] ?? '',
            'whatsapp'          => $row['whatsapp'] ?? '',
            'email'             => $row['email'] ?? '',
            'date'              => $row['date'] ?? '',
            'time'              => $row['time'] ?? '',
            'num_people'        => $row['num_people'] ?? 0,
            'total_price'       => $row['total_price'] ?? 0,
            'status'            => $row['status'] ?? '',
            'created_at'        => $row['created_at'] ?? '',
            // NEW:
            'operator_name'     => $row['operator_name'] ?? '',
            'operator_phone'    => $row['operator_phone'] ?? '',
            'operator_whatsapp' => $row['operator_whatsapp'] ?? '',
        ];
    }
}


/* 2) TOUR BOOKINGS */
$q2 = "
    SELECT 
        tb.id,
        'Tour' AS source,
        t.title AS tour_title,
        tb.name        AS name,
        tb.phone       AS phone,
        tb.whatsapp    AS whatsapp,
        tb.email       AS email,
        tb.date,
        tb.time,
        tb.num_people,
        tb.total_price AS total_price,
        tb.status,
        tb.created_at
    FROM tour_bookings tb
    LEFT JOIN tours t ON tb.tour_id = t.id
    ORDER BY tb.id DESC
";
if ($r2 = $conn->query($q2)) {
    while ($row = $r2->fetch_assoc()) {
// TOURS
$all[] = [
    'source'            => $row['source'],
    'id'                => $row['id'],
    'title'             => $row['tour_title'] ?: '—',
    'name'              => $row['name'] ?? '',
    'phone'             => $row['phone'] ?? '',
    'whatsapp'          => $row['whatsapp'] ?? '',
    'email'             => $row['email'] ?? '',
    'date'              => $row['date'] ?? '',
    'time'              => $row['time'] ?? '',
    'num_people'        => $row['num_people'] ?? 0,
    'total_price'       => $row['total_price'] ?? 0,
    'status'            => $row['status'] ?? '',
    'created_at'        => $row['created_at'] ?? '',
    // NEW, empty for tours (for now)
    'operator_name'     => '',
    'operator_phone'    => '',
    'operator_whatsapp' => '',
];


    }
}

/* 3) USER / PARTNER BOOKINGS */
$q3 = "
    SELECT 
        ub.id,
        'Partner/User' AS source,
        ua.title AS user_activity_title,
        ub.customer_name  AS name,
        ub.customer_phone AS phone,
        ''                AS whatsapp,  -- adjust if you later add a column
        ub.customer_email AS email,
        ub.date,
        ub.time,
        ub.num_people,
        ub.total          AS total_price,
        ub.status,
        ub.created_at
    FROM user_bookings ub
    LEFT JOIN user_activities ua ON ub.activity_id = ua.id
    ORDER BY ub.id DESC
";
if ($r3 = $conn->query($q3)) {
    while ($row = $r3->fetch_assoc()) {
  $all[] = [
    'source'      => $row['source'],
    'id'          => $row['id'],
    'title'       => $row['user_activity_title'] ?: 'User activity booking',
    'name'        => $row['name'] ?? '',
    'phone'       => $row['phone'] ?? '',
    'whatsapp'    => $row['whatsapp'] ?? '',
    'email'       => $row['email'] ?? '',
    'date'        => $row['date'] ?? '',
    'time'        => $row['time'] ?? '',
    'num_people'  => $row['num_people'] ?? 0,
    'total_price' => $row['total_price'] ?? 0,
    'status'      => $row['status'] ?? '',
    'created_at'  => $row['created_at'] ?? '',
    // operator empty
    'operator_name'     => '',
    'operator_phone'    => '',
    'operator_whatsapp' => '',
];

    }
}

/* sort everything newest first */
usort($all, function($a, $b) {
    if (!empty($a['created_at']) && !empty($b['created_at'])) {
        return strcmp($b['created_at'], $a['created_at']);
    }
    return $b['id'] <=> $a['id'];
});
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin – All Bookings</title>
  <meta charset="utf-8">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
      <style> 
        .navbar-dark .navbar-nav .nav-link.active {
  background-color: #198754;
  border-radius: 6px;
  color: #fff !important;
}
.navbar-dark .navbar-brand {
  color: #00d68f !important;
}

        </style>
</head>
<body class="p-4 bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link"  href="dashboard.php">
            <i class="fa fa-home me-1"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'admin_all_bookings.php' ? 'active' : ''; ?>" href="admin_all_bookings.php">
            <i class="fa fa-calendar-check me-1"></i> All Bookings
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
  
    
    
    
  <h1 class="mb-4">All Bookings</h1>
<?php $today = date('Y-m-d'); ?>
  <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
        <!-- status filter -->
<div class="btn-group mb-3" role="group" aria-label="Filter bookings">
  <button type="button" class="btn btn-outline-secondary booking-filter active" data-filter="all">All</button>
  <button type="button" class="btn btn-outline-success booking-filter" data-filter="confirmed">Confirmed</button>
  <button type="button" class="btn btn-outline-danger booking-filter" data-filter="canceled">Canceled</button>
  <button type="button" class="btn btn-outline-primary booking-filter" data-filter="today" data-today="<?php echo $today; ?>">Today</button>
</div>
  <!-- month filter -->
  <div>
    <label class="form-label mb-0 small">By month:</label>
    <select id="month-filter" class="form-select form-select-sm">
      <option value="">All months</option>
      <?php
      // build month list from $all
      $seenMonths = [];
      foreach ($all as $r) {
          if (!empty($r['date'])) {
              $m = substr($r['date'], 0, 7); // YYYY-MM
              $seenMonths[$m] = true;
          }
      }
      krsort($seenMonths);
      foreach ($seenMonths as $m => $_): ?>
        <option value="<?php echo $m; ?>"><?php echo $m; ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- date range -->
  <div class="d-flex gap-1 align-items-center">
    <div>
      <label class="form-label mb-0 small">From:</label>
      <input type="date" id="date-from" class="form-control form-control-sm">
    </div>
    <div>
      <label class="form-label mb-0 small">To:</label>
      <input type="date" id="date-to" class="form-control form-control-sm">
    </div>
    <button type="button" id="clear-dates" class="btn btn-sm btn-outline-secondary mt-3">Clear</button>
  </div>
</div>
  
  
  
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
<thead class="table-dark">
  <tr>
    <th>#</th>
    <th>Type</th>
    <th>Activity / Tour</th>
    <th>Customer</th>
    <th>Contact</th>
    <th>Date/Time</th>
    <th>Pax</th>
    <th>Total</th>
    <th>13%</th>
    <th>20% (Your com.)</th>
    <th>Net</th>
    <th>Guide / Operator</th>  <!-- NEW -->
    <th>Status</th>
  </tr>
</thead>


      <tbody>
      <?php if (!empty($all)): ?>
        <?php foreach ($all as $row): ?>
          <?php
            $status = $row['status'];
            $badgeClass = 'bg-secondary';
            if ($status === 'In Progress') $badgeClass = 'bg-warning text-dark';
            if ($status === 'Confirmed')   $badgeClass = 'bg-success';
            if ($status === 'Canceled')    $badgeClass = 'bg-danger';
              // money math
    $total = (float)$row['total_price'];
    $tax13 = $total * 0.13;
    $comm20 = $total * 0.20;
    $net = $total - $tax13 - $comm20;

    // add to totals
    $sum_total  += $total;
    $sum_tax13  += $tax13;
    $sum_comm20 += $comm20;
    $sum_net    += $net;
          ?>
<tr
  data-status="<?php echo strtolower($status ?: ''); ?>"
  data-date="<?php echo $row['date'] ?: ''; ?>"
  data-total="<?php echo $total; ?>"
  data-tax13="<?php echo $tax13; ?>"
  data-comm20="<?php echo $comm20; ?>"
  data-net="<?php echo $net; ?>"
>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['source']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>

<td style="min-width:180px;">
  <?php if ($row['phone']): ?>
    📞 <a href="tel:<?php echo preg_replace('/\D+/', '', $row['phone']); ?>">
      <?php echo htmlspecialchars($row['phone']); ?>
    </a><br>
  <?php endif; ?>

  <?php if ($row['whatsapp']): 
        // raw number as stored in DB
        $rawNum = trim($row['whatsapp']);
        $waNum  = preg_replace('/\D+/', '', $rawNum);

        // if no "+" or country code, assume Costa Rica (506)
        if (!preg_match('/^\+?\d{10,15}$/', $rawNum) && strlen($waNum) == 8) {
            $waNum = '506' . $waNum;
        }

        // Build personalized message to the CUSTOMER
        $waMsg = "Hola " . ($row['name'] ?: '') . 
                 ", soy del equipo de Costa Rica Caribbean. " .
                 "Tu reserva para '" . ($row['title'] ?: 'actividad') . 
                 "' el " . ($row['date'] ?: 'día seleccionado') . 
                 " a las " . ($row['time'] ?: '') . 
                 " para " . ($row['num_people'] ?: 1) . 
                 " personas está confirmada. ¡Nos vemos pronto! 🌴";

        $waMsgUrl = urlencode($waMsg);
  ?>
    💬 <a href="https://wa.me/<?php echo $waNum; ?>?text=<?php echo $waMsgUrl; ?>" 
          target="_blank" 
          class="text-success fw-bold">
      WhatsApp
    </a><br>
    <small class="text-muted">📱 <?php echo htmlspecialchars($rawNum); ?></small><br>
  <?php endif; ?>

  <?php if ($row['email']): ?>
    📧 <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>">
      <?php echo htmlspecialchars($row['email']); ?>
    </a>
  <?php endif; ?>
</td>

<td>
  <?php echo $row['date'] ?: '—'; ?><br>
  <?php echo $row['time'] ?: ''; ?>
</td>

<td><?php echo (int)$row['num_people']; ?></td>

<!-- money columns -->
<td>₡<?php echo number_format($total, 0); ?></td>
<td>₡<?php echo number_format($tax13, 0); ?></td>
<td>₡<?php echo number_format($comm20, 0); ?></td>
<td>₡<?php echo number_format($net, 0); ?></td>

<!-- 👉 SINGLE Guide / Operator column, matching the header -->
<td style="min-width:180px;">
  <?php if ($row['source'] === 'Activity' && !empty($row['operator_name']) ): ?>
    <strong><?php echo htmlspecialchars($row['operator_name']); ?></strong><br>

    <?php if (!empty($row['operator_phone'])): ?>
      📞 <a href="tel:<?php echo preg_replace('/\D+/', '', $row['operator_phone']); ?>">
        <?php echo htmlspecialchars($row['operator_phone']); ?>
      </a><br>
    <?php endif; ?>

    <?php if (!empty($row['operator_whatsapp'])): ?>
      <?php
        $rawOp = trim($row['operator_whatsapp']);
        $waOp  = preg_replace('/\D+/', '', $rawOp);

        // If they just give 8 digits, assume Costa Rica 506
        if (strlen($waOp) === 8) {
            $waOp = '506' . $waOp;
        }

        // Build message to the GUIDE / OPERATOR
        $msgOp =
          "Hola " . $row['operator_name'] . ", soy del equipo de Costa Rica Caribbean. "
        . "Tenemos una reserva para '" . ($row['title'] ?: 'actividad') . "' "
        . "el " . ($row['date'] ?: 'día seleccionado') . " a las " . ($row['time'] ?: '') . " "
        . "para " . ((int)$row['num_people'] ?: 1) . " personas. "
        . "¿Confirmas disponibilidad?";

        $msgOpUrl = urlencode($msgOp);
      ?>
      💬 <a href="https://wa.me/<?php echo $waOp; ?>?text=<?php echo $msgOpUrl; ?>"
            target="_blank"
            class="text-success fw-bold">
        WhatsApp guía
      </a><br>
      <small class="text-muted">📱 <?php echo htmlspecialchars($rawOp); ?></small>
    <?php endif; ?>

  <?php else: ?>
    <span class="text-muted">—</span>
  <?php endif; ?>
</td>

            
            
            
            
         <td>
  <div class="d-flex align-items-center gap-2">
    <span class="badge <?php echo $badgeClass; ?> status-badge">
      <?php echo $status ?: '—'; ?>
    </span>
    <select class="form-select form-select-sm status-select"
            data-id="<?php echo $row['id']; ?>"
            data-type="<?php echo $row['source']; ?>"
            style="width:120px;">
      <option value="">Change</option>
      <option value="In Progress">In Progress</option>
      <option value="Confirmed">Confirmed</option>
      <option value="Canceled">Canceled</option>
    </select>
  </div>
</td>

          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="9" class="text-center">No bookings found.</td></tr>
      <?php endif; ?>
<tr class="table-secondary fw-bold" id="totals-row">
  <td colspan="7" class="text-end">Totals (filtered):</td>
  <td id="sum-total">₡0</td>       <!-- Total -->
  <td id="sum-tax13">₡0</td>       <!-- 13% -->
  <td id="sum-comm20">₡0</td>      <!-- 20% -->
  <td id="sum-net">₡0</td>         <!-- Net -->
  <td></td>                        <!-- Guide / Operator -->
  <td></td>                        <!-- Status -->
</tr>

      </tbody>
    </table>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function() {

  // -------------- MAIN FILTER FUNCTION --------------
  function applyFilters() {
    const activeStatusBtn = $('.booking-filter.active').data('filter') || 'all';
    const today   = $('.booking-filter.active').data('today') || '';

    const monthVal = $('#month-filter').val(); // YYYY-MM
    const dateFrom = $('#date-from').val();    // YYYY-MM-DD
    const dateTo   = $('#date-to').val();      // YYYY-MM-DD

    let sumTotal  = 0;
    let sumTax13  = 0;
    let sumComm20 = 0;
    let sumNet    = 0;

    $('table tbody tr').each(function() {
      const row = $(this);
      // skip footer
      if (row.attr('id') === 'totals-row') return;

      const rowStatus = (row.data('status') || '').toString(); // ex: "confirmed"
      const rowDate   = (row.data('date') || '').toString();

      let show = true;

      // 1) status filter
      if (activeStatusBtn === 'confirmed') {
        show = (rowStatus === 'confirmed');
      } else if (activeStatusBtn === 'canceled') {
        show = (rowStatus === 'canceled');
      } else if (activeStatusBtn === 'today') {
        show = (rowDate === today);
      }

      // 2) month filter (overrides date range)
      if (show && monthVal) {
        if (!rowDate.startsWith(monthVal)) {
          show = false;
        }
      }

      // 3) date range (only if no month selected)
      if (show && !monthVal && (dateFrom || dateTo)) {
        if (dateFrom && rowDate < dateFrom) show = false;
        if (dateTo   && rowDate > dateTo)   show = false;
      }

      row.toggle(show);

      if (show) {
        const t   = parseFloat(row.data('total'))  || 0;
        const t13 = parseFloat(row.data('tax13'))  || 0;
        const c20 = parseFloat(row.data('comm20')) || 0;
        const net = parseFloat(row.data('net'))    || 0;

        sumTotal  += t;
        sumTax13  += t13;
        sumComm20 += c20;
        sumNet    += net;
      }
    });

    // update footer totals
    $('#sum-total').text('₡' + Math.round(sumTotal).toLocaleString());
    $('#sum-tax13').text('₡' + Math.round(sumTax13).toLocaleString());
    $('#sum-comm20').text('₡' + Math.round(sumComm20).toLocaleString());
    $('#sum-net').text('₡' + Math.round(sumNet).toLocaleString());
  }

  // -------------- STATUS CHANGE (dropdown in row) --------------
  $('.status-select').on('change', function(){
    const sel = $(this);
    const newStatus = sel.val();
    if (!newStatus) return;

    const id   = sel.data('id');
    const type = sel.data('type');

    $.post('update_booking_status.php', { id, type, status: newStatus }, function(res){
      if (res.trim() === 'ok') {
        const row = sel.closest('tr');
        // update badge
        const badge = row.find('.status-badge');
        badge.text(newStatus);
        badge.removeClass('bg-secondary bg-warning bg-success bg-danger text-dark');
        if (newStatus === 'In Progress') badge.addClass('bg-warning text-dark');
        else if (newStatus === 'Confirmed') badge.addClass('bg-success');
        else if (newStatus === 'Canceled') badge.addClass('bg-danger');
        else badge.addClass('bg-secondary');

        // ✅ update data-status so filters see it
        row.attr('data-status', newStatus.toLowerCase());

        // ✅ re-run filters (in case we are currently viewing only "confirmed")
        applyFilters();
      } else {
        alert('Error: ' + res);
      }
    }).fail(function(){
      alert('Failed to update status.');
    });
  });

  // -------------- FILTER BUTTONS (all / confirmed / canceled / today) --------------
  $('.booking-filter').on('click', function(){
    $('.booking-filter').removeClass('active');
    $(this).addClass('active');
    applyFilters();
  });

  // -------------- MONTH FILTER --------------
  $('#month-filter').on('change', function() {
    // if month is chosen, clear date range
    if ($(this).val() !== '') {
      $('#date-from').val('');
      $('#date-to').val('');
    }
    applyFilters();
  });

  // -------------- DATE RANGE --------------
  $('#date-from, #date-to').on('change', function() {
    // clear month if choosing dates
    $('#month-filter').val('');
    applyFilters();
  });

  $('#clear-dates').on('click', function() {
    $('#date-from').val('');
    $('#date-to').val('');
    applyFilters();
  });

  // initial
  applyFilters();
});
</script>



</body>
</html>

<!-- 
PREFILL WHATSPP MESSAGE
<a href="https://wa.me/<?php echo $waNum; ?>?text=<?php echo urlencode('Hola, soy del equipo de Costa Rica Caribbean. Tu reserva ha sido confirmada.'); ?>" 
   target="_blank" 
   class="text-success fw-bold">
  WhatsApp
</a>-->

<!-- 

MESSAGE WHATSPP WITH NAME AND SI SO
<td style="min-width:160px;">
  <?php if ($row['phone']): ?>
    📞 <a href="tel:<?php echo preg_replace('/\D+/', '', $row['phone']); ?>">
      <?php echo htmlspecialchars($row['phone']); ?>
    </a><br>
  <?php endif; ?>

  <?php if ($row['whatsapp']): 
        // normalize number (Costa Rica default 506)
        $waNum = preg_replace('/\D+/', '', $row['whatsapp']);
        if (strlen($waNum) == 8) { 
            $waNum = '506' . $waNum; 
        }

        // build dynamic WhatsApp message
        $waMsg = "Hola " . ($row['name'] ?: '') . 
                 ", soy del equipo de Costa Rica Caribbean. " .
                 "Tu reserva para '" . ($row['title'] ?: 'actividad') . 
                 "' el " . ($row['date'] ?: 'día seleccionado') . 
                 " a las " . ($row['time'] ?: '') . 
                 " para " . ($row['num_people'] ?: 1) . 
                 " personas está confirmada. ¡Nos vemos pronto! 🌴";
        $waMsgUrl = urlencode($waMsg);
  ?>
    💬 <a href="https://wa.me/<?php echo $waNum; ?>?text=<?php echo $waMsgUrl; ?>" 
          target="_blank" 
          class="text-success fw-bold">
      WhatsApp
    </a><br>
  <?php endif; ?>

  <?php if ($row['email']): ?>
    📧 <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>">
      <?php echo htmlspecialchars($row['email']); ?>
    </a>
  <?php endif; ?>
</td>

💬 Hola Sofía, soy del equipo de Costa Rica Caribbean.
Tu reserva para ‘Snorkel Tour’ el 2025-11-08 a las 10:00 am para 3 personas está confirmada. ¡Nos vemos pronto! 🌴
-->