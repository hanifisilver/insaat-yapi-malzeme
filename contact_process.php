<?php
/**
 * İletişim formu işleyici — sadece JSON döner
 */
ob_start();

require_once __DIR__ . '/includes/data.php';

// Önceki include'lardan sızan çıktıyı temizle
ob_end_clean();
header('Content-Type: application/json; charset=utf-8');

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phoneRaw = trim((string) ($_POST['phone'] ?? ''));
$subject = trim((string) ($_POST['subject'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

$phone = preg_replace('/\D+/', '', $phoneRaw) ?? '';
if (strpos($phone, '90') === 0 && strlen($phone) === 12) {
    $phone = '0' . substr($phone, 2);
}

if ($name === '' || $email === '' || $phone === '' || $subject === '' || $message === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Lütfen ad, e-posta, telefon, konu ve mesaj alanlarını doldurun.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Geçerli bir e-posta adresi girin.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (strlen($phone) < 10) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Geçerli bir telefon numarası girin.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    save_contact_message([
        'Name' => $name,
        'Email' => $email,
        'Phone' => $phone,
        'Subject' => $subject,
        'Message' => $message,
        'Status' => 'Yeni',
    ]);
    echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Mesaj kaydedilemedi. Lütfen daha sonra tekrar deneyin.',
    ], JSON_UNESCAPED_UNICODE);
}
