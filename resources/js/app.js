import '../css/app.css';

document.addEventListener('DOMContentLoaded', () => {
    const directorySearch = document.querySelector('[data-directory-search]');
    const animalCards = document.querySelectorAll('[data-animal-card]');
    directorySearch?.addEventListener('input', (event) => {
        const query = event.target.value.toLowerCase().trim();
        animalCards.forEach((card) => { card.hidden = !card.dataset.animalCard.includes(query); });
    });
    document.querySelector('[data-locate]')?.addEventListener('click', () => {
        const status = document.querySelector('[data-location-status]');
        if (!navigator.geolocation) { status.textContent = 'Your browser does not support location. Starting at Zoo Entrance.'; return; }
        navigator.geolocation.getCurrentPosition(() => { status.textContent = 'Your location is set. Route starts from your current position.'; }, () => { status.textContent = 'Location unavailable. Route starts at Zoo Entrance.'; }, { enableHighAccuracy: true, timeout: 7000 });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const passwordInput = document.getElementById(button.dataset.target);
            if (!passwordInput) {
                return;
            }

            const isPasswordVisible = passwordInput.type === 'text';
            passwordInput.type = isPasswordVisible ? 'password' : 'text';
            button.setAttribute('aria-pressed', String(!isPasswordVisible));
            button.setAttribute('aria-label', isPasswordVisible ? 'Show password' : 'Hide password');
            button.textContent = isPasswordVisible ? '👁️' : '🙈';
        });
    });

    const logoutModal = document.getElementById('logout-confirmation');
    const closeLogoutModal = () => logoutModal?.classList.add('hidden');
    const openLogoutModal = () => logoutModal?.classList.remove('hidden');

    document.querySelector('[data-logout-trigger]')?.addEventListener('click', openLogoutModal);
    document.querySelector('[data-logout-cancel]')?.addEventListener('click', closeLogoutModal);
    document.querySelector('[data-logout-confirm]')?.addEventListener('click', () => {
        document.getElementById('staff-logout-form')?.submit();
    });
    logoutModal?.addEventListener('click', (event) => {
        if (event.target === logoutModal) {
            closeLogoutModal();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeLogoutModal();
        }
    });
});
