// Monitoring stok real-time: polling api.php tiap 5 detik + peringatan stok minimum
const tb = document.getElementById('rows');
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
function toast(m) { const d = document.createElement('div'); d.className = 'toast'; d.textContent = m; document.body.appendChild(d); setTimeout(() => d.remove(), 5000); }
if (tb) {
  const sel = document.getElementById('br'), seen = new Set(); let first = true;
  async function load() {
    const r = await (await fetch('api.php?b=' + sel.value)).json(); let low = 0, h = '';
    r.forEach(x => {
      const q = Number(x.qty), m = Number(x.min_stock), l = q <= m, k = x.id + '-' + x.branch;
      if (l) { low++; if (!first && !seen.has(k)) toast('Stok minimum: ' + x.name + ' (' + x.branch + ') tersisa ' + q); seen.add(k); } else seen.delete(k);
      h += `<tr class="${l ? 'low' : ''}"><td>${esc(x.code)}</td><td>${esc(x.name)}</td><td>${esc(x.branch)}</td><td>${q} ${esc(x.unit)}</td><td>${m}</td><td>${l ? '⚠ Stok menipis' : 'Aman'}</td></tr>`;
    });
    tb.innerHTML = h; document.getElementById('lowc').textContent = low;
    document.getElementById('warn').style.display = low ? 'block' : 'none'; first = false;
  }
  sel.onchange = () => { first = true; seen.clear(); load(); };
  load(); setInterval(load, 5000);
}
