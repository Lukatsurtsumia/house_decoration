@props(['content'])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#ffffff">

        <x-seo :content="$content" />

        {{-- The font plugin writes a woff2 rule and an older woff rule for every font. The later rule wins, so
             browsers downloaded both files. Every browser we support reads woff2, so only those rules are kept. --}}
        {!! preg_replace('~@font-face\s*\{[^}]*format\("woff"\);[^}]*\}\s*~', '', (string) \Illuminate\Support\Facades\Vite::fonts()) !!}

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    {{-- overflow-x-clip stops sideways scrolling without breaking the sticky headers (unlike overflow-hidden). --}}
    <body class="overflow-x-clip bg-paper text-ink antialiased">
        {{ $slot }}
    </body>
</html>
