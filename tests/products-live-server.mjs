import assert from 'node:assert/strict';
import { createRequire } from 'node:module';
import { setTimeout as delay } from 'node:timers/promises';
const require = createRequire(new URL('../realtime/package.json', import.meta.url));
const { Client } = require('pg');
const { WebSocket } = require('ws');

const base = new URL(process.env.REALTIME_TEST_URL || 'http://127.0.0.1:8000');
assert(['127.0.0.1', 'localhost'].includes(base.hostname), 'Run against a local test server only');
const client = new Client({ host: process.env.PGHOST || 'localhost',
    user: 'nguyenhuethuylinh', password: process.env.PGPASSWORD,
    database: 'nguyenhuethuylinh_sachonline' });
await client.connect();
const socket = new WebSocket(new URL('/_products/live', base).href.replace('http:', 'ws:'));
await new Promise((resolve, reject) => {
    const timer = setTimeout(() => reject(new Error('WebSocket open timeout')), 5000);
    socket.once('open', () => { clearTimeout(timer); resolve(); });
    socket.once('error', reject);
});
let events = 0;
socket.on('message', () => { events++; });
function changed() {
    return new Promise((resolve, reject) => {
        const listener = message => {
            clearTimeout(timer);
            assert.equal(message.toString(), 'products-changed');
            resolve();
        };
        const timer = setTimeout(() => { socket.off('message', listener); reject(new Error('Missing product notification')); }, 5000);
        socket.once('message', listener);
    });
}
let id;
try {
    let notification = changed();
    await client.query("SELECT pg_notify('sachonline_products', 'probe')");
    await notification;
    const count = events;
    await client.query('BEGIN');
    await client.query('UPDATE sach SET tensach = tensach WHERE masach = (SELECT min(masach) FROM sach)');
    await client.query('ROLLBACK');
    await delay(200);
    assert.equal(events, count, 'Rolled-back changes must not notify customers');

    const title = 'WebSocket test ' + Date.now();
    notification = changed();
    const inserted = await client.query(`INSERT INTO sach (tensach, mota, anhbia, ngaycapnhat, soluongban, giaban, macd, manxb)
        SELECT $1, 'Realtime test', anhbia, CURRENT_DATE, 1, 12345, macd, manxb FROM sach LIMIT 1 RETURNING masach`, [title]);
    id = inserted.rows[0].masach;
    await notification;
    const home = await (await fetch(new URL('/NguyenHueThuyLinh_index.php', base))).text();
    assert(home.includes(title), 'New book must appear on homepage');
    assert(home.includes('data-live-products="catalog"'));
    assert(home.includes('js/products-live.js'));
    notification = changed();
    await client.query('UPDATE sach SET giaban = 45678 WHERE masach = $1', [id]);
    await notification;
    const detailUrl = new URL('/NguyenHueThuyLinh_Chitietsach.php?id=' + id, base);
    const detail = await (await fetch(detailUrl)).text();
    assert(detail.includes('45.678'), 'Updated price must appear on detail page');
    notification = changed();
    await client.query('DELETE FROM sach WHERE masach = $1', [id]);
    id = undefined;
    await notification;
    const removed = await fetch(detailUrl);
    assert.equal(removed.status, 404);
    assert((await removed.text()).includes('data-live-products="detail"'));
    console.log('WebSocket: commit, rollback, insert, update, delete and PHP pages passed.');
} finally {
    if (id) await client.query('DELETE FROM sach WHERE masach = $1', [id]);
    socket.terminate();
    await client.end();
}
