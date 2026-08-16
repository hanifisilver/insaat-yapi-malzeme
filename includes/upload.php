<?php
/**
 * Görsel yükleme ve siteye uygun yeniden boyutlandırma
 */

function ensure_upload_dir(string $relativeDir): string
{
    $absolute = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativeDir);
    if (!is_dir($absolute)) {
        mkdir($absolute, 0775, true);
    }
    return $absolute;
}

/**
 * Cover crop: hedef oranı dolduracak şekilde ortadan kırpar.
 *
 * @return string Web yolu (örn: assets/img/uploads/projects/xxx.jpg)
 */
function upload_and_resize_image(array $file, string $relativeDir, int $targetWidth, int $targetHeight, string $prefix = 'img'): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Görsel yüklenirken bir hata oluştu.');
    }
    if (!extension_loaded('gd')) {
        throw new RuntimeException('PHP GD eklentisi aktif değil. XAMPP php.ini içinde extension=gd satırını açın ve Apache’yi yeniden başlatın.');
    }

    $tmp = $file['tmp_name'] ?? '';
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        throw new RuntimeException('Geçersiz yükleme dosyası.');
    }

    $info = @getimagesize($tmp);
    if (!$info || empty($info['mime'])) {
        throw new RuntimeException('Dosya geçerli bir görsel değil.');
    }

    $mime = $info['mime'];
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Sadece JPG, PNG, WEBP veya GIF yükleyebilirsiniz.');
    }

    $maxBytes = 8 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        throw new RuntimeException('Görsel boyutu en fazla 8 MB olabilir.');
    }

    $src = match ($mime) {
        'image/jpeg' => imagecreatefromjpeg($tmp),
        'image/png' => imagecreatefrompng($tmp),
        'image/webp' => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($tmp) : false,
        'image/gif' => imagecreatefromgif($tmp),
        default => false,
    };

    if (!$src) {
        throw new RuntimeException('Görsel okunamadı.');
    }

    $srcW = imagesx($src);
    $srcH = imagesy($src);
    if ($srcW < 1 || $srcH < 1) {
        imagedestroy($src);
        throw new RuntimeException('Görsel boyutları geçersiz.');
    }

    $srcRatio = $srcW / $srcH;
    $dstRatio = $targetWidth / $targetHeight;

    if ($srcRatio > $dstRatio) {
        // Kaynak daha geniş → yükseklik bazlı kırp
        $cropH = $srcH;
        $cropW = (int) round($srcH * $dstRatio);
        $cropX = (int) round(($srcW - $cropW) / 2);
        $cropY = 0;
    } else {
        // Kaynak daha uzun → genişlik bazlı kırp
        $cropW = $srcW;
        $cropH = (int) round($srcW / $dstRatio);
        $cropX = 0;
        $cropY = (int) round(($srcH - $cropH) / 2);
    }

    $dst = imagecreatetruecolor($targetWidth, $targetHeight);
    // PNG/WEBP şeffaflık
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
    imagefilledrectangle($dst, 0, 0, $targetWidth, $targetHeight, $transparent);
    imagealphablending($dst, true);

    imagecopyresampled(
        $dst,
        $src,
        0,
        0,
        $cropX,
        $cropY,
        $targetWidth,
        $targetHeight,
        $cropW,
        $cropH
    );

    $dirAbs = ensure_upload_dir($relativeDir);
    $filename = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.jpg';
    $absPath = $dirAbs . DIRECTORY_SEPARATOR . $filename;

    // Site için JPEG olarak kaydet (kalite/boyut dengesi)
    if (!imagejpeg($dst, $absPath, 85)) {
        imagedestroy($src);
        imagedestroy($dst);
        throw new RuntimeException('Görsel kaydedilemedi.');
    }

    imagedestroy($src);
    imagedestroy($dst);

    return rtrim(str_replace('\\', '/', $relativeDir), '/') . '/' . $filename;
}

function delete_uploaded_image(?string $webPath): void
{
    if ($webPath === null || $webPath === '') {
        return;
    }
    // Sadece uploads klasöründeki dosyaları sil (seed görsellerine dokunma)
    $normalized = str_replace('\\', '/', $webPath);
    if (strpos($normalized, 'assets/img/uploads/') !== 0) {
        return;
    }
    $abs = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
    if (is_file($abs)) {
        @unlink($abs);
    }
}
