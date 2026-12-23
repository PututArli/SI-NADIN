@props(['skrip' => true])

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $slot }}</title>
<link rel="icon" type="image/png" href="{{ asset('images/pengayoman.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>
    (function () {
        var saved = window.localStorage.getItem('sinadin_theme');
        if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    })();
</script>
@vite($skrip ? ['resources/css/app.css', 'resources/js/app.js'] : ['resources/css/app.css'])
