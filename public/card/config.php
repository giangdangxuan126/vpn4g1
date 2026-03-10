<?php
const CONFIG = [
    'DOMAIN_WEB' => "vpnfast.vn", // * Điền tên miền web của bạn

    // Không điền gì vào RETURN_URL nếu bạn không dùng landing page
    // Nếu bạn dùng landing page hãy điền index.php thì link sẽ là https://xxxxxx.xxx/index.php#/order/20241010181042331948342
    'RETURN_URL' => "", // Ví dụ: 'RETURN_URL' => "index.php"

    'DATABASE' => [ // vào file .env của src web để xem thông tin TK, MK DB
        'HOST' => "localhost", // Mặt định là localhost (không cần sửa)
        'DBNAME' => "data", // *DB_DATABASE trong file.env
        'USERNAME' => "data", // *DB_USERNAME trong file .env
        'PASSWORD' => "data", // *DB_PASSWORD trong file .env
    ],
    // Hãy allow ip SERVER_MOMOSV3 trên cloudflare nếu bạn dùng AutoMoMo_DVS
    'SERVER_MOMOSV3' => '103.118.28.183',
    // Đối với MoMo hãy điền link vào mục Đăng Ký Webhook trên "https://momosv3.apimienphi.com" mới auto được
    // Ví dụ: https://xxxxxx.xxx/thanhtoan/Webhook/Momosv3.php, (xxxxxx.xxx hãy thay bằng tên miền của bạn)

    // Hãy allow ip SERVER_GACHTHEDVS trên cloudflare nếu bạn dùng AutoCard_DVS
    // Link Callback hãy điền ví dụ: https://xxxxxx.xxx/thanhtoan/Webhook/hookCard.php
    'SERVER_GACHTHEDVS' => [
        '103.82.24.174'
    ]
];
