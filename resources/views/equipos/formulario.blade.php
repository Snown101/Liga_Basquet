
{{-- Nombre del equipo --}}
<div class="field">
    <label>Nombre</label>
    <input
        id="equipo-nombre"
        name="nombre"
        value="{{ old('nombre', $equipo->nombre ?? '') }}"
        required>
</div>

{{-- Ciudad --}}
<div class="field">
    <label>Ciudad</label>
    <input
        name="ciudad"
        value="{{ old('ciudad', $equipo->ciudad ?? '') }}"
        required>
</div>

{{-- Entrenador --}}
<div class="field">
    <label>Entrenador</label>
    <input
        name="entrenador"
        value="{{ old('entrenador', $equipo->entrenador ?? '') }}">
</div>

{{-- Siglas y color oficial --}}
<div class="grid">

    <div class="field">
        <label>Siglas (máx. 3 caracteres)</label>
        <input
            id="equipo-siglas"
            name="siglas"
            maxlength="3"
            placeholder="Ej. HAL"
            style="text-transform:uppercase;"
            value="{{ old('siglas', $equipo->siglas ?? '') }}">
    </div>

    <div class="field">
        <label>Color oficial</label>
        <input
            id="equipo-color"
            type="color"
            name="color"
            value="{{ old('color', isset($equipo) ? $equipo->colorMostrar() : '#1D428A') }}">
    </div>

</div>

{{-- Vista previa de insignia --}}
<div class="field">

    <label>Vista previa de insignia</label>

    <div
        class="team-label"
        style="padding:10px 12px; border:1px dashed #cbd5e1; border-radius:4px; background:#f8fafc;">

        <span
            id="preview-badge"
            class="team-badge"
            style="background:{{ old('color', isset($equipo) ? $equipo->colorMostrar() : '#1D428A') }};">
            {{ old('siglas', isset($equipo) ? $equipo->siglasMostrar() : 'EQP') }}
        </span>

        <strong id="preview-nombre">
            {{ old('nombre', $equipo->nombre ?? 'Nombre del equipo') }}
        </strong>

    </div>

</div>

{{-- Actualización dinámica de la insignia --}}
<script>
(function () {
    const nombreInput = document.getElementById('equipo-nombre');
    const siglasInput = document.getElementById('equipo-siglas');
    const colorInput = document.getElementById('equipo-color');

    const badge = document.getElementById('preview-badge');
    const nombrePreview = document.getElementById('preview-nombre');

    function actualizarPreview() {
        const nombre = (nombreInput.value || '').trim();
        const siglas = (siglasInput.value || '').trim().toUpperCase();

        const fallback = nombre
            .replace(/[^\p{L}\p{N}]/gu, '')
            .slice(0, 3)
            .toUpperCase() || 'EQP';

        badge.textContent = siglas || fallback;

        badge.style.background = colorInput.value || '#1D428A';

        nombrePreview.textContent = nombre || 'Nombre del equipo';
    }

    if (nombreInput && siglasInput && colorInput && badge && nombrePreview) {
        nombreInput.addEventListener('input', actualizarPreview);
        siglasInput.addEventListener('input', actualizarPreview);
        colorInput.addEventListener('input', actualizarPreview);

        actualizarPreview();
    }
})();
</script>
