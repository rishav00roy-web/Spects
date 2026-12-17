<?php
// Visitor counter. The page sends {p: path, r: referrer, s: ?src tag, w: screen width, l: language}.
// No cookies; a visitor is a daily hash of IP + browser, so nobody can be traced across days.
require __DIR__ . '/_lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(204); exit; }
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
if ($ua === '' || preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|headless|lighthouse/i', $ua)) { http_response_code(204); exit; }

$in = json_decode((string)file_get_contents('php://input'), true) ?: [];
$path = substr(preg_replace('~[^a-z0-9/._-]~i', '', (string)($in['p'] ?? '/')) ?: '/', 0, 120);
if (str_starts_with($path, '/admin')) { http_response_code(204); exit; }
$src = substr(preg_replace('/[^a-z0-9_-]/i', '', strtolower((string)($in['s'] ?? ''))) ?? '', 0, 80);
$ref = (string)parse_url((string)($in['r'] ?? ''), PHP_URL_HOST);
$ref = preg_replace('/^(www\.|m\.|l\.|lm\.)/', '', strtolower($ref));
if ($ref === 'spects.in') $ref = '';
$w = (int)($in['w'] ?? 0);
$device = preg_match('/iPad|Tablet/i', $ua) ? 'tablet' : (preg_match('/Mobi|Android|iPhone/i', $ua) || ($w && $w < 700) ? 'phone' : 'computer');
$lang = ($in['l'] ?? '') === 'hi' ? 'hi' : 'en';
$day = date('Y-m-d');
$visitor = substr(hash('sha256', salt() . "|$day|" . ip_hash() . "|$ua"), 0, 16);

try {
    q("INSERT INTO hits (day, path, src, ref_host, device, lang, visitor, created_at) VALUES (?,?,?,?,?,?,?,NOW())",
        [$day, $path, $src, substr($ref, 0, 120), $device, $lang, $visitor]);
} catch (Throwable $e) { error_log('spects hit: ' . $e->getMessage()); }
http_response_code(204);
