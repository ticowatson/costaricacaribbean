<script>
document.querySelectorAll('.accordion-toggle').forEach(button => {
  button.addEventListener('click', () => {
    const content = button.nextElementSibling;
    content.style.display = content.style.display === 'block' ? 'none' : 'block';
  });
});

function toggleDetails(el) {
  const details = el.nextElementSibling;
  const show = details.style.display === 'block';
  details.style.display = show ? 'none' : 'block';
  el.textContent = show ? 'Show more' : 'Show less';
}
</script>
