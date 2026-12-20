@props(['name', 'class' => ''])
@php
    $iconFile = public_path('images/icons/' . $name . '.svg');
    $iconExists = file_exists($iconFile);
@endphp
<span class="icon-slot {{ $class }}" data-svg-name="{{ $name }}" aria-hidden="true">
    @if($iconExists)
        <img src="{{ asset('images/icons/' . $name . '.svg') }}" alt="">
    @endif
</span>
