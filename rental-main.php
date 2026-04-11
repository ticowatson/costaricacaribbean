        <?php
        
        $sql = "
SELECT 
    i.ItemID, i.Name, i.Description, i.ImageURL,
    p.Price, p.DurationLabel
FROM items i
LEFT JOIN itempricing p ON i.ItemID = p.ItemID
WHERE i.Status = 'Available'
ORDER BY i.Name ASC, p.Price ASC
";

$items = [];
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['ItemID'];
        if (!isset($items[$id])) {
            $items[$id] = [
                'ItemID'      => $id,
                'Name'        => $row['Name'],
                'Description' => $row['Description'],
                'ImageURL'    => $row['ImageURL'],
                'Prices'      => []
            ];
        }
        $items[$id]['Prices'][] = "₡" . number_format($row['Price']) . " / " . $row['DurationLabel'];
    }
    $result->free();
} else {
    // Optional: while we fix DB, avoid 500 and show nothing
    // error_log('INDEX RENTALS QUERY FAILED: ' . $conn->error);
}
        ?>
<!-- Our Rentals-->  
        <section id="our-pricings" class="padding bglight" style="background-color: #fafafa; border-top: 2px solid green">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-md-2 col-sm-12 text-center">
                        <div class="heading-title wow fadeInUp" data-wow-delay="300ms">
                            <span>Enjoy The Beach Caribbean Style</span>
                            <h2 class="darkcolor bottom30">Our Rentals</h2>
                            <p>
                                Forgot your beach gear? No worries — we've got you covered! Whether you're missing a comfy chair,
                                a canopy for shade, or just didn’t have space to pack your fun, we’re here to make sure you don’t miss a
                                moment of paradise.
                            </p>
                            <div align="center"><h4><b><i>Remember, life is too short</i></b></h4></div><br>
                        </div>
                    </div>
                </div>

                <!-- rentals grid (same style as activities) -->
                <div class="activity-grid">
                    <?php foreach ($items as $item): ?>
                        <?php
                        // adjust this to your actual key name:
                        // if your array has $item['ID'] use that, if it's $item['id'] use that.
                        $item_id = isset($item['ID']) ? $item['ID'] : (isset($item['id']) ? $item['id'] : '');
                        ?>
                        <div >
                            <a class="activity-card" href="rentals/final_booking_form_tiered.php?item_id=<?= urlencode($item_id) ?>" target="_blank">
                                <img src="caribe_vibes_rental_site/img/<?= htmlspecialchars($item['ImageURL']) ?>" alt="<?= htmlspecialchars($item['Name']) ?>">
                                <h2 class="activity-title"><?= htmlspecialchars($item['Name']) ?></h2>
                            </a>
                            <div class="rental-meta">
                                <?php if (!empty($item['Description'])): ?>
                                    <p class="rental-desc" style='color:black; font-size: 17px'><?= htmlspecialchars($item['Description']) ?></p>
                                <?php endif; ?>

                                <?php if (!empty($item['Prices'])): ?>
                                    <ul class="rental-prices">
                                        <?php foreach ($item['Prices'] as $price): ?>
                                            <li style='background-color:black; color:white; font-size:18px;'><?= $price ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <a href="rentals/final_booking_form_tiered.php?item_id=<?= urlencode($item_id) ?>" target="_blank" class="rental-btn">
                                    Get Started
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>



            </div>
        </section>  



        <!--local services section -->
        <?php
        include 'connect.php';
// Fetch all categories
// Fetch all categories (keep only if you use it in the HTML)
$beach_id = isset($_GET['beach_id']) ? (int)$_GET['beach_id'] : 0;
$categories_result = $conn->query("SELECT id, name FROM service_categories ORDER BY name ASC");

// Fetch all services with linked categories
$query = "
  SELECT DISTINCT
    s.*,
    scl.category_id,
    c.name AS category_name
  FROM local_services s
  JOIN service_category_links scl ON s.id = scl.service_id
  JOIN service_categories c ON scl.category_id = c.id
  LEFT JOIN service_beach_links bl ON bl.service_id = s.id
  LEFT JOIN businesses biz ON biz.id = s.business_id
  WHERE (biz.id IS NULL OR biz.status = 'active')
";

if ($beach_id > 0) {
  $query .= " AND bl.beach_id = {$beach_id}";
}

$query .= " ORDER BY c.name, s.name";

// Run query safely
if (trim($query) === '') {
  error_log("Homepage: empty SQL query detected in Local Services section");
  $services_result = false;
} else {
  $services_result = $conn->query($query);
  if (!$services_result) {
    error_log("Homepage SQL error: " . $conn->error . " | SQL: " . $query);
  }
}

// Group services by category
$services_by_category = [];

if ($services_result && $services_result instanceof mysqli_result) {
  while ($row = $services_result->fetch_assoc()) {
    $cat_id = (int)$row['category_id'];
    if (!isset($services_by_category[$cat_id])) {
      $services_by_category[$cat_id] = [
        'category_name' => $row['category_name'],
        'services' => []
      ];
    }
    $services_by_category[$cat_id]['services'][] = $row;
  }
}


        $current_category = '';
        ?>



        <!-- <div id='services'>
       <br><br>
       <div class='services_background'><h1>Local Services</h1></div>
       <section class="container services">
          
           <div class="heading-title wow fadeInUp" data-wow-delay="300ms" align='center'>
                    <br><br>   <span>Need help or assistance? We've got you covered!</span>
                      <h2 class="darkcolor bottom30">Local Services</h2>
                      <p> Our local services connect you with the best of the Caribbean, from transportation, wellness to emergencies and everyday essentials. 
                   Support local businesses and explore everything you need to make your stay more comfortable and smoothly.
                      </p>  </div>
           
           
       <div style="text-align:center; margin: 20px 0;">
         <label for="beachFilter">Search by Beach:</label>
         <select id="beachFilter">
           <option value="all">All Beaches</option>
        <?php
        $beaches = $conn->query("SELECT id, name FROM beaches ORDER BY name ASC");
        while ($b = $beaches->fetch_assoc()) {
            echo "<option value='{$b['id']}'>" . htmlspecialchars($b['name']) . "</option>";
        }
        ?>
         </select>
       </div>
        <?php
      //4 $services_by_category = []; -->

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
SELECT 
  s.id,
  s.name,
  s.description,
  s.image_url,
  s.contact_info,
  s.website_url,
  s.address,
  s.hours,
  s.whatsapp,
  GROUP_CONCAT(DISTINCT sbl.beach_id) AS beach_ids,
  GROUP_CONCAT(DISTINCT b.name SEPARATOR ', ') AS beach_names
FROM local_services s
JOIN service_category_links scl ON s.id = scl.service_id
JOIN service_beach_links sbl ON s.id = sbl.service_id
JOIN beaches b ON sbl.beach_id = b.id
WHERE scl.category_id = $sub_id
";
                if ($beach_id && $beach_id !== 'all') {
                    $sql .= " AND sbl.beach_id = " . intval($beach_id);
                }

                $sql .= "
GROUP BY 
  s.id, s.name, s.description, s.image_url, 
  s.contact_info, s.website_url, s.address, s.hours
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
                                 <div class="service-summary" data-beach-ids="<?= $service['beach_ids']; ?>">
                       
                                     <img src="images/<?= htmlspecialchars($service['image_url']); ?>" alt="<?= htmlspecialchars($service['name']); ?>">
                                     <div>
                                       <h4><?= htmlspecialchars($service['name']); ?></h4>
                                       <p><?= htmlspecialchars($service['description']); ?></p>
                                       <p><strong>Available in:<br></strong> <?= htmlspecialchars($service['beach_names']); ?></p>
                       
                                       <span class="show-more" onclick="toggleDetails(this)">Show more</span>
                                       <div class="service-details">
                        <?php if ($service['contact_info']) echo "<p><strong>Phone:</strong> " . htmlspecialchars($service['contact_info']) . "</p>"; ?>
                        <?php
                        if ($service['whatsapp']) {
                            $cleanNumber = preg_replace('/\D/', '', $service['whatsapp']);
                            if (strlen($cleanNumber) >= 8) {
                                echo "<a href='https://wa.me/506$cleanNumber' target='_blank' class='whatsapp-button'>
            <i class='fab fa-whatsapp'></i> Message on WhatsApp
          </a>";
                            }
                        }
                        ?>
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
       
       </section>
       </div>-->

        <!--Blog 
        <section id="our-blog">
                   <div class="row">
                 <div class="col-md-8 offset-md-2 col-sm-12 text-center">
                    <div class="heading-title wow fadeInUp" data-wow-delay="300ms">
                       <span>Enjoy The Beach Caribbean Style</span>
                       <h2 class="darkcolor bottom30">Our Blog</h2>
                       <p>Curabitur mollis bibendum luctus. Duis suscipit vitae dui sed suscipit. Vestibulum auctor nunc vitae diam eleifend, in maximus metus sollicitudin. Quisque vitae sodales lectus. </p>
                    </div>
                 </div>
              </div>
        
        
        
        <!-- Our Blogs -->  

        <!--  <div class="container">
             <div class="row">
                   <div class="col-md-4">
                   <div class="news_item shadow text-center wow fadeInUp" data-wow-delay="300ms">
                      <a class="image" href="blog-detail.html">
                         <img src="images/blog-measonry5.jpg" alt="Latest News" class="img-responsive">
                      </a>
                      <div class="news_desc">
                         <h3 class="text-capitalize font-light darkcolor"><a href="blog-detail.html">Next Large Social Network</a></h3>
                         <ul class="meta-tags top20 bottom20">
                            <li><a href="#."><i class="fa fa-calendar"></i>Feb 14</a></li>
                            <li><a href="#."> <i class="fa fa-user-o"></i> peter </a></li>
                            <li><a href="#."><i class="fa fa-comment-o"></i>5</a></li>
                         </ul>
                         <p class="bottom35">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry</p>
                         <a href="blog-detail.html" class="button btnprimary">Read more</a>
                      </div>
                   </div>
                </div>
             
          </div>
       
       </section>-->
        <!--Our Blogs Ends-->