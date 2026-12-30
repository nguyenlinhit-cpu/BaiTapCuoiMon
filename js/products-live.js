(() => {
    if (!document.querySelector('[data-live-products]')) return;
    let busy = false;
    let dirty = false;
    let editing = false;
    let retry;
    let reconnectDelay = 1000;

    async function refresh() {
        if (busy || document.hidden || !dirty) return;
        busy = true;
        dirty = false;
        let failed = false;
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 10000);
        try {
            const response = await fetch(location.href, {
                cache: 'no-store', credentials: 'same-origin', signal: controller.signal,
                headers: { 'X-Products-Refresh': '1' },
            });
            if ((!response.ok && response.status !== 404) || response.redirected) throw new Error('Refresh failed');
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            for (const current of document.querySelectorAll('[data-live-products]')) {
                const next = page.querySelector(`[data-live-products="${current.dataset.liveProducts}"]`);
                if (!next || current.innerHTML === next.innerHTML) continue;
                if (current.contains(document.activeElement) && document.activeElement.matches('input, textarea, select')) { editing = true; continue; }
                const quantity = current.querySelector('input[name="soluong"]');
                current.innerHTML = next.innerHTML;
                const updatedQuantity = current.querySelector('input[name="soluong"]');
                if (quantity && updatedQuantity) updatedQuantity.value = quantity.value;
            }
        } catch {
            dirty = true;
            failed = true;
            clearTimeout(retry);
            retry = setTimeout(refresh, 3000);
        } finally {
            clearTimeout(timeout);
            busy = false;
            if (dirty && !failed) refresh();
        }
    }
    function changed() { dirty = true; refresh(); }
    function connect() {
        const url = new URL('/_products/live', location.href);
        url.protocol = location.protocol === 'https:' ? 'wss:' : 'ws:';
        const socket = new WebSocket(url);
        socket.onopen = () => {
            reconnectDelay = 1000;
            changed();
        };
        socket.onmessage = event => { if (event.data === 'products-changed') changed(); };
        socket.onerror = () => socket.close();
        socket.onclose = () => {
            setTimeout(connect, reconnectDelay);
            reconnectDelay = Math.min(reconnectDelay * 2, 15000);
        };
    }
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
    document.addEventListener('focusout', () => {
        if (editing) { editing = false; dirty = true; setTimeout(refresh, 0); }
    });
    window.addEventListener('online', changed);
    connect();
})();
