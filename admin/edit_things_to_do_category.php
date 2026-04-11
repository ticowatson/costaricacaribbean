<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

// Look for ID from POST (form submission) or GET (direct access)
$id = $_POST['id'] ?? $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $conn->real_escape_string($_POST['name']);
  $conn->query("UPDATE things_to_do_categories SET name = '$name' WHERE id = $id");
  header("Location: admin_things_to_do_categories.php?success=1");
  exit;
}

// Optional: only fetch for preview if accessed directly by GET (you can remove this part if not needed anymore)
$result = $conn->query("SELECT * FROM things_to_do_categories WHERE id = $id");
$category = $result->fetch_assoc();

if (!$category && $_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo "Category not found.";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $conn->real_escape_string($_POST['name']);
  $conn->query("UPDATE things_to_do_categories SET name = '$name' WHERE id = $id");
  header("Location: admin_things_to_do_categories.php?success=1");
  exit;
}
?>

<?php include('../header.php'); ?>
<div class="admin-container">
  <h1>Edit Category</h1>
  <form method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
    <button type="submit" class="btn-save">Update</button>
    <a href="admin_things_to_do_categories.php" class="btn-cancel">Cancel</a>
  </form>
</div>
<?php include('../footer.php'); ?>
✅ 2. delete_things_to_do_category.php
php
Copy
Edit
<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

$conn = new mysqli("localhost", "root", "", "caribe_vibes");

$id = $_GET['id'] ?? 0;
$conn->query("DELETE FROM things_to_do_categories WHERE id = $id");
header("Location: admin_things_to_do_categories.php?success=1");
exit;
?>