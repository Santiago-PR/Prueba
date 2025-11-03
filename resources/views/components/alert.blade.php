@props(['type' => 'Info'])

@php
    {
    }
@endphp

<div {{$attributes->merge(['class' => 'p-4 text-sm rounded-lg ' . $class])}} role="alert">
            <span class="font-medium">{{$titulo ?? 'Info aert'}}</span> {{ $slot }}
        </div>