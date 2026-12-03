<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#e8193a">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? "{$title} · " : '' }}{{ config('app.name') }}</title>
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])
