<?php
/**
 * Auto-Trim PNG Transparan
 * Pangkas area transparan/kosong dari semua PNG di folder media
 * Jalankan sekali via browser: http://lensaku-v2.test/trim-png.php
 */

$sourceDir  = __DIR__ . '/assets/media/';
$outputDir  = __DIR__ . '/assets/media/cropped/';
$padding    = 0; // piksel padding tambahan setelah trim (0 = rapat)

// Pastikan folder output ada
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

// Ekstensi yang diproses
$allowed = ['png', 'PNG'];

$files = scandir($sourceDir);
$results = [];

foreach ($files as $file) {
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    if (!in_array($ext, $allowed)) continue;

    $srcPath = $sourceDir . $file;
    $dstPath = $outputDir . $file;

    // Load image
    $src = @imagecreatefrompng($srcPath);
    if (!$src) {
        $results[] = ['file' => $file, 'status' => 'error', 'msg' => 'Gagal membaca PNG'];
        continue;
    }

    $w = imagesx($src);
    $h = imagesy($src);

    // Scan batas non-transparan
    $top    = null;
    $bottom = null;
    $left   = null;
    $right  = null;

    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgba  = imagecolorat($src, $x, $y);
            $alpha = ($rgba >> 24) & 0x7F; // 0=opaque, 127=fully transparent
            if ($alpha < 120) { // piksel cukup terlihat (alpha < 120 dari 127)
                if ($top === null) $top = $y;
                $bottom = $y;
                if ($left === null || $x < $left) $left = $x;
                if ($right === null || $x > $right) $right = $x;
            }
        }
    }

    // Jika seluruh gambar transparan
    if ($top === null) {
        $results[] = ['file' => $file, 'status' => 'skip', 'msg' => 'Semua piksel transparan'];
        imagedestroy($src);
        continue;
    }

    // Tambah padding & clamp ke batas gambar
    $top    = max(0, $top    - $padding);
    $left   = max(0, $left   - $padding);
    $bottom = min($h - 1, $bottom + $padding);
    $right  = min($w - 1, $right  + $padding);

    $newW = $right  - $left + 1;
    $newH = $bottom - $top  + 1;

    // Buat canvas baru dengan transparansi
    $dst = imagecreatetruecolor($newW, $newH);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
    imagefill($dst, 0, 0, $transparent);

    // Copy area yang sudah di-trim
    imagecopy($dst, $src, 0, 0, $left, $top, $newW, $newH);

    // Simpan
    imagepng($dst, $dstPath, 9);

    $sizeBefore = round(filesize($srcPath) / 1024);
    $sizeAfter  = round(filesize($dstPath) / 1024);

    $results[] = [
        'file'   => $file,
        'status' => 'ok',
        'msg'    => "Berhasil: {$w}x{$h} → {$newW}x{$newH} | {$sizeBefore}KB → {$sizeAfter}KB",
    ];

    imagedestroy($src);
    imagedestroy($dst);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Auto-Trim PNG</title>
<style>
    body { font-family: monospace; background: #111; color: #eee; padding: 24px; }
    h1   { color: #ffc000; margin-bottom: 16px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { text-align: left; padding: 8px 12px; border-bottom: 1px solid #333; }
    th { background: #222; color: #ffc000; }
    .ok    { color: #4dff91; }
    .error { color: #ff4d4d; }
    .skip  { color: #aaa; }
    .note  { margin-top: 20px; color: #aaa; font-size: 0.9em; }
</style>
</head>
<body>
<h1>🖼️ Auto-Trim PNG Transparan</h1>
<table>
    <tr><th>File</th><th>Status</th><th>Keterangan</th></tr>
    <?php foreach ($results as $r): ?>
    <tr>
        <td><?= htmlspecialchars($r['file']) ?></td>
        <td class="<?= $r['status'] ?>"><?= strtoupper($r['status']) ?></td>
        <td><?= htmlspecialchars($r['msg']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<p class="note">
    ✅ Hasil tersimpan di: <code>assets/media/cropped/</code><br>
    Setelah puas, ganti path gambar di section-5.php dari <code>./assets/media/X.png</code> 
    menjadi <code>./assets/media/cropped/X.png</code>
</p>
</body>
</html>
