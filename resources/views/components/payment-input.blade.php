@props(['label', 'type' => 'text', 'placeholder' => ''])

<div class="flex flex-col mb-4">
    <label class="mb-2 font-semibold text-gray-700">{{ $label }}</label>
    <input 
        type="{{ $type }}" 
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 transition-colors']) }}
    >
</div>