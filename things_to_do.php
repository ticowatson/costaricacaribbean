<?php
header("Location: https://costaricacaribbean.com/activities.php");
exit();
?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->
<?php
session_start();
include('header_main.php');
include 'connect.php';

// Load beach and category filters
$beaches = $conn->query("SELECT id, name FROM beaches ORDER BY name ASC");
$categories = $conn->query("SELECT id, name FROM things_to_do_categories ORDER BY name ASC");
$subcategory_filter = $_GET['subcategory_id'] ?? '';

// Handle filters
$beach_filter = $_GET['beach_id'] ?? '';
$category_filter = $_GET['category_id'] ?? '';

$sql = "
  SELECT 
    t.*, 
    b.name AS beach_name,
    GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS category_names
FROM things_to_do t
LEFT JOIN beaches b ON t.beach_id = b.id
LEFT JOIN things_to_do_category_links l ON t.id = l.thing_id
LEFT JOIN things_to_do_categories c ON l.category_id = c.id
LEFT JOIN things_to_do_subcategory_links sl ON sl.thing_id = t.id
LEFT JOIN things_to_do_subcategories s ON sl.subcategory_id = s.id
  WHERE 1
";

if ($beach_filter !== '') {
  $sql .= " AND t.beach_id = " . intval($beach_filter);
}
if ($category_filter !== '') {
  $sql .= " AND EXISTS (
    SELECT 1 FROM things_to_do_category_links l2
    WHERE l2.thing_id = t.id AND l2.category_id = " . intval($category_filter) . "
  )";
}
if ($subcategory_filter !== '') {
  $sql .= " AND EXISTS (
    SELECT 1 FROM things_to_do_subcategory_links s2
    WHERE s2.thing_id = t.id AND s2.subcategory_id = " . intval($subcategory_filter) . "
  )";
}


//$sql .= " ORDER BY c.name, t.label";
$sql .= " GROUP BY t.id ORDER BY t.label";

$items = $conn->query($sql);
if ($items->num_rows === 0) {
  echo "<p>No results found for your selection.</p>";
}
?>
<style>
.thing-contact ul {
  margin: 0 0 10px 20px;
  padding: 0;
  list-style-type: disc;
}
</style>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5WJG29X8"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="hero things-to-do-hero">
  <h1>Things to Do</h1>
</div>

<div class="container with-sidebar">
  <!-- Main content -->
  <main class="main-content">
    <button onclick="history.back()" class="btn-back">← Go Back</button>
    <h1>Things to Do in the Caribbean</h1>

  <form id="filters" class="filters">
  <select name="beach_id">
    <option value="">All Beaches</option>
    <?php $beaches->data_seek(0); while ($beach = $beaches->fetch_assoc()): ?>
      <option value="<?= $beach['id'] ?>"><?= htmlspecialchars($beach['name']) ?></option>
    <?php endwhile; ?>
  </select>

  <select name="category_id" id="categorySelect">
    <option value="">All Categories</option>
    <?php $categories->data_seek(0); while ($cat = $categories->fetch_assoc()): ?>
      <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
    <?php endwhile; ?>
  </select>

  <select name="subcategory_id" id="subcategorySelect">
    <option value="">All Subcategories</option>
  </select>
</form>

    <div class="things-grid">
      <?php while ($row = $items->fetch_assoc()): ?>
     <div class="thing-card">
  <img src="<?php echo htmlspecialchars($row['image_url'] ?? '/images/default-thing.jpg'); ?>" alt="<?php echo htmlspecialchars($row['label']); ?>">
  <div class="thing-card-body">
    <h3><?php echo htmlspecialchars($row['label']); ?></h3>
    <p class="summary"><?php echo htmlspecialchars($row['summary']); ?></p>
<div class="thing-contact">
  <?php if (!empty($row['hours'])): ?>
    <p><strong>🕒 Opening Hours:</strong><br>
      <ul>
        <?php foreach (explode("\n", $row['hours']) as $line): ?>
          <li><?= htmlspecialchars(trim($line)) ?></li>
        <?php endforeach; ?>
      </ul>
    </p>
  <?php endif; ?>

  <?php if (!empty($row['phone'])): ?>
    <p><strong>📞 Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
  <?php endif; ?>

  <?php if (!empty($row['whatsapp'])): ?>
    <p><strong>💬 WhatsApp:</strong>
      <a href="https://wa.me/<?= htmlspecialchars($row['whatsapp']) ?>" target="_blank">Chat on WhatsApp</a>
    </p>
  <?php endif; ?>

  <?php if (!empty($row['map_link'])): ?>
    <p><strong>📍 Location:</strong><br>
      <a href="<?= htmlspecialchars($row['map_link']) ?>" target="_blank">View on Google Maps</a>
    </p>
  <?php endif; ?>
    <?php if (!empty($row['website'])): ?>
  <p><strong>🌐 Website:</strong> 
    <a href="<?= htmlspecialchars($row['website']) ?>" target="_blank">Visit</a>
  </p>
<?php endif; ?>

<?php if (!empty($row['facebook'])): ?>
  <p><strong>📘 Facebook:</strong> 
    <a href="<?= htmlspecialchars($row['facebook']) ?>" target="_blank">View Page</a>
  </p>
<?php endif; ?>

<?php if (!empty($row['instagram'])): ?>
  <p><strong>📸 Instagram:</strong> 
    <a href="<?= htmlspecialchars($row['instagram']) ?>" target="_blank">@<?= basename(parse_url($row['instagram'], PHP_URL_PATH)) ?></a>
  </p>
<?php endif; ?>
</div>
    <p class="category"><?php echo htmlspecialchars($row['category_names']); ?> - <?php echo htmlspecialchars($row['beach_name']); ?></p>
    <a href="things_to_do_detail.php?id=<?php echo $row['id']; ?>" class="btn-view">View</a>
  </div>
</div>
      <?php endwhile; ?>
    </div>
  </main>


  <!-- Sidebar (right) -->
<!--aside class="sidebar">
  <h3>Sponsored</h3>
  <div class="sponsor-grid">
    <a href="https://sponsor1.com" target="_blank" class="sponsor-card">
      <img src="/images/sample-ad.jpg" alt="Sponsor 1">
      <p>Visit Sponsor 1</p>
    </a>
    <a href="https://sponsor2.com" target="_blank" class="sponsor-card">
      <img src="/images/sample-ad2.jpg" alt="Sponsor 2">
      <p>Discover Caribbean Adventures</p>
    </a>
    <a href="https://sponsor3.com" target="_blank" class="sponsor-card">
      <img src="/images/sample-ad3.jpg" alt="Sponsor 3">
      <p>Support Local</p>
    </a>
  </div>
</aside>-->
<?php
//include("sidebar.php");

?>
</div> 
</div>



<?php
include('footer.php');
?>

<script>
const filters = document.getElementById('filters');
const subSelect = document.getElementById('subcategorySelect');

function loadSubcategories(catId) {
  subSelect.innerHTML = '<option value="">Loading...</option>';
  fetch('get_subcategories.php?category_id=' + catId)
    .then(res => res.json())
    .then(data => {
      subSelect.innerHTML = '<option value="">All Subcategories</option>';
      data.forEach(sub => {
        const opt = document.createElement('option');
        opt.value = sub.id;
        opt.textContent = sub.name;
        subSelect.appendChild(opt);
      });
    });
}

function fetchFilteredThings() {
  const formData = new FormData(filters);
  const query = new URLSearchParams(formData).toString();

  fetch('ajax_filter_things_to_do.php?' + query)
    .then(res => res.text())
    .then(html => {
      document.querySelector('.things-grid').innerHTML = html;
    });
}

filters.addEventListener('change', function(e) {
  if (e.target.name === 'category_id') {
    loadSubcategories(e.target.value);
  }
  fetchFilteredThings();
});
</script>

<style>
.hero.things-to-do-hero {
  background-image: url('images/Playa_chino_puerto_viejo.jpg');
  background-size: cover;
  background-position: center;
  padding: 100px 0;
  color: white;
  text-align: center;
}
.hero.things-to-do-hero h1 {
  background-color: rgba(0, 0, 0, 0.5);
  display: inline-block;
  padding: 10px 20px;
  border-radius: 8px;
}
.container {
  max-width: 1200px;
  margin: 40px auto;
  padding: 0 20px;
}
.filters {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}
.filters select, .filters button {
  padding: 8px;
  font-size: 1em;
}
.things-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-top: 30px;
}
.thing-card {
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden;
  background-color: #fff;
  display: flex;
  flex-direction: column;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.thing-card img {
  width: 100%;
  height: 140px;
  object-fit: cover;
}
.thing-card-body {
  padding: 15px;
  flex-grow: 1;
}
.thing-card-body h3 {
  margin: 0 0 10px;
  font-size: 1em;
  color: #333;
}
.thing-card-body .category {
  font-size: 0.85em;
  color: #777;
  margin-bottom: 12px;
}
.btn-view {
  display: inline-block;
  padding: 8px 12px;
  background-color: #007bff;
  color: white;
  border-radius: 4px;
  text-decoration: none;
  font-size: 0.85em;
  transition: background-color 0.2s ease;
}
.btn-view:hover {
  background-color: #0056b3;
}
@media (min-width: 1024px) {
  .things-grid {
    grid-template-columns: repeat(4, 1fr);
  }
}
.with-sidebar {
  display: flex;
  flex-direction: row;
  gap: 20px;
  margin-top: 30px;
}

.main-content {
  flex: 3;
  min-width: 0;
}

.sidebar {
  flex: 1;
  max-width: 250px;
  background-color: #f5f5f5;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ddd;
}

.sponsor-grid {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.sponsor-card {
  display: block;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  transition: transform 0.2s ease;
}

.sponsor-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.sponsor-card img {
  width: 100%;
  height: auto;
  max-height: 150px;
}

.sponsor-card p {
  text-align: center;
  font-size: 0.9em;
  padding: 8px;
  color: #333;
}


.sponsor img {
  width: 100%;
  border-radius: 6px;
  object-fit: cover;
}

.sponsor p {
  font-size: 0.85em;
  color: #444;
  margin-top: 4px;
  text-align: center;
}


.btn-back {
  background-color: #eee;
  border: none;
  padding: 8px 12px;
  border-radius: 5px;
  margin-bottom: 15px;
  cursor: pointer;
}
.btn-back:hover {
  background-color: #ddd;
}
@media (max-width: 768px) {
  .with-sidebar {
    flex-direction: column;
  }
  .sidebar {
    max-width: 100%;
    margin-top: 30px;
  }
}
@media (max-width: 480px) {
  .container {
    padding: 0 10px;
  }
}
@media (max-width: 768px) {
  .hero.things-to-do-hero h1 {
    font-size: 1.5em;
    padding: 8px 16px;
  }
}
</style>
