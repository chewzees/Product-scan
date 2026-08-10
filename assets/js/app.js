async function lookupBarcode(barcode) {
  const res = await fetch('api/lookup.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ barcode }),
  });
  return res.json();
}

function renderProduct(card, data) {
  if (!card) return;

  if (!data.ok) {
    card.classList.add('is-visible');
    card.innerHTML = `<p class="muted" style="margin:0;">${escapeHtml(data.error || 'Lookup failed.')}</p>`;
    return;
  }

  const p = data.product;
  card.classList.add('is-visible');
  card.innerHTML = `
    <h3>${escapeHtml(p.name)}</h3>
    <p class="muted" style="margin:0;font-size:0.9rem;">
      ${escapeHtml(p.note || 'Matched via ' + (p.source || 'catalog'))}
    </p>
    <div class="product-meta">
      <div><span>Barcode</span>${escapeHtml(p.barcode)}</div>
      <div><span>Brand</span>${escapeHtml(p.brand || '—')}</div>
      <div><span>Quantity</span>${escapeHtml(p.quantity || '—')}</div>
      <div><span>Source</span>${escapeHtml(p.source || '—')}</div>
    </div>
  `;
}

function escapeHtml(value) {
  return String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('lookup-form');
  const card = document.getElementById('product-card');
  if (!form) return;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const input = form.querySelector('#barcode');
    const barcode = input ? input.value.trim() : '';
    if (!barcode) return;

    if (card) {
      card.classList.add('is-visible');
      card.innerHTML = `<p class="muted" style="margin:0;">Looking up ${escapeHtml(barcode)}…</p>`;
    }

    try {
      const data = await lookupBarcode(barcode);
      renderProduct(card, data);
      if (data.ok) {
        setTimeout(() => window.location.reload(), 700);
      }
    } catch (err) {
      renderProduct(card, { ok: false, error: 'Network error while looking up barcode.' });
    }
  });
});
