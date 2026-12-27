<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Yegna Bot</title>
    <link rel="icon" href="{{ asset('yegnabot-mark.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/yegnabot.css') }}?v={{ filemtime(public_path('css/yegnabot.css')) }}">
</head>
<body class="kb-landing">
    <span class="kb-brand"><i>Y</i>Yegna Bot</span>
    <a class="kb-btn is-primary" href="{{ url('/admin') }}">Open the admin panel</a>
</body>
</html>
