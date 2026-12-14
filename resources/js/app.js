import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

const THEME_STORAGE_KEY = 'parkeer-theme';

function getParkeerTheme() {
    return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
}

function setParkeerTheme(theme) {
    const resolved = theme === 'dark' ? 'dark' : 'light';
    const root = document.documentElement;

    if (resolved === 'dark') {
        root.classList.add('dark');
        root.style.colorScheme = 'dark';
    } else {
        root.classList.remove('dark');
        root.style.colorScheme = 'light';
    }

    try {
        localStorage.setItem(THEME_STORAGE_KEY, resolved);
    } catch (_) {
        // Storage unavailable
    }

    if (window.Alpine && window.Alpine.store('theme')) {
        window.Alpine.store('theme').isDark = resolved === 'dark';
    }

    window.dispatchEvent(
        new CustomEvent('theme-changed', {
            detail: {
                theme: resolved,
                isDark: resolved === 'dark',
            },
        })
    );

    return resolved;
}

function toggleParkeerTheme() {
    return setParkeerTheme(getParkeerTheme() === 'dark' ? 'light' : 'dark');
}

function formatRupiah(value) {
    const num = Number(value);
    if (!Number.isFinite(num)) {
        return 'Rp 0';
    }
    const sign = num < 0 ? '-' : '';
    const formatted = Math.round(Math.abs(num)).toLocaleString('id-ID');
    return `${sign}Rp ${formatted}`;
}

// Standard Code 39 encoding table: 9 elements (bar, space, bar, space, bar, space, bar, space, bar)
// 'w' = wide (3x), 'n' = narrow (1x)
const CODE39_MAP = {
    '0': 'nnnwwnwnn',
    '1': 'wnnwnnnnw',
    '2': 'nnwwnnnnw',
    '3': 'wnwwnnnnn',
    '4': 'nnnwwnnnw',
    '5': 'wnnwwnnnn',
    '6': 'nnwwwnnnn',
    '7': 'nnnwnnwnw',
    '8': 'wnnwnnwnn',
    '9': 'nnwwnnwnn',
    A: 'wnnnnwnnw',
    B: 'nnwnnwnnw',
    C: 'wnwnnwnnn',
    D: 'nnnnwwnnw',
    E: 'wnnnwwnnn',
    F: 'nnwnwwnnn',
    G: 'nnnnnwwnw',
    H: 'wnnnnwwnn',
    I: 'nnwnnwwnn',
    J: 'nnnnwwwnn',
    K: 'wnnnnnnww',
    L: 'nnwnnnnww',
    M: 'wnwnnnnwn',
    N: 'nnnnwnnww',
    O: 'wnnnwnnwn',
    P: 'nnwnwnnwn',
    Q: 'nnnnnnwww',
    R: 'wnnnnnwwn',
    S: 'nnwnnnwwn',
    T: 'nnnnwnwwn',
    U: 'wwnnnnnnw',
    V: 'nwwnnnnnw',
    W: 'wwwnnnnnn',
    X: 'nwnnwnnnw',
    Y: 'wwnnwnnnn',
    Z: 'nwwnwnnnn',
    '-': 'nwnnnnwnw',
    '.': 'wwnnnnwnn',
    ' ': 'nwwnnnwnn',
    '$': 'nwnwnwnnn',
    '/': 'nwnwnnnwn',
    '+': 'nwnnnwnwn',
    '%': 'nnnwnwnwn',
    '*': 'nwnnwnwnn',
};

function renderBarcodeSvg(code, options = {}) {
    const raw = String(code ?? '')
        .toUpperCase()
        .replace(/[^0-9A-Z\-. $/+%]/g, '');
    const payload = raw.length > 0 ? raw : 'PARKEER';
    const encoded = `*${payload}*`;

    const narrow = Number(options.narrow) > 0 ? Number(options.narrow) : 2;
    const wide = Number(options.wide) > 0 ? Number(options.wide) : narrow * 3;
    const height = Number(options.height) > 0 ? Number(options.height) : 48;
    const barColor = options.color || '#0F172A';
    const quietZone = narrow * 6;

    const rects = [];
    let x = quietZone;

    for (let i = 0; i < encoded.length; i += 1) {
        const pattern = CODE39_MAP[encoded[i]] || CODE39_MAP['-'];
        for (let j = 0; j < pattern.length; j += 1) {
            const width = pattern[j] === 'w' ? wide : narrow;
            const isBar = j % 2 === 0;
            if (isBar) {
                rects.push(`<rect x="${x}" y="0" width="${width}" height="${height}" fill="${barColor}"/>`);
            }
            x += width;
        }
        if (i < encoded.length - 1) {
            x += narrow;
        }
    }

    const totalWidth = x + quietZone;
    const safeLabel = payload.replace(/[<>&"']/g, '');

    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${totalWidth} ${height}" width="100%" height="${height}" preserveAspectRatio="xMidYMid meet" role="img" aria-label="Barcode ${safeLabel}" class="block mx-auto select-none">${rects.join('')}</svg>`;
}

window.Alpine = Alpine;
window.Chart = Chart;
window.getParkeerTheme = getParkeerTheme;
window.setParkeerTheme = setParkeerTheme;
window.toggleParkeerTheme = toggleParkeerTheme;
window.formatRupiah = formatRupiah;
window.renderBarcodeSvg = renderBarcodeSvg;

Alpine.store('theme', {
    isDark: getParkeerTheme() === 'dark',
    toggle() {
        const next = toggleParkeerTheme();
        this.isDark = next === 'dark';
    },
    set(mode) {
        const next = setParkeerTheme(mode);
        this.isDark = next === 'dark';
    },
});

Alpine.start();
