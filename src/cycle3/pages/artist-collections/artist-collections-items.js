(function(){
  const addForm = document.getElementById('addItemForm');
  const addBtn  = document.getElementById('addBtn');
  const addErr  = document.getElementById('addErr');
  const list    = document.getElementById('itemsList');

  const q = (s, el=document)=>el.querySelector(s);

  function cardHTML({artwork_id, title, thumb, position}) {
    return `
      <article class="item" data-artwork-id="${artwork_id}">
        <div class="thumb">${thumb ? `<img src="${thumb}" alt="">` : `<div class="thumb--ph"></div>`}</div>
        <h3>${title || `Artwork #${artwork_id}`}</h3>
        <div class="meta">Pos: <span class="pos">${position||0}</span></div>
        <div class="actions">
          <button class="btn btn-danger" data-remove="${artwork_id}">Remove</button>
          <button class="btn btn-ghost" data-move-up="${artwork_id}">▲</button>
          <button class="btn btn-ghost" data-move-down="${artwork_id}">▼</button>
        </div>
      </article>`;
  }

  addForm?.addEventListener('submit', async (e)=>{
    e.preventDefault();
    addErr.hidden = true; addErr.textContent = '';
    if (!addForm.reportValidity()) return;

    addBtn.disabled = true;
    const fd = new FormData(addForm);
    try{
      const res = await fetch(addForm.action, { method:'POST', body:fd, credentials:'include' });
      const json = await res.json();
      if (!json.ok) throw new Error(json.error || 'Add failed');

      const node = document.createElement('div');
      node.innerHTML = cardHTML({ artwork_id: json.item.artwork_id, position: json.item.position });
      list.appendChild(node.firstElementChild);
      addForm.reset();
    }catch(err){
      addErr.textContent = err.message; addErr.hidden = false;
    }finally{
      addBtn.disabled = false;
    }
  });

  async function api(payload){
    const fd = new FormData();
    Object.entries(payload).forEach(([k,v])=>fd.append(k,v));
    const res = await fetch('/cycle3/artist/collection_items_process.inc.php', { method:'POST', body: fd, credentials:'include' });
    return res.json();
  }

  list?.addEventListener('click', async (e)=>{
    const rm = e.target.closest('[data-remove]');
    const up = e.target.closest('[data-move-up]');
    const dn = e.target.closest('[data-move-down]');
    if (!rm && !up && !dn) return;

    const card = e.target.closest('.item');
    const collection_id = q('input[name="collection_id"]', addForm).value;
    const csrf = q('input[name="csrf"]', addForm).value;

    if (rm){
      if (!confirm('Remove this item?')) return;
      const artwork_id = rm.dataset.remove;
      const json = await api({ action:'remove_item', collection_id, artwork_id, csrf });
      if (json.ok) card.remove(); else alert(json.error || 'Remove failed');
      return;
    }
    const artwork_id = (up && up.dataset.moveUp) || (dn && dn.dataset.moveDown);
    const dir = up ? 'up' : 'down';
    const json = await api({ action:'move_item', collection_id, artwork_id, dir, csrf });
    if (json.ok && !json.nochange) location.reload();
  });
})();


/* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1 & Link 2
Provided ideas that aligned with html file
#-# END COMMENT BLOCK #-# */