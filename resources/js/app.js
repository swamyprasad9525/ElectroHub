import './bootstrap';

import Alpine from 'alpinejs';
import theme from './theme.js';

window.Alpine = Alpine;
window.CoolZoneTheme = theme;

document.addEventListener('alpine:init', () => {
    Alpine.store('cart', {
        count: 0,
        async add(productId, qty = 1) {
            try {
                const res = await fetch(window.CoolZoneConfig?.cartAddUrl || '/api/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId, quantity: qty })
                });
                const data = await res.json();
                if (data.success) {
                    this.count = data.cart_count;
                    window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: data.message } }));
                }
            } catch (e) {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'Failed to add item to cart.' } }));
            }
        }
    });
});

Alpine.start();
