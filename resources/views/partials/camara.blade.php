<dialog id="camara" aria-labelledby="cam-title">
    <h2 id="cam-title">Foto del postulante</h2>
    <p role="status">Esperando permiso para usar la cámara…</p>
    <video autoplay muted playsinline hidden></video>
    <canvas hidden></canvas>
    <div>
        <button type="button" data-close>Cancelar</button>
        <button type="button" data-repeat hidden>Repetir</button>
        <button type="button" data-shot disabled>Capturar</button>
        <button type="button" data-use hidden>Usar foto</button>
    </div>
</dialog>
<script src="{{ asset('camara.js') }}" defer></script>
