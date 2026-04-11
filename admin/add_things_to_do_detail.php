<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $thing_id = $_POST['thing_id'];
  $paragraph1 = $conn->real_escape_string($_POST['paragraph1']);
  $paragraph2 = $conn->real_escape_string($_POST['paragraph2']);

  $uploads_dir = '../images';
  $images = [];
  for ($i = 1; $i <= 4; $i++) {
    $fileKey = "image$i";
    if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
      $tmp_name = $_FILES[$fileKey]['tmp_name'];
      $name = basename($_FILES[$fileKey]['name']);
      move_uploaded_file($tmp_name, "$uploads_dir/$name");
      $images[$i] = "/images/$name";
    } else {
      $images[$i] = '';
    }
  }

  $captions = [];
  for ($i = 1; $i <= 4; $i++) {
    $captions[$i] = $conn->real_escape_string($_POST["caption$i"] ?? '');
  }

  $stmt = $conn->prepare("REPLACE INTO things_to_do_content (thing_id, paragraph1, image1, caption1, image2, caption2, image3, caption3, image4, caption4, paragraph2) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param(
    "isssssssssss",
    $thing_id,
    $paragraph1,
    $images[1], $captions[1],
    $images[2], $captions[2],
    $images[3], $captions[3],
    $images[4], $captions[4],
    $paragraph2
  );

  if ($stmt->execute()) {
    header("Location: admin_things_to_do_detail.php?success=1");
    exit;
  } else {
    echo "Error saving detail: " . $stmt->error;
  }
}

include('../header.php');
?>

<div class="admin-container">
  <h1>Manage Detailed Content for Things to Do</h1>

  <div class="nav-links">
    <a href="dashboard.php">&larr; Back to Dashboard</a>
    <a href="admin_things_to_do.php">&larr; Back to Things to Do</a>
  </div>

  <button id="openAddModal" class="btn-add">+ Add New Detail</button>

  <table class="admin-table">
    <thead>
      <tr>
        <th>Thing to Do</th>
        <th>Beach</th>
        <th>Category</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT d.thing_id, t.label, t.beach_id, t.category_id, b.name AS beach, c.name AS category
              FROM things_to_do_content d
              LEFT JOIN things_to_do t ON d.thing_id = t.id
              LEFT JOIN beaches b ON t.beach_id = b.id
              LEFT JOIN things_to_do_categories c ON t.category_id = c.id
              ORDER BY b.name, c.name, t.label";
      $result = $conn->query($sql);
      while ($row = $result->fetch_assoc()):
      ?>
        <tr>
          <td><?php echo htmlspecialchars($row['label']); ?></td>
          <td><?php echo htmlspecialchars($row['beach']); ?></td>
          <td><?php echo htmlspecialchars($row['category']); ?></td>
          <td>
            <button class="btn-edit" onclick="openEditModal(<?php echo $row['thing_id']; ?>)">Edit</button>
            <button class="btn-delete" onclick="openDeleteModal(<?php echo $row['thing_id']; ?>)">Delete</button>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Add Detail Modal -->
<div id="addModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('addModal')">&times;</span>
    <h2>Add New Detailed Content</h2>
    <form action="add_things_to_do_detail.php" method="POST" enctype="multipart/form-data">
      <label>Thing to Do:</label>
      <select name="thing_id" required>
        <?php
        $things = $conn->query("SELECT t.id, t.label, b.name AS beach, c.name AS category
                                FROM things_to_do t
                                LEFT JOIN beaches b ON t.beach_id = b.id
                                LEFT JOIN things_to_do_categories c ON t.category_id = c.id
                                ORDER BY b.name, c.name, t.label");
        while ($thing = $things->fetch_assoc()) {
          echo "<option value='{$thing['id']}'>" . htmlspecialchars("{$thing['label']} ({$thing['beach']} - {$thing['category']})") . "</option>";
        }
        ?>
      </select>

      <label>Paragraph:</label>
      <textarea name="paragraph" rows="4" required></textarea>

      <?php for ($i = 1; $i <= 4; $i++): ?>
        <label>Image <?php echo $i; ?>:</label>
        <input type="file" name="image<?php echo $i; ?>">

        <label>Caption <?php echo $i; ?>:</label>
        <input type="text" name="caption<?php echo $i; ?>">
      <?php endfor; ?>

      <button type="submit" class="btn-save">Save</button>
    </form>
  </div>
</div>

<?php include('../footer.php'); ?>

<style>
.nav-links {
  margin-bottom: 20px;
}
.nav-links a {
  margin-right: 15px;
  color: #007bff;
  text-decoration: none;
  font-weight: bold;
}
.nav-links a:hover {
  text-decoration: underline;
}
</style>

<script>
function closeModal(id) {
  document.getElementById(id).style.display = "none";
}

document.getElementById("openAddModal").onclick = function () {
  document.getElementById("addModal").style.display = "block";
};
</script>

