import './bootstrap';
import Chart from 'chart.js/auto';
import { Html5Qrcode } from 'html5-qrcode';

window.Chart = Chart;
window.Html5Qrcode = Html5Qrcode;

// Add subtle loading state on forms marked with [data-loading-form]
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-loading-form')) {
        return;
    }
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = true;
        const originalText = submitBtn.dataset.loadingText || 'Memproses...';
        submitBtn.innerHTML = `<span class="inline-flex items-center gap-2"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>${originalText}</span>`;
    }
});
