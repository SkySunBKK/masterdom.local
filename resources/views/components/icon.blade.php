@props(['name', 'class' => ''])
@php
    $iconAliases = ['serarch' => 'search'];
    $iconName = $iconAliases[$name] ?? $name;
    $iconFile = public_path('images/icons/' . $iconName . '.svg');
    $iconExists = file_exists($iconFile);
@endphp
<span class="icon-slot {{ $class }}" data-svg-name="{{ $iconName }}" aria-hidden="true">
    @if($iconExists)
        <img src="{{ asset('images/icons/' . $iconName . '.svg') }}" alt="">
    @endif
</span>
