<?php
// admin/admin_header.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Costa Rica Caribbean</title>

  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body{background:#f6f7fb}
    .admin-shell{display:flex;min-height:100vh}
    .admin-sidebar{
      width:260px;background:#111827;color:#fff;position:sticky;top:0;height:100vh;
      padding:18px 14px
    }
    .admin-sidebar a{color:#e5e7eb;text-decoration:none;display:block;padding:10px 12px;border-radius:10px}
    .admin-sidebar a:hover{background:rgba(255,255,255,.08)}
    .admin-brand{font-weight:800;letter-spacing:.2px;font-size:1.05rem;margin-bottom:14px}
    .admin-content{flex:1;padding:24px}
    .admin-card{background:#fff;border-radius:14px;box-shadow:0 10px 24px rgba(0,0,0,.06)}
    .table thead th{background:#f3f4f6}
    .badge-soft{background:#eef2ff;color:#3730a3}
  </style>
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="admin-brand">CostaRicaCaribbean • Admin</div>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="admin_create_beach.php">🏝️ Beaches</a>
    <a href="admin_beach_blog_entries.php">📝 Beach Blog Entries</a>
    <a href="admin_restaurants.php">🍽️ Restaurants</a>
    <a href="admin_local_services.php">🛠️ Local Services</a>
    <a href="admin_activities.php">🧭 Activities</a>
    <hr style="border-color:rgba(255,255,255,.15)">
    <a href="logout.php">🚪 Logout</a>
  </aside>

  <main class="admin-content">
