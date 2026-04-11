<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include('../header.php');
include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $slug = $_POST['slug'];
    $hero_class = $_POST['hero_class'];
    $description1 = $_POST['description1'];
    $description2 = $_POST['description2'];

    $stmt = $conn->prepare("INSERT INTO beaches (name, slug, hero_class, description1, description2) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $slug, $hero_class, $description1, $description2);
    $stmt->execute();

    $new_beach_id = $stmt->insert_id;

    // Handle image uploads (optional)
    if (!empty($_FILES['images']['name'][0])) {
        for ($i = 0; $i < count($_FILES['images']['name']); $i++) {
            $filename = $_FILES['images']['name'][$i];
            $tmp = $_FILES['images']['tmp_name'][$i];
            $caption = $_POST['captions'][$i] ?? '';
            $alt_text = $_POST['alts'][$i] ?? '';
            $modal_order = $i + 1;

            $target_path = "../beach/images/" . basename($filename);
            move_uploaded_file($tmp, $target_path);

            $img_stmt = $conn->prepare("INSERT INTO beach_images (beach_id, filename, caption, alt_text, modal_order) VALUES (?, ?, ?, ?, ?)");
            $img_stmt->bind_param("isssi", $new_beach_id, $filename, $caption, $alt_text, $modal_order);
            $img_stmt->execute();
        }
    }

    header("Location: dashboard.php");
    exit;
}
?>

<div class="admin-container">
  <h1>Add New Beach</h1>

  <form method="POST" enctype="multipart/form-data" class="admin-form">
    <label>Beach Name</label>
    <input type="text" name="name" required>

    <label>Slug (for URL)</label>
    <input type="text" name="slug" placeholder="e.g. punta-uva" required>

    <label>Hero Class (optional CSS class for hero banner)</label>
    <input type="text" name="hero_class" placeholder="e.g. punta-hero">

    <label>Introduction Paragraph</label>
    <textarea name="description1" rows="4" required></textarea>

    <label>Second Paragraph</label>
    <textarea name="description2" rows="4" required></textarea>

    <label>Upload Images (up to 5)</label>
    <input type="file" name="images[]" multiple accept="image/*">

    <label>Captions (match the image order)</label>
    <textarea name="captions[]" rows="2" placeholder="One caption per image..."></textarea>

    <label>Alt Texts (match the image order)</label>
    <textarea name="alts[]" rows="2" placeholder="One alt text per image..."></textarea>

    <button type="submit" class="btn-save">Save Beach</button>
  </form>
</div>

<?php include('../footer.php'); ?>