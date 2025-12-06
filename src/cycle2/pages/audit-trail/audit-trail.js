(function () {
  'use strict';


  const params = new URLSearchParams(location.search);
  const entryId = params.get('entryId') || 'N/A';
  const entryTitleEl = document.getElementById('entryTitle');
  const entryIdEl = document.getElementById('entryId');
  const backToArt = document.getElementById('backToArt');

  if (entryIdEl) entryIdEl.textContent = entryId;
  if (backToArt && entryId) backToArt.href = `../art-detail-page/art-detail-page.html?entryId=${encodeURIComponent(entryId)}`;


  if (entryTitleEl) entryTitleEl.textContent = 'Evening Ceremony';

  // ---------- Mock data (newest first) ----------
  const versions = [
    {
      id: 5, version: 5, source: 'edit',
      editedById: 101, editedByName: 'Admin Ava',
      editedAt: '2025-09-27T09:12:44Z',
      title: 'Evening Ceremony',
      description: 'A contemporary piece acknowledging Country and community.',
      details: 'Pigment on bark; collected near river bend; 42×60cm.'
    },
    {
      id: 4, version: 4, source: 'edit',
      editedById: 201, editedByName: 'Artist Kai',
      editedAt: '2025-09-25T15:01:10Z',
      title: 'Evening Ceremony',
      description: 'A contemporary work acknowledging Country.',
      details: 'Pigment on bark; collected near the river; 42×60cm.'
    },
    {
      id: 3, version: 3, source: 'rollback',
      editedById: 101, editedByName: 'Admin Ava',
      editedAt: '2025-09-24T11:23:00Z',
      title: 'Evening Ceremony',
      description: 'An evening ceremony piece honouring elders.',
      details: 'Natural pigment on bark; 42×60cm.'
    },
    {
      id: 2, version: 2, source: 'edit',
      editedById: 201, editedByName: 'Artist Kai',
      editedAt: '2025-09-23T08:15:33Z',
      title: 'Evening Ceremonies',
      description: 'Evening ceremony piece honouring Elders.',
      details: 'Natural pigment on bark; 42 x 60 cm.'
    },
    {
      id: 1, version: 1, source: 'create',
      editedById: 201, editedByName: 'Artist Kai',
      editedAt: '2025-09-20T10:00:00Z',
      title: 'Ceremonies',
      description: 'Work honouring Elders.',
      details: 'Pigment on bark.'
    }
  ];

  // ---------- Elements ----------
  const listEl = document.getElementById('versionList');
  const btnCompare = document.getElementById('btnCompare');
  const btnRefresh = document.getElementById('btnRefresh');
  const diffOutput = document.getElementById('diffOutput');
  const rollbackSelect = document.getElementById('rollbackVersion');
  const btnRollback = document.getElementById('btnRollback');

  if (!listEl) return;

  // ---------- Render list & rollback select ----------
  function renderList() {
    listEl.innerHTML = '';
    versions.forEach(v => {
      const li = document.createElement('li');
      li.className = 'timeline__item';
      li.innerHTML = `
        <div class="timeline__pick">
          <input type="checkbox" class="cmp" data-version="${v.version}" aria-label="Select version ${v.version} for compare">
          <button class="timeline__btn" data-roll="${v.version}" title="Rollback to v${v.version}">Rollback</button>
        </div>
        <div class="timeline__meta">
          <div class="timeline__title">v${v.version} <span class="muted">(${v.source})</span></div>
          <p class="timeline__sub">
            <strong>${escapeHtml(v.editedByName)}</strong> •
            <time datetime="${v.editedAt}">${formatDate(v.editedAt)}</time>
          </p>
          <p class="timeline__sub"><em>${escapeHtml(v.title)}</em></p>
        </div>
      `;
      listEl.appendChild(li);
    });

    // (Re)bind
    listEl.querySelectorAll('.cmp').forEach(cb => {
      cb.addEventListener('change', handleComparePickChange);
    });
    listEl.querySelectorAll('[data-roll]').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const ver = parseInt(e.currentTarget.getAttribute('data-roll'), 10);
        doRollback(ver);
      });
    });

    // Rebuild rollback select
    rollbackSelect.innerHTML = versions
      .map(v => `<option value="${v.version}">v${v.version} — ${escapeHtml(v.title)} (${formatDate(v.editedAt)})</option>`)
      .join('');
  }

  // ---------- Utilities ----------
  function escapeHtml(s) {
    const d = document.createElement('div'); d.textContent = String(s ?? ''); return d.innerHTML;
  }
  function formatDate(iso) {
    try { return new Date(iso).toLocaleString(); } catch { return iso; }
  }

  function tokenize(str) {
    const tokens = [];
    const re = /(\s+|[^\s]+)/g;
    let m;
    while ((m = re.exec(str)) !== null) tokens.push(m[0]);
    return tokens;
  }
  function lcsTable(a, b) {
    const dp = Array(a.length + 1).fill(0).map(() => Array(b.length + 1).fill(0));
    for (let i = 1; i <= a.length; i++) {
      for (let j = 1; j <= b.length; j++) {
        dp[i][j] = (a[i-1] === b[j-1]) ? dp[i-1][j-1] + 1 : Math.max(dp[i-1][j], dp[i][j-1]);
      }
    }
    return dp;
  }
  function diffInline(oldStr, newStr) {
    const A = tokenize(oldStr || '');
    const B = tokenize(newStr || '');
    const dp = lcsTable(A, B);

    let i = A.length, j = B.length;
    const out = [];
    while (i > 0 || j > 0) {
      if (i > 0 && j > 0 && A[i-1] === B[j-1]) {
        out.push(escapeHtml(A[i-1])); i--; j--;
      } else if (j > 0 && (i === 0 || dp[i][j-1] >= dp[i-1][j])) {
        out.push('<ins>' + escapeHtml(B[j-1]) + '</ins>'); j--;
      } else if (i > 0 && (j === 0 || dp[i][j-1] < dp[i-1][j])) {
        out.push('<del>' + escapeHtml(A[i-1]) + '</del>'); i--;
      }
    }
    return out.reverse().join('');
  }
  function getVersion(verNum) { return versions.find(v => v.version === verNum); }

  // ---------- Compare ----------
  function handleComparePickChange() {
    const picked = Array.from(listEl.querySelectorAll('.cmp:checked'));
    if (picked.length > 2) { this.checked = false; return; }
    btnCompare.disabled = picked.length !== 2;
  }

  btnCompare?.addEventListener('click', () => {
    const picked = Array.from(listEl.querySelectorAll('.cmp:checked'));
    if (picked.length !== 2) return;
    const a = parseInt(picked[0].getAttribute('data-version'), 10);
    const b = parseInt(picked[1].getAttribute('data-version'), 10);
    renderDiff(Math.min(a,b), Math.max(a,b));
  });

  function renderDiff(oldVer, newVer) {
    const A = getVersion(oldVer);
    const B = getVersion(newVer);
    if (!A || !B) return;
    diffOutput.innerHTML = `
      <div class="diff__section">
        <h4>Title</h4>
        <div class="diff__field">${diffInline(A.title, B.title)}</div>
      </div>
      <div class="diff__section">
        <h4>Description</h4>
        <div class="diff__field">${diffInline(A.description, B.description)}</div>
      </div>
      <div class="diff__section">
        <h4>Details</h4>
        <div class="diff__field">${diffInline(A.details, B.details)}</div>
      </div>
    `;
  }

  // ---------- Rollback (mock) ----------
  const btnRollbackEl = btnRollback;
  btnRollbackEl?.addEventListener('click', () => {
    const ver = parseInt(rollbackSelect.value, 10);
    doRollback(ver);
  });

  function doRollback(ver) {
    const target = getVersion(ver);
    if (!target) return;
    const ok = confirm(`Rollback text to v${ver}? This will create a new version.`);
    if (!ok) return;

    const topVer = Math.max(...versions.map(v => v.version));
    const now = new Date().toISOString();
    versions.unshift({
      id: topVer + 1,
      version: topVer + 1,
      source: 'rollback',
      editedById: 101,
      editedByName: 'Admin Ava',
      editedAt: now,
      title: target.title,
      description: target.description,
      details: target.details
    });

    alert(`Rolled back. New version v${topVer + 1} created.`);
    renderList();
    renderDiff(ver, topVer + 1);
  }

  // ---------- Refresh (mock) ----------
  btnRefresh?.addEventListener('click', () => {
    renderList();
    diffOutput.innerHTML = `<p class="muted">Select two versions on the left and click <strong>Compare</strong>.</p>`;
  });

  // ---------- Init ----------
  renderList();
})();
