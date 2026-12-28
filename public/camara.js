(()=>{
 const dialog=document.querySelector('#camara');
 const get=selector=>dialog.querySelector(selector);
 const video=get('video'), canvas=get('canvas'), status=get('p');
 const shot=get('[data-shot]'), repeat=get('[data-repeat]'), use=get('[data-use]');
 let stream, target, generation=0;
 function stop(){
   generation++;
   stream?.getTracks().forEach(track=>track.stop());
   stream=null;
   video.srcObject=null;
   video.hidden=true;
   shot.disabled=true;
 }
 function reset(){
   stop();
   canvas.hidden=true;
   canvas.width=0;
   repeat.hidden=use.hidden=true;
   shot.hidden=false;
 }
 function fail(){
   stop();
   status.textContent='No pudimos abrir la cámara. Revisá el permiso del navegador y que la cámara esté disponible. También podés seleccionar un archivo.';
   repeat.hidden=false;
   shot.hidden=true;
 }
 async function start(){
   reset();
   const token=generation;
   if(!navigator.mediaDevices?.getUserMedia){
     status.textContent='La cámara necesita HTTPS o localhost y un navegador compatible.';
     shot.hidden=true;
     return;
   }
   status.textContent='Esperando permiso para usar la cámara…';
   try{
     const media=await navigator.mediaDevices.getUserMedia({audio:false,video:{facingMode:{ideal:'user'},width:{ideal:1280},height:{ideal:960}}});
     if(token!==generation || !dialog.open){media.getTracks().forEach(t=>t.stop());return}
     stream=media;
     stream.getVideoTracks()[0].onended=()=>{if(token===generation)fail()};
     video.srcObject=media;
     video.hidden=false;
     await video.play();
     if(token!==generation)return;
     status.textContent='Mirá a la cámara y centrá el rostro en el recuadro.';
     shot.disabled=false;
   }catch{if(token===generation)fail()}
 }
 document.querySelectorAll('[data-camera]').forEach(button=>button.onclick=()=>{
   target=button.parentElement.querySelector('input[type=file]');
   dialog.showModal();
   start();
 });
 shot.onclick=()=>{
   const size=Math.min(video.videoWidth,video.videoHeight);
   if(!size)return;
   canvas.width=canvas.height=Math.min(size,900);
   canvas.getContext('2d').drawImage(video,(video.videoWidth-size)/2,(video.videoHeight-size)/2,size,size,0,0,canvas.width,canvas.height);
   stop();
   canvas.hidden=repeat.hidden=use.hidden=false;
   shot.hidden=true;
   status.textContent='Revisá la imagen antes de usarla.';
 };
 repeat.onclick=start;
 use.onclick=()=>{
   const token=generation;
   canvas.toBlob(blob=>{
     if(token!==generation || !dialog.open)return;
     try{
       if(!blob || blob.size>2097152)throw Error();
       const files=new DataTransfer();
       files.items.add(new File([blob],'retrato.jpg',{type:'image/jpeg'}));
       target.files=files.files;
       target.dispatchEvent(new Event('change',{bubbles:true}));
       dialog.close();
     }catch{status.textContent='No se pudo adjuntar la foto. Repetí la captura o elegí un archivo.'}
   },'image/jpeg',0.9);
 };
 get('[data-close]').onclick=()=>dialog.close();
 dialog.onclose=reset;
 window.addEventListener('pagehide',reset);
 document.addEventListener('visibilitychange',()=>{if(document.hidden && dialog.open)dialog.close()});
})();
