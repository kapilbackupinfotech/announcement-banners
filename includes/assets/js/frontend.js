document.addEventListener('DOMContentLoaded', function () {

    const banners = document.querySelectorAll('.hbp-banner-wrapper');

    banners.forEach(function (banner) {
        const bannerId = banner.getAttribute('data-banner-id');
        const storageKey = 'hbp_banner_closed_' + bannerId;
        const closeEnabled = banner.getAttribute('data-close-enabled') === '1';
        const closeExpiration = (banner.getAttribute('data-close-expiration') || '').trim();

        if (!closeEnabled) {
            localStorage.removeItem(storageKey);
            return;
        }

        // Check if this specific banner was closed
        const closedAt = parseInt(localStorage.getItem(storageKey), 10);
        if (closedAt) {
            const expiresAt = getCloseExpiresAt(closeExpiration, closedAt);

            if (!expiresAt || Date.now() < expiresAt) {
                banner.style.display = 'none';
                return;
            }

            localStorage.removeItem(storageKey);
        }

        const closeButton = banner.querySelector('.hbp-close');
        if (!closeButton) return;

        closeButton.addEventListener('click', function () {
            banner.style.display = 'none';
            localStorage.setItem(storageKey, Date.now());
        });
    });

    function getCloseExpiresAt(expiration, closedAt) {
        if (!expiration) {
            return null;
        }

        if (/^\d+(\.\d+)?$/.test(expiration)) {
            const days = parseFloat(expiration);
            return closedAt + (days * 24 * 60 * 60 * 1000);
        }

        const date = Date.parse(expiration);
        return Number.isNaN(date) ? null : date;
    }
});
