<?php
include '../connect.php';

// get categories for dropdown
$catRes = $conn->query("SELECT id, name FROM activity_categories WHERE is_active = 1 ORDER BY name");
$categories = [];
while ($c = $catRes->fetch_assoc()) $categories[] = $c;
// distinct operators to reuse in the "Add Option" modal
$operatorsList = [];
$opRes = $conn->query("
    SELECT 
        MIN(id) AS any_id,
        operator_name,
        operator_phone,
        operator_whatsapp,
        operator_notes
    FROM activity_options
    WHERE operator_name IS NOT NULL
      AND operator_name <> ''
    GROUP BY 
        operator_name,
        operator_phone,
        operator_whatsapp,
        operator_notes
    ORDER BY operator_name
");
if ($opRes) {
    while ($row = $opRes->fetch_assoc()) {
        $operatorsList[] = $row;
    }
}

$selectedCat = isset($_GET['cat']) ? (int)$_GET['cat'] : (count($categories) ? $categories[0]['id'] : 0);

$options = [];
if ($selectedCat) {
    $sql = "
        SELECT ao.*,
               (acont.id IS NOT NULL) AS has_content
        FROM activity_options ao
        LEFT JOIN activity_content acont
            ON acont.activity_option_id = ao.id
        WHERE ao.category_id = $selectedCat
        ORDER BY ao.display_order, ao.title
    ";
    $optRes = $conn->query($sql);
    while ($o = $optRes->fetch_assoc()) $options[] = $o;
}

function h($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin – Activity Options</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">
    <?php include 'admin_nav.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Activity Options</h1>
        <?php if ($selectedCat): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOptionModal">
            Add Option
        </button>
        <?php endif; ?>
    </div>

    <form method="get" class="mb-3">
        <label class="form-label">Select Category:</label>
        <select name="cat" onchange="this.form.submit()" class="form-select" style="max-width:300px;">
            <?php foreach($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php if($c['id']==$selectedCat) echo 'selected'; ?>>
                    <?php echo h($c['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($selectedCat): ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Plan</th>
                <th>Booking</th>
                <th>Operator</th>
                <th>Active</th>
                <th>Order</th>
                <th>Gallery</th>
                <th>Content</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach($options as $row): 
            $opt_id = (int)$row['id'];
            $cntRes = $conn->query("SELECT COUNT(*) AS c FROM activity_option_images WHERE option_id = $opt_id");
            $cntRow = $cntRes->fetch_assoc();
            $galleryCount = (int)$cntRow['c'];
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if ($row['main_image']): ?>
                        <img src="../<?php echo h($row['main_image']); ?>"
                             style="width:60px;height:40px;object-fit:cover;">
                    <?php endif; ?>
                </td>
                <td><?php echo h($row['title']); ?></td>
                <td><?php echo h($row['currency']).' '.number_format($row['price'],0); ?></td>
                <td><?php echo h($row['duration_label']); ?></td>
                <td><?php echo h($row['plan_type'] ?? ''); ?></td>
                <td><?php echo h($row['booking_mode'] ?? ''); ?></td>
                <td>
                    <?php
                    // Name
                    if (!empty($row['operator_name'])): ?>
                        <strong><?php echo h($row['operator_name']); ?></strong><br>
                    <?php else: ?>
                        <span class="text-muted">—</span><br>
                    <?php endif; ?>

                    <?php
                    // Phone: clickable tel:
                    if (!empty($row['operator_phone'])):
                        $phoneDigits = preg_replace('/\D+/', '', $row['operator_phone']);
                        ?>
                        <a href="tel:<?php echo $phoneDigits; ?>" class="d-block text-decoration-none">
                            📞 <?php echo h($row['operator_phone']); ?>
                        </a>
                    <?php endif; ?>

                    <?php
                    // WhatsApp: clickable wa.me
                    if (!empty($row['operator_whatsapp'])):
                        $waDigits = preg_replace('/\D+/', '', $row['operator_whatsapp']);
                        ?>
                        <a href="https://wa.me/<?php echo $waDigits; ?>" target="_blank"
                           class="d-block text-decoration-none">
                            💬 <?php echo h($row['operator_whatsapp']); ?>
                        </a>
                    <?php endif; ?>
                </td>

                <td><?php echo $row['is_active'] ? 'Yes' : 'No'; ?></td>
                <td><?php echo $row['display_order']; ?></td>
                <td><?php echo $galleryCount; ?> imgs</td>

                <td>
                    <?php if (!empty($row['has_content'])): ?>
                        <a href="admin_edit_activity_content.php?id=<?php echo $row['id']; ?>&partner=0"
                           class="btn btn-sm btn-info">
                            Edit content
                        </a>
                    <?php else: ?>
                        <a href="admin_edit_activity_content.php?id=<?php echo $row['id']; ?>&partner=0"
                           class="btn btn-sm btn-outline-secondary">
                            Add content
                        </a>
                    <?php endif; ?>
                </td>

                <td>
                    <a href="admin_edit_activity_option.php?id=<?php echo $row['id']; ?>&cat=<?php echo $selectedCat; ?>"
                       class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <a class="btn btn-sm btn-danger"
                       href="delete_activity_option.php?id=<?php echo $row['id']; ?>&cat=<?php echo $selectedCat; ?>"
                       onclick="return confirm('Delete this option?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <!-- ADD OPTION MODAL -->
    <div class="modal fade" id="addOptionModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="post" action="add_activity_option.php" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Add Activity Option</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <input type="hidden" name="category_id" value="<?php echo $selectedCat; ?>">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Currency</label>
                    <input type="text" name="currency" class="form-control" value="CRC">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Duration label</label>
                    <input type="text" name="duration_label" class="form-control"
                           placeholder="2 hours, Half day...">
                </div>
            </div>

            <hr class="my-3">
            <h5 class="mb-3">Operator (internal)</h5>
<?php if (!empty($operatorsList)): ?>
<hr class="my-3">
<h5 class="mb-2">Reuse existing operator</h5>
<div class="mb-3">
    <label class="form-label">Copy operator from existing guide</label>
    <select id="copy_operator" class="form-select">
        <option value="">-- Select guide --</option>
        <?php foreach ($operatorsList as $op): ?>
            <?php
            $opName  = h($op['operator_name']);
            $opPhone = h($op['operator_phone']);
            $opWA    = h($op['operator_whatsapp']);
            // reducir notas para mostrar en el label
            $shortNotes = trim($op['operator_notes']);
            if (strlen($shortNotes) > 40) {
                $shortNotes = substr($shortNotes, 0, 37) . '...';
            }
            ?>
            <option
                data-name="<?php echo $opName; ?>"
                data-phone="<?php echo $opPhone; ?>"
                data-whatsapp="<?php echo $opWA; ?>"
                data-notes="<?php echo h($op['operator_notes']); ?>"
            >
                <?php echo $opName; ?>
                <?php if ($opPhone): ?> (<?php echo $opPhone; ?>)<?php endif; ?>
                <?php if ($shortNotes): ?> - <?php echo h($shortNotes); ?><?php endif; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <small class="text-muted">
        Select an existing guide to auto-fill the operator fields below.
    </small>
</div>
<?php endif; ?>

<hr class="my-3">
<h5 class="mb-3">Operator (internal)</h5>

            <div class="mb-3">
                <label class="form-label">Internal guide / operator name</label>
                <input type="text" name="operator_name" class="form-control"
                       placeholder="e.g. Luis Fernández, Caribbean Jungle Tours">
                <small class="text-muted">Internal only. Not shown to customers.</small>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Operator phone</label>
                    <input type="text" name="operator_phone" class="form-control"
                           placeholder="+506 8xx xxx xx">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Operator WhatsApp</label>
                    <input type="text" name="operator_whatsapp" class="form-control"
                           placeholder="+506 8xx xxx xx">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Internal notes</label>
                <textarea name="operator_notes" class="form-control" rows="2"
                          placeholder="Only Tue–Sun, minimum 4 people, speaks English & French..."></textarea>
            </div>

            <hr class="my-3">
            <h5 class="mb-3">Tour details (shown to customer)</h5>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Min age</label>
                    <input type="number" name="min_age" class="form-control" min="0" placeholder="e.g. 6">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Max age</label>
                    <input type="number" name="max_age" class="form-control" min="0" placeholder="e.g. 65">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kids allowed?</label>
                    <select name="kids_allowed" class="form-select">
                        <option value="1" selected>Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Difficulty</label>
                    <select name="difficulty_level" class="form-select">
                        <option value="">Select…</option>
                        <option value="Easy">Easy</option>
                        <option value="Moderate">Moderate</option>
                        <option value="Challenging">Challenging</option>
                        <option value="Expert">Expert</option>
                    </select>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Good for</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="good_for_families" value="1"
                               id="add-good-families">
                        <label class="form-check-label" for="add-good-families">Families</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="good_for_couples" value="1"
                               id="add-good-couples">
                        <label class="form-check-label" for="add-good-couples">Couples</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="good_for_groups" value="1"
                               id="add-good-groups">
                        <label class="form-check-label" for="add-good-groups">Groups</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Languages</label>
                <input type="text" name="languages" class="form-control"
                       placeholder="e.g. Spanish, English, French">
            </div>

            <div class="mb-3">
                <label class="form-label">What’s included</label>
                <textarea name="includes_text" class="form-control" rows="2"
                          placeholder="Guide, equipment, water, snacks…"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Not included</label>
                <textarea name="excludes_text" class="form-control" rows="2"
                          placeholder="Transport from hotel, lunch…"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">What to bring</label>
                <textarea name="what_to_bring" class="form-control" rows="2"
                          placeholder="Closed shoes, insect repellent, sunscreen…"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Important notes</label>
                <textarea name="important_notes" class="form-control" rows="2"
                          placeholder="Tours may be cancelled due to strong rain, etc."></textarea>
            </div>

            <hr class="my-3">
            <h5 class="mb-3">Plan & booking mode</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Plan type</label>
                    <select name="plan_type" class="form-select">
                        <option value="free">Free (promo / internal)</option>
                        <option value="basic" selected>Basic (listed + WhatsApp)</option>
                        <option value="full">Full (listed + marketplace)</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Booking mode</label>
                    <select name="booking_mode" class="form-select">
                        <option value="whatsapp" selected>WhatsApp only (they pay the operator)</option>
                        <option value="marketplace">Marketplace (you charge, then pay operator)</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Gallery images</label>
                <input type="file" name="extra_images[]" multiple accept="image/*" class="form-control">
                <small class="text-muted">You can select several.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Main Image</label>
                <input type="file" name="main_image" class="form-control">
                <small class="text-muted">If empty, front-end will show category image.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Display order</label>
                <input type="number" name="display_order" class="form-control" value="0">
            </div>

            <div class="mb-3">
                <label class="form-label">Active</label>
                <select name="is_active" class="form-select">
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Uses fixed schedules?</label>
                <select name="uses_schedule" id="uses_schedule" class="form-select">
                    <option value="0">No, it's flexible</option>
                    <option value="1">Yes, it runs at fixed times</option>
                </select>
            </div>

            <div id="schedule_box"
                 style="display:none; border:1px solid #eee; padding:10px; border-radius:6px; margin-bottom:15px;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="mb-0">Schedules for this activity</label>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="addScheduleRow()">
                        + Add time
                    </button>
                </div>
                <small class="text-muted d-block mb-2">
                    Example: 09:00, 11:30, 14:00 — each with minimum 2 people.
                </small>
                <div id="schedule_rows"></div>
            </div>

          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
            <button class="btn btn-primary" type="submit">Save</button>
          </div>
        </form>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    const usesScheduleSelect = document.getElementById('uses_schedule');
    const scheduleBox = document.getElementById('schedule_box');

    if (usesScheduleSelect && scheduleBox) {
        usesScheduleSelect.addEventListener('change', function () {
            scheduleBox.style.display = (this.value === '1') ? 'block' : 'none';
            if (this.value === '1' && document.getElementById('schedule_rows').children.length === 0) {
                addScheduleRow();
            }
        });
    }

    function addScheduleRow(timeVal = '', minVal = '2', maxVal = '') {
        const box = document.getElementById('schedule_rows');
        if (!box) return;

        const row = document.createElement('div');
        row.className = "row g-2 align-items-end mb-2";
        row.innerHTML = `
            <div class="col-md-4">
                <label class="form-label">Time</label>
                <input type="time" name="schedule_time[]" class="form-control" value="${timeVal}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Min people</label>
                <input type="number" name="schedule_min[]" class="form-control" value="${minVal}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Max people</label>
                <input type="number" name="schedule_max[]" class="form-control" value="${maxVal}">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger w-100"
                        onclick="this.closest('.row').remove()">X</button>
            </div>
        `;
        box.appendChild(row);
    }
        // Reuse existing operator: fill operator fields when you select one
    const operatorSelect = document.getElementById('copy_operator');
    if (operatorSelect) {
        operatorSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (!opt || !opt.dataset.name) {
                // reset? podrías limpiar si quieres:
                // document.querySelector('input[name="operator_name"]').value = '';
                return;
            }

            const nameInput   = document.querySelector('input[name="operator_name"]');
            const phoneInput  = document.querySelector('input[name="operator_phone"]');
            const waInput     = document.querySelector('input[name="operator_whatsapp"]');
            const notesInput  = document.querySelector('textarea[name="operator_notes"]');

            if (nameInput)  nameInput.value  = opt.dataset.name || '';
            if (phoneInput) phoneInput.value = opt.dataset.phone || '';
            if (waInput)    waInput.value    = opt.dataset.whatsapp || '';
            if (notesInput) notesInput.value = opt.dataset.notes || '';
        });
    }

    </script>
</body>
</html>
