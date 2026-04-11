<?php
// /includes/global_search.php
require_once __DIR__ . '/../config/base.php';
?>

<!-- Desktop (lg+) -->
<div class="navbar-search-row d-none d-lg-flex">
  <div class="position-relative w-100 search-wrap">
    <form action="<?= $BASE_URL ?>/search" method="GET" autocomplete="off">
      <input
        type="search"
        name="q"
        id="siteSearchInput"
        class="form-control site-search-input"
        placeholder="Search beaches, services, tours, restaurants..."
        minlength="2"
      />
    </form>
    <div id="siteSearchDropdown" class="dropdown-menu w-100 shadow site-search-dropdown"></div>
  </div>
</div>

<!-- Mobile (always visible below navbar) -->
<section class="mobile-global-search d-lg-none">
  <div class="container">
    <div class="position-relative w-100">
      <form action="<?= $BASE_URL ?>/search" method="GET" autocomplete="off">
        <input
          type="search"
          name="q"
          id="siteSearchInputMobile"
          class="form-control site-search-input"
          placeholder="Search beaches, services, tours, restaurants..."
          minlength="2"
        />
      </form>
      <div id="siteSearchDropdownMobile" class="dropdown-menu w-100 shadow site-search-dropdown"></div>
    </div>
  </div>
</section>

