{{-- Balises d'installation de l'app (PWA) + styles mobiles. À placer à la fin du <head>. --}}
@php $pwaAsset = fn ($file) => asset($file) . '?v=' . @filemtime(public_path($file)); @endphp
<meta name="theme-color" content="#001b48">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Presencia">
<meta name="application-name" content="Presencia">
<link rel="manifest" href="{{ asset('manifest.json') }}">
<link rel="apple-touch-icon" href="{{ asset('pwa/icons/apple-touch-icon.png') }}">
<link rel="stylesheet" href="{{ $pwaAsset('pwa/pwa.css') }}">
<link rel="stylesheet" href="{{ $pwaAsset('pwa/theme.css') }}">
{{-- Preloader : uniquement à l'ouverture de l'app, pas à chaque changement de page. --}}
<script>
    try {
        if (!sessionStorage.getItem('pwa-splash')) {
            sessionStorage.setItem('pwa-splash', '1');
            document.documentElement.classList.add('pwa-loading');
        }
    } catch (e) {}
    // Filet de sécurité : l'écran ne reste jamais bloqué, même si pwa.js ne charge pas.
    setTimeout(function () { document.documentElement.classList.remove('pwa-loading'); }, 5000);
</script>
<script src="{{ $pwaAsset('pwa/pwa.js') }}" defer></script>
