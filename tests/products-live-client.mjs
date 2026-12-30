import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';
const listeners = {};
const timers = new Map();
const sockets = [];
let html = 'new';
let status = 200;
let requests = 0;
let writes = 0;
let quantity = { value: '7' };
const input = { matches: () => true };
const current = {
    dataset: { liveProducts: 'detail' },
    content: 'old',
    get innerHTML() { return this.content; },
    set innerHTML(value) { this.content = value; quantity = { value: '1' }; writes++; },
    contains: value => value === input,
    querySelector: () => quantity,
};
const document = { hidden: false, activeElement: {},
    querySelector: () => current, querySelectorAll: () => [current],
    addEventListener: (name, fn) => { listeners[name] = fn; },
};
vm.runInNewContext(readFileSync(new URL('../js/products-live.js', import.meta.url), 'utf8'), {
    document, location: new URL('https://books.example/NguyenHueThuyLinh_Chitietsach.php?id=1'),
    window: { addEventListener() {} }, URL, AbortController,
    WebSocket: class { constructor(url) { this.url = url; sockets.push(this); } },
    DOMParser: class { parseFromString(content) { return { querySelector: () => ({ innerHTML: content }) }; } },
    fetch: async () => { requests++; return { ok: status === 200, status, text: async () => html }; },
    setTimeout: (fn, ms) => { const id = {}; timers.set(id, { fn, ms }); return id; },
    clearTimeout: id => timers.delete(id),
});
const flush = () => new Promise(resolve => setImmediate(resolve));
function timer(ms) {
    const entry = [...timers].find(([, value]) => value.ms === ms);
    assert(entry, 'Expected timer ' + ms);
    timers.delete(entry[0]);
    entry[1].fn();
}
assert.equal(sockets[0].url.href, 'wss://books.example/_products/live');
sockets[0].onopen();
await flush();
assert.equal(current.innerHTML, 'new');
assert.equal(quantity.value, '7', 'Keep selected quantity');
const count = writes;
sockets[0].onmessage({ data: 'products-changed' });
await flush();
assert.equal(writes, count, 'Unchanged HTML must not be replaced');
document.hidden = true;
html = 'hidden update';
const beforeHidden = requests;
sockets[0].onmessage({ data: 'products-changed' });
await flush();
assert.equal(requests, beforeHidden);
document.hidden = false;
listeners.visibilitychange();
await flush();
assert.equal(current.innerHTML, html);
document.activeElement = input;
html = 'edited update';
sockets[0].onmessage({ data: 'products-changed' });
await flush();
assert.notEqual(current.innerHTML, html, 'Do not replace an input while typing');
document.activeElement = {};
listeners.focusout();
timer(0);
await flush();
assert.equal(current.innerHTML, html);
assert.equal(quantity.value, '7');
status = 503;
html = 'retry update';
sockets[0].onmessage({ data: 'products-changed' });
await flush();
assert.notEqual(current.innerHTML, html, 'Keep existing content on failure');
status = 200;
timer(3000);
await flush();
assert.equal(current.innerHTML, html);
sockets[0].onclose();
timer(1000);
assert.equal(sockets.length, 2);
html = 'reconnected update';
sockets[1].onopen();
await flush();
assert.equal(current.innerHTML, html, 'Catch up after reconnect');
status = 404;
html = 'book deleted';
sockets[1].onmessage({ data: 'products-changed' });
await flush();
assert.equal(current.innerHTML, html);
console.log('Client: WebSocket refresh, quantity, focus, hidden tab, retry, reconnect and deletion passed.');
