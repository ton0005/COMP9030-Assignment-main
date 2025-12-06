(function () {
  'use strict';

  const entryId       = window.AUDIT_ARTWORK_ID;
  const csrf          = window.CSRF || '';
  const listEl        = document.getElementById('versionList');
  const btnCompare    = document.getElementById('btnCompare');
  const btnRefresh    = document.getElementById('btnRefresh');
  const diffOutput    = document.getElementById('diffOutput');
  const rollbackSelect= document.getElementById('rollbackVersion');
  const btnRollback   = document.getElementById('btnRollback');
  const entryTitleEl  = document.getElementById('entryTitle');

  let versions = [];
  let selected = new Set();

  // ------------- helpers -------------
  function escapeHTML(s){ return (s||'').toString().replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

  // tiny LCS word-diff
  function diffText(a, b){
    const wrap = (cls, txt) => `<span class="${cls}">${txt}</span>`;
    const A = (a||'').split(/\s+/), B = (b||'').split(/\s+/);
    const dp = Array(A.length+1).fill(0).map(()=>Array(B.length+1).fill(0));
    for (let i=1;i<=A.length;i++) for (let j=1;j<=B.length;j++)
      dp[i][j] = (A[i-1]===B[j-1]) ? dp[i-1][j-1]+1 : Math.max(dp[i-1][j], dp[i][j-1]);

    let i=A.length, j=B.length, out=[];
    while (i>0 && j>0) {
      if (A[i-1]===B[j-1]) { out.unshift(escapeHTML(A[i-1])); i--; j--; }
      else if (dp[i-1][j] >= dp[i][j-1]) { out.unshift(wrap('diff--del', escapeHTML(A[i-1]))); i--; }
      else { out.unshift(wrap('diff--add', escapeHTML(B[j-1]))); j--; }
    }
    while (i>0) out.unshift(wrap('diff--del', escapeHTML(A[--i])));
    while (j>0) out.unshift(wrap('diff--add', escapeHTML(B[--j])));
    return out.join(' ');
  }

  // ------------- renderers -------------
  async function loadVersions(){
    if (!entryId) {
      diffOutput.innerHTML = `<p class="muted">No artwork selected.</p>`;
      return;
    }
    try {
      const r = await fetch(`./api/versions.php?artwork_id=${encodeURIComponent(entryId)}`, { credentials:'same-origin' });
      const j = await r.json();
      versions = Array.isArray(j.versions) ? j.versions : [];
      if (entryTitleEl && j.entryTitle) entryTitleEl.textContent = j.entryTitle;

      renderList();
      renderRollbackOptions();
      diffOutput.innerHTML = `<p class="muted">Select two versions on the left and click <strong>Compare</strong>.</p>`;
    } catch (e) {
      diffOutput.innerHTML = `<p class="error">Failed to load versions: ${escapeHTML(e.message)}</p>`;
    }
  }

  function renderList(){
    listEl.innerHTML = '';
    selected.clear();
    btnCompare.disabled = true;

    if (!versions.length) {
      listEl.innerHTML = `<li class="timeline__item muted">No versions yet.</li>`;
      return;
    }

    versions.forEach(v => {
      const li = document.createElement('li');
      li.className = 'timeline__item';
      li.innerHTML = `
        <label class="version-row">
          <input type="checkbox" class="verpick" value="${v.version}">
          <span class="ver__meta">
            <span class="ver__num">v${v.version}</span>
            <span class="ver__time">${escapeHTML(v.editedAt || '')}</span>
            <span class="ver__who">${escapeHTML(v.editedByName || '')}</span>
            <span class="ver__src">${escapeHTML(v.source || '')}</span>
          </span>
        </label>
      `;
      listEl.appendChild(li);
    });

    listEl.querySelectorAll('.verpick').forEach(cb => {
      cb.addEventListener('change', () => {
        if (cb.checked) selected.add(cb.value); else selected.delete(cb.value);

        // allow max 2 selections; keep the two most recently toggled
        if (selected.size > 2) {
          const arr = Array.from(selected);
          selected = new Set(arr.slice(arr.length - 2));
          listEl.querySelectorAll('.verpick').forEach(el => el.checked = selected.has(el.value));
        }
        btnCompare.disabled = (selected.size !== 2);
      });
    });
  }

  function renderRollbackOptions(){
    rollbackSelect.innerHTML = '';
    versions.forEach(v => {
      const opt = document.createElement('option');
      opt.value = String(v.version);
      opt.textContent = `v${v.version} — ${v.editedByName || ''} — ${v.editedAt || ''}`;
      rollbackSelect.appendChild(opt);
    });
  }

  // ------------- actions -------------
  btnCompare.addEventListener('click', () => {
    if (selected.size !== 2) return;

    const [v1, v2] = Array.from(selected).map(Number).sort((a,b)=>a-b);
    const left  = versions.find(v=>v.version===v1);
    const right = versions.find(v=>v.version===v2);
    if (!left || !right) return;

    // We only snapshot title + description (details may be empty)
    const leftText  = [left.title || '', left.description || ''].join('\n\n');
    const rightText = [right.title || '', right.description || ''].join('\n\n');

    diffOutput.innerHTML = `
      <div class="diff__pair">
        <div class="diff__col">
          <h4>v${v1}</h4>
          <pre class="diff__pre">${diffText(rightText, leftText)}</pre>
        </div>
        <div class="diff__col">
          <h4>v${v2}</h4>
          <pre class="diff__pre">${diffText(leftText, rightText)}</pre>
        </div>
      </div>`;
  });

  btnRefresh.addEventListener('click', loadVersions);

btnRollback.addEventListener('click', async () => {
  const version = parseInt(rollbackSelect.value, 10);
  if (!version) { alert('Pick a version'); return; }
  if (!confirm(`Rollback to version v${version}? This will overwrite current text and create a new version.`)) return;

  try {
    const fd = new FormData();
    if (csrf) fd.append('csrf', csrf);
    fd.append('artwork_id', String(entryId));
    // send both keys for compatibility with older PHP
    fd.append('version', String(version));
    fd.append('version_no', String(version));

    const res = await fetch('./api/rollback.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    });

    const raw = await res.text();               // <-- read text first
    let j;
    try { j = raw ? JSON.parse(raw) : null; }   // <-- robust parse
    catch { j = null; }

    if (!res.ok || !j || j.ok !== true) {
      const msg = (j && j.error) ? j.error : (raw || res.statusText);
      alert('Rollback failed: ' + msg);
      return;
    }

    alert(`Rolled back to v${version}. A new snapshot was created.`);
    await loadVersions();
    diffOutput.innerHTML = `<p class="muted">Select two versions on the left and click <strong>Compare</strong>.</p>`;
  } catch (e) {
    alert('Rollback failed: ' + e.message);
  }
});


  // ------------- boot -------------
  if (entryId) loadVersions();
})();

/* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 2
Provided ideas  that aligned with html file
#-# END COMMENT BLOCK #-# */