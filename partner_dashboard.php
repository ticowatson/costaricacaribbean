<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: log.php");
    exit;
}

include 'connect.php';

$uid = (int)$_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? '';
$meRes = $conn->query("SELECT name, email, whatsapp_number FROM users WHERE id = $uid");
$me = $meRes->fetch_assoc();
// activities
$actRes = $conn->query("
    SELECT ua.*, ac.name AS category_name
    FROM user_activities ua
    LEFT JOIN activity_categories ac ON ua.category_id = ac.id
    WHERE ua.user_id = $uid
    ORDER BY ua.created_at DESC
");

// bookings for this partner
$bookRes = $conn->query("
    SELECT ub.*, ua.title
    FROM user_bookings ub
    JOIN user_activities ua ON ub.activity_id = ua.id
    WHERE ua.user_id = $uid
    ORDER BY ub.created_at DESC
    LIMIT 50
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Activities – Partner Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f3f5f4; }
        .page-header { margin-top: 70px; margin-bottom: 24px; }
        .wh-btn {
            display:inline-block;
            padding:3px 10px;
            background:#25D366;
            color:#fff;
            border-radius:999px;
            font-size:0.7rem;
            text-decoration:none;
        }
        .wh-btn:hover { opacity:.85; color:#fff; }
    </style>
</head>
<body>
<div class="alert alert-info mt-3">
  <form method="post" action="user_save_whatsapp.php" class="d-flex gap-2 align-items-center">
    <div>
      <strong>WhatsApp for reservations:</strong>
      <small class="d-block">We will send you a message here every time someone books your activity.</small>
    </div>
    <input type="text" name="whatsapp_number"
           value="<?php echo htmlspecialchars($me['whatsapp_number'] ?? ''); ?>"
           class="form-control form-control-sm" style="max-width:200px;" placeholder="50688901234">
    <button class="btn btn-sm btn-primary" type="submit">Save</button>
  </form>
</div>
<a href="logout.php" class="btn btn-outline-danger btn-sm float-end mt-2 me-2">Logout</a>

<div class="container page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Hi <?php echo htmlspecialchars($user_name); ?> 👋</h1>
            <p class="text-muted mb-0">Manage your activities and see your latest bookings.</p>
        </div>
        <div>
            <a href="user_activity_new.php" class="btn btn-success">+ Add activity</a>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <!-- LEFT: activities -->
        <div class="col-lg-7">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">My activities</h2>
            </div>

            <?php if ($actRes && $actRes->num_rows): ?>
                <div class="list-group">
                    <?php while($a = $actRes->fetch_assoc()): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?php echo htmlspecialchars($a['title']); ?></strong>
                                <div class="text-muted" style="font-size:0.8rem;">
                                    <?php echo htmlspecialchars($a['category_name'] ?? '—'); ?>
                                </div>
                                <div class="text-muted" style="font-size:0.8rem;">
                                    <?php echo htmlspecialchars($a['currency']) . ' ' . number_format($a['price'], 0); ?>
                                    <?php if (!empty($a['duration_label'])): ?>
                                        · <?php echo htmlspecialchars($a['duration_label']); ?>
                                    <?php endif; ?>
                                    <?php if (!(int)$a['is_active']): ?>
                                        · <span class="badge text-bg-secondary">inactive</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="user_activity_edit.php?id=<?php echo $a['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    You have no activities yet. <a href="user_activity_new.php">Add your first activity</a>.
                </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT: bookings with full details -->
 <div class="col-lg-5">
    <h2 class="h5 mb-3">Recent bookings</h2>
    <?php if ($bookRes && $bookRes->num_rows): ?>
        <div class="list-group">
            <?php while($b = $bookRes->fetch_assoc()): ?>
                <?php
                    // wa link from phone
                    $wa_link = '';
                    if (!empty($b['customer_phone'])) {
                        $raw = preg_replace('/\D+/', '', $b['customer_phone']);
                        if ($raw !== '') {
                            $wa_link = "https://wa.me/" . $raw;
                        }
                    }
                ?>
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong><?php echo htmlspecialchars($b['title']); ?></strong>
                        <!-- current status -->
                        <span class="badge bg-light text-dark"><?php echo htmlspecialchars($b['status'] ?? 'new'); ?></span>
                    </div>

                    <div style="font-size:0.85rem; margin-top:4px;">
                        <strong><?php echo htmlspecialchars($b['customer_name'] ?? 'Guest'); ?></strong>
                        <?php if (!empty($b['customer_email'])): ?>
                            · <a href="mailto:<?php echo htmlspecialchars($b['customer_email']); ?>">
                                <?php echo htmlspecialchars($b['customer_email']); ?>
                              </a>
                        <?php endif; ?>
                        <?php if (!empty($b['customer_phone'])): ?>
                            · <span><?php echo htmlspecialchars($b['customer_phone']); ?></span>
                            <?php if ($wa_link): ?>
                                · <a class="wh-btn" href="<?php echo $wa_link; ?>" target="_blank">WhatsApp</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <div style="font-size:0.78rem; color:#555; margin-top:3px;">
                        <?php if (!empty($b['date'])): ?>
                            <?php echo htmlspecialchars($b['date']); ?>
                        <?php endif; ?>
                        <?php if (!empty($b['time'])): ?>
                            · <?php echo htmlspecialchars($b['time']); ?>
                        <?php endif; ?>
                        <?php if (!empty($b['num_people'])): ?>
                            · <?php echo (int)$b['num_people']; ?> pax
                        <?php endif; ?>
                        <?php if (!empty($b['total'])): ?>
                            · ₡<?php echo number_format($b['total'], 2); ?>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($b['created_at'])): ?>
                        <div style="font-size:0.7rem; color:#999; margin-top:3px;">
                            booked on <?php echo htmlspecialchars($b['created_at']); ?>
                        </div>
                    <?php endif; ?>

                    <!-- status update form -->
                    <form action="partner_booking_update.php" method="post" class="d-flex gap-2 mt-2" style="max-width:280px;">
                        <input type="hidden" name="booking_id" value="<?php echo (int)$b['id']; ?>">
                        <select name="status" class="form-select form-select-sm">
                            <?php
                            $current = $b['status'] ?? 'new';
                            $statuses = ['new' => 'New', 'confirmed' => 'Confirmed', 'canceled' => 'Canceled'];
                            foreach ($statuses as $val => $label):
                            ?>
                                <option value="<?php echo $val; ?>" <?php if ($current === $val) echo 'selected'; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-sm btn-primary" type="submit">Update</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-muted">No bookings yet. When someone books your activity, it will show up here.</p>
    <?php endif; ?>
</div>

    </div>
</div>

</body>
</html>
