<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Angkon Shop') }}</title>
</head>
<body>
    <main style="max-width: 720px; margin: 4rem auto; font-family: system-ui, sans-serif; padding: 0 1rem;">
        <h1>{{ config('app.name', 'Angkon Shop') }}</h1>
        <p>Laravel 13 marketplace skeleton initialized (Phase 1).</p>
    </main>
</body>
</html>
