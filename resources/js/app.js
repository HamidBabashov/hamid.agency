import Alpine from 'alpinejs';

// Qaranlıq rejim: localStorage-da yadda saxlanılır
Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try {
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        } catch (e) {
            /* storage əlçatan deyil */
        }
    },
});

// Hosting qiymət cədvəli üçün aylıq/illik keçid
Alpine.data('pricing', () => ({
    yearly: false,
}));

// Domen axtarışı
Alpine.data('domainSearch', (endpoint, initial = '') => ({
    query: initial,
    loading: false,
    results: [],
    error: '',
    async search() {
        this.error = '';
        const q = this.query.trim();
        if (!q) return;
        this.loading = true;
        this.results = [];
        try {
            const res = await fetch(endpoint + '?domain=' + encodeURIComponent(q), {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json();
            if (!res.ok) {
                this.error = data.message || (data.errors && Object.values(data.errors)[0][0]) || '';
            } else {
                this.results = data.results;
            }
        } catch (e) {
            this.error = document.documentElement.dataset.errorGeneric || 'Error';
        } finally {
            this.loading = false;
        }
    },
}));

// Trafik sifarişi: canlı qiymət hesablayıcısı.
// Düstur app/Services/TrafficPricing.php ilə eynidir; yekun qiyməti server hesablayır.
Alpine.data('trafficOrder', (cfg, initial, labels) => ({
    cfg,
    labels,
    source: initial.source,
    device: initial.device,
    countries: initial.countries,
    visits: initial.visits,
    duration: initial.duration,
    countryQuery: '',
    sending: false,

    get price() {
        const base = Number(this.cfg.sources[this.source] || 0);
        const deviceFactor = Number(this.cfg.devices[this.device] || 1);
        const tierFactor = this.countries.length
            ? Math.max(...this.countries.map((c) => Number(this.cfg.tiers[this.cfg.countries[c] || 'worldwide'] || 1)))
            : 1;
        const visits = Number(this.visits) || 0;
        const rate = this.round(base * deviceFactor * tierFactor);
        const subtotal = this.round((rate * visits) / 1000);
        let discount = 0;
        Object.entries(this.cfg.discounts).forEach(([threshold, percent]) => {
            if (visits >= Number(threshold)) discount = Math.max(discount, Number(percent));
        });
        const total = this.round((subtotal * (100 - discount)) / 100);
        return { rate, subtotal, discount, total };
    },
    get perDay() {
        return Math.round((Number(this.visits) || 0) / (Number(this.duration) || 1));
    },

    round(n) {
        return Math.round(n * 100) / 100;
    },
    // Serverdəki money() / number_format ilə eyni: "50 000", "585.00 ₼"
    fmt(n) {
        return String(Math.round(Number(n) || 0)).replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    },
    money(n) {
        const [int, dec] = (Number(n) || 0).toFixed(2).split('.');
        return this.fmt(int) + '.' + dec + ' ' + this.cfg.currency;
    },
    clampVisits() {
        const { min, max, step } = this.cfg.visits;
        const v = Math.round((Number(this.visits) || min) / step) * step;
        this.visits = Math.min(max, Math.max(min, v));
    },
    matchesCountry(code, name) {
        const q = this.countryQuery.trim().toLocaleLowerCase();
        return !q || name.toLocaleLowerCase().includes(q) || code.toLowerCase().includes(q);
    },
    // "Bütün dünya" digər ölkələrlə birlikdə seçilə bilməz
    normalizeCountries(changed) {
        if (changed === 'WW' && this.countries.includes('WW')) {
            this.countries = ['WW'];
        } else if (changed !== 'WW') {
            this.countries = this.countries.filter((c) => c !== 'WW');
        }
    },
}));

// Scroll zamanı görünmə: [data-reveal] elementləri ekrana girəndə .is-visible alır
function initReveal() {
    window.__revealReady = true;
    const items = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.08 },
    );
    items.forEach((el) => observer.observe(el));
}
document.addEventListener('DOMContentLoaded', initReveal);

// Header: səhifə aşağı sürüşdürüləndə kölgə
Alpine.data('siteHeader', () => ({
    open: false,
    scrolled: false,
    init() {
        const update = () => (this.scrolled = window.scrollY > 12);
        update();
        window.addEventListener('scroll', update, { passive: true });
    },
}));

window.Alpine = Alpine;
Alpine.start();
