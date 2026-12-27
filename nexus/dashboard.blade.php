<!doctype html>
<html lang="zh-CN" data-color-mode="{{ ($theme_config['color_mode'] ?? '') === 'light' ? 'light' : 'dark' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="{{ ($theme_config['color_mode'] ?? '') === 'light' ? 'light' : 'dark' }}">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }}</title>
    @if($logo)<link rel="icon" href="{{ $logo }}">@endif
    <script type="module" crossorigin src="/theme/{{ $theme }}/assets/nexus-liRLkusi.js"></script>
    <link rel="stylesheet" crossorigin href="/theme/{{ $theme }}/assets/index-BT49oUJo.css">
</head>
<body>
    <div id="app"></div>
    <noscript>请启用 JavaScript 以使用用户面板。</noscript>
    <script>
        window.routerBase = '/';
        window.nexusSettings = {{ \Illuminate\Support\Js::from(['title' => $title, 'description' => $description, 'logo' => $logo, 'palette' => $theme_config]) }};
    </script>
    {!! $theme_config['custom_html'] ?? '' !!}
</body>
</html>
