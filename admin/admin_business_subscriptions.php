<?php
// admin/admin_business_subscriptions.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

// Traer businesses + usuario + suscripción + plan
$sql = "
    SELECT 
        b.id              AS business_id,
        b.name            AS business_name,
        b.whatsapp        AS business_whatsapp,
        b.phone           AS business_phone,
        b.status          AS business_status,
        u.name            AS user_name,
        u.email           AS user_email,

        bs.id             AS sub_id,
        bs.status         AS sub_status,
        bs.start_date,
        bs.end_date,
        bs.trial_end_date,
        bs.last_paid_date,
        bs.next_due_date,
        bs.price_month,
        bs.billing_status,

        sp.name           AS plan_name
    FROM businesses b
    LEFT JOIN users u
           ON u.id = b.user_id
    LEFT JOIN business_subscriptions bs
           ON bs.business_id = b.id
    LEFT JOIN subscription_plans sp
           ON sp.id = bs.plan_id
    ORDER BY b.name ASC
";
$res = $conn->query($sql);
if (!$res) {
    die("Query failed: " . $conn->error);
}

// Traer actividades agrupadas por business
$activitiesByBusiness = [];
$sqlAct = "
    SELECT business_id, GROUP_CONCAT(title ORDER BY title SEPARATOR ', ') AS activities_list
    FROM activities
    GROUP BY business_id
";
if ($resAct = $conn->query($sqlAct)) {
    while ($row = $resAct->fetch_assoc()) {
        $activitiesByBusiness[(int)$row['business_id']] = $row['activities_list'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin – Business Subscriptions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <style>
        body {
            background: #f3f4f6;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .page-header {
            padding: 1.5rem 0;
        }
        .table-sm td, .table-sm th {
            font-size: 0.85rem;
        }
        .badge-status {
            font-size: 0.7rem;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Costa Rica Caribbean – Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="admin_businesses.php">Businesses</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="admin_business_subscriptions.php">Subscriptions</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid py-3">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">Business Subscriptions</h3>
            <small class="text-muted">
                Control de trials, cobros mensuales y estado de pago.
            </small>
        </div>
    </div>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert alert-success py-2">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Business</th>
                            <th>Owner</th>
                            <th>Activities</th>
                            <th>Plan</th>
                            <th>Trial</th>
                            <th>Billing</th>
                            <th>WhatsApp</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $today = new DateTime();
                    $warnDays = 5;

                    if ($res && $res->num_rows > 0):
                        while ($row = $res->fetch_assoc()):
                            $bizId          = (int)$row['business_id'];
                            $bizName        = $row['business_name'];
                            $bizWa          = $row['business_whatsapp'];
                            $bizPhone       = $row['business_phone'];
                            $userName       = $row['user_name'] ?? '';
                            $userEmail      = $row['user_email'] ?? '';
$businessStatus = $row['business_status'] ?? 'inactive';
                            $subId          = $row['sub_id'];
                            $planName       = $row['plan_name'] ?? $row['plan_name']; // por si acaso
                            $subStatus      = $row['sub_status']; // trial / active / paused / canceled
                            $startDate      = $row['start_date'];
                            $trialEnd       = $row['trial_end_date'];
                            $lastPaid       = $row['last_paid_date'];
                            $nextDue        = $row['next_due_date'];
                            $priceMonth     = $row['price_month'];
                            $billingStatus  = $row['billing_status']; // pending / paid / overdue

                            $activitiesList = $activitiesByBusiness[$bizId] ?? '';

// ----- Cálculo de color de la fila -----
$rowClass   = '';
$isWarning  = false;
$isOverdue  = false;

// Trial: rojo si ya se venció, amarillo si faltan <= warnDays días
if (!empty($trialEnd) && $subStatus === 'trial') {
    $dtTrial = new DateTime($trialEnd);

    if ($dtTrial < $today) {
        $isOverdue = true; // 🔴 trial expired
    } else {
        $diffDays = (int)$today->diff($dtTrial)->days;
        if ($diffDays <= $warnDays) {
            $isWarning = true; // 🟡 trial ending soon
        }
    }
}


// Payment warning / overdue (solo cuando ya está en active y no está pagado)
if (!empty($nextDue) && $subStatus === 'active' && $billingStatus !== 'paid') {
    $dtNext = new DateTime($nextDue);

    if ($today > $dtNext) {
        // Fecha de pago ya pasó → rojo
        $isOverdue = true;
    } else {
        // Dentro de los próximos X días → amarillo
        $diffDays = (int)$today->diff($dtNext)->days;
        if ($diffDays <= $warnDays) {
            $isWarning = true;
        }
    }
}

// Color final de la fila
if ($isOverdue) {
    $rowClass = 'table-danger';
} elseif ($isWarning) {
    $rowClass = 'table-warning';
}

                    ?>
                        <tr class="<?php echo $rowClass; ?>">
                            <td>
                                <strong><?php echo htmlspecialchars($bizName); ?></strong><br>
                                <small class="text-muted">ID: <?php echo $bizId; ?></small>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($userName ?: '—'); ?><br>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($userEmail ?: ''); ?>
                                </small>
                            </td>
                            <td style="max-width: 250px;">
                                <small>
                                    <?php echo htmlspecialchars($activitiesList ?: '—'); ?>
                                </small>
                            </td>
                            <td>
                                <?php if ($planName): ?>
                                    <span class="badge bg-secondary badge-status">
                                        <?php echo htmlspecialchars($planName); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">No plan</span>
                                <?php endif; ?>
                                <br>
                                <small class="text-muted">
                                    Status: <?php echo htmlspecialchars($subStatus ?: '—'); ?>
                                </small>
                                <?php if (!empty($startDate)): ?>
                                    <br><small class="text-muted">
                                        Since: <?php echo htmlspecialchars($startDate); ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                        <td>
<?php if (!empty($trialEnd)): ?>
    <?php
        $dtTrial = new DateTime($trialEnd);
        $isExpired = ($dtTrial < $today && $subStatus === 'trial');
    ?>

    <?php if ($isExpired): ?>
        <small class="text-danger fw-bold">
            TRIAL EXPIRED (<?php echo htmlspecialchars($trialEnd); ?>)
        </small>
    <?php else: ?>
        <small>
            Trial ends: <?php echo htmlspecialchars($trialEnd); ?>
        </small>
    <?php endif; ?>

<?php else: ?>
    <small class="text-muted">No trial</small>
<?php endif; ?>
</td>

                            <td>
                                <small>
                                    Price: 
                                    <?php if ($priceMonth !== null): ?>
                                        ₡<?php echo number_format($priceMonth, 0); ?>/month
                                    <?php else: ?>
                                        <span class="text-muted">default</span>
                                    <?php endif; ?>
                                    <br>
                                    Last paid: 
                                    <?php echo $lastPaid ? htmlspecialchars($lastPaid) : '<span class="text-muted">—</span>'; ?>
                                    <br>
                                    Next due:
                                    <?php echo $nextDue ? htmlspecialchars($nextDue) : '<span class="text-muted">—</span>'; ?>
                                    <br>
                                    Billing:
                                    <span class="badge badge-status
                                        <?php
                                            if ($billingStatus === 'paid') echo ' bg-success';
                                            elseif ($billingStatus === 'overdue') echo ' bg-danger';
                                            else echo ' bg-warning text-dark';
                                        ?>">
                                        <?php echo htmlspecialchars($billingStatus ?: 'pending'); ?>
                                    </span>
                                </small>
                            </td>
                            <td>
                                <?php
                                $waNumber = preg_replace('/\D+/', '', $bizWa ?? '');
                                if ($waNumber !== ''):
                                    $waUrl = 'https://wa.me/' . $waNumber;
                                ?>
                                    <a href="<?php echo $waUrl; ?>" target="_blank" class="btn btn-sm btn-success">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">No WA</span>
                                <?php endif; ?>
                            </td>
<td>
    <?php
        // URL para activar/desactivar negocio, volviendo a esta misma página
        $toggleUrl = "toggle_business_status.php?id=" . (int)$bizId .
                     "&return=admin_business_subscriptions.php";
    ?>

    <!-- Toggle ACTIVE / INACTIVE del negocio -->
    <?php if ($businessStatus === 'active'): ?>
        <a href="<?php echo $toggleUrl; ?>"
           class="btn btn-sm btn-outline-secondary mb-1"
           onclick="return confirm('Set this business as INACTIVE (hidden on site)?');">
            Deactivate business
        </a>
    <?php else: ?>
        <a href="<?php echo $toggleUrl; ?>"
           class="btn btn-sm btn-outline-success mb-1"
           onclick="return confirm('Set this business as ACTIVE (visible on site)?');">
            Activate business
        </a>
    <?php endif; ?>

    <br>

    <?php if ($subId): ?>
        <!-- Mark as paid & move next month -->
        <a href="mark_subscription_paid.php?id=<?php echo (int)$subId; ?>"
           class="btn btn-sm btn-outline-success mb-1"
           onclick="return confirm('Mark this subscription as PAID and move next due date +1 month?');">
            Mark paid & next month
        </a>
        <br>

        <!-- Suspend subscription -->
        <?php if ($subStatus === 'active'): ?>
            <a href="suspend_subscription.php?id=<?php echo (int)$subId; ?>"
               class="btn btn-sm btn-outline-warning mb-1"
               onclick="return confirm('Suspend this subscription?');">
                Suspend subscription
            </a>
        <?php endif; ?>

    <?php else: ?>
        <small class="text-muted d-block mt-1">No subscription row</small>
    <?php endif; ?>
</td>



                        </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                No hay businesses con suscripción aún.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
