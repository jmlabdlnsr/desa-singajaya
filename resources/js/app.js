import './bootstrap';

const siteHeader = document.querySelector('.site-header');
const menuToggle = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#primary-navigation');
const dropdowns = navigation ? [...navigation.querySelectorAll('.nav-dropdown')] : [];

const setDropdownOpen = (dropdown, isOpen) => {
    const toggle = dropdown.querySelector('.nav-dropdown-toggle');
    const submenu = dropdown.querySelector('.nav-dropdown-menu');

    toggle.setAttribute('aria-expanded', String(isOpen));
    submenu.hidden = !isOpen;
};

const closeDropdowns = () => {
    dropdowns.forEach((dropdown) => setDropdownOpen(dropdown, false));
};

if (siteHeader) {
    const updateHeaderStyle = () => {
        siteHeader.classList.toggle('is-scrolled', window.scrollY > 40);
    };

    updateHeaderStyle();
    window.addEventListener('scroll', updateHeaderStyle, { passive: true });
}

if (menuToggle && navigation) {
    const setMenuOpen = (isOpen) => {
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
        navigation.classList.toggle('is-open', isOpen);
    };

    menuToggle.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    navigation.addEventListener('click', (event) => {
        const toggle = event.target.closest('.nav-dropdown-toggle');

        if (toggle) {
            const dropdown = toggle.closest('.nav-dropdown');
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            const isHovering = window.matchMedia('(hover: hover)').matches
                && dropdown.matches(':hover');

            if (isOpen && isHovering) {
                return;
            }

            closeDropdowns();
            setDropdownOpen(dropdown, !isOpen);
            return;
        }

        if (event.target.closest('a')) {
            closeDropdowns();
            setMenuOpen(false);
        }
    });

    dropdowns.forEach((dropdown) => {
        dropdown.addEventListener('pointerenter', (event) => {
            if (event.pointerType === 'mouse') {
                closeDropdowns();
                setDropdownOpen(dropdown, true);
            }
        });

        dropdown.addEventListener('pointerleave', (event) => {
            if (event.pointerType === 'mouse' && !dropdown.contains(document.activeElement)) {
                setDropdownOpen(dropdown, false);
            }
        });

        dropdown.addEventListener('focusout', (event) => {
            if (!dropdown.contains(event.relatedTarget)) {
                setDropdownOpen(dropdown, false);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            const openDropdown = dropdowns.find((dropdown) => (
                dropdown.querySelector('.nav-dropdown-toggle').getAttribute('aria-expanded') === 'true'
            ));

            if (openDropdown) {
                setDropdownOpen(openDropdown, false);
                openDropdown.querySelector('.nav-dropdown-toggle').focus();
            } else if (menuToggle.getAttribute('aria-expanded') === 'true') {
                setMenuOpen(false);
                menuToggle.focus();
            }
        }
    });

    document.addEventListener('click', (event) => {
        if (!navigation.contains(event.target) && !menuToggle.contains(event.target)) {
            closeDropdowns();
            setMenuOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) {
            setMenuOpen(false);
        }

        closeDropdowns();
    });
}
