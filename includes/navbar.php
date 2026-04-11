
<header class="site-header">
    <?php require_once __DIR__ . '/../config/base.php'; ?>

    <nav class="navbar navbar-expand-lg bg-white static-nav transparent-sidemenu">
        <div class="container">
      <a class="navbar-brand" href="<?= $BASE_URL ?>/index.php">
  <img src="<?= $BASE_URL ?>/images/Costa Ricacaribbean logo.png"
       alt="Costa Rica Caribbean"
       width="30" height="120"
       loading="eager" decoding="async">
</a>
<button class="navbar-toggler navbar-toggler-right collapsed"
        type="button"
        data-toggle="collapse"
        data-target="#xenav"
        aria-controls="xenav"
        aria-expanded="false"
        aria-label="Toggle navigation">
  <span></span>
  <span></span>
  <span></span>
</button>



            <div class="collapse navbar-collapse" id="xenav">
                <div class="w-100 d-flex flex-column">

                    <!-- Row 1: Links (centered on desktop, left on mobile) -->
                    <ul class="navbar-nav mx-lg-auto">
                        <li class="nav-item active">
                            <a class="nav-link " href="<?= $BASE_PATH ?>/index.php#rev_arrows">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $BASE_PATH  ?>/index.php#our-beaches">Our Beaches</a>
                        </li>
                        <li class="nav-item">
                         <a class="nav-link" href="<?= $BASE_URL ?>/activities.php">Things To Do</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="<?= $BASE_URL ?>/restaurants.php">Restaurants</a>
                        </li>
                        <li class="nav-item">
                      <a class="nav-link" href="<?= $BASE_URL ?>/services.php">Services</a>
                        </li>
                        <li class="nav-item">
                       <a class="nav-link" href="<?= $BASE_URL ?>/services.php?main_category_id=81">
Hotels</a>
                        </li>
                       <!-- <li class="nav-item">
                            <a class="nav-link pagescroll" href="<?= $BASE_URL ?>/#our-pricings">Fun Rentals</a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $BASE_PATH ?>/index.php#contactus">Contact Us</a>
                        </li>
                    </ul>

                    <!-- Row 2: Search (centered) -->
                    <div class="d-none d-lg-flex justify-content-center mt-2 mb-2">
                        <div class="position-relative w-100 search-wrap">
                            <form action="<?= $BASE_URL ?>/search" method="GET" autocomplete="off">
                                <input
                                    type="search"
                                    name="q"
                                    id="siteSearchInput"
                                    class="form-control"
                                    placeholder="Search beaches, services, tours, restaurants..."
                                    minlength="2"
                                />
                            </form>
                            <div id="siteSearchDropdown" class="dropdown-menu w-100 shadow"></div>
                        </div>
                    </div>

                </div>
            </div>

            <!--side menu open button-->
            <a href="javascript:void(0)" class="d-none d-lg-inline-block sidemenu_btn" id="sidemenu_toggle">
                <span></span> <span></span> <span></span>
            </a>
        </div>
    </nav>

    <!-- End side menu -->
</header>

<!-- Mobile-only search (visible outside navbar) -->
<section class="mobile-home-search d-lg-none">
    <div class="container">
        <div class="position-relative w-100">
            <form action="<?= $BASE_URL ?>/search" method="GET" autocomplete="off">
                <input
                    type="search"
                    name="q"
                    id="siteSearchInputMobile"
                    class="form-control"
                    placeholder="Search beaches, services, tours, restaurants..."
                    minlength="2"
                />
            </form>
            <div id="siteSearchDropdownMobile" class="dropdown-menu w-100 shadow"></div>
        </div>
    </div>
</section>
