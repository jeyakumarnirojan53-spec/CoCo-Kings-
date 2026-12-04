function openModal(id){document.getElementById(id).classList.add('open')}
function closeModal(id){document.getElementById(id).classList.remove('open')}
function newRow(id,url){const f=document.querySelector('#'+id+' form');f.reset();f.action=url;f.querySelector('[name=_method]').value='POST';openModal(id)}
function editRow(id,btn){const f=document.querySelector('#'+id+' form');const d=JSON.parse(btn.dataset.row);f.reset();f.action=btn.dataset.url;f.querySelector('[name=_method]').value='PUT';
 for(const k in d){const el=f.elements[k];if(el)el.value=d[k]??''}openModal(id)}
