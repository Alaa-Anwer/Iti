@props([
    'name',
    'label',
    'value' => '',
    'id' => null,
    'type' => 'text',
    'required' => false,
])

@php
    $fieldId = $id ?? $name;
@endphp

<div class="form-row">
<div class="mb-4">
    <label for="{{ $fieldId }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <input
        type="{{ $type }}"
        id="{{ $fieldId }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-200']) }}
    >

    @error($name)
        <div class="mt-1.5 text-sm text-red-600">{{ $message }}</div>
    @enderror
</div>
