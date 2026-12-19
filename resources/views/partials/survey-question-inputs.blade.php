@if(is_array($questions))
    @foreach($questions as $idx => $q)
        @php
            $qid = $q['id'] ?? 'q_' . $idx;
            $label = $q['label'] ?? 'Pregunta ' . ($idx + 1);
            $type = $q['type'] ?? 'text';
            $options = is_array($q['options'] ?? null) ? $q['options'] : [];
            $isRequired = $q['required'] ?? true;
            $oldVal = old("answers.$qid");
        @endphp

        <div class="p-3 mb-4 rounded-4 border shadow-sm {{ $isRequired ? 'border-danger-subtle' : '' }}" style="border-left: 4px solid {{ $isRequired ? '#dc2626' : '#94a3b8' }} !important; {{ $isRequired ? 'background: rgba(254, 242, 242, 0.45);' : 'background: #ffffff;' }}">
            <label class="form-label fw-bold text-dark d-flex align-items-center flex-wrap gap-2 mb-2">
                <span class="badge {{ $isRequired ? 'bg-danger' : 'bg-primary' }}">{{ $idx + 1 }}</span>
                <span>{{ $label }}</span>
                @if($isRequired)
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Obligatoria *</span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary">Opcional</span>
                @endif
            </label>

            @if($type === 'textarea')
                <textarea name="answers[{{ $qid }}]" rows="3" class="form-control rounded-3" placeholder="Escriba su respuesta detallada..." {{ $isRequired ? 'required' : '' }}>{{ is_string($oldVal) ? $oldVal : '' }}</textarea>
            @elseif($type === 'number')
                <input type="number" name="answers[{{ $qid }}]" class="form-control rounded-3" placeholder="0" value="{{ is_string($oldVal) ? $oldVal : '' }}" {{ $isRequired ? 'required' : '' }}>
            @elseif($type === 'email')
                <input type="email" name="answers[{{ $qid }}]" class="form-control rounded-3" placeholder="correo@ejemplo.com" value="{{ is_string($oldVal) ? $oldVal : '' }}" {{ $isRequired ? 'required' : '' }}>
            @elseif($type === 'tel')
                <input type="tel" name="answers[{{ $qid }}]" class="form-control rounded-3" placeholder="Ej. 312 000 0000" value="{{ is_string($oldVal) ? $oldVal : '' }}" {{ $isRequired ? 'required' : '' }}>
            @elseif($type === 'date')
                <input type="date" name="answers[{{ $qid }}]" class="form-control rounded-3" value="{{ is_string($oldVal) ? $oldVal : '' }}" {{ $isRequired ? 'required' : '' }}>
            @elseif($type === 'url')
                <input type="url" name="answers[{{ $qid }}]" class="form-control rounded-3" placeholder="https://..." value="{{ is_string($oldVal) ? $oldVal : '' }}" {{ $isRequired ? 'required' : '' }}>
            @elseif($type === 'radio')
                @php
                    $radioOptions = !empty($options) ? $options : ['Sí', 'No', 'Parcialmente / En proceso'];
                @endphp
                <div class="d-flex flex-column gap-2 mt-2">
                    @foreach($radioOptions as $optIdx => $opt)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="answers[{{ $qid }}]" id="{{ $qid }}_r_{{ $optIdx }}" value="{{ $opt }}" {{ ($isRequired && $optIdx === 0) ? 'required' : '' }} {{ $oldVal === $opt ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $qid }}_r_{{ $optIdx }}">{{ $opt }}</label>
                        </div>
                    @endforeach
                </div>
            @elseif($type === 'checkbox')
                @php
                    $checkOptions = !empty($options) ? $options : ['Opción 1', 'Opción 2', 'Opción 3'];
                    $oldArray = is_array($oldVal) ? $oldVal : [];
                @endphp
                <div class="d-flex flex-column gap-2 mt-2">
                    @foreach($checkOptions as $optIdx => $opt)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="answers[{{ $qid }}][]" id="{{ $qid }}_c_{{ $optIdx }}" value="{{ $opt }}" {{ in_array($opt, $oldArray, true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $qid }}_c_{{ $optIdx }}">{{ $opt }}</label>
                        </div>
                    @endforeach
                </div>
            @elseif($type === 'select')
                @php
                    $selectOptions = !empty($options) ? $options : [
                        'Agricultura tradicional',
                        'Piscicultura / Pesca',
                        'Ganadería menor',
                        'Artesanías y transformación',
                        'Comercio y servicios',
                        'Otro',
                    ];
                @endphp
                <select name="answers[{{ $qid }}]" class="form-select rounded-3" {{ $isRequired ? 'required' : '' }}>
                    <option value="">Seleccione una opción...</option>
                    @foreach($selectOptions as $opt)
                        <option value="{{ $opt }}" {{ $oldVal === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            @else
                <input type="text" name="answers[{{ $qid }}]" class="form-control rounded-3" placeholder="Su respuesta..." value="{{ is_string($oldVal) ? $oldVal : '' }}" {{ $isRequired ? 'required' : '' }}>
            @endif
        </div>
    @endforeach
@endif
