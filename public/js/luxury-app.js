/**
 * Sunrise Grand Hotel AI - Luxury Frontend Application Scripts
 * Manages Dark Mode, Toast System, Modal Dialogs, and Responsive Behavior
 */

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initMobileNav();
    initBookingModal();
});

/* ==========================================================================
   1. Theme Management (Light / Dark Mode)
   ========================================================================== */
function initTheme() {
    const themeToggleBtns = document.querySelectorAll('.theme-toggle-btn');
    const savedTheme = localStorage.getItem('sgh_theme') || 'light';

    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcons(savedTheme);

    themeToggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('sgh_theme', newTheme);
            updateThemeIcons(newTheme);

            showToast('info', 'Appearance Updated', `Switched to ${newTheme === 'dark' ? 'Velvet Dark' : 'Regal Light'} mode.`);
        });
    });
}

function updateThemeIcons(theme) {
    const icons = document.querySelectorAll('.theme-toggle-icon');
    icons.forEach(icon => {
        if (theme === 'dark') {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        }
    });
}

/* ==========================================================================
   2. Toast Notification System
   ========================================================================== */
window.showToast = function(type, title, message) {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container-custom';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = 'toast-item';

    let icon = 'fa-circle-info text-primary';
    let borderColor = 'var(--color-primary-light)';

    if (type === 'success') {
        icon = 'fa-circle-check text-success';
        borderColor = 'var(--color-success)';
    } else if (type === 'warning') {
        icon = 'fa-triangle-exclamation text-warning';
        borderColor = 'var(--color-warning)';
    } else if (type === 'danger' || type === 'error') {
        icon = 'fa-circle-xmark text-danger';
        borderColor = 'var(--color-danger)';
    } else if (type === 'gold') {
        icon = 'fa-crown text-gold';
        borderColor = 'var(--color-gold)';
    }

    toast.style.borderLeftColor = borderColor;
    toast.innerHTML = `
        <div style="font-size: 1.25rem; margin-top: 2px;">
            <i class="fa-solid ${icon}"></i>
        </div>
        <div style="flex: 1;">
            <div style="font-weight: 700; font-size: 0.95rem; color: var(--color-text-main); margin-bottom: 2px;">
                ${title}
            </div>
            <div style="font-size: 0.85rem; color: var(--color-text-muted); line-height: 1.4;">
                ${message}
            </div>
        </div>
        <button type="button" style="background:none; border:none; color: var(--color-text-muted); cursor: pointer; padding: 4px;" onclick="this.closest('.toast-item').remove()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 350);
    }, 4500);
};

/* ==========================================================================
   3. Mobile Navigation Drawer
   ========================================================================== */
function initMobileNav() {
    const navToggler = document.getElementById('navbarMobileToggle');
    const mobileMenu = document.getElementById('mobileNavDrawer');

    if (navToggler && mobileMenu) {
        navToggler.addEventListener('click', () => {
            mobileMenu.classList.toggle('d-none');
        });
    }
}

/* ==========================================================================
   4. Booking Quick Reservation Modal
   ========================================================================== */
function initBookingModal() {
    const bookButtons = document.querySelectorAll('.btn-book-room');
    const modalElement = document.getElementById('bookingReservationModal');

    if (!bookButtons.length || !modalElement) return;

    bookButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const roomNumber = btn.getAttribute('data-room-number') || '201';
            const roomType = btn.getAttribute('data-room-type') || 'Deluxe Room';
            const roomPrice = btn.getAttribute('data-room-price') || '4000';

            const roomNumberInput = document.getElementById('modalRoomNumber');
            const roomTypeInput = document.getElementById('modalRoomType');
            const roomPriceInput = document.getElementById('modalRoomPrice');
            const modalDisplayRoom = document.getElementById('modalDisplayRoom');
            const modalDisplayPrice = document.getElementById('modalDisplayPrice');

            if (roomNumberInput) roomNumberInput.value = roomNumber;
            if (roomTypeInput) roomTypeInput.value = roomType;
            if (roomPriceInput) roomPriceInput.value = roomPrice;
            if (modalDisplayRoom) modalDisplayRoom.textContent = `Room ${roomNumber} • ${roomType}`;
            if (modalDisplayPrice) modalDisplayPrice.textContent = `₹${Number(roomPrice).toLocaleString('en-IN')} / night`;

            // Open Bootstrap Modal
            if (window.bootstrap && bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                modal.show();
            }
        });
    });
}
