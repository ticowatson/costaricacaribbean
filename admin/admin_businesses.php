<?php
// admin/admin_businesses.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}
require_once '../connect.php';

// ---------------------------
// USERS para dropdown
// ---------------------------
$users = [];
$sqlUsers = "SELECT id, name, email FROM users ORDER BY name ASC";
if ($resUsers = $conn->query($sqlUsers)) {
    while ($row = $resUsers->fetch_assoc()) {
        $users[] = $row; // id, name, email
    }
}

// ---------------------------
// BEACHES para dropdown
// ---------------------------
$beaches = [];
$sqlBeaches = "SELECT id, name FROM beaches ORDER BY name ASC";
if ($resB = $conn->query($sqlBeaches)) {
    while ($row = $resB->fetch_assoc()) {
        $beaches[$row['id']] = $row['name'];
    }
}

// ---------------------------
// PLANES de suscripción
// ---------------------------
$plans_all = $conn->query("
    SELECT id, name, vertical, default_price_month
    FROM subscription_plans
    WHERE is_active = 1
    ORDER BY vertical, name
");

// ---------------------------
// BUSINESSES
// ---------------------------
$sqlBiz = "
    SELECT 
        b.*,
        u.name  AS user_name,
        u.email AS user_email,
        be.name AS beach_name
    FROM businesses b
    LEFT JOIN users   u  ON b.user_id = u.id
    LEFT JOIN beaches be ON b.beach_id = be.id
    ORDER BY b.created_at DESC, b.id DESC
";
$businesses = $conn->query($sqlBiz);

// ---------------------------
// ÚLTIMA SUBSCRIPCIÓN por business
// ---------------------------
$subsByBiz = [];
$sqlSubs = "
    SELECT bs.*, sp.name AS plan_name, sp.vertical AS plan_vertical
    FROM business_subscriptions bs
    LEFT JOIN subscription_plans sp ON sp.id = bs.plan_id
    INNER JOIN (
        SELECT business_id, MAX(id) AS latest_id
        FROM business_subscriptions
        GROUP BY business_id
    ) t ON t.business_id = bs.business_id AND t.latest_id = bs.id
";
if ($resSubs = $conn->query($sqlSubs)) {
    while ($row = $resSubs->fetch_assoc()) {
        $bizId = (int)$row['business_id'];
        $subsByBiz[$bizId] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin – Businesses</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="stylesheet" href="admin.css">

    <style>
        body {
            background: #f3f4f6;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .page-header {
            padding: 1.5rem 0;
        }
        .table-sm td, .table-sm th {
            font-size: 0.88rem;
        }
        .badge-status {
            font-size: 0.75rem;
        }
        .modal {
            z-index: 20000 !important;
        }
        .modal-backdrop {
            z-index: 10000 !important;
        }
        .sub-badge {
            font-size: 0.75rem;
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
          <a class="nav-link" href="admin_business_subscriptions.php">Business Subscriptions</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid py-3">
    <!-- Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">Businesses</h3>
            <small class="text-muted">Create and manage partner businesses (restaurants, activities, services)</small>
        </div>
        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#businessModal"
                data-mode="create">
            <i class="fa-solid fa-plus"></i> New Business
        </button>
    </div>

    <!-- Flash message via GET ?msg -->
    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert alert-success alert-sm py-2">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <!-- Businesses table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Owner (User)</th>
                        <th>Business</th>
                        <th>Type</th>
                        <th>Beach</th>
                        <th>Subscription</th>
                        <th>Status</th>
                        <th>WhatsApp</th>
                        <th>Phone</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($businesses && $businesses->num_rows > 0): ?>
                        <?php while ($row = $businesses->fetch_assoc()): ?>
                            <?php
$bizId = (int)$row['id'];
$sub   = $subsByBiz[$bizId] ?? null;

$subPlanName    = $sub['plan_name']       ?? null;
$subStatus      = $sub['status']          ?? null;  // trial / active / paused / canceled
$subTrialEnd    = $sub['trial_end_date']  ?? null;
$subPriceMonth  = $sub['price_month']     ?? null;
$subNotes       = $sub['notes']           ?? null;
$subPlanId      = isset($sub['plan_id']) ? (int)$sub['plan_id'] : 0;
$subNextDue     = $sub['next_due_date']   ?? null;
$subBilling     = $sub['billing_status']  ?? null;  // pending / paid / overdue

// Opcional: calcular días para el vencimiento
$daysToDue = null;
if ($subNextDue) {
    $todayTs = strtotime(date('Y-m-d'));
    $dueTs   = strtotime($subNextDue);
    if ($dueTs !== false) {
        $daysToDue = (int) floor(($dueTs - $todayTs) / 86400);
    }
}


                            ?>
                            <tr>
                                <td><?php echo $bizId; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($row['user_name'] ?? '—'); ?><br>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($row['user_email'] ?? ''); ?>
                                    </small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($row['display_name'] ?? ''); ?>
                                    </small>
                                </td>
                                <td><?php echo htmlspecialchars($row['type']); ?></td>
                                <td><?php echo htmlspecialchars($row['beach_name'] ?? '—'); ?></td>
                   <td>
    <?php if ($subPlanName): ?>
        <!-- Plan name -->
        <span class="badge bg-secondary sub-badge">
            <?php echo htmlspecialchars($subPlanName); ?>
        </span>

        <!-- Subscription status (trial/active/paused/canceled) -->
        <?php if ($subStatus): ?>
            <?php
                $statusClass = 'bg-info text-dark';
                if ($subStatus === 'paused' || $subStatus === 'canceled') {
                    $statusClass = 'bg-secondary';
                }
            ?>
            <span class="badge <?php echo $statusClass; ?> sub-badge">
                <?php echo htmlspecialchars($subStatus); ?>
            </span>
        <?php endif; ?>

        <!-- Billing status (paid/pending/overdue) -->
        <?php if ($subBilling): ?>
            <?php
                $billingClass = 'bg-secondary';
                if ($subBilling === 'paid') {
                    $billingClass = 'bg-success';
                } elseif ($subBilling === 'pending') {
                    $billingClass = 'bg-warning text-dark';
                } elseif ($subBilling === 'overdue') {
                    $billingClass = 'bg-danger';
                }
            ?>
            <span class="badge <?php echo $billingClass; ?> sub-badge">
                <?php echo htmlspecialchars($subBilling); ?>
            </span>
        <?php endif; ?>

        <!-- Trial info -->
        <?php if ($subTrialEnd && $subStatus === 'trial'): ?>
            <br>
            <small class="text-muted">
                Trial until: <?php echo htmlspecialchars($subTrialEnd); ?>
            </small>
        <?php endif; ?>

        <!-- Next due date + 5-day warning -->
        <?php if ($subNextDue): ?>
            <br>
            <?php
                $dueStyle = 'text-muted';
                if ($daysToDue !== null && $daysToDue <= 5 && $subBilling !== 'paid') {
                    $dueStyle = 'text-danger fw-semibold';
                }
            ?>
            <small class="<?php echo $dueStyle; ?>">
                Next due: <?php echo htmlspecialchars($subNextDue); ?>
                <?php if ($daysToDue !== null): ?>
                    (<?php echo $daysToDue; ?> days)
                <?php endif; ?>
            </small>
        <?php endif; ?>

        <!-- Monthly price -->
        <?php if ($subPriceMonth !== null): ?>
            <br>
            <small class="text-muted">
                ₡<?php echo number_format($subPriceMonth, 0); ?>/month
            </small>
        <?php endif; ?>

    <?php else: ?>
        <span class="text-muted">No subscription</span>
    <?php endif; ?>
</td>

                             <td>
    <?php
        $bizStatus = $row['status'] === 'inactive' ? 'inactive' : 'active';
        $toggleUrl = "toggle_business_status.php?id=" . (int)$bizId;
    ?>

    <?php if ($bizStatus === 'active'): ?>
        <a href="<?php echo $toggleUrl; ?>"
           class="btn btn-sm btn-success badge-status"
           onclick="return confirm('Set this business as INACTIVE? It will stop showing on the website.');">
            Active
        </a>
    <?php else: ?>
        <a href="<?php echo $toggleUrl; ?>"
           class="btn btn-sm btn-outline-secondary badge-status"
           onclick="return confirm('Set this business as ACTIVE? It will be visible again on the website.');">
            Inactive
        </a>
    <?php endif; ?>
</td>

                                <td><?php echo htmlspecialchars($row['whatsapp'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
                                <td>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($row['created_at']); ?>
                                    </small>
                                </td>
<td>
    <?php
        // Build WhatsApp URL (only digits)
        $wa_number = preg_replace('/\D+/', '', $row['whatsapp'] ?? '');
        $bizLabel  = $row['name'];
        $subLabel  = $subPlanName ?: 'sin plan';
        $dueText   = $subNextDue ?: '';
        $msgText   = "Hola {$bizLabel}, te saluda CostaRicaCaribbean.com. "
                    ."Tu membresía ({$subLabel}) vence el {$dueText}. "
                    ."¿Deseas renovarla hoy?";
        $wa_url    = "https://wa.me/" . $wa_number . "?text=" . urlencode($msgText);
    ?>

    <!-- Edit business -->
    <button
        class="btn btn-sm btn-outline-primary btn-edit-business mb-1"
        data-bs-toggle="modal"
        data-bs-target="#businessModal"
        data-mode="edit"

        data-id="<?php echo $bizId; ?>"
        data-user_id="<?php echo (int)$row['user_id']; ?>"

        data-owner_name="<?php echo htmlspecialchars($row['user_name'] ?? '', ENT_QUOTES); ?>"
        data-owner_email="<?php echo htmlspecialchars($row['user_email'] ?? '', ENT_QUOTES); ?>"

        data-name="<?php echo htmlspecialchars($row['name'], ENT_QUOTES); ?>"
        data-display_name="<?php echo htmlspecialchars($row['display_name'] ?? '', ENT_QUOTES); ?>"
        data-whatsapp="<?php echo htmlspecialchars($row['whatsapp'] ?? '', ENT_QUOTES); ?>"
        data-phone="<?php echo htmlspecialchars($row['phone'] ?? '', ENT_QUOTES); ?>"
        data-email="<?php echo htmlspecialchars($row['email'] ?? '', ENT_QUOTES); ?>"
        data-website="<?php echo htmlspecialchars($row['website'] ?? '', ENT_QUOTES); ?>"
        data-instagram="<?php echo htmlspecialchars($row['instagram'] ?? '', ENT_QUOTES); ?>"
        data-facebook="<?php echo htmlspecialchars($row['facebook'] ?? '', ENT_QUOTES); ?>"
        data-address="<?php echo htmlspecialchars($row['address'] ?? '', ENT_QUOTES); ?>"
        data-type="<?php echo htmlspecialchars($row['type'], ENT_QUOTES); ?>"
        data-beach_id="<?php echo (int)$row['beach_id']; ?>"
        data-description="<?php echo htmlspecialchars($row['description'] ?? '', ENT_QUOTES); ?>"
        data-plan="<?php echo htmlspecialchars($row['plan'] ?? '', ENT_QUOTES); ?>"
        data-status="<?php echo htmlspecialchars($row['status'], ENT_QUOTES); ?>"
        data-notes="<?php echo htmlspecialchars($row['notes'] ?? '', ENT_QUOTES); ?>"

        data-sub_plan_id="<?php echo $subPlanId; ?>"
        data-sub_trial_end="<?php echo htmlspecialchars($subTrialEnd ?? '', ENT_QUOTES); ?>"
        data-sub_price_month="<?php echo htmlspecialchars($subPriceMonth ?? '', ENT_QUOTES); ?>"
        data-sub_notes="<?php echo htmlspecialchars($subNotes ?? '', ENT_QUOTES); ?>"
    >
        <i class="fa-solid fa-pen-to-square me-1"></i> Edit
    </button>

    <!-- Mark as paid & move next month -->
    <?php if (!empty($sub)): ?>
        <a href="mark_subscription_paid.php?id=<?php echo (int)$sub['id']; ?>"
           class="btn btn-sm btn-success mb-1"
           onclick="return confirm('Mark this subscription as PAID and move next due date +1 month?');">
            <i class="fa-solid fa-money-bill-wave me-1"></i> Paid +1 month
        </a>
    <?php endif; ?>

    <!-- Suspend subscription -->
    <?php if (!empty($sub) && $sub['status'] !== 'canceled' && $sub['status'] !== 'paused'): ?>
        <a href="suspend_subscription.php?id=<?php echo (int)$sub['id']; ?>"
           class="btn btn-sm btn-warning mb-1"
           onclick="return confirm('Suspend this subscription? Activities/restaurants/services may be hidden.');">
            <i class="fa-solid fa-ban me-1"></i> Suspend
        </a>
    <?php endif; ?>
    <!-- Reactivate (only if paused or canceled) -->
    <?php if ($sub['status'] === 'paused' || $sub['status'] === 'canceled'): ?>
        <a href="reactivate_subscription.php?id=<?php echo (int)$sub['id']; ?>"
           class="btn btn-sm btn-primary"
           onclick="return confirm('Reactivate this subscription?');">
            <i class="fa-solid fa-rotate-right"></i>
        </a>
    <?php endif; ?>
    <!-- WhatsApp reminder -->
    <?php if (!empty($wa_number)): ?>
        <a href="<?php echo htmlspecialchars($wa_url); ?>"
           class="btn btn-sm btn-outline-success mb-1"
           target="_blank">
            <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
        </a>
    <?php endif; ?>

    <!-- Delete business -->
    <a href="delete_business.php?id=<?php echo $bizId; ?>"
       class="btn btn-sm btn-outline-danger mb-1"
       onclick="return confirm('Are you sure you want to delete this business?');">
        <i class="fa-solid fa-trash me-1"></i> Delete
    </a>
</td>


                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-3">
                                No businesses created yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <small class="text-muted">
                Flow: create user → create business → then link activities, restaurants or services to this business.
            </small>
        </div>
    </div>
</div>

<!-- MODAL: Create / Edit Business -->
<div class="modal fade" id="businessModal" tabindex="-1" aria-labelledby="businessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="post" action="save_business.php">
            <div class="modal-header">
                <h5 class="modal-title" id="businessModalLabel">New Business</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Hidden IDs -->
                <input type="hidden" name="id" id="biz-id" value="">
                <input type="hidden" name="user_id" id="biz-user-id" value="">

                <div class="row g-3">
                    <!-- Owner user -->
                    <div class="col-12">
                      <label class="form-label fw-semibold">Owner (User)</label>
                      <select name="existing_user_id" id="biz-existing-user" class="form-select">
                          <option value="">➕ New user (use fields below)</option>
                          <?php foreach ($users as $u): ?>
                            <option
                              value="<?php echo (int)$u['id']; ?>"
                              data-name="<?php echo htmlspecialchars($u['name'], ENT_QUOTES); ?>"
                              data-email="<?php echo htmlspecialchars($u['email'], ENT_QUOTES); ?>"
                            >
                              <?php
                                $label = $u['name'];
                                if (!empty($u['email'])) {
                                    $label .= ' (' . $u['email'] . ')';
                                }
                                echo htmlspecialchars($label);
                              ?>
                            </option>
                          <?php endforeach; ?>
                      </select>
                      <small class="text-muted">
                        Choose an existing partner or leave as "New user" to create a new one.
                      </small>
                    </div>

                    <!-- Owner fields (new user / update existing) -->
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">Owner name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="owner_name" id="biz-owner-name" required>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label fw-semibold">Owner email</label>
                      <input type="email" class="form-control" name="owner_email" id="biz-owner-email">
                    </div>

                    <!-- Type -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                        <select name="type" id="biz-type" class="form-select" required>
                            <option value="activity">Activity</option>
                            <option value="restaurant">Restaurant</option>
                            <option value="service">Service</option>
                            <option value="mixed">Mixed</option>
                        </select>
                    </div>

                    <!-- Name / Display name -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Business name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="biz-name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Display name (public)</label>
                        <input type="text" class="form-control" name="display_name" id="biz-display-name">
                    </div>

                    <!-- Beach -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Beach</label>
                        <select name="beach_id" id="biz-beach" class="form-select">
                            <option value="">Select beach</option>
                            <?php foreach ($beaches as $bid => $bname): ?>
                                <option value="<?php echo (int)$bid; ?>">
                                    <?php echo htmlspecialchars($bname); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Contact -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">WhatsApp</label>
                        <input type="text" class="form-control" name="whatsapp" id="biz-whatsapp">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" class="form-control" name="phone" id="biz-phone">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" name="email" id="biz-email">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Website</label>
                        <input type="text" class="form-control" name="website" id="biz-website">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Instagram</label>
                        <input type="text" class="form-control" name="instagram" id="biz-instagram">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Facebook</label>
                        <input type="text" class="form-control" name="facebook" id="biz-facebook">
                    </div>

                    <!-- Address / description -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" class="form-control" name="address" id="biz-address">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" name="description" id="biz-description" rows="3"></textarea>
                    </div>
    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" id="biz-status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <!-- NOTES -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Internal notes</label>
                        <textarea class="form-control" name="notes" id="biz-notes" rows="2"></textarea>
                    </div>

                    <!-- SUBSCRIPTION BLOCK -->
                    <hr class="mt-4">

                    <div class="col-12">
                        <h6 class="fw-bold">Subscription (billing)</h6>
                        <small class="text-muted">
                            Choose the membership for this business (Basic ₡12 000, Full ₡20 000,
                            Founding Partner ₡15 000, Marketplace 0 but 20% commission, etc.).
                        </small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Subscription plan</label>
                        <select name="subscription_plan_id" id="biz-sub-plan-id" class="form-select">
                            <option value="">-- None / not set --</option>
                            <?php if ($plans_all && $plans_all->num_rows > 0): ?>
                                <?php
                                // reset pointer in case
                                $plans_all->data_seek(0);
                                while ($p = $plans_all->fetch_assoc()):
                                    $pid   = (int)$p['id'];
                                    $label = $p['name'] . ' (' . $p['vertical'] . ')';
                                    if ($p['default_price_month'] !== null) {
                                        $label .= ' – ₡' . number_format($p['default_price_month'], 0);
                                    }
                                ?>
                                    <option value="<?php echo $pid; ?>">
                                        <?php echo htmlspecialchars($label); ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Trial ends at</label>
                        <input type="date"
                               name="subscription_trial_end_date"
                               id="biz-sub-trial"
                               class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Monthly price (override)</label>
                        <input type="number"
                               step="0.01"
                               name="subscription_price_month"
                               id="biz-sub-price"
                               class="form-control">
                        <small class="text-muted">Leave empty to use plan default.</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Subscription notes</label>
                        <textarea name="subscription_notes"
                                  id="biz-sub-notes"
                                  class="form-control"
                                  rows="2"></textarea>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    Save business
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Handle create/edit modal
const bizModal = document.getElementById('businessModal');
bizModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const mode   = button.getAttribute('data-mode') || 'create';

    const titleEl        = document.getElementById('businessModalLabel');
    const idEl           = document.getElementById('biz-id');
    const userIdEl       = document.getElementById('biz-user-id');
    const existingUserEl = document.getElementById('biz-existing-user');
    const ownerNameEl    = document.getElementById('biz-owner-name');
    const ownerEmailEl   = document.getElementById('biz-owner-email');

    const typeEl        = document.getElementById('biz-type');
    const nameEl        = document.getElementById('biz-name');
    const dispNameEl    = document.getElementById('biz-display-name');
    const beachEl       = document.getElementById('biz-beach');
    const waEl          = document.getElementById('biz-whatsapp');
    const phoneEl       = document.getElementById('biz-phone');
    const emailEl       = document.getElementById('biz-email');
    const webEl         = document.getElementById('biz-website');
    const igEl          = document.getElementById('biz-instagram');
    const fbEl          = document.getElementById('biz-facebook');
    const addrEl        = document.getElementById('biz-address');
    const descEl        = document.getElementById('biz-description');
    const statusEl      = document.getElementById('biz-status');
    const notesEl       = document.getElementById('biz-notes');

    const subPlanEl     = document.getElementById('biz-sub-plan-id');
    const subTrialEl    = document.getElementById('biz-sub-trial');
    const subPriceEl    = document.getElementById('biz-sub-price');
    const subNotesEl    = document.getElementById('biz-sub-notes');

    // Reset subscription select options (since we reused result set in PHP)
    if (subPlanEl) {
        for (let i = 0; i < subPlanEl.options.length; i++) {
            subPlanEl.options[i].selected = false;
        }
        subPlanEl.value = "";
    }

    if (mode === 'create') {
        titleEl.textContent  = 'New Business';
        idEl.value           = '';
        userIdEl.value       = '';
        existingUserEl.value = ''; // "New user"
        ownerNameEl.value    = '';
        ownerEmailEl.value   = '';

        typeEl.value      = 'activity';
        nameEl.value      = '';
        dispNameEl.value  = '';
        beachEl.value     = '';
        waEl.value        = '';
        phoneEl.value     = '';
        emailEl.value     = '';
        webEl.value       = '';
        igEl.value        = '';
        fbEl.value        = '';
        addrEl.value      = '';
        descEl.value      = '';
      
        statusEl.value    = 'active';
        notesEl.value     = '';

        if (subPlanEl) subPlanEl.value = '';
        if (subTrialEl) subTrialEl.value = '';
        if (subPriceEl) subPriceEl.value = '';
        if (subNotesEl) subNotesEl.value = '';
    } else {
        titleEl.textContent  = 'Edit Business';

        const userId = button.getAttribute('data-user_id') || '';

        idEl.value           = button.getAttribute('data-id') || '';
        userIdEl.value       = userId;
        existingUserEl.value = userId; // preselect existing owner si matchea

        ownerNameEl.value  = button.getAttribute('data-owner_name') || '';
        ownerEmailEl.value = button.getAttribute('data-owner_email') || '';

        typeEl.value      = button.getAttribute('data-type') || 'activity';
        nameEl.value      = button.getAttribute('data-name') || '';
        dispNameEl.value  = button.getAttribute('data-display_name') || '';
        beachEl.value     = button.getAttribute('data-beach_id') || '';
        waEl.value        = button.getAttribute('data-whatsapp') || '';
        phoneEl.value     = button.getAttribute('data-phone') || '';
        emailEl.value     = button.getAttribute('data-email') || '';
        webEl.value       = button.getAttribute('data-website') || '';
        igEl.value        = button.getAttribute('data-instagram') || '';
        fbEl.value        = button.getAttribute('data-facebook') || '';
        addrEl.value      = button.getAttribute('data-address') || '';
        descEl.value      = button.getAttribute('data-description') || '';
       
        statusEl.value    = button.getAttribute('data-status') || 'active';
        notesEl.value     = button.getAttribute('data-notes') || '';

        // Subscription data
        const subPlanId   = button.getAttribute('data-sub_plan_id') || '';
        const subTrialEnd = button.getAttribute('data-sub_trial_end') || '';
        const subPrice    = button.getAttribute('data-sub_price_month') || '';
        const subNotes    = button.getAttribute('data-sub_notes') || '';

        if (subPlanEl && subPlanId) {
            subPlanEl.value = subPlanId;
        }
        if (subTrialEl && subTrialEnd) {
            subTrialEl.value = subTrialEnd;
        }
        if (subPriceEl) {
            subPriceEl.value = subPrice;
        }
        if (subNotesEl) {
            subNotesEl.value = subNotes;
        }
    }
});

// Auto-fill owner fields when picking existing user
const existingUserEl = document.getElementById('biz-existing-user');
const ownerNameEl    = document.getElementById('biz-owner-name');
const ownerEmailEl   = document.getElementById('biz-owner-email');

if (existingUserEl) {
    existingUserEl.addEventListener('change', function () {
      const selected = this.options[this.selectedIndex];

      if (this.value) {
        const name  = selected.getAttribute('data-name')  || '';
        const email = selected.getAttribute('data-email') || '';
        ownerNameEl.value  = name;
        ownerEmailEl.value = email;
      } else {
        ownerNameEl.value  = '';
        ownerEmailEl.value = '';
      }
    });
}
</script>
</body>
</html>

