<?php
// admin_edit_activity_content.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';

$isPartner = isset($_GET['partner']) && (int)$_GET['partner'] === 1;
$act_id    = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($act_id <= 0) {
    die("Invalid activity ID");
}

// Load basic activity info (title) for header
if ($isPartner) {
    $sqlAct = "SELECT id, title FROM user_activities WHERE id = $act_id LIMIT 1";
} else {
    $sqlAct = "SELECT id, title FROM activity_options WHERE id = $act_id LIMIT 1";
}
$resAct = $conn->query($sqlAct);
$activity = $resAct && $resAct->num_rows ? $resAct->fetch_assoc() : null;

if (!$activity) {
    die("Activity not found");
}

// Load existing content
if ($isPartner) {
    $sqlContent = "
        SELECT short_intro, paragraph1, paragraph2, paragraph3,
               what_to_bring, highlights, seo_keywords
        FROM activity_content
        WHERE user_activity_id = $act_id
        LIMIT 1
    ";
} else {
    $sqlContent = "
        SELECT short_intro, paragraph1, paragraph2, paragraph3,
               what_to_bring, highlights, seo_keywords
        FROM activity_content
        WHERE activity_option_id = $act_id
        LIMIT 1
    ";
}

$resContent = $conn->query($sqlContent);
$content = $resContent && $resContent->num_rows ? $resContent->fetch_assoc() : [
    'short_intro'   => '',
    'paragraph1'    => '',
    'paragraph2'    => '',
    'paragraph3'    => '',
    'what_to_bring' => '',
    'highlights'    => '',
    'seo_keywords'  => ''
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Activity Content - <?php echo htmlspecialchars($activity['title']); ?></title>
    <link rel="stylesheet" href="admin.css">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'admin_nav.php'; ?>
    <?php if (isset($_GET['saved']) && $_GET['saved'] == 1): ?>
    <div class="alert alert-success" style="max-width:600px;">
        Content saved successfully.<br>    <a href="admin_activity_options.php" class="btn btn-secondary">Go Back</a>
    </div>
<?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Activity Options</h1>
<h1>Edit Content: <?php echo htmlspecialchars($activity['title']); ?></h1>
<p><strong>Type:</strong> <?php echo $isPartner ? 'Partner activity' : 'Admin activity'; ?></p>
    </div>
<form action="save_activity_content.php" method="post">
    <input type="hidden" name="id" value="<?php echo $act_id; ?>">
    <input type="hidden" name="is_partner" value="<?php echo $isPartner ? 1 : 0; ?>">

    <div class="form-group">
        <label>Short intro (for cards / top area)</label>
        <input type="text" name="short_intro" class="form-control"
               value="<?php echo htmlspecialchars($content['short_intro']); ?>">
    </div>

    <div class="form-group">
        <label>Paragraph 1 (you can use HTML links like &lt;a href=&quot;...&quot;&gt;)</label>
        <textarea name="paragraph1" rows="4" class="form-control"><?php
            echo htmlspecialchars($content['paragraph1']);
        ?></textarea>
    </div>

    <div class="form-group">
        <label>Paragraph 2</label>
        <textarea name="paragraph2" rows="4" class="form-control"><?php
            echo htmlspecialchars($content['paragraph2']);
        ?></textarea>
    </div>

    <div class="form-group">
        <label>Paragraph 3</label>
        <textarea name="paragraph3" rows="4" class="form-control"><?php
            echo htmlspecialchars($content['paragraph3']);
        ?></textarea>
    </div>

    <div class="form-group">
        <label>What to bring (one item per line)</label>
        <textarea name="what_to_bring" rows="4" class="form-control"><?php
            echo htmlspecialchars($content['what_to_bring']);
        ?></textarea>
    </div>

    <div class="form-group">
        <label>Highlights (one highlight per line)</label>
        <textarea name="highlights" rows="4" class="form-control"><?php
            echo htmlspecialchars($content['highlights']);
        ?></textarea>
    </div>

    <div class="form-group">
        <label>SEO keywords (comma separated)</label>
        <input type="text" name="seo_keywords" class="form-control"
               value="<?php echo htmlspecialchars($content['seo_keywords']); ?>">
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="admin_activity_options.php" class="btn btn-secondary">Back</a>
</form>

</body>
</html>

