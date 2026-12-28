<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="{{ asset('ui.css') }}">
<link rel="stylesheet" href="{{ asset('nexo.css') }}?v={{ filemtime(public_path('nexo.css')) }}">
<style>:root{--ink:{{ config('municipio.color','#08796e') }}}</style>
<script>
if(localStorage.nexoTheme==='dark')document.documentElement.classList.add('night')
</script>
<script defer src="{{ asset('lucide.min.js') }}"></script>
<script defer src="{{ asset('nexo.js') }}?v={{ filemtime(public_path('nexo.js')) }}"></script>
