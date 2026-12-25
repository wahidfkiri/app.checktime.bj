<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Presencia Entreprise — Pointage, présences et congés</title>
    <meta name="description" content="Presencia Entreprise : pointage biométrique, plannings, congés, retards et rapports de vos équipes, sur ordinateur et sur téléphone.">
    <meta name="theme-color" content="#001b48">
    <meta name="apple-mobile-web-app-title" content="Presencia">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('pwa/icons/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand: #0a3a80;
            --brand-dark: #001b48;
            --brand-soft: #e6edf8;
            --green: #2f8f00;
            --green-dark: #277800;
            --green-light: #7ed957;
            --text: #14213d;
            --muted: #55617a;
            --on-dark: #c9d6ea;
            --bg: #f4f6fb;
            --line: #dfe5ef;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 84px; }
        body { font-family: 'Inter', system-ui, sans-serif; color: var(--text); background: #fff; line-height: 1.6; -webkit-font-smoothing: antialiased; }
        h1, h2, h3 { font-family: 'Sora', system-ui, sans-serif; letter-spacing: -.02em; line-height: 1.2; text-wrap: balance; }
        h2 { font-size: clamp(1.75rem, 3.4vw, 2.5rem); }
        a { color: inherit; text-decoration: none; }
        :focus-visible { outline: 3px solid var(--green-light); outline-offset: 3px; border-radius: 6px; }
        .wrap { max-width: 1160px; margin: 0 auto; padding: 0 24px; }
        section { padding: 88px 0; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 48px; padding: 10px 24px; border: 1.5px solid transparent; border-radius: 12px; font-weight: 600; transition: background .2s, border-color .2s; }
        .btn-green { color: #fff; background: var(--green); }
        .btn-green:hover { background: var(--green-dark); }
        .btn-brand { color: #fff; background: var(--brand); }
        .btn-brand:hover { background: var(--brand-dark); }
        .btn-line { color: #fff; border-color: rgba(255, 255, 255, .4); }
        .btn-line:hover { border-color: #fff; background: rgba(255, 255, 255, .08); }

        /* En-tête */
        header { position: sticky; top: 0; z-index: 10; background: #fff; border-bottom: 1px solid var(--line); }
        .nav { display: flex; align-items: center; justify-content: space-between; gap: 20px; height: 72px; }
        .nav img { display: block; width: auto; height: 50px; }
        .nav nav { display: flex; gap: 32px; }
        .nav nav a { font-weight: 500; color: var(--muted); }
        .nav nav a:hover { color: var(--brand); }

        /* Accueil */
        .hero { padding: 96px 0; color: #fff; background: radial-gradient(900px 500px at 85% 0, #14529f, transparent 70%), linear-gradient(160deg, var(--brand), var(--brand-dark) 75%); }
        .hero-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 64px; align-items: center; }
        .hero h1 { font-size: clamp(2.1rem, 5vw, 3.5rem); font-weight: 800; }
        .hero h1 em { font-style: normal; color: var(--green-light); }
        .hero p { max-width: 540px; margin: 22px 0 32px; font-size: 1.12rem; color: var(--on-dark); }
        .actions { display: flex; flex-wrap: wrap; gap: 14px; }
        .board { padding: 24px; color: var(--text); background: #fff; border-radius: 20px; box-shadow: 0 30px 60px -20px rgba(0, 10, 30, .6); }
        .board h2 { display: flex; justify-content: space-between; align-items: center; padding-bottom: 14px; border-bottom: 1px solid var(--line); font-size: 1.05rem; }
        .board h2 small { font: 500 .8rem 'Inter', sans-serif; letter-spacing: 0; color: var(--muted); }
        .board ul { list-style: none; }
        .board li { display: flex; align-items: center; gap: 14px; padding: 13px 0; border-bottom: 1px solid var(--line); }
        .board li:last-child { padding-bottom: 0; border: 0; }
        .board time { min-width: 48px; font-weight: 600; font-variant-numeric: tabular-nums; color: var(--brand); }
        .board div { flex: 1; min-width: 0; font-weight: 600; line-height: 1.35; }
        .board div small { display: block; font-weight: 400; color: var(--muted); }
        .tag { padding: 3px 11px; border-radius: 99px; font-size: .78rem; font-weight: 600; color: #256f00; background: #e3f5da; }
        .tag.late { color: #7d5200; background: #fff0cf; }
        .tag.off { color: var(--brand); background: var(--brand-soft); }

        /* Fonctionnalités */
        .head { max-width: 640px; margin-bottom: 48px; }
        .head p { margin-top: 14px; font-size: 1.06rem; color: var(--muted); }
        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px 36px; }
        .features i { display: grid; place-items: center; width: 48px; height: 48px; margin-bottom: 16px; border-radius: 13px; font-size: 1.35rem; color: var(--brand); background: var(--brand-soft); }
        .features h3 { margin-bottom: 8px; font-size: 1.1rem; }
        .features p { color: var(--muted); }

        /* Étapes */
        .how { background: var(--bg); }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; list-style: none; counter-reset: step; }
        .steps li { padding: 28px; background: #fff; border: 1px solid var(--line); border-radius: 18px; counter-increment: step; }
        .steps li::before { content: counter(step); font: 800 2rem/1 'Sora', sans-serif; color: var(--green); }
        .steps h3 { margin: 14px 0 8px; font-size: 1.1rem; }
        .steps p { color: var(--muted); }

        /* Application mobile */
        .mobile { overflow: hidden; color: #fff; background: radial-gradient(700px 600px at 80% 25%, #14529f, transparent 70%), var(--brand-dark); }
        .mobile-grid { display: grid; grid-template-columns: 1fr 1.05fr; gap: 48px; align-items: center; }
        .mobile-grid img { display: block; width: 100%; height: auto; }
        .mobile p { color: var(--on-dark); }
        .mobile-copy > p { margin: 16px 0 22px; font-size: 1.08rem; }
        .checks { margin-bottom: 30px; list-style: none; }
        .checks li { display: flex; gap: 12px; padding: 5px 0; }
        .checks i { color: var(--green-light); }
        .mobile-copy .meta { margin: 14px 0 0; font-size: .9rem; }
        .guides { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 56px; }
        .guide { padding: 30px; color: var(--text); background: #fff; border-radius: 20px; }
        .guide h3 { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; font-size: 1.2rem; }
        .guide h3 i { font-size: 1.5rem; color: var(--green); }
        .guide ol { list-style: none; counter-reset: guide; }
        .guide li { position: relative; padding: 0 0 16px 44px; counter-increment: guide; }
        .guide li::before { content: counter(guide); position: absolute; left: 0; top: 0; display: grid; place-items: center; width: 28px; height: 28px; border-radius: 50%; font-size: .88rem; font-weight: 600; color: var(--brand); background: var(--brand-soft); }
        .guide a { font-weight: 600; color: var(--brand); text-decoration: underline; }
        .guide .note { padding-top: 14px; border-top: 1px solid var(--line); font-size: .92rem; color: var(--muted); }

        /* Fin de page */
        .end { text-align: center; }
        .end p { max-width: 520px; margin: 14px auto 28px; font-size: 1.06rem; color: var(--muted); }
        footer { padding: 28px 0; border-top: 1px solid var(--line); font-size: .92rem; color: var(--muted); }
        footer .wrap { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; }
        footer img { display: block; width: auto; height: 42px; }

        @media (max-width: 900px) {
            section, .hero { padding: 64px 0; }
            .nav nav { display: none; }
            .hero-grid, .mobile-grid, .guides, .steps { grid-template-columns: 1fr; }
            .hero-grid { gap: 44px; }
            .mobile-grid img { max-width: 560px; margin: 0 auto; }
        }
        @media (max-width: 480px) {
            .wrap { padding: 0 18px; }
            .nav img { height: 42px; }
            .nav .btn { padding: 8px 16px; }
            .actions .btn, .mobile-copy .btn { width: 100%; }
            .guide { padding: 24px 20px; }
        }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
    </style>
</head>
<body>

    <header>
        <div class="wrap nav">
            <a href="#accueil"><img src="{{ asset('presencia.png') }}" alt="Presencia" width="150" height="50"></a>
            <nav aria-label="Navigation principale">
                <a href="#fonctionnalites">Fonctionnalités</a>
                <a href="#fonctionnement">Comment ça marche</a>
                <a href="#mobile">Application mobile</a>
            </nav>
            <a href="{{ route('login') }}" class="btn btn-brand">Se connecter</a>
        </div>
    </header>

    <main>
        <div class="hero" id="accueil">
            <div class="wrap hero-grid">
                <div>
                    <h1>Sachez <em>qui est présent</em>, sans courir après les feuilles de pointage.</h1>
                    <p>Presencia Entreprise relie vos pointeuses biométriques à vos plannings, congés et rapports. Vos équipes pointent, vous suivez tout au même endroit.</p>
                    <div class="actions">
                        <a href="#mobile" class="btn btn-green"><i class="bi bi-phone" aria-hidden="true"></i> Installer l'app mobile</a>
                        <a href="#fonctionnalites" class="btn btn-line">Voir les fonctionnalités</a>
                    </div>
                </div>
                <div class="board">
                    <h2>Pointages du jour <small>Exemple</small></h2>
                    <ul>
                        <li><time>07:48</time><div>Rachidi Bello<small>Logistique</small></div><span class="tag">Présent</span></li>
                        <li><time>07:56</time><div>Aïcha Dossou<small>Comptabilité</small></div><span class="tag">Présent</span></li>
                        <li><time>08:19</time><div>Koffi Mensah<small>Commercial</small></div><span class="tag late">Retard</span></li>
                        <li><time>—</time><div>Grâce Hounsou<small>Accueil</small></div><span class="tag off">Congé</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <section id="fonctionnalites">
            <div class="wrap">
                <div class="head">
                    <h2>Tout le suivi du temps de travail, dans un seul outil</h2>
                    <p>De l'arrivée au bureau jusqu'au rapport de fin de mois.</p>
                </div>
                <div class="features">
                    <div><i class="bi bi-fingerprint" aria-hidden="true"></i><h3>Pointage biométrique</h3><p>Les arrivées et départs enregistrés par vos pointeuses remontent dans l'application.</p></div>
                    <div><i class="bi bi-calendar-week" aria-hidden="true"></i><h3>Horaires et plannings</h3><p>Horaires fixes ou rotatifs, affectés à chaque employé et visibles sur un calendrier.</p></div>
                    <div><i class="bi bi-calendar-check" aria-hidden="true"></i><h3>Congés et absences</h3><p>Congés par type, permissions, missions et jours fériés, suivis au même endroit.</p></div>
                    <div><i class="bi bi-clock-history" aria-hidden="true"></i><h3>Retards</h3><p>Les retards sont calculés d'après l'horaire prévu et listés par employé.</p></div>
                    <div><i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i><h3>Rapports</h3><p>Rapport mensuel, assiduité et tableau de suivi de la ponctualité, à exporter en PDF.</p></div>
                    <div><i class="bi bi-diagram-3" aria-hidden="true"></i><h3>Départements et zones</h3><p>Organisez vos employés par service et par site, avec leurs appareils de pointage.</p></div>
                    <div><i class="bi bi-bell" aria-hidden="true"></i><h3>Envois automatiques</h3><p>Programmez des envois par e-mail, chaque jour, chaque semaine ou chaque mois.</p></div>
                    <div><i class="bi bi-person-lock" aria-hidden="true"></i><h3>Accès par utilisateur</h3><p>Ouvrez des comptes à vos responsables et choisissez les menus qu'ils peuvent voir.</p></div>
                </div>
            </div>
        </section>

        <section id="fonctionnement" class="how">
            <div class="wrap">
                <div class="head"><h2>Comment ça marche</h2></div>
                <ol class="steps">
                    <li><h3>Organisez</h3><p>Vos employés, départements et pointeuses sont réunis dans votre espace.</p></li>
                    <li><h3>Planifiez</h3><p>Attribuez les horaires, puis enregistrez les congés, missions et jours fériés.</p></li>
                    <li><h3>Suivez</h3><p>Consultez les présences du jour et exportez vos rapports quand vous en avez besoin.</p></li>
                </ol>
            </div>
        </section>

        <section id="mobile" class="mobile">
            <div class="wrap">
                <div class="mobile-grid">
                    <div class="mobile-copy">
                        <h2>Presencia dans votre poche</h2>
                        <p>Retrouvez votre espace sur votre téléphone, avec le même compte que sur ordinateur.</p>
                        <ul class="checks">
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Présents, absents et retards du jour en un coup d'œil</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Pointages, congés et permissions à portée de pouce</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Un affichage pensé pour le téléphone, en mode clair ou sombre</li>
                        </ul>
                        <a href="{{ asset('downloads/Presencia-Entreprise.apk') }}" class="btn btn-green" download><i class="bi bi-android2" aria-hidden="true"></i> Télécharger pour Android</a>
                        <p class="meta">Fichier APK de moins de 1 Mo, pour Android 7 ou plus récent. Sur iPhone, suivez les étapes ci-dessous.</p>
                    </div>
                    <img src="{{ asset('images/app-mobile.webp') }}" width="1150" height="1080" loading="lazy" alt="Deux téléphones affichant l'application Presencia : la liste des pointages et le tableau de bord des présences.">
                </div>

                <div class="guides">
                    <div class="guide">
                        <h3><i class="bi bi-android2" aria-hidden="true"></i> Installer sur Android</h3>
                        <ol>
                            <li>Depuis votre téléphone, <a href="{{ asset('downloads/Presencia-Entreprise.apk') }}" download>téléchargez l'application</a>.</li>
                            <li>Ouvrez le fichier <b>Presencia-Entreprise.apk</b> depuis la notification ou le dossier Téléchargements.</li>
                            <li>Si Android le demande, autorisez l'installation depuis cette source, puis touchez <b>Installer</b>.</li>
                            <li>Ouvrez <b>Presencia Entreprise</b> et connectez-vous avec votre compte habituel.</li>
                        </ol>
                        <p class="note">Android affiche cette demande pour toute application installée hors du Play Store. Une connexion Internet est nécessaire pour utiliser l'app.</p>
                    </div>
                    <div class="guide">
                        <h3><i class="bi bi-apple" aria-hidden="true"></i> Installer sur iPhone</h3>
                        <ol>
                            <li>Ouvrez <a href="{{ route('login') }}">la page de connexion</a> dans <b>Safari</b>.</li>
                            <li>Touchez le bouton <b>Partager</b> <i class="bi bi-box-arrow-up" aria-hidden="true"></i>.</li>
                            <li>Choisissez <b>Sur l'écran d'accueil</b>, puis <b>Ajouter</b>.</li>
                            <li>Ouvrez Presencia depuis sa nouvelle icône et connectez-vous.</li>
                        </ol>
                        <p class="note">Il n'y a rien à télécharger : l'app s'ajoute directement depuis Safari.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="end">
            <div class="wrap">
                <h2>Votre espace vous attend</h2>
                <p>Connectez-vous pour consulter les présences de vos équipes.</p>
                <a href="{{ route('login') }}" class="btn btn-brand">Se connecter</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <img src="{{ asset('presencia.png') }}" alt="Presencia" width="126" height="42" loading="lazy">
            <span>© {{ date('Y') }} Presencia Entreprise</span>
        </div>
    </footer>
</body>
</html>
