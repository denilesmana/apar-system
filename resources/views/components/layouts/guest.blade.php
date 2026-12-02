@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body {{ $attributes->class(['min-h-dvh']) }}>
    {{ $slot }}
    <x-ui.flash />
</body>
</html>
