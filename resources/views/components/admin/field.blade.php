{{-- Komponen field input admin Arctic Bento Grid --}}
{{-- Props: name, label, type (default text), value, placeholder, hint, required, rows, step --}}
@props([
    'name' => '',
    'id' => null,
    'label' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'hint' => '',
    'required' => false,
    'rows' => 3,
    'step' => null,
])

@php
    $inputId = $id ?? $name;
@endphp

@php
    $old = old($name, $value);
    $isError = $errors->has($name);
    $isTextarea = $type === 'textarea';
    $isSelect = $type === 'select';
@endphp

<div class="space-y-1.5">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-ink">
            {{ $label }}
            @if($required)<span class="text-ice">*</span>@endif
        </label>
    @endif

    @if($isTextarea)
        <textarea id="{{ $inputId }}" name="{{ $name }}" rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            @class([
                'field-input w-full',
                'field-input--error' => $isError,
            ])>{{ old($name, $value) }}</textarea>
    @elseif($isSelect)
        <select id="{{ $inputId }}" name="{{ $name }}"
            {{ $required ? 'required' : '' }}
            @class([
                'field-input w-full',
                'field-input--error' => $isError,
            ])>
            {{ $slot }}
        </select>
    @else
        <input id="{{ $inputId }}" name="{{ $name }}" type="{{ $type }}"
            value="{{ $old }}"
            placeholder="{{ $placeholder }}"
            @if($step !== null) step="{{ $step }}" @endif
            {{ $required ? 'required' : '' }}
            @class([
                'field-input w-full',
                'field-input--error' => $isError,
            ]) />
    @endif

    @if($isError)
        <p class="text-sm text-red-600" role="alert">{{ $errors->first($name) }}</p>
    @elseif($hint)
        <p class="text-sm text-ink-soft">{{ $hint }}</p>
    @endif
</div>
