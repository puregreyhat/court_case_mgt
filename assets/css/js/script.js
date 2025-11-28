// assets/js/script.js
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-search-target]').forEach(inp=>{
    inp.addEventListener('input', ()=>{
      const q = inp.value.toLowerCase();
      const table = document.querySelector(inp.dataset.searchTarget);
      if(!table) return;
      table.querySelectorAll('tbody tr').forEach(tr=>{
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });
});


