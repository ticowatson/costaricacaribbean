<?php
echo <<<HTML
<footer>
  <p>&copy; 2025 Costa Rica Caribbean. All rights reserved.</p>
  <div class="social-icons">
    <i class="fab fa-facebook-f"></i>
    <i class="fab fa-instagram"></i>
    <i class="fab fa-whatsapp"></i>
  </div>
</footer>
<script>
document.addEventListener("DOMContentLoaded", function () {
  // Accordion toggle
  document.querySelectorAll('.accordion-toggle').forEach(button => {
    button.addEventListener('click', () => {
      const content = button.nextElementSibling;
      const icon = button.querySelector('.accordion-icon');
      content.classList.toggle('open');

      if (icon) {
        icon.className = content.classList.contains('open')
          ? 'accordion-icon fas fa-chevron-up'
          : 'accordion-icon fas fa-chevron-down';
      }
    });
  });

  // Show more toggle
  document.querySelectorAll('.show-more').forEach(el => {
    el.addEventListener('click', () => {
      const details = el.nextElementSibling;
      details.classList.toggle('open');
      el.textContent = details.classList.contains('open') ? 'Show less' : 'Show more';
    });
  });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const addModal = document.getElementById("addModal");
  const openBtn = document.getElementById("openAddModal");

  if (openBtn && addModal) {
    openBtn.addEventListener("click", () => {
      addModal.style.display = "block";
    });
  }

  window.closeModal = function (id) {
    document.getElementById(id).style.display = "none";
  };

  // Optional: close modal when clicking outside
  window.onclick = function (event) {
    if (event.target === addModal) {
      addModal.style.display = "none";
    }
  };
});



</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  // Add Service Modal
  const addModal = document.getElementById("addModal");
  const openAddBtn = document.getElementById("openAddModal");

  if (openAddBtn && addModal) {
    openAddBtn.addEventListener("click", () => {
      addModal.style.display = "block";
    });
  }

  // Add Category Modal
  const categoryModal = document.getElementById("categoryModal");
  const openCategoryBtn = document.getElementById("openCategoryModal");

  if (openCategoryBtn && categoryModal) {
    openCategoryBtn.addEventListener("click", () => {
      categoryModal.style.display = "block";
    });
  }

  // Close modal globally
  window.closeModal = function (id) {
    const modal = document.getElementById(id);
    if (modal) modal.style.display = "none";
  };

  // Close when clicking outside
  window.onclick = function (event) {
    if (event.target === addModal) addModal.style.display = "none";
    if (event.target === categoryModal) categoryModal.style.display = "none";
  };
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const addModal = document.getElementById("addModal");
  const openBtn = document.getElementById("openAddModal");

  if (openBtn && addModal) {
    openBtn.addEventListener("click", () => {
      addModal.style.display = "block";
    });
  }

  window.closeModal = function (id) {
    document.getElementById(id).style.display = "none";
  };

  window.onclick = function (event) {
    if (event.target === addModal) {
      addModal.style.display = "none";
    }
  };
});
</script>
</body>
</html>
HTML;
?>
