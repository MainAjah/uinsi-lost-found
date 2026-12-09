import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/*
 * Pop up konfirmasi pengganti confirm() bawaan browser.
 * Otomatis berlaku untuk semua form yang punya onsubmit="return confirm('...')"
 * atau atribut data-confirm="...". Tidak perlu mengubah file Blade.
 */
function getConfirmMessage(form) {
    if (form.dataset.confirm) {
        return form.dataset.confirm;
    }

    const inline = form.getAttribute('onsubmit') || '';
    const match = inline.match(/confirm\(\s*(['"])([\s\S]*?)\1\s*\)/);

    return match ? match[2] : null;
}

function showConfirmModal(message, isDanger) {
    return new Promise((resolve) => {
        const overlay = document.createElement('div');
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.style.cssText = `
            position: fixed; inset: 0; z-index: 9999;
            display: flex; align-items: center; justify-content: center;
            padding: 16px; background: rgba(28, 25, 23, 0.45);
            backdrop-filter: blur(2px); opacity: 0; transition: opacity .18s ease;
        `;

        const iconBg = isDanger ? '#ffe4e6' : '#fef3c7';
        const iconColor = isDanger ? '#be123c' : '#b45309';
        const iconPath = isDanger
            ? 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0'
            : 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z';

        overlay.innerHTML = `
            <div style="width: 100%; max-width: 420px; padding: 24px; background: #fff; border-radius: 20px; box-shadow: 0 20px 50px rgba(28, 25, 23, .25); transform: scale(.95); transition: transform .18s ease;">
                <div style="display: flex; gap: 14px; align-items: flex-start;">
                    <span style="flex-shrink: 0; display: flex; width: 44px; height: 44px; align-items: center; justify-content: center; border-radius: 14px; background: ${iconBg}; color: ${iconColor};">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="${iconPath}" /></svg>
                    </span>
                    <div style="min-width: 0;">
                        <h3 class="font-display" style="font-size: 18px; font-weight: 600; color: #1c1917;">
                            ${isDanger ? 'Hapus data?' : 'Konfirmasi'}
                        </h3>
                        <p data-message style="margin-top: 6px; font-size: 14px; line-height: 1.6; color: #57534e;"></p>
                    </div>
                </div>
                <div style="margin-top: 22px; display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px;">
                    <button type="button" data-cancel class="btn btn-secondary btn-sm">Batal</button>
                    <button type="button" data-ok class="btn btn-sm ${isDanger ? '' : 'btn-primary'}"
                        style="${isDanger ? 'background: #e11d48; color: #fff;' : ''}">
                        ${isDanger ? 'Ya, Hapus' : 'Ya, Konfirmasi'}
                    </button>
                </div>
            </div>
        `;

        overlay.querySelector('[data-message]').textContent = message;
        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            overlay.style.opacity = '1';
            overlay.firstElementChild.style.transform = 'scale(1)';
        });

        const close = (result) => {
            document.removeEventListener('keydown', onKey);
            document.body.style.overflow = '';
            overlay.style.opacity = '0';
            setTimeout(() => overlay.remove(), 180);
            resolve(result);
        };

        const onKey = (e) => {
            if (e.key === 'Escape') close(false);
        };

        overlay.querySelector('[data-ok]').addEventListener('click', () => close(true));
        overlay.querySelector('[data-cancel]').addEventListener('click', () => close(false));
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) close(false);
        });
        document.addEventListener('keydown', onKey);
        overlay.querySelector('[data-ok]').focus();
    });
}

document.addEventListener('submit', async (event) => {
    const form = event.target;
    const message = getConfirmMessage(form);

    if (!message) return;

    // Hentikan confirm() bawaan browser dan tampilkan pop up sendiri.
    event.preventDefault();
    event.stopImmediatePropagation();

    const methodInput = form.querySelector('input[name="_method"]');
    const isDanger = methodInput && methodInput.value.toUpperCase() === 'DELETE';

    if (await showConfirmModal(message, isDanger)) {
        form.removeAttribute('onsubmit');
        form.submit();
    }
}, true);