const root=document.documentElement;
const theme=document.querySelector('#theme');
function renderIcons(){
 if(theme) theme.innerHTML='<i data-lucide="'+(root.classList.contains('night')?'sun':'moon')+'"></i>';
 lucide.createIcons();
}
renderIcons();
theme?.addEventListener('click',()=>{
 localStorage.nexoTheme=root.classList.toggle('night')?'dark':'light';
 renderIcons();
});
document.addEventListener('keydown',e=>{
 if(e.key==='Escape')document.body.classList.remove('open');
 if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'&&document.querySelector('#bar input')){
 e.preventDefault();document.querySelector('#bar input').focus();}
});
const logo=document.querySelector('#newlogo');
logo?.addEventListener('change',()=>{
 if(logo.files.length)document.querySelector('#preview').src=URL.createObjectURL(logo.files[0]);
});
document.querySelectorAll('.board article[draggable=true]').forEach(card=>{
 card.addEventListener('dragstart',e=>e.dataTransfer.setData('text/plain',card.id));
});
document.querySelectorAll('.lane').forEach(lane=>{
 lane.addEventListener('dragover',e=>{e.preventDefault();lane.classList.add('over')});
 lane.addEventListener('dragleave',()=>lane.classList.remove('over'));
 lane.addEventListener('drop',e=>{
  e.preventDefault();
  lane.classList.remove('over');
  const card=document.getElementById(e.dataTransfer.getData('text/plain'));
  if(!card?.matches('.board article[draggable=true]')||lane.contains(card))return;
  const form=card.querySelector('form');
  if(lane.dataset.state==='contratado'&&!confirm('¿Confirmar contratación?'))return;
  form.elements.estado.value=lane.dataset.state;
  form.requestSubmit();
 });
});
