<div class="sidebar">
  <h3>Explore More Beaches</h3>
    <div class="ad-banner">
    <img src="../images/ad-sample.jpg" alt="Ad Banner">
  </div>
  <ul>
    <?php
   include '../connect.php';
    $result = $conn->query("SELECT name, slug FROM beaches ORDER BY name ASC");
    while ($row = $result->fetch_assoc()) {
      echo '<li><a href="beach.php?slug=' . $row['slug'] . '">' . $row['name'] . '</a></li>';
    }
    ?>
  </ul>

 <!-- <div class="section-title">Local Services (all beaches)</div>
  <ul>
    <li><a href="#">Transportation</a></li>
    <li><a href="#">Grocery Stores</a></li>
    <li><a href="#">Hair Salons</a></li>
    <li><a href="#">Emergency Services</a></li>
    <li><a href="#">ATMs & Finances</a></li>
  </ul>-->

    <div class="ad-banner">
    <img src="../images/ad-sample.jpg" alt="Ad Banner">
  </div>
<div class="sidebar-full-width">
    
  <h3>Caribbean Local Services</h3>
  <?php
$services_by_category = [];

// Fetch all main categories
$main_categories = $conn->query("SELECT id, name FROM service_categories WHERE parent_id IS NULL ORDER BY name ASC");

while ($main = $main_categories->fetch_assoc()) {
  $main_id = $main['id'];
  $main_name = $main['name'];
  $subcategories = [];

  // Fetch subcategories for this main category
  $subs = $conn->query("SELECT id, name FROM service_categories WHERE parent_id = $main_id ORDER BY name ASC");
  while ($sub = $subs->fetch_assoc()) {
    $sub_id = $sub['id'];
    $sub_name = $sub['name'];

    // Fetch services linked to this subcategory
    $services = [];
    $sql = "
      SELECT s.*, b.name AS beach_name
      FROM local_services s
      JOIN service_category_links scl ON s.id = scl.service_id
      LEFT JOIN beaches b ON s.beach_id = b.id
      WHERE scl.category_id = $sub_id
      ORDER BY s.name ASC
    ";
    $result = $conn->query($sql);
    while ($service = $result->fetch_assoc()) {
      $services[] = $service;
    }

    $subcategories[] = [
      'name' => $sub_name,
      'services' => $services
    ];
  }

  $services_by_category[] = [
    'name' => $main_name,
    'subcategories' => $subcategories
  ];
}
?>

<div class="accordion">
<?php foreach ($services_by_category as $main_cat): ?>
  <div class="accordion-item">
    <button class="accordion-toggle">
      <?= htmlspecialchars($main_cat['name']); ?>
      <i class="accordion-icon fas fa-chevron-down"></i>
    </button>
    <div class="accordion-content">
      <?php foreach ($main_cat['subcategories'] as $subcat): ?>
        <h4 style="margin-top: 15px;"><?= htmlspecialchars($subcat['name']); ?></h4>
        <?php if (empty($subcat['services'])): ?>
          <p>No services listed under this subcategory.</p>
        <?php else: ?>
          <?php foreach ($subcat['services'] as $service): ?>
            <div class="service-summary" data-beach-id="<?= $service['beach_id']; ?>">
              <img src="images/<?= htmlspecialchars($service['image_url']); ?>" alt="<?= htmlspecialchars($service['name']); ?>">
              <div>
                <h4><?= htmlspecialchars($service['name']); ?></h4>
                <p><?= htmlspecialchars($service['description']); ?></p>
                <span class="show-more" onclick="toggleDetails(this)">Show more</span>
                <div class="service-details">
                  <?php if ($service['contact_info']) echo "<p><strong>Phone:</strong> " . htmlspecialchars($service['contact_info']) . "</p>"; ?>
                  <?php if ($service['website_url']) echo "<p><strong>Website:</strong> <a href='" . htmlspecialchars($service['website_url']) . "' target='_blank'>Visit</a></p>"; ?>
                  <?php if ($service['address']) echo "<p><strong>Address:</strong> <a href='" . htmlspecialchars($service['address']) . "' target='_blank'>Visit Map</a></p>"; ?>
                  <?php if ($service['hours']) echo "<p><strong>Hours:</strong> " . htmlspecialchars($service['hours']) . "</p>"; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
</div>
   
</div>
   <div class="ad-banner">
    <img src="../images/ad-sample.jpg" alt="Ad Banner">
  </div>
</div>
