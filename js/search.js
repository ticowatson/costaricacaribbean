(function () {

  function attachSearch(inputId, dropdownId){
    const input = document.getElementById(inputId);
    const dd    = document.getElementById(dropdownId);
    if (!input || !dd) return;

    let t = null;
    let last = "";

    function closeDD(){
      dd.classList.remove('show');
      dd.innerHTML = '';
    }
    function openDD(html){
      dd.innerHTML = html;
      dd.classList.add('show');
    }

    function escapeHtml(s){
      return String(s).replace(/[&<>"']/g, m => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
      }[m]));
    }

    async function fetchSuggest(q){
      const base = (window.BASE_URL || '').replace(/\/$/, '');
      const url = base + "/ajax/search_suggest.php?q=" + encodeURIComponent(q);
      const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) throw new Error('Suggest failed');
      return await res.json();
    }

    function render(data, q){
      if (!data || !data.groups) return '';

      let html = '';
      const groups = data.groups;

      const order = ['beaches','activities','restaurants','services','essentials'];
      const labels = {
        beaches: 'Beaches',
        activities: 'Activities',
        restaurants: 'Restaurants',
        services: 'Local Services',
        essentials: 'Essentials & Infrastructure'
      };
      const icons = {
        beaches: '🏖️',
        activities: '🧗',
        restaurants: '🍽️',
        services: '🛠️',
        essentials: '🧭'
      };

      let any = false;

      order.forEach(key => {
        const items = groups[key] || [];
        if (!items.length) return;

        any = true;
        html += `<div class="group-title">${icons[key]} ${labels[key]}</div>`;

        items.forEach(it => {
          const sub = it.subtext ? `<small class="d-block">${escapeHtml(it.subtext)}</small>` : '';
          html += `
            <a class="dropdown-item" href="${it.url}">
              <div class="fw-semibold">${escapeHtml(it.title)}</div>
              ${sub}
            </a>
          `;
        });

        html += `<div class="divider"></div>`;
      });

      if (!any) {
        html = `<div class="px-3 py-2 text-muted">No results for “${escapeHtml(q)}”.</div>`;
      }

      const base = (window.BASE_URL || '').replace(/\/$/, '');
      html += `
        <a class="dropdown-item text-primary fw-semibold" href="${base}/search?q=${encodeURIComponent(q)}">
          🔎 View all results for “${escapeHtml(q)}”
        </a>
      `;

      return html;
    }

    input.addEventListener('input', () => {
      const q = input.value.trim();
      if (q.length < 2) { closeDD(); return; }
      if (q === last) return;
      last = q;

      clearTimeout(t);
      t = setTimeout(async () => {
        try {
          const data = await fetchSuggest(q);
          openDD(render(data, q));
        } catch (e) {
          closeDD();
        }
      }, 180);
    });

    document.addEventListener('click', (e) => {
      if (!dd.contains(e.target) && e.target !== input) closeDD();
    });

    input.addEventListener('focus', () => {
      const q = input.value.trim();
      if (q.length >= 2) input.dispatchEvent(new Event('input'));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeDD();
    });
  }

  attachSearch('siteSearchInput', 'siteSearchDropdown');
  attachSearch('siteSearchInputMobile', 'siteSearchDropdownMobile');

})();

