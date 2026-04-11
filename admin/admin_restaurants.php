<?php
// admin/admin_restaurants.php
include '../connect.php';

// LIST: restaurants + categories + user
$sql = "
    SELECT
        r.*,
        u.name AS user_name,
        GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS category_names
    FROM restaurants r
    LEFT JOIN users u
        ON r.user_id = u.id
    LEFT JOIN restaurant_category_links rcl
        ON rcl.restaurant_id = r.id
    LEFT JOIN restaurant_categories c
        ON c.id = rcl.category_id
    GROUP BY r.id
    ORDER BY r.created_at DESC
";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin – Restaurants</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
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
          <a class="nav-link" href="admin_restaurants.php">Restaurants</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="admin_restaurant_categories.php">Restaurant Categories</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

    
    <!-- HEADER BAR -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Restaurants</h2>
        <div class="d-flex gap-2">
            <a href="admin_restaurant_categories.php"
               class="btn btn-outline-secondary btn-sm">
                Categories
            </a>
            <!-- 👉 now a normal link, NO modal -->
            <a href="add_restaurant.php"
               class="btn btn-primary btn-sm">
               Add Restaurant
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <table class="table table-striped table-sm align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Categories</th>
                <th>Location</th>
                <th>WhatsApp</th>
                <th>Status</th>
                <th>Home</th>
<th>Priority</th>
                <th>User</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($res && $res->num_rows > 0): ?>
            <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>

                    <td>
                        <a href="restaurant_images.php?restaurant_id=<?php echo (int)$row['id']; ?>">
                            <?php if (!empty($row['main_photo'])): ?>
                                <img src="../uploads/restaurants/<?php echo htmlspecialchars($row['main_photo']); ?>"
                                     style="width:80px;height:60px;object-fit:cover;border-radius:6px;"
                                     alt="Main image">
                            <?php else: ?>
                                <div style="
                                    width:80px;height:60px;
                                    border-radius:6px;
                                    background:#eee;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    font-size:11px;
                                    color:#777;">
                                    + Add image
                                </div>
                            <?php endif; ?>
                        </a>
                    </td>

                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['category_names']); ?></td>
                    <td><?php echo htmlspecialchars($row['location_label']); ?></td>
                    <td><?php echo htmlspecialchars($row['whatsapp']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td>
  <?php echo !empty($row['show_on_homepage']) ? '✅' : '—'; ?>
</td>
<td><?php echo (int)($row['homepage_priority'] ?? 0); ?></td>
                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>

                    <td>
                        <a href="edit_restaurant.php?id=<?php echo (int)$row['id']; ?>"
                           class="btn btn-sm btn-outline-primary">
                            Edit
                        </a>
                        <a href="restaurant_images.php?restaurant_id=<?php echo (int)$row['id']; ?>"
                           class="btn btn-sm btn-outline-secondary">
                            Images
                        </a>
                        
                        <a href="admin_restaurant_menu.php?restaurant_id=<?php echo (int)$row['id']; ?>"
   class="btn btn-sm btn-outline-success">
  Menu
</a>

                        
                        
                        <a href="restaurant_content.php?restaurant_id=<?php echo (int)$row['id']; ?>"
                           class="btn btn-sm btn-outline-info">
                            Content
                        </a>
                        <a href="delete_restaurant.php?id=<?php echo (int)$row['id']; ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this restaurant and its images?');">
                           Del
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9">No restaurants found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
