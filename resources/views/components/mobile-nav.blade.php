{{-- Barre de navigation basse (téléphones et tablettes). Le menu complet reste la barre latérale. --}}
@auth
@php
    $user = auth()->user();
    $isAdmin = $user->hasAnyRole(['super-admin', 'admin']);

    if ($isAdmin && !\App\Support\CurrentClient::get()) {
        // Administrateur n'ayant pas encore choisi de client.
        $tabs = [
            ['admin.clients.index', 'admin.clients.*', 'bi-buildings', 'Clients'],
            ['admin.notifications.index', 'admin.notifications.*', 'bi-bell', 'Notifications'],
        ];
    } else {
        $tabs = [
            ['dashboard', 'dashboard', 'bi-house-door', 'Accueil'],
            // Cet écran est réservé aux administrateurs du client.
            $isAdmin || $user->hasRole('client')
                ? ['admin.daily-attendance.index', 'admin.daily-attendance.*', 'bi-fingerprint', 'Pointages']
                : null,
            ['leaves.index', 'leaves.*', 'bi-calendar-check', 'Congés'],
            ['authorizations.employee-permissions.index', 'authorizations.employee-permissions.*', 'bi-clipboard-check', 'Permissions'],
        ];
    }
@endphp
<nav class="mobile-nav" aria-label="Navigation principale">
    @foreach (array_filter($tabs) as [$route, $pattern, $icon, $label])
        @php $current = request()->routeIs($pattern); @endphp
        <a href="{{ route($route) }}" @class(['active' => $current]) @if($current) aria-current="page" @endif>
            <i class="bi {{ $icon }}" aria-hidden="true"></i>
            <span>{{ $label }}</span>
        </a>
    @endforeach
    <button type="button" data-open-menu>
        <i class="bi bi-list" aria-hidden="true"></i>
        <span>Menu</span>
    </button>
</nav>
@endauth
