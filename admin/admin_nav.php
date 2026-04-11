<!-- admin_nav.php -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">CostaRicaCaribbean Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link <?php if(str_contains($_SERVER['PHP_SELF'], 'admin_activity_categories')) echo 'active'; ?>" href="admin_activity_categories.php">
            🗂️ Categories
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if(str_contains($_SERVER['PHP_SELF'], 'admin_activities.php')) echo 'active'; ?>" href="admin_activities.php">
            🏄 Add Activity
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="admin_all_bookings.php">🚐 Check Bookings)</a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="../index.php" target="_blank">⬅️ Back to Site</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
