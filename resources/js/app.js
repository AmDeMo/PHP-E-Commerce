import './bootstrap';

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form.js-add-to-cart');
    if (!form) return;

    event.preventDefault();

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    const cartCountEl = document.getElementById('cart-count');
    const toastEl = document.getElementById('ajax-toast');

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: new FormData(form),
        });

        const data = await response.json();

        if (response.ok && data.ok) {
            if (cartCountEl) cartCountEl.textContent = data.cart_count;
            showToast(toastEl, data.message, true);
        } else {
            showToast(toastEl, data.message ?? 'Could not add item.', false);
        }
    } catch {
        showToast(toastEl, 'Network error. Please try again.', false);
    }
});

function showToast(el, message, isSuccess) {
    if (!el) return;
    el.textContent = message;
    el.className = `fixed bottom-5 right-5 z-50 px-4 py-3 rounded-lg shadow-lg text-sm font-medium text-white ${
        isSuccess ? 'bg-emerald-600' : 'bg-rose-600'
    }`;
    clearTimeout(window.__toastTimer);
    window.__toastTimer = setTimeout(() => el.classList.add('hidden'), 2600);
}
