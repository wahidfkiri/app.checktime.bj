/* Presencia – comportement de l'application mobile (PWA). Commun aux apps Entreprise, École et Hôpital. */
(function () {
    'use strict';

    const root = document.documentElement;
    const store = {
        get(key) { try { return localStorage.getItem(key); } catch (e) { return null; } },
        set(key, value) { try { localStorage.setItem(key, value); } catch (e) { /* stockage indisponible */ } },
    };

    /* ---------- Preloader ---------- */
    const hideSplash = () => root.classList.remove('pwa-loading');
    if (document.readyState === 'complete') hideSplash();
    else window.addEventListener('load', hideSplash);

    /* ---------- Barre de progression ---------- */
    const bar = document.createElement('div');
    bar.className = 'pwa-progress';
    document.body.append(bar);

    let navigating = false, navigationTimer, pending = 0, pendingTimer;
    const refreshBar = (busy) => bar.classList.toggle('on', navigating || busy);

    function startNavigation() {
        navigating = true;
        refreshBar(false);
        // Un téléchargement ne change pas de page : on ne laisse pas la barre tourner.
        clearTimeout(navigationTimer);
        navigationTimer = setTimeout(stopNavigation, 12000);
    }
    function stopNavigation() { navigating = false; refreshBar(pending > 0); }
    window.addEventListener('pageshow', stopNavigation);

    window.addEventListener('click', (event) => {
        const link = event.target.closest && event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button || event.ctrlKey || event.metaKey || event.shiftKey) return;
        if ((link.target && link.target !== '_self') || link.hasAttribute('download')) return;
        const url = new URL(link.href, location.href);
        const samePage = url.pathname === location.pathname && url.search === location.search;
        if (url.origin !== location.origin || (samePage && url.hash) || /export|download|pdf|excel/i.test(url.pathname)) return;
        startNavigation();
    });
    window.addEventListener('submit', (event) => {
        if (!event.defaultPrevented && !/export|download|pdf|excel/i.test(event.target.action)) startNavigation();
    });

    // Requêtes AJAX : la barre n'apparaît que si l'attente dépasse 300 ms.
    const send = XMLHttpRequest.prototype.send;
    XMLHttpRequest.prototype.send = function () {
        if (pending++ === 0) pendingTimer = setTimeout(() => refreshBar(true), 300);
        this.addEventListener('loadend', () => {
            if (--pending === 0) { clearTimeout(pendingTimer); refreshBar(false); }
            if (this.status === 419) reloadExpiredPage();
        }, { once: true });
        return send.apply(this, arguments);
    };

    // 419 : session expirée (app rouverte après une longue pause). On recharge la
    // page pour repartir sur une session valide, une seule fois par minute.
    function reloadExpiredPage() {
        try {
            const last = Number(sessionStorage.getItem('pwa-expired') || 0);
            if (Date.now() - last < 60000) return;
            sessionStorage.setItem('pwa-expired', String(Date.now()));
        } catch (e) { return; }
        location.reload();
    }

    /* ---------- Menu ---------- */
    const menuButton = document.querySelector('[data-open-menu]');
    const burger = document.querySelector('.burger-btn');
    if (menuButton) {
        if (burger) menuButton.addEventListener('click', () => burger.click());
        else menuButton.hidden = true;
    }

    /* ---------- Tableaux en cartes sur téléphone ---------- */
    // (?!\p{L}) et non \b : \b ne reconnaît pas la fin d'un mot terminé par « é ».
    const TITLES = [
        /^(nom complet|employée?s?|enseignante?s?|nom|raison sociale)(?!\p{L})/iu,
        /^(jour|période)(?!\p{L})/iu,
        /^(classe|matière|client|école|appareil|alias|utilisateur|libellé|titre|type)(?!\p{L})/iu,
    ];
    const HIDDEN = /^(id|#|n°)$/i;

    /** Colonnes d'un tableau simple, ou null s'il doit garder sa forme (calendrier, tableau croisé…). */
    function readColumns(table) {
        if (table.matches('.calendar-table, .suivi-table, [data-no-cards]')) return null;
        const head = table.tHead;
        if (!head || head.rows.length !== 1 || head.rows[0].cells.length < 4) return null;
        const cells = [...head.rows[0].cells];
        if (cells.some((cell) => cell.colSpan > 1 || cell.rowSpan > 1)) return null;
        const labels = cells.map((cell) => cell.textContent.replace(/\s+/g, ' ').trim());
        const title = TITLES.map((regex) => labels.findIndex((label) => regex.test(label))).find((index) => index >= 0);
        // Sans colonne reconnue, la première sert de titre et garde son libellé.
        if (title === undefined) return { labels, title: labels.findIndex((label) => label && !HIDDEN.test(label)), labeled: true };
        return { labels, title };
    }

    function markRow(row, columns) {
        const cells = [...row.cells];
        if (cells.length !== columns.labels.length) {
            cells.forEach((cell) => cell.classList.add('m-full'));
            return;
        }
        let hasStatus = false;
        cells.forEach((cell, index) => {
            const label = columns.labels[index];
            cell.dataset.label = label;
            if (index === columns.title) {
                cell.classList.add('m-title');
                cell.classList.toggle('m-labeled', !!columns.labeled);
                return;
            }
            if (label.length > 15) cell.classList.add('m-long');
            if (/^(actions?)?$/i.test(label)) return cell.classList.add('m-actions');
            if (HIDDEN.test(label)) return cell.classList.add('m-hide');
            if (/^(statut|état)$/i.test(label) && cell.textContent.trim().length <= 16) {
                hasStatus = true;
                cell.classList.add('m-status');
            }
        });
        if (hasStatus && cells[columns.title]) cells[columns.title].classList.add('m-has-status');
    }

    function prepareTables() {
        document.querySelectorAll('#main table.table, .app-content table.table').forEach((table) => {
            const columns = readColumns(table);
            table.classList.toggle('m-cards', !!columns);
            if (!columns) return;
            [...table.tBodies].forEach((body) => [...body.rows].forEach((row) => {
                if (row.dataset.cards || row.classList.contains('child')) return;
                row.dataset.cards = '1';
                markRow(row, columns);
            }));
        });
    }

    /* ---------- Filtres repliables sur téléphone ---------- */
    // Sur les listes, les filtres occupent tout l'écran avant le contenu : ils sont
    // repliés derrière un bouton. Les rapports, où la période est à choisir, sont exclus.
    function prepareFilters() {
        if (/rapport|report|calcul/.test(location.pathname) || !document.querySelector('#main table.table')) return;
        const CONTROLS = 'select, input:not([type=hidden]):not([type=checkbox]):not([type=radio])';

        document.querySelectorAll('#main .row').forEach((row) => {
            const form = row.closest('form');
            if (row.closest('.modal, table, .dataTables_wrapper') || (form && form.method === 'post')) return;
            const columns = [...row.children].filter((column) => column.querySelector(CONTROLS) && !column.querySelector('.row, table, .modal'));
            if (columns.length < 2) return;

            columns.forEach((column) => column.classList.add('m-filter'));
            const controls = columns.flatMap((column) => [...column.querySelectorAll(CONTROLS)]);
            const initial = controls.map((control) => control.value);

            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'm-filter-toggle';
            toggle.setAttribute('aria-expanded', 'false');
            toggle.innerHTML = '<i class="bi bi-sliders" aria-hidden="true"></i><span>Filtres</span><i class="bi bi-chevron-down" aria-hidden="true"></i>';
            toggle.addEventListener('click', () => {
                const open = row.classList.toggle('m-filters-open');
                toggle.setAttribute('aria-expanded', String(open));
                // Filtres modifiés : le nombre reste visible une fois le panneau replié.
                const changed = controls.filter((control, index) => control.value !== initial[index]).length;
                toggle.querySelector('span').textContent = changed ? `Filtres (${changed})` : 'Filtres';
            });
            row.before(toggle);
        });
    }

    const main = document.getElementById('main') || document.querySelector('.app-content');
    if (main) {
        prepareFilters();
        prepareTables();
        let scheduled = false;
        new MutationObserver(() => {
            if (scheduled) return;
            scheduled = true;
            requestAnimationFrame(() => { scheduled = false; prepareTables(); });
        }).observe(main, { childList: true, subtree: true });
    }

    /* ---------- État du réseau ---------- */
    const network = document.createElement('div');
    network.className = 'pwa-notice';
    network.setAttribute('role', 'status');
    network.innerHTML = '<p>Pas de connexion Internet. Les données affichées peuvent ne pas être à jour.</p>';
    network.hidden = navigator.onLine;
    document.body.append(network);
    window.addEventListener('offline', () => { network.hidden = false; });
    window.addEventListener('online', () => { network.hidden = true; });

    /* ---------- Proposition d'installation ---------- */
    window.addEventListener('beforeinstallprompt', (event) => {
        if (!window.matchMedia('(max-width: 1199.98px)').matches) return;
        event.preventDefault();
        // Uniquement à la connexion et à l'accueil, pour ne pas gêner le travail.
        if (!/^\/(login|dashboard)?$/.test(location.pathname)) return;
        if (Date.now() < Number(store.get('pwa-install-later') || 0) || document.querySelector('.pwa-install')) return;

        const banner = document.createElement('div');
        banner.className = 'pwa-notice pwa-install';
        banner.innerHTML = '<img src="/pwa/icons/icon-192.png" alt="" width="40" height="40">'
            + '<p><b>Installer l’application</b></p>'
            + '<button type="button" class="quiet">Plus tard</button><button type="button">Installer</button>';
        const [later, install] = banner.querySelectorAll('button');
        const snooze = () => { store.set('pwa-install-later', String(Date.now() + 14 * 86400000)); banner.remove(); };
        later.addEventListener('click', snooze);
        install.addEventListener('click', async () => {
            event.prompt();
            const { outcome } = await event.userChoice;
            if (outcome === 'accepted') banner.remove(); else snooze();
        });
        document.body.append(banner);
    });

    /* ---------- Service worker ---------- */
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
    }
})();
