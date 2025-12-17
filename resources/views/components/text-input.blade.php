@props(['disabled' => false])

<input 
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge([
        'class' =>
            'w-full px-4 py-3 rounded-xl
            bg-black/40 text-gray-200
            border border-transparent
            focus:border-white/40 focus:ring-0 focus:outline-none
            placeholder-gray-400
            transition'
    ]) !!}
>
