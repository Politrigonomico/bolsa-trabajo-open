<datalist id="catalogo-localidades">
@foreach($localidades as $loc)
<option value="{{ $loc->nombre }}" label="{{ $loc->provincia }} · {{ $loc->codigo_postal }}"></option>
@endforeach
</datalist>
<script>
document.addEventListener('DOMContentLoaded',()=>{
 const options=Array.from(document.getElementById('catalogo-localidades').options);
 const normalize=s=>s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').trim().toLowerCase();
 document.querySelectorAll('[list="catalogo-localidades"]').forEach(input=>{
  if(input.hasAttribute('data-search'))return;
  const info=document.createElement('small');
  info.setAttribute('aria-live','polite');
  input.after(info);
  function show(){
   const val=normalize(input.value);
   const numeric=/^\d+$/.test(val);
   const found=options.find(o=>normalize(o.value)===val);
   info.textContent=found?found.label:numeric?'Elegí una localidad de la lista para este CP.':'';
   input.setCustomValidity(numeric?'Seleccioná la localidad correspondiente al código postal.':'');
  }
  input.addEventListener('input',show);
  show();
 });
});
</script>
