
const BP = window.BASE_PATH || '';

// Animate styles

const _animStyle = document.createElement('style');
_animStyle.textContent = `@keyframes slideInRight{from{transform:translateX(40px);opacity:0}to{transform:translateX(0);opacity:1}}`;
document.head.appendChild(_animStyle);

//  Toast notifications 

function showToast(msg, type = 'info') {
  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    container.style.cssText = 'position:fixed;top:80px;right:1.5rem;z-index:9999;display:flex;flex-direction:column;gap:0.5rem;';
    document.body.appendChild(container);
  }
  const toast = document.createElement('div');
  const colors = { success:'#00e676', danger:'#ff4d6d', warning:'#ffd60a', info:'#6c63ff' };
  toast.style.cssText = `background:#161b2e;border:1px solid ${colors[type]||colors.info};color:${colors[type]||colors.info};padding:0.75rem 1.25rem;border-radius:10px;font-size:0.875rem;font-weight:500;box-shadow:0 8px 24px rgba(0,0,0,0.4);animation:slideInRight 0.3s ease;max-width:320px;`;
  toast.textContent = msg;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity 0.4s'; setTimeout(() => toast.remove(), 400); }, 3500);
}

//  Modal helpers 

function openModal(id)  { document.getElementById(id)?.classList.add('open'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('open'); }

//  DOM-ready init 

document.addEventListener('DOMContentLoaded', () => {

  //  Star Rating (interactive) 

  document.querySelectorAll('.interactive-stars').forEach(container => {
    const stars = container.querySelectorAll('span');
    const input  = document.getElementById(container.dataset.input);
    stars.forEach((s, i) => {
      s.addEventListener('mouseenter', () => {
        stars.forEach((x,j) => x.textContent = j <= i ? '★' : '☆');
        stars.forEach((x,j) => x.style.color = j <= i ? 'var(--warning)' : 'var(--text-muted)');
      });
      s.addEventListener('mouseleave', () => highlightStars(stars, input ? +input.value : 0));
      s.addEventListener('click', () => {
        if (input) input.value = i + 1;
        highlightStars(stars, i + 1);
      });
    });
    if (input) highlightStars(stars, +input.value);
  });

  //  Toggle Favourite (AJAX)

  document.querySelectorAll('.btn-fav').forEach(btn => {
    btn.addEventListener('click', async () => {
      const compId = btn.dataset.comp;
      try {
        const res = await fetch(BP + '/api/toggle_favourite.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ comp_id: parseInt(compId) })
        });
        const data = await res.json();
        if (data.status === 'added') {
          btn.innerHTML = '<i class="fa fa-heart"></i> Unfavourite';
          btn.classList.remove('btn-secondary');
          btn.classList.add('btn-danger');
          showToast('Added to favourites ♥', 'success');
        } else if (data.status === 'removed') {
          btn.innerHTML = '<i class="fa-regular fa-heart"></i> Favourite';
          btn.classList.remove('btn-danger');
          btn.classList.add('btn-secondary');
          showToast('Removed from favourites', 'info');
          // Fade out card if on favourites page
          const card = btn.closest('.card, .comp-card');
          if (card && document.title.includes('Favourites')) {
            card.style.transition = 'opacity 0.4s'; card.style.opacity = '0';
            setTimeout(() => card.remove(), 400);
          }
        } else {
          showToast(data.error || 'Error toggling favourite', 'danger');
        }
      } catch(e) { showToast('Network error: ' + e.message, 'danger'); }
    });
  });

  //  AJAX Rate Component (from components list)

  document.querySelectorAll('.rate-stars-ajax').forEach(container => {
    const stars  = container.querySelectorAll('span');
    const compId = container.dataset.comp;
    let current  = parseInt(container.dataset.current || '0');
    highlightStars(stars, current);
    stars.forEach((s, i) => {
      s.style.cursor = 'pointer';
      s.addEventListener('mouseenter', () => {
        stars.forEach((x,j) => { x.textContent = j <= i ? '★':'☆'; x.style.color = j<=i?'var(--warning)':'var(--text-muted)'; });
      });
      s.addEventListener('mouseleave', () => highlightStars(stars, current));
      s.addEventListener('click', async () => {
        const rating = i + 1;
        try {
          const res = await fetch(BP + '/api/rate_component.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ comp_id: parseInt(compId), rating })
          });
          const data = await res.json();
          if (data.status === 'ok') {
            current = rating;
            highlightStars(stars, current);
            showToast('Rating saved! Avg: ' + data.avg_rating + '★', 'success');
            const avgEl = container.closest('.comp-card')?.querySelector('.avg-rating-val');
            if (avgEl) avgEl.textContent = data.avg_rating;
          } else {
            showToast(data.error || 'Could not save rating', 'danger');
          }
        } catch(e) { showToast('Network error', 'danger'); }
      });
    });
  });

  //  Builder: real-time total + budget alert 

  function updateBuildSummary() {
    let total = 0, power = 0;
    document.querySelectorAll('.comp-slot-select').forEach(sel => {
      const opt = sel.selectedOptions[0];
      total += parseFloat(opt?.dataset.price || 0);
      power += parseInt(opt?.dataset.watt   || 0);
    });
    const totalEl     = document.getElementById('build-total');
    const powerEl     = document.getElementById('build-power');
    const budgetEl    = document.getElementById('budget-alert');
    const budgetInput = document.getElementById('budget-limit');
    if (totalEl) totalEl.textContent = '$' + total.toFixed(2);
    if (powerEl) powerEl.textContent = power + ' W';
    if (budgetEl && budgetInput) {
      const limit = parseFloat(budgetInput.value);
      if (limit > 0 && total > limit) {
        budgetEl.textContent = `⚠️ Over budget by $${(total - limit).toFixed(2)}`;
        budgetEl.className = 'alert alert-warning';
        budgetEl.style.display = 'flex';
      } else {
        budgetEl.style.display = 'none';
      }
    }
  }
  document.querySelectorAll('.comp-slot-select').forEach(s => s.addEventListener('change', updateBuildSummary));
  document.getElementById('budget-limit')?.addEventListener('input', updateBuildSummary);
  updateBuildSummary();

  // Slot visual fill on change

  document.querySelectorAll('.comp-slot-select').forEach(sel => {
    sel.addEventListener('change', () => {
      const slot = sel.closest('.build-slot');
      if (slot) {
        if (sel.value) slot.classList.add('filled'); else slot.classList.remove('filled');
      }
    });
  });

  //  Compatibility check (AJAX) 

  document.getElementById('btn-check-compat')?.addEventListener('click', async () => {
    const cpuSel   = document.querySelector('[name="cpu_id"]');
    const ramSel   = document.querySelector('[name="ram_id"]');
    const mbSel    = document.querySelector('[name="mboard_id"]');
    const resultEl = document.getElementById('compat-result');
    if (!resultEl) return;
    if (!mbSel || !mbSel.value) {
      resultEl.innerHTML = '<div class="compat-box compat-fail">⚠️ Please select a Motherboard first.</div>';
      return;
    }
    resultEl.innerHTML = '<div class="text-muted" style="font-size:0.85rem">Checking…</div>';
    try {
      const res = await fetch(BP + '/api/check_compatibility.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          cpu_id:   parseInt(cpuSel?.value)   || 0,
          ram_id:   parseInt(ramSel?.value)   || 0,
          mboard_id: parseInt(mbSel.value)
        })
      });
      const data = await res.json();
      let html = '';
      (data.results || []).forEach(r => {
        html += `<div class="compat-box ${r.compatible ? 'compat-ok' : 'compat-fail'}">${r.message}</div>`;
      });
      resultEl.innerHTML = html || '<div class="text-muted">Select CPU / RAM and Motherboard to check.</div>';
    } catch(e) {
      resultEl.innerHTML = '<div class="compat-box compat-fail">Network error: ' + e.message + '</div>';
    }
  });

  //  Bottleneck check (AJAX) 

  document.getElementById('btn-check-bottleneck')?.addEventListener('click', async () => {
    const cpuSel   = document.querySelector('[name="cpu_id"]');
    const gpuSel   = document.querySelector('[name="gpu_id"]');
    const resultEl = document.getElementById('bottleneck-result');
    if (!resultEl) return;
    if (!cpuSel?.value || !gpuSel?.value) {
      resultEl.innerHTML = '<div class="bottleneck-box bottleneck-low">⚠️ Select both CPU and GPU first.</div>';
      return;
    }
    resultEl.innerHTML = '<div class="text-muted" style="font-size:0.85rem">Calculating…</div>';
    try {
      const res = await fetch(BP + '/api/check_bottleneck.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cpu_id: parseInt(cpuSel.value), gpu_id: parseInt(gpuSel.value) })
      });
      const data = await res.json();
      if (data.error && !data.pct) {
        resultEl.innerHTML = `<div class="bottleneck-box bottleneck-low">⚠️ ${data.error}</div>`;
        return;
      }
      let cls = 'bottleneck-low';
      if (data.pct > 15) cls = 'bottleneck-mid';
      if (data.pct > 30) cls = 'bottleneck-high';
      resultEl.innerHTML = `<div class="bottleneck-box ${cls}">
        <strong>${data.side} Bottleneck: ${data.pct}%</strong><br>
        <small>CPU: ${data.cpu_model} (score: ${data.cpu_score}) &nbsp;|&nbsp; GPU: ${data.gpu_model} (score: ${data.gpu_score})</small>
      </div>`;
    } catch(e) {
      resultEl.innerHTML = '<div class="bottleneck-box bottleneck-high">Network error: ' + e.message + '</div>';
    }
  });

  //  Modal wiring 

  document.querySelectorAll('[data-modal-open]').forEach(btn  => btn.addEventListener('click', () => openModal(btn.dataset.modalOpen)));
  document.querySelectorAll('[data-modal-close]').forEach(btn => btn.addEventListener('click', () => closeModal(btn.dataset.modalClose)));
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => { if (e.target === overlay) overlay.classList.remove('open'); });
  });

  //  Copy share link (with fallback for non-HTTPS) 

  document.getElementById('copy-share-link')?.addEventListener('click', () => {
    const urlInput = document.getElementById('share-link-url');
    const url = urlInput?.value;
    if (!url) return;
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(url)
        .then(() => showToast('Share link copied! 🔗', 'success'))
        .catch(() => fallbackCopy(urlInput));
    } else {
      fallbackCopy(urlInput);
    }
  });

  function fallbackCopy(input) {
    input.select();
    input.setSelectionRange(0, 99999);
    try {
      document.execCommand('copy');
      showToast('Share link copied! 🔗', 'success');
    } catch(e) {
      showToast('Please copy the link manually', 'warning');
    }
  }

  //  Auto-submit filters on select change 

  document.querySelectorAll('.auto-submit').forEach(el => {
    el.addEventListener('change', () => el.closest('form')?.submit());
  });

  //  Confirm delete 

  document.querySelectorAll('.confirm-delete').forEach(btn => {
    btn.addEventListener('click', e => {
      if (!confirm('Are you sure you want to delete this?')) e.preventDefault();
    });
  });

}); // end DOMContentLoaded

// highlightStars (global helper used above) 

function highlightStars(stars, val) {
  stars.forEach((s, i) => {
    s.textContent = i < val ? '★' : '☆';
    s.style.color = i < val ? 'var(--warning)' : 'var(--text-muted)';
  });
}
