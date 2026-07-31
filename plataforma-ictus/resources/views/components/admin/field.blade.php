@props([
    'label',
    'name',
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
    'span' => 1,
    'rows' => 4,
    'options' => [],
    'placeholder' => null,
])

@php
    $inputId = 'field_' . preg_replace('/[^a-z0-9_]/i', '_', $name);
    $oldVal = old($name, $value);
    $checked = filter_var($oldVal, FILTER_VALIDATE_BOOLEAN);
@endphp

<div {{ $attributes->merge(['class' => 'admin-field admin-field-span-' . $span]) }}>
    @if($type !== 'checkbox')
    <label class="admin-form-label" for="{{ $inputId }}">
        {{ $label }}
        @if($required)<span class="admin-required" aria-hidden="true">*</span>@endif
    </label>
    @endif

    @if($type === 'textarea')
        <textarea id="{{ $inputId }}" name="{{ $name }}" rows="{{ $rows }}" class="admin-form-textarea @error($name) is-invalid @enderror" @if($required) required @endif @if($placeholder) placeholder="{{ $placeholder }}" @endif>{{ $oldVal }}</textarea>
    @elseif($type === 'select')
        <select id="{{ $inputId }}" name="{{ $name }}" class="admin-form-select @error($name) is-invalid @enderror" @if($required) required @endif>
            @foreach($options as $optVal => $optLabel)
                <option value="{{ $optVal }}" @selected((string)$oldVal === (string)$optVal)>{{ $optLabel }}</option>
            @endforeach
        </select>
    @elseif($type === 'checkbox')
        <label class="admin-switch">
            <input type="hidden" name="{{ $name }}" value="0">
            <input id="{{ $inputId }}" type="checkbox" name="{{ $name }}" value="1" @checked($checked)>
            <span class="admin-switch-ui"></span>
            <span class="admin-switch-label">{{ $slot->isEmpty() ? $label : $slot }}</span>
        </label>
    @else
        <input id="{{ $inputId }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type !== 'file' ? $oldVal : '' }}" class="admin-form-control @error($name) is-invalid @enderror" @if($required) required @endif @if($placeholder) placeholder="{{ $placeholder }}" @endif>
    @endif

    @if($hint && $type !== 'checkbox')<p class="admin-field-hint">{{ $hint }}</p>@endif
    @error($name)<p class="admin-field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>@enderror
</div>
