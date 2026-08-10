let scanner = null;
let lastCode = '';
let lock = false;

async function onScanSuccess(decodedText) {
  if (lock || decodedText === lastCode) return;
  lock = true;
  lastCode = decodedText;

  const card = document.getElementById('product-card');
  if (card) {
    card.innerHTML = `<p class="muted" style="margin:0;">Scanned ${escapeHtml(decodedText)}. Looking up…</p>`;
  }

  try {
    const data = await lookupBarcode(decodedText);
    renderProduct(card, data);
  } catch (err) {
    renderProduct(card, { ok: false, error: 'Lookup failed after scan.' });
  } finally {
    setTimeout(() => {
      lock = false;
    }, 2500);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const startBtn = document.getElementById('start-scan');
  const stopBtn = document.getElementById('stop-scan');
  if (!startBtn || !window.Html5Qrcode) return;

  startBtn.addEventListener('click', async () => {
    if (scanner) return;
    scanner = new Html5Qrcode('reader');
    try {
      await scanner.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: { width: 250, height: 140 } },
        onScanSuccess
      );
    } catch (err) {
      const card = document.getElementById('product-card');
      renderProduct(card, {
        ok: false,
        error: 'Camera permission denied or unavailable in this browser.',
      });
      scanner = null;
    }
  });

  stopBtn?.addEventListener('click', async () => {
    if (!scanner) return;
    try {
      await scanner.stop();
      await scanner.clear();
    } catch (_) {
      /* ignore */
    }
    scanner = null;
  });
});
