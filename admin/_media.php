<?php
// Upload handling for the admin: photos are turned into phone-sized WebP copies; PDFs are stored as they are.

function save_upload(array $f, string $kind, string $caption = ''): ?int
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (code ' . $f['error'] . '). Files must be under ' . ini_get('upload_max_filesize') . '.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string)$finfo->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'][$mime] ?? null;
    if (!$ext) throw new RuntimeException('Only JPG, PNG, WebP photos or PDF files can be uploaded.');
    if ($ext === 'pdf' && $kind !== 'download') throw new RuntimeException('Please upload a photo here, not a PDF.');
    if ($f['size'] > 15 * 1024 * 1024) throw new RuntimeException('That file is over 15 MB.');

    $dir = data_dir('media');
    $name = date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) throw new RuntimeException('Could not save the file on the server.');

    $w = $h = 0;
    if ($ext !== 'pdf') {
        [$w, $h] = make_variants("$dir/$name", $mime);
    }
    q("INSERT INTO media (kind, file, mime, w, h, caption, created_at) VALUES (?,?,?,?,?,?,NOW())", [$kind, $name, $mime, $w, $h, mb_substr($caption, 0, 300)]);
    return (int)db()->lastInsertId();
}

/** Writes name-t.webp (600px), name-m.webp (1000px), name-l.webp (1600px). Returns the large copy's size. */
function make_variants(string $path, string $mime): array
{
    $info = @getimagesize($path);
    if (!$info) throw new RuntimeException('That photo could not be read.');
    [$w, $h] = $info;
    if (!function_exists('imagewebp')) return [$w, $h];
    @ini_set('memory_limit', '512M');
    $img = $mime === 'image/png' ? @imagecreatefrompng($path) : ($mime === 'image/webp' ? @imagecreatefromwebp($path) : @imagecreatefromjpeg($path));
    if (!$img) return [$w, $h];

    // Phone photos are often stored sideways with a rotation flag.
    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $o = (int)(@exif_read_data($path)['Orientation'] ?? 1);
        $rot = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($rot) { $img = imagerotate($img, $rot, 0); $w = imagesx($img); $h = imagesy($img); }
    }
    imagepalettetotruecolor($img);
    imagealphablending($img, true);
    imagesavealpha($img, true);

    $base = preg_replace('/\.[a-z0-9]+$/i', '', $path);
    $out = [$w, $h];
    foreach (['t' => 600, 'm' => 1000, 'l' => 1600] as $s => $max) {
        $scale = min(1, $max / max($w, $h));
        $nw = max(1, (int)round($w * $scale)); $nh = max(1, (int)round($h * $scale));
        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagewebp($dst, "$base-$s.webp", 80);
        imagedestroy($dst);
        if ($s === 'l') $out = [$nw, $nh];
    }
    imagedestroy($img);
    return $out;
}

function delete_media(?int $id): void
{
    if (!$id) return;
    $m = q("SELECT file FROM media WHERE id=?", [$id])->fetch();
    if ($m && $m['file'] !== '') {
        $dir = data_dir('media');
        $base = preg_replace('/\.[a-z0-9]+$/i', '', $m['file']);
        foreach ([$m['file'], "$base-t.webp", "$base-m.webp", "$base-l.webp"] as $f) @unlink("$dir/" . basename($f));
    }
    q("DELETE FROM media WHERE id=?", [$id]);
}
