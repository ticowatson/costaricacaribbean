<?php
echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Costa Rica Caribbean</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/x-icon" href="images/favicon.ico">
  <link rel="stylesheet" href="css/styleblog.css" />
 <link rel="stylesheet" href="admin/admin.css" />
</head>
<body>

<nav class="navbar">
  <div class="navbar-container">
    <a href="index.php" class="logo">
    <img src=" images/Costa Ricacaribbean logo.png" alt="Costa Rica Caribbean" style="height: 100px; padding-left:20px;">     
   </a>
    <span class="menu-toggle" onclick="document.querySelector('.navbar ul').classList.toggle('show')">
      <i class="fas fa-bars"></i>
    </span>
    <ul>
             <li class="nav-item active">
                  <a class="nav-link pagescroll" href="index.php">Home</a>
               </li>     
                  <li class="nav-item">
                  <a class="nav-link pagescroll" href="index.php#our-beaches">Our Beaches</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link pagescroll" href="index.php#our-portfolio">Things To Do</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link pagescroll" href="index.php#our-pricings">Rentals</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link pagescroll" href="index.php#our-testimonial">Tours</a>
               </li>
             <!--  <li class="nav-item">
                  <a class="nav-link pagescroll" href="#our-blog">Blog</a>
               </li> -->
                <li class="nav-item">
                  <a class="nav-link pagescroll" href="index.php#services">Local Services</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link pagescroll" href="index.php#contactus">Contact Us</a>
               </li>
    </ul>
  
  </div>
</nav>
HTML;
?>
