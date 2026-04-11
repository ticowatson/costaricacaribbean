<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <title>Book Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="../css/style.css" />
  <link href="../css/styleblog.css" rel="stylesheet" type="text/css"/>
<?php include('../header.php'); ?>
<div class="admin-container">
  <h1>Caribe Vibes Admin Dashboard</h1>
  <row align="center">
    <a href="logout.php" class="btn-logout">Logout</a>
  </row>

  <div class="dashboard-grid">
      
         <a href="admin_businesses.php" class="dashboard-card">
      <h2>Businesses</h2>
      <p>Manage Businesses.</p>
    </a>
      
           <a href="admin_business_subscriptions.php" class="dashboard-card">
      <h2>Business Subscriptions</h2>
      <p>Manage Subscriptions.</p>
    </a>
      
      <a href="admin_restaurants.php" class="dashboard-card">
      <h2>Restaurants</h2>
      <p>Manage restaurants.</p>
    </a>
      
              <a href="admin_activity_categories.php" class="dashboard-card">
      <h2>Activities</h2>
      <p>Manage categories for grouping activities.</p>
    </a>
    <a href="admin_local_services.php" class="dashboard-card">
      <h2>Local Services</h2>
      <p>Manage local businesses by beach and category.</p>
    </a>

    <a href="admin_service_categories.php" class="dashboard-card">
      <h2>Local Service Categories / Subcategories</h2>
      <p>Add or edit categories used for classifying services.</p>
    </a>

    <a href="../caribe_vibes_rental_site/admin_rental_overview.php" class="dashboard-card">
      <h2>Rentals</h2>
      <p>View and manage beach equipment and ATV rentals.</p>
    </a>

    <a href="admin_users.php" class="dashboard-card">
      <h2>Admin Users</h2>
      <p>Create and manage admin login accounts. (Coming soon)</p>
    </a>

    <a href="admin_create_beach.php" class="dashboard-card">
      <h2>Beaches</h2>
      <p>Create and manage beach pages and blog content.</p>
    </a>
         <a href="admin_beach_blog_entries.php" class="dashboard-card">
      <h2>Manage Beaches Content blog</h2>
      <p>Add or edit categories used for classifying services.</p>
    </a>
      <a href="admin_analytics.php" class="dashboard-card">
      <h2>Analytics</h2>
      <p>Qr Code and Whatsapp Clicks</p>
    </a>

<!--    <a href="admin_things_to_do.php" class="dashboard-card">
      <h2>Things to Do NOT IN USE</h2>
      <p>Add and manage activities at each beach.</p>
    </a>

    <a href="admin_things_to_do_categories.php" class="dashboard-card">
      <h2>Things to Do Categories NOT IN USE</h2>
      <p>Manage categories for grouping activities.</p>
    </a>
  <a href="admin_tours.php" class="dashboard-card">
      <h2>Tours/NOT IN USE </h2>
      <p>Manage categories for grouping activities.</p>
    </a>  !-->

             <a href="admin_all_bookings.php" class="dashboard-card">
      <h2>All Bookings</h2>
      <p>Manage activity bookings</p>
    </a>
   
  </div>
</div>
<?php include('../footer.php'); ?>

<style>
.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-top: 30px;
}
.dashboard-card {
  padding: 20px;
  border-radius: 8px;
  background-color: #f2f2f2;
  text-decoration: none;
  color: #333;
  border: 1px solid #ccc;
  transition: all 0.2s ease;
}
.dashboard-card:hover {
  background-color: #e8e8e8;
  transform: translateY(-2px);
}
.dashboard-card h2 {
  margin-top: 0;
  font-size: 1.5em;
}
.dashboard-card p {
  font-size: 0.95em;
  color: #666;
}
</style>

</body>
</html>
