<?php
/**
 * Örnek config — canlıda includes/config.php olarak kopyalayıp doldurun.
 */
return [
    'debug' => false,

    'db' => [
        'host' => 'localhost',          // veya hostingin verdiği host (örn. mysql.xxx.com)
        'port' => '3306',
        'name' => 'EsasGrup',           // hostingdeki gerçek DB adı (prefix olabilir)
        'user' => 'DB_KULLANICI',
        'pass' => 'DB_SIFRE',
        'charset' => 'utf8mb4',
    ],
];