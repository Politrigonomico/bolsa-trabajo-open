{{-- Fila edición inline --}}
                            <tr id="form-row-{{ $postulante->id }}" class="{{ ($errors->any() && old('postulante_id') == $postulante->id) ? '' : 'hidden' }} bg-blue-50">
                                <td colspan="4" class="px-4 py-4 border">
                                    <form action="{{ route('postulantes.update', $postulante->id) }}"
                                          method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="postulante_id" value="{{ $postulante->id }}">

                                        @if($errors->any() && old('postulante_id') == $postulante->id)
                                            <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-3 rounded text-xs text-red-700 shadow-sm">
                                                <strong>No se pudieron guardar los cambios:</strong>
                                                <ul class="mt-1 list-disc list-inside">
                                                    @foreach($errors->all() as $err)
                                                        <li>{{ $err }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        {{-- 1. Datos personales --}}
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2 mt-1">👤 Datos personales</p>
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-5">
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nombre *</label>
                                                <input type="text" name="nombre" value="{{ old('postulante_id') == $postulante->id ? old('nombre', $postulante->nombre) : $postulante->nombre }}"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm" required>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Apellido *</label>
                                                <input type="text" name="apellido" value="{{ old('postulante_id') == $postulante->id ? old('apellido', $postulante->apellido) : $postulante->apellido }}"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm" required>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">DNI (Opcional)</label>
                                                <input type="number" name="dni" value="{{ old('postulante_id') == $postulante->id ? old('dni', $postulante->dni) : $postulante->dni }}"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Fecha de Nacimiento</label>
                                                <input type="date" name="fecha_nacimiento"
                                                    value="{{ old('postulante_id') == $postulante->id ? old('fecha_nacimiento') : ($postulante->fecha_nacimiento ? \Carbon\Carbon::parse($postulante->fecha_nacimiento)->format('Y-m-d') : '') }}"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                                                <input type="email" name="email" value="{{ old('postulante_id') == $postulante->id ? old('email', $postulante->email) : $postulante->email }}"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Teléfono</label>
                                                <input type="text" name="telefono" value="{{ old('postulante_id') == $postulante->id ? old('telefono', $postulante->telefono) : $postulante->telefono }}"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Domicilio</label>
                                                <input type="text" name="domicilio" value="{{ old('postulante_id') == $postulante->id ? old('domicilio', $postulante->domicilio) : $postulante->domicilio }}"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Localidad</label>
                                                <input type="text"  name="localidad" list="catalogo-localidades" class="w-full" maxlength="250" autocomplete="off" placeholder="Escribí localidad o CP" value="{{ old('postulante_id') == $postulante->id ? old('localidad', $postulante->localidad) : $postulante->localidad }}">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Sexo</label>
                                                <select name="sexo"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                                    <option value="">Seleccionar</option>
                                                    <option value="Masculino" {{ $postulante->sexo === 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                                    <option value="Femenino"  {{ $postulante->sexo === 'Femenino'  ? 'selected' : '' }}>Femenino</option>
                                                    <option value="Otro"      {{ $postulante->sexo === 'Otro'      ? 'selected' : '' }}>Otro</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Estado civil (opcional)</label>
                                                <select name="estado_civil"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                                    <option value="">Sin especificar</option>
                                                    <option value="Soltero/a" {{ in_array($postulante->estado_civil, ['Soltero/a', 'Soltero']) ? 'selected' : '' }}>Soltero/a</option>
                                                    <option value="En pareja" {{ in_array($postulante->estado_civil, ['En pareja', 'En Pareja', 'Concubinato']) ? 'selected' : '' }}>En pareja / Concubinato</option>
                                                    <option value="Casado/a"  {{ in_array($postulante->estado_civil, ['Casado/a', 'Casado']) ? 'selected' : '' }}>Casado/a</option>
                                                    <option value="Divorciado/a" {{ in_array($postulante->estado_civil, ['Divorciado/a', 'Divorciado']) ? 'selected' : '' }}>Divorciado/a</option>
                                                    <option value="Viudo/a"   {{ in_array($postulante->estado_civil, ['Viudo/a', 'Viudo']) ? 'selected' : '' }}>Viudo/a</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Profesión Principal *</label>
                                                <select name="rubro_id"
                                                    class="w-full border-gray-300 rounded-md shadow-sm text-sm" required>
                                                    @foreach($rubros as $r)
                                                        <option value="{{ $r->id }}" {{ $postulante->rubro_id == $r->id ? 'selected' : '' }}>
                                                            {{ $r->rubro }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        {{-- 2. Profesiones adicionales --}}
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">💼 Profesiones adicionales</p>
                                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-1 max-h-28 overflow-y-auto border border-gray-200 rounded p-2 bg-white mb-5">
                                            @foreach($rubros as $r)
                                                @if($r->id !== $postulante->rubro_id)
                                                    <label class="flex items-center text-xs cursor-pointer hover:bg-gray-50 p-1 rounded">
                                                        <input type="checkbox" name="rubros_adicionales[]" value="{{ $r->id }}"
                                                               class="mr-1"
                                                               {{ $postulante->rubros->contains('id', $r->id) && $r->id !== $postulante->rubro_id ? 'checked' : '' }}>
                                                        {{ $r->rubro }}
                                                    </label>
                                                @endif
                                            @endforeach
                                        </div>

                                        {{-- 3. Carnets --}}
                                        @if(isset($carnets) && $carnets->count() > 0)
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">🚗 Carnets de conducir</p>
                                        <div class="grid grid-cols-3 md:grid-cols-5 lg:grid-cols-8 gap-1 border border-gray-200 rounded p-2 bg-white mb-5">
                                            @foreach($carnets as $carnet)
                                                <label class="flex items-center text-xs cursor-pointer hover:bg-gray-50 p-1 rounded"
                                                       title="{{ $carnet->descripcion }}">
                                                    <input type="checkbox" name="carnets[]" value="{{ $carnet->id }}"
                                                           class="mr-1"
                                                           {{ $postulante->carnets->contains('id', $carnet->id) ? 'checked' : '' }}>
                                                    <span class="font-semibold text-blue-700">{{ $carnet->tipo_carnet }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @endif

                                        {{-- 4. Estudios --}}
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">🎓 Estudios</p>
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3">
                                            @foreach(['primaria'=>'Primaria','secundaria'=>'Secundaria','terciario'=>'Terciario','universidad'=>'Universidad'] as $key => $label)
                                                <div class="bg-white border border-gray-200 rounded p-2 text-xs">
                                                    <p class="font-semibold text-gray-700 mb-1">{{ $label }}</p>
                                                    <label class="flex items-center mb-1 cursor-pointer">
                                                        <input type="checkbox" name="estudios_{{ $key }}" value="1" class="mr-1"
                                                               {{ $postulante->{'estudios_'.$key} ? 'checked' : '' }}>
                                                        Completado
                                                    </label>
                                                    <label class="flex items-center cursor-pointer">
                                                        <input type="checkbox" name="cursando_{{ $key }}" value="1" class="mr-1"
                                                               {{ $postulante->{'cursando_'.$key} ? 'checked' : '' }}>
                                                        En curso
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="mb-5">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Detalle de estudios</label>
                                            <textarea name="estudios_cursados" rows="2"
                                                class="w-full border-gray-300 rounded-md shadow-sm text-sm"
                                                placeholder="Títulos, instituciones, certificaciones...">{{ $postulante->estudios_cursados }}</textarea>
                                        </div>

                                        {{-- 5. Experiencia --}}
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">💪 Experiencia laboral</p>
                                        <div class="mb-5">
                                            <textarea name="experiencia_laboral" rows="3"
                                                class="w-full border-gray-300 rounded-md shadow-sm text-sm"
                                                placeholder="Empleos anteriores, responsabilidades...">{{ $postulante->experiencia_laboral }}</textarea>
                                        </div>

                                        {{-- 6. Competencias y foto --}}
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">⭐ Competencias y foto</p>
                                        <div class="flex flex-wrap gap-6 mb-4">
                                            <label class="flex items-center text-sm cursor-pointer">
                                                <input type="checkbox" name="certificado_check" value="1" class="mr-2"
                                                       {{ $postulante->certificado_check ? 'checked' : '' }}>
                                                🍽️ Certificado de Manipulación
                                            </label>
                                            <label class="flex items-center text-sm cursor-pointer">
                                                <input type="checkbox" name="movilidad_propia" value="1" class="mr-2"
                                                       {{ $postulante->movilidad_propia ? 'checked' : '' }}>
                                                🏍️ Movilidad Propia
                                            </label>
                                            <div class="flex items-center gap-2">
                                                <label class="text-sm font-medium text-gray-700">📷 Foto:</label>
                                                <div class="foto-actions"><input type="file" name="foto" accept="image/jpeg,image/png,image/gif"
                                                       class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700">
 <button type="button" data-camera><i data-lucide="camera"></i>Sacar foto</button></div>
                                                <span class="text-xs text-gray-400">(vacío = mantener actual)</span>
                                            </div>
                                        </div>

                                        <div class="text-right space-x-2 border-t border-blue-200 pt-3">
                                            <button type="button" onclick="toggleForm({{ $postulante->id }})"
                                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400 text-sm">
                                                Cancelar
                                            </button>
                                            <button type="submit"
                                                class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700 text-sm font-medium">
                                                💾 Guardar cambios
                                            </button>
                                        </div>
                                    </form>
                                <details class="my-4">
<summary>Actualizar autorización de envío</summary>
<form method="post" action="{{ route('envios.consent',$postulante) }}">@csrf
<input type="hidden" name="autorizar" value="{{ (int)!$postulante->autoriza_cv }}">
<label><input type="checkbox" required name="confirmado"> {{ $postulante->autoriza_cv?'El titular pidió retirar su autorización':'El titular autorizó expresamente el envío de su CV a empresas verificadas' }}</label>
<button class="action">Confirmar cambio</button>
</form></details></td>
                            </tr>

