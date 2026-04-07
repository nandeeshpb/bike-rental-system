/* ============================================================
   RideX - Main JavaScript (Production Grade)
   ============================================================ */

const SITE_URL = window.location.origin + '/bikerental';

document.addEventListener('DOMContentLoaded', function() {
    initPreloader();
    initDarkMode();
    initNavbar();
    initMobileMenu();
    initUserMenu();
    initScrollAnimations();
    initScrollToTop();
    initBikeFilters();
    initBookingCalculator();
    initFlatpickr();
});

/* ============================================================
   Preloader
   ============================================================ */
function initPreloader() {
    const preloader = document.getElementById('preloader');
    if (preloader) {
        setTimeout(() => preloader.classList.add('hidden'), 1000);
    }
}

/* ============================================================
   Dark Mode
   ============================================================ */
function initDarkMode() {
    const toggle = document.getElementById('themeToggle');
    const saved = localStorage.getItem('ridex-theme');
    if (saved) document.documentElement.setAttribute('data-theme', saved);
    
    if (toggle) {
        toggle.addEventListener('click', function() {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('ridex-theme', next);
        });
    }
}

/* ============================================================
   Navbar
   ============================================================ */
function initNavbar() {
    const nav = document.getElementById('mainNav');
    if (!nav) return;
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 50);
    });
}

/* ============================================================
   Mobile Menu
   ============================================================ */
function initMobileMenu() {
    const btn = document.getElementById('mobileMenuBtn');
    const links = document.getElementById('navLinks');
    if (btn && links) {
        btn.addEventListener('click', () => {
            btn.classList.toggle('active');
            links.classList.toggle('active');
        });
        links.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => { btn.classList.remove('active'); links.classList.remove('active'); });
        });
    }
}

/* ============================================================
   User Dropdown Menu
   ============================================================ */
function initUserMenu() {
    const btn = document.getElementById('userMenuBtn');
    const dropdown = document.getElementById('userDropdown');
    if (btn && dropdown) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });
        document.addEventListener('click', () => dropdown.classList.remove('show'));
    }
}

/* ============================================================
   Scroll Animations
   ============================================================ */
function initScrollAnimations() {
    const els = document.querySelectorAll('.animate-on-scroll');
    if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        els.forEach(el => obs.observe(el));
    } else {
        els.forEach(el => el.classList.add('visible'));
    }
}

/* ============================================================
   Scroll to Top
   ============================================================ */
function initScrollToTop() {
    const btn = document.getElementById('scrollTopBtn');
    if (!btn) return;
    window.addEventListener('scroll', () => btn.classList.toggle('visible', window.scrollY > 300));
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

/* ============================================================
   Bike Filters & Search
   ============================================================ */
function initBikeFilters() {
    const search = document.getElementById('bikeSearch');
    const catFilter = document.getElementById('categoryFilter');
    const priceFilter = document.getElementById('priceFilter');
    const cards = document.querySelectorAll('.bike-card');
    const noResults = document.querySelector('.no-results');
    
    if (!search && !catFilter) return;
    
    function filter() {
        const term = search ? search.value.toLowerCase().trim() : '';
        const cat = catFilter ? catFilter.value : 'all';
        const price = priceFilter ? priceFilter.value : 'all';
        let visible = 0;
        
        cards.forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const cardCat = card.dataset.category || '';
            const p = parseFloat(card.dataset.price) || 0;
            
            let matchSearch = !term || name.includes(term);
            let matchCat = cat === 'all' || cardCat === cat;
            let matchPrice = true;
            
            if (price !== 'all') {
                const [min, max] = price.split('-').map(v => v.replace('+', ''));
                matchPrice = p >= parseFloat(min) && (price.includes('+') || p <= parseFloat(max || Infinity));
            }
            
            if (matchSearch && matchCat && matchPrice) {
                card.style.display = '';
                card.style.animation = 'fadeInUp 0.4s ease-out';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });
        
        if (noResults) noResults.style.display = visible === 0 ? 'block' : 'none';
    }
    
    if (search) search.addEventListener('input', debounce(filter, 300));
    if (catFilter) catFilter.addEventListener('change', filter);
    if (priceFilter) priceFilter.addEventListener('change', filter);
}

/* ============================================================
   Booking Price Calculator
   ============================================================ */
function initBookingCalculator() {
    const form = document.getElementById('bookingForm');
    if (!form) return;
    
    const startInput = document.getElementById('bookingDate');
    const endInput = document.getElementById('returnDate');
    const pricePerDay = parseFloat(document.getElementById('pricePerDay')?.value) || 0;
    
    function calculate() {
        if (!startInput || !endInput) return;
        const start = new Date(startInput.value);
        const end = new Date(endInput.value);
        
        if (isNaN(start.getTime()) || isNaN(end.getTime())) {
            updateDisplay(0, 0);
            return;
        }
        
        let days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        if (days < 1) days = 1;
        const total = (days * pricePerDay).toFixed(2);
        updateDisplay(days, total);
    }
    
    function updateDisplay(days, total) {
        const el = (id) => document.getElementById(id);
        if (el('totalDays')) el('totalDays').textContent = days;
        if (el('totalPrice')) el('totalPrice').textContent = '$' + total;
        if (el('totalPriceInput')) el('totalPriceInput').value = total;
        if (el('totalDaysInput')) el('totalDaysInput').value = days;
    }
    
    if (startInput) {
        startInput.addEventListener('change', () => {
            if (startInput.value && endInput) {
                const next = new Date(startInput.value);
                next.setDate(next.getDate() + 1);
                endInput.setAttribute('min', next.toISOString().split('T')[0]);
            }
            calculate();
        });
    }
    if (endInput) endInput.addEventListener('change', calculate);
}

/* ============================================================
   Flatpickr Date Picker
   ============================================================ */
function initFlatpickr() {
    if (typeof flatpickr === 'undefined') return;
    
    const today = new Date().toISOString().split('T')[0];
    
    flatpickr('#bookingDate', {
        minDate: today,
        dateFormat: 'Y-m-d',
        theme: document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light',
        onChange: function() {
            const endPicker = document.getElementById('returnDate');
            if (endPicker && endPicker._flatpickr) {
                endPicker._flatpickr.clear();
            }
        }
    });
    
    flatpickr('#returnDate', {
        minDate: today,
        dateFormat: 'Y-m-d',
        theme: document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light'
    });
    
    // Dashboard date filters
    document.querySelectorAll('.date-filter').forEach(el => {
        flatpickr(el, { dateFormat: 'Y-m-d', theme: document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light' });
    });
}

/* ============================================================
   Toast Notifications
   ============================================================ */
function showToast(message, type) {
    type = type || 'info';
    const container = document.getElementById('toastContainer');
    if (!container) return;
    
    const icons = { success: '\u2714', error: '\u2718', warning: '\u26A0', info: '\u2139' };
    
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = '<span>' + icons[type] + '</span><span>' + message + '</span>';
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('removing');
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

/* ============================================================
   Wishlist Toggle (AJAX)
   ============================================================ */
function toggleWishlist(bikeId, btn) {
    fetch(SITE_URL + '/api/toggle_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ bike_id: bikeId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.classList.toggle('active');
            showToast(data.message, 'success');
            // Update badge count
            const badge = document.querySelector('.badge-count');
            if (badge) {
                let count = parseInt(badge.textContent) || 0;
                count = data.action === 'added' ? count + 1 : count - 1;
                if (count > 0) {
                    badge.textContent = count;
                    badge.style.display = '';
                } else {
                    badge.style.display = 'none';
                }
            }
        } else {
            showToast(data.message || 'Please login first', 'warning');
        }
    })
    .catch(() => showToast('Something went wrong', 'error'));
}

/* ============================================================
   Modal Helpers
   ============================================================ */
function showModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('active');
}
function hideModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('active');
}

// Close modals on overlay click
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('active');
    }
});

/* ============================================================
   Utility: Debounce
   ============================================================ */
function debounce(fn, ms) {
    let timer;
    return function(...args) { clearTimeout(timer); timer = setTimeout(() => fn.apply(this, args), ms); };
}

/* ============================================================
   Live Bike Tracking (AJAX polling)
   ============================================================ */
function initLiveTracking(bikeId, mapId) {
    if (!bikeId || !mapId) return;
    
    const map = L.map(mapId).setView([12.9716, 77.5946], 15);
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    L.tileLayer(isDark
        ? 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'
        : 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png',
        { attribution: '&copy; OSM & CARTO', maxZoom: 19 }
    ).addTo(map);
    
    const bikeIcon = L.divIcon({ className: 'map-marker', html: '<div class="marker-pin">&#128690;</div>', iconSize: [40, 40], iconAnchor: [20, 40] });
    let marker = null;
    let polyline = null;
    const trail = [];
    
    function fetchLocation() {
        fetch(SITE_URL + '/api/get_location.php?bike_id=' + bikeId)
            .then(r => r.json())
            .then(data => {
                if (data.success && data.location) {
                    const pos = [data.location.latitude, data.location.longitude];
                    if (!marker) {
                        marker = L.marker(pos, { icon: bikeIcon }).addTo(map);
                        marker.bindPopup('<b>Live Location</b>');
                        map.setView(pos, 15);
                    } else {
                        marker.setLatLng(pos);
                    }
                    trail.push(pos);
                    if (trail.length > 50) trail.shift();
                    if (polyline) polyline.setLatLngs(trail);
                    else polyline = L.polyline(trail, { color: '#6C63FF', weight: 3 }).addTo(map);
                }
            })
            .catch(() => {});
    }
    
    fetchLocation();
    setInterval(fetchLocation, 5000);
}
