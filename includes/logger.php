<?php
/**
 * Esas Grup - Merkezi log sistemi
 * Aktivite + hata kayıtları
 */

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

function logger_actor(): array
{
    return [
        'UsersID' => !empty($_SESSION['admin_user_id']) ? (int) $_SESSION['admin_user_id'] : null,
        'UserName' => $_SESSION['admin_name'] ?? null,
        'UserPhone' => $_SESSION['admin_phone'] ?? null,
    ];
}

function logger_request_meta(): array
{
    $page = $_SERVER['SCRIPT_NAME'] ?? ($_SERVER['PHP_SELF'] ?? '');
    if (!empty($_SERVER['REQUEST_URI'])) {
        $page = $_SERVER['REQUEST_URI'];
    }
    return [
        'Page' => substr((string) $page, 0, 500),
        'IpAddress' => $_SERVER['REMOTE_ADDR'] ?? null,
        'UserAgent' => isset($_SERVER['HTTP_USER_AGENT'])
            ? substr((string) $_SERVER['HTTP_USER_AGENT'], 0, 500)
            : null,
    ];
}

/**
 * Ham log kaydı
 */
function write_log(array $data): void
{
    static $busy = false;
    if ($busy) {
        return;
    }
    $busy = true;

    try {
        $actor = logger_actor();
        $meta = logger_request_meta();

        $context = $data['Context'] ?? null;
        if (is_array($context) || is_object($context)) {
            $context = json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $stmt = db()->prepare(
            'INSERT INTO Logger
             (LogType, Level, Action, Module, Message, Page, LineNumber, ErrorCode, ContextJson,
              UsersID, UserName, UserPhone, IpAddress, UserAgent)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['LogType'] ?? 'activity',
            $data['Level'] ?? 'info',
            $data['Action'] ?? null,
            $data['Module'] ?? null,
            $data['Message'] ?? '',
            $data['Page'] ?? $meta['Page'],
            isset($data['LineNumber']) ? (int) $data['LineNumber'] : null,
            $data['ErrorCode'] ?? null,
            $context,
            $data['UsersID'] ?? $actor['UsersID'],
            $data['UserName'] ?? $actor['UserName'],
            $data['UserPhone'] ?? $actor['UserPhone'],
            $data['IpAddress'] ?? $meta['IpAddress'],
            $data['UserAgent'] ?? $meta['UserAgent'],
        ]);
    } catch (Throwable $e) {
        // Log yazılamazsa sessizce geç (sonsuz döngü olmasın)
        @error_log('[EsasGrup Logger] ' . $e->getMessage());
    }

    $busy = false;
}

function log_activity(string $action, string $module, string $message, $context = null): void
{
    write_log([
        'LogType' => 'activity',
        'Level' => 'info',
        'Action' => $action,
        'Module' => $module,
        'Message' => $message,
        'Context' => $context,
    ]);
}

function log_error_event(
    string $message,
    ?string $page = null,
    ?int $line = null,
    $context = null,
    string $level = 'error',
    ?string $errorCode = null,
    ?string $action = 'error'
): void {
    write_log([
        'LogType' => 'error',
        'Level' => $level,
        'Action' => $action,
        'Module' => 'System',
        'Message' => $message,
        'Page' => $page,
        'LineNumber' => $line,
        'ErrorCode' => $errorCode,
        'Context' => $context,
    ]);
}

function logger_register_handlers(): void
{
    static $registered = false;
    if ($registered) {
        return;
    }
    $registered = true;

    set_error_handler(static function (int $severity, string $message, string $file, int $line) {
        // @ ile bastırılan hataları atla
        if (!(error_reporting() & $severity)) {
            return false;
        }

        $map = [
            E_ERROR => 'critical',
            E_WARNING => 'warning',
            E_PARSE => 'critical',
            E_NOTICE => 'warning',
            E_CORE_ERROR => 'critical',
            E_CORE_WARNING => 'warning',
            E_COMPILE_ERROR => 'critical',
            E_COMPILE_WARNING => 'warning',
            E_USER_ERROR => 'error',
            E_USER_WARNING => 'warning',
            E_USER_NOTICE => 'info',
            E_STRICT => 'info',
            E_RECOVERABLE_ERROR => 'error',
            E_DEPRECATED => 'info',
            E_USER_DEPRECATED => 'info',
        ];

        log_error_event(
            $message,
            $file,
            $line,
            ['severity' => $severity],
            $map[$severity] ?? 'error',
            (string) $severity,
            'php_error'
        );

        return false; // PHP'nin kendi işlemesine de izin ver
    });

    set_exception_handler(static function (Throwable $ex) {
        try {
            log_error_event(
                $ex->getMessage(),
                $ex->getFile(),
                $ex->getLine(),
                [
                    'class' => get_class($ex),
                    'trace' => $ex->getTraceAsString(),
                ],
                'critical',
                (string) $ex->getCode(),
                'exception'
            );
        } catch (Throwable $ignored) {
            @error_log('[EsasGrup] exception log failed: ' . $ignored->getMessage());
        }

        if (PHP_SAPI === 'cli') {
            return;
        }

        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        @http_response_code(500);
        if (!headers_sent()) {
            @header('Content-Type: text/html; charset=utf-8');
        }

        $debug = function_exists('app_debug') ? app_debug() : true;
        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Hata</title></head><body style="font-family:sans-serif;padding:24px;">';
        echo '<h1>Bir hata olustu</h1>';
        echo '<p>Lutfen daha sonra tekrar deneyin.</p>';
        if ($debug) {
            echo '<pre style="background:#111;color:#0f0;padding:16px;white-space:pre-wrap;">';
            echo htmlspecialchars($ex->getMessage() . "\n" . $ex->getFile() . ':' . $ex->getLine(), ENT_QUOTES, 'UTF-8');
            echo '</pre>';
        }
        echo '</body></html>';
    });

    register_shutdown_function(static function () {
        $err = error_get_last();
        if (!$err) {
            return;
        }
        $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];
        if (!in_array($err['type'], $fatalTypes, true)) {
            return;
        }
        try {
            log_error_event(
                $err['message'] ?? 'Fatal error',
                $err['file'] ?? null,
                isset($err['line']) ? (int) $err['line'] : null,
                ['type' => $err['type']],
                'critical',
                (string) ($err['type'] ?? ''),
                'fatal'
            );
        } catch (Throwable $ignored) {
        }

        if (PHP_SAPI !== 'cli') {
            $debug = function_exists('app_debug') ? app_debug() : true;
            if ($debug) {
                while (ob_get_level() > 0) {
                    @ob_end_clean();
                }
                if (!headers_sent()) {
                    @header('Content-Type: text/html; charset=utf-8');
                }
                echo '<pre style="padding:24px;font-family:monospace;">FATAL: ';
                echo htmlspecialchars(($err['message'] ?? '') . ' @ ' . ($err['file'] ?? '') . ':' . ($err['line'] ?? ''), ENT_QUOTES, 'UTF-8');
                echo '</pre>';
            }
        }
    });
}

/** @return array<int, array<string, mixed>> */
function get_logs(
    ?string $logType = null,
    int $limit = 100,
    int $offset = 0,
    ?string $search = null
): array {
    $sql = 'SELECT * FROM Logger WHERE 1=1';
    $params = [];

    if ($logType !== null && $logType !== '' && $logType !== 'all') {
        $sql .= ' AND LogType = ?';
        $params[] = $logType;
    }
    if ($search !== null && trim($search) !== '') {
        $sql .= ' AND (Message LIKE ? OR Module LIKE ? OR Action LIKE ? OR UserName LIKE ? OR UserPhone LIKE ? OR Page LIKE ?)';
        $q = '%' . trim($search) . '%';
        array_push($params, $q, $q, $q, $q, $q, $q);
    }

    $sql .= ' ORDER BY LoggerID DESC LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset;
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function count_logs(?string $logType = null, ?string $search = null): int
{
    $sql = 'SELECT COUNT(*) FROM Logger WHERE 1=1';
    $params = [];

    if ($logType !== null && $logType !== '' && $logType !== 'all') {
        $sql .= ' AND LogType = ?';
        $params[] = $logType;
    }
    if ($search !== null && trim($search) !== '') {
        $sql .= ' AND (Message LIKE ? OR Module LIKE ? OR Action LIKE ? OR UserName LIKE ? OR UserPhone LIKE ? OR Page LIKE ?)';
        $q = '%' . trim($search) . '%';
        array_push($params, $q, $q, $q, $q, $q, $q);
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

logger_register_handlers();
