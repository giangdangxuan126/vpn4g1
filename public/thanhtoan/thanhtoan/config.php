<?php
const CONFIG = [
    'DOMAIN_WEB' => "vpnfast.vn", //Tên miền web của bạn

    // RETURN_URL nếu bạn dùng landing thì mới cần điền, còn không thì thôi kệ nó, nếu điền hãy điền "index.php"
    'RETURN_URL' => "",
    
    // Hãy allow ip SERVER_MOMOSV3 trên cloudflare nếu bạn dùng AutoMoMo_DVS
    // Allow ip SERVER_MOMOSV3 trên cloudflare nếu bạn dùng AutoMoMo_DVS
    'SERVER_MOMOSV3' => "103.118.28.183",

    // Hãy allow ip SERVER_GACHTHEDVS trên cloudflare nếu bạn dùng AutoCard_DVS
    'SERVER_GACHTHEDVS' => [
        '103.82.23.210'
    ]

];
