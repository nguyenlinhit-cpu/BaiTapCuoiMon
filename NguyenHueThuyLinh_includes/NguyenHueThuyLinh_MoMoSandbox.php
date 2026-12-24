<?php

if (PHP_SAPI !== 'cli-server' || ($_SERVER['REMOTE_ADDR'] ?? '') !== '127.0.0.1') {
    return;
}

putenv('PAYMENT_MODE=sandbox');
putenv('PAYMENT_BASE_URL=http://127.0.0.1:' . (int) $_SERVER['SERVER_PORT']);

// Thông số dùng thử công khai trong SDK Java của MoMo.
putenv('MOMO_PARTNER_CODE=MOMOLRJZ20181206');
putenv('MOMO_ACCESS_KEY=mTCKt9W3eU1m39TW');
putenv('MOMO_SECRET_KEY=SetA5RDnLHvt51AULf51DyauxUo3kDU6');
// Thông số Merchant dùng thử công khai tại developers.zalopay.vn/v2/start/.
putenv('ZALOPAY_APP_ID=2554');
putenv('ZALOPAY_KEY1=sdngKKJmqEMzvh5QQcdD2A9XBSKUNaYn');
putenv('ZALOPAY_KEY2=trMrHtvjo6myautxDUiAcYsVtaeQ8nhf');
