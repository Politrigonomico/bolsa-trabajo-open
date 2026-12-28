(()=>{
 const form=document.querySelector('#compose'),search=document.querySelector('#filter-profiles');
 const results=document.querySelector('#profiles'),basket=document.querySelector('#chosen');
 const chosen=new Map();
 const boxes=()=>results.querySelectorAll('[name="ids[]"]');
 function render(){
   basket.replaceChildren();
   for(const [id,name] of chosen){
     const chip=document.createElement('button');
     chip.type='button';
     chip.textContent=name+' ×';
     chip.title='Quitar de la selección';
     chip.onclick=()=>{chosen.delete(id);render()};
     basket.append(chip);
   }
   for(const box of boxes())box.checked=chosen.has(box.value);
   document.querySelector('#total-cv').textContent=chosen.size+' de 8 seleccionados';
 }
 results.addEventListener('change',event=>{
   const box=event.target;
   if(box.name!=='ids[]')return;
   if(!box.checked)chosen.delete(box.value);
   else if(chosen.size<8)chosen.set(box.value,box.labels[0].textContent.trim());
   else alert('Podés elegir hasta ocho perfiles por envío.');
   render();
 });
 form.addEventListener('formdata',event=>{
   event.formData.delete('ids[]');
   for(const id of chosen.keys())event.formData.append('ids[]',id);
 });
 let latest=0;
 async function load(url){
   const request=++latest;
   try{
     const response=await fetch(url);
     const next=new DOMParser().parseFromString(await response.text(),'text/html').querySelector('#profiles');
     if(request!==latest)return;
     if(!next || !response.ok)throw Error();
     results.replaceChildren(...next.childNodes);
     for(const box of boxes())if(box.disabled)chosen.delete(box.value);
     render();
     search.scrollIntoView({block:'center'});
   }catch{alert('No se pudo cargar la búsqueda. Revisá tu conexión o actualizá la página.')}
 }
 search.onsubmit=event=>{
   event.preventDefault();
   const url=new URL(search.action);
   url.search=new URLSearchParams(new FormData(search));
   load(url);
 };
 results.onclick=event=>{
   const a=event.target.closest('nav a');
   if(a){event.preventDefault();load(a.href)}
 };
 render();
})();
