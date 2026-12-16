const menuToggle = document.querySelector('[data-menu-toggle]');
const navigation = document.querySelector('#primary-navigation');

if (menuToggle && navigation) {
    const setMenuOpen = (isOpen) => {
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
    };

    menuToggle.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            setMenuOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            if (menuToggle.getAttribute('aria-expanded') === 'true') {
                setMenuOpen(false);
                menuToggle.focus();
            }
        }
    });

    document.addEventListener('click', (event) => {
        if (!navigation.contains(event.target) && !menuToggle.contains(event.target)) {
            setMenuOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) {
            setMenuOpen(false);
        }
    });
}

const mapContainer = document.querySelector('[data-map-container]');

if (mapContainer) {
    const loadMap = () => {
        const source = mapContainer.dataset.mapSrc;

        if (!source) {
            return;
        }

        const map = document.createElement('iframe');
        map.className = 'h-[400px] w-full rounded-lg border-0 max-[640px]:h-[280px]';
        map.src = source;
        map.title = 'Peta lokasi Desa Singajaya';
        map.loading = 'lazy';
        map.referrerPolicy = 'no-referrer-when-downgrade';
        map.allowFullscreen = true;

        mapContainer.replaceChildren(map);
    };

    if (document.readyState === 'complete') {
        window.setTimeout(loadMap, 300);
    } else {
        window.addEventListener('load', () => window.setTimeout(loadMap, 300), { once: true });
    }
}
