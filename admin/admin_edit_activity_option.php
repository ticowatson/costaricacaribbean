<?php
// admin_edit_activity_option.php
session_start();
// if you use admin login, keep the check:
if (!isset($_SESSION['admin_user_id'])) {
    // header("Location: index.php");
    // exit;
}

include '../connect.php';

$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

if ($id <= 0) {
    die("Invalid activity option ID");
}

// Fetch the option
$sql = "SELECT * FROM activity_options WHERE id = $id LIMIT 1";
$res = $conn->query($sql);
if (!$res || $res->num_rows === 0) {
    die("Activity option not found.");
}
$opt = $res->fetch_assoc();

// small helpers
function h($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Activity Option</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<?php include 'admin_nav.php'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Edit Activity Option: <?php echo h($opt['title']); ?></h1>
        <a href="admin_activity_options.php<?php echo $cat ? '?cat='.$cat : ''; ?>" 
           class="btn btn-secondary">
            ← Back to options
        </a>

    </div>

    <form method="post" action="edit_activity_option.php" enctype="multipart/form-data" class="mb-5">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <input type="hidden" name="category_id" value="<?php echo $cat; ?>">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" required
                   value="<?php echo h($opt['title']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?php echo h($opt['description']); ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control"
                       value="<?php echo h($opt['price']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Currency</label>
                <input type="text" name="currency" class="form-control"
                       value="<?php echo h($opt['currency']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Duration label</label>
                <input type="text" name="duration_label" class="form-control"
                       value="<?php echo h($opt['duration_label']); ?>">
            </div>
        </div>

        <hr class="my-3">
        <h5 class="mb-3">Operator (internal)</h5>

        <div class="mb-3">
            <label class="form-label">Internal guide / operator name</label>
            <input type="text" name="operator_name" class="form-control"
                   value="<?php echo h($opt['operator_name']); ?>">
            <small class="text-muted">Internal only. Not shown to customers.</small>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Operator phone</label>
                <input type="text" name="operator_phone" class="form-control"
                       value="<?php echo h($opt['operator_phone']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Operator WhatsApp</label>
                <input type="text" name="operator_whatsapp" class="form-control"
                       value="<?php echo h($opt['operator_whatsapp']); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Internal notes</label>
            <textarea name="operator_notes" class="form-control" rows="2"><?php echo h($opt['operator_notes']); ?></textarea>
        </div>

        <hr class="my-3">
        <h5 class="mb-3">Tour details (shown to customer)</h5>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Min age</label>
                <input type="number" name="min_age" class="form-control" min="0"
                       value="<?php echo h($opt['min_age']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Max age</label>
                <input type="number" name="max_age" class="form-control" min="0"
                       value="<?php echo h($opt['max_age']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Kids allowed?</label>
                <select name="kids_allowed" class="form-select">
                    <option value="1" <?php if ((int)$opt['kids_allowed'] === 1) echo 'selected'; ?>>Yes</option>
                    <option value="0" <?php if ((int)$opt['kids_allowed'] === 0) echo 'selected'; ?>>No</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Difficulty</label>
                <select name="difficulty_level" class="form-select">
                    <option value="" <?php if ($opt['difficulty_level'] === '') echo 'selected'; ?>>Select…</option>
                    <option value="Easy" <?php if ($opt['difficulty_level'] === 'Easy') echo 'selected'; ?>>Easy</option>
                    <option value="Moderate" <?php if ($opt['difficulty_level'] === 'Moderate') echo 'selected'; ?>>Moderate</option>
                    <option value="Challenging" <?php if ($opt['difficulty_level'] === 'Challenging') echo 'selected'; ?>>Challenging</option>
                    <option value="Expert" <?php if ($opt['difficulty_level'] === 'Expert') echo 'selected'; ?>>Expert</option>
                </select>
            </div>
            <div class="col-md-8 mb-3">
                <label class="form-label">Good for</label><br>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox"
                           id="good_families" name="good_for_families" value="1"
                           <?php if ((int)$opt['good_for_families'] === 1) echo 'checked'; ?>>
                    <label class="form-check-label" for="good_families">Families</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox"
                           id="good_couples" name="good_for_couples" value="1"
                           <?php if ((int)$opt['good_for_couples'] === 1) echo 'checked'; ?>>
                    <label class="form-check-label" for="good_couples">Couples</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox"
                           id="good_groups" name="good_for_groups" value="1"
                           <?php if ((int)$opt['good_for_groups'] === 1) echo 'checked'; ?>>
                    <label class="form-check-label" for="good_groups">Groups</label>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Languages</label>
            <input type="text" name="languages" class="form-control"
                   value="<?php echo h($opt['languages']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">What’s included</label>
            <textarea name="includes_text" class="form-control" rows="2"><?php echo h($opt['includes_text']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Not included</label>
            <textarea name="excludes_text" class="form-control" rows="2"><?php echo h($opt['excludes_text']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">What to bring</label>
            <textarea name="what_to_bring" class="form-control" rows="2"><?php echo h($opt['what_to_bring']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Important notes</label>
            <textarea name="important_notes" class="form-control" rows="2"><?php echo h($opt['important_notes']); ?></textarea>
        </div>

        <hr class="my-3">
        <h5 class="mb-3">Images & status</h5>

        <div class="mb-3">
            <label class="form-label">Current main image</label><br>
            <?php if (!empty($opt['main_image'])): ?>
                <img src="../<?php echo h($opt['main_image']); ?>"
                     style="width:120px;height:80px;object-fit:cover;border-radius:4px;">
            <?php else: ?>
                <span class="text-muted">None (category image will be used)</span>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload new main image (optional)</label>
            <input type="file" name="main_image" class="form-control">
            <input type="hidden" name="current_image" value="<?php echo h($opt['main_image']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Display order</label>
            <input type="number" name="display_order" class="form-control"
                   value="<?php echo h($opt['display_order']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Uses fixed schedules?</label>
            <select name="uses_schedule" class="form-select">
                <option value="0" <?php if ((int)$opt['uses_schedule'] === 0) echo 'selected'; ?>>
                    No, it's flexible
                </option>
                <option value="1" <?php if ((int)$opt['uses_schedule'] === 1) echo 'selected'; ?>>
                    Yes, it runs at fixed times
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Active</label>
            <select name="is_active" class="form-select">
                <option value="1" <?php if ((int)$opt['is_active'] === 1) echo 'selected'; ?>>Yes</option>
                <option value="0" <?php if ((int)$opt['is_active'] === 0) echo 'selected'; ?>>No</option>
            </select>
        </div>

        <hr class="my-3">
        <h5 class="mb-3">Plan & booking mode</h5>

        <?php
        $plan_type     = $opt['plan_type']     ?? 'free';
        $booking_mode  = $opt['booking_mode']  ?? 'whatsapp';
        ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Plan type</label>
                <select name="plan_type" class="form-select">
                    <option value="free" <?php if ($plan_type === 'free') echo 'selected'; ?>>
                        Free – basic listing
                    </option>
                    <option value="basic" <?php if ($plan_type === 'basic') echo 'selected'; ?>>
                        Basic – more visibility
                    </option>
                    <option value="full" <?php if ($plan_type === 'full') echo 'selected'; ?>>
                        Full – highlight + marketplace
                    </option>
                </select>
                <small class="text-muted">
                    Only for internal control of membership (Free / Basic / Full).
                </small>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Booking mode</label>
                <select name="booking_mode" class="form-select">
                    <option value="whatsapp" <?php if ($booking_mode === 'whatsapp') echo 'selected'; ?>>
                        WhatsApp only (no payment on site)
                    </option>
                    <option value="marketplace" <?php if ($booking_mode === 'marketplace') echo 'selected'; ?>>
                        Marketplace (booking form on the website)
                    </option>
                </select>
                <small class="text-muted">
                    This is what activa el formulario o solo el botón de WhatsApp en el detalle.
                </small>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="admin_activity_options.php?cat=<?php echo $cat; ?>" class="btn btn-secondary ms-2">Cancel</a>
        </div>

    </form>
</div>

</body>
</html>

