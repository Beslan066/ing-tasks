{{-- resources/views/components/form/input.blade.php --}}
@props([
    'name',
    'label'       => null,
    'type'        => 'text',
    'required'    => false,
    'id'          => null,
    'placeholder' => null,
    'value'       => null,
    'variant'     => 'light',
    'min'         => null,
    'max'         => null,
    'step'        => null,
    'inputClass'=> null,
])

@php
    $id = $id ?? $name;
    $current = old($name, $value);
    $hasError = $errors->has($name);

    $variants = [
        'light' => [
            'label'       => 'text-slate-600',
            'star'        => 'text-rose-500',
            'base'        => 'bg-slate-50/50 focus:bg-white text-slate-700 placeholder-slate-400',
            'border'      => 'border-slate-200 hover:border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/10',
            'borderError' => 'border-rose-400 hover:border-rose-500 focus:border-rose-500 focus:ring-rose-500/10',
            'error'       => 'text-rose-500',
        ],
        'dark' => [
            'label'       => 'text-slate-300',
            'star'        => 'text-rose-400',
            'base'        => 'bg-transparent/20 focus:bg-transparent text-slate-100 placeholder-slate-500 [color-scheme:dark]',
            'border'      => 'border-slate-700 hover:border-slate-600 focus:border-emerald-500 focus:ring-emerald-500/20',
            'borderError' => 'border-rose-500 hover:border-rose-400 focus:border-rose-400 focus:ring-rose-500/20',
            'error'       => 'text-rose-400',
        ],
    ];

    $t = $variants[$variant] ?? $variants['light'];
@endphp

<div id="{{ $id }}-field" {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $id }}" class="block {{ $t['label'] }} text-[13px] font-medium max-[500px]:text-[12px] cursor-pointer">
            {{ $label }}
            @if ($required)
                <span class="{{ $t['star'] }}">*</span>
            @endif
        </label>
    @endif

    <div class="relative group">
        <input
    type="{{ $type }}"
    name="{{ $name }}"
    id="{{ $id }}"
    placeholder="{{ $placeholder }}"
    value="{{ $current }}"
    @if (!is_null($min)) min="{{ $min }}" @endif
    @if (!is_null($max)) max="{{ $max }}" @endif
    @if (!is_null($step)) step="{{ $step }}" @endif
    {{ $required ? 'required' : '' }}
    class="w-full px-4 py-2.5 border rounded-xl focus:outline-none focus:ring-4 transition-all duration-200 text-sm {{ $t['base'] }} {{ $hasError ? $t['borderError'] : $t['border'] }} {{ $inputClass ?? '' }}"
>
    </div>

    @error($name)
        <p class="{{ $t['error'] }} text-xs mt-1">{{ $message }}</p>
    @enderror
</div>
