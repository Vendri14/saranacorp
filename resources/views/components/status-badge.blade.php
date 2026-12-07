@props(['status' => 'not_clocked_in'])

@php
    $styles = [
        'not_clocked_in' => [
            'label' => 'Not clocked in',
            'wrapper' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'dot' => 'bg-amber-500',
        ],
        'clocked_in' => [
            'label' => 'Clocked in',
            'wrapper' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'dot' => 'bg-emerald-500',
        ],
        'completed' => [
            'label' => 'Completed',
            'wrapper' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
            'dot' => 'bg-slate-400',
        ],
    ];

    $style = $styles[$status] ?? $styles['not_clocked_in'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset '.$style['wrapper']]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $style['dot'] }}"></span>
    {{ $style['label'] }}
</span>
