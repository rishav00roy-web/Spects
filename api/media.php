<?php
// Serves uploaded photos and files, which are kept outside public_html.
// media.php?id=12&s=t (thumb 600px) | m (1000px) | l (1600px) | omitted = original file
require __DIR__ . '/_lib.php';

$id = (int)($_GET['id'] ?? 0);
$size = in_array($_GET['s'] ?? '', ['t', 'm', 'l'], true) ? $_GET['s'] : '';
$m = $id ? q("SELECT file, mime, caption FROM media WHERE id=?", [$id])->fetch() : null;
if (!$m || $m['file'] === '') { http_response_code(404); exit; }

$dir = data_dir('media');
$file = $m['file'];
$mime = $m['mime'];
if ($size && str_starts_with($mime, 'image/')) {
    $variant = preg_replace('/\.[a-z0-9]+$/i', '', $file) . "-$size.webp";
    if (is_file("$dir/$variant")) { $file = $variant; $mime = 'image/webp'; }
}
$path = "$dir/" . basename($file);
if (!is_file($path)) { http_response_code(404); exit; }

$etag = '"' . $id . '-' . filemtime($path) . '"';
header('ETag: ' . $etag);
header('Cache-Control: public, max-age=2592000, immutable');
header('X-Content-Type-Options: nosniff');
if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) { http_response_code(304); exit; }
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
if ($mime === 'application/pdf') {
    $name = preg_replace('/[^A-Za-z0-9 _-]/', '', $m['caption']) ?: 'SPECTS';
    header('Content-Disposition: inline; filename="' . $name . '.pdf"');
}
readfile($path);
