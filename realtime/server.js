import http from 'node:http';
import { readFileSync } from 'node:fs';
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import pg from 'pg';
import { WebSocketServer, WebSocket } from 'ws';

const root = fileURLToPath(new URL('..', import.meta.url));
const triggerSql = readFileSync(new URL('./products.sql', import.meta.url), 'utf8');
const port = Number(process.env.PORT || 8000);
const phpPort = port === 8080 ? 8081 : 8080;
const php = spawn('php', ['-d', 'upload_max_filesize=5M', '-d', 'post_max_size=8M',
    '-S', `127.0.0.1:${phpPort}`, '-t', root], {
    cwd: root,
    stdio: 'inherit',
    env: { ...process.env, PHP_CLI_SERVER_WORKERS: process.env.PHP_CLI_SERVER_WORKERS || '4' },
});
const server = http.createServer((request, response) => {
    const upstream = http.request({ hostname: '127.0.0.1', port: phpPort,
        path: request.url, method: request.method, headers: request.headers }, result => {
        response.writeHead(result.statusCode, result.headers);
        result.pipe(response);
        result.on('error', () => response.destroy());
    });
    upstream.on('error', () => {
        if (!response.headersSent) response.writeHead(502, { 'Content-Type': 'text/plain; charset=utf-8' });
        response.end('Website đang khởi động. Vui lòng thử lại.');
    });
    request.on('aborted', () => upstream.destroy());
    response.on('close', () => { if (!response.writableEnded) upstream.destroy(); });
    request.pipe(upstream);
});
const sockets = new WebSocketServer({ noServer: true, maxPayload: 1024, perMessageDeflate: false });
server.on('upgrade', (request, socket, head) => {
    try {
        if (request.url !== '/_products/live'
            || (request.headers.origin && new URL(request.headers.origin).host !== request.headers.host)) {
            socket.end('HTTP/1.1 403 Forbidden\r\nConnection: close\r\n\r\n');
            return;
        }
        sockets.handleUpgrade(request, socket, head, ws => sockets.emit('connection', ws));
    } catch {
        socket.destroy();
    }
});
function broadcast() {
    for (const socket of sockets.clients) {
        if (socket.bufferedAmount > 65536) socket.terminate();
        else if (socket.readyState === WebSocket.OPEN) socket.send('products-changed');
    }
}
sockets.on('connection', socket => {
    socket.alive = true;
    socket.on('pong', () => { socket.alive = true; });
    socket.on('error', () => socket.terminate());
    socket.on('message', () => socket.close(1008));
});

let database;
let reconnectTimer;
let stopping = false;
let triggersReady = false;
async function ensureTriggers(client) {
    if (triggersReady) return;
    const { rows } = await client.query(
        `SELECT count(*)::int AS n FROM pg_trigger
         WHERE tgname = 'sachonline_products_changed' AND NOT tgisinternal
           AND tgrelid = ANY(ARRAY['public.sach', 'public.chude', 'public.nhaxuatban', 'public.tacgia', 'public.vietsach']::regclass[])`
    );
    if (rows[0].n < 5) {
        await client.query(triggerSql);
        console.log('Installed product realtime triggers');
    }
    triggersReady = true;
}
async function listen() {
    const client = new pg.Client({
        ...(process.env.DATABASE_URL ? { connectionString: process.env.DATABASE_URL } : {
            host: process.env.PGHOST || 'localhost', database: 'nguyenhuethuylinh_sachonline',
            user: 'nguyenhuethuylinh', password: process.env.PGPASSWORD || 'nguyenhuethuylinh123',
        }),
        connectionTimeoutMillis: 10000, query_timeout: 10000, keepAlive: true,
    });
    let disconnected = false;
    function reconnect() {
        if (disconnected) return;
        disconnected = true;
        database = undefined;
        client.end().catch(() => {});
        if (!stopping) reconnectTimer = setTimeout(listen, 3000);
    }
    client.on('error', reconnect);
    client.on('end', reconnect);
    client.on('notification', notification => {
        if (notification.channel === 'sachonline_products') broadcast();
    });
    try {
        await client.connect();
        try {
            await ensureTriggers(client);
        } catch (error) {
            console.error('Could not ensure product triggers:', error.message);
        }
        await client.query('LISTEN sachonline_products');
        database = client;
        broadcast(); // Lấy lại dữ liệu nếu có thay đổi trong lúc database mất kết nối.
        console.log('Product WebSocket listener ready');
    } catch (error) {
        console.error('Product listener disconnected; reconnecting:', error.code || 'connection failed');
        reconnect();
    }
}
const heartbeat = setInterval(() => {
    for (const socket of sockets.clients) {
        if (!socket.alive) socket.terminate();
        else { socket.alive = false; socket.ping(); }
    }
    const client = database;
    client?.query('SELECT 1').catch(() => client.end().catch(() => {}));
}, 25000);
function stop() {
    if (stopping) return;
    stopping = true;
    clearInterval(heartbeat);
    clearTimeout(reconnectTimer);
    for (const socket of sockets.clients) socket.terminate();
    server.close();
    database?.end().catch(() => {});
    php.kill('SIGTERM');
}
php.on('error', () => { stop(); process.exitCode = 1; });
php.on('exit', () => { stop(); process.exitCode = 1; });
process.on('SIGTERM', stop);
process.on('SIGINT', stop);
server.listen(port, '0.0.0.0');
listen();
