@props(['name'])
<svg {{ $attributes->merge(['class' => 'i']) }} viewBox="0 0 24 24" aria-hidden="true">{!! config('beisner-icons.'.$name, config('beisner-icons.box')) !!}</svg>
