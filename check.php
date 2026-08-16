<?php
header('Content-Type: text/html; charset=utf-8');
echo '<h1>Esas Grup Kontrol</h1>';
echo '<pre>';

echo "PHP: " . PHP_VERSION . "\n";
echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? 'OK' : 'YOK') . "\n";

try {
    require_once __DIR__ . '/includes/db.php';
    echo "config debug: " . (app_debug() ? 'true' : 'false') . "\n";
    $cfg = app_config()['db'];
    echo "host: " . $cfg['host'] . "\n";
    echo "name: " . $cfg['name'] . "\n";
    echo "user: " . $cfg['user'] . "\n";
    $pdo = db();
    echo "DB baglanti: OK\n";
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablo sayisi: " . count($tables) . "\n";
    echo "Tablolar: " . implode(', ', $tables) . "\n\n";

    // CompanyInfo / companyinfo
    $companyTable = null;
    foreach ($tables as $t) {
        if (strtolower((string) $t) === 'companyinfo') {
            $companyTable = $t;
            break;
        }
    }
    if (!$companyTable) {
        echo "HATA: CompanyInfo tablosu yok\n";
    } else {
        echo "Company tablo adi (gercek): {$companyTable}\n";
        try {
            $cols = $pdo->query('SHOW COLUMNS FROM `' . str_replace('`', '``', $companyTable) . '`')
                ->fetchAll(PDO::FETCH_ASSOC);
            $colNames = array_map(static function ($c) {
                return $c['Field'] ?? '';
            }, $cols);
            echo "Kolonlar: " . implode(', ', $colNames) . "\n";
            echo "Phone:  " . (in_array('Phone', $colNames, true) ? 'VAR' : 'YOK') . "\n";
            echo "Phone2: " . (in_array('Phone2', $colNames, true) ? 'VAR' : 'YOK') . "\n";
            echo "Phone3: " . (in_array('Phone3', $colNames, true) ? 'VAR' : 'YOK') . "\n";

            $row = $pdo->query('SELECT * FROM `' . str_replace('`', '``', $companyTable) . '` LIMIT 1')->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                echo "\nKayit OK. Ornek:\n";
                echo "  Title: " . ($row['Title'] ?? $row['title'] ?? '-') . "\n";
                echo "  Phone: " . ($row['Phone'] ?? $row['phone'] ?? '-') . "\n";
                echo "  Phone2: " . ($row['Phone2'] ?? $row['phone2'] ?? '(yok)') . "\n";
                echo "  Phone3: " . ($row['Phone3'] ?? $row['phone3'] ?? '(yok)') . "\n";
            } else {
                echo "\nUYARI: CompanyInfo tablosu bos\n";
            }
        } catch (Throwable $e) {
            echo "CompanyInfo sorgu HATA: " . $e->getMessage() . "\n";
        }
    }

    echo "\n--- data.php fonksiyon testi ---\n";
    require_once __DIR__ . '/includes/data.php';
    echo "company_phones: " . (function_exists('company_phones') ? 'VAR' : 'YOK') . "\n";
    echo "ensure_company_phone_columns: " . (function_exists('ensure_company_phone_columns') ? 'VAR' : 'YOK') . "\n";
    try {
        $info = get_company_info();
        echo "get_company_info: " . ($info ? 'OK' : 'BOS') . "\n";
        if (function_exists('company_phones')) {
            $phones = company_phones($info ?: []);
            echo "Telefonlar (" . count($phones) . "): " . implode(' | ', $phones) . "\n";
        }
    } catch (Throwable $e) {
        echo "get_company_info HATA: " . $e->getMessage() . "\n";
        echo $e->getFile() . ':' . $e->getLine() . "\n";
    }
} catch (Throwable $e) {
    echo "HATA: " . $e->getMessage() . "\n";
    echo $e->getFile() . ':' . $e->getLine() . "\n";
}

echo '</pre>';
echo '<p><a href="index.php">Ana sayfaya git</a></p>';
